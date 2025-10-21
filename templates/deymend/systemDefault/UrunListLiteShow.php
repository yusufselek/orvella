<div class="item col-item" style="border:1px solid #f2f2f2;">
    <div class="product-box">
        <!-- Start Product Image -->
        <div class="product-image">
            <!-- Start Product Image -->
            {%Func-data_mc_ImageOptimize%}
           
            <!-- End Product Image -->
<div class="product-labels" style="display: flex; gap: 8px; align-items: flex-start;">

    <!-- YENİ ÜRÜN -->
    {%if({%YENI_RESIM%})%}
    <span title="Yeni Ürün">
      <svg width="80" height="80" viewBox="0 0 60 60">
        <circle cx="30" cy="35" r="23" fill="#ff8189"/>
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="11" font-weight="bold" font-family="Arial">YENİ</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="11" font-weight="bold" font-family="Arial">ÜRÜN</text>
      </svg>
    </span>
    {%endif%}

    <!-- ÇOK SATAN (İNDİRİMLİ) -->
    {%if({%INDIRIMLI_RESIM%})%}
    <span title="Çok Satan">
      <svg width="80" height="80" viewBox="0 0 60 60">
        <circle cx="30" cy="35" r="23" fill="#EF4444"/>
        <polygon points="30,10 32,15 38,15 33,18 35,24 30,20 25,24 27,18 22,15 28,15" fill="#FFD600"/>
        <polygon points="16,19 17,22 20,22 18,24 19,27 16,25 13,27 14,24 12,22 15,22" fill="#FFD600"/>
        <polygon points="44,19 45,22 48,22 46,24 47,27 44,25 41,27 42,24 40,22 43,22" fill="#FFD600"/>
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">ÇOK</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">SATAN</text>
      </svg>
    </span>
    {%endif%}

    <!-- POPÜLER ÜRÜN (ANASAYFA) -->
    {%if({%UCRETSIZ_KARGO%})%}
    <span title="Ücretsiz Kargo">
      <svg width="80" height="80" viewBox="0 0 60 60">
        <circle cx="30" cy="35" r="23" fill="#22C55E"/>
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">ÜCRETSİZ</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">KARGO</text>
      </svg>
    </span>
    {%endif%}

</div>

            <!--Countdown Timer-->
            {%Func-data_mc_urunSayac%}
            <!--End Countdown Timer-->
            <div class="button-set style2">
                <!--Cart Button-->
                {%Func-data_mc_UrunVaryant%}
                <!--End Compare Button-->
            </div>
            <!--Product Button-->
            <div class="button-set style1">
                <!--Wishlist Button-->
                <a href="#" class="btn-icon wishlist" data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="İstek Listesine Ekle" onclick="{%ALARM_LISTEM_CLICK%}"><i class="icon anm anm-heart-l"></i><span class="text">Add To Wishlist</span></a>
                <!--End Wishlist Button-->
            </div>
            <!--End Product Button-->
            <div class="relatedProductsColor" data-control="{%Func-data_mc_UrunVaryantResımCount%}" data-bs-toggle="modal" data-bs-target="#var168cart_modal" data-productID="{%DB_ID%}">
                <div class="relatedProductsColorBtn">
                    <div class="relatedColorDiv">
                        <span class="relatedColor"></span>
                        <span class="relatedColor"></span>
                    </div>
                    <span class="productRelatedColorCount">{%Func-data_mc_UrunVaryantResımCount%}</span>
                </div>
            </div>
        </div>
        <!-- End Product Image -->
        <!-- Start Product Details -->
        <div class="product-details text-center">
            <!-- Product Review -->
            <div class="product-review">
                {%Func-data_mc_UrunYorum2%}

                <span class="caption ms-1" style="color:#333;">({%YORUM_SAYISI%}) {%Func-data_mc_urunYorum%}</span>
            </div>

            <!-- End Product Review -->
            <!-- Product Name -->
            <div class="product-name">
                <a href="{%URUN_DETAY_LINK%}" style="color:#333;">{%URUN_ADI%}</a>
            </div>
            <!-- End Product Name -->

            <!-- Product Price -->
            <div class="product-price">
                <span class="discounted-badge fw-bold bg-primary text-white border-round " data-control="{%PIYASA_INDIRIM_ORANI%}"><span class="product-discount">{%PIYASA_INDIRIM_ORANI%}</span></span>
                <span>
                    <span class="price old-price">{%URUN_PIYASA_FIYAT%}</span><span class="price" style="color:#333;">{%URUN_FIYAT%}</span>
               </span>
            </div>

            {%Func-data_mc_sepetindirim%}
        </div>
        <!-- End product details -->
    </div>
</div>