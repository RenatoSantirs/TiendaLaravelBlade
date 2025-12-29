<div>
    <h2>Categorías Disponibles</h2>
    <div class="grid grid-cols-2 gap-4">
        <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <a href="<?php echo e(route('articulo-categorias', $categoria->categoria)); ?>">
                    <img src="<?php echo e(asset('storage/' . $categoria->imagen)); ?>" 
                         alt="<?php echo e($categoria->categoria); ?>" 
                         class="w-full h-96 object-cover">
                    <p class="text-center"><?php echo e($categoria->categoria); ?></p>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div><?php /**PATH /home/rs/Documentos/Util/Proyectos_laravel/proyectolaravel4junio/proyectolaravel1_1/resources/views/livewire/categorias.blade.php ENDPATH**/ ?>