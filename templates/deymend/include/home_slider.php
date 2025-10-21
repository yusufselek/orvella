<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Çift Slider (Desktop + Mobil)</title>

  <!-- Slick CSS -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>

  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:"DM Sans",sans-serif;}

    .desktop-slider {
  width: 100%;
  min-height: 387px;
  height: 387px;
  aspect-ratio: 31/9;
  overflow: hidden;
}
    }
    .desktop-slider img{
      width:100%;height:100%;object-fit:cover;
      min-width:1350px; min-height:387px;
      display:block;
    }

    /* Mobile Slider */
    .mobile-slider{
      width:100%;
      max-width:100%;
      aspect-ratio:3/2;
      overflow:hidden;
      min-height:400px; /* Kritik: Yükseklik hep sabit */
    }
    .mobile-slider img{
      width:100%;height:100%;object-fit:cover;
      min-width:600px; min-height:400px;
      display:block;
    }

    /* Görünürlük */
    @media(max-width:768px){
      .desktop-slider{display:none;}
      .mobile-slider{display:block;}
    }
    @media(min-width:769px){
      .desktop-slider{display:block;}
      .mobile-slider{display:none;}
    }
    .slick-dots{text-align:center;margin-top:10px;}
  </style>
</head>
<body>

<!-- ============ MASAÜSTÜ SLIDER ============ -->
<section class="slideshow-wrapper desktop-slider">
  <div class="home-slideshow slick-arrow-dots">
    <div class="slide">
      <picture>
        <source media="(max-width:767px)" srcset="resimleri/dey.webp">
        <img src="resimleri/dey.webp" alt="Slayt 1" fetchpriority="high" width="1350" height="387">
      </picture>
    </div>
    <div class="slide">
      <picture>
        <source media="(max-width:767px)" srcset="resimleri/dey.webp">
        <img src="resimleri/dey.webp" alt="Slayt 2" loading="lazy" width="1350" height="387">
      </picture>
    </div>
    <!-- … Diğer slaytlar -->
  </div>
</section>

<!-- ============ MOBİL SLIDER ============ -->
<section class="mobile-slider">
  <div class="mobile-slideshow slick-arrow-dots">

    <!-- SLIDE 1 (LCP: Masaüstü+Mobil, fetchpriority=high, no lazy) -->
    <div>
      <picture>
        <source srcset="images/mobile-1.webp" media="(max-width: 767px)">
        <source srcset="images/mobile-1.webp" media="(min-width: 768px)">
        <img
          src="images/mobile-1.webp"
          alt="Mobil 1"
          width="600"
          height="400"
          fetchpriority="high"
        >
      </picture>
    </div>

    <!-- SLIDE 2 (lazy) -->


    <!-- İstersen daha fazla SLIDE aynı mantıkla eklenebilir -->
  </div>
</section>


<!-- jQuery + Slick JS -->
 
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
  $('.home-slideshow').slick({
    dots:true,
    arrows:true,
    autoplay:true,
    autoplaySpeed:3000,
    infinite:true
  });
  $('.mobile-slideshow').slick({
    dots:true,
    arrows:false,
    autoplay:true,
    autoplaySpeed:2500,
    infinite:true
  });

  // ARIA hatasını düzeltmek için:
  $('.home-slideshow, .mobile-slideshow').on('init reInit afterChange', function(){
    $('.slick-slide[aria-hidden="true"]').attr('tabindex', '-1');
    $('.slick-slide[aria-hidden="false"]').attr('tabindex', '0');
  });
</script>

</body>
</html>
