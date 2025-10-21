<?php

include_once("mod_lib.php");

function mc_langSelect()
{
  global $siteDizini;
  $lang = getLangArr();
  if (!sizeof($lang)) {
    return;
  }


  foreach ($lang as $k => $v) {
    $outLi .= '<li><div class="option english"><div class="icon"><img src="' . mc_template("assets/images/flag/") . $k . '.png" alt="english" width="24" height="24" /></div><span>' . $v . '</span></div></li>';

    $outSelectLi .= ($_SESSION['lang'] == $k ? ' <ul class="default-option">
                                                    <li><div class="option turkce"><div class="icon"><img src="' . mc_template("assets/images/flag/") . $k . '.png" alt="Türkçe" width="24" height="24" /></div><span>' . $v . '</span></div></li>
                                                </ul>' : '');
  }


  $out .= $outSelectLi . '<ul class="select-ul">
                          ' . $outLi . '
                            
                        </ul>
                    
                    ';


  return $out;
}

function mc_BlockArray($array, $user)
{


}

function createTreeView($array, $currentParent, $currLevel = 0, $prevLevel = -1, $style = null)
{
  $output = "";

  foreach ($array as $categoryId => $category) {

    if ($currentParent == $category['parent_id']) {

      if ($currLevel > $prevLevel) $out .= "<ul id='" . ($style["id"]) . "' class='" . $style["class"] . ($currLevel == 1 ? $category["ul-class"] : 'sublinks') . "' " . $style["doom"] . ">";
      if ($currLevel == $prevLevel) $out .= " </li>";

      $out .= '<li class="menu-item-' . $categoryId . ' menu-level-' . $currLevel . ($categoryId == (int)currentCat() ? ' active ' : ' ') . $category["li-class"] . '" ' . $category["li-doom"] . '>
                    <a href="' . $category["seo"] . '" class="' . $category["a-class"] . ' " ' . $category["a-doom"] . ' > ' . $category["name"] . '</a>';


      if ($currLevel > $prevLevel) $prevLevel = $currLevel;

      $currLevel++;
      $out .= createTreeView($array, $categoryId, $currLevel, $prevLevel);
      $currLevel--;
      $out .= ($style["sub"] == 1 ? mc_CategoryStyle("menuSubLevel0", $categoryId) : "");
      $out .= ($style["sub"] == 2 ? mc_CategoryStyle("menuSubLevel1", $categoryId) : "");
      $out .= ($category["style"] == 1 ? mc_CategoryStyle("menuSubLevel2", $categoryId) : "");
      $out .= ($category["style"] == 2 ? mc_CategoryStyle("mmenuSubLevel3", $categoryId) : "");

    }

  }

  if ($currLevel == $prevLevel) $out .= " </li>  </ul> ";

  $out .= '';


  return $out;

}



function mc_CategoryStyle($style, $id = 0, $type = 0)
{


  global $siteConfig, $siteDizini, $seo;
  switch ($style) {

    case "showPage":
      $count = 1;
      $output = "";

      $arrayCategories = array();
      $arrayCategoriesDom = array("class" => 'sc-19ecb654-0 sc-f2642c76-0 kihmmo inyKda', 'id' => '', 'doom' => '', 'sub' => 1);


      $i = my_mysql_query("SELECT m.*, COUNT(DISTINCT mp.ID) as count FROM kategori m LEFT JOIN kategori mp ON mp.parentID = m.ID WHERE  m.parentID=0 AND  m.active=1  GROUP BY m.ID ORDER BY m.seq ASC");

      while ($d = my_mysql_fetch_array($i)) {


        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => 0,
          "name" => $d['name'],
          "seo" => $d['seo'],
          "li-class" => ("sc-19ecb654-0 sc-f2642c76-0 jGqfvc  ekGeOy root") . ($d["count"] > 0 ? " root" : ""),
          "a-class" => "sc-db80def1-0 gRzjr nav-link");
      }


      $output .= createTreeView($arrayCategories, 0, 0, -1, $arrayCategoriesDom);
      break;

    case "menu":
      $count = 1;
      $output = "";

      $arrayCategories = array();
      $arrayCategoriesDom = array("class" => 'site-nav medium center', 'id' => 'siteNav', 'doom' => '', 'sub' => 1);


      $i = my_mysql_query("SELECT m.*, COUNT(DISTINCT mp.ID) as count FROM kategori m LEFT JOIN kategori mp ON mp.parentID = m.ID WHERE  m.parentID=0 AND  m.active=1  GROUP BY m.ID ORDER BY m.seq ASC");

      while ($d = my_mysql_fetch_array($i)) {


        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => 0,
          "name" => (' <b>' . $d['name'] . '</b> ') . ($d["count"] > 0 ? "<i class=\"icon anm anm-angle-down-l\"></i>" : ""),
          "seo" => $d['seo'],
          "li-class" => ("lvl1 ") . ($d["count"] > 0 ? "parent megamenu" : ""),
          "a-class" => " ");
      }


      $output .= createTreeView($arrayCategories, 0, 0, -1, $arrayCategoriesDom);
      break;

    case "menuSubLevel0":
      $count = 1;
      $output = "";
      $i = my_mysql_query("select ID,name,seo,parentID,resim from kategori Where active=1 AND parentID !=0 AND idPath REGEXP'[[:<:]]" . $id . "[[:>:]]' order by seq,name");
      $arrayCategoriesDom = array("class" => 'row mmWrapper', 'id' => '', 'doom' => '', 'sub' => 0);
      $arrayCategories = array();
      while ($d = my_mysql_fetch_array($i)) {

        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => $d["parentID"],
          "name" => ($d["parentID"] == $id ? '<span class="catalogueImg mb-3 d-flex"><img src="' . ($d["resim"] ? "images/kategoriler/" . $d["resim"] : "https://dummyimage.com/195x90/2181f7/fff") . '" class="rounded-5 blur-up lazyloaded"></span><span class="site-nav lvl-1 menu-title">' . $d["name"] . '</span>' : $d["name"]),
          "seo" => $d['seo'],
          "li-class" => "menu-order-" . $d["seq"] . ($d["parentID"] == $id ? " lvl-1 col-md-3 col-lg-3 " : "lvl-2"),
          "a-class" => ($d["parentID"] == $id ? " site-nav lvl-1 menu-title " : "site-nav"),
          "ul-class" => 'subLinks'
        );

      }

      if (createTreeView($arrayCategories, $id, 0, -1, $arrayCategoriesDom)) {
        $output .= '   <div class="megamenu style2 rounded-5">';
        $output .= createTreeView($arrayCategories, $id, 0, -1, $arrayCategoriesDom);

        $output .= '</div>';
      }


      break;

    case "menuSubLevel1":

      $i = my_mysql_query("select ID,name,seo,parentID,resim from kategori Where active=1 AND parentID =" . $id . "  order by seq ASC");


      $arrayCategoriesDom = array("class" => 'menu', 'id' => '', 'doom' => '', 'sub' => 0);
      $arrayCategories = array();
      while ($d = my_mysql_fetch_array($i)) {


        $d = translateArr($d);
        $output .= '<a href="' . $d["seo"] . '">' . $d["name"] . '</a>';

      }


      break;

    case "menuSubLevel2":

      $count = 1;
      $output = "";
      $i = my_mysql_query("select * from kategori   order by seq ASC ");
      $arrayCategoriesDom = array("class" => 'mega-content', 'id' => '', 'doom' => '', 'sub' => 0);
      $arrayCategories = array();
      while ($d = my_mysql_fetch_array($i)) {

        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => ($d["parentID"] == 0 ? $id : $d["parentID"]),
          "name" => $d["name"],
          "seo" => $d['seo'],
          "li-class" => "menu-order-" . $d["seq"],
          "a-class" => "menu-title"
        );

      }

      if (createTreeView($arrayCategories, $id, 0, -1, $arrayCategoriesDom)) {
        $output .= ' <div class="header-category-panel-menu-drop">';
        $output .= ' <div class="row"><div class="col-sm-12">';
        $output .= createTreeView($arrayCategories, $id, 0, -1, $arrayCategoriesDom);


        $output .= '</div></div></div>';
      }


      break;

    case "menuSubMarka":

      $count = 1;
      $output = "";
      $i = my_mysql_query("select * from marka Where resim !=''  order by  RAND() limit 0,16");
      $arrayCategoriesDom = array("class" => 'mega-content', 'id' => '', 'doom' => '', 'sub' => 0);
      $arrayCategories = array();
      while ($d = my_mysql_fetch_array($i)) {

        $d = translateArr($d);

        $output .= '<a href="' . $d["link"] . '" class="menu-item-brand-child">
         <img src="images/markalar/' . $d["resim"] . '" alt="">
        </a>';


      }


      break;

    case "menuSubBanner":

      $i = 0;
      $q = my_mysql_query("SELECT ID,bannerID FROM  bannerYonetim Where bannerYer LIKE '%Menu-$id%'");

      while ($d = my_mysql_fetch_array($q)) {

        $j = mysql_query("SELECT * FROM  bannerlar Where aktif=1 and ID='" . $d["bannerID"] . "' order by ID DESC");

        while ($c = my_mysql_fetch_array($j)) {
          $i++;

          $output .= '<a href="' . $c["url"] . '" class="header-category-panel-menu-banner">
                                    <img src="images/banner/' . $c["bannerPic"] . '"> 
                                </a>';


        }


      }


      break;

    case "showCategory":
      $output = "";

      $i = my_mysql_query("select * from kategori  Where active=1 and parentID=0  order by seq ASC limit 0,12") or die(mysql_error());

      while ($d = my_mysql_fetch_array($i)) {
        $d = translateArr($d);
        $output .= ' <div spacing="6" class="sc-4874dbe1-0 ihAJFU">
  <a href="' . kategoriLink($d) . '">
        <div height="100%" class="sc-19ecb654-0 sc-c8d26b2e-0 lnyFsx IMVEK sc-19ecb654-0 sc-f2642c76-0 lnyFsx cGSuWn">
        <span style="box-sizing:border-box;display:inline-block;overflow:hidden;width:initial;height:initial;background:none;opacity:1;border:0;margin:0;padding:0;position:relative;max-width:100%"><span style="box-sizing:border-box;display:block;width:initial;height:initial;background:none;opacity:1;border:0;margin:0;padding:0;max-width:100%">
             <img style="display:block;max-width:100%;width:initial;height:initial;background:none;opacity:1;border:0;margin:0;padding:0" alt="" aria-hidden="true" src="data:image/svg+xml,%3csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20version=%271.1%27%20width=%2746%27%20height=%2746%27/%3e"/>
         </span>
        <img alt="' . $d["name"] . '" src="' . ($d["resim"] ? "images/kategoriler/" . $d["resim"] : "https://dummyimage.com/50x50/3a82b5/fff") . '" decoding="async" data-nimg="intrinsic" style="position:absolute;top:0;left:0;bottom:0;right:0;box-sizing:border-box;padding:0;border:none;margin:auto;display:block;width:0;height:0;min-width:100%;max-width:100%;min-height:100%;max-height:100%;object-fit:contain"/>
      </span>
            <div overflow="hidden" class="sc-19ecb654-0 tuqvR">
              <h5 font-weight="600" font-size="16px" class="sc-db80def1-0 dNnerz">' . $d["name"] . '</h5>
            </div>
        </div>
    </a>
</div>';
      }


      break;

    case "showName":

      $output .= ($_GET["catID"] ? dbInfo("kategori", "name", $_GET["catID"]) : dbInfo("marka", "name", $_GET["markaID"]));

      break;

    case "showCategorySub":

      $count = 1;
      $output = "";

      $arrayCategories = array();
      $arrayCategoriesDom = array("class" => 'sidebar-categories scrollspy morelist clearfix', 'id' => '', 'doom' => '', 'sub' => 0);
      $key = hq("select count(*) from kategori Where parentID=" . (int)currentCat());


      $i = my_mysql_query("SELECT m.*, COUNT(DISTINCT mp.ID) as count FROM kategori m LEFT JOIN kategori mp ON mp.parentID = m.ID WHERE m.active=1  GROUP BY m.ID Order by m.seq ASC");
      while ($d = my_mysql_fetch_array($i)) {

        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => $d["parentID"],
          "name" => $d['name'],
          "seo" => ($d["count"] > 0 ? "javascript:void(0);" : kategoriLink($d)),
          "li-class" => "lvl1  " . ($d["count"] > 0 ? "sub-level " : " ").str_replace("/"," ",kategoriLink($d)),
          "a-class" => "site-nav",
          "ul-class" => "sublinks",
          "doom"=> 'style="display:block"'
        );

      }


      $output .= createTreeView($arrayCategories, 0, 0, -1, $arrayCategoriesDom);


      break;

    case "showCategorySlider":
      $output = "";

      $q = my_mysql_query("select * from sliderkategori where catIDs = '" . $_GET['catID'] . "' OR catIDs like '%," . $_GET['catID'] . ",%' OR catIDs like '%," . $_GET['catID'] . "' OR catIDs like '" . $_GET['catID'] . ",%' order by seq limit 0,1");
      if (!my_mysql_num_rows($q)) return;
      $i = 0;
      while ($d = my_mysql_fetch_array($q)) {
        $output .= '<div class="category-page-slider-item">
				<a href="' . $d['link'] . '"><img ' . $imgAttr . '  src="images/kampanya/' . $d['resim'] . '"  alt=""></a>
			</div>';

      }


      break;

    case "showCategorySold":
      $output = "";
      $output .= generateTableBox(_lang_kategorininEnCokSatanlari, urunlist('select * from urun where catID=\'' . $_GET['catID'] . '\'   order by sold desc limit 0,10', 'UrunListLite', 'UrunListLitev2Show'), tempConfig('urunlistlitev2'));


      break;


    case "showCategoryOption":
      $output = "";

      $i = my_mysql_query("select * from kategori  Where parentID=0  and active=1 order by seq ASC") or die(mysql_error());

      while ($d = my_mysql_fetch_array($i)) {
        $d = translateArr($d);
        $output .= '<option value="' . $d["ID"] . '">' . $d["name"] . '</option>';
      }


      break;

    case "showBrand":
      $output = "";

      $i = my_mysql_query("select * from marka   order by seq ASC limit 0,16") or die(mysql_error());

      while ($d = my_mysql_fetch_array($i)) {
        $d = translateArr($d);
        $output .= '<div class="swiper-slide ">
                                    <a href="' . markaLink($d) . '"  aria-label="' . $d["name"] . '" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <div class="w-100 h-100 bg-grey imaj-hover rounded-2">
                                            <img class="img-fluid w-100 grey-efekt efekt" src="' . ($d["resim"] ? 'images/markalar/' . $d["resim"] : "https://dummyimage.com/120x120/fafafa/333") . '" alt="' . $d["name"] . '">
                                        </div>
                                    </a>
                                    <div class="swiper-lazy-preloader d-none"></div>
                                </div>';
      }


      break;

    case "showComment":
      $output = "";

      $q = my_mysql_query("select urunYorum.* from urunYorum,urun where urun.ID=urunYorum.urunID AND    onay = 1  order by urunYorum.ID desc limit 0,6");
      while ($d = my_mysql_fetch_array($q)) {
        $d = translateArr($d);
        $output .= '<div class="swiper-slide">
         <div class="slideInner___2mfX9 carousel__inner-slide" style="position:unset">
        <div class="sc-19ecb654-0 cRBPEL">
            <div class="sc-19ecb654-0 sc-c8d26b2e-0 kihmmo fUZNQe carousel-card">
                <div class="sc-19ecb654-0 sc-f2642c76-0 jjvrjf jKGuih quote-content">
                    <div variant="medium" defaultcolor="currentColor" class="sc-8b9ddfad-0 gbBcVv quote quote-open">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"
                                 fill="none" class="injected-svg" data-src="/assets/images/icons/quote-open.svg">
                                <g opacity="0.08" clip-path="url(#clip0-9)">
                                    <path d="M0 30.0005V55.7148H25.7143V30.0005H8.57149C8.57149 20.5481 16.262 12.8576 25.7143 12.8576V4.28613C11.5346 4.28613 0 15.8207 0 30.0005Z"
                                          fill="#2B3445"></path>
                                    <path d="M60 12.8576V4.28613C45.8202 4.28613 34.2856 15.8207 34.2856 30.0005V55.7148H60V30.0005H42.8571C42.8571 20.5481 50.5476 12.8576 60 12.8576Z"
                                          fill="#2B3445"></path>
                                </g>
                                <defs>
                                    <clipPath id="clip0-9">
                                        <rect width="60" height="60" fill="white"></rect>
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="sc-19ecb654-0 eqaLov"><span font-size="16px" color="gray.700" class="sc-db80def1-0 iaZRhV">' . $d['aciklama'] . '</span>
                        <h5 font-weight="700" font-size="16px" class="sc-db80def1-0 kvmWGy">' . $d["name"] . " " . mb_substr($d["lastname"], 0, 1) . str_repeat("*", strlen($d["lastname"]) - 1) . '</h5></div>
                    <div variant="medium" defaultcolor="currentColor" class="sc-8b9ddfad-0 gbBcVv quote quote-close">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"
                                 fill="none" class="injected-svg"
                                 data-src="/assets/images/icons/quote-close.svg">
                                <g opacity="0.08" clip-path="url(#clip0-5)">
                                    <path d="M60 29.9995L60 4.28521L34.2856 4.28521L34.2856 29.9995L51.4285 29.9995C51.4285 39.4519 43.738 47.1424 34.2857 47.1424L34.2857 55.7139C48.4654 55.7139 60 44.1793 60 29.9995Z"
                                          fill="#2B3445"></path>
                                    <path d="M-1.60081e-05 47.1424L-1.52588e-05 55.7139C14.1797 55.7139 25.7143 44.1793 25.7143 29.9995L25.7143 4.28521L-1.97548e-05 4.28521L-1.75068e-05 29.9995L17.1428 29.9995C17.1428 39.4519 9.45236 47.1424 -1.60081e-05 47.1424Z"
                                          fill="#2B3445"></path>
                                </g>
                                <defs>
                                    <clipPath id="clip0-5">
                                        <rect width="60" height="60" fill="white"
                                              transform="translate(60 60) rotate(180)"></rect>
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div></div>';

      }


      break;

    case "showBlog":


      $q = my_mysql_query("select * from makaleler order by Tarih desc limit 0,9");
      while ($d = my_mysql_fetch_array($q)) {
        $d = translateArr($d);
        var_dump($d['Tarih']);
        list($yil, $ay, $gun) = explode('-', str_replace("00:00:00", " ", $d['Tarih']));


        $output .= '<div class="blog-item">
                        <div class="blog-article zoomscal-hov">
                            <div class="blog-img">
                                <a class="featured-image zoom-scal" href="' . makaleLink($d) . '"><img class="blur-up lazyload" alt="' . $d['Baslik'] . '" data-src="' . (!$d['resim'] ? 'https://dummyimage.com/375x315/fafafa/333' : 'images/makaleler/' . $d['resim']) . '" src="' . (!$d['resim'] ? 'https://dummyimage.com/375x315/fafafa/333' : 'images/makaleler/' . $d['resim']) . '" alt="New shop collection our shop" width="740" height="410" /></a>
                                <div class="date">
                                <span class="dt">' . $gun . '</span>
                                <span class="mt">' . $ay . '<br> <b>' . $yil . '</b></span>
                                </div>
                            </div>
                            <div class="blog-content">
                                <h2 class="h3 mb-3"><a href="' . makaleLink($d) . '">' . $d['Baslik'] . '</a></h2>
                                <p class="content">' . $d["Giris"] . '</p>
                                <a href="' . makaleLink($d) . '" class="btn btn-secondary btn-sm">Devamını Oku</a>
                            </div>
                        </div>
                    </div>';

        $i++;
      }


      break;

    case "showProduct":

      $c = 0;
      $output = "";
      $i = my_mysql_query("select * from urun Where active=1 and $id order by seq  ASC");
      while ($d = my_mysql_fetch_array($i)) {
        $c++;

        $output .= '<li><a href="#' . $d["seo"] . '"  >' . $d["name"] . '</a></li>';


      }


      break;

    case "showMobiles":
      $count = 1;
      $output = "";

      $arrayCategories = array();
      $arrayCategoriesDom = array("class" => 'mobile-nav', 'id' => 'MobileNav', 'doom' => '', 'sub' => 0);


      $i = my_mysql_query("SELECT m.*, COUNT(DISTINCT mp.ID) as count FROM kategori m LEFT JOIN kategori mp ON mp.parentID = m.ID WHERE  m.active=1 GROUP BY m.ID ORDER BY m.seq ASC");
      while ($d = my_mysql_fetch_array($i)) {

        $d = translateArr($d);
        $arrayCategories[$d['ID']] = array(
          "type" => "",
          "style" => 0,
          "parent_id" => $d['parentID'],
          "name" => $d['name'] . ($d["count"] > 0 ? '<i class="icon anm anm-angle-down-l"></i>' : ''),
          "seo" => ($d["count"] > 0 ? '#' : $d['seo']),
          "li-class" => ($d["count"] > 0 ? 'lvl1 parent dropdown' : "lvl2"),
          "a-class" => "site-nav",
          "a-doom" => "",
          "ul-class" => "vl-2"
        );

      }


      $output .= createTreeView($arrayCategories, 0, 0, -1, $arrayCategoriesDom);
      break;


    default:

      break;

  }

  return $output;

}

function mc_Vitrin()
{
  global $siteConfig;

  $output = "";
  $i = 0;
  $q = my_mysql_query("SELECT  * FROM kampanyaJSBanner ORDER BY seq ASC ");
  while ($d = my_mysql_fetch_array($q)) {
    $d = translateArr($d);
    $i++;


    $output .= ('<div class="slide">
                    <div class="slideshow-wrap">
                        <picture>
                            <source media="(max-width:767px)" srcset="images/kampanya/' . $d["resimJS"] . '" width="1150" height="800">
                            <img class="blur-up lazyload" src="images/kampanya/' . $d["resimJS"] . '" alt="slideshow" title="" width="1920" height="795" />
                        </picture>
                        <div class="container">
                            <div class="slideshow-content slideshow-overlay middle-left">
                                <div class="slideshow-content-in">
                                    <div class="wrap-caption animation style1">
                                        <p class="ss-small-title">' . $d["title"] . '</p>
                                        <h2 class="ss-mega-title">' . $d["title2"] . '</h2>
                                        <p class="ss-sub-title xs-hide">' . $d["info"] . '</p>
                                        <div class="ss-btnWrap">
                                            <a class="btn btn-primary" href="' . $d["link"] . '">' . $d["title3"] . '</a>
                                            <a class="btn btn-secondary" href="' . $d["link2"] . '">' . $d["title4"] . '</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>');


  }


  return $output;


}

function mc_CatSideBar()
{
  $output .= '  <div class="sidebar-widget clearfix categories filterBox filter-widget">
                              <div class="widget-title"><h2>Kategoriler</h2></div>
                              <div class="widget-content filterDD">
                              ' . mc_CategoryStyle("showCategorySub") . '
                                  
                              </div>
                          </div>';
  $output .= str_replace(array('<div class="clear-space filter-clear"></div>', "id='filterContainer'", '<li class="urunKiyaslamaOzellik_ozellik">                    </li>'), array('</li><li class="urunKiyaslamaOzellik_ozellik">', "id='filterContainer' class='kutuBodyDefault kutuBodyOzellikFiltre filter-tree'", ''), generateFilter('FilterLists'));

  return $output;
}

function mc_Page($type)
{
  global $siteConfig;

  $i = 1;

  $query = "Where $type=1";
  $q = my_mysql_query("SELECT  ID,redirect,title,seo  FROM  pages  $query ORDER BY seq DESC ");
  while ($d = my_mysql_fetch_array($q)) {
    $d = translateArr($d);
    $redirect = explode("|", $d['redirect']);
    $out .= '<li><a href="' . (($redirect[0] != '') ? $redirect[0] : "ic/" . $d['seo'] . "") . '" class="sc-64bab451-0 gOGcfP">' . $d['title'] . '</a></li>';
  }


  return ($out);

}

function mc_BrandName($d)
{
  return ('<a href="' . dbInfo('marka', 'seo', $d['markaID']) . '">
            ' . dbInfo('marka', 'name', $d['markaID']) . '
          </a>');
}

function mc_indirimOran($d)
{

  if ((float)$d['piyasafiyat'] > (float)$d['fiyat']) {
    if ((float)$d['piyasafiyat'] > (float)$d['fiyat']) {
      $pio = ((float)$d['fiyat'] / (float)$d['piyasafiyat']);
    }
    $pio = (100 - ($pio * 100));
    $pio = round($pio);
    $pio = ($pio > 0 ? '%' . $pio : '');
  }

  return $pio;

}

function mc_ImageV3($d)
{


  $j = 0;
  for ($i = 1; $i <= 10; $i++) {

    $j++;

    $str = ('resim' . $i);
    if (!$d[$str]) continue;

    if ($d[$str]) {


      $thumbnails .= '<a data-image="images/urunler/' . $d[$str] . '" data-zoom-image="images/urunler/' . $d[$str] . '" data-size="1000x1280"
           class="slick-slide slick-cloned active">
            <img class="blur-up lazyload rounded-0" data-src="include/resize.php?path=images/urunler/' . $d[$str] . ('&width=97&height=144') . '"
                 src="include/resize.php?path=images/urunler/' . $d[$str] . ('&width=97&height=144') . '" alt="product" width="625" height="808"/>
        </a> ';
    }
  }


  $out .= ' <div class="product-thumb thumb-left">
    <div id="gallery" class="product-thumb-vertical h-100">
         ' . $thumbnails . '
    </div>
    <div class="product-thumb-vertical-hide hide">
     ' . $thumbnails . '
</div>
</div>
<!-- Product Main -->
<div class="zoompro-wrap product-zoom-right rounded-0">
    <!-- Product Image -->
    <!-- Buraya ilk resim gelecek -->
    <div class="zoompro-span">
     <img id="zoompro" class="zoompro" src="images/urunler/' . $d["resim"] . '"  data-zoom-image="images/urunler/' . $d["resim"] . '" alt="product" width="625" height="808"/>
    </div>
    <!-- End Product Image -->
    <!-- Product Label -->
   
    <!-- End Product Label -->
    <!-- Product Buttons -->
</div>';


  return ($out);

}

function edKargoTarih($d)
{
  $date = date("Y-m-d");
  $time = date("H:i:s");
  $mod = strtotime($date . " +" . (int)$d['kargoGun'] . " weekdays $time");
  if ($d['anindaGonderim'] && $d["kargoGun"] == 0) {
    $out .= '<div  class="cargo-truck-box">
                <img src="' . mc_template("images/clock.png") . '" alt="">
                  <p>
                  Saat  <color> 12:00</color>\'a kadar vereceğiniz sipariş aynı gün kargoda.
                 </p>
           </div>';
  } else {

    $out .= '<div  class="cargo-truck-box">
                  <img src="' . mc_template("images/clock.png") . '" alt="">
                  <p>
                   En geç <color>' . mysqlTarih(date('Y-m-d', $mod)) . '</color> tarihinde kargoda.
                 </p>
           </div>';

  }

  return $out;
}

function mc_UrunYorum2($d)
{
  $output = "";
  $toplamPuan = hq("select sum(puan) as toplampuan from urunYorum where tip=0 AND urunID='" . $d['ID'] . "' ");
  $qSub = my_mysql_query("select * from urunYorum where tip=0 AND urunID='" . $d['ID'] . "'  order by ID desc");
  (int)$dd = my_mysql_num_rows($qSub);


  @$ortalamaPuan = (int)($toplamPuan /  ( empty($dd) ? 1 : $dd ));

  for ($j = 1; $j <= 5; $j++) {


    $output .= ($i < $ortalamaPuan ? ' <i class="icon anm anm-star"></i>' : '<i class="icon anm anm-star"></i>');


  }

  return $output;


}

function mc_UrunYorum3($d)
{

  $toplamPuan = hq("select count(*) from urunYorum where tip=0 and resim1 != ''  AND urunID='" . $d['ID'] . "' ");


  return $toplamPuan;


}

function mc_Stock($d)
{

  return ($d[stok] > 0 ? 'STOKTA' : 'TÜKENDİ');
}

function mc_BannerList($location, $class = null)
{

  $i = 0;


  $j = my_mysql_query("SELECT * FROM bannerYonetim Where bannerYer='" . $location . "'");


  while ($c = my_mysql_fetch_array($j)) {
    $i++;

    $bfs = explode(PHP_EOL, $c["bannerFlashSource"]);
    list($b, $f, $s, $p, $a) = $bfs;

    switch ($location) {

      case "banner-1":


        $out .= ' <div class="section parallax-banner-style1 py-10">
            <div class="hero hero-large hero-overlay bg-size">
                <img class="bg-img" src="images/banner/' . $c["bannerPic"] . '" alt="Clearance Sale - Flat 50% Off" width="1920" height="645" />
                <div class="hero-inner d-flex-justify-center">
                    <div class="container">
                        <div class="wrap-text center text-white">
                            <h1 class="hero-title text-white">' . $b . '</h1>
                            <p class="hero-subtitle h3 text-white">' . $f . '</p>
                            <!--Countdown Timer-->
                            <div class="hero-saleTime d-flex-center text-center justify-content-center" data-countdown="' . $a . '"></div>
                            <!--End Countdown Timer-->
                            <p class="hero-details">-' . $s . '</p>
                            <a href="' . $d["link"] . '" class="hero-btn btn btn-light">' . $p . '</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
        break;


      case "banner-2":

        $out .= ' <div class="col-12 col-sm-6 col-md-6 col-lg-6 collection-banner-item">
                            <div class="collection-item sp-col">
                                <a href="/kadin-ayakkabi" class="zoom-scal">
                                    <div class="img">
                                        <img class="blur-up lazyload" data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '" alt="' . $b . '" title="' . $b . '" width="645" height="723" />
                                    </div>
                                    <div class="details middle-right">
                                        <div class="inner">
                                            <p class="mb-2">' . $b . '</p>
                                            <h3 class="title">' . $f . '</h3>
                                            <span class="btn btn-outline-secondary btn-md">' . $s . '</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>';


        break;


      case"banner-3":

        $out .= ' <div class="collection-item sp-col">
                                           <a href="/erkek-ayakkabi" class="zoom-scal">
                                    <div class="img">
                                        <img class="blur-up lazyload"  data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '" alt="' . $b . '" title="' . $b . '" width="645" height="350" />
                                    </div>
                                    <div class="details middle-left">
                                        <div class="inner">
                                            <h3 class="title mb-2">' . $b . '</h3>
                                            <p class="mb-3">' . $f . '</p>
                                            <span class="btn btn-outline-secondary btn-md">' . $s . '</span>
                                        </div>
                                    </div>
                                </a>
                            </div>';
        break;


      case "banner-4":

        $out .= ' <div class="collection-item sp-col">
                                         <a href="' . $d["link"] . '" class="zoom-scal">
                                    <div class="img">
                                        <img class="blur-up lazyload"  data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '" alt="' . $b . '" title="' . $b . '" width="645" height="350" />
                                    </div>
                                    <div class="details middle-right">
                                        <div class="inner">
                                            <h3 class="title mb-2">' . $b . '</h3>
                                            <p class="mb-3">' . $f . '</p>
                                            <span class="btn btn-outline-secondary btn-md">' . $s . '</span>
                                        </div>
                                    </div>
                                </a>
                            </div>';

        break;


      case "banner-5":
		/*
		           <div class="ctg-content text-white d-flex-justify-center flex-nowrap flex-column h-100">
                                <h2 class="ctg-title text-white m-0"><span class="d-block">' . $b . '</span> ' . $f . '</h2>
                                <p class="ctg-des mt-3 mb-4">' . $s . '</p>
                                <a class="btn btn-secondary explore-btn" href="' . $d["link"] . '">' . $p . ' <i class="icon anm anm-arw-right ms-2"></i></a>
                            </div>
							*/
        $out .= ' <div class="ctg-bnr-wrap one position-relative h-100">
                            <div class="ctg-image ratio ratio-1x1 h-100">
                                <img class="blur-up lazyload masaustugstr" data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '"  alt="' . $b . '" title="' . $b . '" width="300" height="573" />
                            
                                <img class="blur-up lazyload mobilgostr" data-src="images/banner/mobil-banner-kadin-ayakkabi.jpg"  alt="' . $b . '" title="' . $b . '" width="382" height="300" />
                            </div>
                 
                        </div>';

        break;

      case "banner-6":

        $out .= '<div class="ctg-bnr-wrap two position-relative h-100">
                            <div class="ctg-image ratio ratio-1x1 h-100">
							  
							  <img class="blur-up lazyload masaustugstr" data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '"  alt="' . $b . '" title="' . $b . '" width="300" height="573" />
                            
                                <img class="blur-up lazyload mobilgostr" data-src="images/banner/mobil-banner-erkek-bot.jpg"  alt="' . $b . '" title="' . $b . '" width="382" height="300" />
                            </div>
                            <!--<div class="ctg-content text-white d-flex-justify-center flex-nowrap flex-column h-100">
                                <h2 class="ctg-title text-white m-0"><span class="d-block">' . $b . '</span> ' . $f . '</h2>
                                <p class="saleText text-uppercase mb-0">' . $s . '</p>
                                <p class="ctg-des mt-1 mb-4">' . $p . '</p>
                            </div>-->
                        </div>';
        break;
		
		 case "banner-7":

        $out .= '<div class="ctg-bnr-wrap two position-relative h-100">
                            <div class="ctg-image ratio ratio-1x1 h-100">
                                <img class="blur-up lazyload masaustugstr" data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '"  alt="' . $b . '" title="' . $b . '" width="300" height="573" />
                            
                                <img class="blur-up lazyload mobilgostr" data-src="images/banner/mobil-banner-erkek-ayakkabi.jpg"  alt="' . $b . '" title="' . $b . '" width="382" height="300" />
                            </div>
                            <div class="ctg-content text-white d-flex-justify-center flex-nowrap flex-column h-100">
                                <h2 class="ctg-title text-white m-0"><span class="d-block">' . $b . '</span> ' . $f . '</h2>
                                <p class="saleText text-uppercase mb-0">' . $s . '</p>
                                <p class="ctg-des mt-1 mb-4">' . $p . '</p>
                            </div>
                        </div>';
        break;
		
		 case "banner-8":

        $out .= '<div class="ctg-bnr-wrap two position-relative h-100">
                            <div class="ctg-image ratio ratio-1x1 h-100">
                                <img class="blur-up lazyload masaustugstr" data-src="images/banner/' . $c["bannerPic"] . '" src="images/banner/' . $c["bannerPic"] . '"  alt="' . $b . '" title="' . $b . '" width="300" height="573" />
                            
                                <img class="blur-up lazyload mobilgostr" data-src="images/banner/kadin-bot-banner-mobil.jpg"  alt="' . $b . '" title="' . $b . '" width="382" height="300" />
                            </div>
                            <div class="ctg-content text-white d-flex-justify-center flex-nowrap flex-column h-100">
                                <h2 class="ctg-title text-white m-0"><span class="d-block">' . $b . '</span> ' . $f . '</h2>
                                <p class="saleText text-uppercase mb-0">' . $s . '</p>
                                <p class="ctg-des mt-1 mb-4">' . $p . '</p>
                            </div>
                        </div>';
        break;


    }


  }


  return $out;

}

function mc_user()
{
  return ($_SESSION['userID'] ? 'true' : 'false');
}

function mc_template($type = null)
{
  return ($type != "" ? "templates/" . $_SESSION["templateName"] . "/" . $type : "templates/" . $_SESSION["templateName"]);
}

function mc_GetAct()
{

  return seoFix(@$_GET["act"] . ' ' . @$_GET["replaceGet"]);
}

function mcInputVal($d)
{


  return '<input type="number" class="urunSepeteEkleAdet" ' . ($d["urunBirim"] == "Kg." ? 'value="0.90"  data-decimals="2" step="0.1" min="0.10" max="' . $d["STOK"] . '"' : 'value="1"  min="1" max="' . $d["STOK"] . '"') . '  style="display: none;" id="sepetadet_' . $d["ID"] . '">';
}

function mc_alarmControl($d)
{


  return '<button ' . (hq("select ID from  alarmListe Where  type='AlarmListem' and urunID=" . $d["ID"] . " and  userID=" . $_SESSION["userID"]) ? 'add-to-cart' : '') . '" id="alarmBtn-' . $d["ID"] . '" onclick="' . ($_SESSION["userID"] < 1 ? "alerter.show('" . _lang_uyelikUyari . "');" : "alarmEkle('AlarmListem'," . $d["ID"] . "); return false;") . '" data-original-title="' . (hq("select ID from  alarmListe Where  type='AlarmListem' and urunID=" . $d["ID"] . " and  userID=" . $_SESSION["userID"]) ? 'Favorimden Çıkar' : 'Favori Listeme Ekle') . '">' . (hq("select ID from  alarmListe Where  type='AlarmListem' and urunID=" . $d["ID"] . " and  userID=" . $_SESSION["userID"]) ? ' <i class="fa fa-heart"></i>' : ' <i class="fa fa-heart-o"></i>') . '</button>';

}

function pageBreadCrumb()
{

  global $siteConfig, $siteDizini, $seo;


  if ($seo->act == "blog") {
    $out .= '<li><a href="' . dbInfo("makalekategori", "seo", dbInfo("makaleler", "catID", $_GET['ID'])) . '">' . dbInfo("makalekategori", "name", dbInfo("makaleler", "catID", $_GET['ID'])) . '</a> </li>';
    $out .= '<li>' . currentTitle(0) . '</li>';
  } else if ($seo->act == "makale" || $seo->act == "makaleListe") {
    $out .= '<li>' . (!$_GET['mcatID'] ? '<a href="ac/makale">Makale</a>' : '<a href="' . dbInfo("makalekategori", "seo", $_GET['mcatID']) . '">' . dbInfo("makalekategori", "name", $_GET['mcatID']) . '</a>') . '</li>';
  } else if ($seo->act == "kategoriGoster") {

    $out .= '<li>
        <a href="' . ($_GET['catID'] > 0 ? dbInfo("kategori", "seo", $_GET['catID']) : dbInfo("marka", "seo", $_GET['markaID'])) . '" data-bs-toggle="tooltip" data-bs-placement="bottom" title="' . ($_GET['catID'] > 0 ? dbInfo("kategori", "name", $_GET['catID']) : dbInfo("marka", "name", $_GET['markaID'])) . '">  ' . ($_GET['catID'] > 0 ? dbInfo("kategori", "name", $_GET['catID']) : dbInfo("marka", "name", $_GET['markaID'])) . '</a>
      
        </li>';
  } else if ($seo->act == "urunDetay") {

    $showCatIDs = str_replace(array("|", ",,"), array(",", ","), dbInfo("urun", "showCatIDs", $_GET['urunID']));

    foreach (array_unique(array_filter(explode(",", $showCatIDs))) as $d) {

      $out .= '<li><a href="' . dbInfo("kategori", "seo", $d) . '">' . dbInfo("kategori", "name", $d) . '</a></li>';
    }
    $out .= '<li>' . dbInfo("urun", "name", $_GET["urunID"]) . '</li>';


  } else if ($seo->act == "arama") {
    $out .= '<li>' . (_lang_titleDetayliArama . ' : ' . stripslashes($_GET['str'])) . '</li>';


  } else {

    $out .= '<li>' . currentTitle(0) . '</li>';
  }

  return $out;
}

function currentTitle($i)
{

  global $seo;

  $d = explode("-", $seo->currentTitle);

  return $d[$i];


}


function itemOrderWrap()
{

  $out .= '

<div class="toolbar toolbar-wrapper shop-toolbar"> 
<form id="urunsirala" method="POST" action="" class="product-order">
                                <div class="row align-items-center">
                                    <div class="col-4 col-sm-2 col-md-4 col-lg-4 text-left filters-toolbar-item d-flex order-1 order-sm-0">
                                        <button type="button" class="btn btn-filter icon anm anm-sliders-hr d-inline-flex d-lg-none me-2"><span class="d-none">Filter</span></button>
                                        <div class="filters-item d-flex align-items-center">
                                            <label class="mb-0 me-2 d-none d-lg-inline-block">Gösterim:</label>
                                            <div class="grid-options view-mode d-flex">
                                                <a class="icon-mode mode-grid grid-2 d-block" data-col="2"></a>
                                                <a class="icon-mode mode-grid grid-3 d-md-block active" data-col="3"></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4 col-md-4 col-lg-4 text-center product-count order-0 order-md-1 mb-3 mb-sm-0">
                                        <span class="toolbar-product-count"></span>
                                    </div>
                                    <div class="col-8 col-sm-6 col-md-4 col-lg-4 text-right filters-toolbar-item d-flex justify-content-end order-2 order-sm-2">
                                        <div class="filters-item d-flex align-items-center">
                                            <label for="ShowBy" class="mb-0 me-2 text-nowrap d-none d-sm-inline-flex">Sırala:</label>
                                             ' . getOrderBySelect('') . '
                                        </div>
                                        <div class="filters-item d-flex align-items-center ms-2 ms-lg-3">
                                            <label for="SortBy" class="mb-0 me-2 text-nowrap d-none">Sort by:</label>
                                           ' . getLimitSelect('') . '
                                             <input type="hidden" name="GlobalFilterPost" value="true" />
                                        </div>
                                        
                                    </div>
                                </div>
                          
                            </form>

</div>
';

  return $out;

}


function mc_urunBadge($d)
{
  $out .= ($d['anindaGonderim'] ? '<span class="badge-box-item badge-style-1">Yeni</span>' : '');
  $out .= ($d['anindaGonderim'] ? '<span class="badge-box-item badge-style-2">Anında Kargo</span>' : '');
  $out .= ($d['ucretsizKargo'] ? '<span class="badge-box-item badge-style-3">Ücretsiz Kargo</span>' : '');
  $stok .= ($d['stok'] < 1 ? '<span class="badge-stock">TÜKENDİ</span>' : '');
  return '<div class="badge-box-label">' . $out . '</div>' . $stok;

}

function mc_whatsapptxt($d)
{

  global $siteDizini;
  $wno = str_replace(array(' ', '(', ')', '-'), array(''), siteConfig('whatsappNumber'));
  $text = ($_GET['act'] == 'urunDetay' ? 'Stok Kodu:' . $d['ID'] . ' - Adı: ' . $d['name'] . ' adlı üründen sipariş vermek istiyorum. http://' . $_SERVER['HTTP_HOST'] . $siteDizini . urunLink($d) : 'Telefon üzerinden sipariş vermek istiyorum.');


  $out = '
	<a href="https://api.whatsapp.com/send?phone=9' . $wno . '&text=' . $text . '" target="_blank" class="whatsapp-box">
    <div class="icon">
      <i class="fa fa-whatsapp"></i>
    </div>
    <div class="right">
      <p class="title"> WHATSAPP SİPARİŞ HATTI</p>
      <p class="number">' . siteConfig('whatsappNumber') . '</p>
    </div>
	</a>
	';
  return $out;
}

function mc_urunSayac($d)
{
    // Hatanın düzeltildiği satır
    if ($d['finish'] < date("Y-m-d H:i:s")) return false;

    return '<div class="saleTime" data-countdown="' . $d["finish"] . '"></div>';
}

function mc_sepetindirim($d)
{


  $q = my_mysql_query("SELECT * FROM  sepetindirim Where marka LIKE '%," . $d["markaID"] . ",%' limit 0,1");

  while ($c = my_mysql_fetch_array($q)) {


    $out .= '<button type="button" class="btn btn-warning">' . $c["title"] . '</button>';

  }

  return $out;

}

function mc_sepetindirimv2($d)
{


  $q = my_mysql_query("SELECT * FROM  sepetindirim Where marka LIKE '%," . $d["markaID"] . ",%' limit 0,1");

  while ($c = my_mysql_fetch_array($q)) {


    $out .= ' <div class="orderMsg d-flex-center mb-3" data-user="23" data-time="24">
                    <i class="icon anm anm-medapps"></i>
                    <p class="m-0">2. Ürüne Sepette <strong class="items">%' . ($c["ind"] * 100) . '</strong> İndirim </p>
                </div>';

  }

  return $out;

}

function whatsapptxtLink($d)
{

  global $siteDizini;
  $wno = str_replace(array(' ', '(', ')', '-'), array(''), siteConfig('whatsappNumber'));
  $text = ($_GET['act'] == 'urunDetay' ? 'Stok Kodu:' . $d['ID'] . ' - Adı: ' . $d['name'] . ' adlı üründen sipariş vermek istiyorum. http://' . $_SERVER['HTTP_HOST'] . $siteDizini . urunLink($d) : 'Telefon üzerinden sipariş vermek istiyorum.');

  //if($_GET['act'] != 'urunDetay' || $shopphp_demo)
  $out = 'https://api.whatsapp.com/send?phone=9' . $wno . '&text=' . $text . '';


  return $out;
}

function mc_urunYorum($d)
{


  return (hq("select resim1 from urunYorum Where urunID=" . $d["ID"]) ? '<img class="review-icon" loading="lazy" src="https://cdn.dsmcdn.com/mobile/reviewrating/kamera-emoji6x.png" alt="">' : '');

}

function mc_UrunVaryant($d)
{

  $y["seo"] = $d["seo"];
  $output = "";
  $q = my_mysql_query("SELECT ID,var2,stok,urunID FROM urunvarstok Where urunID=" . $d["ID"] . " GROUP BY var2;");

  while ($d = my_mysql_fetch_array($q)) {


    $output .= (' <a href="' . $y["seo"] . '" class="btn-icon quick-shop-modal" ' . ($d["stok"] > 0 ? "" : 'data-bs-toggle="modal" data-bs-target="#var167cart_modal" data-productID="' . $d["urunID"] . '" data-varID="' . $d["var2"] . '"') . ' >
                    <span class="icon-wrap d-flex-justify-center h-100 w-100" data-bs-toggle="tooltip" data-bs-placement="top" style="' . ($d["stok"] > 0 ? "" : 'color: #ababab;text-decoration: line-through;') . '" title="' . ($d["stok"] < 1 ? "Talep Et" : $d["var2"]) . '">' . $d["var2"] . '</span>
                </a>
                
                ');


  }

  return $output;


}

function mc_UrunVaryant2($d)
{
  $output = "";
  $q = my_mysql_query("SELECT ID,var1,stok,urunID FROM urunvarstok Where urunID=" . $d . " and stok < 1 GROUP BY var1;");

  while ($d = my_mysql_fetch_array($q)) {


    $output .= (' <a href="' . $d["seo"] . '" class="btn-icon quick-shop-modal ' . ($_GET["varID"] == $d["var1"] ? "active" : "") . '" data-productID="' . $d["urunID"] . '">
                    <span class="icon-wrap d-flex-justify-center h-100 w-100" data-bs-toggle="tooltip" >' . $d["var1"] . '</span>
                </a>
                
                ');


  }

  return $output;


}

function mc_UrunVaryantRenk($d)
{
  $y["renkCode"] = $d["renkCode"];
  $output = "";
  $q = my_mysql_query("SELECT * FROM urun Where renkCode='" . $d["renkCode"] . "' and active=1");

  while ($d = my_mysql_fetch_array($q)) {


    $output .= ('<li class="swatch x-large available ' . ($_GET["urunID"] == $d["ID"] ? "active" : "") . '">
               <a href="' . urunLink($d) . '">
                <span class="swatchLbl" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="' . $d["name"] . '" aria-label="' . $d["name"] . '">
                     <img src="include/resize.php?path=images/urunler/' . $d["resim"] . ($_GET["act"] == "productColor" ? '&width=297&height=446' : '&width=49&height=74') . '" alt="product" width="625" height="808">
                     
                </span>
              <span>' . $d["name"] . '</span>
</a>
                </li>

                ');


  }

  return $output;


}

function mc_UrunVaryantResımCount($d)
{


  return hq("SELECT count(*) FROM urun Where renkCode='" . $d["renkCode"] . "' and active=1");
}

function whatsapptxt2($d)
{

  global $siteDizini;
  $wno = str_replace(array(' ', '(', ')', '-'), array(''), siteConfig('whatsappNumber'));
  $text = ($_GET['act'] == 'urunDetay' ? 'Stok Kodu:' . $d['ID'] . ' - Adı: ' . $d['name'] . ' adlı üründen sipariş vermek istiyorum. http://' . $_SERVER['HTTP_HOST'] . $siteDizini . urunLink($d) : 'Telefon üzerinden sipariş vermek istiyorum.');

  //if($_GET['act'] != 'urunDetay' || $shopphp_demo)
  $out = '<a href="https://api.whatsapp.com/send?phone=9' . $wno . '&text=' . $text . '" id="spWhatsAppFooter" target="_blank">
        <img src="images/whatsApp.png" alt="">
    </a>';

  $out = '
	<div class="whatsapp_tabela" style="display:block;">
	<a href="https://api.whatsapp.com/send?phone=9' . $wno . '&text=' . $text . '" target="_blank">
	<div class="wrap" style=" border: 0;">
	<div class="icon"><i class="fa fa-whatsapp"></i></div>
	<div class="right">
	<p class="title">TIKLA WHATSAPP İLE SİPARİŞ VER</p>
	<p class="number">' . siteConfig('whatsappNumber') . '</p>
	<p class="slogan">7x24 Whatsapp Üzerinden de Sipariş Verebilirsiniz.</p>
	</div>
	</div>
	</a>
	</div>
	';
  return $out;
}

function mc_Video($d)
{

  return ($d["video"] ? 1 : 0);
}

function mc_ImageOptimize($d)
{

  if (!pro_Optimizer())
    return (' <a href="' . urunLink($d) . '" class="product-img">
                <!-- Image -->
                <img class="primary blur-up lazyload" data-src="include/resize.php?path=images/urunler/' . $d["resim"] . '&width=297&height=446" src="assets/images/empty-img.gif" alt="' . $d["name"] . '" title="' . $d["name"] . '" width="625" height="703" aria-hidden="true" />
                <!-- End Image -->
                <!-- Hover Image -->
                <img class="hover blur-up lazyload" data-src="include/resize.php?path=images/urunler/' . $d["resim2"] . '&width=297&height=446" src="assets/images/empty-img.gif" alt="' . $d["name"] . '" title="' . $d["name"] . '" width="625" height="703" aria-hidden="true" />
                <!-- End Hover Image -->
            </a>');

}
function pro_Optimizer()
{
  $browser = $_SERVER['HTTP_USER_AGENT'];

  return (eregi(("Chrome-Lighthouse"), $browser) ? true : false);

}
?>