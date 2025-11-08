<?= $this->extend('layouts/main.php') ?>

<?= $this->section('content') ?>
<div class="pb-4">
  <div class="card border-0 p-4 shadow">
    <div class="card-header bg-white py-3">
      <div class="card-title">
        <h4 class="text-lato-primary fs-5">Profil User</h4>
      </div>
    </div>
    <div class="card-body d-flex justify-content-between align-items-center">
      <div class="flex-fill">
        <h4 class="text-lato-primary fs-5 mb-1"><?= esc($user['full_name']) ?></h4>
        <p class="mb-1 text-muted">Email: <?= esc($user['email'] ?? '-') ?></p>
        <p class="mb-1 text-muted">Role: <?= ucfirst(esc($user['nama_role']) ?? '-') ?></p>
        <div class="mt-3">
          <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#ubahPasswordModal">
            <i class="bi bi-key"></i> Ubah Password
          </button>
        </div>
      </div>
      <div class="text-center">
        <img src="<?= $user['avatar'] ? base_url('uploads/' . $user['avatar']) : base_url('assets/images/avatar_default.png'); ?>" class="rounded-circle shadow" style="object-fit: cover;" width="120" height="120" alt="Avatar">
        <div class="mt-3">
          <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#ubahAvatarModal">
            <i class="bi bi-image"></i> Ubah Avatar
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ubah Password -->
<div class="modal fade" id="ubahPasswordModal" tabindex="-1" aria-labelledby="ubahPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formPassword" action="<?= base_url('/profile/ubah-password') ?>" method="post" class="modal-content text-lato-primary">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Ubah Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="oldPassword" class="form-label">Password Lama</label>
          <input type="password" id="oldPassword" name="old_password" class="form-control">
          <!-- <small id="oldPasswordError" class="text-danger"></small> -->
          <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
          <label for="newPassword" class="form-label">Password Baru</label>
          <input type="password" id="newPassword" name="new_password" class="form-control">
          <!-- <small id="newPasswordError" class="text-danger"></small> -->
          <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
          <label for="confirmPassword" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" id="confirmPassword" name="confirm_password" class="form-control">
          <!-- <small id="confirmPasswordError" class="text-danger"></small> -->
          <div class="invalid-feedback"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success text-lato-secondary">Simpan</button>
        <button type="button" class="btn btn-secondary text-lato-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Ubah Avatar -->
<div class="modal fade" id="ubahAvatarModal" tabindex="-1" aria-labelledby="ubahAvatarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAvatar" action="<?= base_url('/profile/ubah-avatar') ?>" method="post" enctype="multipart/form-data" class="modal-content text-lato-primary">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Ubah Avatar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="avatar" class="form-label text-lato-primary">Pilih Gambar (JPG/PNG, maks 1MB)</label>
          <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png" class="form-control text-lato-primary">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success text-lato-secondary">Simpan</button>
        <button type="button" class="btn btn-secondary text-lato-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section("customscript"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  $(document).ready(function() {
    function validateField(selector, condition) {
      if (condition) {
        $(selector).removeClass('is-invalid');
      } else {
        $(selector).addClass('is-invalid');

        if ($(selector).attr('id') === 'oldPassword') {
          $(selector).siblings('.invalid-feedback').text('Password lama tidak boleh kosong');
        } else if ($(selector).attr('id') === 'newPassword') {
          $(selector).siblings('.invalid-feedback').text('Password baru harus mengandung minimal 8 karakter, termasuk huruf besar, huruf kecil, angka, dan simbol');
        } else if ($(selector).attr('id') === 'confirmPassword') {
          $(selector).siblings('.invalid-feedback').text('Konfirmasi password tidak cocok');
        }
      }
    }

    $('#oldPassword').on('input', function() {
      const val = $(this).val().trim();
      validateField(this, val.length > 0);
    });

    $('#newPassword').on('input', function() {
      const val = $(this).val();
      const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
      validateField(this, regex.test(val));
    });

    $('#confirmPassword').on('input', function() {
      const val = $(this).val();
      const password = $('#newPassword').val();
      validateField(this, val === password);
    });

    $('#formPassword').on('submit', function(e) {
      let isValid = true;
      $('#formPassword input').each(function() {
        if ($(this).hasClass('is-invalid')) {
          isValid = false;
          $(this).addClass('is-invalid');
        } else if (!$(this).val()) {
          isValid = false;
          if ($(this).attr('id') === 'oldPassword') {
            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Password lama tidak boleh kosong');
          } else if ($(this).attr('id') === 'newPassword') {
            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Password baru tidak boleh kosong');
          } else if ($(this).attr('id') === 'confirmPassword') {
            $(this).addClass('is-invalid').siblings('.invalid-feedback').text('Konfirmasi password tidak boleh kosong');
          }
        }
      });

      if (!isValid) e.preventDefault();

      const btn = $('#btnRegister');
      btn.prop('disabled', true);
      btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mendaftarkan...');
    });

    $('#ubahPasswordModal').on('hidden.bs.modal', function() {
      // Reset input
      $('#oldPassword').val('');
      $('#newPassword').val('');
      $('#confirmPassword').val('');

      // Hapus pesan error
      $('#oldPassword').removeClass('is-invalid').siblings('.invalid-feedback').text('');
      $('#newPassword').removeClass('is-invalid').siblings('.invalid-feedback').text('');
      $('#confirmPassword').removeClass('is-invalid').siblings('.invalid-feedback').text('');
    });

    $('#avatar').on('change', function() {
      const file = this.files[0];
      const allowedTypes = ['image/jpeg', 'image/png'];
      const maxSize = 1 * 1024 * 1024; // 1 MB

      if (!file) {
        return;
      }

      if (!allowedTypes.includes(file.type)) {
        Swal.fire({
          icon: 'warning',
          title: 'Tipe file tidak didukung',
          text: 'Harap unggah file dengan tipe JPG atau PNG',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK',
          customClass: {
            title: 'text-lato-primary fs-4',
            htmlContainer: 'text-lato-primary fs-6'
          }
        });
        $(this).val('');
        return;
      }

      if (file.size > maxSize) {
        Swal.fire({
          icon: 'warning',
          title: 'Ukuran file terlalu besar',
          text: 'Maksimal ukuran file adalah 1 MB',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK',
          customClass: {
            title: 'text-lato-primary fs-4',
            htmlContainer: 'text-lato-primary fs-6'
          }
        });
        $(this).val('');
        return;
      }
    });

    $('#formAvatar').on('submit', function(e){
      if(!$('#avatar').val()) {
         e.preventDefault();

        Swal.fire({
          icon: 'warning',
          title: 'Pilih Gambar',
          text: 'Harap pilih gambar untuk diunggah',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK',
          customClass: {
            title: 'text-lato-primary fs-4',
            htmlContainer: 'text-lato-primary fs-6'
          }
        });
        return;
      }
    });

    $('#ubahAvatarModal').on('hidden.bs.modal', function() {
      // Reset input
      $('#avatar').val('');
    });
  });
</script>
<?= $this->endSection(); ?>