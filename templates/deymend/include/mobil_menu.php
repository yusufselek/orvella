<style>
/* --- MOBİL MENÜ STİLLERİ (DAHA GÜÇLÜ VERSİYON) --- */

/* Menünün genel arka plan rengini belirler */
div.mobile-nav-wrapper ul#MobileNav {
    background-color: #FFEBEE !important; /* Yumuşak pembe/kırık beyaz zemin */
}
#MobileNav .lvl-2 {
    background-color: #FFF9F9 !important; /* Seviye 2 Zemin */
}
#MobileNav .lvl-3 {
    background-color: #FFFFFF !important; /* Seviye 3 Zemin */
}

/* "Menüyü Kapat" Butonu Zemin Rengi */
.closemobileMenu {
    background-color: #F8BBD0 !important; /* Belirgin, daha koyu bir pembe */
    color: #444 !important;
    border-bottom: 1px solid #F4AAB9 !important;
}


/* Ayırıcı Çizgiler */
#MobileNav > li:not(.mobile-menu-bottom) > a,
#MobileNav .lvl-2 > li > a,
#MobileNav .lvl-3 > li > a {
    border-bottom: 1px solid #E1BDBD !important; /* Ana menü çizgileri */
}
.mobile-menu-bottom .mobile-links ul > li > a {
     border-bottom: 1px solid #FCE4EC !important; /* "Çıkış Yap" ve "Mail" altındaki daha soluk çizgi */
}

/* Gereksiz Son Çizgileri Kaldırma */
#MobileNav ul li:last-child > a,
.mobile-menu-bottom .mobile-links ul > li:last-child > a {
     border-bottom: none !important;
}


/* Genel Kural: Tüm menü linklerinin büyük harfe dönüşmesini engeller */
#MobileNav a,
#MobileNav span,
#MobileNav .mobile-menu-bottom .title {
    text-transform: none !important;
}

/* --- ANA KATEGORİ BAŞLIKLARI --- */

/* Renklendirme */
#MobileNav > .lvl1 > a[href="/kadin/"] { color: #E91E63 !important; }
#MobileNav > .lvl1 > a[href="/erkek/"] { color: #00BCD4 !important; }
#MobileNav > .lvl1 > a[href="/cocuk/"] { color: #FF9800 !important; }

/* Fantazi Giyim Kalp İkonu */
#MobileNav a[href="/kadin/fantezi-giyim/"] .fa-heart {
    color: #D90429 !important;
    font-size: 14px !important;
    margin-left: 5px !important;
}

/* Outlet Linki Stili */
#MobileNav a.outlet-link {
    color: #D90429 !important;
    font-weight: 700 !important;
    font-size: 21px !important;
    text-transform: uppercase !important;
}

/* --- SOSYAL MEDYA İKONLARI --- */

/* İkonların genel stili ve boşluk ayarı */
.social-icons .list-inline-item a i[class*="fa-"] {
    font-size: 26px !important;
    padding: 1px !important;
    transition: transform 0.2s ease;
}

/* Üzerine gelince hafif büyüme efekti */
.social-icons .list-inline-item a:hover i[class*="fa-"] {
    transform: scale(1.2);
}

/* Renkli Sosyal Medya İkonları */
.social-icons .fa-instagram { color: #E4405F !important; }
.social-icons .fa-pinterest-p { color: #E60023 !important; }
.social-icons .fa-facebook { color: #1877F2 !important; }
.social-icons .fa-youtube-play { color: #FF0000 !important; }
.social-icons .fa-whatsapp { color: #25D366 !important; }



</style>

<div class="mobile-nav-wrapper" role="navigation">
    <div class="closemobileMenu">“Benim Trendi Dünyam”<i class="icon anm anm-times-l"></i></div>
    <ul id="MobileNav" class="mobile-nav">

        <li class="lvl1"><a href="/">Anasayfa</a></li>

        <li class="lvl1 parent dropdown">
            <a href="/kadin" style="color: #E91E63;"><b>Kadın</b> <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li class="lvl2 parent dropdown"><a href="/kadin/ic-giyim/">İç Giyim <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/kadin/ic-giyim/sutyenler" class="site-nav">Sütyenler</a></li>
                        <li><a href="/kadin/ic-giyim/kulotlar" class="site-nav">Külotlar</a></li>
                        <li><a href="/kadin/ic-giyim/atletler" class="site-nav">Atletler</a></li>
                        <li><a href="/kadin/ic-giyim/bustiyerler" class="site-nav">Büstiyerler</a></li>
                        <li><a href="/kadin/ic-giyim/jartiyerler" class="site-nav">Jartiyerler</a></li>
                        <li><a href="/kadin/ic-giyim/korseler" class="site-nav">Korseler</a></li>
                    </ul>
                </li>
                <li class="lvl2 parent dropdown"><a href="/kadin/ev-uyku-giyimi">Ev & Uyku Giyimi <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/kadin/ic-giyim/pijama-takimlari" class="site-nav">Pijama Takımları</a></li>
                        <li><a href="/kadin/ic-giyim/gecelikler" class="site-nav">Gecelikler</a></li>
						<li><a href="/kadin/ic-giyim/sabahliklar" class="site-nav">Sabahlıklar</a></li>
                        <li><a href="/kadin/ic-giyim/tek-alt-giyim" class="site-nav">Tek Alt Giyim</a></li>
                    </ul>
                </li>
                <li class="lvl2 parent dropdown"><a href="/kadin/spor-giyimi">Spor Giyimi <i class="icon anm anm-angle-down-l"></i></a>
                     <ul class="lvl-3">
                        <li><a href="/kadin/spor-giyimi/sporcu-sutyenleri" class="site-nav">Sporcu Sütyenleri</a></li>
                        <li><a href="/kadin/spor-giyimi/sporcu-atletleri" class="site-nav">Sporcu Atletleri</a></li>
                        <li><a href="/kadin/spor-giyimi/sporcu-taytlari" class="site-nav">Sporcu Taytları</a></li>
                        <li><a href="/kadin/spor-giyimi/termal-iclikler" class="site-nav">Termal İçlikler</a></li>
                    </ul>
                </li>
                <li class="lvl2 parent dropdown"><a href="/kadin/plaj-giyimi">Plaj Giyimi <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/kadin/plaj-giyimi/bikiniler" class="site-nav">Bikiniler</a></li>
                        <li><a href="/kadin/plaj-giyimi/mayolar" class="site-nav">Mayolar</a></li>
                        <li><a href="/kadin/plaj-giyimi/pareolar" class="site-nav">Pareolar</a></li>
						<li><a href="/kadin/plaj-giyimi/plaj-elbiseleri" class="site-nav">Plaj Elbiseleri</a></li>
                        <li><a href="/kadin/plaj-giyimi/tankiniler" class="site-nav">Tankiniler</a></li>
                    </ul>
                </li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown"><a href="/kadin/fantezi-giyim/"><b>Fantazi Giyim <i class="fa fa-heart" style="color: #D90429; font-size: 14px;"></i></b> <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="/kadin/fantezi-giyim/fantazi-takimlar-setler/" class="site-nav">Fantazi Takımlar & Setler</a></li>
                <li><a href="/kadin/fantezi-giyim/fantazi-elbiseler-kostumler/" class="site-nav">Fantazi Elbiseler & Kostümler</a></li>
                <li><a href="/kadin/fantezi-giyim/fantazi-gecelikler-babydollar/" class="site-nav">Fantazi Gecelikler & Babydollar</a></li>
                <li><a href="/kadin/fantezi-giyim/fantazi-bodyler-vucut-coraplari/" class="site-nav">Fantazi Bodyler & Vücut Çorapları</a></li>
                <li><a href="/kadin/fantezi-giyim/fantazi-aksesuarlar/" class="site-nav">Fantazi Aksesuarlar</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown"><a href="/erkek" style="color: #00BCD4;"><b>Erkek</b> <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li class="lvl2 parent dropdown"><a href="/erkek/erkek-ic-giyim">Erkek İç Giyim <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/erkek/erkek-ic-giyim/boxerlar" class="site-nav">Boxer</a></li>
                        <li><a href="/erkek/erkek-ic-giyim/slip-kulotlar" class="site-nav">Slip (Brief)</a></li>
                        <li><a href="/erkek/erkek-ic-giyim/atletler" class="site-nav">Atletlet</a></li>
						<li><a href="/erkek/erkek-ic-giyim/boxerlar" class="site-nav">Çoklu Paketler (Boxer & Slip)</a></li>
                    </ul>
                </li>
                <li><a href="/erkek/pijama-ev-giyimi/" class="site-nav">Erkek Pijama & Ev Giyim</a></li>
                <li><a href="/erkek/corap-modelleri/" class="site-nav">Erkek Çorapları</a></li>
                <li><a href="/erkek/termal-iclikler/" class="site-nav">Erkek Termal İçlikler</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown"><a href="/cocuk/" style="color: #FF9800;"><b>Çocuk</b> <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li class="lvl2 parent dropdown"><a href="/cocuk/kiz-cocuk/">Kız Çocuk <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/cocuk/kiz-cocuk/pijama-takimlari/" class="site-nav">Pijama Takımları</a></li>
                        <li><a href="/cocuk/kiz-cocuk/ic-giyim-ve-coraplar/" class="site-nav">İç Giyim & Çoraplar</a></li>
                    </ul>
                </li>
                <li class="lvl2 parent dropdown"><a href="/cocuk/erkek-cocuk/">Erkek Çocuk <i class="icon anm anm-angle-down-l"></i></a>
                    <ul class="lvl-3">
                        <li><a href="/cocuk/erkek-cocuk/pijama-takimlari/" class="site-nav">Pijama Takımları</a></li>
                        <li><a href="/cocuk/erkek-cocuk/ic-giyim-ve-coraplar/" class="site-nav">İç Giyim & Çoraplar</a></li>
                    </ul>
                </li>
            </ul>
        </li>

        <li class="lvl1"><a href="#">Kampanyalar</a></li>
        
        <li class="lvl1">
            <a href="/outlet" class="outlet-link" style="color: #D90429; font-weight: 700; font-size: 21px; text-transform: uppercase;">OUTLET</a>
        </li>
        
        <li class="mobile-menu-bottom" style="padding-top:5px !important;">
            <div class="mobile-links"> 
                <ul class="list-inline d-inline-flex flex-column w-100">
                      <?php if ($_SESSION["userID"] < 1): ?>
                    <li><a href="/ac/login" class="d-flex align-items-center" style="font-size:16px;"><i class="icon anm anm-sign-in-al"></i>Trendi dolabına gir</a></li>
                    <li><a href="/ac/register" class="d-flex align-items-center" style="font-size:16px;"><i class="icon anm anm-user-al"></i>Sende aramıza katıl</a></li>
                      <?php else: ?>
                    <li><a href="/ac/login" class="d-flex align-items-center" style="font-size:16px;"><i class="icon anm anm-user-cil"></i>trendi kimliğim</a></li>
                    <li><a href="/ac/alarmList" class="d-flex align-items-center" style="font-size:16px;"><i class="icon anm anm-heart-r"></i>Gözüm Üzerlerinde</a></li>
                    <li><a href="/ac/logout" class="d-flex align-items-center" style="font-size:16px;"><i class="icon anm anm-sign-out-al"></i>Şimdilik hoşça kal</a></li>
                      <?php endif; ?>
                    <li class="title h5" style="padding-top:5px !important;margin:0px 0 10px !important">Buradayız ne lazımsa :)</li>
                    
                    <li><a href="tel:02165403453" class="d-flex align-items-center" style="font-size:15px;"><i class="icon anm anm-phone-l"></i> 0216 540 34 53</a></li>
                    <li><a href="mailto:info@trendi.com.tr" class="d-flex align-items-center" style="font-size:15px;"><i class="icon anm anm-envelope-l"></i> info@trendi.com.tr</a></li>
                </ul>
            </div>
            <div class="mobile-follow mt-2">  
                <h5 class="title" style="padding-top:5px !important;margin:0px 0 10px !important">takip et, fırsatları kaçırma! 🔔</h5>
                
                <ul class="list-inline social-icons d-inline-flex mt-1">
                    <li class="list-inline-item"><a href="[INSTAGRAM_LINKINIZ]" target="_blank" title="Instagram"><i class="icon fa fa-instagram" style="font-size:32px; padding:2px; color: #E4405F;"></i></a></li>
                    <li class="list-inline-item"><a href="[PINTEREST_LINKINIZ]" target="_blank" title="Pinterest"><i class="icon fa fa-pinterest-p" style="font-size:32px; padding:2px; color: #E60023;"></i></a></li> 
                    <li class="list-inline-item"><a href="[FACEBOOK_LINKINIZ]" target="_blank" title="Facebook"><i class="icon fa fa-facebook" style="font-size:32px; padding:2px; color: #1877F2;"></i></a></li>
                    <li class="list-inline-item"><a href="[YOUTUBE_LINKINIZ]" target="_blank" title="Youtube"><i class="icon fa fa-youtube-play" style="font-size:32px; padding:2px; color: #FF0000;"></i></a></li>
                    <li class="list-inline-item"><a href="https://wa.me/902165403453" target="_blank" title="WhatsApp"><i class="icon fa fa-whatsapp" style="font-size:32px; padding:2px; color: #25D366;"></i></a></li>
                </ul>
            </div>
             </li>
    </ul>
</div>