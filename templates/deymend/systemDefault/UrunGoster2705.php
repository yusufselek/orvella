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
        <text x="50%" y="36" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">T</text>
        <text x="50%" y="48" text-anchor="middle" fill="white" font-size="10" font-weight="bold" font-family="Arial">ÜRÜN</text>
      </svg>
    </span>
</div>
                </div>
                <div class="row">
                    <div class="social-sharing d-flex-center col-md-6">
                        <span class="sharing-lbl fw-600">Paylaş :</span>
                        <a href="{%Func-data_whatsapptxtLink%}" class="d-flex-center btn btn-link btn--share share-twitter" target="_blank"><i class="icon anm anm-whatsapp"></i><span class="share-title">Whatsapp</span></a>

                        <!-- End Product Buttons -->
                    </div>

                    <div class="product-buttons col-md-6" style="float:right;text-align:right;">
                        <a data-control="{%Func-data_mc_Video%}" href="#productVideo-modal" class="btn btn-primary popup-video" data-bs-toggle="modal" data-bs-target="#productVideo_modal">
                            <span class="icon-wrap d-flex-justify-center h-100 w-100" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Video İzle" aria-label="Watch Video"><i class="icon anm anm-video-r"></i></span>
                        </a>
                        <a href="#;" class="btn btn-primary prlightbox" data-bs-toggle="tooltip" data-bs-placement="top" title="Büyük Resim"><i class="icon anm anm-expand-l-arrows"></i></a>
                    </div>
                    <div class="lightboximages">
                        <a href="images/urunler/{%DB_RESIM%}" data-size="1000x1280"></a>
                    </div>
                </div>
                <!-- End Product Horizontal -->
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12 col-12 product-layout-info">
            <!-- Product Details -->
            <div class="product-single-meta">
                <div class="product-main-subtitle mb-3 d-flex-center">
                    <div class="product-labels position-static d-inline-flex" data-control="{%DB_indirimde%}"><span class="lbl pr-label1 mb-0">Fırsat Ürünü</span>
                    </div>
                </div>
                <h2 class="product-main-title">{%URUN_ADI%}</h2>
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
                <div class="product-price d-flex-center my-3">
					<span class="discounted-badge fw-bold bg-primary text-white border-round " data-control="{%PIYASA_INDIRIM_ORANI%}"><span class="product-discount">{%PIYASA_INDIRIM_ORANI%}</span></span>
                    <span>
                        <span class="price old-price" data-control="{%PIYASA_INDIRIM_ORANI%}">{%URUN_PIYASA_FIYAT%}</span>
                    <span class="price" style="color:#333;">{%URUN_FIYAT%}</span>
                    </span>
                </div>

                <!-- End Product Price -->
                <!-- Sort Description -->
                <!-- End Sort Description -->
                <!--Product Availability-->
                <div class="product-availability p-0 m-0 mb-3 position-static col-lg-9">
                    <div class="lh-1 d-flex justify-content-between">
                        <div class="text-sold fw-600">Son, <strong class="text-link">{%DB_STOK%}</strong> stok kaldı!</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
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
            <a href="#sizechart-modal" class="text-link sizelink text-muted size-chart-modal" data-bs-toggle="modal" data-bs-target="#sizechart_modal">Beden Tablosu</a></label>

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
                <div class="product-action w-100 d-flex-wrap my-3 my-md-4">
                    <!-- Product Quantity -->
                    <div class="product-form-quantity d-flex-center">
                        <div class="qtyField">
                            <a class="qtyBtn minus" href="javascript:void(0);"><i class="icon anm anm-minus-r"></i></a>
                            <input type="text" name="quantity" value="1" class="product-form-input qty urunSepeteEkleAdet"/>
                            <a class="qtyBtn plus" href="javascript:void(0);"><i class="icon anm anm-plus-r"></i></a>
                        </div>
                    </div>
                    <!-- End Product Quantity -->
                    <!-- Product Add -->
                    <div class="product-form-submit addcart fl-1 ms-3">
                        <button type="button" name="add" class="btn btn-secondary product-form-cart-submit" onClick="{%SEPETE_EKLE_AJAX%}">
                            <span>Sepete Ekle</span>
                        </button>
                    </div>
                    <!-- Product Add -->
                    <!-- Product Buy -->
                    <div class="product-form-submit buyit fl-1 ms-3">
                        <button type="button" class="btn btn-primary proceed-to-checkout" onClick="{%HEMEN_AL_LINK%}">
                            <span>Hızlı Satın Al</span>
                        </button>
                    </div>
                    <!-- End Product Buy -->
                </div>
                <!-- End Product Action -->
                <hr>
                {%Func-data_whatsapptxt2%}
                <div class="clear"></div>
                <hr>
                <!-- Product Info link -->
                <p class="infolinks d-flex-center justify-content-between">
                    <a class="text-link wishlist" href="#" onclick="{%ALARM_LISTEM_CLICK%}"><i class="icon anm anm-heart-l me-2"></i> <span>İstek Listesine Ekle</span></a>
                </p>
                <!-- End Product Info link -->
            </div>
            <!-- End Product Form -->

            <!-- Product Info -->
            <div class="product-info">
                <div class="freeShipMsg featureText mb-2">
                    <i class="icon anm anm-shield-check-r"></i><b class="freeShip">1</b> Yıl Garantili
                </div>
                <div class="freeShipMsg featureText mb-2"><i class="icon anm anm-sync-ar"></i><b class="freeShip">30</b> Gün İçerisinde Ücretsiz Değişim
                </div>
                <div class="freeShipMsg featureText mb-3"><i class="icon anm anm-podcast-r"></i>Şeffaf Kargoyla Kapıda Nakit Ödeme
                </div>
                <p class="product-stock d-flex">Stok Durumu:
                    <span class="pro-stockLbl ps-0"><span class="d-flex-center stockLbl instock text-uppercase">Stokta Var</span></span>
                </p>
                <p class="product-type">Ürün Kategorisi:<span class="text">{%KATEGORI_ADI%}</span></p>
                <p class="product-sku">Stok Kodu:<span class="text">{%DB_TEDARIKCICODE%}</span></p>
            </div>
            <!-- End Product Info -->

            <!-- Product Info -->
            <div class="freeShipMsg featureText mt-3" ><i class="icon anm anm-truck-r"></i>
                <b class="freeShip"><span class="money">1000.00 ₺</span></b>
                ve üzeri ücretsiz kargo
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
        <li rel="shipping-return"><a class="tablink">Teslimat Bilgileri</a></li>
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
            <h4 class="mb-2">Ayakkabı Boyutları ve Ayak Ölçüleri Tablosu</h4>
            <div class="size-chart-tbl table-responsive px-1">
                <table class="table-bordered align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Türkiye ve Avrupa</th>
                        <th>Erkek Ayak Uzunluğu (cm)</th>
                        <th>Erkek Ayak Genişliği (cm)</th>
                        <th>Amerika</th>
                        <th>İngiltere</th>
                        <th>adam</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th>Erkek</th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>40</th>
                        <td>25</td>
                        <td>9</td>
                        <td>7</td>
                        <td>6</td>
                        <td>39</td>
                    </tr>
                    <tr>
                        <th>41</th>
                        <td>25.5</td>
                        <td>9.5</td>
                        <td>8</td>
                        <td>7</td>
                        <td>40</td>
                    </tr>
                    <tr>
                        <th>42</th>
                        <td>26</td>
                        <td>10</td>
                        <td>9</td>
                        <td>8</td>
                        <td>41</td>
                    </tr>
                    <tr>
                        <th>43</th>
                        <td>26.5</td>
                        <td>10.5</td>
                        <td>10</td>
                        <td>9</td>
                        <td>42</td>
                    </tr>
                    <tr>
                        <th>44</th>
                        <td>27</td>
                        <td>11</td>
                        <td>11</td>
                        <td>10</td>
                        <td>43</td>
                    </tr>
                    <tr>
                        <th>45</th>
                        <td>27.5</td>
                        <td>11.5</td>
                        <td>12</td>
                        <td>11</td>
                        <td>44</td>
                    </tr>
                    <tr>
                        <th>46</th>
                        <td>28</td>
                        <td>12</td>
                        <td>13</td>
                        <td>12</td>
                        <td>45</td>
                    </tr>
                    <tr>
                        <th>Kadın</th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>36</th>
                        <td>22.5</td>
                        <td>8.5</td>
                        <td>5</td>
                        <td>3</td>
                        <td>35</td>
                    </tr>
                    <tr>
                        <th>37</th>
                        <td>23</td>
                        <td>9</td>
                        <td>6</td>
                        <td>4</td>
                        <td>36</td>
                    </tr>
                    <tr>
                        <th>38</th>
                        <td>23.5</td>
                        <td>9.5</td>
                        <td>7</td>
                        <td>5</td>
                        <td>37</td>
                    </tr>
                    <tr>
                        <th>39</th>
                        <td>24</td>
                        <td>10</td>
                        <td>8</td>
                        <td>6</td>
                        <td>38</td>
                    </tr>
                    <tr>
                        <th>40</th>
                        <td>24.5</td>
                        <td>10.5</td>
                        <td>9</td>
                        <td>7</td>
                        <td>39</td>
                    </tr>
                    <tr>
                        <th>Çocuk</th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>30</th>
                        <td>18.5</td>
                        <td>7</td>
                        <td>12.5</td>
                        <td>11.5</td>
                        <td>29</td>
                    </tr>
                    <tr>
                        <th>31</th>
                        <td>19</td>
                        <td>7.5</td>
                        <td>13</td>
                        <td>12</td>
                        <td>30</td>
                    </tr>
                    <tr>
                        <th>32</th>
                        <td>19.5</td>
                        <td>8</td>
                        <td>1</td>
                        <td>13</td>
                        <td>31</td>
                    </tr>
                    <tr>
                        <th>33</th>
                        <td>20</td>
                        <td>8.5</td>
                        <td>1.5</td>
                        <td>1</td>
                        <td>32</td>
                    </tr>
                    <tr>
                        <th>34</th>
                        <td>20.5</td>
                        <td>9</td>
                        <td>2</td>
                        <td>1.5</td>
                        <td>33</td>
                    </tr>
                    <tr>
                        <th>35</th>
                        <td>21</td>
                        <td>9.5</td>
                        <td>2.5</td>
                        <td>2</td>
                        <td>34</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!--End Size Chart-->

        <!--Shipping &amp; Return-->
        <h3 class="tabs-ac-style d-md-none" rel="shipping-return">Teslimat Bilgileri</h3>
        <div id="shipping-return" class="tab-content">
            <h4 class="pb-1">Shipping &amp; Return</h4>
            <ul class="checkmark-info">
                <li>Dispatch: Within 24 Hours</li>
                <li>1 Year Brand Warranty</li>
                <li>Free shipping across all products on a minimum purchase of $50.</li>
                <li>International delivery time - 7-10 business days</li>
                <li>Cash on delivery might be available</li>
                <li>Easy 30 days returns and exchanges</li>
            </ul>
            <h4 class="pt-1">Free and Easy Returns</h4>
            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type
                and scrambled it to make a type specimen book. It has survived not only five centuries, but also the
                leap into electronic typesetting, remaining essentially unchanged.</p>
            <h4 class="pt-1">Special Financing</h4>
            <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered
                alteration in some form, by injected humour, or randomised words which don't look even slightly
                believable. If you are going to use a passage.</p>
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
                    <h4 class="mb-2">Ayakkabı Boyutları ve Ayak Ölçüleri Tablosu</h4>
                    <div class="size-chart-tbl table-responsive px-1">
                        <table class="table-bordered align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Türkiye ve Avrupa</th>
                                <th>Erkek Ayak Uzunluğu (cm)</th>
                                <th>Erkek Ayak Genişliği (cm)</th>
                                <th>Amerika</th>
                                <th>İngiltere</th>
                                <th>Rusya</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th>Erkek</th>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>40</th>
                                <td>25</td>
                                <td>9</td>
                                <td>7</td>
                                <td>6</td>
                                <td>39</td>
                            </tr>
                            <tr>
                                <th>41</th>
                                <td>25.5</td>
                                <td>9.5</td>
                                <td>8</td>
                                <td>7</td>
                                <td>40</td>
                            </tr>
                            <tr>
                                <th>42</th>
                                <td>26</td>
                                <td>10</td>
                                <td>9</td>
                                <td>8</td>
                                <td>41</td>
                            </tr>
                            <tr>
                                <th>43</th>
                                <td>26.5</td>
                                <td>10.5</td>
                                <td>10</td>
                                <td>9</td>
                                <td>42</td>
                            </tr>
                            <tr>
                                <th>44</th>
                                <td>27</td>
                                <td>11</td>
                                <td>11</td>
                                <td>10</td>
                                <td>43</td>
                            </tr>
                            <tr>
                                <th>45</th>
                                <td>27.5</td>
                                <td>11.5</td>
                                <td>12</td>
                                <td>11</td>
                                <td>44</td>
                            </tr>
                            <tr>
                                <th>46</th>
                                <td>28</td>
                                <td>12</td>
                                <td>13</td>
                                <td>12</td>
                                <td>45</td>
                            </tr>
                            <tr>
                                <th>Kadın</th>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>36</th>
                                <td>22.5</td>
                                <td>8.5</td>
                                <td>5</td>
                                <td>3</td>
                                <td>35</td>
                            </tr>
                            <tr>
                                <th>37</th>
                                <td>23</td>
                                <td>9</td>
                                <td>6</td>
                                <td>4</td>
                                <td>36</td>
                            </tr>
                            <tr>
                                <th>38</th>
                                <td>23.5</td>
                                <td>9.5</td>
                                <td>7</td>
                                <td>5</td>
                                <td>37</td>
                            </tr>
                            <tr>
                                <th>39</th>
                                <td>24</td>
                                <td>10</td>
                                <td>8</td>
                                <td>6</td>
                                <td>38</td>
                            </tr>
                            <tr>
                                <th>40</th>
                                <td>24.5</td>
                                <td>10.5</td>
                                <td>9</td>
                                <td>7</td>
                                <td>39</td>
                            </tr>
                            <tr>
                                <th>Çocuk</th>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>30</th>
                                <td>18.5</td>
                                <td>7</td>
                                <td>12.5</td>
                                <td>11.5</td>
                                <td>29</td>
                            </tr>
                            <tr>
                                <th>31</th>
                                <td>19</td>
                                <td>7.5</td>
                                <td>13</td>
                                <td>12</td>
                                <td>30</td>
                            </tr>
                            <tr>
                                <th>32</th>
                                <td>19.5</td>
                                <td>8</td>
                                <td>1</td>
                                <td>13</td>
                                <td>31</td>
                            </tr>
                            <tr>
                                <th>33</th>
                                <td>20</td>
                                <td>8.5</td>
                                <td>1.5</td>
                                <td>1</td>
                                <td>32</td>
                            </tr>
                            <tr>
                                <th>34</th>
                                <td>20.5</td>
                                <td>9</td>
                                <td>2</td>
                                <td>1.5</td>
                                <td>33</td>
                            </tr>
                            <tr>
                                <th>35</th>
                                <td>21</td>
                                <td>9.5</td>
                                <td>2.5</td>
                                <td>2</td>
                                <td>34</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>