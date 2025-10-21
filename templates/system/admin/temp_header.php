<?
$v5admin = new v5Admin;
$v5chart = new v5Chart;
$footerJS = '';
$brand = ($disablehelp?$disablehelp:'ShopPHP');
?>
<!DOCTYPE html>
<html lang="tr" class="light-style" dir="ltr" data-theme="theme-default" data-assets-path="../templates/system/admin/templatev5/assets/" data-template="horizontal-menu-template-no-customizer">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title><?=$brand?> v5 | PHP E-Ticaret Yazılımı</title>
  <meta name="description" content="" />
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../templates/system/admin/templatev5/assets/img/favicon/favicon.ico" />
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
  <!-- Icons -->
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/fonts/boxicons.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/fonts/fontawesome.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/fonts/flag-icons.css" />
  <!-- Core CSS -->
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/css/rtl/core.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/css/rtl/theme-default.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/css/demo.css?23092022" />
  <!-- Vendors CSS -->
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/typeahead-js/typeahead.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/apex-charts/apex-charts.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/sweetalert2/sweetalert2.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/select2/select2.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/flatpickr/flatpickr.css" />
  <link rel="stylesheet" href="../templates/system/admin/templatev5/assets/vendor/libs/bootstrap-fileupload/bootstrap-fileupload.min.css" />
  <link href="secureshare/flexigrid/css/flexigrid/flexigrid.css" rel="stylesheet" type="text/css">
  <link href="../assets/css/sepet.css" rel="stylesheet" type="text/css">
  <!-- Page CSS -->
  <!-- Helpers -->
  <script src="../templates/system/admin/templatev5/assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../templates/system/admin/templatev5/assets/vendor/js/helpers.js"></script>
  <script src="secureshare/flexigrid/flexigrid.js?29032023" type="text/javascript"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="../templates/system/admin/templatev5/assets/js/config.js"></script>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">
      <!-- Navbar -->
      <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="container-fluid">
          <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
            <a href="s.php" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">
                <svg width="26px" height="26px" viewBox="0 0 26 26" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <title>icon</title>
                  <defs>
                    <linearGradient x1="50%" y1="0%" x2="50%" y2="100%" id="linearGradient-1">
                      <stop stop-color="#5A8DEE" offset="0%"></stop>
                      <stop stop-color="#699AF9" offset="100%"></stop>
                    </linearGradient>
                    <linearGradient x1="0%" y1="0%" x2="100%" y2="100%" id="linearGradient-2">
                      <stop stop-color="#FDAC41" offset="0%"></stop>
                      <stop stop-color="#E38100" offset="100%"></stop>
                    </linearGradient>
                  </defs>
                  <g id="Pages" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g id="Login---V2" transform="translate(-667.000000, -290.000000)">
                      <g id="Login" transform="translate(519.000000, 244.000000)">
                        <g id="Logo" transform="translate(148.000000, 42.000000)">
                          <g id="icon" transform="translate(0.000000, 4.000000)">
                            <path d="M13.8863636,4.72727273 C18.9447899,4.72727273 23.0454545,8.82793741 23.0454545,13.8863636 C23.0454545,18.9447899 18.9447899,23.0454545 13.8863636,23.0454545 C8.82793741,23.0454545 4.72727273,18.9447899 4.72727273,13.8863636 C4.72727273,13.5423509 4.74623858,13.2027679 4.78318172,12.8686032 L8.54810407,12.8689442 C8.48567157,13.19852 8.45300462,13.5386269 8.45300462,13.8863636 C8.45300462,16.887125 10.8856023,19.3197227 13.8863636,19.3197227 C16.887125,19.3197227 19.3197227,16.887125 19.3197227,13.8863636 C19.3197227,10.8856023 16.887125,8.45300462 13.8863636,8.45300462 C13.5386269,8.45300462 13.19852,8.48567157 12.8689442,8.54810407 L12.8686032,4.78318172 C13.2027679,4.74623858 13.5423509,4.72727273 13.8863636,4.72727273 Z" id="Combined-Shape" fill="#4880EA"></path>
                            <path d="M13.5909091,1.77272727 C20.4442608,1.77272727 26,7.19618701 26,13.8863636 C26,20.5765403 20.4442608,26 13.5909091,26 C6.73755742,26 1.18181818,20.5765403 1.18181818,13.8863636 C1.18181818,13.540626 1.19665566,13.1982714 1.22574292,12.8598734 L6.30410592,12.859962 C6.25499466,13.1951893 6.22958398,13.5378796 6.22958398,13.8863636 C6.22958398,17.8551125 9.52536149,21.0724191 13.5909091,21.0724191 C17.6564567,21.0724191 20.9522342,17.8551125 20.9522342,13.8863636 C20.9522342,9.91761479 17.6564567,6.70030817 13.5909091,6.70030817 C13.2336969,6.70030817 12.8824272,6.72514561 12.5388136,6.77314791 L12.5392575,1.81561642 C12.8859498,1.78721495 13.2366963,1.77272727 13.5909091,1.77272727 Z" id="Combined-Shape2" fill="url(#linearGradient-1)"></path>
                            <rect id="Rectangle" fill="url(#linearGradient-2)" x="0" y="0" width="7.68181818" height="7.68181818"></rect>
                          </g>
                        </g>
                      </g>
                    </g>
                  </g>
                </svg>
              </span>
              <span class="app-brand-text demo menu-text fw-bold"><?=$brand?> v5</span>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link d-xl-none text-large ms-auto">
              <i class="bx bx-x bx-sm align-middle"></i>
            </a>
          </div>
          <div class="layout-menu-toggle navbar-nav d-xl-none align-items-xl-center me-3 me-xl-0">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>
          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <!-- Search -->
              <li class="nav-item navbar-search-wrapper me-2 me-xl-0">
                <a class="nav-item nav-link search-toggler" href="javascript:void(0);">
                  <i class="bx bx-search bx-sm"></i>
                </a>
              </li>
              <!-- /Search -->
              <!-- Quick links  -->
              <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown me-2 me-xl-0">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <i class="bx bx-terminal bx-sm"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end py-0">
                  <div class="dropdown-menu-header border-bottom">
                    <div class="dropdown-header d-flex align-items-center py-3">
                      <h5 class="text-body me-auto mb-0">Servis Kısayolları</h5>
                      <!--<a href="javascript:void(0)" class="dropdown-shortcuts-add text-body" data-bs-toggle="tooltip" data-bs-placement="top" title="Add shortcuts"><i class="bx bx-sm bx-plus-circle"></i></a>-->
                    </div>
                  </div>
                  <div class="dropdown-shortcuts-list scrollable-container">
                    <div class="row row-bordered overflow-visible g-0">
                      <div class="dropdown-shortcuts-item col">
                        <a href="javascript:void(0)" onclick="cleanCache();" class="stretched-link" id="cacheTemizle">Sistem Cache</a>
                        <small class="text-muted mb-0">Temizle</small>
                      </div>
                      <div class="dropdown-shortcuts-item col">
                        <a href="javascript:void(0)" onclick="cleanImageCache();" class="stretched-link">Resim Cache</a>
                        <small class="text-muted mb-0">Temizle</small>
                      </div>
                    </div>
                    <div class="row row-bordered overflow-visible g-0">
                      <div class="dropdown-shortcuts-item col">
                        <a href="javascript:void(0)" onclick="dovizGuncelle();" class="stretched-link">Döviz Kurunu</a>
                        <small class="text-muted mb-0">Güncelle</small>
                      </div>
                      <div class="dropdown-shortcuts-item col">
                        <a href="../update.php?up=1" target="_blank" class="stretched-link">Cron Servisi</a>
                        <small class="text-muted mb-0">Çalıştır</small>
                      </div>
                    </div>
                    <div class="row row-bordered overflow-visible g-0">
                      <div class="dropdown-shortcuts-item col">
                        <a href="s.php?f=teknik.php&act=optimizedb" class="stretched-link">Veri tabanı</a>
                        <small class="text-muted mb-0">Optimize et</small>
                      </div>
                      <div class="dropdown-shortcuts-item col">
                        <a href="s.php?f=yedek.php" class="stretched-link">Veri tabanı</a>
                        <small class="text-muted mb-0">Yedekle</small>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
              <!-- Quick links -->
              <!-- Notification -->
              <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <i class="bx bx-chat bx-sm"></i>
                  <span class="badge rounded-pill badge-notifications bg-danger"><?= $v5chart->iletisimCevapBekleyen ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0">
                  <?= $v5chart->iletisimListe() ?>
                  <li class="dropdown-menu-footer border-top">
                    <a href="s.php?f=iletisim.php" class="dropdown-item d-flex justify-content-center p-3">
                      Tüm mesajları görüntüle
                    </a>
                  </li>
                </ul>
              </li>
              <!--/ Notification -->
              <!-- Notification -->
              <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2 <?=($disablehelp?'d-none':'')?>">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <i class="bx bx-bell bx-sm"></i>
                  <span class="badge rounded-pill badge-notifications bg-danger"><?= ($v5chart->shopphpHaberOkunmayan + hq("select count(*) from stats where k like 'destek_gun' AND v != ''")) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0">
                  <li class="dropdown-menu-header border-bottom">
                    <div class="dropdown-header d-flex align-items-center py-3">
                      <h5 class="text-body me-auto mb-0">ShopPHP Haberler</h5>
                      <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip" data-bs-placement="top"><i class="bx fs-4 bx-bell"></i></a>
                    </div>
                  </li>
                  <li class="dropdown-notifications-list scrollable-container">
                    <?=destekSuresi()?>
                    <ul class="list-group list-group-flush">
                      <?= $v5chart->shopPHPHaberListe() ?>
                    </ul>
                  </li>
                  <li class="dropdown-menu-footer border-top">
                    <a href="s.php?f=shopphpnews.php" class="dropdown-item d-flex justify-content-center p-3">
                      Tüm haberleri görüntüle
                    </a>
                  </li>
                </ul>
              </li>
              <!--/ Notification -->
              <!-- Style Switcher -->
              <li class="nav-item me-2 me-xl-0" data-bs-toggle="modal" data-bs-target="#modalTop">
                <a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);">
                  <i class="bx bx-info-circle bx-sm"></i>
                </a>
              </li>
              <!--/ Style Switcher -->
              <!-- User -->
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <span class="avatar-initial rounded-circle"><i class="bx bx-user"></i></span>
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="s.php?f=profile.php&y=d&ID=<?= $_SESSION['userID'] ?>">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <span class="avatar-initial rounded-circle"><i class="bx bx-user"></i></span>
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <span class="lh-1 d-block fw-semibold"><?= $_SESSION['name'] . ' ' . $_SESSION['lastname'] ?></span>
                          <small><?= ($_SESSION['admin_isAdmin'] ? 'Admin' : 'Kullanıcı') ?></small>
                        </div>
                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <a class="dropdown-item" href="s.php?f=profile.php&y=d&ID=<?= $_SESSION['userID'] ?>">
                      <i class="bx bx-user me-2"></i>
                      <span class="align-middle">Kullanıcı Bilgilerim</span>
                    </a>
                  </li>
                  <li <?=($disablehelp?'class="d-none"':'')?>>
                    <a class="dropdown-item" target="_blank" href="https://yardim.shopphp.net/">
                      <i class="bx bx-help-circle me-2"></i>
                      <span class="align-middle">SSS</span>
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" target="_blank" href="../">
                      <i class="bx bx-desktop me-2"></i>
                      <span class="align-middle">Siteyi Göster</span>
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="login.php?logout=true">
                      <i class="bx bx-power-off me-2"></i>
                      <span class="align-middle">Çıkış</span>
                    </a>
                  </li>
                </ul>
              </li>
              <!--/ User -->
            </ul>
          </div>
          <!-- Search Small Screens -->
          <div class="navbar-search-wrapper search-input-wrapper container-fluid d-none">
            <input id="textfield" type="text" class="form-control search-input border-0" placeholder="Arama..." aria-label="Arama..." />
            <i class="bx bx-x bx-sm search-toggler cursor-pointer"></i>
          </div>
        </div>
      </nav>
      <!-- / Navbar -->
      <!-- Layout container -->
      <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Menu -->
          <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu flex-grow-0 bg-menu-theme">
            <div class="container-fluid d-flex h-100">
              <ul class="menu-inner">
                <?= $v5admin->topMenu() ?>
              </ul>
            </div>
          </aside>
          <!-- / Menu -->
          <div class="container-fluid flex-grow-1 container-p-y">