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
        <?php $errors = session()->getFlashdata('error');
        if (!empty($errors)): ?>
            <div class="custom-alert position-fixed top-0 end-0 p-3" style="z-index: 1050;">
                <div class="alert-box alert-box-error d-flex align-items-start shadow">
                    <div class="icon d-flex justify-content-center align-items-center bg-danger text-white me-3">
                        <i class="bi bi-x-lg fs-6"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-danger">Gagal Register</span>
                        </div>
                        <ul class="mt-2 mb-0 text-secondary small">
                            <?php if (count(session()->getFlashdata('error')) > 1): ?>
                                <?php foreach (session()->getFlashdata('error') as $error): ?>
                                    <li style="margin-left: -16px;"><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?php foreach (session()->getFlashdata('error') as $error): ?>
                                    <span style="margin-left: -32px;"><?= esc($error) ?></span>
                                <?php endforeach; ?>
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
                <form id="registerForm" class="w-100" action="<?= base_url('/register/simpan') ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="form-floating mb-4 text-lato-primary">
                        <input style="color: #575962;" type="text" class="form-control" name="fullname" id="fullname" placeholder="Username" autocomplete="off">
                        <label for="fullname">Nama lengkap</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-4 text-lato-primary">
                        <input style="color: #575962;" type="email" class="form-control" name="email" id="email" placeholder="Email" autocomplete="off">
                        <label for="email">Email</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-4 text-lato-primary">
                        <input style="color: #575962;" type="password" class="form-control" name="password" id="password" placeholder="Password">
                        <label for="password">Password</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-5 text-lato-primary">
                        <input style="color: #575962;" type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Password">
                        <label for="password">Konfirmasi password</label>
                        <div class="invalid-feedback"></div>
                    </div>
                    <button type="submit" id="btnRegister" class="btn btn-success w-100 py-3 rounded-5 text-lato-secondary">REGISTER</button>
                    <div class="text-lato-primary text-center mt-3" style="font-size: 14px;">
                        <span>Sudah punya akun? <a href="/login" class="text-primary text-decoration-none">Login di sini</a></span>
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
                $('.custom-alert').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);

            function validateField(selector, condition) {
                if (condition) {
                    $(selector).removeClass('is-invalid');
                } else {
                    $(selector).addClass('is-invalid');

                    if ($(selector).attr('id') === 'email') {
                        $(selector).siblings('.invalid-feedback').text('*Email tidak valid');
                    } else if ($(selector).attr('id') === 'fullname') {
                        $(selector).siblings('.invalid-feedback').text('*Nama lengkap tidak boleh kosong');
                    } else if ($(selector).attr('id') === 'password') {
                        $(selector).siblings('.invalid-feedback').text('*Password harus mengandung minimal 8 karakter, termasuk huruf besar, huruf kecil, angka, dan simbol');
                    } else if ($(selector).attr('id') === 'confirm_password') {
                        $(selector).siblings('.invalid-feedback').text('*Konfirmasi password tidak cocok');
                    }
                }
            }

            $('#fullname').on('input', function() {
                const val = $(this).val().trim();
                validateField(this, val.length > 0);
            });

            $('#email').on('input', function() {
                const val = $(this).val().trim();
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                validateField(this, emailPattern.test(val));
            });

            $('#password').on('input', function() {
                const val = $(this).val();
                const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

                validateField(this, regex.test(val));
            });

            $('#confirm_password').on('input', function() {
                const val = $(this).val();
                const password = $('#password').val();
                validateField(this, val === password);
            });

            $('#registerForm').on('submit', function(e) {
                let isValid = true;
                $('#registerForm input').each(function() {
                    if ($(this).hasClass('is-invalid')) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else if (!$(this).val()) {
                        isValid = false;
                        if ($(this).attr('id') === 'fullname') {
                            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('*Nama lengkap tidak boleh kosong');
                        } else if ($(this).attr('id') === 'email') {
                            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('*Email tidak boleh kosong');
                        } else if ($(this).attr('id') === 'password') {
                            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('*Password tidak boleh kosong');
                        } else if ($(this).attr('id') === 'confirm_password') {
                            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('*Konfirmasi password tidak boleh kosong');
                        }
                    }
                });

                if (!isValid) e.preventDefault();

                const btn = $('#btnRegister');
                btn.prop('disabled', true);
                btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mendaftarkan...');
            });
        });
    </script>
</body>

</html>