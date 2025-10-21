<!DOCTYPE html>
<html lang='tr'>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= str_replace('<meta name="robots" content="noindex, nofollow"/>', '', generateTemplateHead()); ?>
    <link  href="/templates/deymend/assets/css/all-css.php" as="style" rel='stylesheet' crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link  as="style" href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap" rel='stylesheet'>
    <link  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" as="style" rel='stylesheet' crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" crossorigin/>

    <!-- Sadece ihtiyaç varsa ek CSS (SweetAlert, Bar Rating) -->
    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.4.4/sweetalert2.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.2/themes/css-stars.min.css" />
    -->
  <?php
  $domain = 'https://www.trendi.com.tr';
  $currentUri = $_SERVER['REQUEST_URI'];
  $cleanUri = preg_replace('#^/(en|de|ar|fr|ru|it|es|nl|da|no|sv|pt|ja|zh)(/|$)#i', '/', $currentUri);
  $cleanUri = rtrim($cleanUri, '/');
  echo '<link rel="alternate" hreflang="tr" href="' . $domain . $cleanUri . '" />' . PHP_EOL;
  echo '<link rel="alternate" hreflang="x-default" href="' . $domain . $cleanUri . '" />' . PHP_EOL;
  ?>

</head>
<?php

$domain = 'https://www.trendi.com.tr';
$currentUri = $_SERVER['REQUEST_URI'];
$cleanUri = preg_replace('#^/(en|de|ar|fr|ru|it|es|nl|da|no|sv|pt|ja|zh)(/|$)#i', '/', $currentUri);
$cleanUri = rtrim($cleanUri, '/');
echo '<link rel="alternate" hreflang="tr" href="' . $domain . $cleanUri . '" />' . PHP_EOL;
echo '<link rel="alternate" hreflang="x-default" href="' . $domain . $cleanUri . '" />' . PHP_EOL;
?>
</head>

<body class="<?= ($_GET["act"] != "urunDetay" ? "template-index index-demo1" : "template-product product-layout2") ?>">
<!--Page Wrapper-->
<div class="page-wrapper">
  <?php if (!pro_Optimizer()): ?>

<!-- SEO + A11y Uyumlu Marquee -->
<div class="topbar-slider clearfix" role="region" aria-label="Kampanya Duyuruları">
  <div class="container-fluid">
    <div class="marquee-text">
      <div class="top-info-bar d-flex" aria-live="polite">

        <!-- BLOK 1 -->
        <div class="flex-item center">
          <a href="/koleksiyon" aria-label="Kadın iç giyim koleksiyonları - kaliteli kumaşlarla zamansız şıklık">
            <span><i class="anm anm-worldwide" aria-hidden="true"></i> %100 pamuklu iç giyim kumaşlarıyla zamansız şıklık</span>
          </a>
          <a href="/teslimat" aria-label="Gizli paketleme ve 900 TL üzeri ücretsiz kargo avantajı">
            <span><i class="anm anm-truck-l" aria-hidden="true"></i> Gizli paketleme & 900₺ üzeri ücretsiz kargo fırsatı</span>
          </a>
          <a href="/iade" aria-label="Güvenli ödeme sistemleri ve kolay iade süreci hakkında bilgi">
            <span><i class="anm anm-redo-ar" aria-hidden="true"></i> Güvenli ödeme & 14 gün kolay iade süreci</span>
          </a>
        </div>

        <!-- BLOK 2 -->
        <div class="flex-item center">
          <a href="/stil" aria-label="Evde konforlu ve şık iç giyim stilleri">
            <span><i class="anm anm-worldwide" aria-hidden="true"></i> Şıklığınızı tamamlayan iç giyim konforu</span>
          </a>
          <a href="/kampanya" aria-label="İç giyimde seçili ürünlerde net %30 indirim kampanyası">
            <span><i class="anm anm-truck-l" aria-hidden="true"></i> Seçili ürünlerde NET %30 indirim başladı!</span>
          </a>
          <a href="/destek" aria-label="7 gün 24 saat müşteri hizmeti ve destek hizmeti hakkında bilgi">
            <span><i class="anm anm-redo-ar" aria-hidden="true"></i> 7/24 müşteri desteği & iade kolaylığı</span>
          </a>
        </div>

        <!-- BLOK 3 -->
        <div class="flex-item center">
          <a href="/yeni-koleksiyon" aria-label="Yeni sezon 'Pastel Rüyalar' iç giyim koleksiyonu">
            <span><i class="anm anm-worldwide" aria-hidden="true"></i> Yeni sezon: ‘Pastel Rüyalar’ koleksiyonu yayında</span>
          </a>
          <a href="https://instagram.com/trendicomtr" target="_blank" rel="noopener" aria-label="Trendi'nin Instagram hesabını ziyaret edin">
            <span><i class="anm anm-truck-l" aria-hidden="true"></i> Instagram’da bizi keşfedin: @trendicomtr</span>
          </a>
          <a href="/hediye-kampanya" aria-label="3 ürün alana 1 ürün hediye kampanyası hakkında bilgi">
            <span><i class="anm anm-redo-ar" aria-hidden="true"></i> Sepetine 3 ürün ekle, 1’i bizden hediye!</span>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>



      <!--İNCLUDE OLARAK BU ŞEKİLDE ÇEKİLECEK DİNAMİK OLARAK İŞLEM YAPILMAYACAK FTP'DEN DÜZENLENECEK-->
      <!--End Marquee Text-->
  <?php endif; ?>
    <!--Header-->
   <?php include("header.php")?>
    <!--End Header-->
  <?php if (!pro_Optimizer()): ?>
      <!--Mobile Menu-->
    <?php include("include/mobil_menu.php") ?>
  <?php endif; ?>
    <!--End Mobile Menu-->
  <?php if ($_GET['act'] == ""): ?>
      <!-- Body Container -->
      <div id="page-content" class="mb-0">
        <?php if (!pro_Optimizer()): ?>
            <!--Home Slideshow-->
          <?php include("include/home_slider.php") ?>
            <!--End Home Slideshow-->
        <?php endif; ?>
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
          <section class="hero-wrapper">
              <div class="hero-left">
                  <img
                          src="resimleri/large.webp"
                          alt="Büyük Görsel"
                          width="827"
                          height="440"
                          fetchpriority="high"
                  >
              </div>

              <div class="hero-right">
                  <img src="resimleri/small-1.webp" alt="Küçük 1" loading="lazy" width="200" height="106">
                  <img src="resimleri/small-2.webp" alt="Küçük 2" loading="lazy" width="200" height="106">
                  <img src="resimleri/small-3.webp" alt="Küçük 3" loading="lazy" width="200" height="106">
                  <img src="resimleri/small-4.webp" alt="Küçük 4" loading="lazy" width="200" height="106">
              </div>
          </section>

          <!-- Kategori Tanıtım Kartları -->
          <section class="kategori-tanitim-bolumu">
              <div class="kategori-grid">
                  <a href="/kadin/sutyen-modelleri" class="kategori-kutu">
                      <img src="resimleri/sutyen-model.webp" alt="Kırmızı dantelli sütyen model fotoğrafı">
                      <div class="kategori-baslik">Sütyen Modelleri</div>
                  </a>
                  <a href="/kadin/gecelik-modelleri" class="kategori-kutu">
                      <img src="resimleri/gecelik-model.webp" alt="Kırmızı beyaz puantiyeli gecelik giyen kadın">
                      <div class="kategori-baslik">Gecelik Modelleri</div>
                  </a>
                  <a href="/kadin/fantezi-ic-giyim" class="kategori-kutu">
                      <img src="resimleri/fantezi-ic.webp" alt="Fantezi iç giyim ürünleri siyah dantelli tasarım">
                      <div class="kategori-baslik">Fantezi İç Giyim</div>
                  </a>
                  <a href="/kadin/pijama-takimlari" class="kategori-kutu">
                      <img src="resimleri/pijamalar.webp" alt="Desenli kadın pijama takımı ürün fotoğrafı">
                      <div class="kategori-baslik">Pijama Takımları</div>
                  </a>
                  <a href="/kadin/sporcu-tayt" class="kategori-kutu">
                      <img src="resimleri/sporcu-tayt.webp" alt="Siyah sporcu taytı giyen kadın">
                      <div class="kategori-baslik">Sporcu Taytları</div>
                  </a>
                  <a href="/kadin/bikini-kampanya" class="kategori-kutu">
                      <img src="resimleri/bikini.webp" alt="Çiçek desenli renkli bikini seti">
                      <div class="kategori-baslik">Bikini Kampanyaları</div>
                  </a>
                  <a href="/kadin/plaj-elbiseleri" class="kategori-kutu">
                      <img src="resimleri/plaj.webp" alt="Renkli plaj elbisesi model fotoğrafı">
                      <div class="kategori-baslik">Plaj Elbiseleri</div>
                  </a>
                  <a href="/erkek/erkek-atletleri" class="kategori-kutu">
                      <img src="resimleri/erk.webp" alt="Pamuklu beyaz erkek atleti ürün fotoğrafı">
                      <div class="kategori-baslik">Erkek Atletleri</div>
                  </a>
              </div>
          </section>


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

                                <a href="/" title="Ana Sayfaya Dön">Anasayfa</a>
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

                                <a href="/" title="Ana Sayfaya Dön">Anasayfa</a>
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

                                <a href="/" title="Ana Sayfaya Dön">Anasayfa</a>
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

                                <a href="/" title="Ana Sayfaya Dön">Anasayfa</a>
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
                            <script>
                                $(document).ready(function() {
                                    var pathSegments = window.location.pathname.toLowerCase().split("/").filter(Boolean);
                                    if (pathSegments.length === 0) return;

                                    var mainCategory = pathSegments[0];   // örn: "kadin"
                                    var subCategory = pathSegments[1];    // örn: "atlet"

                                    // Ana kategori li'sini bul ve aktif yap
                                    $("li.menu-level-0, li.menu-level-1, li.menu-level-2").each(function() {
                                        var $li = $(this);
                                        var liClasses = $li.attr("class") || "";

                                        // Ana kategori eşleşmesi
                                        if (liClasses.includes(mainCategory)) {
                                            $li.children("a.site-nav").addClass("active");
                                            $li.children("a.site-nav").next().show("");

                                            // Alt kategori varsa
                                            if (subCategory) {
                                                $li.find("li").each(function() {
                                                    var $subLi = $(this);
                                                    var subClasses = $subLi.attr("class") || "";
                                                    if (subClasses.includes(subCategory)) {
                                                        $subLi.children("a.site-nav").addClass("active");
                                                    }
                                                });
                                            }
                                        }
                                    });
                                });

                            </script>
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
                                <a href="/" title="Ana Sayfaya Dön">Anasayfa</a>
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

    <footer class="site-footer">
        <div class="footer-container footer-top-section-desktop">
            <a class="footer-logo" aria-label="Logo" href="/">
                <img src="/resimleri/trendi-footer-logo.png" alt="Trendi Logo">
            </a>
            <div class="fast-contact">
                <a class="contact-link" href="tel:0(216) 253 11 11">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 22">
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M13.674 11.655v5.732A3.623 3.623 0 0 1 10.062 21h-5.45A3.623 3.623 0 0 1 1 17.387V4.612A3.623 3.623 0 0 1 4.612 1h5.45c1.488 0 2.773.912 3.324 2.203M6.35 17.352h1.946M13.674 5.648c.456.457.738 1.087.738 1.783s-.282 1.327-.738 1.783M16.295 4.328a4.37 4.37 0 0 1 1.284 3.102c0 1.211-.49 2.308-1.284 3.101"></path>
                    </svg>
                    0(540) 253 11 11</a>
                <div class="contact-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22">
                        <path stroke="#6A6A74" stroke-dasharray="3 3" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M10.998 20.999c5.522 0 9.999-4.477 9.999-10S16.52 1 10.998 1 1 5.477 1 11s4.476 9.999 9.998 9.999"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M18.9 4.87A9.98 9.98 0 0 0 10.997 1C5.476 1 1 5.477 1 11s4.476 9.999 9.998 9.999M19.884 6.414H15.82M19.885 6.412V2.348"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M10.998 5.602V11l2.253 1.44"></path>
                    </svg>
                    <div>
                        <div class="contact-label">Çalışma saatleri</div>
                        <div class="contact-info">Pzt-Cum 09:00 - 19:00</div>
                    </div>
                </div>
                <a class="contact-link" href="mailto:info@trendi.com.tr">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22">
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.785 11.463V3.778A2.78 2.78 0 0 1 6.563 1h8.88a2.78 2.78 0 0 1 2.779 2.778v7.684"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.785 7.273 2.2 8.86A4.098 4.098 0 0 0 1 11.756v5.398a3.72 3.72 0 0 0 3.721 3.722H17.28A3.72 3.72 0 0 0 21 17.154v-5.398a4.1 4.1 0 0 0-1.2-2.897l-1.578-1.578"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="m20.266 9.418-2.044 2.044-2.58 2.58-2.426 2.426a3.13 3.13 0 0 1-4.426 0l-2.425-2.425-2.58-2.58-2.049-2.049"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M7.549 8.149 9.22 9.643c.545.487 1.373.47 1.898-.037l3.925-3.79"></path>
                    </svg>
                    info@orvella.com.tr</a>
            </div>
        </div>

        <div class="footer-container footer-middle-section">
            <div class="footer-left-column">

                <div class="social-section">
                    <div class="social-title">Sosyal medya hesaplarımız</div>
                    <div class="social-icons">
                        <a title="Instagram" target="_blank" href="https://www.instagram.com/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="24" fill="none"
                                 viewBox="0 0 21 24">
                                <g clip-path="url(#instagram-social_svg__a)">
                                    <path fill="#2D3141"
                                          d="M10.505 6.61a5.377 5.377 0 0 0-5.386 5.386 5.377 5.377 0 0 0 5.386 5.386 5.377 5.377 0 0 0 5.386-5.386 5.377 5.377 0 0 0-5.386-5.386m0 8.887a3.51 3.51 0 0 1-3.502-3.501 3.505 3.505 0 0 1 3.502-3.502 3.505 3.505 0 0 1 3.501 3.502 3.51 3.51 0 0 1-3.501 3.501m6.862-9.108c0 .699-.562 1.257-1.256 1.257a1.256 1.256 0 1 1 1.256-1.256m3.567 1.275c-.08-1.682-.464-3.173-1.696-4.401-1.229-1.228-2.72-1.613-4.402-1.697-1.734-.098-6.933-.098-8.667 0C4.49 1.646 3 2.03 1.767 3.258S.155 5.977.07 7.66c-.098 1.734-.098 6.933 0 8.667.08 1.683.464 3.173 1.697 4.401C3 21.958 4.486 22.342 6.17 22.426c1.734.099 6.933.099 8.667 0 1.683-.08 3.173-.464 4.402-1.697 1.228-1.228 1.612-2.718 1.697-4.401.098-1.734.098-6.928 0-8.663m-2.24 10.524a3.55 3.55 0 0 1-1.997 1.997c-1.383.548-4.664.422-6.192.422s-4.814.122-6.192-.422a3.55 3.55 0 0 1-1.997-1.997c-.549-1.383-.422-4.664-.422-6.192s-.122-4.814.422-6.192a3.55 3.55 0 0 1 1.997-1.997c1.382-.549 4.664-.422 6.192-.422s4.814-.122 6.192.422a3.55 3.55 0 0 1 1.997 1.997c.548 1.382.422 4.664.422 6.192s.126 4.814-.422 6.192"></path>
                                </g>
                                <defs>
                                    <clipPath id="instagram-social_svg__a">
                                        <path fill="#fff" d="M0 0h21v24H0z"></path>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                        <a title="Pinterest" target="_blank" href="https://tr.pinterest.com/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" fill="none"
                                 viewBox="0 0 24 25">
                                <path fill="#2D3141"
                                      d="M7.55 23.144c-.15-1.36-.04-2.67.25-3.93l1.2-5.17a7 7 0 0 1-.34-2.07c0-1.68.8-2.88 2.08-2.88.88 0 1.53.62 1.53 1.8q0 .57-.22 1.28l-.53 1.73q-.15.5-.15.91c0 1.2.92 1.88 2.09 1.88 2.08 0 3.57-2.16 3.57-4.96 0-3.12-2.04-5.11-5.06-5.11-3.36 0-5.49 2.19-5.49 5.23 0 1.23.38 2.37 1.11 3.15-.24.4-.5.48-.88.48-1.2 0-2.34-1.7-2.34-4 0-3.99 3.2-7.16 7.68-7.16 4.7 0 7.66 3.28 7.66 7.33 0 4.07-2.88 7.13-5.98 7.13a3.8 3.8 0 0 1-3.07-1.47l-.61 2.5c-.33 1.28-.83 2.5-1.62 3.67A12 12 0 0 0 24 12.014a12 12 0 1 0-16.45 11.13"></path>
                            </svg>
                        </a>
                        <a title="YouTube" target="_blank" href="https://www.youtube.com/channel/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="22" fill="none"
                                 viewBox="0 0 24 22">
                                <path fill="#2D3141"
                                      d="M22.904 5.171a2.86 2.86 0 0 0-2.013-2.025C19.116 2.667 12 2.667 12 2.667s-7.117 0-8.892.48A2.86 2.86 0 0 0 1.096 5.17C.62 6.96.62 10.684.62 10.684s0 3.725.475 5.512a2.81 2.81 0 0 0 2.012 1.992c1.775.479 8.892.479 8.892.479s7.116 0 8.891-.48a2.82 2.82 0 0 0 2.013-1.99c.475-1.788.475-5.513.475-5.513s0-3.725-.475-5.513m-13.23 8.896V7.3l5.947 3.384z"></path>
                            </svg>
                        </a>
                        <a title="Facebook" target="_blank" href="https://www.facebook.com/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="24" fill="none"
                                 viewBox="0 0 21 24">
                                <path fill="#2D3141"
                                      d="M3 1.5c-1.655 0-3 1.345-3 3v15c0 1.655 1.345 3 3 3h4.603v-6.834H5.128V12h2.475v-1.58c0-4.082 1.847-5.976 5.86-5.976.759 0 2.071.15 2.61.3v3.319a16 16 0 0 0-1.387-.047c-1.969 0-2.728.745-2.728 2.68V12h3.919l-.675 3.666h-3.249V22.5H18c1.655 0 3-1.345 3-3v-15c0-1.655-1.345-3-3-3z"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="language-switcher-desktop">
                    <a href="/en" title="English" class="lang-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480">
                            <path fill="#012169" d="M0 0h640v480H0z"></path>
                            <path fill="#FFF"
                                  d="m75 0 244 181L562 0h78v62L400 241l240 178v61h-80L320 301 81 480H0v-60l239-178L0 64V0z"></path>
                            <path fill="#C8102E"
                                  d="m424 281 216 159v40L369 281zm-184 20 6 35L54 480H0zM640 0v3L391 191l2-44L590 0zM0 0l239 176h-60L0 42z"></path>
                            <path fill="#FFF" d="M241 0v480h160V0zM0 160v160h640V160z"></path>
                            <path fill="#C8102E" d="M0 193v96h640v-96zM273 0v480h96V0z"></path>
                        </svg>
                        English</a>
                </div>
            </div>

            <div class="fast-contact-mobile">
                <a class="contact-link" href="tel:0(540) 253 11 11">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 22">
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M13.674 11.655v5.732A3.623 3.623 0 0 1 10.062 21h-5.45A3.623 3.623 0 0 1 1 17.387V4.612A3.623 3.623 0 0 1 4.612 1h5.45c1.488 0 2.773.912 3.324 2.203M6.35 17.352h1.946M13.674 5.648c.456.457.738 1.087.738 1.783s-.282 1.327-.738 1.783M16.295 4.328a4.37 4.37 0 0 1 1.284 3.102c0 1.211-.49 2.308-1.284 3.101"></path>
                    </svg>
                    0(540) 253 11 11
                </a>
                <div class="contact-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22">
                        <path stroke="#6A6A74" stroke-dasharray="3 3" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M10.998 20.999c5.522 0 9.999-4.477 9.999-10S16.52 1 10.998 1 1 5.477 1 11s4.476 9.999 9.998 9.999"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M18.9 4.87A9.98 9.98 0 0 0 10.997 1C5.476 1 1 5.477 1 11s4.476 9.999 9.998 9.999M19.884 6.414H15.82M19.885 6.412V2.348"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M10.998 5.602V11l2.253 1.44"></path>
                    </svg>
                    <div>
                        <div class="contact-label">Çalışma saatleri</div>
                        <div class="contact-info">Pzt-Cum 09:00 - 19:00</div>
                    </div>
                </div>
                <a class="contact-link" href="mailto:info@trendi.com.tr">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22">
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.785 11.463V3.778A2.78 2.78 0 0 1 6.563 1h8.88a2.78 2.78 0 0 1 2.779 2.778v7.684"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.785 7.273 2.2 8.86A4.098 4.098 0 0 0 1 11.756v5.398a3.72 3.72 0 0 0 3.721 3.722H17.28A3.72 3.72 0 0 0 21 17.154v-5.398a4.1 4.1 0 0 0-1.2-2.897l-1.578-1.578"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="m20.266 9.418-2.044 2.044-2.58 2.58-2.426 2.426a3.13 3.13 0 0 1-4.426 0l-2.425-2.425-2.58-2.58-2.049-2.049"></path>
                        <path stroke="#6A6A74" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M7.549 8.149 9.22 9.643c.545.487 1.373.47 1.898-.037l3.925-3.79"></path>
                    </svg>
                    info@orvella.com.tr
                </a>
            </div>

            <div class="footer-menus">
                <div class="menu-column">
    <span class="menu-title" data-menu-toggle="menu-1">
        <span>Yardım Merkezi</span>
        <svg class="menu-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
             fill="none" viewBox="0 0 16 16">
            <path stroke="#FF8189" stroke-linecap="round" d="M1 8h14M8 15V1"></path>
        </svg>
    </span>
    <ul class="menu-list" id="menu-1">
        <li><a class="menu-link" href="/ic/siparis-takibi">Sipariş Takibi</a></li>
        <li><a class="menu-link" href="/ic/iade-degisim-ve-iptal-islemleri">İade, Değişim ve İptal</a></li>
        <li><a class="menu-link" href="/ic/sikca-sorulan-sorular">Sıkça Sorulan Sorular</a></li>
        <li><a class="menu-link" href="/ic/teslimat-kosullari">Teslimat Koşulları</a></li>
        <li><a class="menu-link" href="/ic/guvenli-odeme">Güvenlik Ödeme</a></li>
    </ul>
</div>
                <div class="menu-column">
                    <span class="menu-title" data-menu-toggle="menu-2"><span>Popüler Kategoriler</span>
                        <svg class="menu-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                             fill="none" viewBox="0 0 16 16">
                            <path stroke="#FF8189" stroke-linecap="round" d="M1 8h14M8 15V1"></path>
                        </svg>
                    </span>
                    <ul class="menu-list" id="menu-2">
                        <li><a class="menu-link" href="/altin">Altın</a></li>
                        <li><a class="menu-link" href="/pirlanta">Pırlanta</a></li>
                        <li><a class="menu-link" href="/elmas">Elmas</a></li>
                        <li><a class="menu-link" href="/setler">Setler</a></li>
                        <li><a class="menu-link" href="/cocuk">Çocuk</a></li>
                        <li><a class="menu-link" href="/outlet">Outlet</a></li>
                    </ul>
                </div>
                <div class="menu-column">
                    <span class="menu-title" data-menu-toggle="menu-3"><span>Özel Sayfalar</span>
                        <svg class="menu-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                             fill="none" viewBox="0 0 16 16">
                            <path stroke="#FF8189" stroke-linecap="round" d="M1 8h14M8 15V1"></path>
                        </svg>
                    </span>
                    <ul class="menu-list" id="menu-3">
                        <li><a class="menu-link" href="/c/sevgililer-gunu-indirimleri-hediyeleri">Sevgililer Günü
                                Hediyeleri</a></li>
                        <li><a class="menu-link" href="/c/11-kasim-indirimleri">11 Kasım İndirimleri</a></li>
                        <li><a class="menu-link" href="/c/yilbasi-hediye-firsatlari">Yılbaşı Hediye Fırsatları</a></li>
                        <li><a class="menu-link" href="/c/anneler-gunu-hediyeleri">Anneler Günü Hediyeleri</a></li>
                        <li><a class="menu-link" href="/c/babalar-gunu-hediyeleri">Babalar Günü Hediyeleri</a></li>
                        <li><a class="menu-link" href="/c/outlet-indirimleri">Outlet İndirimleri</a></li>
                    </ul>
                </div>
                <div class="menu-column">
                    <span class="menu-title" data-menu-toggle="menu-4"><span>Kurumsal</span>
                        <svg class="menu-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                             fill="none" viewBox="0 0 16 16">
                            <path stroke="#FF8189" stroke-linecap="round" d="M1 8h14M8 15V1"></path>
                        </svg>
                    </span>
                    <ul class="menu-list" id="menu-4">
                        <li><a class="menu-link" href="/ic/hakkimizda">Hakkımızda</a></li>
                        <li><a class="menu-link" href="/ic/insan-kaynaklari-politikasi">IK Politikamız</a></li>
                        <li><a class="menu-link" href="/ic//kalite-politikamiz">Kalite Politikamız</a></li>
                        <li><a class="menu-link" href="/ic/surdurulebilirlik">Sürdürebilirlik Yolculuğumuz</a></li>
                    </ul>
                </div>
                <div class="menu-column">
                    <span class="menu-title" data-menu-toggle="menu-5"><span>Bize Ulaşın</span>
                        <svg class="menu-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                             fill="none" viewBox="0 0 16 16">
                            <path stroke="#FF8189" stroke-linecap="round" d="M1 8h14M8 15V1"></path>
                        </svg>
                    </span>
                    <ul class="menu-list" id="menu-5">
                        <li><a class="menu-link" href="/ic/iletisim">İletişim</a></li>
                        <li><a class="menu-link" href="/ic/iletisim">İletişim Formu</a></li>
                        <li><a class="menu-link" href="/ic/magazalar">Mağazalarımız</a></li>
                        <li><a class="menu-link" href="/ic/hasarli-urun-bildirimi">Hasarlı Ürün Bildirimi</a></li>
                        <li><a class="menu-link" href="ic/hizmet-geri-bildirimi">Hizmet Geri Bildirimi</a></li>
                        <li><a class="menu-link" href="/ic/franchising-basvuru-formu">Franchising Başvuru Formu </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom-section">
            <div class="footer-container bottom-container">
                <div class="legal-section">
                    <div class="copyright-text">© Orvella Kıymetli Madenler Tic. Ltd. Şti <span id="copyright-year"></span></div>
                    <div class="legal-links">
                        <a href="/ic/kisisel-verilerin-korunmasi">Kişisel Verilerin Korunması</a>
                        <a href="/ic/mesafeli-satis-sozlesmesi">Mesafeli Satış Sözleşmesi</a>
                        <a href="/ic/cerez-politikasi">Çerez Politikası</a>
                        <a href="/ic/kullanim-kosullari">Kullanım Koşulları</a>

                    </div>
                </div>
                <div class="payment-icons">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="24" fill="none"
                         viewBox="0 0 32 24"></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 40 24" width="40"
                         height="24"></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="24" fill="none"
                         viewBox="0 0 32 24"></svg>
                </div>
            </div>
        </div>
    </footer>

  <?php if (isReallyMobile()): ?>
      <!--Sticky Menubar Mobile-->
      <div class="menubar-mobile d-flex align-items-center justify-content-between d-lg-none">

          <div class="menubar-account menubar-item">
              <a href="ac/login"><i class="menubar-icon icon anm anm-user-al"></i><span
                          class="menubar-label">Hesabım</span></a>
          </div>
          <div class="menubar-search menubar-item">
              <a href="/"><span class="menubar-icon anm anm-home-l"></span><span
                          class="menubar-label">Anasayfa</span></a>
          </div>
          <div class="menubar-wish menubar-item">
              <a href="ac/alarmList" title="Favorilerim">
                  <span class="span-count position-relative text-center"><i
                              class="menubar-icon icon anm anm-heart-l"></i></span>
                  <span class="menubar-label">Favorilerim</span>
              </a>
          </div>
          <div class="menubar-cart menubar-item">
              <a href="ac/sepet" class="btn-minicart imgSepetGoster"
                 data-bs-toggle="offcanvas" data-bs-target="#drawer-1">
                <span class="span-count position-relative text-center"><i
                            class="menubar-icon icon anm anm-cart-l"></i><span
                            class="cart-count counter menubar-count toplamUrun"><?php echo basketInfo('toplamUrun', ''); ?></span></span>
                  <span class="menubar-label">Sepetim</span>
              </a>
          </div>
      </div>
      <!--End Sticky Menubar Mobile-->
  <?php endif; ?>
    <!--Scoll Top-->
    <div id="site-scroll"><i class="icon anm anm-arw-up"></i></div>

  <?php if (!pro_Optimizer()): ?>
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
      <div class="addtocart-modal modal fade" id="var167cart_modal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                  <div class="modal-body">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      <div method="post" action="#" id="product-form-addtocart" class="product-form align-items-center">
                          <h3 class="title mb-3 text-success text-center">Haber Ver</h3>
                          <h5 class=" mb-3 text-success text-center">Stokta olmayan ölçüyü talep edebilirsiniz!</h5>
                          <div class="row d-flex-center text-center">

                              <div class="col-md-12 mt-3 mt-md-0" id="var167cart_modal-content">
                                  <div class="SPajaxLoader"><img src="assets/images/ajax-loader.gif"/></div>
                              </div>
                              <script>

                                  $('[data-bs-target="#var167cart_modal"]').click(function () {

                                      $.ajax({
                                          type: "GET",
                                          url: "page.php?act=productVaryant&ID=" + $(this).attr("data-productID") + "&varID=" + $(this).attr("data-varID"),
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
                                                      url: "page.php?act=productVaryantPost&name=" + $("[name=name]").val() + "&email=" + $("[name=email]").val() + "&telephone=" + $("[name=telephone]").val() + "&var=" + $("#bedensecin a.active").text() + "&ID=" + $("#bedensecin a.active").attr("data-productID"),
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
      <div class="addtocart-modal modal fade" id="var168cart_modal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                  <div class="modal-body">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      <div method="post" action="#" id="product-form-addtocart" class="product-form align-items-center">
                          <h3 class="title mb-3 text-success text-center">Tüm Renk Seçenekleri</h3>

                          <div class="row d-flex-center text-center">

                              <div class="col-md-12 mt-3 mt-md-0" id="var168cart_modal-content">
                                  <div class="SPajaxLoader"><img src="assets/images/ajax-loader.gif"/></div>
                              </div>
                              <script>

                                  $('[data-bs-target="#var168cart_modal"]').click(function () {

                                      $.ajax({
                                          type: "GET",
                                          url: "page.php?act=productColor&ID=" + $(this).attr("data-productID"),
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


  <?php endif; ?>

</div>

<?= generateTemplateFinish() ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
<script src="/assets/js/all-js.php" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.4/sweetalert2.min.js" integrity="sha512-vDRRSInpSrdiN5LfDsexCr56x9mAO3WrKn8ZpIM77alA24mAH3DYkGVSIq0mT5coyfgOlTbFyBSUG7tjqdNkNw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js" defer></script>
<script src="<?= mc_template("assets/js/plugins.js") ?>"></script>
<script src="<?= mc_template('assets/js/main.js?v='.rand()) ?>"></script>
<?php if (isReallyMobile()): ?>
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
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Sayfadaki tüm menü başlıklarını seçiyoruz.
        const menuToggles = document.querySelectorAll('[data-menu-toggle]');

        // Her bir başlık için bir olay dinleyici ekliyoruz.
        menuToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                // Tıklanan başlığın hangi menüyü kontrol ettiğini öğreniyoruz (örn: 'menu-1').
                const menuId = toggle.getAttribute('data-menu-toggle');

                // Kontrol edilecek menü listesini (ul) ID'sine göre buluyoruz.
                const menuList = document.getElementById(menuId);

                // Eğer menü listesi bulunduysa...
                if (menuList) {
                    // Sınıf değişimi
                    toggle.classList.toggle('active');
                    menuList.classList.toggle('active');
                }
            });
        });
    });
</script>
<!-- Main JS -->
<!-- Photoswipe Gallery JS -->
<script src="<?= mc_template('assets/js/vendor/photoswipe.min.js') ?>"></script>
<script>
    $(function () {
        $('#gallery .slick-slide a').click(function () {
            $('#gallery .slick-slide.slick-current').removeClass("slick-current");
            $(this).closest('div').closest('.slick-slide').addClass("slick-current");
            $('.lightboximages a').attr("href", $(this).attr("data-image"));
        });

        var $pswp = $('.pswp')[0],
            image = [],
            getItems = function () {
                var items = [];
                $('.product-thumb-vertical-hide > a').each(function () {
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
            $index = $index ? parseInt($index) : 0;
            var options = {
                index: $index,
                bgOpacity: 0.7,
                showHideOpacity: true
            };
            var lightBox = new PhotoSwipe($pswp, PhotoSwipeUI_Default, items, options);
            lightBox.init();
        });

        reloadBasketDrawer();
    });
</script>
<?php endif;?>

</body>
</html>
<!-- ==================== LOCALBUSINESS SCHEMA ==================== -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Trendi İç Giyim",
    "description": "Kadın, erkek ve çocuk iç giyim ürünleri satışı",
    "url": "https://www.trendi.com.tr",
    "telephone": "+90-212-520-33-34",
    "email": "info@trendi.com.tr",
    "image": "https://www.trendi.com.tr/resimleri/trendi-footer-logo.png",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Sururi Mah. Sultan Mektebi Sk. Arkadaş Han No: 11 İç Kapı No: 204",
        "addressLocality": "Fatih",
        "addressRegion": "İstanbul", 
        "addressCountry": "TR",
        "postalCode": "34130"
    },
    "openingHours": [
        "Mo-Fr 09:00-19:00"
    ],
    "priceRange": "₺",
    "sameAs": [
        "https://www.instagram.com/trendicomtr/",
        "https://www.facebook.com/trendicomtr",
        "https://www.youtube.com/channel/trendicomtr",
        "https://tr.pinterest.com/trendicomtr"
    ]
}
</script>
<!-- ==================== LOCALBUSINESS SCHEMA SONU ==================== -->