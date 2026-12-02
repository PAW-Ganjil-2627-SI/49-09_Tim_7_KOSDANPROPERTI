

<?php $__env->startSection('title', 'Data Kamar Kos'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Data Kamar Kos</h1>

    <a href="<?php echo e(route('kamar.create')); ?>">+ Tambah Kamar</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Tipe Kamar</th>
            <th>Ukuran</th>
            <th>Harga</th>
            <th>Fasilitas</th>
            <th>Aksi</th>
        </tr>

        <?php $__currentLoopData = $kamars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kamar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
            <td><?php echo e($kamar->tipe_kamar); ?></td>
            <td><?php echo e($kamar->ukuran); ?></td>
            <td>Rp<?php echo e(number_format($kamar->harga, 0, ',', '.')); ?></td>
            <td><?php echo e($kamar->fasilitas); ?></td>
            <td>
                <a href="<?php echo e(route('kamar.edit', $kamar)); ?>">Edit</a> |
                <form action="<?php echo e(route('kamar.destroy', $kamar)); ?>" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kos-laravel\resources\views/kamar/index.blade.php ENDPATH**/ ?>