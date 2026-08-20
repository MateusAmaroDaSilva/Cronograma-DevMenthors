document.addEventListener('alpine:init', () => {
    Alpine.data('scheduleBoard', (config = {}) => ({
        activeTab: 'schedule',
        currentMonth: config.initialMonth || new Date().getMonth() + 1,
        currentYear: config.initialYear || new Date().getFullYear(),
        showAddModal: false,
        showRemoveModal: false,
        removeFilter: '',
        draggedPersonId: null,
        draggedPersonType: null,
        toastMessage: '',
        toastType: 'success',
        showToast: false,
        newPersonName: '',
        newPersonType: 'professor',

        init() {
            this.showAddModal = false;
            this.showRemoveModal = false;
            this.activeTab = 'schedule';
            this.removeFilter = '';
            // Ensure month/year are integers
            this.currentMonth = parseInt(this.currentMonth, 10);
            this.currentYear = parseInt(this.currentYear, 10);

            // Safety net: if the tab is closed/refreshed with a lesson edit still
            // pending, flush it with sendBeacon so nothing is lost.
            window.addEventListener('beforeunload', () => this._beaconPendingLessons());
        },

        // ─────────────────────────────────────────────
        // MONTH NAVIGATION
        // ─────────────────────────────────────────────

        getCurrentMonthName() {
            const months = [
                'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho',
                'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'
            ];
            const m = parseInt(this.currentMonth, 10);
            const y = parseInt(this.currentYear, 10);
            const monthName = months[m - 1] || 'janeiro';
            return monthName.charAt(0).toUpperCase() + monthName.slice(1) + ' ' + y;
        },

        async changeMonth(direction) {
            let month = parseInt(this.currentMonth, 10) + direction;
            let year = parseInt(this.currentYear, 10);

            if (month > 12) {
                month = 1;
                year++;
            } else if (month < 1) {
                month = 12;
                year--;
            }

            // Persist any pending lesson-name edits BEFORE navigating away,
            // otherwise the debounced save would be cancelled by the reload.
            await this._flushLessons();

            // Navigate — the schedule data is persisted server-side per month
            location.href = `/?month=${month}&year=${year}`;
        },

        // ─────────────────────────────────────────────
        // PASSWORD PROTECTION / CONFIRMATION MODAL
        // ─────────────────────────────────────────────
        showPasswordModal: false,
        passwordInput: '',
        passwordAction: null, // 'generate' or 'clear'
        passwordModalTitle: 'Acesso Restrito',
        passwordModalDescription: '',

        requestPassword(action) {
            this.passwordAction = action;
            this.passwordInput = '';
            
            if (action === 'generate') {
                this.passwordModalTitle = 'Gerar Novo Rodízio';
                this.passwordModalDescription = 'Tem certeza que deseja <b>gerar um novo rodízio</b>?<br><br>Isto substituirá os professores atuais de todo o mês. Para prosseguir, insira a senha de admnistrador:';
            } else if (action === 'clear') {
                this.passwordModalTitle = 'Limpar Cronograma';
                this.passwordModalDescription = 'Tem certeza que deseja <b>limpar o cronograma</b>?<br><br>Todas as escalas, suplentes e aulas deste mês serão apagadas. Para prosseguir, insira a senha:';
            }

            this.showPasswordModal = true;
        },

        submitPassword() {
            if (this.passwordInput === 'DevMenthors2026') {
                this.showPasswordModal = false;
                this.showNotification('Senha correta. Ação autorizada!', 'success');
                
                // Aguarda um instante para o aviso sumir ou fluir melhor
                setTimeout(() => {
                    if (this.passwordAction === 'generate') {
                        this.executeGenerateSchedule();
                    } else if (this.passwordAction === 'clear') {
                        this.executeClearSchedule();
                    }
                }, 500);
            } else {
                this.showNotification('Senha incorreta', 'error');
            }
        },
        
        // ─────────────────────────────────────────────
        // SCHEDULE GENERATION & CLEARING
        // ─────────────────────────────────────────────

        generateSchedule() {
            this.requestPassword('generate');
        },

        async executeGenerateSchedule() {
            try {
                this.showNotification('Gerando rodízio...', 'info');
                const response = await this._fetch('/schedule/generate', {
                    month: parseInt(this.currentMonth, 10),
                    year: parseInt(this.currentYear, 10),
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message || 'Rodízio gerado com sucesso!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    this.showNotification(data.errors?.[0] || 'Erro ao gerar rodízio', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao gerar rodízio', 'error');
            }
        },

        clearSchedule() {
            this.requestPassword('clear');
        },

        async executeClearSchedule() {
            try {
                this.showNotification('Limpando...', 'info');
                const response = await this._fetch('/schedule/clear', {
                    month: parseInt(this.currentMonth, 10),
                    year: parseInt(this.currentYear, 10),
                });

                if (response.ok) {
                    this.showNotification('Cronograma limpo', 'info');
                    setTimeout(() => location.reload(), 800);
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao limpar cronograma', 'error');
            }
        },

        // ─────────────────────────────────────────────
        // PEOPLE MANAGEMENT
        // ─────────────────────────────────────────────

        async addPerson() {
            if (!this.newPersonName.trim()) {
                this.showNotification('Digite um nome', 'error');
                return;
            }

            try {
                const response = await this._fetch('/people', {
                    name: this.newPersonName.trim(),
                    type: this.newPersonType,
                });

                const data = await response.json();

                if (data.success) {
                    this.showAddModal = false;
                    this.newPersonName = '';
                    this.newPersonType = 'professor';
                    this.showNotification(data.message || 'Pessoa adicionada com sucesso!', 'success');
                    setTimeout(() => location.reload(), 500);
                } else {
                    this.showNotification(data.message || 'Erro ao adicionar pessoa', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao adicionar pessoa', 'error');
            }
        },

        async removePerson(personId, personName) {
            if (!confirm(`Tem certeza que deseja remover ${personName}?`)) return;

            try {
                const response = await fetch(`/people/${personId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': this._csrfToken(),
                    },
                });

                if (response.ok) {
                    this.showRemoveModal = false;
                    this.removeFilter = '';
                    this.showNotification('Pessoa removida com sucesso!', 'success');
                    setTimeout(() => location.reload(), 500);
                } else {
                    this.showNotification('Erro ao remover pessoa', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao remover pessoa', 'error');
            }
        },

        // ─────────────────────────────────────────────
        // SCHEDULE ASSIGNMENT (DRAG & DROP)
        // ─────────────────────────────────────────────

        async assignPerson(personId, day, classId) {
            if (!personId) return;

            try {
                const response = await this._fetch('/schedule/assign', {
                    person_id: personId,
                    day: day,
                    class_id: classId,
                    month: parseInt(this.currentMonth, 10),
                    year: parseInt(this.currentYear, 10),
                });

                const data = await response.json();

                if (!data.valid) {
                    this.showNotification(data.reason, 'error');
                } else {
                    this._replaceCell(data.cell_id, data.cell_html);
                    this.showNotification('Pessoa alocada com sucesso!', 'success');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao alocar pessoa', 'error');
            }
        },

        async removeEntry(entryId) {
            if (!confirm('Deseja remover esta pessoa do cronograma?')) return;

            try {
                const response = await this._fetch('/schedule/remove', {
                    entry_id: entryId,
                });

                const data = await response.json();

                if (response.ok) {
                    this._replaceCell(data.cell_id, data.cell_html);
                    this.showNotification('Removido com sucesso', 'success');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao remover', 'error');
            }
        },

        // ─────────────────────────────────────────────
        // LESSON NAME (per cell: schedule + class + day)
        // ─────────────────────────────────────────────

        // Per-cell debounce so editing one lesson never cancels another's save.
        _lessonTimers: {},     // cellKey -> timeout id
        _lessonPending: {},    // cellKey -> payload not yet sent
        _lessonInflight: [],   // promises of saves currently in transit

        updateLessonName(scheduleId, classId, dayIndex, lessonName) {
            const key = `${classId}-${dayIndex}`;
            this._lessonPending[key] = {
                schedule_id: scheduleId,
                class_id: classId,
                day_index: dayIndex,
                lesson_name: lessonName,
            };

            if (this._lessonTimers[key]) clearTimeout(this._lessonTimers[key]);
            this._lessonTimers[key] = setTimeout(() => this._saveLesson(key), 500);
        },

        _saveLesson(key) {
            if (this._lessonTimers[key]) {
                clearTimeout(this._lessonTimers[key]);
                delete this._lessonTimers[key];
            }

            const payload = this._lessonPending[key];
            if (!payload) return null;
            delete this._lessonPending[key];

            const promise = this._fetch('/schedule/lesson-name', payload)
                .catch((error) => console.error('Error updating lesson name:', error));

            this._lessonInflight.push(promise);
            promise.finally(() => {
                this._lessonInflight = this._lessonInflight.filter((p) => p !== promise);
            });

            return promise;
        },

        // Send every pending lesson edit immediately and wait for all saves to finish.
        async _flushLessons() {
            Object.keys(this._lessonPending).forEach((key) => this._saveLesson(key));
            await Promise.allSettled(this._lessonInflight);
        },

        // Best-effort save of pending lesson edits during page unload (close/refresh).
        _beaconPendingLessons() {
            const keys = Object.keys(this._lessonPending);
            if (!keys.length || !navigator.sendBeacon) return;

            const token = this._csrfToken();
            keys.forEach((key) => {
                const payload = this._lessonPending[key];
                const data = new FormData();
                data.append('_token', token);
                data.append('schedule_id', payload.schedule_id);
                data.append('class_id', payload.class_id);
                data.append('day_index', payload.day_index);
                data.append('lesson_name', payload.lesson_name ?? '');
                navigator.sendBeacon('/schedule/lesson-name', data);
            });
        },

        // ─────────────────────────────────────────────
        // SUBSTITUTES
        // ─────────────────────────────────────────────

        async assignSubstitute(personId, day, classId) {
            if (!personId) return;

            try {
                const response = await this._fetch('/substitutes/assign', {
                    person_id: personId,
                    day: day,
                    class_id: classId,
                    month: parseInt(this.currentMonth, 10),
                    year: parseInt(this.currentYear, 10),
                });

                const data = await response.json();

                if (!data.valid) {
                    this.showNotification(data.reason, 'error');
                } else {
                    this._replaceCell(data.cell_id, data.cell_html);
                    this.showNotification('Suplente alocado com sucesso!', 'success');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao alocar suplente', 'error');
            }
        },

        async removeSubstitute(substituteId) {
            if (!confirm('Deseja remover este suplente?')) return;

            try {
                const response = await this._fetch('/substitutes/remove', {
                    substitute_id: substituteId,
                });

                const data = await response.json();

                if (response.ok) {
                    this._replaceCell(data.cell_id, data.cell_html);
                    this.showNotification('Suplente removido com sucesso', 'success');
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Erro ao remover suplente', 'error');
            }
        },

        // ─────────────────────────────────────────────
        // NOTIFICATIONS
        // ─────────────────────────────────────────────

        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            this.showToast = true;
            setTimeout(() => { this.showToast = false; }, 4000);
        },

        // ─────────────────────────────────────────────
        // HELPERS
        // ─────────────────────────────────────────────

        _csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content || '';
        },

        // Swap a single grid cell in place (no full page reload) and re-bind Alpine
        _replaceCell(cellId, html) {
            if (!cellId || !html) return false;
            const current = document.getElementById(cellId);
            if (!current) return false;

            current.outerHTML = html;
            const fresh = document.getElementById(cellId);
            if (fresh && window.Alpine) {
                window.Alpine.initTree(fresh);
            }
            return true;
        },

        async _fetch(url, body = {}) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this._csrfToken(),
                },
                body: JSON.stringify(body),
            });
        },
    }));
});
