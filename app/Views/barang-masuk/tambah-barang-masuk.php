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
                <h4 class="text-lato-primary fs-5">Entri Data Barang Masuk</h4>
            </div>
        </div>
        <form id="dataBarangForm" action="<?= base_url('/barang-masuk/simpan') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="card-body row pb-4">
                <div class="col-5">
                    <div class="form-grup p-2">
                        <label for="tanggal_masuk" class="form-label text-lato-primary">Tanggal Barang Masuk<span class="text-danger">*</span></label>
                        <input type="date" class="form-control py-2 text-lato-primary" id="tanggal_masuk" disabled>
                        <input type="hidden" id="tgl_masuk" name="tanggal_masuk">
                    </div>
                    <div class="form-grup p-2">
                        <label for="barang" class="form-label text-lato-primary">Barang<span class="text-danger">*</span></label>
                        <select id="barang" class="form-select select2 text-lato-primary" name="barang" style="width:100%"></select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="jumlah_masuk" class="form-label text-lato-primary">Jumlah Masuk<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="jumlah_masuk" name="jumlah_masuk" autocomplete="off">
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

        $('#barang').select2({
            theme: 'bootstrap4',
            minimumResultsForSearch: Infinity, // nonaktifkan search
            ajax: {
                url: '/master-data/barang/search',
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
            placeholder: 'Pilih Barang',
        });

        //buatkan validasi untuk input barang dan jumlah masuk dilarang kosong
        $('#jumlah_masuk').on('input', function() {
            const val = $(this).val().trim();
            if (val.length > 0) {
                $(this).removeClass('is-invalid');
            } else {
                $(this).addClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('Jumlah masuk tidak boleh kosong');
            }
        });

        $('#barang').on('select2:select', function(e) {
            const data = e.params.data;
            if (data.id === '') {
                $(this).addClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('Barang tidak boleh kosong');
            } else {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('');
            }
        });

        $('#dataBarangForm').on('submit', (e) => {
            let isValid = true;

            // Validasi barang
            if (!$('#barang').val()) {
                $('#barang').addClass('is-invalid');
                $('#barang').siblings('.invalid-feedback').text('Barang tidak boleh kosong');
                isValid = false;
            } else {
                $('#barang').removeClass('is-invalid');
                $('#barang').siblings('.invalid-feedback').text('');
            }

            // Validasi jumlah masuk
            if (!$('#jumlah_masuk').val().trim()) {
                $('#jumlah_masuk').addClass('is-invalid');
                $('#jumlah_masuk').siblings('.invalid-feedback').text('Jumlah masuk tidak boleh kosong');
                isValid = false;
            } else {
                $('#jumlah_masuk').removeClass('is-invalid');
                $('#jumlah_masuk').siblings('.invalid-feedback').text('');
            }

            if (!isValid) {
                return e.preventDefault();
            }

            const btn = $('#btnSimpan');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
        })
    });
</script>
<?= $this->endSection(); ?>