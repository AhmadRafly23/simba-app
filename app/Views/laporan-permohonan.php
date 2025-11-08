<?= $this->extend('layouts/main') ?>

<?= $this->section('customstylesheet') ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?= base_url('/assets/css/custom-datatable.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="pb-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
      <div class="card-title">
        <h4 class="text-lato-primary fs-5">Filter Laporan Permohonan</h4>
      </div>
    </div>
    <div class="card-body">
      <div class="row g-3 pb-4">
        <div class="col-md-4">
          <label class="form-label text-lato-primary">Tanggal Awal <span class="text-danger">*</span></label>
          <input type="date" id="tanggal_awal" class="form-control text-lato-primary py-2">
        </div>
        <div class="col-md-4">
          <label class="form-label text-lato-primary">Tanggal Akhir <span class="text-danger">*</span></label>
          <input type="date" id="tanggal_akhir" class="form-control text-lato-primary py-2">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-success py-2 text-lato-secondary" id="btnTampilkan">Tampilkan</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="laporanSection" class="bg-white p-4 rounded shadow d-none">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 text-lato-primary">Laporan Permohonan Disetujui</h5>
    <a id="btnExport" href="#" class="btn px-3 btn-warning text-lato-secondary rounded-5 shadow">
      <i class="bi bi-filetype-xls" style="font-size: 18px;"></i>
      Export
    </a>
  </div>
  <div class="p-4">
    <table id="laporanTable" class="table table-hover table-bordered table-striped nowrap w-100">
      <thead>
        <tr>
          <th class="text-lato-primary" style="width: 10%;">No</th>
          <th class="text-lato-primary">ID Permintaan</th>
          <th class="text-lato-primary">Tanggal</th>
          <th class="text-lato-primary">Nama Barang</th>
          <th class="text-lato-primary">Jumlah</th>
          <th class="text-lato-primary">Satuan</th>
          <th class="text-lato-primary">Pengaju</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('customscript') ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function() {
    let table;

    $('#btnTampilkan').on('click', function() {
      const tanggalAwal = $('#tanggal_awal').val();
      const tanggalAkhir = $('#tanggal_akhir').val();

      if (!tanggalAwal || !tanggalAkhir) {
        alert('Silakan pilih tanggal awal dan akhir terlebih dahulu.');
        $('#laporanSection').addClass('d-none');
        return;
      }

      // Tampilkan bagian laporan
      $('#laporanSection').removeClass('d-none');

      // Set URL export
      $('#btnExport').attr('href', `/laporan-permohonan/export?tgl_awal=${tanggalAwal}&tgl_akhir=${tanggalAkhir}`);

      // Hancurkan tabel lama jika ada
      if ($.fn.DataTable.isDataTable('#laporanTable')) {
        table.destroy();
      }

      // Inisialisasi DataTables
      table = $('#laporanTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: true,
        order: [],
        responsive: true,
        searching: false,
        ajax: {
          url: `/laporan-permohonan/list?tgl_awal=${tanggalAwal}&tgl_akhir=${tanggalAkhir}`,
          type: 'GET',
        },
        columns: [{
            data: 'no'
          },
          {
            data: 'kd_permintaan'
          },
          {
            data: 'tanggal'
          },
          {
            data: 'nama_barang'
          },
          {
            data: 'jumlah'
          },
          {
            data: 'satuan'
          },
          {
            data: 'pengaju'
          }
        ],
        columnDefs: [{
            targets: 0,
            orderable: false,
            searchable: false,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 1,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 2,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 3,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 4,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 5,
            className: 'text-lato-primary text-center align-middle'
          },
          {
            orderable: false,
            searchable: false,
            targets: 6,
            className: 'text-lato-primary text-center align-middle'
          },
        ]
      });
    });
  });
</script>
<?= $this->endSection() ?>