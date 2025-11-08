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
                <h4 class="text-lato-primary fs-5">Data Barang Masuk</h4>
            </div>
        </div>
        <div class="card-body p-4">
            <table id="dataBarangMasukTable" class="table table-hover table-bordered table-striped nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-lato-primary" style="width: 10%;">No</th>
                        <th class="text-lato-primary">Kode Barang</th>
                        <th class="text-lato-primary">Jumlah</th>
                        <th class="text-lato-primary">Tanggal Masuk</th>
                        <th class="text-lato-primary">Dibuat Oleh</th>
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

        $('#dataBarangMasukTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,
            order: [],
            responsive: true,
            ajax: {
                url: '<?= site_url('barang-masuk/list') ?>',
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
                    data: 'jumlah',
                },
                {
                    data: 'tanggal_barang_masuk',
                },
                {
                    data: 'full_name',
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
                    className: 'text-lato-primary align-middle',
                    orderable: false,
                    searchable: false,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 3,
                    className: 'text-lato-primary text-center align-middle'
                },
                {
                    targets: 4,
                    className: 'text-lato-primary align-middle'
                }
            ]
        });
    });
</script>
<?= $this->endSection(); ?>