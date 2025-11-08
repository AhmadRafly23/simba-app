<?= $this->extend("layouts/main.php"); ?>

<?= $this->section("content"); ?>
<div class="pb-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="card-title">
                <h4 class="text-lato-primary fs-5">Edit Data Barang</h4>
            </div>
        </div>
        <form id="editBarangForm" action="<?= base_url('/master-data/barang/update/' . $barang['kd_barang']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <input type="hidden" name="kd_barang" value="<?= $barang['kd_barang'] ?>">
            <div class="card-body row pb-4">
                <div class="col-7">
                    <div class="form-grup p-2">
                        <label for="kd_barang" class="form-label text-lato-primary">Kode Barang</label>
                        <input type="text" class="form-control py-2 text-lato-primary" disabled value="<?= $barang['kd_barang'] ?>">
                    </div>
                    <div class="form-grup p-2">
                        <label for="nama_barang" class="form-label text-lato-primary">Nama Barang<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="nama_barang" name="nama_barang" autocomplete="off" value="<?= esc($barang['nama_barang']) ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="jenis_barang" class="form-label text-lato-primary">Jenis Barang<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="jenis_barang" name="jenis_barang" autocomplete="off" value="<?= esc($barang['jenis_barang']) ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-grup p-2">
                        <label for="satuan" class="form-label text-lato-primary">Satuan<span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-2 text-lato-primary" id="satuan" name="satuan" autocomplete="off" value="<?= esc($barang['satuan']) ?>">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-grup p-2">
                        <label class="form-label text-lato-primary">Foto Barang</label>
                        <input type="file" accept=".jpg, .jpeg, .png" id="foto" name="foto" class="form-control text-lato-primary py-2" autocomplete="off">
                        <div class="card-body text-center shadow my-3">
                            <img style="max-height:200px" src="<?= base_url('uploads/' . $barang['image']) ?>" class="img-fluid foto-preview" alt="Foto Barang">
                        </div>
                        <small class="text-lato-primary" style="font-size: 12px; color: #01a68e!important;">
                            Keterangan : <br>
                            - Tipe file yang bisa diunggah adalah *.jpg atau *.png. <br>
                            - Ukuran file yang bisa diunggah maksimal 1 Mb. <br>
                            - Kosongkan jika tidak ingin mengganti foto.
                        </small>
                    </div>
                </div>
            </div>
            <div class="card-action border-top p-4 d-flex justify-content-start">
                <button type="submit" id="btnUpdate" class="btn btn-pill btn-success text-lato-secondary me-2">Simpan Perubahan</button>
                <button type="button" class="btn btn-pill btn-secondary text-lato-secondary" onclick="window.history.back()">Batal</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#nama_barang, #jenis_barang, #satuan').on('input', function() {
            const input = $(this);
            if (input.val().trim() === '') {
                input.addClass('is-invalid');
                input.next('.invalid-feedback').text('Field ini tidak boleh kosong.');
            } else {
                input.removeClass('is-invalid');
                input.next('.invalid-feedback').text('');
            }
        });

        $('#editBarangForm').on('submit', function(e) {
            let isValid = true;

            $('#nama_barang, #jenis_barang, #satuan').each(function() {
                if ($(this).val().trim() === '') {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').text('Field ini tidak boleh kosong');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').text('');
                }
            });

            if (!isValid) {
                e.preventDefault();
                return;
            }

            const btn = $('#btnUpdate');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
        });

        $('#foto').on('change', function() {
            const file = this.files[0];
            const previewImg = $('.foto-preview');
            const allowedTypes = ['image/jpeg', 'image/png'];
            const maxSize = 1 * 1024 * 1024;

            if (!file) return;

            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tipe file tidak didukung',
                    text: 'Harap unggah file JPG atau PNG.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                $(this).val('');
                return;
            }

            if (file.size > maxSize) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ukuran file terlalu besar',
                    text: 'Ukuran maksimal 1 MB.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
<?= $this->endSection(); ?>
