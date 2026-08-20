{{-- SUBSTITUTES GRID TAB --}}
<div x-show="activeTab === 'substitutes'" x-cloak class="flex-1 overflow-auto">
    <div class="p-8">
        {{-- GRID: 4 turmas × 4 sábados --}}
        <div class="grid" style="grid-template-columns: 140px repeat(4, 1fr); gap: 1rem;">

            {{-- COLUMN HEADERS --}}
            <div></div>
            @for($day = 0; $day < 4; $day++)
                <div class="text-center pb-2">
                    @php
                        $baseDate = \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->startOfMonth();
                        while ($baseDate->dayOfWeek != 6) { $baseDate->addDay(); }
                        $saturdayDate = $baseDate->copy()->addWeeks($day);
                    @endphp
                    <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">
                        {{ $saturdayDate->format('d') }}
                        {{ \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->translatedFormat('M') }}
                    </div>
                    <div class="text-sm font-medium text-gray-700">Sábado {{ $day + 1 }}</div>
                </div>
            @endfor

            {{-- ROWS (one per class) --}}
            @foreach($classes as $class)
                {{-- CLASS NAME --}}
                <div class="flex items-center min-h-[120px]">
                    <span class="font-semibold text-sm {{ $class->level === 'advanced' ? 'text-teacher-tag-text' : 'text-mentor-tag-text' }}">
                        {{ $class->name }}
                    </span>
                </div>

                {{-- SUBSTITUTE SLOTS --}}
                @for($day = 0; $day < 4; $day++)
                    @php
                        $cellSubs = isset($gridData[$class->id][$day]) ? $gridData[$class->id][$day]['substitutes'] : collect();
                    @endphp
                    @include('schedule.partials.substitute-cell', [
                        'class' => $class,
                        'day' => $day,
                        'cellSubs' => $cellSubs,
                    ])
                @endfor
            @endforeach
        </div>
    </div>
</div>
