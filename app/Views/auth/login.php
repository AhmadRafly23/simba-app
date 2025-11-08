<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBA</title>

    <link href="<?= base_url('/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('/assets/css/custom.css') ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-primary-green">
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4 position-relative">
        <?php if (session()->getFlashdata('success')) : ?>
            <div id="succesAlert" class="custom-alert position-fixed top-0 end-0 p-3" style="z-index: 1050;">
                <div class="alert-box alert-box-success d-flex align-items-start shadow">
                    <div class="icon d-flex justify-content-center align-items-center bg-success text-white me-3">
                        <i class="bi bi-check-lg fs-6"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-success">Berhasil Register!</span>
                        </div>
                        <div class="mt-1 text-lato-primary" style="font-size: 14px;">Registrasi berhasil. Silakan login</div>
                    </div>
                    <button class="btn-close ms-2" onclick="this.closest('.custom-alert').remove()"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php $errors = session()->getFlashdata('error');
        if (!empty($errors)): ?>
            <div id="errorAlert" class="custom-alert position-fixed top-0 end-0 p-3" style="z-index: 1050;">
                <div class="alert-box alert-box-error d-flex align-items-start shadow">
                    <div class="icon d-flex justify-content-center align-items-center bg-danger text-white me-3">
                        <i class="bi bi-x-lg fs-6"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-danger">Gagal Login!</span>
                        </div>
                        <ul class="mt-2 mb-0 text-secondary small">
                            <?php if (is_array((session()->getFlashdata('error')))): ?>
                                <?php foreach (session()->getFlashdata('error') as $error): ?>
                                    <li style="margin-left: -16px;"><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span style="margin-left: -32px;">
                                    <?= esc(session()->getFlashdata('error')) ?>
                                </span>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <button class="btn-close ms-2" onclick="this.closest('.custom-alert').remove()"></button>
                </div>
            </div>
        <?php endif; ?>
        <div class="card shadow-lg px-5 py-4" style="width: 500px;">
            <div class="card-body w-100 d-flex flex-column align-items-center">
                <img src="<?= base_url('/assets/images/simba_logo.png') ?>" alt="Logo" class="img-fluid mb-2" style="width: 80px; height: 90px;">
                <h1 class="text-center text-lato-primary fs-4 mb-5">Sistem Informasi Permintaan Barang</h1>
                <form id="loginForm" class="w-100" action="<?= base_url('/login/authenticate') ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="form-floating mb-4 text-lato-primary">
                        <input style="color: #575962;" type="email" class="form-control" id="email" name="email" placeholder="Email" autocomplete="off">
                        <label for="email">Email</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-2 text-lato-primary mb-5">
                        <input style="color: #575962;" type="password" class="form-control" id="password" name="password" placeholder="Password">
                        <label for="password">Password</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <!-- <div class="w-100 d-flex justify-content-end mb-5 text-lato-primary">
                        <a href="#" class="text-primary text-decoration-none" style="font-size: 12px;">Lupa password?</a>
                    </div> -->
                    <button type="submit" id="btnLogin" class="btn btn-success w-100 py-3 rounded-5 text-lato-secondary">LOGIN</button>
                    <div class="text-lato-primary text-center mt-3" style="font-size: 14px;">
                        <span>Belum punya akun? <a href="/register" class="text-primary text-decoration-none">Daftar di sini</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?= base_url('/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('#succesAlert').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);

            setTimeout(function() {
                $('#errorAlert').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);

            function validateField(selector, condition) {
                if (condition) {
                    $(selector).removeClass('is-invalid');
                } else {
                    $(selector).addClass('is-invalid');
                    if ($(selector).attr('id') === 'email') {
                        $(selector).siblings('.invalid-feedback').text('Email tidak boleh kosong');
                    } else if ($(selector).attr('id') === 'password') {
                        $(selector).siblings('.invalid-feedback').text('Kata sandi tidak boleh kosong');
                    }
                }
            }

            $('#email').on('input', function() {
                const val = $(this).val().trim();
                validateField(this, val.length > 0);
            });

            $('#password').on('input', function() {
                const val = $(this).val().trim();
                validateField(this, val.length > 0);
            });

            $('#loginForm').on('submit', function(e) {
                let isValid = true;
                $('#loginForm input').each(function() {
                    if ($(this).hasClass('is-invalid')) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                        if ($(this).attr('id') === 'email') {
                            $(this).siblings('.invalid-feedback').text('Email tidak boleh kosong');
                        } else if ($(this).attr('id') === 'password') {
                            $(this).siblings('.invalid-feedback').text('Kata sandi tidak boleh kosong');
                        }
                    }
                });

                if (isValid) {
                    const btn = $('#btnLogin');
                    btn.prop('disabled', true);
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
                } else {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>

</html>