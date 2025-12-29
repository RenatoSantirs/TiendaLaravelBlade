<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage tasks')): ?>
    <div>
        <label class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Buscar por ID:</label>
        <div class="mb-4">
            <input wire:model.debounce.500ms="searchid" type="text" id="searchid" placeholder="Buscar..."
                class="border border-gray-300 rounded-md px-3 py-2 w-full dark:bg-dark-eval-3 dark:text-white">
        </div>

        <label class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Buscar por nombre:</label>
        <div class="mb-4">
            <input wire:model.debounce.500ms="search" type="text" id="search" placeholder="Buscar..."
                class="border border-gray-300 rounded-md px-3 py-2 w-full dark:bg-dark-eval-3 dark:text-white">
        </div>

        <?php if($articulos): ?>
            <div>
                 <?php $__env->slot('header', null, []); ?> 
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <h2 class="text-xl font-semibold leading-tight">
                            <?php echo e(__('Dashboard')); ?>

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
                    </div>
                 <?php $__env->endSlot(); ?>

                <div class="py-12 dark:bg-dark-eval-1">
                    <div class="max-w-7xl mx-auto sm:px6 lg:px-8 dark:bg-dark-eval-1">
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg px-4 py-4 dark:bg-dark-eval-3">

                            <?php if(session()->has('message')): ?>
                                <div class="bg-teal-100 rounded-b text-teal-900 px-4 py-4 shadow-md my-3" role="alert">
                                    <div class="flex">
                                        <div>
                                            <h4><?php echo e(session('message')); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <button wire:click="crear()"
                                class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 my-3">Nuevo</button>
                            <?php if($modal): ?>
                                <?php echo $__env->make('crearArticulo.crear', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endif; ?>
                            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                                <table class="w-full">
                                    <thead class="text-xs bg-gray-800 text-white uppercase">
                                        <tr>
                                            <th scope="col" class="py-3 px-6">
                                                Acciones
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                ID
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Categoria
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Nombre
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Marca
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Descripción
                                            </th>
                                            <th scope="col" class="py-3 px-1">
                                                Características
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Imagen
                                            </th>
                                            <th scope="col" class="py-3 px-20">
                                                Video
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Costo
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Cantidad
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Total
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Sexo/Prenda
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Fecha de creación
                                            </th>
                                            <th scope="col" class="py-3 px-6">
                                                Fecha de edición
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $articulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $articulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr
                                                class="hover:bg-yellow-100 dark:hover:bg-slate-700 dark:hover:text-slate-200">
                                                <td class="flex justify-center py-4 px-6">
                                                    <div class="flex flex-col items-center space-y-6">
                                                        <button wire:click="editar(<?php echo e($articulo->id); ?>)"
                                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4">Editar</button>
                                                        <button wire:click="borrar(<?php echo e($articulo->id); ?>)"
                                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4">Borrar</button>
                                                        <?php if($articulo->categoria && $articulo->nombre && $articulo->id): ?>
                                                            <a href="<?php echo e(route('articulo.render', [
                                                                'categoria' => $articulo->categoria ?? 'sin-categoria',
                                                                'nombre' => $articulo->nombre,
                                                                'id_articulo' => $articulo->id,
                                                            ])); ?>"
                                                                class="text-blue-500 hover:underline">
                                                                Ver Detalle
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-gray-500">Sin categoría</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->id); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->categoria); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->nombre); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->marca); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->descripcion); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->caracteristicas); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <img src="<?php echo e(asset('storage/' . $articulo->imagen)); ?>" width="200">
                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php if($articulo->video): ?>
                                                        <video width="200" controls>
                                                            <source src="<?php echo e(asset('storage/' . $articulo->video)); ?>"
                                                                type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    <?php else: ?>
                                                        Sin video
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->costo); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->cantidad); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->total); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->sexo_de_prenda); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->created_at); ?>

                                                </td>
                                                <td class="py-4 px-6">
                                                    <?php echo e($articulo->updated_at); ?>

                                                </td>

                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($articulos->isEmpty()): ?>
                                            <tr>
                                                <td colspan="13">
                                                    <h1>No se encontraron resultados.</h1>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <p>No se encontraron resultados.</p>
        <?php endif; ?>
        <div class="mt-4">
            <?php echo e($articulos->links()); ?>

        </div>
    </div>
<?php endif; ?>
<?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/livewire/contenido1.blade.php ENDPATH**/ ?>