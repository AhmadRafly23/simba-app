<?= $this->extend("layouts/main.php"); ?>

<?= $this->section("customstylesheet"); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?= base_url('/assets/css/custom-datatable.css') ?>" rel="stylesheet">
<?= $this->endSection(); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Data History Permohonan Barang</h4>
            </div>
        </div>
        <div class="card-body p-4">
            <table id="dataHistoryPermohonan" class="table table-hover table-bordered table-striped nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-lato-primary" style="width: 10%;">No</th>
                        <th class="text-lato-primary">Kode Permohonan</th>
                        <th class="text-lato-primary">Tanggal Permohonan</th>
                        <th class="text-lato-primary">Status</th>
                        <th class="text-lato-primary">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header px-4">
                <h5 class="modal-title text-lato-primary" id="detailModalLabel">Detail Permohonan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-lato-primary">Kode Permohonan:</strong>
                        <span id="modalKode" class="text-lato-primary"></span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-lato-primary">Tanggal Permohonan:</strong>
                        <span id="modalTanggal" class="text-lato-primary"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-lato-primary">User Pengaju:</strong>
                        <span id="modalPengaju" class="text-lato-primary"></span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-lato-primary">Status:</strong>
                        <span id="modalStatus" class="text-lato-primary"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-lato-primary">Catatan:</strong>
                        <p id="modalNote" class="text-lato-primary"></p>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-lato-primary">User Approval:</strong>
                        <span id="modalApproval" class="text-lato-primary"></span>
                    </div>
                </div>
                <div>
                    <strong class="text-lato-primary">Detail Barang:</strong>
                    <ul id="modalDetail" class="ps-3 text-lato-primary"></ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let csrfName = '<?= csrf_token() ?>';
        let csrfHash = '<?= csrf_hash() ?>';

        const table = $('#dataHistoryPermohonan').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,
            order: [],
            responsive: true,
            ajax: {
                url: '<?= site_url('history-permohonan-user/list') ?>',
                type: 'POST',
                data: function(d) {
                    d[csrfName] = csrfHash;
                    return d;
                },
                dataSrc: function(json) {
                    csrfHash = json[csrfName];
                    $('#logout-form input[name="<?= csrf_token() ?>"]').val(csrfHash);
                    return json.data;
                },
                error: function(xhr, error, thrown) {
                    console.error('AJAX Error:', error);
                }
            },
            columns: [
                { data: 'no' },
                { data: 'kd_permohonan' },
                { data: 'tanggal_permohonan' },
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
                { data: 'aksi' }
            ],
            columnDefs: [
                { targets: 0, orderable: false, searchable: false, className: 'text-lato-primary text-center align-middle' },
                { targets: 1, className: 'text-lato-primary align-middle' },
                { targets: 2, className: 'text-lato-primary align-middle' },
                { targets: 3, orderable: false, searchable: false, className: 'text-lato-primary text-center align-middle' },
                { targets: 4, orderable: false, searchable: false, className: 'text-lato-primary text-center align-middle' }
            ]
        });

        // Event listener untuk tombol detail
        $(document).on('click', '.btn-detail', function() {
            const kdPermintaan = $(this).data('id');

            $.get(`/history-permohonan-user/detail/${kdPermintaan}`, function(response) {
                if (response && response.header && response.details) {
                    const data = response;

                    // Set konten modal sesuai elemen ID yang benar
                    $('#modalKode').text(data.header.kd_permohonan);
                    $('#modalTanggal').text(data.header.tanggal_permohonan);
                    $('#modalStatus').text(data.header.status.charAt(0).toUpperCase() + data.header.status.slice(1));
                    $('#modalApproval').text(data.header.approval_by ?? '-');
                    $('#modalPengaju').text(data.header.pengaju ?? '-');
                    $('#modalNote').text(data.header.catatan ?? '-');

                    // Isi detail barang
                    const detailList = $('#modalDetail');
                    detailList.empty();

                    data.details.forEach((item, index) => {
                        const listItem = `<li>${item.nama_barang} - ${item.jumlah} ${item.satuan}</li>`;
                        detailList.append(listItem);
                    });

                    // Tampilkan modal
                    $('#detailModal').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal memuat data detail permintaan.'
                    });
                }
            }).fail(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat mengambil data.'
                });
            });
        });
    });
</script>
<?= $this->endSection(); ?>
