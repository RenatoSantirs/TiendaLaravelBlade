<div class="fixed z-10 inset-0 overflow-y-auto ease-out duration-400">
    <div class="flex justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

        <div class="fixed inset-0 transition-opacity">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"></span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
            role="dialog" aria-modal="true" aria-labelledby="modal-headline">
            <form>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4  dark:bg-slate-900">

                    <label for="categoria"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Categoría</label>
                    <select id="categoria" wire:model="categoria"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                        <option value="">Elegir la categoría</option>
                        <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($categoria->nombre); ?>"><?php echo e($categoria->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['categoria'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <!-- Nombre -->
                    <div class="mb-4">
                        <label for="nombre"
                            class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Nombre:</label>
                        <input type="text" id="nombre" wire:model="nombre"
                            class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                        <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Marca -->
                    <label for="marca"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Marca</label>
                    <select id="marca" wire:model="marca"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                        <option value="">Elegir la marca</option>
                        <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $marca): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($marca->nombre); ?>"><?php echo e($marca->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['marca'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="descripcion"
                        class="block text-gray-700 text-sm font-bold mb-2  dark:text-white">Descripción(No
                        necesario):</label>
                    <input type="text"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800
                        dark:border-slate-800"
                        id="descripcion" wire:model="descripcion">
                    <?php $__errorArgs = ['descripcion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="caracteristicas"
                        class="block text-gray-700 text-sm font-bold mb-2  dark:text-white">Características(No
                        necesario):</label>
                    <input type="text"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800
                        dark:border-slate-800"
                        id="caracteristicas" wire:model="caracteristicas">
                    <?php $__errorArgs = ['caracteristicas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="imagen"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Imagen:</label>
                    <?php if($id_articulo): ?>
                        <?php if(is_string($imagen) && $imagen !== '' && Str::endsWith($imagen, ['.png', '.jpg', '.jpeg'])): ?>
                            <img src="<?php echo e(asset('storage/' . $imagen)); ?>" class="mb-2" width="150"
                                alt="Imagen actual">
                        <?php elseif($imagen && $imagen->isValid() && in_array($imagen->getClientOriginalExtension(), ['png', 'jpg', 'jpeg'])): ?>
                            <img src="<?php echo e($imagen->temporaryUrl()); ?>" class="mb-2" width="150"
                                alt="Vista previa de la imagen">
                        <?php endif; ?>

                        <input type="file" id="imagen" wire:model="imagen" accept="image/*"
                            class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                        <input type="text" value="<?php echo e('storage/' . $imagen); ?>" readonly
                            class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800"
                            id="imagen" wire:model="imagen">
                    <?php else: ?>
                        <input type="file" id="imagen" wire:model="imagen" accept="image/*"
                            class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                    <?php endif; ?>
                    <?php $__errorArgs = ['imagen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="video" class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Video (No
                        necesario):</label>
                    <?php if($id_articulo): ?>
                        <?php if(is_string($video) && $video !== '' && Str::endsWith($video, ['.mp4'])): ?>
                            <video controls width="320">
                                <source src="<?php echo e(asset('storage/' . $video)); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php elseif($video && $video->isValid() && $video->getClientOriginalExtension() === 'mp4'): ?>
                            <video controls width="320">
                                <source src="<?php echo e($video->temporaryUrl()); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php endif; ?>

                        <input type="file" id="video" wire:model="video" accept="video/mp4"
                            class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                    <?php else: ?>
                        <input type="file" id="video" wire:model="video" accept="video/mp4"
                            class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                    <?php endif; ?>
                    <!-- Manejo de errores -->
                    <?php $__errorArgs = ['video'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


                    <label for="costo"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Costo:</label>
                    <input type="text"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800
                            dark:border-slate-800"
                        id="costo" wire:model="costo">
                    <?php $__errorArgs = ['costo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="cantidad"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Cantidad:</label>
                    <input type="text"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800
                            dark:border-slate-800"
                        id="cantidad" wire:model="cantidad">
                    <?php $__errorArgs = ['cantidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <label for="sexo_de_prenda"
                        class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">Sexo de la
                        prenda:</label>
                    <select id="sexo_de_prenda" wire:model="sexo_de_prenda"
                        class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                        <option value="">Selecciona el sexo de la prenda</option>
                        <option value="Hombre">Hombre</option>
                        <option value="Mujer">Mujer</option>
                        <option value="Unisex">Unisex</option>
                        <option value="Ninguno">Ninguno</option>
                    </select>
                    <?php $__errorArgs = ['sexo_de_prenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block w-full text-red-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <div x-data="{ mostrarOpciones: false }" class="mt-4">
                        <button @click="mostrarOpciones = !mostrarOpciones" type="button"
                            class="text-blue-500 hover:text-blue-700 focus:outline-none">
                            Mostrar más opciones
                        </button>

                        <div x-show="mostrarOpciones" class="mt-4">
                            <label for="imagen2" class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">
                                Imagen adicional:
                            </label>
                            <?php if($id_articulo): ?>
                                <?php if(is_string($imagen2) && $imagen2 !== ''): ?>
                                    <img src="<?php echo e(asset('storage/' . $imagen2)); ?>" class="mb-2" width="150"
                                        alt="Imagen adicional">
                                <?php else: ?>
                                    <img src="<?php echo e($imagen2 ? $imagen2->temporaryUrl() : '#'); ?>" class="mb-2"
                                        width="150" alt="Vista previa de la imagen adicional">
                                <?php endif; ?>

                                <input type="file" id="imagen2" wire:model="imagen2"
                                    class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                                <input type="text" value="<?php echo e('storage/' . $imagen2); ?>" readonly
                                    class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800"
                                    id="imagen2" wire:model="imagen2">
                            <?php else: ?>
                                <input type="file" id="imagen2" wire:model="imagen2"
                                    class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                            <?php endif; ?>
                            <?php $__errorArgs = ['imagen2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="block text-red-600 text-sm"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <label for="imagen3" class="block text-gray-700 text-sm font-bold mb-2 dark:text-white">
                                Imagen adicional:
                            </label>
                            <?php if($id_articulo): ?>
                                <?php if(is_string($imagen3) && $imagen3 !== ''): ?>
                                    <img src="<?php echo e(asset('storage/' . $imagen3)); ?>" class="mb-2" width="150"
                                        alt="Imagen adicional">
                                <?php else: ?>
                                    <img src="<?php echo e($imagen3 ? $imagen3->temporaryUrl() : '#'); ?>" class="mb-2"
                                        width="150" alt="Vista previa de la imagen adicional">
                                <?php endif; ?>

                                <input type="file" id="imagen3" wire:model="imagen3"
                                    class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                                <input type="text" value="<?php echo e('storage/' . $imagen3); ?>" readonly
                                    class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800"
                                    id="imagen3" wire:model="imagen3">
                            <?php else: ?>
                                <input type="file" id="imagen3" wire:model="imagen3"
                                    class="mb-2 border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:bg-slate-800 dark:border-slate-800">
                            <?php endif; ?>
                            <?php $__errorArgs = ['imagen3'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="block text-red-600 text-sm"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse dark:bg-slate-900">
                    <span class="flex w-full rounded-md shadow-sm sm:ml-3 sm:w-auto">
                        <button wire:click.prevent="guardar()" type="button"
                            class="inline-flex justify-center w-full rounded-md border border-transparent px-4 py-2 bg-purple-600 text-base leading-6 font-medium text-white shadow-sm hover:bg-purple-800 focus:outline-none focus:border-green-700 focus:shadow-outline-green transition ease-in-out duration-150 sm:text-sm sm:leading-5">Guardar</button>
                    </span>

                    <span class="flex w-full rounded-md shadow-sm sm:ml-3 sm:w-auto">
                        <button wire:click="cerrarModal()" type="button"
                            class="inline-flex justify-center w-full rounded-md border border-gray-300 px-4 py-2 bg-gray-200 text-base leading-6 font-medium text-gray-700 shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue transition ease-in-out duration-150 sm:text-sm sm:leading-5">Cancelar</button>
                    </span>
                </div>
        </div>
        </form>
    </div>
</div>
</div>
<?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/crearArticulo/crear.blade.php ENDPATH**/ ?>