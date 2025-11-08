<div class="sidebar shadow">
    <div class="sidebar-content text-lato-primary px-3">
        <div class="user-info d-flex align-items-center mb-3 py-3 border-bottom border-dark border-opacity-25">
            <img src="<?= $user['avatar'] ? base_url('uploads/' . $user['avatar']) : base_url('/assets/images/avatar_default.png') ?>" alt="User Avatar" class="rounded-circle shadow me-3" style="width: 40px; height: 40px; object-fit: cover;">
            <div>
                <p class="mb-0" style="font-size: 14px;"><?= ucfirst(esc($user['full_name'])); ?></p>
                <small class="text-black fw-bold" style="font-size: 12px;"><?= ucfirst(esc($user['nama_role'])); ?></small>
            </div>
        </div>
        <ul class="nav flex-column">

            <li class="nav-item d-flex align-items-center mb-2">
                <a href="/dashboard" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                    <i class="bi bi-house fs-5 me-3"></i>
                    Dashboard
                </a>
            </li>

            <?php if (hasRole(3)): ?>
                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/pengajuan-permohonan" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-file-earmark-check fs-5 me-3"></i>
                        Pengajuan Permohonan
                    </a>
                </li>

                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/history-permohonan" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-archive fs-5 me-3"></i>
                        History Permohonan
                    </a>
                </li>
            <?php endif; ?>

            <?php if (hasRole(1) || hasRole(2)): ?>
                <li class="nav-item mb-2">
                    <a href="#submenu1" id="parent-submenu" class="nav-link sidebar-link p-2 d-flex justify-content-between align-items-center toggle-menu collapsed rounded-1"
                        data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="submenu1">
                        <span>
                            <i class="bi bi-copy fs-5 me-3"></i>
                            Master Data
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse submenu" id="submenu1" data-parent=".sidebar">
                        <ul class="nav flex-column ms-3" style="font-size: 14px;">
                            <li class="nav-item">
                                <a href="/master-data/barang" class="nav-link sidebar-link child-menu mt-2 d-flex align-items-center rounded-1">
                                    <i class="bi bi-circle-fill me-3" style="font-size: 5px;"></i>Barang
                                </a>
                            </li>
                            <?php if (hasRole(2)): ?>
                                <li class="nav-item">
                                    <a href="/master-data/user" class="nav-link sidebar-link child-menu mt-2 d-flex align-items-center rounded-1">
                                        <i class="bi bi-circle-fill me-3" style="font-size: 5px;"></i>User
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <?php if (hasRole(2)): ?>
                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/permohonan-user" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-file-earmark-check fs-5 me-3"></i>
                        Permohonan User
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/barang-masuk" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-box-arrow-in-right fs-5 me-3"></i>
                        Barang Masuk
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/history-permohonan-user" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-archive fs-5 me-3"></i>
                        History Permohonan User
                    </a>
                </li>
            <?php endif; ?>

            <?php if (hasRole(1)): ?>
                <li class="nav-item d-flex align-items-center mb-2">
                    <a href="/laporan-permohonan" class="nav-link sidebar-link parent-menu w-100 text-decoration-none p-2 rounded-1">
                        <i class="bi bi-file-earmark-text fs-5 me-3"></i>
                        Laporan Permohonan
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>