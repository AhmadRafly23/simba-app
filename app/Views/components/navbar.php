<div class="navbar p-0 d-flex align-items-center">
    <div class="logo-header bg-primary-green shadow d-flex align-items-center">
        <img style="width: 32px; height: 40px;" src="<?= base_url('/assets/images/simba_logo.png') ?>" alt="Logo" class="logo">
        <h2 class="text-lato-secondary fs-3 ms-2 mb-0">Simba</h2>
    </div>
    <div class="ms-auto pe-4 dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle custom-toggle" id="dropdownProfile" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= $user['avatar'] ? base_url('uploads/' . $user['avatar']) : base_url('/assets/images/avatar_default.png') ?>" alt="avatar" width="36" height="36" style="object-fit: cover;" class="rounded-circle me-1 shadow-sm">
            <i class="bi bi-chevron-down ms-2" style="font-size: 12px;"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end text-lato-primary mt-2 me-3 shadow-lg border-0 rounded-3 p-2" aria-labelledby="dropdownProfile" style="min-width: 250px;">
            <li class="px-3 py-2">
                <div class="fw-semibold text-black"><?= esc($user['full_name']); ?></div>
                <small class="text-muted"><?= esc($user['email']); ?></small>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" style="font-size: 14px;" href="<?= base_url("profile"); ?>">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li>
                <a href="#" id="logout-link" class="dropdown-item d-flex align-items-center gap-2 text-danger text-decoration-none" style="font-size: 14px;">
                    <i class="bi bi-box-arrow-right"></i>Logout
                </a>
                <form id="logout-form" action="<?= site_url('logout') ?>" method="post" style="display: none;">
                    <?= csrf_field() ?>
                </form>
            </li>
        </ul>
    </div>
</div>