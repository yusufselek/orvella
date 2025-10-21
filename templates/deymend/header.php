<div id="shopify-section-header1" class="shopify-section header_megamenu">
    <div data-section-id="header1" data-section-type="header-section">


        <div class="header logo-left_2l header-2-lines ">


            <div class="header-main-wrap">
                <div class="header-top">
                    <div class="container ">
                        <div class="row">
                            <div class="header-nav-mobile col-md-3 col-3">
                                <div class="js-mobile-menu menu-bar mobile-navigation">
            <span class="icon">
              <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                <defs><style>.cls-1 {
                            fill: none;
                        }</style></defs><title></title><g data-name="Layer 2" id="Layer_2"><path
                              d="M28,10H4A1,1,0,0,1,4,8H28a1,1,0,0,1,0,2Z"></path><path
                              d="M28,17H4a1,1,0,0,1,0-2H28a1,1,0,0,1,0,2Z"></path><path
                              d="M28,24H4a1,1,0,0,1,0-2H28a1,1,0,0,1,0,2Z"></path></g><g id="frame"><rect class="cls-1"
                                                                                                          height="32"
                                                                                                          width="32"></rect></g>
              </svg>
            </span>
                                </div>
                            </div>
                            <div class="header-logo hide-desktop flex-1">

                                <a href="/" class="site-header__logo-image" title="<?= siteConfig("firma_adi") ?>">

                                    <img src="<?= mc_template("assets/images/logo/trendi-logo.webp") ?>"
                                         alt="<?= siteConfig("firma_adi") ?>" height="44.57597173144877" width="145"
                                         style="max-width: 145px; width:auto; height:auto;">
                                </a>

                            </div>
                            <div class="header-logo hide-mobile col-md-3">
                                <h1>

                                    <a href="/" class="site-header__logo-image"
                                       aria-label="<?= siteConfig("firma_adi") ?>">

                                        <img src="<?= mc_template("assets/images/logo/trendi-logo.webp") ?>"
                                             alt="<?= siteConfig("firma_adi") ?>" height="44.57597173144877" width="145"
                                             style="max-width: 145px; width:auto; height:auto;">
                                    </a>

                                </h1>
                            </div>

                          <?php if (!pro_Optimizer()): ?>
                              <div class="search-bar pd-0 col hide-mobile">
                                  <div class="aloSearch header-search">
                                      <div class="laber_mini_cart">
                                          <div class="mini_cart_wrap laber_search">
                                              <form action="page.php" method="GET"
                                                    class="search_header mini_search_frm pr js_frm_search"
                                                    role="search">
                                                  <input type="hidden" name="act" value="arama">

                                                  <div class="row">


                                                      <div class="frm_search_cat col-auto">
                                                          <select name="product_type" name="catID">
                                                              <option value="*">Kategorilerde Arayın</option>
                                                            <?= mc_CategoryStyle("showCategoryOption"); ?>
                                                          </select>
                                                      </div>


                                                      <div class="frm_search_input col">
                                                          <input class="search_header__input js_iput_search"
                                                                 autocomplete="off" type="text" name="str"
                                                                 placeholder="Marka,Kategori veya ürün ara ...">
                                                      </div>
                                                      <div class="col-auto btn_search">
                                                          <button class="search_header__submit js_btn_search"
                                                                  aria-label="Search">
                                                              <span>Ara</span>
                                                          </button>
                                                      </div>
                                                  </div>

                                              </form>
                                              <div class="mini_cart_content fixcl-scroll widget">
                                                  <div class="fixcl-scroll-content product_list_widget">
                                                      <div class="skeleton_wrap skeleton_js d-none-important">
                                                          <div class="loading_search">
                                                              <div class="item">
                                                                  <div class="product-item">
                                                                      <div class="product-image"></div>
                                                                      <div class="product-content">
                                                                          <div class="product-title"></div>
                                                                          <div class="product-price"></div>
                                                                      </div>
                                                                  </div>
                                                              </div>
                                                              <div class="item">
                                                                  <div class="product-item">
                                                                      <div class="product-image"></div>
                                                                      <div class="product-content">
                                                                          <div class="product-title"></div>
                                                                          <div class="product-price"></div>
                                                                      </div>
                                                                  </div>
                                                              </div>
                                                              <div class="item">
                                                                  <div class="product-item">
                                                                      <div class="product-image"></div>
                                                                      <div class="product-content">
                                                                          <div class="product-title"></div>
                                                                          <div class="product-price"></div>
                                                                      </div>
                                                                  </div>
                                                              </div>
                                                              <div class="item">
                                                                  <div class="product-item">
                                                                      <div class="product-image"></div>
                                                                      <div class="product-content">
                                                                          <div class="product-title"></div>
                                                                          <div class="product-price"></div>
                                                                      </div>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <div class="js_prs_search">
                                                          <div class="row"></div>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          <?php endif; ?>


                            <div class="header-top-meta  col-md-3">
                                <ul class="header-control">


                                    <li class="signin item-list hide-mobile">

                                        <a href="/ac/login" data-id="#login_pupop" class="push_side header-icon"
                                           title="Login">
                                            <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path d="M22.8548 21.3334C21.6915 19.3656 20.0317 17.7341 18.0398 16.6006C16.0478 15.467 13.7928 14.8708 11.4979 14.8708C9.20304 14.8708 6.94798 15.467 4.95601 16.6006C2.96405 17.7341 1.30427 19.3656 0.141025 21.3334C-0.00138538 21.5886 -0.0376415 21.8892 0.0400248 22.1707C0.0766559 22.314 0.143667 22.448 0.236568 22.5635C0.329469 22.679 0.446115 22.7735 0.578691 22.8405C0.74972 22.9369 0.943214 22.987 1.1398 22.9856C1.33475 22.9938 1.52817 22.9481 1.69855 22.8535C1.86893 22.7589 2.0096 22.6191 2.10491 22.4498C3.06783 20.8199 4.44211 19.4685 6.09163 18.5296C7.74115 17.5906 9.60864 17.0967 11.5091 17.0967C13.4096 17.0967 15.2771 17.5906 16.9266 18.5296C18.5761 19.4685 19.9504 20.8199 20.9133 22.4498C21.0632 22.7032 21.3076 22.8876 21.5934 22.9628C21.8792 23.0381 22.1832 22.9981 22.4396 22.8516C22.5672 22.7839 22.6791 22.6903 22.768 22.5769C22.8569 22.4634 22.9209 22.3326 22.9558 22.193C22.9973 22.0502 23.0098 21.9007 22.9924 21.7531C22.9751 21.6055 22.9283 21.4628 22.8548 21.3334Z"
                                                      fill="#212529"></path>
                                                <path d="M11.4996 13.8C13.3079 13.8003 15.044 13.0842 16.3345 11.8057C17.6249 10.5272 18.3665 8.78854 18.3996 6.96384C18.3996 5.11691 17.6726 3.34563 16.3786 2.03966C15.0846 0.733688 13.3296 0 11.4996 0C9.66962 0 7.91457 0.733688 6.62057 2.03966C5.32657 3.34563 4.59961 5.11691 4.59961 6.96384C4.63276 8.78854 5.37433 10.5272 6.66476 11.8057C7.95518 13.0842 9.69132 13.8003 11.4996 13.8ZM6.89961 6.96384C6.89961 5.73255 7.38425 4.5517 8.24692 3.68105C9.10959 2.8104 10.2796 2.32128 11.4996 2.32128C12.7196 2.32128 13.8896 2.8104 14.7523 3.68105C15.615 4.5517 16.0996 5.73255 16.0996 6.96384C16.0996 8.19512 15.615 9.37597 14.7523 10.2466C13.8896 11.1173 12.7196 11.6064 11.4996 11.6064C10.2796 11.6064 9.10959 11.1173 8.24692 10.2466C7.38425 9.37597 6.89961 8.19512 6.89961 6.96384Z"
                                                      fill="#212529"></path>
                                            </svg>

                                            <span class="text"><?= ($_SESSION['userID'] > 0 ? "Üye Bilgileri" : "Giriş Yap") ?></span>
                                            <span class="b"><?= ($_SESSION['userID'] > 0 ? "Hesabım" : "Hesabım") ?></span>
                                        </a>

                                    </li>


                                    <li class="laber-wishlist hide-mobile">
                                        <a data-id="#wishlist_popup" href="ac/alarmList" class="push_side header-icon"
                                           title="My Wishlist">
                                            <svg width="28" height="23" viewBox="0 0 28 23" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path d="M25.7442 2.10275C24.2909 0.752316 22.3676 0 20.3687 0C18.3697 0 16.4465 0.752316 14.9931 2.10275L14 3.0345L13.0069 2.10275C11.5572 0.743159 9.62821 -0.0103607 7.62554 0.000636744C5.62664 -0.00860296 3.7019 0.744876 2.25576 2.10275C1.54386 2.75756 0.976298 3.54931 0.588263 4.42889C0.200228 5.30847 0 6.25712 0 7.216C0 8.17488 0.200228 9.12353 0.588263 10.0031C0.976298 10.8827 1.54386 11.6744 2.25576 12.3293L13.2147 22.6921C13.3222 22.7846 13.4428 22.8612 13.5727 22.9194C13.8471 23.0269 14.1529 23.0269 14.4273 22.9194C14.5572 22.8612 14.6778 22.7846 14.7853 22.6921L25.7442 12.3293C26.4561 11.6744 27.0237 10.8827 27.4117 10.0031C27.7998 9.12353 28 8.17488 28 7.216C28 6.25712 27.7998 5.30847 27.4117 4.42889C27.0237 3.54931 26.4561 2.75756 25.7442 2.10275ZM25.7442 7.19327C25.7475 7.86547 25.6121 8.53132 25.3461 9.15048C25.0801 9.76963 24.6891 10.3292 24.1968 10.7953L14 20.4536L3.81473 10.7953C3.31485 10.3331 2.91647 9.77502 2.64415 9.15553C2.37183 8.53604 2.23134 7.86823 2.23134 7.19327C2.23134 6.51832 2.37183 5.85051 2.64415 5.23102C2.91647 4.61153 3.31485 4.05348 3.81473 3.59127C4.84037 2.62701 6.20703 2.09319 7.62554 2.10275C9.05112 2.09206 10.4254 2.62562 11.4595 3.59127L13.2147 5.2616C13.3222 5.3541 13.4428 5.43066 13.5727 5.48886C13.8471 5.59638 14.1529 5.59638 14.4273 5.48886C14.5572 5.43066 14.6778 5.3541 14.7853 5.2616L16.5521 3.59127C17.5777 2.62701 18.9444 2.09319 20.3629 2.10275C21.7885 2.09206 23.1628 2.62562 24.1968 3.59127C24.6933 4.0554 25.0886 4.6141 25.3586 5.23335C25.6286 5.8526 25.7676 6.51944 25.7673 7.19327H25.7442Z"
                                                      fill="#212529"></path>
                                            </svg>
                                        </a>
                                    </li>


                                    <li class="box-minicart">
                                        <div class="minicart ">
                                            <div class="cart-block  box-has-content">
                                                <a href="/ac/sepet" class="push_side header-icon imgSepetGoster"
                                                   data-id="#js_cart_popup" title="Your Cart">
                                                    <svg width="27" height="23" viewBox="0 0 27 23" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M19.3797 20.7212C19.0844 20.7212 18.8011 20.6036 18.5923 20.3944C18.3835 20.1852 18.2662 19.9014 18.2662 19.6055H16.0391C16.0391 20.4932 16.391 21.3445 17.0175 21.9722C17.644 22.5999 18.4937 22.9526 19.3797 22.9526C20.2657 22.9526 21.1154 22.5999 21.7419 21.9722C22.3684 21.3445 22.7203 20.4932 22.7203 19.6055H20.4932C20.4932 19.9014 20.3759 20.1852 20.1671 20.3944C19.9583 20.6036 19.675 20.7212 19.3797 20.7212Z"
                                                              fill="#212529"></path>
                                                        <path d="M11.5425 20.7212C11.2472 20.7212 10.9639 20.6036 10.7551 20.3944C10.5463 20.1852 10.4289 19.9014 10.4289 19.6055H8.19141C8.19141 20.0457 8.27794 20.4816 8.44607 20.8882C8.6142 21.2949 8.86062 21.6644 9.17128 21.9757C9.48194 22.287 9.85075 22.5339 10.2566 22.7023C10.6625 22.8708 11.0976 22.9575 11.5369 22.9575C11.9763 22.9575 12.4113 22.8708 12.8172 22.7023C13.2231 22.5339 13.5919 22.287 13.9025 21.9757C14.2132 21.6644 14.4596 21.2949 14.6278 20.8882C14.7959 20.4816 14.8824 20.0457 14.8824 19.6055H12.6553C12.6553 19.9013 12.5381 20.185 12.3294 20.3942C12.1207 20.6034 11.8377 20.721 11.5425 20.7212Z"
                                                              fill="#212529"></path>
                                                        <path d="M26.0699 2.26207C26.0092 2.25171 25.9477 2.24658 25.8862 2.24673H8.06945C7.77412 2.24673 7.49089 2.36427 7.28205 2.5735C7.07322 2.78274 6.95591 3.06652 6.95591 3.36242C6.95591 3.65832 7.07322 3.9421 7.28205 4.15133C7.49089 4.36056 7.77412 4.47811 8.06945 4.47811H24.5715L24.2771 6.24788L22.7161 15.635H8.18985L4.4038 6.24788L2.14539 0.697308C2.02596 0.436191 1.81062 0.231283 1.54419 0.125239C1.27777 0.0191949 0.980789 0.020186 0.715076 0.128006C0.449363 0.235826 0.23539 0.442167 0.117698 0.704076C5.8841e-06 0.965985 -0.012336 1.26328 0.0832412 1.53408L3.68904 10.399L6.14998 16.9341C6.33162 17.4843 6.70675 17.8664 7.24821 17.8664H23.6591C23.9228 17.8665 24.178 17.7729 24.3792 17.6022C24.5804 17.4315 24.7147 17.1947 24.758 16.9341L26.5355 6.24788L26.9851 3.54581C27.0336 3.25398 26.9644 2.95481 26.7928 2.71407C26.6212 2.47333 26.3612 2.31075 26.0699 2.26207Z"
                                                              fill="#212529"></path>
                                                    </svg>

                                                    <span class="header__counter js-cart-count"
                                                          data-js-cart-count="0">0</span>
                                                </a>

                                                <span data-total-price="" class="total-price">
                      <span class="text">Sepetim</span>
                      <span class="js-total-price"><span
                                  id="toplamFiyat"><?php echo my_money_format('', basketInfo('ModulFarkiIle')); ?></span> ₺</span>
                    </span>
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                        </div>
                      <?php if (!pro_Optimizer()): ?>
                          <div class="aloSearch header-search hide-desktop">
                              <div class="laber_mini_cart">
                                  <div class="mini_cart_wrap laber_search">
                                      <form action="page.php" method="get"
                                            class="search_header mini_search_frm pr js_frm_search" role="search">
                                          <input type="hidden" name="act" value="arama">

                                          <div class="row">
                                              <div class="frm_search_input col">
                                                  <input class="search_header__input js_iput_search" autocomplete="off"
                                                         type="text" name="str"
                                                         placeholder="Marka,Kategor veya ürün ara ...">
                                              </div>
                                              <div class="col-auto btn_search">
                                                  <button class="search_header__submit js_btn_search"
                                                          aria-label="Search">
                                                      <span>Ara</span>
                                                  </button>
                                              </div>
                                          </div>


                                      </form>
                                      <div class="mini_cart_content fixcl-scroll widget">
                                          <div class="fixcl-scroll-content product_list_widget">
                                              <div class="skeleton_wrap skeleton_js d-none-important">
                                                  <div class="loading_search">
                                                      <div class="item">
                                                          <div class="product-item">
                                                              <div class="product-image"></div>
                                                              <div class="product-content">
                                                                  <div class="product-title"></div>
                                                                  <div class="product-price"></div>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <div class="item">
                                                          <div class="product-item">
                                                              <div class="product-image"></div>
                                                              <div class="product-content">
                                                                  <div class="product-title"></div>
                                                                  <div class="product-price"></div>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <div class="item">
                                                          <div class="product-item">
                                                              <div class="product-image"></div>
                                                              <div class="product-content">
                                                                  <div class="product-title"></div>
                                                                  <div class="product-price"></div>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <div class="item">
                                                          <div class="product-item">
                                                              <div class="product-image"></div>
                                                              <div class="product-content">
                                                                  <div class="product-title"></div>
                                                                  <div class="product-price"></div>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="js_prs_search">
                                                  <div class="row"></div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      <?php endif; ?>
                    </div>
                </div>
                <div class="navigationMenu hide-mobile">
                    <div class="container ">
                        <div class="row row-0">
                          <?php if (!pro_Optimizer()): ?>
                            <div class="col-auto vertical_menu init">
                                <div class="title_vertical_menu click flex">
              <span class="icon-left">
                <svg width="18" height="13" viewBox="0 0 18 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.5 7.5H16.5C16.7344 7.5 16.9297 7.42188 17.0859 7.26562C17.2552 7.09635 17.3398 6.89453 17.3398 6.66016C17.3398 6.4388 17.2552 6.25 17.0859 6.09375C16.9297 5.92448 16.7344 5.83984 16.5 5.83984H1.5C1.26562 5.83984 1.0638 5.92448 0.894531 6.09375C0.738281 6.25 0.660156 6.4388 0.660156 6.66016C0.660156 6.89453 0.738281 7.09635 0.894531 7.26562C1.0638 7.42188 1.26562 7.5 1.5 7.5ZM1.5 2.5H16.5C16.7344 2.5 16.9297 2.42188 17.0859 2.26562C17.2552 2.09635 17.3398 1.89453 17.3398 1.66016C17.3398 1.4388 17.2552 1.25 17.0859 1.09375C16.9297 0.924479 16.7344 0.839844 16.5 0.839844H1.5C1.26562 0.839844 1.0638 0.924479 0.894531 1.09375C0.738281 1.25 0.660156 1.4388 0.660156 1.66016C0.660156 1.89453 0.738281 2.09635 0.894531 2.26562C1.0638 2.42188 1.26562 2.5 1.5 2.5ZM1.5 12.5H16.5C16.7344 12.5 16.9297 12.4219 17.0859 12.2656C17.2552 12.0964 17.3398 11.8945 17.3398 11.6602C17.3398 11.4388 17.2552 11.25 17.0859 11.0938C16.9297 10.9245 16.7344 10.8398 16.5 10.8398H1.5C1.26562 10.8398 1.0638 10.9245 0.894531 11.0938C0.738281 11.25 0.660156 11.4388 0.660156 11.6602C0.660156 11.8945 0.738281 12.0964 0.894531 12.2656C1.0638 12.4219 1.26562 12.5 1.5 12.5Z"
                        fill="#212529"></path>
                </svg>
              </span>
<span class="title">Tüm Kategoriler</span>
</div>
<div class="list-vertical_menu">
    <ul class="lazy_vertical_menu lazyloaded" data-include="/search?view=vertical_menu"
        data-currentinclude="">
		
<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Altın === -->
<!-- ============================================ -->

<li id="item_altin"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">
    <a class="cms-item-title"
       href="#"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Altın Kategorisi"
       title="Altın Kategorisi">

        <!-- 🌸 INLINE SVG (Aynen KALDI) -->
        <span style="display:inline-flex; width:35px; height:35px;">
            <!-- SVG yapısı burada aynı kalıyor -->
            <!-- İstersen temaya uygun renkte gradient düzenlenebilir -->
            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 64 64">
              <defs>
                <linearGradient id="gradKadinA" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="#c61a44"/>
                  <stop offset="100%" stop-color="#f07a91"/>
                </linearGradient>
              </defs>
              <!-- SVG aynı -->
              <path d="M16 18c0 3 1 6 2 8M48 18c0 3-1 6-2 8"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="2.2" stroke-linecap="round"/>
              <path d="M12 30c1-6 5-10 10-10 6 0 10 6 10 12v2c-6 2-14 2-20-4z"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="2.2" stroke-linejoin="round"/>
              <path d="M52 30c-1-6-5-10-10-10-6 0-10 6-10 12v2c6 2 14 2 20-4z"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="2.2" stroke-linejoin="round"/>
              <circle cx="32" cy="32" r="1.6" fill="url(#gradKadinA)"/>
              <path d="M24 32c2 2 12 2 16 0"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="2.2" stroke-linecap="round"/>
              <path d="M18 44c2 8 10 10 14 10s12-2 14-10H18z"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="2.2" stroke-linejoin="round"/>
              <path d="M20 46c3 2 8 3 12 3s9-1 12-3"
                    fill="none" stroke="url(#gradKadinA)"
                    stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </span>
        <!-- 🌸 INLINE SVG SONU -->

        Altın
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:1000px; background-color:#fff; background-image: url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-repeat: no-repeat; background-position: right bottom; background-size: 260px 490px; min-height: 300px; overflow: hidden; box-sizing: border-box; padding-right: 270px;">
        <div class="cus">
            <div class="row lazy_menu_mega lazyloaded" 
                 style="display:flex; justify-content:space-between; gap:10px;">

                <!-- --- SETLER --- -->
<div class="type_link menu-item"
     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
    <h3><a href="/altin/setler" class="heading" title="Setler">Setler</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/setler/altin-mini-set">Altın Mini Set</a></li>
        <li><a href="/altin/setler/dugun-seti">Düğün Seti</a></li>
        <li><a href="/altin/setler/nisan-seti">Nişan Seti</a></li>
        <li><a href="/altin/setler" style="color:#9a1b31;">Tüm Setler</a></li>
    </ul>
</div>

                <!-- --- YÜZÜKLER --- -->
<div class="type_link menu-item"
     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
    <h3><a href="/altin/yuzukler" class="heading" title="Yüzükler">Yüzükler</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/yuzuk/tektaş-yuzuk">Tektaş Yüzük</a></li>
        <li><a href="/altin/yuzuk/bestaş-yuzuk">Beştaş Yüzük</a></li>
        <li><a href="/altin/yuzuk/baget-yuzuk">Baget Yüzük</a></li>
        <li><a href="/altin/yuzuk/sade-yuzuk">Sade Yüzük</a></li>
        <li><a href="/altin/yuzuk/has-altin-yuzuk">Has Altın Yüzük</a></li>
        <li><a href="/altin/yuzuk/yarimtur-yuzuk">Yarımtur Yüzük</a></li>
        <li><a href="/altin/yuzuk/tasarim-yuzuk">Tasarım Yüzük</a></li>
        <li><a href="/altin/14-ayar">14 Ayar Altın</a></li>
        <li><a href="/altin/18-ayar">18 Ayar Altın</a></li>
        <li><a href="/altin/22-ayar">22 Ayar Altın</a></li>
        <li><a href="/altin/yuzukler" style="color:#9a1b31;">Tüm Yüzükler</a></li>
    </ul>
</div>

                <!-- --- BİLEKLİKLER --- -->
<div class="type_link menu-item"
     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
    <h3><a href="/altin/bileklikler" class="heading" title="Bileklikler">Bileklikler</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/bileklik/cocuk-bileklik">Çocuk Bileklik</a></li>
        <li><a href="/altin/bileklik/dorika-bileklik">Dorika Bileklik</a></li>
        <li><a href="/altin/bileklik/hallow-bileklik">Hallow Bileklik</a></li>
        <li><a href="/altin/bileklik/suyolu-bileklik">Suyolu Bileklik</a></li>
        <li><a href="/altin/bileklik/sahmeran">Şahmeran (bileklik tipi)</a></li>
        <li><a href="/altin/bileklik/tasli-bileklik">Taşlı Bileklik</a></li>
        <li><a href="/altin/bileklik/baget-bileklik">Baget Bileklik</a></li>
        <li><a href="/altin/bileklikler" style="color:#9a1b31;">Tüm Bileklikler</a></li>
    </ul>
</div>

                <!-- --- KOLYELER + KÜPELER + DİĞER --- -->
<div class="type_link menu-item" style="flex:1; padding-right:10px;">
    <!-- KOLYELER -->
    <h3><a href="/altin/kolyeler" class="heading">Kolyeler</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/kolye/dorika-kolye">Dorika Kolye</a></li>
        <li><a href="/altin/kolye/nazar-kolye">Nazar Kolye</a></li>
        <li><a href="/altin/kolye/tasarim-kolye">Tasarım Kolye</a></li>
        <li><a href="/altin/kolye/tasli-kolye">Taşlı Kolye</a></li>
        <li><a href="/altin/kolyeler" style="color:#9a1b31;">Tüm Kolyeler</a></li>
    </ul>

    <!-- KÜPELER -->
    <h3 style="margin-top:20px;"><a href="/altin/kupe" class="heading">Küpeler</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/kupe/cocuk-kupe">Çocuk Küpesi</a></li>
        <li><a href="/altin/kupe/halka-kupe">Halka Küpe</a></li>
        <li><a href="/altin/kupe" style="color:#9a1b31;">Tüm Küpeler</a></li>
    </ul>

    <!-- DİĞER -->
    <h3 style="margin-top:20px;"><a href="/altin/diger" class="heading">Diğer</a></h3>
    <ul class="sub-column">
        <li><a href="/altin/bebek-ignesi">Bebek İğnesi</a></li>
        <li><a href="/altin/ozel-koleksiyonlar">Özel Koleksiyonlar</a></li>
    </ul>
</div>

            </div>
        </div>
    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Altın === -->
<!-- ============================================ -->



<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Ev & Uyku Giyimi === -->
<!-- ============================================ -->

<li id="item_ev_uyku_giyim"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">
  <a class="cms-item-title"
     href="#"
     target="_self"
     style="display:flex;align-items:center;gap:8px;"
     aria-label="Ev & Uyku Giyimi Kategorisi"
     title="Ev & Uyku Giyimi Kategorisi">

    <!-- 🌙 INLINE SVG (Yatak + Ay + Yıldızlar) -->
    <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
      <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 64 64">
        <defs>
          <linearGradient id="gradUyku2" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#c61a44"/>
            <stop offset="100%" stop-color="#f07a91"/>
          </linearGradient>
        </defs>

        <!-- Ay (hilal) -->
        <path d="M48 14a9 9 0 1 0 8 12 10.5 10.5 0 1 1 -8 -12z"
              fill="none" stroke="url(#gradUyku2)" stroke-width="2.4" stroke-linecap="round"/>

        <!-- Yıldızlar -->
        <circle cx="55" cy="16" r="1.2" fill="url(#gradUyku2)"/>
        <circle cx="52" cy="22" r="1" fill="url(#gradUyku2)"/>

        <!-- Yatak gövdesi -->
        <rect x="8" y="36" width="40" height="10" rx="2"
              fill="none" stroke="url(#gradUyku2)" stroke-width="2.4"/>

        <!-- Başlık -->
        <rect x="8" y="30" width="8" height="6" rx="1.5"
              fill="none" stroke="url(#gradUyku2)" stroke-width="2.2"/>

        <!-- Yastık -->
        <rect x="20" y="30" width="12" height="6" rx="2"
              fill="none" stroke="url(#gradUyku2)" stroke-width="2.2"/>

        <!-- Ayaklar -->
        <line x1="8"  y1="46" x2="8"  y2="52" stroke="url(#gradUyku2)" stroke-width="2.2" stroke-linecap="round"/>
        <line x1="48" y1="46" x2="48" y2="52" stroke="url(#gradUyku2)" stroke-width="2.2" stroke-linecap="round"/>
      </svg>
    </span>

    Ev & Uyku Giyimi
    <i class="icon_right icon-chevron-right"></i>
  </a>

    <!-- ALT MENÜ: 2 sütun (Gecelik + Pijama Takımı) -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:700px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:320px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">
        
        <!-- SOL TARAF: 2 SÜTUN (GECELİK + PİJAMA TAKIMI) -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">
            
            <!-- === 1. SÜTUN: Gecelik === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:10px; margin-right:10px;">
                <h3>
                    <a href="/kadin/gecelik" class="heading" target="_self"
                       title="Gecelik" aria-label="Gecelik">Gecelik</a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/gecelik/saten-gecelik" title="Saten Gecelik" aria-label="Saten Gecelik">Saten Gecelik</a></li>
                    <li><a href="/kadin/gecelik/dantel-gecelik" title="Dantel Gecelik" aria-label="Dantel Gecelik">Dantel Gecelik</a></li>
                    <li><a href="/kadin/gecelik/kisa-gecelik" title="Kısa Gecelik" aria-label="Kısa Gecelik">Kısa Gecelik</a></li>
                    <li><a href="/kadin/gecelik/uzun-gecelik" title="Uzun Gecelik" aria-label="Uzun Gecelik">Uzun Gecelik</a></li>
                    <li><a href="/kadin/gecelik/ip-askili-gecelik" title="İp Askılı Gecelik" aria-label="İp Askılı Gecelik">İp Askılı Gecelik</a></li>
                    <li><a href="/kadin/gecelik/kisa-kollu-gecelik" title="Kısa Kollu Gecelik" aria-label="Kısa Kollu Gecelik">Kısa Kollu Gecelik</a></li>
                    <li><a href="/kadin/gecelik/uzun-kollu-gecelik" title="Uzun Kollu Gecelik" aria-label="Uzun Kollu Gecelik">Uzun Kollu Gecelik</a></li>
                    <li><a href="/kadin/gecelik/hamile-lohusa-gecelik" title="Hamile Lohusa Gecelik" aria-label="Hamile Lohusa Gecelik">Hamile Lohusa Gecelik</a></li>
                    <li><a href="/kadin/gecelik/pamuklu-gecelik" title="Pamuklu Gecelik" aria-label="Pamuklu Gecelik">Pamuklu Gecelik</a></li>
                    <li><a href="/kadin/gecelik/organik-kumas-gecelik" title="Organik Kumaş Gecelik" aria-label="Organik Kumaş Gecelik">Organik Kumaş Gecelik</a></li>
                    <li><a href="/kadin/gecelik/penye-gecelik" title="Penye Gecelik" aria-label="Penye Gecelik">Penye Gecelik</a></li>
                    <li><a href="/kadin/gecelik/dantelli-saten-gecelik" title="Dantelli Saten Gecelik" aria-label="Dantelli Saten Gecelik">Dantelli Saten Gecelik</a></li>
                    <li><a href="/kadin/gecelik/leopar-gecelik" title="Leopar Gecelik" aria-label="Leopar Gecelik">Leopar Gecelik</a></li>
                    <li><a href="/kadin/gecelik/babydoll-gecelik" title="Babydoll Gecelik" aria-label="Babydoll Gecelik">Babydoll Gecelik</a></li>
                    <li><a href="/kadin/gecelik/kombinazon-gecelik" title="Kombinazon Gecelik" aria-label="Kombinazon Gecelik">Kombinazon Gecelik</a></li>
                    <li class="menu-item"><a href="/kadin/gecelik" title="Tüm Gecelikler" aria-label="Tüm Gecelikler" style="color:#9a1b31;">Tüm Gecelikler</a></li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Pijama Takımı === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/kadin/pijama-takimi" class="heading" target="_self"
                       title="Pijama Takımı" aria-label="Pijama Takımı">Pijama Takımı</a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/pijama-takimi/sortlu-takim" title="Şortlu Takım" aria-label="Şortlu Takım">Şortlu Takım</a></li>
                    <li><a href="/kadin/pijama-takimi/kapri-takim" title="Kapri Takım" aria-label="Kapri Takım">Kapri Takım</a></li>
                    <li><a href="/kadin/pijama-takimi/ip-askili-sortlu-pijama" title="İp Askılı Şortlu Pijama" aria-label="İp Askılı Şortlu Pijama">İp Askılı Şortlu Pijama</a></li>
                    <li><a href="/kadin/pijama-takimi/uzun-kollu-pijama" title="Uzun Kollu Takım" aria-label="Uzun Kollu Takım">Uzun Kollu Takım</a></li>
                    <li><a href="/kadin/pijama-takimi/kisa-kollu-pijama" title="Kısa Kollu Takım" aria-label="Kısa Kollu Takım">Kısa Kollu Takım</a></li>
                    <li><a href="/kadin/pijama-takimi/saten-pijama-takimi" title="Saten Pijama Takımı" aria-label="Saten Pijama Takımı">Saten Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/ip-askili-pijama-takimi" title="İp Askılı Pijama Takımı" aria-label="İp Askılı Pijama Takımı">İp Askılı Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/saten-ip-askili-pijama" title="Saten İp Askılı Pijama" aria-label="Saten İp Askılı Pijama">Saten İp Askılı Pijama</a></li>
                    <li><a href="/kadin/pijama-takimi/taytli-pijama-takimi" title="Taytlı Pijama Takımı" aria-label="Taytlı Pijama Takımı">Taytlı Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/welsoft-pijama-takimi" title="Welsoft Pijama Takımı" aria-label="Welsoft Pijama Takımı">Welsoft Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/polar-pijama-takimi" title="Polar Pijama Takımı" aria-label="Polar Pijama Takımı">Polar Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/pamuklu-pijama-takimi" title="Pamuklu Pijama Takımı" aria-label="Pamuklu Pijama Takımı">Pamuklu Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/dugmeli-pijama-takimi" title="Düğmeli Pijama Takımı" aria-label="Düğmeli Pijama Takımı">Düğmeli Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/pelus-pijama-takimi" title="Peluş Pijama Takımı" aria-label="Peluş Pijama Takımı">Peluş Pijama Takımı</a></li>
                    <li><a href="/kadin/pijama-takimi/tek-renk-pijama-takimi" title="Tek Renk Pijama Takımı" aria-label="Tek Renk Pijama Takımı">Tek Renk Pijama Takımı</a></li>
                    <li class="menu-item"><a href="/kadin/pijama-takimi" title="Tüm Pijama Takımları" aria-label="Tüm Pijama Takımları" style="color:#9a1b31;">Tüm Pijama Takımları</a></li>
                </ul>
            </div>
        </div>

        <!-- SAĞ TARAF: RESİM -->
        <div style="width:180px; height:320px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu2.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;"></div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Ev & Uyku Giyimi === -->
<!-- ============================================ -->

<!-- ============================================ -->
<!-- === ANA KATEGORİ: Fantezi Giyim (Korseli Kadın Figürü) === -->
<!-- ============================================ -->

<li id="item_fantezi_giyim"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">
  <a class="cms-item-title"
     href="#"
     target="_self"
     style="display:flex;align-items:center;gap:8px;"
     aria-label="Fantezi Giyim Kategorisi"
     title="Fantezi Giyim Kategorisi">

    <!-- 💃 INLINE SVG (Korseli Kadın Figürü) -->
    <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
        <defs>
          <linearGradient id="gradFanteziKorse" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#c61a44"/>
            <stop offset="100%" stop-color="#f07a91"/>
          </linearGradient>
        </defs>

        <!-- Kadın başı -->
        <circle cx="32" cy="10" r="5"
          fill="url(#gradFanteziKorse)"/>

        <!-- Saç formu -->
        <path d="M27 8c-2 3 -2 8 0 10h10c2 -2 2 -7 0 -10c-2 -3 -8 -3 -10 0z"
              fill="url(#gradFanteziKorse)"/>

        <!-- Omuz ve straplez elbise üstü -->
        <path d="M22 26c4 -4 8 -4 10 -4s6 0 10 4c-3 2 -17 2 -20 0z"
              fill="url(#gradFanteziKorse)"/>

        <!-- Korse gövdesi -->
        <path d="M24 26c0 6 2 12 8 18c6 -6 8 -12 8 -18c-3 2 -13 2 -16 0z"
              fill="url(#gradFanteziKorse)"/>

        <!-- Vücut hatları dış çizgi -->
        <path d="M24 26c0 6 2 12 8 18c6 -6 8 -12 8 -18M22 26c4 -4 8 -4 10 -4s6 0 10 4"
              stroke="url(#gradFanteziKorse)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
      </svg>
    </span>
    <!-- 💃 INLINE SVG SONU -->

    Fantezi Giyim
    <i class="icon_right icon-chevron-right"></i>
  </a>

    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:1000px; background-color:#fff; background-image: url('https://www.trendi.com.tr/resimleri/banner-menu3.webp'); background-repeat: no-repeat; background-position: right bottom; background-size: 260px 490px; min-height: 300px; overflow: hidden; box-sizing: border-box; padding-right: 270px;">
        <div class="cus">
            <div class="row lazy_menu_mega lazyloaded" 
                 style="display:flex; justify-content:space-between; gap:10px;">

                <!-- === 1. SÜTUN: Fantezi İç Giyim === -->
                <div class="type_link menu-item"
                     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
                    <h3>
                        <a href="/fantezi-giyim/ic-giyim" class="heading" target="_self"
                           title="Fantezi İç Giyim" aria-label="Fantezi İç Giyim">
                            Fantezi İç Giyim
                        </a>
                    </h3>
                    <ul class="sub-column">
                        <li><a href="/fantezi-giyim/fantezi-gecelik" title="Fantezi Gecelik">Fantezi Gecelik</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/babydoll" title="Babydoll">Babydoll</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/fantezi-kulot" title="Fantezi Külot">Fantezi Külot</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/body" title="Fantezi Body">Body</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/deri" title="Deri İç Giyim">Deri İç Giyim</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/fantezi-korse" title="Fantezi Korse">Korse</a></li>
                        <li><a href="/fantezi-giyim/ic-giyim/fantezi-mayokini" title="Fantezi Mayokini">Mayokini</a></li>
                        <li class="menu-item">
                            <a href="/fantezi-giyim/ic-giyim" style="color:#9a1b31;">Tüm Fantezi Giyim</a>
                        </li>
                    </ul>
                </div>

                <!-- === 2. SÜTUN: Seksi Elbiseler + Fantezi Kostümler === -->
                <div class="type_link menu-item"
                     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
                    <!-- Seksi Elbiseler -->
                    <h3>
                        <a href="/fantezi-giyim/seksi-elbiseler" class="heading" target="_self"
                           title="Seksi Elbiseler" aria-label="Seksi Elbiseler">
                            Seksi Elbiseler
                        </a>
                    </h3>
                    <ul class="sub-column">
                        <li><a href="/fantezi-giyim/seksi-elbiseler/mini-elbise" title="Mini Elbise">Mini Elbise</a></li>
                        <li><a href="/fantezi-giyim/seksi-elbiseler/uzun-elbise" title="Uzun Elbise">Uzun Elbise</a></li>
                        <li><a href="/fantezi-giyim/seksi-elbiseler/file-elbise" title="File Elbise">File Elbise</a></li>
                        <li><a href="/fantezi-giyim/seksi-elbiseler/seffaf-elbise" title="Şeffaf Elbise">Şeffaf Elbise</a></li>
                        <li class="menu-item">
                            <a href="/fantezi-giyim/seksi-elbiseler" style="color:#9a1b31;">Tüm Seksi Elbiseler</a>
                        </li>
                    </ul>

                    <!-- Fantezi Kostümler -->
                    <h3 style="margin-top:20px;">
                        <a href="/fantezi-giyim/fantezi-kostumler" class="heading" target="_self"
                           title="Fantezi Kostümler" aria-label="Fantezi Kostümler">
                            Fantezi Kostümler
                        </a>
                    </h3>
                    <ul class="sub-column">
                        <li><a href="/fantezi-giyim/fantezi-kostumler/yilbasi-kostumu" title="Yılbaşı Kostümü">Yılbaşı Kostümü</a></li>
                        <li><a href="/fantezi-giyim/fantezi-kostumler/hizmetci-kostumu" title="Hizmetçi Kostümü">Hizmetçi Kostümü</a></li>
                        <li><a href="/fantezi-giyim/fantezi-kostumler/hemsire-kostumu" title="Hemşire Kostümü">Hemşire Kostümü</a></li>
                        <li><a href="/fantezi-giyim/fantezi-kostumler/dansoz-kostumu" title="Dansöz Kostümü">Dansöz Kostümü</a></li>
                        <li><a href="/fantezi-giyim/fantezi-kostumler/sekreter-kostumu" title="Sekreter Kostümü">Sekreter Kostümü</a></li>
                        <li class="menu-item">
                            <a href="/fantezi-giyim/fantezi-kostumler" style="color:#9a1b31;">Tüm Kostümler</a>
                        </li>
                    </ul>
                </div>

                <!-- === 3. SÜTUN: Fantezi Takımlar + Fantezi Çoraplar === -->
                <div class="type_link menu-item"
                     style="flex:1; border-right:1px solid #ddd; padding-right:10px;">
                    <!-- Fantezi Takımlar -->
                    <h3>
                        <a href="/fantezi-giyim/takim" class="heading" target="_self"
                           title="Fantezi Takımlar" aria-label="Fantezi Takımlar">
                            Fantezi Takımlar
                        </a>
                    </h3>
                    <ul class="sub-column">
                        <li><a href="/fantezi-giyim/takim/sutyen-takim" title="Fantezi Sütyen Takım">Fantezi Sütyen Takım</a></li>
                        <li><a href="/fantezi-giyim/takim/jartiyer-takim" title="Fantezi Jartiyer Takım">Fantezi Jartiyer Takım</a></li>
                        <li><a href="/fantezi-giyim/takim/bustiyer-takim" title="Fantezi Büstiyer Takım">Fantezi Büstiyer Takım</a></li>
                        <li><a href="/fantezi-giyim/takim/sort-takim" title="Fantezi Şort Takım">Fantezi Şort Takım</a></li>
                        <li><a href="/fantezi-giyim/takim/file-takim" title="Fantezi File Takım">Fantezi File Takım</a></li>
                        <li><a href="/fantezi-giyim/takim/lateks-takim" title="Lateks Takım">Lateks Takım</a></li>
                        <li class="menu-item">
                            <a href="/fantezi-giyim/takim" style="color:#9a1b31;">Tüm Takımlar</a>
                        </li>
                    </ul>

                    <!-- Fantezi Çoraplar -->
                    <h3 style="margin-top:20px;">
                        <a href="/fantezi-giyim/fantezi-coraplar" class="heading" target="_self"
                           title="Fantezi Çoraplar" aria-label="Fantezi Çoraplar">
                            Fantezi Çoraplar
                        </a>
                    </h3>
                    <ul class="sub-column">
                        <li><a href="/fantezi-giyim/fantezi-coraplar/fantezi-jartiyer-corap" title="Fantezi Jartiyer Çorap">Fantezi Jartiyer Çorap</a></li>
                        <li><a href="/fantezi-giyim/fantezi-coraplar/fantezi-kulotlu-corap" title="Fantezi Külotlu Çorap">Fantezi Külotlu Çorap</a></li>
                        <li><a href="/fantezi-giyim/fantezi-coraplar/dizustu-corap" title="Fantezi Dizüstü Çorap">Fantezi Dizüstü Çorap</a></li>
                        <li><a href="/fantezi-giyim/fantezi-coraplar/fantezi-file-corap" title="Fantezi File Çorap">Fantezi File Çorap</a></li>
                        <li><a href="/fantezi-giyim/fantezi-coraplar/dantelli-corap" title="Fantezi Dantelli Çorap">Fantezi Dantelli Çorap</a></li>
                        <li class="menu-item">
                            <a href="/fantezi-giyim/fantezi-coraplar" style="color:#9a1b31;">Tüm Çoraplar</a>
                        </li>
                    </ul>
                </div>

                <!-- === 4. SÜTUN: Harness Deri + Fantezi Aksesuar === -->
<div class="type_link menu-item"
     style="flex:1; padding-right:10px;">

    <!-- Harness Deri -->
    <h3>
        <a href="/fantezi-giyim/harness-deri" class="heading" target="_self"
           title="Harness Deri" aria-label="Harness Deri">
            Harness
        </a>
    </h3>
    <ul class="sub-column">
        <li>
            <a href="/fantezi-giyim/harness-deri/kostum"
               title="Harness Kostüm" aria-label="Harness Kostüm">
               Kostüm
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/harness-deri/set"
               title="Harness Set" aria-label="Harness Set">
               Set
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/harness-deri/ust"
               title="Harness Üst" aria-label="Harness Üst">
               Üst
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/harness-deri/alt"
               title="Harness Alt" aria-label="Harness Alt">
               Alt
            </a>
        </li>
        <li class="menu-item">
            <a href="/fantezi-giyim/harness-deri"
               title="Tüm Harness Ürünleri" aria-label="Tüm Harness Ürünleri"
               style="color:#9a1b31;">
               Tüm Harnessler
            </a>
        </li>
    </ul>

    <!-- Fantezi Aksesuar -->
    <h3 style="margin-top:20px;">
        <a href="/fantezi-giyim/fantezi-aksesuarlar" class="heading" target="_self"
           title="Fantezi Aksesuar" aria-label="Fantezi Aksesuar">
            Aksesuar
        </a>
    </h3>
    <ul class="sub-column">
        <li>
            <a href="/fantezi-giyim/fantezi-aksesuarlar/goz-maskesi"
               title="Göz Maskesi" aria-label="Göz Maskesi">
               Göz Maskesi
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/fantezi-aksesuarlar/eldiven"
               title="Eldiven" aria-label="Eldiven">
               Eldiven
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/fantezi-aksesuarlar/jartiyer-kayisi"
               title="Jartiyer Kayışı" aria-label="Jartiyer Kayışı">
               Jartiyer Kayışı
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/fantezi-aksesuarlar/zincir-tasma"
               title="Zincir Tasma" aria-label="Zincir Tasma">
               Zincir Tasma
            </a>
        </li>
        <li>
            <a href="/fantezi-giyim/fantezi-aksesuarlar/gogus-ucu-kapaticilari"
               title="Göğüs Ucu Kapaklar" aria-label="Göğüs Ucu Kapaklar">
               Göğüs Ucu Kapaklar
            </a>
        </li>
        <li class="menu-item">
            <a href="/fantezi-giyim/fantezi-aksesuarlar"
               title="Tüm Fantezi Aksesuarlar" aria-label="Tüm Fantezi Aksesuarlar"
               style="color:#9a1b31;">
               Tüm Aksesuarlar
            </a>
        </li>
    </ul>

                   
</div>

</div>
</div>
</div>
</li>


<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Fantezi Giyim === -->
<!-- ============================================ -->

<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Deniz, Plaj & Tayt === -->
<!-- ============================================ -->

<li id="item_deniz_plaj_tayt"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık Alanı -->
    <a class="cms-item-title"
       href="/kadin/plaj-mayo-giyimi"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Deniz, Plaj ve Tayt Kategorisi"
       title="Deniz, Plaj ve Tayt Kategorisi">

        <!-- 🩱 INLINE SVG (Bikini Giyen Kadın Figürü) -->
        <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradBikiniKadin" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#c61a44"/>
                        <stop offset="100%" stop-color="#f07a91"/>
                    </linearGradient>
                </defs>

                <!-- Baş -->
                <circle cx="32" cy="10" r="5" fill="url(#gradBikiniKadin)" />

                <!-- Saç -->
                <path d="M26 8c-2 3 -2 8 0 10h12c2 -2 2 -7 0 -10c-2 -3 -10 -3 -12 0z"
                      fill="url(#gradBikiniKadin)" />

                <!-- Omuz ve bikini üstü -->
                <path d="M20 26c4 -5 8 -5 12 -5s8 0 12 5c-3 2 -21 2 -24 0z"
                      fill="none" stroke="url(#gradBikiniKadin)" stroke-width="1.8"
                      stroke-linecap="round" stroke-linejoin="round"/>

                <!-- Bikini altı -->
                <path d="M24 36c3 2 13 2 16 0c-2 3 -5 6 -8 6s-6 -3 -8 -6z"
                      fill="none" stroke="url(#gradBikiniKadin)" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round"/>

                <!-- Dalga efekti -->
                <path d="M14 48c4 2 8 2 12 0s8-2 12 0s8 2 12 0"
                      fill="none" stroke="url(#gradBikiniKadin)" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" opacity="0.9"/>

                <!-- Güneş -->
                <circle cx="50" cy="12" r="4" fill="url(#gradBikiniKadin)" opacity="0.7"/>
            </svg>
        </span>
        <!-- 🩱 INLINE SVG SONU -->

        Deniz, Plaj & Tayt
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 🌴 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:700px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:320px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- SOL TARAF: 3 SÜTUN -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">

            <!-- === 1. SÜTUN: Bikini & Mayo === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/kadin/plaj-mayo-giyimi" class="heading" target="_self"
                       title="Bikini & Mayo" aria-label="Bikini & Mayo">
                        Bikini & Mayo
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/plaj-mayo-giyimi/bikini-takim" title="Bikini Takımı" aria-label="Bikini Takımı">Bikini Takımı</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/bikini-ust" title="Bikini Üst" aria-label="Bikini Üst">Bikini Üst</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/bikini-alt" title="Bikini Alt" aria-label="Bikini Alt">Bikini Alt</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/mayo" title="Mayo" aria-label="Mayo">Mayo</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/mayokini" title="Mayokini" aria-label="Mayokini">Mayokini</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/tankini" title="Tankini" aria-label="Tankini">Tankini</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/tesettur-hasema" title="Tesettür Haşema" aria-label="Tesettür Haşema">Tesettür Haşema</a></li>
                    <li class="menu-item"><a href="/kadin/plaj-mayo-giyimi" title="Tüm Bikini & Mayolar" aria-label="Tüm Bikini & Mayolar" style="color:#9a1b31;">Tüm Bikini & Mayolar</a></li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Aksesuarları === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/kadin/plaj-mayo-giyimi" class="heading" target="_self"
                       title="Plaj Giyimi" aria-label="Plaj Giyimi">
                        Plaj Giyimi
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/plaj-mayo-giyimi/deniz-havlusu" title="Deniz Havlusu" aria-label="Deniz Havlusu">Deniz Havlusu</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/plaj-cantasi" title="Plaj Çantası" aria-label="Plaj Çantası">Plaj Çantası</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/plaj-sapkasi" title="Plaj Şapkası" aria-label="Plaj Şapkası">Plaj Şapkası</a></li>
                    <li><a href="/kadin/plaj-mayo-giyimi/plaj-terlikleri" title="Plaj Terliği" aria-label="Plaj Terliği">Plaj Terliği</a></li>
                    <li class="menu-item"><a href="/kadin/plaj-mayo-giyimi/aksesuarlar" title="Tüm Aksesuarlar" aria-label="Tüm Aksesuarlar" style="color:#9a1b31;">Tüm Aksesuarlar</a></li>
                </ul>
            </div>

            <!-- === 3. SÜTUN: Taytlar === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/kadin/tayt" class="heading" target="_self"
                       title="Taytlar" aria-label="Taytlar">
                        Taytlar
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/tayt/push-up-tayt" title="Push Up Tayt" aria-label="Push Up Tayt">Push Up Tayt</a></li>
                    <li><a href="/kadin/tayt/penye-tayt" title="Penye Tayt" aria-label="Penye Tayt">Penye Tayt</a></li>
                    <li><a href="/kadin/tayt/deri-tayt" title="Deri Tayt" aria-label="Deri Tayt">Deri Tayt</a></li>
                    <li><a href="/kadin/tayt/fitilli-tayt" title="Fitilli Tayt" aria-label="Fitilli Tayt">Fitilli Tayt</a></li>
                    <li><a href="/kadin/tayt/parlak-tayt" title="Parlak Tayt" aria-label="Parlak Tayt">Parlak Tayt</a></li>
                    <li><a href="/kadin/tayt/hamile-tayt" title="Hamile Tayt" aria-label="Hamile Tayt">Hamile Tayt</a></li>
                    <li><a href="/kadin/tayt/spor-tayt" title="Spor Tayt" aria-label="Spor Tayt">Spor Tayt</a></li>
                    <li><a href="/kadin/tayt/kapri-tayt" title="Kapri Tayt" aria-label="Kapri Tayt">Kapri Tayt</a></li>
                    <li class="menu-item"><a href="/kadin/tayt" title="Tüm Taytlar" aria-label="Tüm Taytlar" style="color:#9a1b31;">Tüm Taytlar</a></li>
                </ul>
            </div>

        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:180px; height:320px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;">
        </div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Deniz, Plaj & Tayt === -->
<!-- ============================================ -->



<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Erkek İç Giyim === -->
<!-- ============================================ -->

<li id="item_erkek_ic_giyim"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="#"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Erkek İç Giyim Kategorisi"
       title="Erkek İç Giyim Kategorisi">

        <!-- 🧍‍♂️ INLINE SVG (Erkek Figürü - Atlet ve Şort ile | Mavi Tonlar) -->
<span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
        <defs>
            <!-- 🔵 Mavi degrade renk geçişi -->
            <linearGradient id="gradErkekIcGiyim" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#0d3b66"/>
                        <stop offset="100%" stop-color="#2b8cc4"/>
            </linearGradient>
        </defs>

        <!-- Baş -->
        <circle cx="32" cy="9" r="5" fill="url(#gradErkekIcGiyim)" />

        <!-- Omuz ve Atlet -->
        <path d="M22 20c4 -4 8 -4 10 -4s6 0 10 4v8H22v-8z"
              fill="none" stroke="url(#gradErkekIcGiyim)" stroke-width="2" stroke-linejoin="round"/>

        <!-- Gövde (atletin alt kısmı) -->
        <rect x="24" y="28" width="16" height="10"
              fill="none" stroke="url(#gradErkekIcGiyim)" stroke-width="2"/>

        <!-- Şort -->
        <path d="M24 38v8h6v-4h4v4h6v-8z"
              fill="none" stroke="url(#gradErkekIcGiyim)" stroke-width="2"/>

        <!-- Kas çizgileri -->
        <path d="M28 24c1 2 3 2 4 0m4 0c1 2 3 2 4 0"
              stroke="url(#gradErkekIcGiyim)" stroke-width="1.5" stroke-linecap="round"/>
    </svg>
</span>
<!-- 🧍‍♂️ INLINE SVG SONU -->


        Erkek İç Giyim
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 🩳 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:600px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:320px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- SOL TARAF: 2 SÜTUN -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">

            <!-- === 1. SÜTUN: Boxer + Slip + Korse === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/erkek/boxer" class="heading" target="_self"
                       title="Boxer" aria-label="Boxer">
                       Boxer
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/boxer/penye-boxer" title="Penye Boxer" aria-label="Penye Boxer">Penye Boxer</a></li>
                    <li><a href="/erkek/boxer/modal-boxerler" title="Modal Boxer" aria-label="Modal Boxer">Modal Boxer</a></li>
                    <li><a href="/erkek/boxer/likrali-boxer" title="Likralı Boxer" aria-label="Likralı Boxer">Likralı Boxer</a></li>
                    <li><a href="/erkek/boxer/bambu-boxer" title="Bambu Boxer" aria-label="Bambu Boxer">Bambu Boxer</a></li>
                    <li class="menu-item"><a href="/erkek/boxer" style="color:#9a1b31;" title="Tüm Boxerlar" aria-label="Tüm Boxerlar">Tüm Boxerlar</a></li>
                </ul>

                <h3 class="menu2">
                    <a href="/erkek/slip" class="heading" target="_self"
                       title="Slip" aria-label="Slip">
                       Slip
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/slip/penye-slip" title="Penye Slip" aria-label="Penye Slip">Penye Slip</a></li>
                    <li><a href="/erkek/slip/modal-slip" title="Modal Slip" aria-label="Modal Slip">Modal Slip</a></li>
                    <li><a href="/erkek/slip/likrali-slip" title="Likralı Slip" aria-label="Likralı Slip">Likralı Slip</a></li>
                    <li class="menu-item"><a href="/erkek/slip" style="color:#9a1b31;" title="Tüm Slipler" aria-label="Tüm Slipler">Tüm Slipler</a></li>
                </ul>

                <h3 class="menu2">
                    <a href="/erkek/korse" class="heading" target="_self"
                       title="Korse" aria-label="Korse">
                       Korse
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/korse/korse-atlet" title="Korse Atlet" aria-label="Korse Atlet">Korse Atlet</a></li>
                    <li><a href="/erkek/korse/bel-korsesi" title="Bel Korsesi" aria-label="Bel Korsesi">Bel Korsesi</a></li>
                    <li class="menu-item"><a href="/erkek/korse" style="color:#9a1b31;" title="Tüm Korseler" aria-label="Tüm Korseler">Tüm Korseler</a></li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Atlet + Termal İç Giyim === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/erkek/atlet" class="heading" target="_self"
                       title="Atlet" aria-label="Atlet">
                       Atlet
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/atlet/v-yaka-kolsuz-atlet" title="V Yaka Kolsuz Atlet" aria-label="V Yaka Kolsuz Atlet">V Yaka Kolsuz Atlet</a></li>
                    <li><a href="/erkek/atlet/fanila" title="Fanila" aria-label="Fanila">Fanila</a></li>
                    <li><a href="/erkek/atlet/pamuklu-atlet" title="Pamuklu Atlet" aria-label="Pamuklu Atlet">Pamuklu Atlet</a></li>
                    <li><a href="/erkek/atlet/sifir-yaka-kolsuz-atlet" title="Sıfır Yaka Kolsuz Atlet" aria-label="Sıfır Yaka Kolsuz Atlet">Sıfır Yaka Kolsuz Atlet</a></li>
                    <li><a href="/erkek/atlet/klasik-atlet" title="Klasik Atlet" aria-label="Klasik Atlet">Klasik Atlet</a></li>
                    <li><a href="/erkek/atlet/askili-atlet" title="Askılı Atlet" aria-label="Askılı Atlet">Askılı Atlet</a></li>
                    <li><a href="/erkek/atlet/sporcu-atlet" title="Sporcu Atlet" aria-label="Sporcu Atlet">Sporcu Atlet</a></li>
                    <li class="menu-item"><a href="/erkek/atlet" style="color:#9a1b31;" title="Tüm Atletler" aria-label="Tüm Atletler">Tüm Atletler</a></li>
                </ul>

                <h3 class="menu2">
                    <a href="/erkek/termal-ic-giyim" class="heading" target="_self"
                       title="Termal İç Giyim" aria-label="Termal İç Giyim">
                       Termal İç Giyim
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/termal-ic-giyim/termal-tayt" title="Termal Tayt" aria-label="Termal Tayt">Termal Tayt</a></li>
                    <li><a href="/erkek/termal-ic-giyim/termal-ust" title="Termal Üst" aria-label="Termal Üst">Termal Üst</a></li>
                    <li class="menu-item"><a href="/erkek/termal-ic-giyim" style="color:#9a1b31;" title="Tüm Termal Ürünler" aria-label="Tüm Termal Ürünler">Tüm Termal Ürünler</a></li>
                </ul>
            </div>

        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:180px; height:320px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;">
        </div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Erkek İç Giyim === -->
<!-- ============================================ -->


<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Çocuk İç Giyim === -->
<!-- ============================================ -->

<li id="item_cocuk_ic_giyim"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="/cocuk/ic-giyim"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Çocuk İç Giyim Kategorisi"
       title="Çocuk İç Giyim Kategorisi">

        <!-- 👧🧒 INLINE SVG (Kız & Erkek Çocuk Figürü) -->
        <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradCocukIcGiyim" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#f25b8f"/>
                        <stop offset="100%" stop-color="#ffafcc"/>
                    </linearGradient>
                </defs>

                <!-- Kız Çocuk -->
                <circle cx="22" cy="15" r="5" fill="url(#gradCocukIcGiyim)" />
                <path d="M17 22c3 -3 7 -3 10 0v6H17v-6z"
                      fill="none" stroke="url(#gradCocukIcGiyim)" stroke-width="1.8"/>
                <path d="M17 30h10v6H17z" fill="none" stroke="url(#gradCocukIcGiyim)" stroke-width="1.8"/>

                <!-- Erkek Çocuk -->
                <circle cx="42" cy="15" r="5" fill="url(#gradCocukIcGiyim)" />
                <path d="M37 22c3 -3 7 -3 10 0v6H37v-6z"
                      fill="none" stroke="url(#gradCocukIcGiyim)" stroke-width="1.8"/>
                <path d="M37 30h10v6H37z" fill="none" stroke="url(#gradCocukIcGiyim)" stroke-width="1.8"/>

                <!-- Kalp -->
                <path d="M30 45c2 -3 7 -3 9 0c-2 4 -4 6 -4 6s-2 -2 -5 -6z"
                      fill="url(#gradCocukIcGiyim)" opacity="0.7"/>
            </svg>
        </span>
        <!-- SVG SONU -->

        Çocuk İç Giyim
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 👕 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:600px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:280px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- SOL TARAF: 2 SÜTUN -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">

            <!-- === 1. SÜTUN: Kız Çocuk İç Giyim === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/cocuk/kiz-cocuk-ic-giyim" class="heading" target="_self"
                       title="Kız Çocuk İç Giyim" aria-label="Kız Çocuk İç Giyim">
                       Kız Çocuk İç Giyim
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li style="color:#aaa;">Kategoriler yakında eklenecek...</li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Erkek Çocuk İç Giyim === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/cocuk/erkek-cocuk-ic-giyim" class="heading" target="_self"
                       title="Erkek Çocuk İç Giyim" aria-label="Erkek Çocuk İç Giyim">
                       Erkek Çocuk İç Giyim
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li style="color:#aaa;">Kategoriler yakında eklenecek...</li>
                </ul>
            </div>

        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:150px; height:280px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;">
        </div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Çocuk İç Giyim === -->
<!-- ============================================ -->
<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Çoraplar === -->
<!-- ============================================ -->

<li id="item_coraplar"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="/coraplar"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Çoraplar Kategorisi"
       title="Çoraplar Kategorisi">

        <!-- 🧦 INLINE SVG (Çorap İkonu) -->
        <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradCorap" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#c61a44"/>
                        <stop offset="100%" stop-color="#f07a91"/>
                    </linearGradient>
                </defs>
                <!-- Çorap Gövdesi -->
                <path d="M20 10v25c0 3 2 5 5 7c4 2 8 3 10 8c2 5 7 4 9 2c2 -2 2 -6 -1 -9c-2 -2 -5 -3 -7 -5s-2 -4 -2 -8v-20z"
                      fill="none" stroke="url(#gradCorap)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <!-- Topuk -->
                <path d="M24 35c3 3 6 4 9 5" stroke="url(#gradCorap)" stroke-width="2" stroke-linecap="round"/>
                <!-- Parmak ucu -->
                <path d="M38 48c2 2 5 3 7 2" stroke="url(#gradCorap)" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </span>
        <!-- 🧦 INLINE SVG SONU -->

        Çoraplar
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 🧦 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:650px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:320px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- SOL TARAF: 2 SÜTUN -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">

            <!-- === 1. SÜTUN: Kadın Çorapları === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/kadin/corap" class="heading" target="_self"
                       title="Kadın Çorapları" aria-label="Kadın Çorapları">
                       Kadın Çorapları
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/kadin/corap/kulotlu-corap" title="Külotlu Çorap" aria-label="Külotlu Çorap">Külotlu Çorap</a></li>
                    <li><a href="/kadin/corap/diz-alti-corap" title="Diz Altı Çorap" aria-label="Diz Altı Çorap">Diz Altı Çorap</a></li>
                    <li><a href="/kadin/corap/diz-ustu-corap" title="Diz Üstü Çorap" aria-label="Diz Üstü Çorap">Diz Üstü Çorap</a></li>
                    <li><a href="/kadin/corap/file-corap" title="File Çorap" aria-label="File Çorap">File Çorap</a></li>
                    <li><a href="/kadin/corap/jartiyer-corap" title="Jartiyer Çorap" aria-label="Jartiyer Çorap">Jartiyer Çorap</a></li>
                    <li><a href="/kadin/corap/tayt-corap" title="Tayt Çorap" aria-label="Tayt Çorap">Tayt Çorap</a></li>
                    <li><a href="/kadin/corap/soket-corap" title="Soket Çorap" aria-label="Soket Çorap">Soket Çorap</a></li>
                    <li><a href="/kadin/corap/tozluk-corap" title="Tozluk Çorap" aria-label="Tozluk Çorap">Tozluk Çorap</a></li>
                    <li><a href="/kadin/corap/termal-corap" title="Termal Çorap" aria-label="Termal Çorap">Termal Çorap</a></li>
                    <li><a href="/kadin/corap/babet-corap" title="Babet Çorap" aria-label="Babet Çorap">Babet Çorap</a></li>
                    <li><a href="/kadin/corap/bambu-corap" title="Bambu Çorap" aria-label="Bambu Çorap">Bambu Çorap</a></li>
                    <li><a href="/kadin/corap/seffaf-corap" title="Şeffaf Çorap" aria-label="Şeffaf Çorap">Şeffaf Çorap</a></li>
                    <li><a href="/kadin/corap/pilates-coraplari" title="Pilates Çorapları" aria-label="Pilates Çorapları">Pilates Çorapları</a></li>
                    <li><a href="/kadin/corap/lastiksiz-diyabet-corap" title="Diyabet Çorap" aria-label="Diyabet Çorap">Diyabet Çorap</a></li>
                    <li class="menu-item"><a href="/kadin/corap" style="color:#9a1b31;" title="Tüm Kadın Çorapları" aria-label="Tüm Kadın Çorapları">Tüm Kadın Çorapları</a></li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Erkek Çorapları === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/erkek/corap" class="heading" target="_self"
                       title="Erkek Çorapları" aria-label="Erkek Çorapları">
                       Erkek Çorapları
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/erkek/corap/pamuklu-corap" title="Pamuklu Çorap" aria-label="Pamuklu Çorap">Pamuklu Çorap</a></li>
                    <li><a href="/erkek/corap/merserize-corap" title="Merserize Çorap" aria-label="Merserize Çorap">Merserize Çorap</a></li>
                    <li><a href="/erkek/corap/termal-corap" title="Termal Çorap" aria-label="Termal Çorap">Termal Çorap</a></li>
                    <li class="menu-item"><a href="/erkek/corap" style="color:#9a1b31;" title="Tüm Erkek Çorapları" aria-label="Tüm Erkek Çorapları">Tüm Erkek Çorapları</a></li>
                </ul>
            </div>

        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:150px; height:300px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;">
        </div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Çoraplar === -->
<!-- ============================================ -->



<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Kadın Büyük Beden === -->
<!-- ============================================ -->

<li id="item_kadin_buyuk_beden"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="/buyuk-beden-kadin"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Kadın Büyük Beden Kategorisi"
       title="Kadın Büyük Beden Kategorisi">

        <!-- 👗 INLINE SVG (Zarif Büyük Beden Kadın Silüeti) -->
        <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradBuyukBedenYeni" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#d82b68"/>
                        <stop offset="100%" stop-color="#f7a3c0"/>
                    </linearGradient>
                </defs>

                <!-- Baş -->
                <circle cx="32" cy="9" r="5" fill="url(#gradBuyukBedenYeni)" />

                <!-- Saç dalgası -->
                <path d="M27 7c-3 4 -3 8 0 10h10c3 -2 3 -6 0 -10c-3 -3 -7 -3 -10 0z"
                      fill="url(#gradBuyukBedenYeni)" opacity="0.8"/>

                <!-- Üst gövde (straplez elbise formu) -->
                <path d="M22 20c4 -4 8 -4 10 -4s6 0 10 4v8H22v-8z"
                      fill="none" stroke="url(#gradBuyukBedenYeni)" stroke-width="2"/>

                <!-- Elbise kıvrımlı alt form -->
                <path d="M20 28c3 7 5 14 8 22c4 -7 5 -14 8 -22c3 8 4 16 8 22c-6 2 -12 2 -16 0c-5 -4 -6 -12 -8 -22z"
                      fill="none" stroke="url(#gradBuyukBedenYeni)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>

                <!-- Kalp simgesi -->
                <path d="M30 46c2 -3 7 -3 9 0c-2 4 -4 6 -4 6s-2 -2 -5 -6z"
                      fill="url(#gradBuyukBedenYeni)" opacity="0.7"/>
            </svg>
        </span>
        <!-- SVG SONU -->

        Kadın Büyük Beden
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 💃 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:750px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:320px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- SOL TARAF: 2 SÜTUN -->
        <div style="display:flex; gap:20px; flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">

            <!-- === 1. SÜTUN: Büyük Beden İç Giyim === -->
            <div class="type_link menu-item" style="flex:1; border-right:1px solid #ddd; padding-right:15px;">
                <h3>
                    <a href="/buyuk-beden-kadin/ic-giyim" class="heading" target="_self"
                       title="Büyük Beden İç Giyim" aria-label="Büyük Beden İç Giyim">
                       Büyük Beden İç Giyim
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/buyuk-beden-kadin/sutyen" title="Sütyen" aria-label="Sütyen">Sütyen</a></li>
                    <li><a href="/buyuk-beden-kadin/kulot" title="Külot" aria-label="Külot">Külot</a></li>
                    <li><a href="/buyuk-beden-kadin/atlet" title="Atlet" aria-label="Atlet">Atlet</a></li>
                    <li><a href="/buyuk-beden-kadin/pijama" title="Pijama" aria-label="Pijama">Pijama</a></li>
                    <li><a href="/buyuk-beden-kadin/jupon" title="Jüpon" aria-label="Jüpon">Jüpon</a></li>
                    <li><a href="/buyuk-beden-kadin/gecelik" title="Gecelik" aria-label="Gecelik">Gecelik</a></li>
                    <li><a href="/buyuk-beden-kadin/tayt" title="Tayt" aria-label="Tayt">Tayt</a></li>
                    <li class="menu-item"><a href="/buyuk-beden-kadin/ic-giyim" style="color:#9a1b31;" title="Tüm İç Giyim Ürünleri" aria-label="Tüm İç Giyim Ürünleri">Tüm İç Giyim Ürünleri</a></li>
                </ul>
            </div>

            <!-- === 2. SÜTUN: Büyük Beden Dış Giyim === -->
            <div class="type_link menu-item" style="flex:1;">
                <h3>
                    <a href="/buyuk-beden-kadin" class="heading" target="_self"
                       title="Büyük Beden Dış Giyim" aria-label="Büyük Beden Dış Giyim">
                       Büyük Beden Dış Giyim
                    </a>
                </h3>
                <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                    <li><a href="/buyuk-beden-kadin/elbise" title="Elbise" aria-label="Elbise">Elbise</a></li>
                    <li><a href="/buyuk-beden-kadin/bluz" title="Bluz" aria-label="Bluz">Bluz</a></li>
                    <li><a href="/buyuk-beden-kadin/tunik" title="Tunik" aria-label="Tunik">Tunik</a></li>
                    <li><a href="/buyuk-beden-kadin/esofman-takimlari" title="Eşofman Takımları" aria-label="Eşofman Takımları">Eşofman Takımları</a></li>
                    <li><a href="/buyuk-beden-kadin/gece-elbiseleri" title="Gece Elbiseleri" aria-label="Gece Elbiseleri">Gece Elbiseleri</a></li>
                    <li><a href="/buyuk-beden-kadin/tulum" title="Tulum" aria-label="Tulum">Tulum</a></li>
                    <li><a href="/buyuk-beden-kadin/citcitli-body" title="Çıtçıtlı Body" aria-label="Çıtçıtlı Body">Çıtçıtlı Body</a></li>
                    <li><a href="/buyuk-beden-kadin/gupurlu-tshirt" title="Güpürlü T-Shirt" aria-label="Güpürlü T-Shirt">Güpürlü T-Shirt</a></li>
                    <li><a href="/buyuk-beden-kadin/kisa-kollu-tshirt" title="Kısa Kollu T-Shirt" aria-label="Kısa Kollu T-Shirt">Kısa Kollu T-Shirt</a></li>
                    <li><a href="/buyuk-beden-kadin/uzun-kollu-tshirt" title="Uzun Kollu T-Shirt" aria-label="Uzun Kollu T-Shirt">Uzun Kollu T-Shirt</a></li>
                    <li><a href="/buyuk-beden-kadin/crop-tshirt" title="Crop T-Shirt" aria-label="Crop T-Shirt">Crop T-Shirt</a></li>
                    <li class="menu-item"><a href="/buyuk-beden-kadin" style="color:#9a1b31;" title="Tüm Dış Giyim Ürünleri" aria-label="Tüm Dış Giyim Ürünleri">Tüm Dış Giyim Ürünleri</a></li>
                </ul>
            </div>

        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:180px; height:320px; background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp'); background-size:cover; background-position:center; border-radius:8px; flex-shrink:0;">
        </div>

    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Kadın Büyük Beden === -->
<!-- ============================================ -->

<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Erkek Büyük Beden === -->
<!-- ============================================ -->

<li id="item_erkek_buyuk_beden"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="/buyuk-beden-erkek"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Erkek Büyük Beden Kategorisi"
       title="Erkek Büyük Beden Kategorisi">

        <!-- 🧍‍♂️ INLINE SVG (Erkek Figürü - Lacivert Tonlar) -->
        <span style="display:inline-flex; width:35px; height:35px; margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradErkekBuyukBedenYeni" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#0d3b66"/>
                        <stop offset="100%" stop-color="#2b8cc4"/>
                    </linearGradient>
                </defs>

                <!-- Baş -->
                <circle cx="32" cy="9" r="5" fill="url(#gradErkekBuyukBedenYeni)" />

                <!-- Boyun -->
                <path d="M30 14v3h4v-3" stroke="url(#gradErkekBuyukBedenYeni)" stroke-width="2"/>

                <!-- Atlet formu -->
                <path d="M20 20c3 -3 8 -5 12 -5s9 2 12 5v8H20v-8z"
                      fill="none" stroke="url(#gradErkekBuyukBedenYeni)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>

                <!-- Gövde formu -->
                <path d="M22 28c0 6 3 12 10 18c7 -6 10 -12 10 -18"
                      fill="none" stroke="url(#gradErkekBuyukBedenYeni)" stroke-width="2" stroke-linecap="round"/>

                <!-- Kas çizgileri -->
                <path d="M28 24c1.2 2 3.2 2 4 0m4 0c1.2 2 3.2 2 4 0"
                      stroke="url(#gradErkekBuyukBedenYeni)" stroke-width="1.5" stroke-linecap="round" opacity="0.9"/>

                <!-- Şort detayı -->
                <path d="M24 38v6h6v-3h4v3h6v-6z"
                      fill="none" stroke="url(#gradErkekBuyukBedenYeni)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <!-- SVG SONU -->

        Erkek Büyük Beden
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 🩳 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:550px; background-color:#fff; display:flex; justify-content:space-between; align-items:flex-start; min-height:260px; overflow:hidden; box-sizing:border-box; padding:20px; border-top:1px solid #eee; border-radius:4px;">

        <!-- === 1. SÜTUN: Büyük Beden İç Giyim === -->
        <div class="type_link menu-item"
             style="flex:1; border-right:1px solid #ddd; padding-right:20px; margin-right:20px;">
            <h3>
                <a href="/buyuk-beden-erkek/ic-giyim" class="heading" target="_self"
                   title="Büyük Beden İç Giyim" aria-label="Büyük Beden İç Giyim">
                   Büyük Beden İç Giyim
                </a>
            </h3>

            <ul class="sub-column" style="list-style:none; margin:0; padding:0;">
                <li><a href="/buyuk-beden-erkek/atlet" title="Atlet" aria-label="Atlet">Atlet</a></li>
                <li><a href="/buyuk-beden-erkek/boxer" title="Boxer" aria-label="Boxer">Boxer</a></li>
                <li><a href="/buyuk-beden-erkek/slip" title="Slip" aria-label="Slip">Slip</a></li>
                <li><a href="/buyuk-beden-erkek/tayt" title="Tayt" aria-label="Tayt">Tayt</a></li>
                <li><a href="/buyuk-beden-erkek/korse" title="Korse" aria-label="Korse">Korse</a></li>
                <li><a href="/buyuk-beden-erkek/termal-iclik" title="Termal İçlik" aria-label="Termal İçlik">Termal İçlik</a></li>
                <li><a href="/buyuk-beden-erkek/pijama" title="Pijama" aria-label="Pijama">Pijama</a></li>
                <li class="menu-item">
                    <a href="/buyuk-beden-erkek/ic-giyim" style="color:#0d3b66;"
                       title="Tüm Büyük Beden Erkek İç Giyim"
                       aria-label="Tüm Büyük Beden Erkek İç Giyim">Tüm İç Giyim Ürünleri</a>
                </li>
            </ul>
        </div>

        <!-- === DİK ÇİZGİ SONRASI: GÖRSEL ALANI === -->
        <div style="width:160px; height:260px; border-left:1px solid #ddd;
                    background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp');
                    background-size:cover; background-position:center;
                    border-radius:8px; flex-shrink:0;">
        </div>
    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Erkek Büyük Beden === -->
<!-- ============================================ -->

<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Kadın Dış Giyim === -->
<!-- ============================================ -->

<li id="item_kadin_dis_giyim"
    class="type_mega menu_has_offsets verticalmenu-item verticalmenu-item-has-children first">

    <!-- 🔗 Kategori Başlık -->
    <a class="cms-item-title"
       href="/kadin/giyim"
       target="_self"
       style="display:flex;align-items:center;gap:8px;"
       aria-label="Kadın Dış Giyim Kategorisi"
       title="Kadın Dış Giyim Kategorisi">

        <!-- 👗 INLINE SVG (Pembe Tonlarda Elbiseli Kadın Silüeti) -->
        <span style="display:inline-flex;width:35px;height:35px;margin-right:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="35" height="35">
                <defs>
                    <linearGradient id="gradKadinDisGiyim" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#c61a44"/>
                        <stop offset="100%" stop-color="#f07a91"/>
                    </linearGradient>
                </defs>

                <!-- Baş -->
                <circle cx="32" cy="10" r="5" fill="url(#gradKadinDisGiyim)" />

                <!-- Saç -->
                <path d="M25 8c-2 3 -2 8 0 10h14c2 -2 2 -7 0 -10c-2 -3 -10 -3 -14 0z"
                      fill="url(#gradKadinDisGiyim)" opacity="0.85"/>

                <!-- Omuz ve elbise üst kısmı -->
                <path d="M20 26c4 -4 8 -4 12 -4s8 0 12 4v4H20v-4z"
                      fill="none" stroke="url(#gradKadinDisGiyim)" stroke-width="2" stroke-linecap="round"/>

                <!-- Elbise gövde kısmı -->
                <path d="M22 30l-4 20h28l-4 -20z"
                      fill="none" stroke="url(#gradKadinDisGiyim)" stroke-width="2" stroke-linejoin="round"/>

                <!-- Bel hattı -->
                <path d="M22 30h20" stroke="url(#gradKadinDisGiyim)" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </span>
        <!-- 👗 SVG SONU -->

        Kadın Dış Giyim
        <i class="icon_right icon-chevron-right"></i>
    </a>

    <!-- 🧥 ALT MENÜ -->
    <div class="subverticalmenu vertical-menu vertical-menu1"
         style="width:550px;background-color:#fff;display:flex;justify-content:space-between;align-items:flex-start;min-height:280px;overflow:hidden;box-sizing:border-box;padding:20px;border-top:1px solid #eee;border-radius:4px;">

        <!-- SOL TARAF: KATEGORİLER -->
        <div class="type_link menu-item"
             style="flex:1;border-right:1px solid #ddd;padding-right:20px;margin-right:20px;">
            <h3>
                <a href="/kadin/giyim" class="heading" target="_self"
                   title="Kadın Dış Giyim" aria-label="Kadın Dış Giyim">
                   Kadın Dış Giyim
                </a>
            </h3>

            <ul class="sub-column" style="list-style:none;margin:0;padding:0;">
                <li><a href="/kadin/giyim/elbise" title="Elbise" aria-label="Elbise">Elbise</a></li>
                <li><a href="/kadin/giyim/bluz" title="Bluz" aria-label="Bluz">Bluz</a></li>
                <li><a href="/kadin/giyim/tunik" title="Tunik" aria-label="Tunik">Tunik</a></li>
                <li><a href="/kadin/giyim/gece-elbiseleri" title="Gece Elbiseleri" aria-label="Gece Elbiseleri">Gece Elbiseleri</a></li>
                <li><a href="/kadin/giyim/tulum" title="Tulum" aria-label="Tulum">Tulum</a></li>
                <li><a href="/kadin/giyim/citcitli-body" title="Çıtçıtlı Body" aria-label="Çıtçıtlı Body">Çıtçıtlı Body</a></li>
                <li><a href="/kadin/giyim/kisa-kollu-tshirt" title="Kısa Kollu T-Shirt" aria-label="Kısa Kollu T-Shirt">Kısa Kollu T-Shirt</a></li>
                <li><a href="/kadin/giyim/uzun-kollu-tshirt" title="Uzun Kollu T-Shirt" aria-label="Uzun Kollu T-Shirt">Uzun Kollu T-Shirt</a></li>
                <li><a href="/kadin/giyim/crop-tshirt" title="Crop T-Shirt" aria-label="Crop T-Shirt">Crop T-Shirt</a></li>
                <li class="menu-item">
                    <a href="/kadin/giyim" style="color:#c61a44;"
                       title="Tüm Kadın Dış Giyim Ürünleri" aria-label="Tüm Kadın Dış Giyim Ürünleri">
                       Tüm Dış Giyim Ürünleri
                    </a>
                </li>
            </ul>
        </div>

        <!-- SAĞ TARAF: GÖRSEL ALANI -->
        <div style="width:160px;height:280px;border-left:1px solid #ddd;
                    background-image:url('https://www.trendi.com.tr/resimleri/banner-menu1.webp');
                    background-size:cover;background-position:center;border-radius:8px;flex-shrink:0;">
        </div>
    </div>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Kadın Dış Giyim === -->
<!-- ============================================ -->


<!-- ============================================ -->
<!-- === ANA KATEGORİ BAŞLANGICI: Çok Satanlar === -->
<!-- ============================================ -->

<li id="item_cok_satanlar"
    class="type_mega menu_has_offsets verticalmenu-item">

    <a class="cms-item-title"
       href="#"
       target="_self"
       style="display:flex;align-items:center;gap:8px;font-size:18px;letter-spacing:0.5px;"
       aria-label="Çok Satanlar Kategorisi"
       title="Çok Satanlar Kategorisi">

        <!-- 🌟 INLINE SVG (Modern Yıldız - Degrade Pembe Tonları) -->
<span style="display:inline-flex;width:35px;height:35px;margin-right:6px;">
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 64 64"
         width="35" height="35">
        <defs>
            <!-- Degrade renk geçişi -->
            <linearGradient id="gradCokSatanlar" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#c61a44"/>
                <stop offset="100%" stop-color="#f07a91"/>
            </linearGradient>
            <filter id="softGlow">
                <feGaussianBlur stdDeviation="1.5" result="blur"/>
                <feMerge>
                    <feMergeNode in="blur"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>
        </defs>

        <!-- Parlayan yıldız -->
        <polygon points="32,6 39,24 58,24 42,36 48,54 32,44 16,54 22,36 6,24 25,24"
                 fill="url(#gradCokSatanlar)"
                 stroke="url(#gradCokSatanlar)"
                 stroke-width="1.8"
                 stroke-linejoin="round"
                 filter="url(#softGlow)"/>

        <!-- Işık halkası efekti -->
        <circle cx="32" cy="32" r="10"
                fill="none"
                stroke="url(#gradCokSatanlar)"
                stroke-width="1.2"
                opacity="0.5"/>
    </svg>
</span>
<!-- 🌟 SVG SONU -->



        Çok Satanlar
    </a>
</li>

<!-- ============================================ -->
<!-- === ANA KATEGORİ SONU: Çok Satanlar === -->
<!-- ============================================ -->


<!-- OUTLET: Sadece başlık, kırmızı ve en sonda -->
<li id="item_outlet_last"
    class="type_mega menu_has_offsets verticalmenu-item">
    <a class="cms-item-title"
       href="#"
       target="_self"
       style="color:#d32f2f; font-weight:bold; font-size:18px; letter-spacing:0.5px; display:flex; align-items:center; gap:8px;"
       aria-label="OUTLET Ürünler"
       title="OUTLET Ürünler">
        <!-- OUTLET ikon istersen aşağıya ekleyebilirsin -->
        <span style="display:inline-block; vertical-align:middle; font-weight:bold;">OUTLET</span>
    </a>
</li>


                                    </ul>
                                </div>
                            </div>
                          <?php endif; ?>
                            <div class="ps-static col"><!--  /End check -->
                                <!--  Check and get sticky menu-->


                                <!--/End check -->
                                <div class="header-nav-inner">
                                    <div class="box-header-nav">
                                        <div class="container-wapper">
                                            <ul id="menu-main-menu" class="main-menu clone-main-menu">
    <!-- Ana Sayfa: Sadece başlık, alt menüsü yok -->
    <li id="item_d68538b5-22d3-4082-9b4b-6cf2ab00a70b"
        class="type_dropdown menu-item">
        <a class="cms-item-title" href="#" target="_self" aria-label="Ana Sayfa" title="Ana Sayfa">
            Ana Sayfa
        </a>
    </li>

    <li id="item_3681d0ce-afc6-4344-b966-cfda71fb5b43"
        class="type_dropdown menu-item has-children">
        <a class="cms-item-title" href="#" target="_self" aria-label="Markalarımız" title="Markalarımız">
            Markalarımız
        </a>
    </li>
    <li class="menu-item">
        <a class="cms-item-title" href="#" target="_self" aria-label="Yeni Sezon" title="Yeni Sezon">
            Yeni Sezon
        </a>
    </li>
    <li class="menu-item">
        <a class="cms-item-title" href="#" target="_self" aria-label="Kampanyalar" title="Kampanyalar">
            Kampanyalar
        </a>
    </li>
    <li id="item_407f6f92-2819-4cb0-a735-a3caec3c4cd2"
        class="menu-item type_simple">
        <a class="cms-item-title" href="#" target="_self" aria-label="İletişim" title="İletişim">
            İletişim
        </a>
    </li>

    <!-- OUTLET: Sadece başlık, kırmızı ve en sonda -->
    <li id="item_49f03b2d-2086-45b8-a76f-e35c204976da"
        class="menu-item type_simple">
        <a
            class="cms-item-title"
            href="#"
            target="_self"
            style="color:#dd3842; font-weight:bold; font-size:20px; letter-spacing:0.5px; display:flex; align-items:center;"
            aria-label="OUTLET Fırsatları"
            title="OUTLET Fırsatları"
        >
            OUTLET
        </a>
    </li>
</ul>
</a>
</li>
</ul>
</div>
    </div>
        </div>
			</div>

<div class="custom_html col-auto" style="display:flex; align-items:center; gap:12px;">
    <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
         xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <title>İlk Sipariş İndirimi İkonu</title>
        <desc>50 TL indirim kampanya ikon görseli</desc>
        <!-- SVG Path'ler burada -->
        <path d="M3.08737 14.2867L1.48898 12.6883C0.837006 12.0363 0.837006 10.9637 1.48898 10.3117L3.08737 8.71331C3.36078 8.4399 3.58161 7.90359 3.58161 7.52502V5.26411C3.58161 4.33872 4.33875 3.58161 5.26414 3.58161H7.52502C7.90359 3.58161 8.4399 3.36081 8.71331 3.0874L10.3117 1.48898C10.9637 0.837006 12.0363 0.837006 12.6883 1.48898L14.2867 3.0874C14.5601 3.36081 15.0964 3.58161 15.4749 3.58161H17.7359C18.6612 3.58161 19.4184 4.33872 19.4184 5.26411V7.52502C19.4184 7.90359 19.6392 8.4399 19.9126 8.71331L21.511 10.3117C22.163 10.9637 22.163 12.0363 21.511 12.6883L19.9126 14.2867C19.6392 14.5601 19.4184 15.0964 19.4184 15.475V17.7358C19.4184 18.6612 18.6612 19.4184 17.7359 19.4184H15.4749C15.0964 19.4184 14.5601 19.6392 14.2867 19.9126L12.6883 21.511C12.0363 22.163 10.9637 22.163 10.3117 21.511L8.71331 19.9126C8.4399 19.6392 7.90359 19.4184 7.52502 19.4184H5.26414C4.33875 19.4184 3.58161 18.6612 3.58161 17.7358V15.475C3.58161 15.0859 3.36078 14.5496 3.08737 14.2867Z"
              fill="#DD3842"></path>
        <path d="M3.08737 14.2867L1.48898 12.6883C0.837006 12.0363 0.837006 10.9637 1.48898 10.3117L3.08737 8.71331C3.36078 8.4399 3.58161 7.90359 3.58161 7.52502V5.26411C3.58161 4.33872 4.33875 3.58161 5.26414 3.58161H7.52502C7.90359 3.58161 8.4399 3.36081 8.71331 3.0874L10.3117 1.48898C10.9637 0.837006 12.0363 0.837006 12.6883 1.48898L14.2867 3.0874C14.5601 3.36081 15.0964 3.58161 15.4749 3.58161H17.7359C18.6612 3.58161 19.4184 4.33872 19.4184 5.26411V7.52502C19.4184 7.90359 19.6392 8.4399 19.9126 8.71331L21.511 10.3117C22.163 10.9637 22.163 12.0363 21.511 12.6883L19.9126 14.2867C19.6392 14.5601 19.4184 15.0964 19.4184 15.475V17.7358C19.4184 18.6612 18.6612 19.4184 17.7359 19.4184H15.4749C15.0964 19.4184 14.5601 19.6392 14.2867 19.9126L12.6883 21.511C12.0363 22.163 10.9637 22.163 10.3117 21.511L8.71331 19.9126C8.4399 19.6392 7.90359 19.4184 7.52502 19.4184H5.26414C4.33875 19.4184 3.58161 18.6612 3.58161 17.7358V15.475C3.58161 15.0859 3.36078 14.5496 3.08737 14.2867Z"
              fill="#DD3842" stroke="#DD3842" stroke-width="1.5" stroke-linecap="round"
              stroke-linejoin="round"></path>
        <path d="M8 15.0909L15.0909 8" stroke="white" stroke-width="1.5"
              stroke-linecap="round" stroke-linejoin="round"></path>
        <path d="M14.4937 14.5H14.5043" stroke="white" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round"></path>
        <path d="M8.58442 8.59091H8.59503" stroke="white" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round"></path>
    </svg>
    <p style="margin:0;">
        <a href="#" title="İlk Siparişinizde 50 TL İndirim Fırsatı" aria-label="İlk Siparişinizde 50 TL İndirim Fırsatı">
            İlk Siparişinizde <strong>50₺ İndirim</strong>.
        </a>
    </p>
</div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <style data-shopify="">
        :root {
            --color-bg-header: #fff1f2;
            --color-bg-header-sticky: #ffffff;
            --color-border-menu: #e5e8ec;

            --color-icon-header: #9a1b31;
            --color-count-header: #9a1b31;
        }
    </style>

</div>
<!-- ==================== SCHEMA MARKUP BAŞLANGIÇ ==================== -->
<?php
// Schema fonksiyonları
function get_organization_schema() {
    return '
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Trendi İç Giyim",
        "url": "https://www.trendi.com.tr",
        "logo": "https://www.trendi.com.tr/resimleri/trendi-footer-logo.png",
        "description": "Kadın, erkek ve çocuk iç giyim ürünleri - Kaliteli kumaşlarla zamansız şıklık",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+90-212-520-33-34",
            "contactType": "müşteri hizmetleri",
            "email": "info@trendi.com.tr",
            "availableLanguage": "Turkish"
        },
        "sameAs": [
            "https://www.instagram.com/trendicomtr/",
            "https://www.facebook.com/trendicomtr",
            "https://www.youtube.com/channel/trendicomtr",
            "https://tr.pinterest.com/trendicomtr"
        ]
    }
    </script>';
}

function get_website_schema() {
    return '
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite", 
        "name": "Trendi İç Giyim",
        "url": "https://www.trendi.com.tr",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "https://www.trendi.com.tr/arama?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>';
}

// Schema çıktısını ekle
echo get_organization_schema();
echo get_website_schema();

// Ana sayfa için ek schema
if ($_GET['act'] == "" || !isset($_GET['act'])) {
    echo '
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage", 
        "name": "Trendi İç Giyim - Ana Sayfa",
        "description": "Kadın, erkek ve çocuk iç giyim ürünleri. Sütyen, külot, pijama, gecelik modelleri",
        "mainEntity": {
            "@type": "ItemList",
            "numberOfItems": "8",
"itemListElement": [
    {
        "@type": "ListItem",
        "position": 1,
        "name": "Kadın Sütyen Modelleri", 
        "url": "https://www.trendi.com.tr/kadin/sutyen"
    },
    {
        "@type": "ListItem",
        "position": 2, 
        "name": "Kadın Pijama Takımları",
        "url": "https://www.trendi.com.tr/kadin/pijama-takimlari"
    },
    {
        "@type": "ListItem",
        "position": 3,
        "name": "Erkek Boxer Modelleri",
        "url": "https://www.trendi.com.tr/erkek/boxer"
    }
]
        }
    }
    </script>';
}
?>
<!-- ==================== SCHEMA MARKUP SONU ==================== -->