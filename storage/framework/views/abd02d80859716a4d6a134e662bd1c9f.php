

<?php $__env->startSection('title', 'Edit Kamar'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Edit Data Kamar</h1>

    <?php if($errors->any()): ?>
        <ul style="color: red;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>

    <form action="<?php echo e(route('kamar.update', $kamar)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label>Tipe Kamar</label><br>
        <input type="text" name="tipe_kamar" value="<?php echo e(old('tipe_kamar', $kamar->tipe_kamar)); ?>">

        <br><br>

        <label>Ukuran Kamar</label><br>
        <input type="text" name="ukuran" value="<?php echo e(old('ukuran', $kamar->ukuran)); ?>">

        <br><br>

        <label>Harga Sewa</label><br>
        <input type="number" name="harga" value="<?php echo e(old('harga', $kamar->harga)); ?>">

        <br><br>

        <label>Fasilitas</label><br>
        <input type="text" name="fasilitas" value="<?php echo e(old('fasilitas', $kamar->fasilitas)); ?>">

        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="<?php echo e(route('kamar.index')); ?>" style="margin-left: 10px;">Batal</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kos-laravel\resources\views/kamar/edit.blade.php ENDPATH**/ ?>