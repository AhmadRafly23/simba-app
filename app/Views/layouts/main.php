<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIMBA</title>

  <link href="<?= base_url('/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('/assets/css/layout.css') ?>" rel="stylesheet">
  <link href="<?= base_url('/assets/css/custom.css') ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <?= $this->renderSection('customstylesheet'); ?>
</head>

<body>
  <?= $this->include('components/navbar'); ?>

  <?php
  $uri = service('uri');
  $segmentCount = $uri->getTotalSegments();
  $currentPath = $uri->getSegment(1);
  $isDashboard = $currentPath === 'dashboard' || $segmentCount === 0;

  $iconMap = [
    'dashboard'     => 'bi-house',
    'master-data'        => 'bi-copy',
    'laporan-permohonan' => 'bi-file-earmark-text',
    'pengajuan-permohonan' => 'bi-file-earmark-check',
    'history-permohonan' => 'bi-archive',
    'history-permohonan-user' => 'bi-archive',
    'barang-masuk' => 'bi-box-arrow-in-right',
    'permohonan-user' => 'bi-file-earmark-check',
  ];

  $iconClass = $iconMap[$currentPath] ?? 'bi-folder';
  $addButton = $isButton ?? false;
  $exportButton = $isExport ?? false;
  ?>

  <div class="d-flex" style="margin-top: 62px; height: calc(100vh - 62px);">
    <?= $this->include('components/sidebar'); ?>
    <div class="content w-100">
      <div class="main-content">
        <div class="panel-header" style="background: linear-gradient(135deg, #28a97a, #198754);">
          <div class="page-inner py-5">
            <div class="d-flex align-items-start justify-content-between" style="margin-bottom: 20px;">
              <div class="d-flex align-items-center gap-3 align-self-stretch">
                <div class="page-header text-lato-secondary">
                  <h4 class="page-title text-text-lato-secondary fw-bolder mb-0">
                    <i class="bi <?= esc($iconClass) ?> me-2"></i><?= $isDashboard ? 'Dashboard' : ucwords(str_replace('-', ' ', $uri->getSegment(1))) ?>
                  </h4>
                </div>

                <?php if (!$isDashboard): ?>
                  <div class="align-self-stretch" style="border-right: 1px solid white;"></div>
                  <nav aria-label="breadcrumb" class="text-lato-secondary">
                    <ol class="breadcrumb mb-0">
                      <li class="breadcrumb-item">
                        <a href="<?= base_url('/') ?>"><i class="bi bi-house-door"></i></a>
                      </li>

                      <?php for ($i = 1; $i <= $segmentCount; $i++): ?>
                        <?php
                        $segment = $uri->getSegment($i);
                        $isLast = $i === $segmentCount;

                        // Buat URL custom untuk "Master Data"
                        if ($segment === 'master-data' && $uri->getSegment($i + 1)) {
                          $url = base_url('master-data/' . $uri->getSegment($i + 1));
                        } else {
                          $url = base_url(implode('/', array_slice($uri->getSegments(), 0, $i)));
                        }
                        ?>
                        <li class="breadcrumb-item <?= $isLast ? 'active' : '' ?>" <?= $isLast ? 'aria-current="page"' : '' ?>>
                          <?php if ($isLast): ?>
                            <?= ucwords(str_replace('-', ' ', $segment)) ?>
                          <?php else: ?>
                            <a href="<?= $url ?>"><?= ucwords(str_replace('-', ' ', $segment)) ?></a>
                          <?php endif; ?>
                        </li>
                      <?php endfor; ?>
                    </ol>
                  </nav>

                <?php endif; ?>
              </div>
              <div class="d-flex align-items-center gap-3">
                <?php if ($addButton): ?>
                  <a class="btn px-3 btn-success btn-custom text-lato-secondary" href="<?= esc($buttonLink) ?>">
                    <i class="bi bi-plus fs-5"></i>
                    Tambah
                  </a>
                <?php endif; ?>
                <?php if ($exportButton): ?>
                  <a class="btn px-3 btn-warning text-lato-secondary rounded-5 shadow" href="<?= esc($exportLink) ?>">
                    <i class="bi bi-filetype-xls" style="font-size: 18px;"></i>
                    Export
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="page-inner" style="margin-top: -48px;">

          <?php if (session()->getFlashdata('success')) : ?>
            <div id="alert" class="custom-alert position-fixed top-0 end-0 p-3" style="z-index: 1050;">
              <div class="alert-box alert-box-success d-flex align-items-start shadow">
                <div class="icon d-flex justify-content-center align-items-center bg-success text-white me-3">
                  <i class="bi bi-check-lg fs-6"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between">
                    <span class="text-success">
                      <?= esc(session()->getFlashdata('success')['title']); ?>
                    </span>
                  </div>
                  <div class="mt-1 text-lato-primary" style="font-size: 14px;">
                    <?= esc(session()->getFlashdata('success')['text']); ?>
                  </div>
                </div>
                <button class="btn-close ms-2" onclick="this.closest('.custom-alert').remove()"></button>
              </div>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('error')): ?>
            <div id="alert" class="custom-alert position-fixed top-0 end-0 p-3" style="z-index: 1050;">
              <div class="alert-box alert-box-error d-flex align-items-start shadow">
                <div class="icon d-flex justify-content-center align-items-center bg-danger text-white me-3">
                  <i class="bi bi-x-lg"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between">
                    <span class="text-danger"><?= esc(session()->getFlashdata('error')['title']); ?></span>
                  </div>
                  <?php if (count(session()->getFlashdata('error')['texts']) > 1): ?>
                    <?php foreach (session()->getFlashdata('error')['texts'] as $error): ?>
                      <ul class="mt-2 mb-0 text-secondary small">
                        <li style="margin-left: -16px;"><?= esc($error) ?></li>
                      </ul>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <?php foreach (session()->getFlashdata('error')['texts'] as $error): ?>
                      <ul class="mt-1 mb-0 text-secondary small">
                        <li style="margin-left: -32px; list-style: none;"><?= esc($error) ?></li>
                      </ul>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
                <button class="btn-close ms-2" onclick="this.closest('.custom-alert').remove()"></button>
              </div>
            </div>
          <?php endif; ?>

          <?= $this->renderSection('content'); ?>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <?= $this->renderSection("customscript"); ?>

  <script>
    $(function() {
      // Menampilkan alert sukses jika ada
      setTimeout(function() {
        $('#alert').fadeOut('slow', function() {
          $(this).remove();
        });
      }, 5000);

      const currentPath = window.location.pathname;

      $('.sidebar-link').each(function() {
        const link = $(this).attr('href');

        // Cek apakah href cocok dengan URL sekarang
        if (currentPath === link || currentPath.startsWith(link + '/')) {
          if ($(this).hasClass('parent-menu')) {
            $(this).addClass('active-parent')
          }

          $(this).addClass('active');

          // Jika link ini adalah submenu (child), buka parent-nya
          const submenuParent = $(this).closest('.submenu');
          if (submenuParent.length > 0) {
            submenuParent.addClass('show'); // buka submenu
            submenuParent.prev('.toggle-menu').addClass('selected-active-parent'); // highlight parent
          }
        }
      });

      // Behavior accordion seperti biasa
      $('.submenu').on('show.bs.collapse', function() {
        $('.submenu').not(this).collapse('hide');
        $('.toggle-menu').removeClass('active');
        $(this).prev('.toggle-menu').addClass('active');
      });

      $('.submenu').on('hide.bs.collapse', function() {
        $(this).prev('.toggle-menu').removeClass('active');
      });

      $('#logout-link').on('click', function(e) {
        e.preventDefault();
        $('#logout-form').submit();
      });
    });
  </script>

</body>

</html>