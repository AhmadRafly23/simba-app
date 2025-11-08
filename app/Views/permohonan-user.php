<?= $this->extend("layouts/main.php"); ?>

<?= $this->section("customstylesheet"); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="<?= base_url('/assets/css/custom-datatable.css') ?>" rel="stylesheet">
<style>
    /* Border saat select focus */
    .select2-container--default .select2-selection--single {
        height: 42px;
        border: 2px solid #ccc;
        border-radius: 6px;
        padding: 6px 12px;
        transition: border-color 0.3s ease;
    }

    .select2-container--default .select2-selection--single:focus,
    .select2-container--default .select2-selection--single.select2-selection--focus,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #028d78 !important;
        outline: none;
    }

    /* Ubah warna hover saat arahkan ke item */
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #028d78 !important;
        color: white;
    }

    /* Tambahkan padding ke semua item */
    .select2-results__option {
        padding: 10px 15px;
    }

    /* Tambahkan style ke select2-container agar tidak terlalu tinggi */
    .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
        height: 100%;
    }

    .select2-search--dropdown {
        display: none !important;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Data Permohonan User</h4>
            </div>
        </div>
        <div class="card-body p-4">
            <table id="dataBarangMasukTable" class="table table-hover table-bordered table-striped nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-lato-primary text-center" style="width: 10%;">No</th>
                        <th class="text-lato-primary text-center">Kode Permintaan</th>
                        <th class="text-lato-primary text-center">Tanggal</th>
                        <th class="text-lato-primary text-center">Pemohon</th>
                        <th class="text-lato-primary text-center">Status</th>
                        <th class="text-lato-primary text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Approve/Reject -->
<div class="modal fade" id="modalApprove" tabindex="-1" aria-labelledby="modalApproveLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form id="formApproval" action="<?= site_url('permohonan-user/approve') ?>" method="post">
            <?= csrf_field(); ?>
            <input type="hidden" id="lastUpdate" name="lastUpdated">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-lato-primary fw-bold" id="modalApproveLabel">Tinjau Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-lato-primary">Kode Permohonan</label>
                        <input type="text" class="form-control text-lato-primary" id="kdPermohonan" disabled>
                        <input type="hidden" name="kodePermohonan" id="kodePermohonan">
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-lato-primary text-center">No</th>
                                    <th class="text-lato-primary text-center">Nama Barang</th>
                                    <th class="text-lato-primary text-center">Jumlah</th>
                                    <th class="text-lato-primary text-center">Satuan</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyDetail">
                                <!-- Baris data akan diisi oleh JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label text-lato-primary">Status Permohonan<span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-control text-lato-primary" style="width: 100%;">
                            <option disabled selected>Pilih salah satu</option>
                            <option value="disetujui">Approved</option>
                            <option value="ditolak">Rejected</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-lato-primary">Catatan (opsional)</label>
                        <textarea class="form-control text-lato-primary" id="catatanApproval" name="catatanApproval" rows="3" placeholder="Tambahkan komentar atau alasan"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="submit" class="btn btn-success">Kirim</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        let csrfName = '<?= csrf_token() ?>';
        let csrfHash = '<?= csrf_hash() ?>';

        $('#status').select2({
            placeholder: 'Pilih salah satu',
            width: '100%',
            dropdownParent: $('#modalApprove')
        });

        $('#dataBarangMasukTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,
            order: [],
            responsive: true,
            ajax: {
                url: '<?= site_url('permohonan-user/list') ?>',
                type: 'POST',
                data: function(d) {
                    // Tambahkan token CSRF
                    d[csrfName] = csrfHash;
                    return d;
                },
                dataSrc: function(json) {
                    // Refresh token setelah respon
                    csrfHash = json[csrfName];

                    $('#logout-form input[name="<?= csrf_token() ?>"]').val(csrfHash);
                    // Update token juga di form approval
                    $('#formApproval input[name="<?= csrf_token() ?>"]').val(csrfHash);


                    return json.data;
                },
                error: function(xhr, error, thrown) {
                    console.error('AJAX Error:', error);
                }
            },
            columns: [{
                    data: 'no'
                },
                {
                    data: 'kd_permohonan'
                },
                {
                    data: 'tanggal_permohonan',
                },
                {
                    data: 'full_name',
                },
                {
                    data: 'status',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            switch (data) {
                                case 'pending':
                                    return '<span class="badge text-lato-secondary p-2 bg-warning text-dark">Pending</span>';
                                case 'disetujui':
                                    return '<span class="badge text-lato-secondary p-2 bg-success">Disetujui</span>';
                                case 'ditolak':
                                    return '<span class="badge text-lato-secondary p-2 bg-danger">Ditolak</span>';
                                default:
                                    return data;
                            }
                        }
                        return data;
                    }
                },
                {
                    data: 'aksi',
                }
            ],
            columnDefs: [{
                    targets: 0,
                    orderable: false,
                    searchable: false,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 1,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 2,
                    className: 'text-lato-primary text-center align-middle',
                },
                {
                    targets: 3,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 4,
                    orderable: false,
                    searchable: false,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 5,
                    orderable: false,
                    searchable: false,
                    className: 'text-lato-primary text-center align-middle'
                }
            ]
        });

        $(document).on('click', '.btn-approve', function() {
            const kode = $(this).data('id');
            $('#kdPermohonan').val(kode);
            $('#kodePermohonan').val(kode);

            const tbody = $('#tbodyDetail');
            tbody.empty();


            $.get(`/history-permohonan/detail/${kode}`, function(res) {
                if (res && res.header && res.details) {
                    $('#lastUpdate').val(res.header.updated_at);
                    res.details.forEach((item, i) => {
                        tbody.append(`
                    <tr>
                        <td class="text-lato-primary text-center">${i + 1}</td>
                        <td class="text-lato-primary">${item.nama_barang}</td>
                        <td class="text-lato-primary">${item.jumlah}</td>
                        <td class="text-lato-primary">${item.satuan}</td>
                    </tr>`);
                    });

                    $('#statusApproval').val('');
                    $('#catatanApproval').val('');
                    $('#modalApprove').modal('show');
                }
            });
        });

    });
</script>
<?= $this->endSection(); ?>