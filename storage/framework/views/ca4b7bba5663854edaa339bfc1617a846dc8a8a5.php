
<?php if (isset($component)) { $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da = $component; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AppLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h2 class="text-xl font-semibold leading-tight">
                <?php echo e(__('zapato')); ?>

            </h2>
            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['target' => '_blank','href' => 'https://github.com/kamona-wd/kui-laravel-jetstream','variant' => 'black','class' => 'items-center max-w-xs gap-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['target' => '_blank','href' => 'https://github.com/kamona-wd/kui-laravel-jetstream','variant' => 'black','class' => 'items-center max-w-xs gap-2']); ?>
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.github','data' => ['class' => 'w-6 h-6','ariaHidden' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.github'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6','aria-hidden' => 'true']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <span>Star on Github</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
            <link rel="stylesheet" type="text/css"
                href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
            <link rel="stylesheet" type="text/css"
                href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 dark:bg-dark-eval-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 dark:bg-dark-eval-1">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg  dark:bg-dark-eval-3">
                <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                    <div class="max-w-4xl mx-auto py-2">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="flex flex-col justify-center relative dark:bg-dark-eval-0"> <!-- Agregado relative al contenedor del carrusel -->
                                <div class="max-w-xs mx-auto py-9"> <!-- Mover el max-w-4xl al contenedor del carrusel -->
                                    <div class="slick-carousel">
                                        <div>
                                            <img src="<?php echo e(asset('storage/imagenes/imagen_69519ff171185.jpg')); ?>" class="w-96 h-96" alt="Imagen del producto">
                                        </div>                                            
                                    </div>
                                </div>
                                <!-- Botón slick-prev -->
                                <div class="absolute inset-y-0 left-0 flex items-center justify-center">
                                    <button class="slick-prev">Prev</button>
                                </div>
                                <!-- Botón slick-next -->
                                <div class="absolute inset-y-0 right-0 flex items-center justify-center">
                                    <button class="slick-next">Next</button>
                                </div>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h2 class="text-2xl font-bold mb-4">zapato</h2>
                                <p class="text-lg mb-4">Marca: NIke</p>
                                <p class="text-lg mb-4">Costo: <?php echo e(10); ?></p>
                                <p class="text-lg mb-4">Cantidad disponible: <?php echo e(10); ?></p>
                                <p class="text-lg mb-4">Total: <?php echo e(100); ?></p>
                                <p class="text-lg mb-4">Sexo: Hombre</p>
                                <button wire:click="comprar(<?php echo e(1); ?>)"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4">Comprar</button>
                            </div>
                        </div>
                        <div class="mt-8">

                            <p class="text-lg mb-4">Descripción: </p>
                <p></p>
                            <p class="text-lg mb-4">Características</p>
                <p></p>	
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.slick-carousel').slick({
                dots: false,
                arrows: true,
                prevArrow: $('.slick-prev'),
                nextArrow: $('.slick-next'),
                autoplay: true, // Habilita el autoplay
                autoplaySpeed: 3000 // Establece el intervalo de cambio de imagen a 3 segundos
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?>
<?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/articulos/Ropa/1.blade.php ENDPATH**/ ?>