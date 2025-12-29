<?php if (isset($component)) { $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da = $component; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AppLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-dark-eval-1">
        <div class="p-6 flex flex-col items-center justify-center gap-4 bg-white dark:bg-gray-800 rounded-md shadow-md">
            <h3 class="text-2xl font-semibold text-gray-900 dark:text-white">¡Ups! La página que estás buscando no existe, o hubo problemas con el internet.</h3>
            <p class="text-lg text-center text-gray-700 dark:text-gray-300">Parece que la página ha sido movida, eliminada o nunca existió.</p>
            <p class="text-lg text-center text-gray-700 dark:text-gray-300">Pero dado el caso se realizo la compra y sale esta pantalla, vaya a "Ventas hechas por el usuario" para confirmar su compra.</p>
            <p class="text-lg text-center text-gray-700 dark:text-gray-300">Quizas hubo un error si realizo la compra revise la vista Ventas hechas por el usuario.</p>
            <p class="text-lg text-center text-gray-700 dark:text-gray-300">En caso de error comunicarse con...</p>

            <div class="mt-4 flex gap-4">
                <a href="<?php echo e(url('inicio')); ?>" class="btn btn-primary bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md">
                    Volver a la página inicio
                </a>
            
                <a href="<?php echo e(url('contenido3')); ?>" class="btn btn-primary bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-md">
                    Ventas hechas por el usuario
                </a>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?><?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/errors/404.blade.php ENDPATH**/ ?>