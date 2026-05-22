<div class="my-4 mx-auto w-full">
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between bg-gray-50 mt-4 overflow-hidden shadow-xl sm:rounded-lg p-4">
                <div>
                    <h1 class="text-2xl">Kalkulator Attn. Hour</h1>
                    <p class="mb-3 text-gray-500 dark:text-gray-400 p-2">
                        Rule file excel :
                        <br>
                        1. Tidak boleh ada spasi dibelakang kata/kalimat untuk kolom status
                        <br>
                        3. Urutan kolom -- <small class="text-sm text-gray-700 font-semibold">NIK, NAMA, CCCODE, DATE, SHIFT, SCAN, STATUS, JOB, WORKING HOUR, OVERTIME HOUR</small>
                        <br>
                        2. Pastikan file berformat csv
                    </p>
                </div>
                
                <?php if (isset($component)) { $__componentOriginalbf2ff700ece75225d6a11ecc8ba25d28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbf2ff700ece75225d6a11ecc8ba25d28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.upload','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('forms.upload'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbf2ff700ece75225d6a11ecc8ba25d28)): ?>
<?php $attributes = $__attributesOriginalbf2ff700ece75225d6a11ecc8ba25d28; ?>
<?php unset($__attributesOriginalbf2ff700ece75225d6a11ecc8ba25d28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbf2ff700ece75225d6a11ecc8ba25d28)): ?>
<?php $component = $__componentOriginalbf2ff700ece75225d6a11ecc8ba25d28; ?>
<?php unset($__componentOriginalbf2ff700ece75225d6a11ecc8ba25d28); ?>
<?php endif; ?>
            </div>

            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('attendance-table', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-3675387085-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>

</div><?php /**PATH /var/www/jai-manhour/resources/views/livewire/attendance-index.blade.php ENDPATH**/ ?>