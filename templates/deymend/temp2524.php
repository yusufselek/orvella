<!DOCTYPE html>
<html class="no-js" lang="tr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php echo generateTemplateHead(); ?>

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="<?= mc_template("assets/css/plugins.css") ?>">
    <link rel="stylesheet" href="<?= mc_template("assets/css/vendor/photoswipe.min.css") ?>">
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="<?= mc_template("assets/css/style.css") ?>">
    <link rel="stylesheet" href="<?= mc_template("assets/css/responsive.css") ?>">
</head>

<body class="<?= ($_GET["act"] != "urunDetay" ? "template-index index-demo1" : "template-product product-layout2") ?>">
<!--Page Wrapper-->
<div class="page-wrapper">
    <!--Marquee Text-->
    <div class="topbar-slider clearfix">
        <div class="container-fluid">
            <div class="marquee-text">
                <div class="top-info-bar d-flex">
                    <div class="flex-item center">
                        <a href="#">
                            <span> <i class="anm anm-worldwide"></i> TÜRKİYE'NİN AYAKKABI PAZARI</span>
                            <span> <i class="anm anm-truck-l"></i> 500 TL ÜZERİNDEKİ TÜM SİPARİŞLERDE DÜNYA ÇAPINDA ÜCRETSİZ KARGO</span>
                            <span> <i class="anm anm-redo-ar"></i> 30 GÜNE KADAR UZATILMIŞ İADE</span>
                        </a>
                    </div>
                    <div class="flex-item center">
                        <a href="#">
                            <span> <i class="anm anm-worldwide"></i> TÜRKİYE'NİN AYAKKABI PAZARI</span>
                            <span> <i class="anm anm-truck-l"></i> 500 TL ÜZERİNDEKİ TÜM SİPARİŞLERDE DÜNYA ÇAPINDA ÜCRETSİZ KARGO</span>
                            <span> <i class="anm anm-redo-ar"></i> 30 GÜNE KADAR UZATILMIŞ İADE</span>
                        </a>
                    </div>
                    <div class="flex-item center">
                        <a href="#">
                            <span> <i class="anm anm-worldwide"></i> TÜRKİYE'NİN AYAKKABI PAZARI</span>
                            <span> <i class="anm anm-truck-l"></i> 500 TL ÜZERİNDEKİ TÜM SİPARİŞLERDE DÜNYA ÇAPINDA ÜCRETSİZ KARGO</span>
                            <span> <i class="anm anm-redo-ar"></i> 30 GÜNE KADAR UZATILMIŞ İADE</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK İŞLEM YAPILMAYACAK FTP'DEN DÜZENLENECEK-->
    <!--End Marquee Text-->

    <!--Top Header-->
    <div class="top-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-sm-6 col-md-3 col-lg-4 text-left">
                    <i class="icon anm anm-phone me-2"></i><a href="tel:02167063334">(+90) 216 706 33 34</a>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4 text-center d-none d-md-block">
                    500 TL üzeri tüm siparişlerde ücretsiz kargo <a href="#" class="text-link ms-1">Şimdi Satın Al</a>
                </div>
                <div class="col-6 col-sm-6 col-md-3 col-lg-4 text-right d-flex align-items-center justify-content-end">
                    <div class="select-wrap language-picker float-start">
                      <?= mc_langSelect() ?>

                    </div>
                    <div class="select-wrap currency-picker float-start">

                    </div>
                </div>
            </div>
        </div>
    </div>  <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK İŞLEM YAPILMAYACAK FTP'DEN DÜZENLENECEK-->
    <!--End Top Header-->

    <!--Header-->
    <header class="header d-flex align-items-center header-1 header-fixed">
        <div class="container">
            <div class="row">
                <!--Logo-->
                <div class="logo col-5 col-sm-3 col-md-3 col-lg-2 align-self-center">
                    <a class="logoImg" href="index.php"><img
                                src="<?= mc_template("assets/images/logo/brandlogo1.png") ?>" alt="Deymend Logo"
                                title="Deymend logo" width="170" height="45"/></a>
                </div>
                <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK İŞLEM YAPILMAYACAK FTP'DEN DÜZENLENECEK-->
                <!--End Logo-->
                <!--Menu-->
              <?php include("include/menu.php") ?>
                <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK İŞLEM YAPILMAYACAK FTP'DEN DÜZENLENECEK-->
                <!--End Menu-->
                <!--Right Icon-->
                <div class="col-7 col-sm-9 col-md-9 col-lg-2 align-self-center icons-col text-right">
                    <!--Search-->
                    <!--Search-->
                    <div class="search-parent iconset">
                        <div class="site-search" title="Search">
                            <a href="#;" class="search-icon clr-none" data-bs-toggle="offcanvas"
                               data-bs-target="#search-drawer"><i class="hdr-icon icon anm anm-search-l"></i></a>
                        </div>
                        <div class="search-drawer offcanvas offcanvas-top" tabindex="-1" id="search-drawer">
                            <div class="container">
                                <div class="search-header d-flex-center justify-content-between mb-3">
                                    <h3 class="title m-0">Aradığınız ürün, kategori veya markayı yazınız.</h3>
                                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                            aria-label="Close"></button>
                                </div>
                                <div class="search-body">

                                    <form class="form minisearch" id="header-search" action="page.php" method="get">
                                        <input type="hidden" name="act" value="arama">
                                        <!--Search Field-->
                                        <div class="d-flex searchField">
                                            <div class="search-category">
                                                <select class="rgsearch-category rounded-end-0" name="catID">
                                                    <option value="">Tüm Kategoriler</option>
                                                  <?= mc_CategoryStyle("showCategoryOption") ?>
                                                </select>
                                            </div>
                                            <div class="input-box d-flex fl-1">
                                                <input type="text"
                                                       class="input-text border-start-0 border-end-0 detailSearchKey"
                                                       placeholder="Aradığınız ürün, kategori veya markayı yazınız."
                                                       value="" name="str"/>
                                                <button type="submit"
                                                        class="action search d-flex-justify-center btn rounded-start-0">
                                                    <i class="icon anm anm-search-l"></i></button>
                                            </div>
                                        </div>
                                        <!--End Search Field-->
                                        <!--Search popular-->
                                        <div class="popular-searches d-flex-justify-center mt-3">
                                            <span class="title fw-600">En Çok Aranan Ürünler:</span>
                                            <div class="d-flex-wrap searches-items">
                                              <?= topSearchResults() ?>
                                            </div>
                                        </div>
                                        <!--End Search popular-->
                                        <!--Search products-->

                                        <!--End Search products-->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Search-->
                    <!--End Search-->
                    <!--Account-->
                    <div class="account-parent iconset">
                        <div class="account-link" title="Account"><i class="hdr-icon icon anm anm-user-al"></i></div>
                        <div id="accountBox">
                            <div class="customer-links">
                                <ul class="m-0">
                                    <?php if($_SESSION["userID"] < 1):?>
                                    <li><a href="ac/login"><i class="icon anm anm-sign-in-al"></i>Giriş Yap</a></li>
                                    <li><a href="ac/register"><i class="icon anm anm-user-al"></i>Üye Ol</a></li>
<?php else: ?>
                                    <li><a href="ac/login"><i class="icon anm anm-user-cil"></i>Hesabım</a></li>
                                    <li><a href="ac/alarmList"><i class="icon anm anm-heart-l"></i>Favorilerim</a></li>
                                    <li><a href="ac/logout"><i class="icon anm anm-sign-out-al"></i>Çıkış Yap</a></li>
                                    <?php endif;?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!--End Account-->
                    <!--Wishlist-->
                    <div class="wishlist-link iconset" title="Wishlist"><a href="ac/alarmList"><i
                                    class="hdr-icon icon anm anm-heart-l"></i></a></div>
                    <!--End Wishlist-->
                    <!--Minicart-->
                    <div class="header-cart iconset" title="Cart">
                        <a href="ac/sepet" class="header-cart btn-minicart clr-none imgSepetGoster" data-bs-toggle="offcanvas" data-bs-target="#drawer-1">
                            <i class="hdr-icon icon anm anm-cart-l"></i>
                            <span class="cart-count toplamUrun"><?php echo basketInfo('toplamUrun', ''); ?></span>
                        </a>
                    </div>
                    <!--End Minicart-->
                    <!--Mobile Toggle-->
                    <button type="button" class="iconset pe-0 menu-icon js-mobile-nav-toggle mobile-nav--open d-lg-none"
                            title="Menu"><i class="hdr-icon icon anm anm-times-l"></i><i
                                class="hdr-icon icon anm anm-bars-r"></i></button>
                    <!--End Mobile Toggle-->
                </div>
                <!--End Right Icon-->
            </div>
        </div>
    </header>
    <!--End Header-->


    <!--Mobile Menu-->
  <?php include("include/mobil_menu.php") ?>
   
    <!--End Mobile Menu-->
  <?php if ($_GET['act'] == ""): ?>
      <!-- Body Container -->
      <div id="page-content" class="mb-0">
          <!--Home Slideshow-->
        <?php include("include/home_slider.php") ?>
          <!--End Home Slideshow-->
          <!--Service Section-->
          <section class="section service-section pb-0">
              <div class="container">
                  <div class="service-info row col-row row-cols-lg-4 row-cols-md-4 row-cols-sm-2 row-cols-2 text-center">
                      <div class="service-wrap col-item">
                          <div class="service-icon mb-3">
                              <i class="icon anm anm-phone-call-l"></i>
                          </div>
                          <div class="service-content">
                              <h3 class="title mb-2">Bizi her zaman arayabilirsiniz</h3>
                              <span class="text-muted">Günün her saati bize ulaşabilirsiniz.</span>
                          </div>
                      </div>
                      <div class="service-wrap col-item">
                          <div class="service-icon mb-3">
                              <i class="icon anm anm-truck-l"></i>
                          </div>
                          <div class="service-content">
                              <h3 class="title mb-2">Herhangi bir mağazadan al</h3>
                              <span class="text-muted">65 TL üzeri siparişlerde ücretsiz gönderim</span>
                          </div>
                      </div>
                      <div class="service-wrap col-item">
                          <div class="service-icon mb-3">
                              <i class="icon anm anm-credit-card-l"></i>
                          </div>
                          <div class="service-content">
                              <h3 class="title mb-2">Güvenli ödeme</h3>
                              <span class="text-muted">Tüm büyük kredi kartlarını kabul ediyoruz.</span>
                          </div>
                      </div>
                      <div class="service-wrap col-item">
                          <div class="service-icon mb-3">
                              <i class="icon anm anm-redo-l"></i>
                          </div>
                          <div class="service-content">
                              <h3 class="title mb-2">Ücretsiz İade</h3>
                              <span class="text-muted">14 gün ücretsiz iade politikası</span>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Service Section-->


          <!--Products Slider-->
          <!--Products Slider-->
          <section class="section product-slider pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2>Yeni Ürünler</h2>
                  </div>

                  <div class="grid-products product-slider-4items gp15 arwOut5 hov-arrow">
					
                    <?/*= urunList('select * from urun Where  active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); */ ?>
                    <?= urunList('select * from urun Where  ID=1634 OR ID=1633 OR ID=1632', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5 d-none">
                      <a href="shop-left-sidebar.html" class="btn btn-outline-secondary btn-lg">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK YENİ ÜRÜN OLARAK SEÇİLENLER BURDA LİSTELENECEK-->


          <!--End Products Slider-->
        <?= mc_BannerList("banner-1") ?>

          <!--Products Slider-->
          <!--Products Slider-->
          <section class="section product-slider py-0 pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2>Fırsat Ürünleri</h2>
                  </div>

                  <div class="grid-products product-slider-4items gp15 arwOut5 hov-arrow">
                    <?= urunList('select * from urun Where  active=1 and finish > now() order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5 d-none">
                      <a href="ac/indrimde" class="btn btn-outline-secondary btn-lg">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK YENİ ÜRÜN OLARAK SEÇİLENLER BURDA LİSTELENECEK-->


          <!--End Products Slider-->


          <!--Collection banner-->
          <section class="section collection-banners pb-0">
              <div class="container">
                  <div class="collection-banner-grid">
                      <div class="row sp-row">
                        <?= mc_BannerList("banner-2") ?>
                          <div class="col-12 col-sm-6 col-md-6 col-lg-6 collection-banner-item">
                            <?= mc_BannerList("banner-3") ?>
                            <?= mc_BannerList("banner-4") ?>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Collection banner-->


          <!--Products Slider-->
          <section class="section product-slider pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2>En Çok Satanlar</h2>
                  </div>

                  <div class="grid-products product-slider-4items gp15 arwOut5 hov-arrow">
                    <?= urunList('select * from urun Where  active=1 order by sold desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5 d-none">
                      <a href="ac/cokSatanlar" class="btn btn-outline-secondary btn-lg">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK EN ÇOK SATILANLAR ÜRÜN OLARAK SEÇİLENLER BURDA LİSTELENECEK-->

          <!--Products Slider-->
          <section class="section product-slider pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2>En Çok Yorum Alanlar</h2>
                  </div>

                  <div class="grid-products product-slider-4items gp15 arwOut5 hov-arrow">
                    <?= urunList('select * from urun Where  active=1 order by syorum desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5 d-none">
                      <a href="shop-left-sidebar.html" class="btn btn-outline-secondary btn-lg">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK EN ÇOK YORUM ALANLAR ÜRÜN OLARAK SEÇİLENLER BURDA LİSTELENECEK-->
          <!--Products Slider-->
          <!--Products Slider-->
          <section class="section product-banner-slider">
              <div class="container">
                  <div class="section-header style2 d-flex-center justify-content-sm-between">
                      <div class="section-header-left text-start">
                          <h2>Erkek Ayakkabı</h2>
                          <p>Shop our new arrivals from established brands</p>
                      </div>
                      <div class="section-header-right text-start text-sm-end mt-3 mt-sm-0">
                          <a href="shop-left-sidebar.html" class="btn btn-primary">View More <i
                                      class="icon anm anm-arw-right ms-2"></i></a>
                      </div>
                  </div>

                  <div class="row">
                      <div class="col-12 col-sm-12 col-md-12 col-lg-3 mb-4 mb-lg-0">
                        <?= mc_BannerList("banner-5") ?>
                      </div>

                      <div class="col-12 col-sm-12 col-md-12 col-lg-9">
                          <div class="grid-products product-slider-3items gp15 arwOut5 hov-arrow circle-arrow arrowlr-0">
                            <?= urunList('select * from urun Where  showCatIDs like "%|75|%" and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK YENİ ÜRÜN OLARAK SEÇİLENLER BURDA LİSTELENECEK-->


          <!--End Products Slider-->


          <!--End Parallax Banner-->


          <!--Products Slider-->
          <!--Products Slider-->
          <section class="section product-banner-slider pt-10">
              <div class="container">
                  <div class="section-header style2 d-flex-center justify-content-sm-between">
                      <div class="section-header-left text-start">
                          <h2>Erkek Bot</h2>
                          <p>Shop our new arrivals from established brands</p>
                      </div>
                      <div class="section-header-right text-start text-sm-end mt-3 mt-sm-0">
                          <a href="shop-left-sidebar.html" class="btn btn-primary">View More <i
                                      class="icon anm anm-arw-right ms-2"></i></a>
                      </div>
                  </div>

                  <div class="row">
                      <div class="col-12 col-sm-12 col-md-12 col-lg-9">
                          <div class="grid-products product-slider-3items gp15 arwOut5 hov-arrow circle-arrow arrowlr-0">
                            <?= urunList('select * from urun Where  showCatIDs like "%|76|%" and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                          </div>
                      </div>

                      <div class="col-12 col-sm-12 col-md-12 col-lg-3 mt-4 mt-lg-0">
                        <?= mc_BannerList("banner-6") ?>

                      </div>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--Products Slider-->
          <section class="section product-banner-slider">
              <div class="container">
                  <div class="section-header style2 d-flex-center justify-content-sm-between">
                      <div class="section-header-left text-start">
                          <h2>Kadın Ayakkabı</h2>
                          <p>Shop our new arrivals from established brands</p>
                      </div>
                      <div class="section-header-right text-start text-sm-end mt-3 mt-sm-0">
                          <a href="shop-left-sidebar.html" class="btn btn-primary">View More <i
                                      class="icon anm anm-arw-right ms-2"></i></a>
                      </div>
                  </div>

                  <div class="row">
                      <div class="col-12 col-sm-12 col-md-12 col-lg-3 mb-4 mb-lg-0">
                        <?= mc_BannerList("banner-5") ?>
                      </div>

                      <div class="col-12 col-sm-12 col-md-12 col-lg-9">
                          <div class="grid-products product-slider-3items gp15 arwOut5 hov-arrow circle-arrow arrowlr-0">
                            <?= urunList('select * from urun Where  showCatIDs like "%|108|%" and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->
          <!--Products Slider-->
          <section class="section product-banner-slider pt-10">
              <div class="container">
                  <div class="section-header style2 d-flex-center justify-content-sm-between">
                      <div class="section-header-left text-start">
                          <h2>Kadın Bot</h2>
                          <p>Shop our new arrivals from established brands</p>
                      </div>
                      <div class="section-header-right text-start text-sm-end mt-3 mt-sm-0">
                          <a href="shop-left-sidebar.html" class="btn btn-primary">View More <i
                                      class="icon anm anm-arw-right ms-2"></i></a>
                      </div>
                  </div>

                  <div class="row">
                      <div class="col-12 col-sm-12 col-md-12 col-lg-9">
                          <div class="grid-products product-slider-3items gp15 arwOut5 hov-arrow circle-arrow arrowlr-0">
                            <?= urunList('select * from urun Where  showCatIDs like "%|89|%" and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                          </div>
                      </div>

                      <div class="col-12 col-sm-12 col-md-12 col-lg-3 mt-4 mt-lg-0">
                        <?= mc_BannerList("banner-6") ?>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Products Slider-->


          <!--Products Section-->
          <section class="section product-grid-section pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2 class="mb-0">Yeni Ürünler</h2>
                      <p>Shop our new arrivals from established brands</p>
                  </div>

                  <div class="grid-products row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2">
                    <?= urunList('select * from urun Where  yeni=1 and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5">
                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg rounded-pill">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Section-->


          <!--Products Section-->
          <section class="section product-grid-section pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2 class="mb-0">İndirimli Ürünler</h2>
                      <p>Shop our new arrivals from established brands</p>
                  </div>

                  <div class="grid-products row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2">
                    <?= urunList('select * from urun Where  indirimde=1 and  active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5">
                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg rounded-pill">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Section-->


          <!--Products Section-->
          <section class="section product-grid-section pb-0">
              <div class="container">
                  <div class="section-header">
                      <h2 class="mb-0">En Çok Satan Ürünler</h2>
                      <p>Shop our new arrivals from established brands</p>
                  </div>

                  <div class="grid-products row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2">
                    <?= urunList('select * from urun Where  active=1 order by sold desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                  </div>

                  <div class="view-collection text-center mt-4 mt-md-5">
                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg rounded-pill">View Collection</a>
                  </div>
              </div>
          </section>
          <!--End Products Section-->

          <!--End Products Slider-->


          <!--Instagram Section-->

          <!--End Instagram Section-->
          <!--Products With Tabs-->
          <section class="section product-slider tab-slider-product">
              <div class="container">
                  <div class="section-header d-none">
                      <h2>Special Offers</h2>
                      <p>Browse the huge variety of our best seller</p>
                  </div>

                  <div class="tabs-listing">
                      <ul class="nav nav-tabs style1 justify-content-center" id="productTabs" role="tablist">
                          <li class="nav-item" role="presentation">
                              <button class="nav-link head-font active" id="bestsellers-tab" data-bs-toggle="tab"
                                      data-bs-target="#bestsellers" type="button" role="tab" aria-controls="bestsellers"
                                      aria-selected="true">En Çok Satanlar
                              </button>
                          </li>
                          <li class="nav-item" role="presentation">
                              <button class="nav-link head-font" id="newarrivals-tab" data-bs-toggle="tab"
                                      data-bs-target="#newarrivals" type="button" role="tab" aria-controls="newarrivals"
                                      aria-selected="false">İndirimli Ürünler
                              </button>
                          </li>
                          <li class="nav-item" role="presentation">
                              <button class="nav-link head-font" id="toprated-tab" data-bs-toggle="tab"
                                      data-bs-target="#toprated" type="button" role="tab" aria-controls="toprated"
                                      aria-selected="false">Vb. Bu Alanlar Güncellenebilecek
                              </button>
                          </li>
                      </ul>

                      <div class="tab-content" id="productTabsContent">
                          <div class="tab-pane show active" id="bestsellers" role="tabpanel"
                               aria-labelledby="bestsellers-tab">
                              <!--Product Grid-->
                              <div class="grid-products grid-view-items">
                                  <div class="row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-3 row-cols-2">
                                    <?= urunList('select * from urun Where  active=1 order by sold desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                                  </div>

                                  <div class="view-collection text-center mt-4 mt-md-5">
                                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg">Benzer
                                          Ürünler</a>
                                  </div>
                              </div>
                              <!--End Product Grid-->
                          </div>

                          <div class="tab-pane" id="newarrivals" role="tabpanel" aria-labelledby="newarrivals-tab">
                              <!--Product Grid-->
                              <div class="grid-products grid-view-items">
                                  <div class="row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-3 row-cols-2">
                                    <?= urunList('select * from urun Where  indirimde=1 and active=1 order by ID desc limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                                  </div>

                                  <div class="view-collection text-center mt-4 mt-md-5">
                                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg">Benzer
                                          Ürünler</a>
                                  </div>
                              </div>
                              <!--End Product Grid-->
                          </div>

                          <div class="tab-pane" id="toprated" role="tabpanel" aria-labelledby="toprated-tab">
                              <!--Product Grid-->
                              <div class="grid-products grid-view-items">
                                  <div class="row col-row product-options row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-3 row-cols-2">
                                    <?= urunList('select * from urun Where  active=1 order by rand() limit 0,8', 'empty', 'UrunListLiteShow'); ?>
                                  </div>

                                  <div class="view-collection text-center mt-4 mt-md-5">
                                      <a href="shop-left-sidebar.html" class="btn btn-secondary btn-lg">Benzer
                                          Ürünler</a>
                                  </div>
                              </div>
                              <!--End Product Grid-->
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!--End Products With Tabs-->    <!--Products With Tabs-->


          <!--Blog Post-->
          <section class="section home-blog-post">
              <div class="container">
                  <div class="section-header">
                      <p class="mb-2 mt-0">Latest post</p>
                      <h2>Most Recent News</h2>
                  </div>

                  <div class="blog-slider-3items gp15 arwOut5 hov-arrow">
                    <?= mc_CategoryStyle("showBlog") ?>
                  </div>
              </div>
          </section>
          <!--End Blog Post-->


      </div>
      <!-- End Body Container -->
  <?php else: ?>
      <div id="page-content"
           class=" page-<?= "" . seoFix($_GET["act"] == "" ? "home" : @$_GET["act"] . '' . @$_GET["op"]) ?>-box">
        <?php
        $singleBlockArray = array('alarmList', 'profile', 'bakiye', 'modDavet', 'modDavet-liste', 'havaleBildirim', 'adres', 'erim', 'showOrders', 'hataBildirim', 'iptal', 'shows');
        if (mc_user() == 'true') {
          array_push($singleBlockArray, "register", 'sifre', 'siparistakip');
        }
        if (in_array($_GET['act'], $singleBlockArray)) { ?>
            <div class="page-header text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 d-flex justify-content-between align-items-center">
                            <div class="page-title"><h1><?= currentTitle("0") ?></h1></div>
                            <!--Breadcrumbs-->
                            <div class="breadcrumbs">

                                <a href="/" title="Back to the home page">Anasayfa</a>
                              <?= str_replace(array('<li>', '</li>'), array('<span class="title"><i class="icon anm anm-angle-right-l"></i>', '</span>'), pageBreadCrumb()) ?>

                            </div>
                            <!--End Breadcrumbs-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                      <?php echo $PAGE_OUT; ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php $singleBlockArray = array("paketler", "markaList", "arama", "makale", "login", 'sepet', 'satinal', 'iletisim', 'basvuru', 'sss', 'showPage', 'showNews', 'haber', 'galeri', '404', 'makaleListe', 'showBlog', 'blog', 'puan');
        if (mc_user() == 'false') {
          array_push($singleBlockArray, "register", 'sifre', 'siparistakip');
        }
        if (in_array($_GET['act'], $singleBlockArray)) { ?>
            <div class="page-header text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 d-flex justify-content-between align-items-center">
                            <div class="page-title"><h1><?= currentTitle("0") ?></h1></div>
                            <!--Breadcrumbs-->
                            <div class="breadcrumbs">

                                <a href="/" title="Back to the home page">Anasayfa</a>
                              <?= str_replace(array('<li>', '</li>'), array('<span class="title"><i class="icon anm anm-angle-right-l"></i>', '</span>'), pageBreadCrumb()) ?>

                            </div>
                            <!--End Breadcrumbs-->
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                      <?php echo $PAGE_OUT; ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php $singleBlockArray = array('yeni', 'cokSatanlar', 'indirimde', 'onerilenler');
        if (in_array($_GET['act'], $singleBlockArray)) { ?>
            <div class="page-header text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 d-flex justify-content-between align-items-center">
                            <div class="page-title"><h1><?= currentTitle("0") ?></h1></div>
                            <!--Breadcrumbs-->
                            <div class="breadcrumbs">

                                <a href="/" title="Back to the home page">Anasayfa</a>
                              <?= str_replace(array('<li>', '</li>'), array('<span class="title"><i class="icon anm anm-angle-right-l"></i>', '</span>'), pageBreadCrumb()) ?>

                            </div>
                            <!--End Breadcrumbs-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                      <?php echo $PAGE_OUT; ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php $singleBlockArray = array('kategoriGoster');
        if (in_array($_GET['act'], $singleBlockArray)) { ?>
            <div class="page-header text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 d-flex justify-content-between align-items-center">
                            <div class="page-title"><h1><?= mc_CategoryStyle("showName") ?></h1></div>
                            <!--Breadcrumbs-->
                            <div class="breadcrumbs">

                                <a href="/" title="Back to the home page">Anasayfa</a>
                              <?= str_replace(array('<li>', '</li>'), array('<span class="title"><i class="icon anm anm-angle-right-l"></i>', '</span>'), simpleBreadCrumb()) ?>

                            </div>
                            <!--End Breadcrumbs-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <!--Category Slider-->

                <!--End Category Slider-->
                <div class="row">
                    <!--Sidebar-->
                    <div class="col-12 col-sm-12 col-md-12 col-lg-3 sidebar sidebar-bg filterbar">
                        <div class="closeFilter d-block d-lg-none"><i class="icon anm anm-times-r"></i></div>

                        <div class="sidebar-tags sidebar-sticky clearfix">
                          <?= mc_CatSideBar() ?>
                            <div class="clear"></div>
                          <?= insertBannerv5('banner-kategori') ?>
                        </div>
                    </div>
                    <!--End Sidebar-->

                    <!--Products-->
                    <div class="col-12 col-sm-12 col-md-12 col-lg-9 main-col">
                      <?php echo $PAGE_OUT; ?>
<?php


                      ?>
                    </div>
                    <!--End Products-->
                </div>
            </div>


        <?php } ?>
        <?php $singleBlockArray = array('urunDetay');
        if (in_array($_GET['act'], $singleBlockArray)) { ?>
            <div class="page-header text-center">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                            <!--Breadcrumbs-->
                            <div class="breadcrumbs">
                                <a href="/" title="Back to the home page">Anasayfa</a>
                              <?= str_replace(array('<li>', '</li>'), array('<span class="title"><i class="icon anm anm-angle-right-l"></i>', '</span>'), simpleBreadCrumb()) ?>
                            </div>
                            <!--End Breadcrumbs-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">

              <?= str_replace("<STYLE>body,img,div img {width: 100%;}</STYLE>", "", $PAGE_OUT); ?>

            </div>
        <?php } ?>
      </div>
  <?php endif; ?>
    <!--Footer-->
    <div class="footer">
        <div class="newsletterbg clearfix">
            <div class="container">
                <form action="#" method="post" class="footer-newsletter"
                      onsubmit="ebultenSubmit('ebulten');return false;">
                    <div class="row align-items-center">
                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-md-0">
                            <label class="h3 mb-1 clr-none">HABERDAR OLUN</label>
                            <p>Bültenimize üye olup yeniliklerden ve özel fiyatlı ürünlerden haberdar olun.</p>
                        </div>
                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="input-group">
                                <input type="email" class="form-control input-group-field newsletter-input" id="ebulten"
                                       name="email" value="" placeholder="E-posta adresinizi yazınız" required/>
                                <button type="submit" class="input-group-btn btn btn-secondary newsletter-submit"
                                        name="commit">Kaydol
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="footer-top clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3 footer-links">
                        <h4 class="h4">Kurumsal</h4>
                        <ul>
                          <?= mc_Page("showLeft") ?>
                        </ul>
                    </div>
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3 footer-links">
                        <h4 class="h4">Destek</h4>
                        <ul>
                          <?= mc_Page("showBottom") ?>
                        </ul>
                    </div>
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3 footer-links">
                        <h4 class="h4">Hızlı Erişim</h4>
                        <ul>
                          <?= mc_Page("showFront") ?>
                        </ul>
                    </div>
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3 footer-contact">
                        <h4 class="h4">İletişim</h4>
                        <p class="address d-flex"><i
                                    class="icon anm anm-map-marker-al pt-1"></i> <?= siteConfig("firma_adres") ?></p>
                        <p class="phone d-flex align-items-center"><i class="icon anm anm-phone-l"></i> <b
                                    class="me-1 d-none">Telefon:</b> <a
                                    href="tel:<?= siteConfig("firma_tel") ?>"><?= siteConfig("firma_tel") ?>/a></p>
                        <p class="email d-flex align-items-center"><i class="icon anm anm-envelope-l"></i> <b
                                    class="me-1 d-none">Email:</b> <a
                                    href="mailto:<?= siteConfig("firma_email") ?>"><?= siteConfig("firma_email") ?></a>
                        </p>
                        <ul class="list-inline social-icons mt-3">
                            <li class="list-inline-item"><a href="<?= siteConfig("facebook_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Facebook"><i class="icon anm anm-facebook-f"></i></a>
                            </li>
                            <li class="list-inline-item"><a href="<?= siteConfig("twitter_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Twitter"><i class="icon anm anm-twitter"></i></a>
                            </li>
                            <li class="list-inline-item"><a href="<?= siteConfig("pinterest_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Pinterest"><i
                                            class="icon anm anm-pinterest-p"></i></a></li>
                            <li class="list-inline-item"><a href="<?= siteConfig("linkedin_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Linkedin"><i
                                            class="icon anm anm-linkedin-in"></i></a></li>
                            <li class="list-inline-item"><a href="<?= siteConfig("instagram_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Instagram"><i class="icon anm anm-instagram"></i></a>
                            </li>
                            <li class="list-inline-item"><a href="<?= siteConfig("youtube_URL") ?>"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Youtube"><i class="icon anm anm-youtube"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom clearfix">
            <div class="container">
                <div class="d-flex-center flex-column justify-content-md-between flex-md-row-reverse">
                    <ul class="payment-icons d-flex-center mb-2 mb-md-0">
                        <li><i class="icon anm anm-cc-visa"></i></li>
                        <li><i class="icon anm anm-cc-mastercard"></i></li>
                        <li><i class="icon anm anm-cc-amex"></i></li>
                        <li><i class="icon anm anm-cc-paypal"></i></li>
                        <li><i class="icon anm anm-cc-discover"></i></li>
                        <li><i class="icon anm anm-cc-stripe"></i></li>
                        <li><i class="icon anm anm-cc-jcb"></i></li>
                    </ul>
                    <div class="copytext">&copy; 2024 <?= siteConfig("firma_adi") ?>. All Rights Reserved.</div>
                </div>
            </div>
        </div>
    </div>
    <!--End Footer-->

    <!--Sticky Menubar Mobile-->
    <div class="menubar-mobile d-flex align-items-center justify-content-between d-lg-none">

        <div class="menubar-account menubar-item">
            <a href="my-account.html"><i class="menubar-icon icon anm anm-user-al"></i><span class="menubar-label">Hesabım</span></a>
        </div>
        <div class="menubar-search menubar-item">
            <a href="/"><span class="menubar-icon anm anm-home-l"></span><span
                        class="menubar-label">Anasayfa</span></a>
        </div>
        <div class="menubar-wish menubar-item">
            <a href="ac/alarmList">
                <span class="span-count position-relative text-center"><i class="menubar-icon icon anm anm-heart-l"></i></span>
                <span class="menubar-label">Favorilerim</span>
            </a>
        </div>
        <div class="menubar-cart menubar-item">
            <a href="#;" class="btn-minicart" data-bs-toggle="offcanvas" data-bs-target="#minicart-drawer">
                <span class="span-count position-relative text-center"><i
                            class="menubar-icon icon anm anm-cart-l"></i><span class="cart-count counter menubar-count toplamUrun"><?php echo basketInfo('toplamUrun', ''); ?></span></span>
                <span class="menubar-label">Sepetim</span>
            </a>
        </div>
    </div>
    <!--End Sticky Menubar Mobile-->

    <!--Scoll Top-->
    <div id="site-scroll"><i class="icon anm anm-arw-up"></i></div>
    <!--End Scoll Top-->


    <!-- Including Jquery/Javascript -->
    <!-- Plugins JS -->
    <script src="<?= mc_template("assets/js/plugins.js") ?>"></script>
    <!-- Main JS -->


    <!-- Elevatezoom Zoom -->
    <script src="<?= mc_template("assets/js/vendor/jquery.elevatezoom.js") ?>"></script>
    <script>
        $(document).ready(function () {
            /* Product Zoom */
            function product_zoom() {
                $(".zoompro").elevateZoom({
                    gallery: "gallery",
                    galleryActiveClass: "active",
                    zoomWindowWidth: 300,
                    zoomWindowHeight: 100,
                    scrollZoom: false,
                    zoomType: "inner",
                    cursor: "crosshair"
                });
            }

            product_zoom();
        });


    </script>

    <!-- Main JS -->
    <script src="<?= mc_template("assets/js/main.js") ?>"></script>

    <!-- Photoswipe Gallery JS -->
    <script src="<?= mc_template("assets/js/vendor/photoswipe.min.js") ?>"></script>
    <script>

        $(function () {

        $('#gallery .slick-slide a').click(function() {


            $('#gallery .slick-slide.slick-current').removeClass("slick-current");
            $(this).closest('div').closest('.slick-slide').addClass("slick-current");
            $('.lightboximages a').attr("href",$(this).attr("data-image"));

        });



            var $pswp = $('.pswp')[0],
                image = [],
                getItems = function () {
                    var items = [];
                    $('.product-thumb-vertical-hide  > a').each(function () {
                        var $href = $(this).attr('data-image'),
                            $size = $(this).data('size').split('x'),
                            item = {
                                src: $href,
                                w: $size[0],
                                h: $size[1]
                            };


                            items.push(item);


                    });
                    return items;
                };
            var items = getItems();




            $.each(items, function (index, value) {


                image[index] = new Image();
                image[index].src = value['src'];
            });
            $('.prlightbox').on('click', function (event) {
                event.preventDefault();


                var $index = $('#gallery .slick-slide.slick-current').attr('data-slick-index');
                $index++;
                $index = $index - 1;

                var options = {
                    index: $index,
                    bgOpacity: 0.7,
                    showHideOpacity: true,

                };
                var lightBox = new PhotoSwipe($pswp, PhotoSwipeUI_Default, items, options);
                lightBox.init();
            });
            reloadBasketDrawer();
        });
    </script>

    <div class="pswp" tabindex="-1" role="dialog">
        <div class="pswp__bg"></div>
        <div class="pswp__scroll-wrap">
            <div class="pswp__container">
                <div class="pswp__item"></div>
                <div class="pswp__item"></div>
                <div class="pswp__item"></div>
            </div>
            <div class="pswp__ui pswp__ui--hidden">
                <div class="pswp__top-bar">
                    <div class="pswp__counter"></div>
                    <button class="pswp__button pswp__button--close" title="Close (Esc)"></button>
                    <button class="pswp__button pswp__button--share" title="Share"></button>
                    <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>
                    <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
                    <div class="pswp__preloader">
                        <div class="pswp__preloader__icn">
                            <div class="pswp__preloader__cut">
                                <div class="pswp__preloader__donut"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                    <div class="pswp__share-tooltip"></div>
                </div>
                <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button>
                <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button>
                <div class="pswp__caption">
                    <div class="pswp__caption__center"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="addtocart-modal modal fade" id="var167cart_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div method="post" action="#" id="product-form-addtocart" class="product-form align-items-center">
                        <h3 class="title mb-3 text-success text-center">Haber Ver</h3>
                        <h5 class=" mb-3 text-success text-center">Beğendiğin modelin numarası kalmadıysa, numara talep
                            edebilirsin!</h5>
                        <div class="row d-flex-center text-center">

                            <div class="col-md-12 mt-3 mt-md-0" id="var167cart_modal-content">
                                <div class="SPajaxLoader"><img src="assets/images/ajax-loader.gif"/></div>
                            </div>
                            <script>

                                $('[data-bs-target="#var167cart_modal"]').click(function () {

                                    $.ajax({
                                        type: "GET",
                                        url: "ac/productVaryant?ID=" + $(this).attr("data-productID") + "&varID=" + $(this).attr("data-varID"),
                                        dataType: "text",
                                        success: function (data) {
                                            $("#var167cart_modal-content").html(data);
                                            $("#bedensecin a").click(function () {

                                                $("#bedensecin a.active").removeClass("active");
                                                $(this).addClass("active");
                                                return false;
                                            });
                                            $("#product-form-addtocart .product-checkout").click(function () {

                                                $.ajax({
                                                    type: "GET",
                                                    url: "ac/productVaryantPost?name=" + $("[name=name]").val() + "&email=" + $("[name=email]").val() + "&telephone=" + $("[name=telephone]").val() + "&var=" + $("#bedensecin a.active").text() + "&ID=" + $("#bedensecin a.active").attr("data-productID"),
                                                    dataType: "text",
                                                    success: function (data) {

                                                        if (data == 1) {

                                                            myalert("Talep İletildi.", "success");
                                                        } else {
                                                            myalert("İşlem Sırasında Hata Oluştu", "warning");
                                                        }


                                                    }
                                                });

                                                return false;
                                            });
                                        }
                                    });

                                });

                                $(".urunSecim_ozellik1detay li").click(function () {
                                    $(".product-availability strong").text($(this).attr("stok"));
                                });


                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="addtocart-modal modal fade" id="var168cart_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div method="post" action="#" id="product-form-addtocart" class="product-form align-items-center">
                        <h3 class="title mb-3 text-success text-center">Diğer Renkler</h3>

                        <div class="row d-flex-center text-center">

                            <div class="col-md-12 mt-3 mt-md-0" id="var168cart_modal-content">
                                <div class="SPajaxLoader"><img src="assets/images/ajax-loader.gif"/></div>
                            </div>
                            <script>

                                $('[data-bs-target="#var168cart_modal"]').click(function () {

                                    $.ajax({
                                        type: "GET",
                                        url: "ac/productColor?ID=" + $(this).attr("data-productID") ,
                                        dataType: "text",
                                        success: function (data) {
                                            $("#var168cart_modal-content").html(data);

                                        }
                                    });

                                });



                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  <?= generateTemplateFinish() ?>
</div>
<!--End Page Wrapper-->
</body>
</html>