<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('/assets/css/custom.css') ?>" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="text-center">
        <h1 class="display-4 text-lato-primary" style="color: red!important;">403 - Access Denied</h1>
        <p class="lead text-lato-primary">Anda tidak memiliki izin untuk mengakses halaman ini</p>
        <a href="<?= base_url('/') ?>" class="btn btn-success text-lato-secondary mt-3">Kembali ke Beranda</a>
    </div>
</body>
</html>