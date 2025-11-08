<?= $this->extend("layouts/main.php"); ?>

<?= $this->section("customstylesheet"); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet">
<style>
    .select2-search--dropdown {
        display: none !important;
    }

    .select2-container--bootstrap4 .select2-results__option--highlighted,
    .select2-container--bootstrap4 .select2-results__option[aria-selected="true"] {
        background-color: #028d78 !important;
        color: #fff !important;
    }

    .select2-container--bootstrap4.select2-container--focus .select2-selection {
        border-color: #028d78 !important;
        box-shadow: none !important;
    }

    .select2-container--bootstrap4 .select2-selection--single {
        padding-top: 4px;
        padding-bottom: 4px;
        height: auto !important;
        display: flex;
        align-items: center;
    }

    ::placeholder {
        color:rgb(184, 185, 192) !important;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Edit Data User</h4>
            </div>
        </div>

        <form id="dataUserForm" action="<?= base_url('/master-data/user/update/' . $dataUser['id_user']) ?>" method="post">
            <?= csrf_field(); ?>
            <div class="card-body row pb-4">
                <div class="col-5">
                    <div class="form-grup p-2">
                        <label for="fullname" class="form-label text-lato-primary">Nama Lengkap<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="fullname" name="fullname" value="<?= esc($dataUser['full_name']) ?>" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-grup p-2">
                        <label for="email" class="form-label text-lato-primary">Email<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="email" name="email" value="<?= esc($dataUser['email']) ?>" autocomplete="off">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-grup p-2">
                        <label for="role" class="form-label text-lato-primary">Role<span class="text-danger">*</span></label>
                        <select id="role" class="form-select select2 text-lato-primary" name="role" style="width:100%">
                            <option value="<?= esc($dataUser['id_role']) ?>" selected><?= esc($dataUser['nama_role']) ?></option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-grup p-2">
                        <label for="password" class="form-label text-lato-primary">Password Baru</label>
                        <input type="password" class="form-control py-2 text-lato-primary" id="password" name="password" autocomplete="off" placeholder="Biarkan kosong jika tidak ingin mengubah">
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
    $(document).ready(function () {
        $('#role').select2({
            theme: 'bootstrap4',
            minimumResultsForSearch: Infinity,
            ajax: {
                url: '/role/search',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { search: '', page: params.page || 1 };
                },
                processResults: function (data) {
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

        function validateField(selector, condition, message) {
            if (condition) {
                $(selector).removeClass('is-invalid');
                $(selector).siblings('.invalid-feedback').text('');
            } else {
                $(selector).addClass('is-invalid');
                $(selector).siblings('.invalid-feedback').text(message);
            }
        }

        $('#fullname').on('input', function () {
            const val = $(this).val().trim();
            validateField(this, val.length > 0, 'Nama lengkap tidak boleh kosong');
        });

        $('#email').on('input', function () {
            const val = $(this).val().trim();
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            validateField(this, pattern.test(val), 'Email tidak valid');
        });

        $('#password').on('input', function () {
            const val = $(this).val();
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
            if (val.length === 0) {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('');
            } else {
                validateField(this, regex.test(val), 'Password harus minimal 8 karakter, dengan huruf besar, kecil, angka, dan simbol');
            }
        });

        $('#dataUserForm').on('submit', function (e) {
            let isValid = true;

            if (!$('#fullname').val().trim()) {
                isValid = false;
                $('#fullname').addClass('is-invalid').siblings('.invalid-feedback').text('Nama lengkap tidak boleh kosong');
            }

            const emailVal = $('#email').val().trim();
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!pattern.test(emailVal)) {
                isValid = false;
                $('#email').addClass('is-invalid').siblings('.invalid-feedback').text('Email tidak valid');
            }

            const passwordVal = $('#password').val();
            if (passwordVal.length > 0) {
                const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
                if (!regex.test(passwordVal)) {
                    isValid = false;
                    $('#password').addClass('is-invalid').siblings('.invalid-feedback').text('Password tidak valid');
                }
            }

            if (!$('#role').val()) {
                isValid = false;
                $('#role').addClass('is-invalid').siblings('.invalid-feedback').text('Role tidak boleh kosong');
            }

            if (!isValid) {
                e.preventDefault();
                return;
            }

            $('#btnSimpan').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...');
        });
    });
</script>
<?= $this->endSection(); ?>
