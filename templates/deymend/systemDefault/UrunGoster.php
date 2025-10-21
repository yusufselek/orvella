<!--Product Content-->
<div class="product-single">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12 product-layout-img mb-4 mb-md-0">
            <!-- Product Horizontal -->
            <div class="product-sticky-style">

                <div class="product-details-img product-thumb-left-style d-flex justify-content-center">
                    {%Func-data_mc_ImageV3%}
                    <div class="product-labels">
    <!-- YENİ ÜRÜN -->
    <span data-control="{%DB_yeni%}" title="Yeni Ürün">
  <svg width="80" height="80" viewBox="0 0 60 60">
    <circle cx="30" cy="35" r="23" fill="#ff8189"/>
    <text x="50%" y="36" text-anchor="middle" fill="white" font-size="11" font-weight="bold" font-family="Arial">YENİ</text>
    <text x="50%" y="48" text-anchor="middle" fill="white" font-size="11" font-weight="bold" font-family="Arial">ÜRÜN</text>
  </svg>
</span>
    <!-- ÇOK SATAN (İNDİRİMLİ) -->
    <span data-control="{%DB_indirimde%}" title="Çok Satan">
      <svg width="80" height="80" viewBox="0 0 60 60">
        <circle cx="30" cy="35" r="23" fill="#EF4444"/>
        <polygon points="30,10 32,15 38,15 33,18 35,24 30,20 25,24 27,18 22,15 28,15" fill="#FFD600"/>
        <polygon points="16,19 17,22 20,22 18,24 19,27 16,25 13,27 14,24 12,22 15,22" fill="#FFD600"/>
        <polygon points="44,19 45,22 48,22 46,24 47,27 44,25 41,27 42,24 40,22 43,22" fill="#FFD600"/>
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">ÇOK</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">SATAN</text>
      </svg>
    </span>
    <!-- POPÜLER ÜRÜN (ANASAYFA) -->
    <span data-control="{%DB_anasayfa%}" title="Popüler Ürün">
      <svg width="80" height="80" viewBox="0 0 60 60">
        <circle cx="30" cy="35" r="23" fill="#8B5CF6"/>
        <polygon points="30,10 32,15 38,15 33,18 35,24 30,20 25,24 27,18 22,15 28,15" fill="#FFD600"/>
        <polygon points="16,19 17,22 20,22 18,24 19,27 16,25 13,27 14,24 12,22 15,22" fill="#FFD600"/>
        <polygon points="44,19 45,22 48,22 46,24 47,27 44,25 41,27 42,24 40,22 43,22" fill="#FFD600"/>
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">TREND</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">ÜRÜN</text>
      </svg>
    </span>
</div>
</div>
                <div class="row">
                    <div class="social-sharing d-flex-center col-md-6">
                        
                    </div>

                    <div class="product-buttons col-md-6" style="float:right;text-align:right;">
                        <a data-control="{%Func-data_mc_Video%}" href="#productVideo-modal" class="btn btn-primary popup-video" data-bs-toggle="modal" data-bs-target="#productVideo_modal">
                            <span class="icon-wrap d-flex-justify-center h-100 w-100" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Video İzle" aria-label="Watch Video"><i class="icon anm anm-video-r"></i></span>
                        </a>
                        <a href="#;" class="btn btn-primary prlightbox" data-bs-toggle="tooltip" data-bs-placement="top" title="Büyük Resim"><i class="icon anm anm-expand-l-arrows"></i></a>
                    </div>
                    <div class="lightboximages">
                        <a href="images/urunler/{%DB_RESIM%}" data-size="1200x1800"></a>
                    </div>
                </div>
                <!-- End Product Horizontal -->
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12 col-12 product-layout-info">
    <!-- Product Details -->
    <div class="product-single-meta">

        <!-- Pastel Rozetler (başlık üstü) -->
        <div class="trendi-rozetler d-flex align-items-center gap-2 flex-wrap mb-2" style="position:relative !important; top:auto !important; right:auto !important; left:auto !important;">
            <span data-control="{%DB_indirimde%}" title="Fırsat Ürünü"
                  style="background:#fbe8e7;color:#fa573d;font-weight:600;border-radius:8px;padding:6px 18px;font-size:1em;box-shadow:0 2px 8px #ffe1e1;">
                Fırsat Ürünü
            </span>
            <span data-control="{%DB_yeni%}" title="Yeni Ürün"
                  style="background:#e7f6fb;color:#2196f3;font-weight:600;border-radius:8px;padding:6px 18px;font-size:1em;box-shadow:0 2px 8px #d5f2ff;">
                Yeni Ürün
            </span>
            <span data-control="{%DB_anasayfa%}" title="Popüler Ürün"
                  style="background:#f7e7fb;color:#9f32c4;font-weight:600;border-radius:8px;padding:6px 18px;font-size:1em;box-shadow:0 2px 8px #f7e0ff;">
                Popüler Ürün
            </span>
        </div>

        <!-- Ürün Adı -->
        <h1 class="product-main-title mb-2"
    style="font-size:2.1em;font-weight:700;color:#222;line-height:1.2;word-break:break-word;max-width:100%;">
    {%URUN_ADI%}
</h1>

                <!-- Product Reviews -->
                <div class="product-review d-flex-center mb-3">
                    <div class="reviewStar d-flex-center">
                        {%Func-data_mc_UrunYorum2%}

                        <a href="{%URUN_DETAY_LINK%}#reviews" onClick="$('.product-tabs li:nth-child(5)').trigger('click');"> <span class="caption ms-2">({%YORUM_SAYISI%}) Yorum </span></a>
                        <img class="review-icon" loading="lazy" src="https://cdn.dsmcdn.com/mobile/reviewrating/kamera-emoji6x.png" alt="" data-control="{%Func-data_mc_UrunYorum3%}">
                    </div>
                </div>
                <!-- End Product Reviews -->
<!-- Product Price -->
<div class="product-price d-flex align-items-center gap-2 my-3" style="flex-wrap:wrap; font-size:1.18em;">
    <!-- İndirim Rozeti -->
    <span class="discounted-badge fw-bold"
          style="background:linear-gradient(90deg,#fa573d,#ee2046);color:#fff;
                 padding:6px 16px 5px 14px;border-radius:12px;font-size:1em;box-shadow:0 2px 8px #ffd3db;
                 letter-spacing:.7px;margin-right:10px;min-width:68px;display:flex;align-items:center;justify-content:center;"
          data-control="{%PIYASA_INDIRIM_ORANI%}">
        {%PIYASA_INDIRIM_ORANI%} İndirim
    </span>
    <!-- Fiyatlar -->
    <span style="display:flex;align-items:end;gap:14px;">
        <span class="price old-price"
              data-control="{%PIYASA_INDIRIM_ORANI%}"
              style="text-decoration:line-through;color:#bbb;font-size:1.08em; font-weight:500;">
            {%URUN_PIYASA_FIYAT%}
        </span>
        <span class="price fw-bold"
              style="color:#ee2046;font-size:1.6em;font-weight:700;letter-spacing:0.5px;line-height:1.0;">
            {%URUN_FIYAT%}
        </span>
    </span>
</div>



                <!-- End Product Price -->
                <!-- Sort Description -->
                <!-- End Sort Description -->
                <!--Product Availability-->
<div class="product-availability p-0 m-0 mb-3 position-static col-lg-9" style="display: none;">
    <div class="lh-1 d-flex justify-content-between">
        <div class="text-sold fw-600">Son, <strong class="text-link">{%DB_STOK%}</strong> stok kaldı!</div>
    </div>
    <div class="progress">
        <div class="progress-bar w-100" role="progressbar" aria-valuenow="{%DB_STOK%}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
</div>
<!--End Product Availability-->

                {%Func-data_mc_sepetindirimv2%}

                <!-- End Product Sold -->
                <!-- Product Info -->
                <!-- End Product Info -->
            </div>
            <div class="product-item swatches-image w-100 mb-4 swatch-0 option1" data-option-index="0">
                <ul class="variants-clr swatches d-flex-center pt-1 clearfix">
                    {%Func-data_mc_UrunVaryantRenk%}
                 </ul>
            </div>
            <!-- End Product Details -->
<div class="product-item swatches-size w-100 mb-4 swatch-1 option2" data-option-index="1">
  <div class="d-flex align-items-center mb-2" style="gap:8px; width:100%;">
    <div class="btn-group-flex" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;width:100%;">
      <!-- Satır 1: Beden Ölçüleri & Favorilere Ekle -->
      <div class="button-row1" style="display:flex;gap:12px;width:100%;margin-bottom:8px;">
        <a href="#size-chart" id="btn-size-chart"
   class="text-link sizelink size-chart-modal"
   style="background:#fff3e6;color:#fa573d;border:1px solid #fa573d;border-radius:7px;padding:7px 18px;font-size:15px;display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-weight:600;text-decoration:none;width:100%;justify-content:center;">
  <svg width="18" height="18" fill="#fa573d" style="vertical-align:middle;">
    <rect x="3" y="5" width="12" height="7" rx="4"/>
    <rect x="7" y="13" width="4" height="2" rx="1"/>
  </svg>
  <span class="desk-label">Beden Ölçüleri</span>
  <span class="mob-label">Ölçü Tablosu</span>
</a>
        <a href="#" onclick="{%ALARM_LISTEM_CLICK%}"
           style="display:inline-flex;align-items:center;gap:7px;padding:7px 18px;background:#fff3f3;color:#fa573d;border-radius:7px;font-weight:700;text-decoration:none;box-shadow:0 1px 8px #ffe5eb;border:1px solid #fa573d;transition:.18s;font-size:15px;width:100%;justify-content:center;">
          <svg width="18" height="18" fill="#fa573d" viewBox="0 0 24 24">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41 0.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
          </svg>
          <span class="desk-label">Favorilerine Ekle</span>
          <span class="mob-label">Fav Ekle</span>
        </a>
      </div>
      <!-- Satır 2: WhatsApp’tan Sor (mobilde) & Arkadaşına Gönder -->
      <div class="button-row2" style="display:flex;gap:12px;width:100%;">
        <a href="https://wa.me/905334369200?text=Merhaba,%20ürün%20hakkında%20sormak%20istiyorum.%0AÜrün:%20{%URUN_ADI%}%0ALink:%20https://www.trendi.com.tr/{%URUN_DETAY_LINK%}"
           target="_blank"
           class="mob-whatsapp"
           style="display:inline-flex;align-items:center;gap:8px;padding:7px 18px;background:#e6fff3;color:#19b867;border-radius:7px;font-weight:700;text-decoration:none;box-shadow:0 1px 8px #e9fbe9;font-size:15px;width:100%;justify-content:center;">
          <svg width="18" height="18" viewBox="0 0 32 32" fill="none" style="margin-right:2px;">
            <circle cx="16" cy="16" r="16" fill="#19b867" fill-opacity="0.13"/>
            <path d="M25.7 23.9l-2.1-6.1a1.9 1.9 0 00-1.8-1.3h-2.2l.7-2.2a2 2 0 00-1.2-2.4l-6.5-2.5a2 2 0 00-2.5 1.2l-1.6 5.2a2 2 0 001.2 2.5l6.5 2.5c.7.3 1.4-.1 1.6-.8l.8-2.3h2.1c.8 0 1.5.5 1.8 1.3l2.1 6.1c.2.6-.1 1.3-.7 1.6a1.2 1.2 0 01-1.6-.7z" fill="#19b867"/>
          </svg>
          <span class="desk-label">WhatsApp’tan Soru Sor</span>
          <span class="mob-label">WhatsApp</span>
        </a>
        <a href="#"
           style="display:inline-flex;align-items:center;gap:7px;padding:7px 18px;background:#fff0fa;color:#c76ca5;border-radius:7px;font-weight:700;text-decoration:none;box-shadow:0 1px 8px #f6e7f2;font-size:15px;width:100%;justify-content:center;">
          <svg width="18" height="18" viewBox="0 0 22 22">
            <circle cx="11" cy="8" r="6" fill="#ffc8e6"/>
            <ellipse cx="11" cy="16" rx="7" ry="4" fill="#f7e2f4"/>
          </svg>
          <span class="desk-label">Arkadaşına Gönder</span>
          <span class="mob-label">Paylaş</span>
        </a>
      </div>
    </div>
  </div>


<!-- Responsive sadece mobilde gösterilecek stil -->
<style>
  @media (max-width: 600px) {
    .btn-group-flex { width:100%; }
    .mob-whatsapp-only { display: flex !important; width:100%; justify-content:center; }
  }
  @media (min-width: 601px) {
    .mob-whatsapp-only { display: none !important; }
  }
</style>




    <!--
<div class="trendi-bedenler" style="display:flex;gap:10px;margin-bottom:10px;">
    {%Func-data_mc_UrunVaryantBeden%}
</div>
-->

    
</div>


            {%URUN_SECIM_LISTE%}
            <style>
                .whatsapp_tabela{
                    display:none
                }
            </style>

            <!-- Product Form -->
            <div class="product-form product-form-border hidedropdown">
                <!-- Swatches -->

                <!-- End Swatches -->

                <!-- Product Action -->
                <div class="product-action w-100 d-flex align-items-center flex-wrap gap-3 my-3 my-md-4">
    <!-- Eski + - adet kutusu -->
    <div class="product-form-quantity d-flex-center">
        <div class="qtyField">
            <a class="qtyBtn minus" href="javascript:void(0);"><i class="icon anm anm-minus-r"></i></a>
            <input type="text" name="quantity" value="1" class="product-form-input qty urunSepeteEkleAdet"/>
            <a class="qtyBtn plus" href="javascript:void(0);"><i class="icon anm anm-plus-r"></i></a>
        </div>
    </div>
    <!-- Yeni modern butonlar -->
    <div class="product-form-submit addcart" style="flex:1;min-width:180px;">
        <button type="button" name="add" class="btn btn-secondary product-form-cart-submit w-100 py-3 fw-bold"
                style="background:#fa573d;border:none;font-size:18px;border-radius:9px;"
                onClick="{%SEPETE_EKLE_AJAX%}">
            <span>SEPETE EKLE</span>
        </button>
    </div>
    <div class="product-form-submit buyit" style="flex:1;min-width:180px;">
        <button type="button" class="btn btn-primary proceed-to-checkout w-100 py-3 fw-bold"
                style="background:#51bb7b;border:none;font-size:18px;border-radius:9px;"
                onClick="{%HEMEN_AL_LINK%}">
            <span>HIZLI SATIN AL</span>
        </button>
    </div>
</div>


<!-- End Product Info link -->

                <!-- End Product Info link -->
            </div>
            <!-- End Product Form -->

            <!-- Product Info -->
<div class="product-info d-flex flex-wrap gap-3 my-4" style="gap:18px;">
<div class="featureText" style="flex:1 1 220px; background: #fdf6f0; border-radius: 13px; padding:10px 20px; min-width:200px; display:flex; align-items:center; gap:8px; box-shadow:0 2px 8px #fff1e3;">
    <i class="icon anm anm-shield-check-r" style="color:#fa573d;font-size:2em;"></i>
    <span style="font-size:1.3em; color:#444;">
        <strong id="currentDate"></strong> 
        <span id="kargodaText"></span>
    </span>
</div>

<script>
    // Tarih hesaplama ve yazdırma
    function getNextDayDate() {
        const today = new Date();
        const nextDay = new Date(today);
        nextDay.setDate(today.getDate() + 1);  // Bugünden bir gün sonrası

        // Eğer bugün Cumartesi ise, Pazartesi'yi göster
        if (nextDay.getDay() === 6) {  // 6 = Cumartesi
            nextDay.setDate(nextDay.getDate() + 2);  // Pazartesi'ye git
        }

        // Eğer bugün Pazar ise, Pazartesi'yi göster
        if (nextDay.getDay() === 0) {  // 0 = Pazar
            nextDay.setDate(nextDay.getDate() + 1);  // Pazartesi'ye git
        }

        return nextDay.toLocaleDateString('tr-TR', {
            day: '2-digit',   // Gün numarası (12)
            month: 'long',    // Ay ismi (Ağustos)
            weekday: 'long'   // Haftanın günü (Salı)
        });
    }

    // HTML'deki öğeleri güncelleme
    function updateDateAndText() {
        const currentDate = getNextDayDate();  // Yeni tarih
        document.getElementById("currentDate").textContent = currentDate; // Tarih kısmını güncelle
        document.getElementById("kargodaText").textContent = "Kargoda"; // "Garantisi" kısmını "Kargoda" ile değiştir
    }

    // Sayfa yüklendiğinde fonksiyonu çalıştır
    window.onload = updateDateAndText;
</script>


    <div class="featureText" style="flex:1 1 220px; background: #f6fbfc; border-radius: 13px; padding:10px 20px; min-width:200px; display:flex; align-items:center; gap:8px; box-shadow:0 2px 8px #e6f5f6;">
        <i class="icon anm anm-sync-ar" style="color:#33bda9;font-size:2em;"></i>
        <span style="font-size:1.3em; color:#444;"><strong>15 Gün</strong> İade & Değişim</span>
    </div>
    <div class="featureText" style="flex:1 1 220px; background: #f6f4fd; border-radius: 13px; padding:10px 20px; min-width:200px; display:flex; align-items:center; gap:8px; box-shadow:0 2px 8px #f0eafd;">
        <i class="icon anm anm-truck-l" style="color:#8b5cf6;font-size:2em;"></i>
        <span style="font-size:1.3em; color:#444;"><strong>900 ₺</strong> Üzeri Ücretsiz</span>
    </div>
    <div class="featureText" style="flex:1 1 220px; background: #f1f8f8; border-radius: 13px; padding:10px 20px; min-width:200px; display:flex; align-items:center; gap:8px; box-shadow:0 2px 8px #e0f6f6;">
        <i class="icon anm anm-lock-ar" style="color:#28b4e2;font-size:2em;"></i>
        <span style="font-size:1.3em; color:#444;"><strong>256-Bit SSL</strong> Güvenliği</span>
    </div>
	

<!-- <hr> <p class="product-stock d-flex" style="margin-top:20px;">Stok Durumu:
    <span class="pro-stockLbl ps-0"><span class="d-flex-center stockLbl instock text-uppercase">Stokta Var</span></span>
</p>
<p class="product-type">Ürün Kategorisi:<span class="text">{%KATEGORI_ADI%}</span></p>
<p class="product-sku">Stok Kodu:<span class="text">{%DB_TEDARIKCICODE%}</span></p> -->

</div>
            <!-- End Product Info -->

          
        </div>
    </div>
</div>
<!--Product Content-->
<!--Product Tabs-->
<div class="tabs-listing section pb-0">
    <ul class="product-tabs list-unstyled d-flex-wrap border-bottom d-none d-md-flex">
        <li rel="description" class="active"><a class="tablink">Ürün Bilgileri</a></li>
        <li rel="additionalInformation"><a class="tablink">Ödeme Bilgileri</a></li>
        <li rel="size-chart"><a class="tablink">Beden Tablosu</a></li>
        <li rel="shipping-return"><a class="tablink">İade Koşulları</a></li>
        <li rel="reviews"><a class="tablink">Müşteri Yorumları</a></li>
    </ul>

    <div class="tab-container">
        <!--Description-->
        <h3 class="tabs-ac-style d-md-none active" rel="description">Ürün Bilgileri</h3>
        <div id="description" class="tab-content">
            <div class="product-description">


                        {%TAB_DETAY%}


            </div>
        </div>
        <!--End Description-->

        <!--Additional Information-->
        <h3 class="tabs-ac-style d-md-none" rel="additionalInformation">Ödeme Bilgileri</h3>
        <div id="additionalInformation" class="tab-content">
            <div class="product-description">

                            {%TAB_TAKSIT%}



            </div>
        </div>
        <!--End Additional Information-->

<!--Size Chart-->
<h3 class="tabs-ac-style d-md-none" rel="size-chart">Beden Tablosu</h3>
<div id="size-chart" class="tab-content">
    <h4 class="mb-2">Ölçülerimiz Türkiye standartlarına uygundur.</h4>
    <div class="row g-4 size-chart-tbl px-1">

        <!-- Sütyen -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Sütyen Ölçüleri</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr>
          <th>US</th>
          <th>EU / TR</th>
          <th>Göğüs Altı (cm)</th>
          <th>A Cup (cm)</th>
          <th>B Cup (cm)</th>
          <th>C Cup (cm)</th>
          <th>D Cup (cm)</th>
          <th>E Cup (cm)</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>32</td><td>70</td><td>68-72</td><td>82-84</td><td>84-86</td><td>86-88</td><td>88-90</td><td>90-92</td></tr>
        <tr><td>34</td><td>75</td><td>73-77</td><td>87-89</td><td>89-91</td><td>91-93</td><td>93-95</td><td>95-97</td></tr>
        <tr><td>36</td><td>80</td><td>78-82</td><td>92-94</td><td>94-96</td><td>96-98</td><td>98-100</td><td>100-102</td></tr>
        <tr><td>38</td><td>85</td><td>83-87</td><td>97-99</td><td>99-101</td><td>101-103</td><td>103-105</td><td>105-107</td></tr>
        <tr><td>40</td><td>90</td><td>88-92</td><td>102-104</td><td>104-106</td><td>106-108</td><td>108-110</td><td>110-112</td></tr>
        <tr><td>42</td><td>95</td><td>93-97</td><td>107-109</td><td>109-111</td><td>111-113</td><td>113-115</td><td>115-117</td></tr>
        <tr><td>44</td><td>100</td><td>98-102</td><td>112-114</td><td>114-116</td><td>116-118</td><td>118-120</td><td>120-122</td></tr>
        <tr><td>46</td><td>105</td><td>103-107</td><td>117-119</td><td>119-121</td><td>121-123</td><td>123-125</td><td>125-127</td></tr>
        <tr><td>48</td><td>110</td><td>108-112</td><td>122-124</td><td>124-126</td><td>126-128</td><td>128-130</td><td>130-132</td></tr>
        <tr><td>50</td><td>115</td><td>113-117</td><td>127-129</td><td>129-131</td><td>131-133</td><td>133-135</td><td>135-137</td></tr>
      </tbody>
                </table>
            </div>
        </div>

        <!-- Külot -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Kadın Külot Ölçü Tablosu</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr>
        <th>Beden</th>
        <th>EU / TR</th>
        <th>US</th>
        <th>Bel Çevresi (cm)</th>
        <th>Basen Çevresi (cm)</th>
      </tr>
                    </thead>
                    <tbody>
      <tr><td>XS</td><td>45</td><td>34</td><td>58-62</td><td>87-90</td></tr>
      <tr><td>S</td><td>48</td><td>36</td><td>64-68</td><td>92-95</td></tr>
      <tr><td>M</td><td>51</td><td>38</td><td>70-74</td><td>97-100</td></tr>
      <tr><td>L</td><td>54</td><td>40</td><td>76-80</td><td>104-107</td></tr>
      <tr><td>XL</td><td>56</td><td>42</td><td>82-88</td><td>113-116</td></tr>
      <tr><td>XXL</td><td>58</td><td>44</td><td>90-96</td><td>121-124</td></tr>
      <tr><td>S-M</td><td>48-51</td><td>36-38</td><td>64-70</td><td>92-97</td></tr>
      <tr><td>M-L</td><td>51-54</td><td>38-40</td><td>72-76</td><td>100-104</td></tr>
      <tr><td>L-XL</td><td>54-56</td><td>40-42</td><td>78-84</td><td>107-113</td></tr>
    </tbody>
                </table>
            </div>
        </div>

        <!-- Gecelik -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Atlet / T-Shirt Ölçü Tablosu</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr>
						 <th>Beden</th>
        <th>Göğüs (A)</th>
        <th>Göğüs Altı (B)</th>
        <th>Bel (C)</th>
        <th>Kalça (D)</th>
        <th>Basen (E)</th>
        <th>Diz Üstü (F)</th>
        </tr>
                    </thead>
					<tbody>
                        <tr><td>XS</td><td>80–85 cm</td><td>65–70 cm</td><td>55–60 cm</td><td>65–70 cm</td><td>45–50 cm</td><td>35–40 cm</td></tr>
      <tr><td>S</td><td>85–90 cm</td><td>70–75 cm</td><td>60–65 cm</td><td>70–75 cm</td><td>50–55 cm</td><td>40–45 cm</td></tr>
      <tr><td>M</td><td>90–95 cm</td><td>75–80 cm</td><td>65–78 cm</td><td>80–85 cm</td><td>55–60 cm</td><td>45–50 cm</td></tr>
      <tr><td>S/M</td><td>87–92 cm</td><td>72–77 cm</td><td>63–68 cm</td><td>75–80 cm</td><td>52–57 cm</td><td>42–47 cm</td></tr>
      <tr><td>L</td><td>95–100 cm</td><td>85–90 cm</td><td>74–80 cm</td><td>85–90 cm</td><td>65–70 cm</td><td>50–55 cm</td></tr>
      <tr><td>XL</td><td>100–105 cm</td><td>95–100 cm</td><td>80–90 cm</td><td>95–100 cm</td><td>70–75 cm</td><td>55–60 cm</td></tr>
      <tr><td>L/XL</td><td>98–107 cm</td><td>90–98 cm</td><td>78–88 cm</td><td>92–98 cm</td><td>68–73 cm</td><td>52–58 cm</td></tr>
      <tr><td>XXL</td><td>110–115 cm</td><td>100–105 cm</td><td>90–100 cm</td><td>100–105 cm</td><td>75–80 cm</td><td>75–80 cm</td></tr>
      <tr><td>3XL</td><td>115–120 cm</td><td>105–110 cm</td><td>100–110 cm</td><td>105–110 cm</td><td>80–85 cm</td><td>80–85 cm</td></tr>
      <tr><td>4XL</td><td>120–125 cm</td><td>110–115 cm</td><td>110–120 cm</td><td>110–115 cm</td><td>85–90 cm</td><td>85–90 cm</td></tr>
      <tr><td>5XL</td><td>125–130 cm</td><td>115–120 cm</td><td>120–130 cm</td><td>115–120 cm</td><td>90–95 cm</td><td>90–95 cm</td></tr>
                    </tbody>
                    </table>
            </div>
        </div>
		

        <!-- Pijama -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Elbise, Fantazi Giyim, Kadın Pijama Ölçü Tablosu</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr>
        <th>Beden</th>
        <th>EU / TR</th>
        <th>US</th>
        <th>Bel Çevresi (cm)</th>
        <th>Göğüs Çevresi (cm)</th>
      </tr>
                    </thead>
                     <tbody>
                        <tr><td>S</td><td>48</td><td>36</td><td>62-65</td><td>82-88</td></tr>
      <tr><td>M</td><td>51</td><td>38</td><td>68-72</td><td>90-95</td></tr>
      <tr><td>L</td><td>54</td><td>40</td><td>74-78</td><td>97-102</td></tr>
      <tr><td>XL</td><td>56</td><td>42</td><td>80-86</td><td>104-109</td></tr>
      <tr><td>XXL</td><td>58</td><td>44</td><td>88-92</td><td>110-115</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
       <!-- Gecelik -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Erkek Boxer Beden Ölçü Tablosu</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-men">
                    <thead class="table-light">
                        <tr>
		 <tr>
        <th>Beden</th>
        <th>EU / TR</th>
        <th>Bel (cm)</th>
        <th>Basen (cm)</th>
      </tr>
                    </thead>
					<tbody>
                        <tr><td>XS</td><td>44–46</td><td>67–73</td><td>83–89</td></tr>
      <tr><td>S</td><td>46–48</td><td>73–79</td><td>89–95</td></tr>
      <tr><td>M</td><td>48–50</td><td>79–85</td><td>95–101</td></tr>
      <tr><td>L</td><td>50–52</td><td>85–91</td><td>101–107</td></tr>
      <tr><td>XL</td><td>52–54</td><td>91–97</td><td>107–113</td></tr>
      <tr><td>2XL</td><td>54–56</td><td>97–103</td><td>113–119</td></tr>
      <tr><td>3XL</td><td>56–58</td><td>103–109</td><td>119–125</td></tr>
      <tr><td>4XL</td><td>58–60</td><td>109–115</td><td>125–131</td></tr>
      <tr><td>5XL</td><td>60–62</td><td>115–121</td><td>131–137</td></tr>
                    </tbody>
                    </table>
            </div>
        </div>
		

        <!-- Pijama -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Erkek Pijama Beden Tablosu</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-men">
                    <thead class="table-light">
                        <tr>
        <th>Beden</th>
        <th>S / M / L / XL / XXL</th>
        <th>Göğüs Çevresi (cm)</th>
        <th>Bel Çevresi (cm)</th>
        <th>İç Bacak Boyu (cm)</th>
      </tr>
                    </thead>
                     <tbody>
                        <tr><td>S</td><td>Small</td><td>97</td><td>81</td><td>71</td></tr>
      <tr><td>M</td><td>Medium</td><td>102</td><td>86</td><td>74</td></tr>
      <tr><td>L</td><td>Large</td><td>107</td><td>91</td><td>76</td></tr>
      <tr><td>XL</td><td>Extra‑Large</td><td>112</td><td>97</td><td>79</td></tr>
      <tr><td>XXL</td><td>2X‑Large</td><td>117</td><td>102</td><td>81</td></tr>
      <tr><td>3XL</td><td>3X‑Large</td><td>122</td><td>107</td><td>82</td></tr>
      <tr><td>4XL</td><td>4X‑Large</td><td>127</td><td>112</td><td>83</td></tr>
      <tr><td>5XL</td><td>5X‑Large</td><td>132</td><td>117</td><td>84</td></tr>
                    </tbody>
                </table>
            </div>
        </div>


    </div>
</div>
<!--End Size Chart-->


        <!--Shipping &amp; Return-->
        <h3 class="tabs-ac-style d-md-none" rel="shipping-return">İade Koşulları</h3>
        <div id="shipping-return" class="tab-content">
            <h4 class="pb-1">İadeyi Nasıl Göndereceğim?</h4>
            <ul class="checkmark-info">
                <li>Gönderinizi kargoda zarar görmeyecek şekilde ve orjinal kutusuyla paketleyin.</li>
                <li>Bize iade talebinizi oluşturduktan sonra ekranda çıkan iade onay kodunuz ile size en yakın Yurtiçi kargo şubesine teslim ediniz.</li>
            </ul>
            <h4 class="pt-1">İadem Kaç Günde Yapılır?</h4>
            <p>Ürün depomuza ulaştıktan sonra hızla kontrol edilir. Olumlu sonuçlanan iade işleminiz 5 iş günü içinde kartınıza yansıyacaktır. İadeye uygun olmayan gönderiler için sizi bilgilendiriyor olacağız.
			</p>
            <h4 class="pt-1">Ürün İadesinde Dikkat Edilmesi Gerekenler Nelerdir?</h4>
            <p>Hızlı iade seçeneği 14 günlük cayma süresi için geçerlidir.</p>
			 <ul class="checkmark-info">
                <li>İade etmek istediğiniz siparişi ve ürünleri seçerek, iade formundaki bilgileri tamamlamanız gerekmektedir.</li>
                <li>Kargo görevlisi gelmeden önce iade edilecek ürünlerin, hasar görmeyecek şekilde ayrıca orjinal kutusuyla hazırlanmış olması gerekiyor. Paketlenmemiş, ağzı açık olan ürünler, kargo şirketinin ürün taşıma koşullarına aykırı olduğu için teslim alınmayacaktır.</li>
                <li>Satın aldığınız ürünün iadesi sistemsel olarak kampanya veya promosyon hesaplaması ile tamamlanır.</li>
				 <li>Hediye çeki olarak kazanılan ürün ya da ürünlerin iadesinde, hediye çeki iptal olur. Eğer çek iade işleminden önce kullanılmış ise oluşan fark iade bedelinden düşer.</li>
				    <li>İade ürünleriniz depomuza teslim edildikten sonra kontrol edilerek 2 iş günü içinde sonuç bilgisi paylaşılacaktır.</li>
				 <li>Kurumsal fatura seçeneğiyle verilen siparişlerde, iade talebi girilmemelidir. Eğer ürünün faturası şirket adına kesilmiş ise iade işlemi için kurumun düzenlemiş olduğu ‘iade faturası’ ve ‘iade irsaliyesi’ (ya da irsaliyeli fatura) gönderilmesi zorunludur. Aksi durumda, faturası kurumlar adına düzenlenen siparişlerin iadeleri yapılmamaktadır.</li>
            </ul>
			
            <h4 class="pt-1">Bunun Dışında Dikkat Edilmesi Gerekenler:</h4>
			<ul class="checkmark-info">
			<li>Ürünü orijinal faturası ile birlikte göndermeli ve faturanızı mutlaka göndereceğiniz paketin içerisine koymalısınız.</li>
			<li>Faturasız gönderilen iadeler kabul edilmemektedir.</li>
			<li>İade edeceğiniz ürünün kullanılmamış, kullanım hatası sonucu zarar görmemiş ya da paketinin hasar görmemiş olması gerekmektedir.</li>
			<li>İade etmek istediğiniz ürünleri tüm aksesuarları ve orijinal kutusu ile göndermeniz gerekmektedir. </li>
			<li>Eğer ürünün faturası şirket adına kesilmiş ise iade işlemi için kurumun düzenlemiş olduğu ‘iade faturası’ ve ‘iade irsaliyesi’ (ya da irsaliyeli fatura) gönderilmesi zorunludur. Aksi durumda, faturası kurumlar adına düzenlenen siparişlerin iadeleri yapılmamaktadır. </li>
			</ul>
        </div>
        <!--End Shipping &amp; Return-->

        <!--Review-->
        <h3 class="tabs-ac-style d-md-none" rel="reviews">Müşteri Yorumları</h3>
        <div id="reviews" class="tab-content">
            <div class="row">


                  {%Func-data_showItemCommentsV2%}

            </div>
        </div>
        <!--End Review-->
    </div>
</div>
<!--End Product Tabs-->
<div class="productVideo-modal modal fade" id="productVideo_modal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="ratio ratio-16x9 productVideo-wrap">
                   {%DB_video%}
                </div>
            </div>
        </div>
    </div>
</div>
<div class="sizechart-modal modal fade" id="sizechart_modal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div id="sizechart" class="sizechart-wrap">
                    <h5 class="mb-2">Sütyen Ölçüleri</h5>
                    <div class="size-chart-tbl table-responsive px-1">
                        <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr><th>Beden</th><th>Göğüs Altı (cm)</th><th>Göğüs Çevresi (cm)</th><th>Kupa</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>75B</td><td>73–77</td><td>89–91</td><td>B</td></tr>
                        <tr><td>80B</td><td>78–82</td><td>94–96</td><td>B</td></tr>
                        <tr><td>85C</td><td>83–87</td><td>101–103</td><td>C</td></tr>
                        <tr><td>90D</td><td>88–92</td><td>106–108</td><td>D</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Külot -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Külot Ölçüleri</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr><th>Beden</th><th>Bel (cm)</th><th>Basen (cm)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>S</td><td>60–67</td><td>84–91</td></tr>
                        <tr><td>M</td><td>68–75</td><td>92–98</td></tr>
                        <tr><td>L</td><td>76–83</td><td>99–104</td></tr>
                        <tr><td>XL</td><td>84–91</td><td>105–112</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gecelik -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Gecelik Ölçüleri</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr><th>Beden</th><th>Göğüs (cm)</th><th>Bel (cm)</th><th>Basen (cm)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>S</td><td>82–87</td><td>64–69</td><td>90–95</td></tr>
                        <tr><td>M</td><td>88–93</td><td>70–75</td><td>96–101</td></tr>
                        <tr><td>L</td><td>94–99</td><td>76–81</td><td>102–107</td></tr>
                        <tr><td>XL</td><td>100–105</td><td>82–87</td><td>108–113</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pijama -->
        <div class="col-12 col-lg-6">
            <h5 class="mb-2">Pijama Ölçüleri</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center size-table-women">
                    <thead class="table-light">
                        <tr><th>Beden</th><th>Boy Uzunluğu (cm)</th><th>Göğüs (cm)</th><th>Bel (cm)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>S</td><td>155–160</td><td>82–87</td><td>64–69</td></tr>
                        <tr><td>M</td><td>160–165</td><td>88–93</td><td>70–75</td></tr>
                        <tr><td>L</td><td>165–170</td><td>94–99</td><td>76–81</td></tr>
                        <tr><td>XL</td><td>170–175</td><td>100–105</td><td>82–87</td></tr>
                    </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('btn-size-chart').addEventListener('click', function(e) {
    e.preventDefault();

    // Masaüstü için üstteki tabı aktif et
    document.querySelectorAll('.product-tabs li').forEach(function(tab) {
        tab.classList.remove('active');
        if(tab.getAttribute('rel') === 'size-chart') {
            tab.classList.add('active');
        }
    });

    // Tüm tab-content'leri gizle, beden tablosunu göster
    document.querySelectorAll('.tab-content').forEach(function(tc) {
        tc.style.display = 'none';
    });
    document.getElementById('size-chart').style.display = 'block';

    // Mobile: başlığı aktif yap
    document.querySelectorAll('.tabs-ac-style').forEach(function(head) {
        head.classList.remove('active');
        if(head.getAttribute('rel') === 'size-chart') {
            head.classList.add('active');
        }
    });

    // Mobilde scroll (isteğe bağlı)
    var elem = document.getElementById('size-chart');
    if (elem) {
      elem.scrollIntoView({behavior: "smooth"});
    }
});
</script>
