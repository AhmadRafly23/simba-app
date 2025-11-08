<?= $this->extend("layouts/main.php"); ?>

<?= $this->section("customstylesheet"); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet">

<style>
    .select2-search--dropdown {
        display: none !important;
    }

    .select2-container--bootstrap4 .select2-results__option--highlighted {
        background-color: #028d78 !important;
        color: #fff !important;
    }

    .select2-container--bootstrap4 .select2-results__option[aria-selected="true"] {
        background-color: #028d78 !important;
        color: #fff !important;
    }

    .select2-container--bootstrap4.select2-container--focus .select2-selection {
        border-color: #028d78 !important;
        box-shadow: none !important;
    }

    .select2-container--bootstrap4.select2-container--focus.select2-container--open .select2-selection {
        border-bottom: 1px solid #028d78 !important;
    }

    .select2-results {
        color: #575962 !important;
    }


    .select2-container--bootstrap4 .select2-selection--single {
        padding-top: 4px;
        padding-bottom: 4px;
        height: auto !important;
        display: flex;
        align-items: center;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Entri Data User</h4>
            </div>
        </div>
        <form id="dataUserForm" action="<?= base_url('/master-data/user/simpan') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="card-body row pb-4">
                <div class="col-5">
                    <div class="form-grup p-2">
                        <label for="fullname" class="form-label text-lato-primary">Nama Lengkap<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="fullname" name="fullname" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="email" class="form-label text-lato-primary">Email<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="email" name="email" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="role" class="form-label text-lato-primary">Role<span class="text-danger">*</span></label>
                        <select id="role" class="form-select select2 text-lato-primary" name="role" style="width:100%"></select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="password" class="form-label text-lato-primary">Password<span class="text-danger">*</span></label>
                        <input type="password" class="form-control py-2 text-lato-primary" id="password" name="password" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            </div>
            <div class="card-action border-top p-4 d-flex justify-content-start">
                <button type="submit" id="btnSimpan" class="btn btn-pill btn-success text-lato-secondary me-2">Simpan</button>
                <button type="button" class="btn btn-pill btn-secondary text-lato-secondary" onclick="window.history.back()">Batal</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script>
    $(document).ready(function() {
        const now = new Date();
        const todayLocal = now.getFullYear() + '-' +
            String(now.getMonth() + 1).padStart(2, '0') + '-' +
            String(now.getDate()).padStart(2, '0');

        $('#tanggal_masuk').val(todayLocal);
        $('#tgl_masuk').val(todayLocal);

        $('#role').select2({
            theme: 'bootstrap4',
            minimumResultsForSearch: Infinity, // nonaktifkan search
            ajax: {
                url: '/role/search',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: '', // kosongkan search
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    return {
                        results: data.items,
                        pagination: {
                            more: data.hasMore
                        }
                    };
                },
                cache: true
            },
            placeholder: 'Pilih Role',
        });

        function validateField(selector, condition) {
            if (condition) {
                $(selector).removeClass('is-invalid');
            } else {
                $(selector).addClass('is-invalid');

                if ($(selector).attr('id') === 'email') {
                    $(selector).siblings('.invalid-feedback').text('Email tidak valid');
                } else if ($(selector).attr('id') === 'fullname') {
                    $(selector).siblings('.invalid-feedback').text('Nama lengkap tidak boleh kosong');
                } else if ($(selector).attr('id') === 'password') {
                    $(selector).siblings('.invalid-feedback').text('Password harus mengandung minimal 8 karakter, termasuk huruf besar, huruf kecil, angka, dan simbol');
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

        $('#role').on('change', function() {
            const val = $(this).val();
            validateField(this, val !== null && val !== '');
        });

        $('#password').on('input', function() {
            const val = $(this).val();
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

            validateField(this, regex.test(val));
        });

        $('#dataUserForm').on('submit', function(e) {
            let isValid = true;
            $('#dataUserForm input').each(function() {
                if ($(this).hasClass('is-invalid')) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else if (!$(this).val()) {
                    isValid = false;
                    if ($(this).attr('id') === 'fullname') {
                        $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Nama lengkap tidak boleh kosong');
                    } else if ($(this).attr('id') === 'email') {
                        $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Email tidak boleh kosong');
                    } else if ($(this).attr('id') === 'password') {
                        $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Password tidak boleh kosong');
                    }
                }
            });

            //validasi select role
            if ($('#role').hasClass('is-invalid') || !$('#role').val()) {
                isValid = false;
                $('#role').addClass('is-invalid').siblings('.invalid-feedback').text('Role tidak boleh kosong');
            } else {
                $('#role').removeClass('is-invalid');
            }

            if (!isValid) e.preventDefault();

            const btn = $('#btnRegister');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mendaftarkan...');
        });
    });
</script>
<?= $this->endSection(); ?>