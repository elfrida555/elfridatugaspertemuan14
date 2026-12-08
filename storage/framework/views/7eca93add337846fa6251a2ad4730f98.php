<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Testing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <div class="card bg-secondary p-4">
        <h2 class="text-info">ELFRIDA P13</h2>
        <h4>SQL Injection Testing System</h4>
        <p>Demonstrasi kerentanan SQL Injection dan pencegahannya menggunakan Laravel.</p>

        <hr>

        <h5>Pengujian Pencarian Mahasiswa</h5>

        <form method="GET">
            <input type="text" name="nama"
                class="form-control mb-3"
                placeholder="Masukkan nama mahasiswa"
                value="<?php echo e($nama); ?>">

            <button type="submit"
                formaction="/vulnerable"
                class="btn btn-danger">
                Test Vulnerable
            </button>

            <button type="submit"
                formaction="/secure"
                class="btn btn-success">
                Test Secure
            </button>
        </form>

        <?php if($method): ?>
            <div class="card bg-dark mt-4 p-3">
                <h5>Hasil Pengujian</h5>
                <p>Metode: <?php echo e($method); ?></p>

                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <hr>
                    <p>
                        NIM: <?php echo e($mhs->nim); ?><br>
                        Nama: <?php echo e($mhs->nama); ?><br>
                        Prodi: <?php echo e($mhs->prodi); ?>

                    </p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p>Data tidak ditemukan.</p>
                <?php endif; ?>

                <hr>
                <p>Total data ditemukan: <?php echo e(count($data)); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html><?php /**PATH C:\laragon\www\elfridamentari11\resources\views/sql-injection.blade.php ENDPATH**/ ?>