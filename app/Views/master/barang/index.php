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
                <h4 class="text-lato-primary fs-5">Data Barang</h4>
            </div>
        </div>
        <div class="card-body p-4">
            <table id="dataBarangTable" class="table table-hover table-bordered table-striped nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-lato-primary" style="width: 10%;">No</th>
                        <th class="text-lato-primary">Kode Barang</th>
                        <th class="text-lato-primary">Nama Barang</th>
                        <th class="text-lato-primary">Stok</th>
                        <th class="text-lato-primary">Satuan</th>
                        <th class="text-lato-primary">Aksi</th>
                    </tr>
                </thead>
            </table>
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

        $('#dataBarangTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,
            order: [],
            responsive: true,
            ajax: {
                url: '<?= site_url('master-data/barang/list') ?>',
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
                    data: 'kd_barang'
                },
                {
                    data: 'nama_barang'
                },
                {
                    data: 'stock',
                },
                {
                    data: 'satuan',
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
                    className: 'text-lato-primary align-middle'
                },
                {
                    targets: 2,
                    className: 'text-lato-primary align-middle'
                },
                {
                    targets: 3,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 4,
                    className: 'text-lato-primary align-middle'
                },
                {
                    targets: 5,
                    orderable: false,
                    searchable: false,
                    className: 'text-lato-primary text-center align-middle'
                }
            ]
        });

        $(document).on('submit', '.form-hapus-barang', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data barang akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection(); ?>