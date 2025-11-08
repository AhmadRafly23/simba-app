<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="w-100 bg-white shadow py-4 px-4 rounded-1 text-lato-primary d-flex align-items-center gap-2">
    <img src="<?= base_url('/assets/svg/panel_header_image.svg') ?>" alt="panel header image" class="img-fluid w-25 mb-3">
    <div>
        <h1 class="fs-4 text-black">Selamat Datang di <b>Sistem Informasi Manajemen Barang (SIMBA)</b></h1>
        <p class="mb-0" style="font-size: 14px;">Sistem ini dirancang untuk memudahkan pengelolaan permintaan barang dan inventaris di PT. Multi Jaya Maju. Silakan tekan tombol di bawah ini atau pilih menu di sidebar untuk mulai menggunakan sistem.</p>
        <div class="mt-3">
            <?php
            if (hasRole(3)) {
                echo '<a href="' . base_url('pengajuan-permohonan') . '" class="btn btn-success rounded-5 px-4 py-2 text-lato-secondary fw-semibold" style="font-size: 14px;">Mulai Permintaan Barang</a>';
            } elseif (hasRole(2)) {
                echo '<a href="' . base_url('permohonan-user') . '" class="btn btn-success rounded-5 px-4 py-2 text-lato-secondary fw-semibold" style="font-size: 14px;">Lihat Permohonan User</a>';
            } elseif (hasRole(1)) {
                echo '<a href="' . base_url('laporan-permohonan') . '" class="btn btn-success rounded-5 px-4 py-2 text-lato-secondary fw-semibold" style="font-size: 14px;">Lihat Laporan Permohonan</a>';
            }
            ?>
        </div>
    </div>
</div>

<?php if (hasRole(1)): ?>
    <div class="row my-5">
        <div class="col-6 px-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="col-icon d-flex justify-content-center align-items-center" style="height: 65px; width: 65px; border-radius: 5px; background: #ffad46;">
                        <i class="bi bi-copy fs-2 text-white"></i>
                    </div>
                    <div class="col">
                        <div class="card-category mb-1 text-lato-primary" style="font-size: 14px;">Jumlah Data Barang</div>
                        <div class="card-title mb-0 text-lato-primary text-black" style="font-size: 18px;"><?= esc($data['barang']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 px-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="col-icon d-flex justify-content-center align-items-center" style="height: 65px; width: 65px; border-radius: 5px; background: #31ce36;">
                        <i class="bi bi-folder2-open fs-2 text-white"></i>
                    </div>
                    <div class="col">
                        <div class="card-category mb-1 text-lato-primary" style="font-size: 14px;">Jumlah Permohonan Disetujui</div>
                        <div class="card-title mb-0 text-lato-primary text-black" style="font-size: 18px;"><?= esc($data['permohonan']); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (hasRole(2)): ?>
    <div class="row my-5">
        <div class="col-4 px-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="col-icon d-flex justify-content-center align-items-center" style="height: 65px; width: 65px; border-radius: 5px; background: #ffad46;">
                        <i class="bi bi-copy fs-2 text-white"></i>
                    </div>
                    <div class="col">
                        <div class="card-category mb-1 text-lato-primary" style="font-size: 14px;">Jumlah Data Barang</div>
                        <div class="card-title mb-0 text-lato-primary text-black" style="font-size: 18px;"><?= esc($data['barang']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 px-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="col-icon d-flex justify-content-center align-items-center" style="height: 65px; width: 65px; border-radius: 5px; background: #31ce36;">
                        <i class="bi bi-folder2-open fs-2 text-white"></i>
                    </div>
                    <div class="col">
                        <div class="card-category mb-1 text-lato-primary" style="font-size: 14px;">Jumlah Permohonan Masuk</div>
                        <div class="card-title mb-0 text-lato-primary text-black" style="font-size: 18px;"><?= esc($data['permohonan']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 px-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="col-icon d-flex justify-content-center align-items-center" style="height: 65px; width: 65px; border-radius: 5px; background: #48abf7;">
                        <i class="bi bi-people fs-2 text-white"></i>
                    </div>
                    <div class="col">
                        <div class="card-category mb-1 text-lato-primary" style="font-size: 14px;">Jumlah Data User</div>
                        <div class="card-title mb-0 text-lato-primary text-black" style="font-size: 18px;"><?= esc($data['user']); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (hasRole(3)): ?>
    <div class="mt-5 bg-white shadow rounded-1 d-flex py-4">
        <div class="col-4">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="col-5 text-center">
                            <img src="<?= base_url('/assets/images/box.png') ?>" alt="package box" width="42" height="42">
                        </div>
                        <div class="col-7">
                            <div class="card-category text-lato-primary" style="font-size: 14px;">
                                Total Permintaan
                            </div>
                            <div class="card-title text-lato-primary text-black mb-0" style="font-size: 18px;">
                                <?= esc($data['permohonan']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card rounded-0" style="border-top: 0; border-bottom: 0;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="col-5 text-center">
                            <img src="<?= base_url('/assets/images/Inbox.png') ?>" alt="package box" width="42" height="42">
                        </div>
                        <div class="col-7">
                            <div class="card-category text-lato-primary" style="font-size: 14px;">
                                Permintaan Diterima
                            </div>
                            <div class="card-title text-lato-primary text-black mb-0" style="font-size: 18px;">
                                <?= esc($data['permohonan_approved']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="col-5 text-center">
                            <img src="<?= base_url('/assets/images/rejected.png') ?>" alt="package box" width="42" height="42">
                        </div>
                        <div class="col-7">
                            <div class="card-category text-lato-primary" style="font-size: 14px;">
                                Permintaan Ditolak
                            </div>
                            <div class="card-title text-lato-primary text-black mb-0" style="font-size: 18px;">
                                <?= esc($data['permohonan_rejected']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section("customscript"); ?>
<script>
    $(document).ready(function() {
        setTimeout(function() {
            $('#succesAlert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    });
</script>
<?= $this->endSection(); ?>