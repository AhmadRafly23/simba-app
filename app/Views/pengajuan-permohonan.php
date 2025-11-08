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
        padding-top: 3px;
        padding-bottom: 3px;
        height: auto !important;
        display: flex;
        align-items: center;
    }

    .stok-display{
        background-color: #e9ecef;
        color: #575962;
        border: 1px solid #dee2e6;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Entri Permohonan Barang</h4>
            </div>
        </div>
        <form id="permohonanForm" action="<?= base_url('/pengajuan-permohonan/simpan') ?>" method="post">
            <?= csrf_field(); ?>
            <div class="card-body pb-4">
                <div class="row border-bottom pb-3 mx-2">
                    <div class="col-7 ps-0">
                        <div class="form-grup py-2">
                            <label for="id_permohonan" class="form-label text-lato-primary">Kode Permohonan<span class="text-danger">*</span></label>
                            <input type="text" class="form-control py-2 text-lato-primary" disabled value="<?= $kd_permohonan; ?>">
                            <input type="hidden" name="kd_permohonan" value="<?= $kd_permohonan ?>">
                        </div>
                    </div>
                    <div class="col-5 pe-0">
                        <div class="form-grup py-2">
                            <label for="tanggal_permohonan" class="form-label text-lato-primary">Tanggal Permohonan<span class="text-danger">*</span></label>
                            <input type="date" class="form-control py-2 text-lato-primary" id="tanggal_permohonan" disabled>
                            <input type="hidden" id="tgl_permohonan" name="tanggal_permohonan">
                        </div>
                    </div>
                </div>
                <div class="row pt-4 mx-2">
                    <div id="detail-wrapper">
                        <!-- First Row (initial) -->
                        <div class="row g-3 align-items-end detail-row">
                            <div class="col-md-6 ps-0">
                                <label class="form-label text-lato-primary">Barang<span class="text-danger">*</span></label>
                                <select name="barang_id[]" class="form-select barang-select" style="width: 100%;"></select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-lato-primary">Jumlah Permintaan<span class="text-danger">*</span></label>
                                <input type="number" name="jumlah[]" class="form-control py-2 text-lato-primary" min="1">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-lato-primary">Stok Tersedia</label>
                                <input type="text" class="form-control py-2 text-lato-primary stok-display" readonly>
                            </div>
                            <div class="col-md-2 text-end pe-0">
                                <button type="button" class="btn btn-danger btn-remove d-none"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mx-3 mt-4">
                    <button type="button" class="btn btn-outline-primary py-2 rounded-1" id="btn-tambah-barang">
                        <i class="bi bi-plus"></i> Tambah Barang
                    </button>
                </div>
            </div>
            <div class="card-action border-top p-4 d-flex justify-content-start">
                <button type="submit" id="btnSimpan" class="btn btn-pill btn-success text-lato-secondary me-2">Simpan</button>
                <button type="button" class="btn btn-pill btn-secondary text-lato-secondary" onclick="window.history.back()">Batal</button>
            </div>
        </form>
    </div>
</div>

<template id="template-detail-row">
    <div class="row g-3 align-items-end detail-row mt-2">
        <div class="col-md-6 ps-0">
            <label class="form-label text-lato-primary">Barang<span class="text-danger">*</span></label>
            <select name="barang_id[]" class="form-select barang-select" style="width: 100%;"></select>
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-md-2">
            <label class="form-label text-lato-primary">Jumlah Permintaan<span class="text-danger">*</span></label>
            <input type="number" name="jumlah[]" class="form-control py-2 text-lato-primary" min="1">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-md-2">
            <label class="form-label text-lato-primary">Stok Tersedia</label>
            <input type="text" class="form-control py-2 text-lato-primary stok-display" readonly>
        </div>
        <div class="col-md-2 text-end pe-0">
            <button type="button" class="btn btn-danger btn-remove"><i class="bi bi-trash"></i></button>
        </div>
    </div>
</template>

<?= $this->endSection(); ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function initSelect2Barang(container) {
        container.find('.barang-select').select2({
            theme: 'bootstrap4',
            placeholder: 'Pilih barang',
            ajax: {
                url: '/master-data/barang/search', // Sesuaikan dengan route controller-mu
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.items,
                        pagination: {
                            more: data.hasMore
                        }
                    };
                },
                cache: true
            }
        });
    }

    $(document).ready(function() {
        initSelect2Barang($('.detail-row'));

        const now = new Date();
        const todayLocal = now.getFullYear() + '-' +
            String(now.getMonth() + 1).padStart(2, '0') + '-' +
            String(now.getDate()).padStart(2, '0');

        $('#tanggal_permohonan').val(todayLocal);
        $('#tgl_permohonan').val(todayLocal);

        // Tambah row
        $('#btn-tambah-barang').on('click', function() {
            const template = $('#template-detail-row').html();
            const newRow = $(template);
            $('#detail-wrapper').append(newRow);
            initSelect2Barang(newRow);
        });

        // Hapus row
        $(document).on('click', '.btn-remove', function() {
            $(this).closest('.detail-row').remove();
        });

        // Cek duplikat barang
        $(document).on('change', 'select[name="barang_id[]"]', function() {
            const currentVal = $(this).val();
            const allSelected = $('select[name="barang_id[]"]').map(function() {
                return $(this).val();
            }).get();

            if (allSelected.filter(v => v === currentVal).length > 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Barang duplikat',
                    text: 'Barang sudah dipilih sebelumnya. Silakan pilih barang lain.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    customClass: {
                        title: 'text-lato-primary fs-4',
                        htmlContainer: 'text-lato-primary fs-6'
                    }
                });

                $(this).val(null).trigger('change');
            }
        });

        // Ambil stok berdasarkan barang
        $(document).on('change', 'select[name="barang_id[]"]', function() {
            const select = $(this);
            const idBarang = select.val();
            const row = select.closest('.detail-row');
            const jumlahInput = row.find('input[name="jumlah[]"]');
            const stokInput = row.find('.stok-display');

            if (idBarang) {
                $.get(`/master-data/barang/stok/${idBarang}`, function(res) {
                    stokInput.val(res.stok);

                    if (res.stok <= 0) {
                        jumlahInput.prop('disabled', true);
                        jumlahInput.val('');
                        jumlahInput.attr('placeholder', 'Stok habis');
                        jumlahInput.removeAttr('max');
                    } else {
                        jumlahInput.prop('disabled', false);
                        jumlahInput.attr('max', res.stok);
                        jumlahInput.removeAttr('placeholder');
                    }
                });
            } else {
                stokInput.val('');
                jumlahInput.prop('disabled', false);
                jumlahInput.removeAttr('max');
                jumlahInput.removeAttr('placeholder');
            }
        });

        $('#permohonanForm').on('submit', function(e) {
            let isValid = true;

            $('.detail-row').each(function() {
                const stok = parseInt($(this).find('.stok-display').val());
                const barangId = $(this).find('select[name="barang_id[]"]').val();
                const jumlahInput = $(this).find('input[name="jumlah[]"]').val();

                if (barangId && (isNaN(stok) || stok <= 0)) {
                    isValid = false;
                }

                if (!barangId) {
                    isValid = false;
                }

                if (!jumlahInput || parseInt(jumlahInput) < 1) {
                    isValid = false; 
                }
            });

            if (!isValid) {
                e.preventDefault();

                Swal.fire({
                    icon: 'error',
                    title: 'Stok kosong',
                    text: 'Pastikan semua barang yang dipilih memiliki stok yang cukup dan data tidak boleh kosong',
                    customClass: {
                        title: 'text-lato-primary fs-4',
                        htmlContainer: 'text-lato-primary fs-6'
                    }
                });
            }else{
                const btn = $('#btnSimpan');
                btn.prop('disabled', true);
                btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
            }
        });
    });
</script>
<?= $this->endSection(); ?>