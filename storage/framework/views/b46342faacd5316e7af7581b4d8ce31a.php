
<div x-show="activeTab === 'schedule'" x-cloak class="flex-1 overflow-auto">
    <div class="p-8">
        
        <div class="grid" style="grid-template-columns: 140px repeat(4, 1fr); gap: 1rem;">

            
            <div></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 0; $day < 4; $day++): ?>
                <div class="text-center pb-2">
                    <?php
                        $baseDate = \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->startOfMonth();
                        while ($baseDate->dayOfWeek != 6) { $baseDate->addDay(); }
                        $saturdayDate = $baseDate->copy()->addWeeks($day);
                    ?>
                    <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">
                        <?php echo e($saturdayDate->format('d')); ?>

                        <?php echo e($saturdayDate->translatedFormat('M')); ?>

                    </div>
                    <div class="text-sm font-medium text-gray-700">Sábado <?php echo e($day + 1); ?></div>
                </div>
            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <div class="flex items-center min-h-[130px]">
                    <span class="font-semibold text-sm <?php echo e($class->level === 'advanced' ? 'text-blue-600' : 'text-green-600'); ?>">
                        <?php echo e($class->name); ?>

                    </span>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 0; $day < 4; $day++): ?>
                    <?php
                        $cellEntries = isset($gridData[$class->id][$day]) ? $gridData[$class->id][$day]['entries'] : collect();
                        $existingLessonName = isset($gridData[$class->id][$day]['lesson_name']) ? $gridData[$class->id][$day]['lesson_name'] : '';
                    ?>
                    <?php echo $__env->make('schedule.partials.schedule-cell', [
                        'class' => $class,
                        'day' => $day,
                        'schedule' => $schedule,
                        'cellEntries' => $cellEntries,
                        'existingLessonName' => $existingLessonName,
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\Mateus Amaro\Documents\DevMenthors\Cronograma de Aulas - DevMenthors\resources\views/schedule/grid.blade.php ENDPATH**/ ?>