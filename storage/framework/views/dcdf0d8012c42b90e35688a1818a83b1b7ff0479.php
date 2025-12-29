<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage tasks')): ?>
    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg">
        <input type="text" wire:model="search" placeholder="Buscar administrador..."
            class="border px-3 py-2 mb-4 w-full dark:bg-gray-800 dark:border-gray-600 dark:text-white" />

        <button wire:click="create"
            class="bg-green-500 text-white px-4 py-2 rounded dark:bg-green-700 dark:hover:bg-green-600">Nuevo
            Administrador</button>

        <?php if($modal): ?>
            <?php echo $__env->make('crearUser.crear', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <table class="table-auto w-full mt-4 border dark:border-gray-700">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-800">
                    <th class="px-4 py-2 dark:text-gray-300">Nombre</th>
                    <th class="px-4 py-2 dark:text-gray-300">Email</th>
                    <th class="px-4 py-2 dark:text-gray-300">Rol</th> <!-- Nueva columna para los roles -->
                    <th class="px-4 py-2 dark:text-gray-300">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2 dark:text-white"><?php echo e($user->name); ?></td>
                        <td class="px-4 py-2 dark:text-white"><?php echo e($user->email); ?></td>
                        <td class="px-4 py-2 dark:text-white">
                            <?php echo e($user->roles->pluck('name')->join(', ')); ?> <!-- Mostrar roles -->
                        </td>
                        <td class="px-4 py-2">
                            <button wire:click="edit(<?php echo e($user->id); ?>)"
                                class="bg-blue-500 text-white px-2 py-1 rounded dark:bg-blue-700 dark:hover:bg-blue-600">Editar</button>
                            <button wire:click="delete(<?php echo e($user->id); ?>)"
                                class="bg-red-500 text-white px-2 py-1 rounded dark:bg-red-700 dark:hover:bg-red-600">Eliminar</button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <div class="mt-4 dark:text-white">
            <?php echo e($users->links()); ?>

        </div>
    </div>
<?php endif; ?>
<?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/livewire/crear-admin-user.blade.php ENDPATH**/ ?>