
<div x-show="activeTab === 'substitutes'" x-cloak class="flex-1 overflow-auto">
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

                        <?php echo e(\Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->translatedFormat('M')); ?>

                    </div>
                    <div class="text-sm font-medium text-gray-700">Sábado <?php echo e($day + 1); ?></div>
                </div>
            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <div class="flex items-center min-h-[120px]">
                    <span class="font-semibold text-sm <?php echo e($class->level === 'advanced' ? 'text-teacher-tag-text' : 'text-mentor-tag-text'); ?>">
                        <?php echo e($class->name); ?>

                    </span>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 0; $day < 4; $day++): ?>
                    <?php
                        $cellSubs = isset($gridData[$class->id][$day]) ? $gridData[$class->id][$day]['substitutes'] : collect();
                    ?>
                    <?php echo $__env->make('schedule.partials.substitute-cell', [
                        'class' => $class,
                        'day' => $day,
                        'cellSubs' => $cellSubs,
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\Mateus Amaro\Documents\DevMenthors\Cronograma de Aulas - DevMenthors\resources\views/schedule/substitutes.blade.php ENDPATH**/ ?>