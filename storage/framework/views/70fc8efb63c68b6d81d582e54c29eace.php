
<div x-data="{ isOver: false, error: '' }"
     @dragover.prevent="isOver = true"
     @dragleave="isOver = false"
     @drop.prevent="
         isOver = false;
         error = '';
         const personId = $event.dataTransfer.getData('personId') || draggedPersonId;
         if (personId) {
             assignSubstitute(personId, <?php echo e($day); ?>, '<?php echo e($class->id); ?>');
         }
     "
     :class="{
         'ring-2 ring-blue-400/30 bg-blue-50/50 scale-[1.02]': isOver && !error,
         'ring-2 ring-red-400/50 bg-red-50/50': error
     }"
     class="rounded-xl p-3 bg-white shadow-sm border border-gray-200/50 hover:shadow-md transition-all duration-200 min-h-[120px] flex flex-col"
     id="sub-<?php echo e($class->id); ?>-<?php echo e($day); ?>">

    
    <div class="flex-1 flex flex-col gap-1.5">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cellSubs->isNotEmpty()): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cellSubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $substitute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group flex items-center justify-between gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all
                    <?php echo e($substitute->person->type === 'professor'
                       ? 'bg-amber-50 text-amber-700 border border-amber-200'
                       : 'bg-orange-50 text-orange-700 border border-orange-200'); ?>">
                    <span class="truncate flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <?php echo e($substitute->person->name); ?>

                    </span>
                    <button @click="removeSubstitute(<?php echo e($substitute->id); ?>)"
                            class="flex-shrink-0 w-5 h-5 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 hover:bg-white/60 transition-all text-xs font-bold">
                        ×
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
            <div class="flex-1 flex items-center justify-center">
                <div class="text-xs text-gray-300 text-center py-2">
                    <svg class="w-6 h-6 mx-auto mb-1 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    Arraste suplentes
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div x-show="error" x-transition class="text-xs text-red-500 font-medium mt-1 px-1" x-text="error"></div>
</div>
<?php /**PATH C:\Users\Mateus Amaro\Documents\DevMenthors\Cronograma de Aulas - DevMenthors\resources\views/schedule/partials/substitute-cell.blade.php ENDPATH**/ ?>