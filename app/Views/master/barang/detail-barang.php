<?= $this->extend("layouts/main.php") ?>

<?= $this->section("content") ?>
<div class="pb-4">
  <div class="card shadow border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 px-4">
      <h4 class="text-lato-primary fs-5 mb-0">Detail Barang</h4>
      <a href="<?= base_url('master-data/barang') ?>" class="text-decoration-none text-lato-primary d-inline-flex align-items-center" style="font-weight: 600;">
        <i class="bi bi-arrow-left fs-5 me-2"></i> Kembali
      </a>
    </div>
    <div class="card-body row g-4 py-4">
      <div class="col-md-5 text-center d-flex align-items-center justify-content-center">
        <img src="<?= $barang['image'] ? base_url('uploads/' . $barang['image']) : base_url('assets/images/no-image.png'); ?>" class="img-fluid rounded shadow-sm" style="max-height: 300px; max-width: 300px" alt="Foto Barang">
      </div>
      <div class="col-md-7">
        <table class="table table-borderless">
          <tr>
            <th class="text-muted text-lato-primary" style="width: 40%">ID Barang</th>
            <td class="text-lato-primary fw-semibold">: <?= $barang['kd_barang'] ?></td>
          </tr>
          <tr>
            <th class="text-muted text-lato-primary">Nama Barang</th>
            <td class="text-lato-primary">: <?= $barang['nama_barang'] ?></td>
          </tr>
          <tr>
            <th class="text-muted text-lato-primary">Jenis</th>
            <td class="text-lato-primary">: <?= $barang['jenis_barang'] ?></td>
          </tr>
          <tr>
            <th class="text-muted text-lato-primary">Satuan</th>
            <td class="text-lato-primary">: <?= $barang['satuan'] ?></td>
          </tr>
          <tr>
            <th class="text-muted text-lato-primary">Stok Tersedia</th>
            <td class="text-lato-primary">: <?= $barang['stock'] ?> <?= $barang['satuan'] ?></td>
          </tr>
          <tr>
            <th class="text-muted text-lato-primary">Tanggal Input</th>
            <td class="text-lato-primary">: <?= date('d-m-Y', strtotime($barang['created_at'])) ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>