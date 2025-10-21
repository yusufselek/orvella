<?php

function myKategoriLink($catID, $name = '', $urunSeoName = '', $namePath = '', $page = 1, $addFilter = true)
{
 
  global $siteDizini;
  $setSEOFilter = $addURL = '';
  if ($catID != currentCat()) $addFilter = false;
  if (is_array($catID)) 
  {
    $catID = translateArr($catID);
    $name = $catID['name'];
    $urunSeoName = $catID['seo'];
    $namePath = ($catID['$namePath']);
    $catID = $catID['ID'];
  }
  $namePath = hq("select namePath from kategori where ID='$catID'");
  $na =explode('/', $namePath);
  $p = array();
  foreach($na as $n)
  {
    $p[] = hq("select seo from kategori where name='$n'");
  }
  return implode('/', $p);
}
function myKategoriLink_x($catID, $name = '', $urunSeoName = '', $namePath = '', $page = 1, $addFilter = true)
{

  global $siteDizini;
  $setSEOFilter = $addURL = '';
  if ($catID != currentCat()) $addFilter = false;
  if (is_array($catID)) {
    $catID = translateArr($catID);
    if ($catID['URL'])
      return 'kategori/'.$catID['URL'];
    $name = $catID['name'];
    $urunSeoName = $catID['seo'];
    $namePath = seoURLFix($catID['$namePath']);
    $catID = $catID['ID'];
  }
  return $namePath;
  if (!$name) {
    $name = dbinfo('kategori', 'name', $catID);
  }
  if (!$urunSeoName) {
    $urunSeoName = dbinfo('kategori', 'seo', $catID);
    if (!$urunSeoName) {
      $urunSeoName = seoFix($name);
      my_mysql_query("update kategori set seo = '" . $urunSeoName . "' where seo='' AND ID='$catID' limit 1");
    }
  }
  if ($addFilter && $catID == currentCat()) {
    $setSEOFilter = '';
    foreach ($_SESSION['filterArray'] as $k => $v) {
      $k = (trim($k));
      $v = trim(implode(',', $v));
      $setSEOFilter .= ($setSEOFilter ? '__' : '') . ($k) . '_' . $v;
    }
  } else if ($catID == currentCat()) {
    foreach ($_SESSION['filterArray'] as $k => $v) {
      $k = (trim($k));
      $v = trim(implode(',', $v));
      if ($k == _lang_markalar) {
        $setSEOFilter .= ($setSEOFilter ? '__' : '') . ($k) . '_' . $v;
      }
    }
  }
  $addArray = array();
  $setOrderBy = str_replace(array('urun.seq desc,urun.ID desc', ' desc', ' asc'), array('', '-1', ''), $_GET['orderBy']);
  if (isset($_GET['cat-limit']))
    cleancache();
  switch ((int)siteConfig('seoURL')) {
    case '0':
      if ($setSEOFilter) {
        $addArray[] = 'flt=' . $setSEOFilter;
      }
      if ($addFilter && $setOrderBy)
        $addArray[] = $setOrderBy;
      if ($addFilter && $_GET['cat-limit'])
        $addArray[] = 'cat-limit=' . (int)$_GET['cat-limit'];
      if ($page > 1 || $page == '{{number}}') {
        $out = 'page.php?act=kategoriGoster&catID=' . $catID . '&name=' . $urunSeoName . '&page=' . $page . (sizeof($addArray) ? '&' . implode('&', $addArray) : '');
      } else {
        $out = 'page.php?act=kategoriGoster&catID=' . $catID . '&name=' . $urunSeoName . (sizeof($addArray) ? '&' . implode('&', $addArray) : '');
      }
      break;
    case '1':
      if ($setSEOFilter) {
        $addArray[] = 'flt=' . $setSEOFilter;
      }
      if ($addFilter && $setOrderBy)
        $addArray[] = 'orderBy=' . $setOrderBy;
      if ($addFilter && $_GET['cat-limit'])
        $addArray[] = 'cat-limit=' . (int)$_GET['cat-limit'];
      if ($page > 1 || $page == '{{number}}') {
        $out = $urunSeoName . '-p' . $page . '-kat' . $catID . '.html' . (sizeof($addArray) ? '?' . implode('&', $addArray) : '');
      } else {
        $out = $urunSeoName . '-kat' . $catID . '.html' . (sizeof($addArray) ? '?' . implode('&', $addArray) : '');
      }
      break;
    case '2':
      if ($setSEOFilter) {
        $addArray[] = 'flt=' . $setSEOFilter;
      }
      if ($addFilter && $setOrderBy)
        $addArray[] = 'orderBy=' . $setOrderBy;
      if ($addFilter && $_GET['cat-limit'])
        $addArray[] = 'cat-limit=' . (int)$_GET['cat-limit'];
      $out = 'c' . $catID . '/' . $page . '/' . (($namePath) ? $namePath : seoURLFix(dbinfo('kategori', 'namePath', $catID))) . '.html' . (sizeof($addArray) ? '?' . implode('&', $addArray) : '');
      break;
    case '3':
      if ($page && (int) $page != 1) {
        $addURL .= '/' . $page;
      }
      if ($setSEOFilter) {
        $addArray[] = 'flt=' . $setSEOFilter;
      }
      if ($addFilter && $setOrderBy)
        $addArray[] = 'orderBy=' . $setOrderBy;
      if ($addFilter && $_GET['cat-limit'])
        $addArray[] = 'cat-limit=' . (int)$_GET['cat-limit'];
      $out = $urunSeoName . $addURL . (is_array($addArray) && sizeof($addArray) ? '?' . implode('&', $addArray) : '');
      break;
  }
  $out = $siteDizini . $out;


  return generateLink($out);
}

function myUrunLink($urunID, $name = '', $urunSeoName = '', $namePath = '')
{

  global $langPrefix;
  if (!$urunID && !is_array($urunID)) {
    return '#';
  }
  if (isset($urunID['name'])) {
    $name = $urunID['name'];
    $urunSeoName = $urunID['seo' . $langPrefix];
    if (siteConfig('seoURL') == '2') {
      $namePath = seoURLFix($urunID['namePathSEO']);
    }
    $catID = $urunID['catID'];
    $urunURL = $urunID['customURL'];
    $urunID = $urunID['ID'];
  }
  if ($urunURL) {
    return 'urun'.generateLink($urunURL);
  }
  if (!$urunSeoName) {
    $urunSeoName = hq("select seo from urun where ID='" . $urunID . "'");
    // echo "seo link $urunID 1 cagrildi.";
    if (!$urunSeoName) {
      if (!$name) {
        $name = hq("select name from urun where ID='" . $urunID . "'");
      }
      $urunSeoName = seoFix($name);
      my_mysql_query("update urun set seo = '$urunSeoName' where seo='' AND ID='$urunID' limit 1");
      //echo "link $urunID 1 cagrildi.";
    }
  }
  switch (siteConfig('seoURL')) {

    case '1':
      $out = $urunSeoName . '-urun' . $urunID . '.html';
      break;
    case '2':
      if (!$namePath) {
        if (!$catID) {
          $catID = hq("select catID from urun where ID='$urunID' limit 0,1");
        }
        $namePath = str_replace(' ', '-', hq("select kategori.seo from kategori where ID='$catID' limit 0,1"));
        // echo "namepath $urunID 1 cagrildi.";
      }
      $out = 'u' . $urunID . '/' . $namePath . '/' . $urunSeoName . '.html';
      break;
    case '3':
      $out = $urunSeoName;

      if(!$namePath)
      {
      if(!$catID)
      $catID=hq("select catID from urun where ID='$urunID' limit 0,1");
      $namePath = str_replace(' ','-',hq("select kategori.seo from kategori where ID='$catID' limit 0,1"));
      // echo "catID $urunID 1 cagrildi.<br />";
      }
      $out = $namePath.'/'.$urunSeoName;

      break;
    default:
      $out = 'page.php?act=urunDetay&amp;urunID=' . $urunID . '&name=' . $urunSeoName;
      break;
  }
  return generateLink($out);
}


function showItemCommentsV2($d)
{

  $out .='<div class="row">';
  if (siteConfig('facebookYorum')) {
    return facebookYorum();
  }
  if ($_POST['data_puan'] && ($_SESSION['userID'])) {
    $out = insertYorum($d["ID"]);
    if ($_GET['getOnlyResponse']) {
      exit($out);
    }
  }
  $qo = 'AND onay=1';
  $toplamPuan = hq("select sum(puan) as toplampuan from urunYorum where tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc");
  $toplamPuan2 = hq("select  count(*)  from urunYorum where tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc");
  $q = my_mysql_query("select * from urunYorum where tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc");

  $toplamRow = my_mysql_num_rows($q);
  if ($toplamPuan && $toplamRow)
    $ortalamaPuan = (int) ($toplamPuan / $toplamRow);
  else
    $ortalamaPuan = 0;
  {

    if($_SESSION["userID"] < 1){
      $out.='<div class="orderMsg d-flex-center mb-3" data-user="23" data-time="24">
                                                <i class="icon anm anm-medapps"></i>
                                                <p class="m-0" style="margin-left:5px !important">Yorum yapabilmeniz için <a href="ac/login"><strong>üye girişi</strong> </a> yapmalısınız.</p>
                                            </div>';
    }



    if(!hq("select ID from siparis where userID=".$_SESSION['userID'])){
      $out.='<div class="orderMsg d-flex-center mb-3" data-user="23" data-time="24">
                                                <i class="icon anm anm-medapps"></i>
                                                <p class="m-0" style="margin-left:5px !important">Yorum yapabilmeniz için <strong>ürün sipariş vermeniz</strong> gerekmektedir.</p>
                                            </div>';

    }



    $out .='<div class="col-sm-12">';

    $out.=' <div class="ratings-main">
                                            <div class="avg-rating d-flex-center mb-3">
                                                <h4 class="avg-mark">'.$ortalamaPuan.'</h4>
                                                <div class="avg-content ms-3">
                                                    <p class="text-rating">Ortalama puanı</p>
                                                    <div class="ratings-full product-review">
                                                        <a class="reviewLink d-flex-center" href="'.$d["seo"].'#reviews">
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star-o"></i>
                                                        <span class="caption ms-2">'.$toplamPuan2.' Yorum yapıldı</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="ratings-list">
                                                <div class="ratings-container d-flex align-items-center mt-1">
                                                    <div class="ratings-full product-review m-0">
                                                        <a class="reviewLink d-flex align-items-center" href="#reviews">
                                                        <i class="icon anm anm-star"></i><i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        </a>
                                                    </div>
                                                    <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="99" aria-valuemin="0" aria-valuemax="100" style="width:100%;"></div></div>
                                                    <div class="progress-value">'.hq("select count(*) as toplampuan from urunYorum where puan=5 and tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc").'</div>
                                                </div>
                                                <div class="ratings-container d-flex align-items-center mt-1">
                                                    <div class="ratings-full product-review m-0">
                                                        <a class="reviewLink d-flex align-items-center" href="#reviews">
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star"></i>
                                                        <i class="icon anm anm-star-o"></i>
                                                        </a>
                                                    </div>
                                                    <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width:75%;"></div></div>
                                                    <div class="progress-value">'.hq("select count(*) as toplampuan from urunYorum where puan=4 and tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc").'</div>
                                                </div>
                                                <div class="ratings-container d-flex align-items-center mt-1">
                                                    <div class="ratings-full product-review m-0">
                                                        <a class="reviewLink d-flex align-items-center" href="#reviews"><i class="icon anm anm-star"></i><i class="icon anm anm-star"></i><i class="icon anm anm-star"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i></a>
                                                    </div>
                                                    <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:50%;"></div></div>
                                                    <div class="progress-value">'.hq("select count(*) as toplampuan from urunYorum where puan=3 and tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc").'</div>
                                                </div>
                                                <div class="ratings-container d-flex align-items-center mt-1">
                                                    <div class="ratings-full product-review m-0">
                                                        <a class="reviewLink d-flex align-items-center" href="#reviews"><i class="icon anm anm-star"></i><i class="icon anm anm-star"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i></a>
                                                    </div>
                                                    <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="width:25%;"></div></div>
                                                    <div class="progress-value">'.hq("select count(*) as toplampuan from urunYorum where puan=2 and tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc").'</div>
                                                </div>
                                                <div class="ratings-container d-flex align-items-center mt-1">
                                                    <div class="ratings-full product-review m-0">
                                                        <a class="reviewLink d-flex align-items-center" href="#reviews"><i class="icon anm anm-star"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i><i class="icon anm anm-star-o"></i></a>
                                                    </div>
                                                    <div class="progress"><div class="progress-bar" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100" style="width:5%;"></div></div>
                                                    <div class="progress-value">'.hq("select count(*) as toplampuan from urunYorum where puan=1 and tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc").'</div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>


   
         
        ';


  }







  if(!my_mysql_fetch_array($q)){
    $out.=' <div class="comment-info-box">
        
         <h3>Değerlendirmenizi paylaşın!</h3>
         <p>Henüz Yorum Yazılmamış!</p>
         </div> <br>' ;

  }

  $out.='<div class="spr-reviews">';

  $out.='<div class="review-inner">';

  $q = my_mysql_query("select * from urunYorum where tip=0 AND urunID='".$d["ID"]."' $qo order by ID desc");

  while ($d = my_mysql_fetch_array($q)) {


    if ($d['userID']) {
      $name = dbInfo('user', 'name', $d['userID']);
      $lastname = dbInfo('user', 'lastname', $d['userID']);
    } else {
      $name = $d['name'];
      $lastname = $d['lastname'];
    }

    $out.='<div class="spr-review d-flex w-100">
                                                    <div class="spr-review-profile flex-shrink-0">
                                                        <img class="blur-up lazyloaded" data-src="images/urunler/'.dbInfo("urun","resim",$d["urunID"]).'" src="images/urunler/'.dbInfo("urun","resim",$d["urunID"]).'" alt="" width="200" height="200">
                                                    </div>
                                                    <div class="spr-review-content flex-grow-1">
                                                        <div class="d-flex justify-content-between flex-column mb-2">
                                                            <div class="title-review d-flex align-items-center justify-content-between">
                                                                <h5 class="spr-review-header-title text-transform-none mb-0">'.$name.' '.$lastname.'</h5>
                                                                <span class="product-review spr-starratings m-0">
                                                                <span class="reviewLink">
                                                               ' . viewStars($d['puan']) . '
                                                               <style>
                                                               .br-theme-css-stars .br-widget a {
                                                                text-decoration: none;
                                                                height: auto;
                                                                width: auto;
                                                                float: left;
                                                                font-size: 13px;
                                                                margin-right: 5px;
                                                            }
                                                        </style>
                                                                </span>
                                                                </span>
                                                            </div>
                                                        </div>
                                                       <b class="head-font">' . fixTarih($d['tarih'], 'gun') . '</b>
                                                        <p class="spr-review-body">' . $d['aciklama'] . '</p>
                                                       ' . yorumResimList($d) . '
                                                    </div>
                                                </div>';

  }
  $out .='</div>';
  $out .='</div>';
  $out .='</div>';
  $out .='<div class="col-sm-12">';


    $form[] = array(_lang_form_adiniz, "name", "TEXTBOX", 1, '', 1, 3);
    $form[] = array(_lang_form_soyadiniz, "lastname", "TEXTBOX", 1, '', 1, 2);
    $form[] = array(_lang_form_emailAdresiniz, "email", "EMAIL", 1, '', 1, 0);



  $form[] = array(_lang_puan, "puan", "SELECT", 1, array("1", "2", "3", "4", "5"), 1, 0);
  $form[] = array(_lang_yorum, "aciklama", "TEXTAREA", 1);

  $form[] = array(_lang_form_urunResim . ' 1 (jpg,png)', "resim1", "RESIMUPLOAD", 1, '', 0, 5);
  $form[] = array(_lang_form_urunResim . ' 2 (jpg,png)', "resim2", "RESIMUPLOAD", 1, '', 0, 5);
  $form[] = array(_lang_form_urunResim . ' 3 (jpg,png)', "resim3", "RESIMUPLOAD", 1, '', 0, 5);
  //if (!hq("select ID from urunYorum where urunID='".$d["ID"]."' AND userID='".$_SESSION['userID']."'"))
  checkForFields($form, 'urunYorum');


  if(hq("select ID from siparis where userID=".$_SESSION['userID']) ){
    $yorumForm .= generateForm($form, $data, 'urunFormSubmit', '');

    $out .= '<br><div class="product-review-form new-review-form">
            <h3 class="spr-form-title"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Bir değerlendirme yazın</font></font></h3>
            
'.$yorumForm.'
<style>
.sf-form-container {
    background: transparent;
   
}
</style>
</div>';
  }


  
  $out .='</div>';
  $out .='</div>';
  return $out;
}

function myproductColor()
{

$d["renkCode"]=hq("select renkCode from urun Where ID=".$_GET["ID"]);

echo ' <div class="product-item swatches-image w-100 mb-4 swatch-0 option1" data-option-index="0">
                <ul class="variants-clr swatches d-flex-center pt-1 clearfix">
                    '.mc_UrunVaryantRenk($d).'
                 </ul>
                   <style>
#var168cart_modal-content .swatches li.x-large {
    height: 190px;
    width: calc(136px - 4px);
    margin: 4px;
}
#var168cart_modal-content .swatches li .swatchLbl, #var168cart_modal-content  .size-swatches li .swatchLbl {
    width: 100%;
    height: 80%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}



#var168cart_modal-content .swatches li.x-large span+span {
        display: block;
    font-size: 11px;
    line-height: 14px;
}
</style>
            </div>';
  exit();
}
function myproductVaryantPost()
{

  $_POST['data_tarih'] = date('Y-m-d H:i:s');
  $_POST['data_namelastname'] = $_GET["name"];
  $_POST['data_ceptel'] = $_GET["telephone"];
  $_POST['data_email'] = $_GET["email"];
  $_POST['data_subject'] = dbInfo("urun","name",$_GET["ID"])." ürünün ".$_GET["var"]." numarasını talep ediyorum.";
  $_POST['data_message'] = $_POST['data_subject'];
  if(insertToDb('iletisim')) exit("1");
  else exit("0");

}
function myproductVaryant()
{

  exit('     <!-- Product Info -->
                            <div class="product-details">

                                <p class="hvurun">'.dbInfo("urun","name",$_GET["ID"]).'</p>
                                <div class="mt-3">
                                    <input name="name" data-requery="true" data-error="İsim Alanı Boş Bırakılamaz" type="text" placeholder="AD SOYAD" class="hsbmTextbox form-control" value="">
                                </div>
                                <div class="mt-3">
                                    <input name="email" id="emails" data-requery="true" data-error="Telefon E-Mail Adresi Giriniz" type="text" placeholder="E-POSTA ADRESİ" class="hsbmTextbox form-control" value="">
                                </div>
                                <div class="mt-3">
                                    <input name="telephone" data-requery="true" data-error="Telefon Numaranızı Giriniz" type="text" placeholder="TELEFON" class="hsbmTextbox form-control phone" value="">
                                </div>
                                <div class="mt-3" id="bedensecin">
                                    <style>
                                        .js-hatalar {
                                            display: inline-flex;
                                            float: left;
                                            padding: 1px;
                                        }
                                    </style>
                                    <div class="seceneksec hvurun">Numara Seçiniz </div>
                        
                                        '.mc_UrunVaryant2($_GET["ID"]).'
 
                                    </div>
                                    <div class="clear"></div>
                            </div>

                            <!-- End Product Info -->
                            <!-- Product Action -->
                            <div class="product-form-submit d-flex-justify-center mt-3">

                                <a href="#" class="btn btn-primary product-checkout w-100">Talep Et</a>
                            </div>
                            <!-- End Product Action -->');
}
function mypaketler()
{

  global $seo;
  $seo->currentTitle = _lang_kampanyaliPaketler;
  $out .=generateTableBox("", mc_CategoryStyle("showPacket"), tempConfig('urunpack'));
  return $out;
}

function my404()
{

  $e404ID = hq("select ID from pages where e404 = 1 limit 0,1");
  $_GET['ID'] = $e404ID;
  $out .= generateTableBox(dbInfo("pages", "title", $_GET["ID"]), dbInfo("pages", "body", $_GET["ID"]), tempConfig('makale_sayfalari'));
  return $out;

}

function mymakaleListe()
{

  global $siteConfig, $siteDizini, $seo;
  if (!$_GET['mcatID']) {
    redirect(slink('makale'));
  }
  $seo->currentTitle = hq("select name from makalekategori where ID='" . $_GET['mcatID'] . "'");
  $out .= generateTableBox($seo->currentTitle, '<div class="row">' . makaleList(12) . '</div>', tempConfig('makale_sayfalari'));
  $out .= articlePager();
  return $out;

}

function myshowBlog()
{

  global $siteConfig, $siteDizini, $seo;
  $seo->currentTitle = dbInfo("makaleler", "Baslik", $_GET['ID']);
  $catID = hq("select catID from makaleler where ID= '" . $_GET['ID'] . "'");
  $out .= generateTableBox(hq("select Baslik from makaleler where ID= '" . $_GET['ID'] . "'"), makaleShow($_GET['ID']) . '<hr>' . showArticleComments($_GET['ID']), tempConfig('makale_sayfalari'));

  return $out;

}

function myMakale()
{

  global $siteConfig, $siteDizini, $seo;
  $seo->currentTitle = hq("select Baslik from makaleler where ID= '" . $_GET['ID'] . "'");
  $catID = hq("select catID from makaleler where ID= '" . $_GET['ID'] . "'");
  $out .= generateTableBox('BLOG', '<div class="row">' . makaleList(12, "MakaleListShow") . '</div>', tempConfig('makale_sayfalari'));

  return $out;

}

function myiletisim()
{
  global $siteConfig, $siteDizini, $seo;
  $seo->currentTitle = _lang_titleMusteriHizmetleri;
  telFix('ceptel');
  $out .= generateTableBox(_lang_titleMusteriHizmetleri, '<div class="row">
            <div class="col-sm-12">' . dbInfo('pages', 'body' . $langPrefix, 4) . '</div>
            <div class="col-sm-12">' . ($_POST['data_message'] ? contactFormSubmit() : contactForm()) . '</div></div>', tempConfig('formlar'));
  if ($_POST['data_subject']) {
    $_POST['data_tarih'] = date('Y-m-d H:i:s');
    insertToDb('iletisim');
  }
  return $out;
}

function myarama()
{
  global $siteConfig, $siteDizini, $seo;
  $seo->currentTitle = _lang_titleDetayliArama . ' ' . stripslashes($_GET['str']);
  $out .= generateTableBox(_lang_titleDetayliArama, searchForm(), tempConfig('formlar'));
  $out .= generateTableBox(_lang_titleAramaSonuclari . ($_GET['str'] ? ' (' . (int)mysql_num_rows(mysql_query(getSearchQuery($_GET['str']))) . ')' : ''), searchResults(), tempConfig('arama'));
  //$out .= generateTableBox(_lang_titlecokArananlar,topResults(),tempConfig('formlar'));
  //$out .= generateTableBox(_lang_titleEtiket,topSearchResults(),tempConfig('formlar'));
  return $out;

}

function myurundetay()
{
  global $siteConfig, $siteDizini, $seo;
  if (!hq("select ID from urun where ID='" . $_GET['urunID'] . "'"))
    exit("<script>window.location.href ='index.php';</script>");
  $out .= generateTableBox(breadCrumb(), showItem($_GET['urunID']), tempConfig('urundetay'));
  // $out .= generateTableBox(_lang_titleIndirimdeAlabileceginizUrunler, caprazPromosyonUrunList(), tempConfig('urunliste'));

  $out .= generateTableBox(_lang_ilgiliUrunler, ilgiliUrunList(), tempConfig('urunlistlite'));
  $out .= generateTableBox(_lang_kategorininEnCokSatanlari, urunlist('select * from urun where catID=\'' . urun('catID') . '\' AND ID!= \'' . $_GET['urunID'] . '\' order by sold desc limit 0,10', 'UrunListLite', 'UrunListLiteShow'), tempConfig('urunlistlite'));

  return $out;
}

function myGetOrderBySelect($attr)
{


  global $defaultOrderBy;
  return '<select onchange="$(\'#urunsirala\').submit();" name="orderBy" id="orderBy" ' . $attr . '>
<option selected value="if(urun.stok > 0,0,1),urun.seq desc,urun.ID desc">' . _lang_sirala . '</option>
<option value="tarih desc">' . _lang_tariheGore . '</option>
<option value="fiyat asc">' . _lang_fiyataGore . ' Artan</option>
<option value="fiyat desc">' . _lang_fiyataGore . ' Azalan</option>
<option value="name asc">' . _lang_urunAdinaGore . '</option>

</select>' . (getOrderBy() != $defaultOrderBy ? jselect('orderBy', getOrderBy()) : '');
}


function mykategoriGoster()
{

  global $siteConfig, $siteDizini, $seo, $defaultOrderBy, $langPrefix;
  if (isset($_GET['mc_list_type']))
    $_SESSION['mc_list_type'] = $_GET['mc_list_type'];
  $out = '';
  $order = ($_GET['orderBy'] ? $_GET['orderBy'] : $defaultOrderBy);
  $baslik = ($_GET['catID'] ? breadCrumb() : dbInfo('marka', 'name', $_GET['markaID']));
  if ($_GET['fID'] && !$_GET['catID']) $baslik = $_GET['fVal'];
  // $out .= mc_showCatBanner($_GET["catID"]);
  $out .= generateTableBox($baslik . '',  ShowCategorySeo("body").itemOrderWrap().showCategory2($_GET['catID'], $order)."<br><br>".ShowCategorySeo("footer"), tempConfig('urunliste'));
  my_mysql_query('update kategori set hit = hit + 1 where ID=\'' . $_GET['catID'] . '\' limit 1');
  setStats('updateKategori');
  if (function_exists('iFrameKontrol'))
    $out .= iFrameKontrol();
  return $out;
}

function myalarmList()
{


  uyeKontrol();
  global $seo;
  $seo->currentTitle = _lang_titleAlarmList;
  $out .= generateTableBox(_lang_aklimdakiler, urunlist("select urun.* from urun,alarmListe where urun.ID=alarmListe.urunID AND urun.active=1 and alarmListe.userID=" . $_SESSION["userID"] . " and  alarmListe.type='AlarmListem' order by urun.sold desc", 'UrunList', 'UrunListShow'), tempConfig('urunliste')) . '<br>';
  return $out;
}

function ShowCategorySeo($type)
{
  global $siteConfig, $siteDizini, $seo, $defaultOrderBy, $langPrefix;
  return generateTableBox(($_GET['catID'] ? dbInfo('kategori', 'name', $_GET['catID']) : dbInfo('marka', 'name', $_GET['markaID'])) . ' ile ilgili şeyler', showCategoryBanner($type . $langPrefix), tempConfig('seo'));

}
function myShowItemOptionsListName($table, $seq, $where = '', $setHidden = true)
{

  $isViewed = array();
  $d = $table;
  $field = 'ozellik' . $seq . 'detay';
  $ID = $d['ID'];
  $d['fiyatBirim'] = hq("select fiyatBirim from urun where ID='$ID'");
  $form = '';
  $urunstok = $d['stok'];
  if (!$where)
    $form = "<ul " . ($d['seri'] ? 'style="pointer-events:none;" class="urunSecim"' : "class='variants-size size-swatches d-flex-center pt-1 clearfix urunSecim urunSecimID_" . $d['ID'] . " urunSecim_$field'") . ">";
  $ia = array();
  for ($i = 1; $i <= 60; $i++) {
    $ia[] = "'$i'";
  }
  $listArray = explode("\n", hq("select ozellikdetay from var where ID='" . $d['varID' . $seq] . "'"));
  $checkArray = array();
  foreach ($listArray as $list) {
    $ia[] = "'" . trim(addslashes($list)) . "'";
    $checkArray[] = trim($list);
  }
  $q = my_mysql_query("select * from urunvarstok where   urunID='" . $d['ID'] . "' AND var$seq != '' AND up=1 $where group by var$seq order by field(var$seq,'XS','S','S/M','M','M/L','L','L/XL','XL','XXL','XXXL','XXXXL','XXXXXL'," . implode(',', $ia) . ") ", 1);
  $toplam = my_mysql_num_rows($q);
  while ($s = my_mysql_fetch_array($q)) {
    $opt = $s['var' . $seq];
    if (!in_array($opt, $checkArray) || !hq("select ID from urunvars where up=1 AND urunID='" . $d['ID'] . "' AND var='" . addslashes($opt) . "'")) continue;
    $stok = $s['stok'];
    $fiyatGoster = '';
    if ((!siteConfig('fiyatUyelikZorunlu') || $_SESSION['userID']) && $s['fark'] && (!hq("select ID from urun where ID='" . $d['ID'] . "' AND varID" . ($seq + 1) . " != ''"))) {
      $x = $d;
      $x['fiyat'] = fixFiyat(hq("select fiyat from urun where ID='" . $d['ID'] . "'"), $_SESSION['ID'], $d['ID'], 0);
      $s['fark'] = fixFiyat($s['fark'], $_SESSION['ID'], $d['ID'], 1);
      $x['fiyat'] += $s['fark'];
      if ($_SESSION['cache_setfiyatBirim']) {
        $x['fiyat'] = fiyatCevir($x['fiyat'], $d['fiyatBirim'], $_SESSION['cache_setfiyatBirim']);
        $x['fiyatBirim'] = $_SESSION['cache_setfiyatBirim'];
        $fiyatGoster = '<br /><nobr>(' . mf($x['fiyat']) . ' ' . $x['fiyatBirim'] . ')</nobr>';
      } else
        $fiyatGoster = '<br /><nobr>(' . str_replace('id=', '', urunFiyat($x, 'fiyat')) . ')</nobr>';
    }
    $opt = addslashes(trim($opt));
    $stok = $s['stok'];
    if (!$stok && $urunstok)
      $stok = (int)hq("select stok from urunvarstok where up=1 AND urunID='" . $ID . "' AND (var$seq like '$opt') $where order by stok desc limit 0,1");
    if (!$urunstok)
      $stok = 0;
    $stok = (int)$stok;
    if (!$stok && $d['onsiparis'])
      $stok = 1;
    $disabled = (($stok > 0) ? '' : 'disabled="disabled"');
    $class = (($stok > 0) ? 'swatch x-large' : 'soldout swatch x-large');
    $bs = (($stok > 0) ? '' : 'data-bs-toggle="modal" data-bs-target="#'.($stok>0 ? "" : 'var167cart_modal').'" data-productID="'.$d["ID"].'" ');


    if ($seq > 1 && !$where)
      $disabled = 'disabled="disabled"';
    list($opt, $color) = explode('_', $opt);
    $view = varViewReplace($opt, $ID);
    $view .= $fiyatGoster;
    if (in_array($view, $isViewed)) {
      continue;
    }
    $isViewed[] = $view;
    $resim = hq("select resim1 from urunvar where urunID like '" . $ID . "' AND varName like '" . trim($opt) . "'");
    if ($resim) {
      if ($field == 'ozellik1detay')
        $form .= "<li class='urun-var-resim $class autoset-" . seoFix($opt) . "' data-value='$opt' $disabled stok=\"$stok\"  onclick=\"$('.urunSecim_ozellik1detay li').removeClass('selected'); window.location.href = '" . urunLink($d) . "?aset=" . $opt . "';\" xonclick=\"updateUrunSecim('$ID','$field','" . trim($opt) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',this)\"><img src=\"images/urunler/var/" . $resim . "\" title=\"$opt\" alt=\"$opt\"><div class='clear-space'></div><span>$view</span></li>";
      else $form .= "<li class='urun-var-resim $class' data-value='$opt' $disabled stok=\"$stok\" onclick=\"updateUrunSecim('$ID','$field','" . trim($opt) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',this)\"><img src=\"images/urunler/var/" . $resim . "\" title=\"$opt\" alt=\"$opt\"><div class='clear-space'></div><span>$view</span></li>";
    } else if ($color) {
      $form .= "<li data-varID='$view' data-value='$opt' $disabled stok=\"$stok\" class=\"  opt-color $class \" style=\"background-color:" . $color . ";\" onclick=\"updateUrunSecim('$ID','$field','" . trim($opt) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',this)\">&nbsp;</li>";
    } else if ($opt) {
      $form .= "<li data-varID='$view' data-value='$opt' $disabled stok=\"$stok\" ".$bs." class=\"  varCheck $class " . seoFix($opt) . "\" onclick=\"updateUrunSecim('$ID','$field','" . trim($opt) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',this)\"><span class=\"swatchLbl\" data-bs-toggle=\"tooltip\" data-bs-placement=\"top\" title=\"\" data-bs-original-title=\"$view\">$view</span></li>";
    }
  }
  if (!$where)
    $form .= '</ul><div class="clear-space"></div>';
  if ($setHidden && !$d['seri'] && $toplam) {
    $value = '';
    if ($field == 'ozellik1detay' && $_GET['aset'] && hq("select resim1 from urunvar where urunID like '" . $ID . "' AND varName like '" . addslashes($_GET['aset']) . "'"))
      $form .= "<script>$(document).ready(function() { updateUrunSecim('$ID','$field','" . trim($_GET['aset']) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',$('.autoset-" . seoFix($_GET['aset']) . "')); });</script>";
    else if ($toplam == 1) {
      $form .= "<script>$(document).ready(function() { updateUrunSecim('$ID','$field','" . trim($opt) . "','" . tempConfig('maximumDetay_en') . "','" . tempConfig('maximumTopList_en') . "',$('.autoset-" . seoFix($opt) . "')); });</script>";
    }
    $form .= "<input type='hidden' id='urunSecim_$field' name='$field' value='' />";
  }
  return $form;
}
function showCategory2($cat, $order, $temp1 = '', $temp2 = '', $getQuery = false)
{
  if (userGroupID()) {
    $xmlCat = hq("select xmlcat from userGroups where ID='" . userGroupID() . "'");
    $xmlMarka = hq("select xmlmarka from userGroups where ID='" . userGroupID() . "'");
    if ($xmlCat && $_GET['catID'] && $_GET['catID'] != '%%'  && (stristr($xmlCat, ',' . $_GET['catID'] . ',') === false))
      redirect('index.php');
    if ($xmlMarka && $_GET['markaID'] && $_GET['markaID'] != '%%' && (stristr($xmlMarka, ',' . $_GET['markaID'] . ',') === false))
      redirect('index.php');
  }

  if (!$_GET['markaID']) {
    $_GET['markaID'] = '%%';
  }
  list($order, $a) = explode('-', $order);
  $order = str_replace('fiyat', '(urun.fiyat * fiyatbirim.value)', $order);
  if ($a) {
    if ($a == '1')
      $order .= ' asc';
    if ($a == '2')
      $order .= ' desc';
  }
  if (!$cat) {
    $cat = $_GET['catID'];
  }
  if (!$order) {
    $order = 'urun.seq desc,urun.ID desc';
  }
  if (stristr($order, "if(urun.resim = '' or urun.resim is null,1,0),if(urun.stok = 0,1,0),") === false)
    $order = "if(urun.resim = '' or urun.resim is null,1,0),if(urun.stok = 0,1,0)," . $order;
  if ($_GET['catID']) {
    $_SESSION['lastShowCategory'] = $_GET['catID'];
    $_SESSION['ajax_lastCatURL'] = kategoriPageLink($_GET['catID'], $_GET['page']);
  }
  if (kat('yasOnay') && !$_SESSION['ageconfirm'] && !crawlerDetect()) {
    $_SESSION['redirect'] = selfURL();
    redirect('acheck/index.php');
  }
  global $siteConfig;
  $catPattern = '';
  if (!$_GET['catID']) {
    $catPattern = "catID like '%%'";
  }
  //else $catPattern.=" ";
  else {
    $catPattern .= "  catID='" . $cat . "' ";
  }
  $catPattern .= ($catPattern ? ' OR ' : '') . "(urun.virtualCatIDs like '%," . $cat . ",%' OR showCatIDs like '%|" . $cat . "|%' or kategori.idPath like '" . currentCatPatern() . "/%')";
  if (isset($_GET['stok'])) {
    $stokFilter = ' AND ' . ($_GET['stok'] ? 'urun.stok>0' : 'urun.stok<=0');
  }
  if (isset($_GET['fiyatFilterStart'])) {
    $fiyatFilter = ' AND (urun.fiyat * fiyatbirim.value) >= ' . (float) $_GET['fiyatFilterStart'] . (is_int($_GET['fiyatFilterFinish']) && $_GET['fiyatFilterFinish'] > 0 ? ' AND (urun.fiyat * fiyatbirim.value) <= ' . (float) $_GET['fiyatFilterFinish'] : '');
  }
  $filter = '';
  foreach ($_SESSION['filter'] as $k => $v) {
    $value = hq("select ID from filitre where baslik like '" . $k . "' limit 0,1");
    if ($value && $v['value']) {
      $filter .= "urun.filitre like '%[" . $value . "::" . $v['value'] . "]%' AND ";
    }
  }
  $used = array();
  foreach ($_SESSION['filterArray'] as $k => $v) {
    $used[] = seofix($v);
    $value = hq("select ID from filitre where baslik like '" . $k . "' limit 0,1");
    if ($value) {
      $filterOR = '';
      foreach ($v as $k2 => $v2) {
        $filterOR .= "urun.filitre like '%[" . $value . "::" . $v2 . "]%' OR ";
      }
      if ($filterOR) {
        $filter .= "($filterOR 1=13) AND ";
      }
    }
  }
  if (is_array($_SESSION['filterArray'][(_lang_markalar)])) {
    $filterOR = '';
    foreach ($_SESSION['filterArray'][(_lang_markalar)] as $v) {
      $value = hq("select ID from marka where name like '" . $v . "' OR seo like '" . $v . "' limit 0,1");
      if ($value) {
        $filterOR .= "urun.markaID = '$value' OR ";
      }
    }
    if ($filterOR) {
      $filter .= "($filterOR 1=2) AND ";
    }
  }
  if (is_array($_SESSION['filterArray'][(_lang_form_fiyatAraligi)])) {
    $filterOR = '';
    foreach ($_SESSION['filterArray'][(_lang_form_fiyatAraligi)] as $v) {
      list($start, $finish) = explode('-', $v);
      $start = (float) str_replace(' ', '', $start);
      $finish = (float) str_replace(' ', '', $finish);
      if ($finish > 0)
        $filterOR .= '(urun.fiyat * fiyatbirim.value) >= ' . (float) $start . (is_int((int) $finish) && $finish > 0 ? ' AND (urun.fiyat * fiyatbirim.value) <= ' . (float) $finish : '') . ' OR ';
    }
    if ($filterOR) {
      $filter .= "($filterOR 1=19) AND ";
    }
  }
  if (is_array($_SESSION['filterArray'][(_lang_stoktaVarMi)])) {
    $filterOR = '';
    foreach ($_SESSION['filterArray'][(_lang_stoktaVarMi)] as $v) {
      $stok = ($v == _lang_stoktaVar ? 1 : 0);
      if ($stok) {
        $filterOR .= '(urun.stok > 0) OR ';
      } else {
        $filterOR .= '(urun.stok <= 0) OR ';
      }
    }
    if ($filterOR) {
      $filter .= "($filterOR 1=2) AND ";
    }
  }
  if ($_GET['act'] == 'kategoriGoster' && !$_POST['filterSubmit'] && !$_GET['page'] && !is_array($_SESSION['filterArray'])) {
    $filter = '';
  }
  if ($_GET['fID'] && $_GET['fVal']) {
    $filter .= "urun.filitre like '%[" . $_GET['fID'] . "::" . $_GET['fVal'] . "]%' AND ";
  }
  if ($filter) {
    $filter = 'AND (' . $filter . ' 1=' . (substr($filter, -4) == 'AND ' ? '1' : '2') . ')';
  }
  $icSayfaUrun = siteConfig('icSayfaUrun');
  if ($_GET['listAdet']) {
    $siteConfig['icSayfaUrun'] = (int) $_GET['listAdet'];
  }
  $ca = $_SESSION['cat-global-filter'][$_GET['catID']];
  if (!is_array($ca)) $ca = array();
  if (is_array($ca) && in_array('ucretsiz-kargo', $ca)) {
    $filter .= ' AND (urun.sigorta = 0 AND urun.fixKargoFiyat = 0 AND (urun.ucretsizKargo = 1 OR (urun.fiyat * fiyatbirim.value) >= ' . (int) siteConfig('minKargo') . '))';
  }
  $filter2 = '';
  if (in_array('hizli-gonderi', $ca)) {
    $filter2 .= ' AND (urun.anindaGonderim = 1)';
  }
  if (in_array('indirimde', $ca)) {
    $filter2 .= ' AND (urun.indirimde = 1)';
  }
  if (!$filter && !(stristr($order, 'fiyat') === false))
    $filter = 'AND 1=1';

  if ($_GET['markaID'] && $_GET['markaID'] != '%%') {
    $query = 'select urun.*' . ($filter ? ',fiyatbirim.value' : '') . ' from urun,marka' . ($filter ? ',fiyatbirim' : '') . ',kategori where  urun.catID=kategori.ID AND kategori.active=1 AND ' . ($filter ? 'urun.fiyatBirim = fiyatbirim.code AND' : '') . ' urun.active=1 AND kategori.ID=urun.catID AND urun.markaID=marka.ID AND markaID=\'' . $_GET['markaID'] . '\' AND (' . $catPattern . ') ' . $filter . $filter2 . $stokFilter . ' ' . $fiyatFilter . ' order by ' . $order;
  } else {
    $query = 'select urun.*' . ($filter ? ',fiyatbirim.value' : '') . '  from urun' . ($filter ? ',fiyatbirim' : '') . ',kategori where urun.catID=kategori.ID AND kategori.active=1 AND  ' . ($filter ? 'urun.fiyatBirim = fiyatbirim.code AND' : '') . ' urun.active=1 AND (' . $catPattern . ') ' . $filter . $filter2 . $stokFilter . ' ' . $fiyatFilter . ' order by ' . $order;
  }
  if ($getQuery)
    return 'select urun.*,marka.name as markaName from urun,kategori,marka where urun.markaID=marka.ID AND urun.catID=kategori.ID AND kategori.active=1 AND urun.active=1 AND (' . $catPattern . ')';

  $out = urunList($query, $temp1, $temp2);
  // if($_GET['page'] > 1 && my_mysql_num_rows(my_mysql_query($query)) < ((siteConfig('icSayfaUrun') * $_GET['page']) +1)) redirect('ac/404');
  $siteConfig['icSayfaUrun'] = $icSayfaUrun;
  if (siteConfig('useAjaxPager')) {
    $out = '<div class="urunAjax">' . $out . '</div>';
    if ($_GET['page'] > 1 && !$_GET['ajax']) {
      $out = '<style>.urunOnceAjax {
    clear: both;
    width: 100%;
    height: auto;
    margin: 15px 0px;
    display: table;
    margin-bottom: 35px;
}</style><div class="urunOnceAjax"><a href="#" onclick="return indexUrunOnce();" class="green-button indexUrunOnce">' . lc('_lang_oncekiUrunleriYukle', 'Önceki Ürünleri Yükle') . '</a></div>' . $out;
    }
    $out .= "
		<script>
		var stopAjaxLoad = false;
		var page = " . (int)(max((int)$_GET['page'], 1)) . ";
		function indexUrunEkle()
		{
			page++;
			$.ajax({
			  url: 'page.php?ajax=1&act=" . $_GET['act'] . "&catID=" . $_GET['catID'] . "&markaID=" . (int)$_GET['markaID'] . "&str=" . $_GET['str'] . "&page='+page" . ($_GET['orderBy'] ? '+\'&orderBy=' . $_GET['orderBy'] . "'" : '') . ($_GET['flt'] ? '+\'&flt=' . $_GET['flt'] . "'" : '') . ",
			  success: function(data)
					   {
							var src = $(data).find('.urunAjax').html();
							if (!src)
								stopAjaxLoad = true;
							else
							{
								$(src).appendTo('.urunAjax');
                                $('.urunAjax img[data-src]').each(function() { 
                                    $(this).attr('src',$(this).attr('data-src')).removeAttr('data-src'); 
                                });
                                $('.urunAjax a:not([onclick])').not('[href~=\"(\"]').attr('target','_blank');
                                var url2 = \"include/ajaxLib.php?act=getCategoryLink&catID=" . $_GET['catID'] . "&page=\" + page" . ($_GET['orderBy'] ? '+\'&orderBy=' . $_GET['orderBy'] . "'" : '') . ($_GET['flt'] ? '+\'&flt=' . $_GET['flt'] . "'" : '') . ";
                                $.get(url2, function (data) {
                                  ChangeUrl(data);
                                    $('[data-bs-target=\"#var167cart_modal\"]').click(function () {

                                    $.ajax({
                                        type: \"GET\",
                                        url: \"ac/productVaryant?ID=\" + $(this).attr(\"data-productID\") + \"&varID=\" + $(this).attr(\"data-varID\"),
                                        dataType: \"text\",
                                        success: function (data) {
                                            $(\"#var167cart_modal-content\").html(data);
                                            $(\"#bedensecin a\").click(function () {

                                                $(\"#bedensecin a.active\").removeClass(\"active\");
                                                $(this).addClass(\"active\");
                                                return false;
                                            });
                                            $(\"#product-form-addtocart .product-checkout\").click(function () {

                                                $.ajax({
                                                    type: \"GET\",
                                                    url: \"page.php?act=productVaryantPost&name=\" + $(\"[name=name]\").val() + \"&email=\" + $(\"[name=email]\").val() + \"&telephone=\" + $(\"[name=telephone]\").val() + \"&var=\" + $(\"#bedensecin a.active\").text() + \"&ID=\" + $(\"#bedensecin a.active\").attr(\"data-productID\"),
                                                    dataType: \"text\",
                                                    success: function (data) {

                                                        if (data == 1) {

                                                            myalert(\"Talep İletildi.\", \"success\");
                                                        } else {
                                                            myalert(\"İşlem Sırasında Hata Oluştu\", \"warning\");
                                                        }


                                                    }
                                                });

                                                return false;
                                            });
                                        }
                                    });

                                });

                                $(\".urunSecim_ozellik1detay li\").click(function () {
                                    $(\".product-availability strong\").text($(this).attr(\"stok\"));
                                });

                                $('[data-bs-target=\"#var168cart_modal\"]').click(function () {

                                    $.ajax({
                                        type: \"GET\",
                                        url: \"page.php?act=productColor&ID=\" + $(this).attr(\"data-productID\") ,
                                        dataType: \"text\",
                                        success: function (data) {
                                            $(\"#var168cart_modal-content\").html(data);

                                        }
                                    });

                                });
                                  
                                });
								stopAjaxLoad = false;
							}
					   }
			});
			return false;
		}
        var pageBefore = " . (int)(max((int)$_GET['page'], 1)) . ";
        var pageStart = 1;
        function indexUrunOnce()
		{
	 
            pageBefore--;
            $('a.indexUrunOnce').remove();
            for(pageStart;pageStart <= pageBefore;pageStart++)
            {
                $.ajax({
                    url: 'page.php?ajax=1&act=" . $_GET['act'] . "&catID=" . $_GET['catID'] . "&markaID=" . (int)$_GET['markaID'] . "&str=" . $_GET['str'] . "&page='+pageStart" . ($_GET['orderBy'] ? '+\'&orderBy=' . $_GET['orderBy'] . "'" : '') . ",
                    success: function(data)
                             {
                                  var src = $(data).find('.urunAjax').html();
                                  $(src).appendTo('.urunOnceAjax');
                                  $('.urunOnceAjax img[data-src]').each(function() { 
                                      $(this).attr('src',$(this).attr('data-src')).removeAttr('data-src'); 
                                  });
                                  $('.urunOnceAjax a:not([onclick])').not('[href~=\"(\"]').attr('target','_blank');
                                  
                                    $('[data-bs-target=\"#var167cart_modal\"]').click(function () {

                                    $.ajax({
                                        type: \"GET\",
                                        url: \"page.php?act=productVaryant&ID=\" + $(this).attr(\"data-productID\") + \"&varID=\" + $(this).attr(\"data-varID\"),
                                        dataType: \"text\",
                                        success: function (data) {
                                            $(\"#var167cart_modal-content\").html(data);
                                            $(\"#bedensecin a\").click(function () {

                                                $(\"#bedensecin a.active\").removeClass(\"active\");
                                                $(this).addClass(\"active\");
                                                return false;
                                            });
                                            $(\"#product-form-addtocart .product-checkout\").click(function () {

                                                $.ajax({
                                                    type: \"GET\",
                                                    url: \"page.php?act=productVaryantPost&name=\" + $(\"[name=name]\").val() + \"&email=\" + $(\"[name=email]\").val() + \"&telephone=\" + $(\"[name=telephone]\").val() + \"&var=\" + $(\"#bedensecin a.active\").text() + \"&ID=\" + $(\"#bedensecin a.active\").attr(\"data-productID\"),
                                                    dataType: \"text\",
                                                    success: function (data) {

                                                        if (data == 1) {

                                                            myalert(\"Talep İletildi.\", \"success\");
                                                        } else {
                                                            myalert(\"İşlem Sırasında Hata Oluştu\", \"warning\");
                                                        }


                                                    }
                                                });

                                                return false;
                                            });
                                        }
                                    });

                                });

                                $(\".urunSecim_ozellik1detay li\").click(function () {
                                    $(\".product-availability strong\").text($(this).attr(\"stok\"));
                                });

                                $('[data-bs-target=\"#var168cart_modal\"]').click(function () {

                                    $.ajax({
                                        type: \"GET\",
                                        url: \"page.php?act=productColor&ID=\" + $(this).attr(\"data-productID\") ,
                                        dataType: \"text\",
                                        success: function (data) {
                                            $(\"#var168cart_modal-content\").html(data);

                                        }
                                    });

                                });
                             }
                  });
            }
            return false;
		}
		
		
		window.addEventListener(\"scroll\", function(event) {
 
			var scrollBottom = $(document).height() - $(window).height() - $(window).scrollTop();
			 
			if (scrollBottom < " . (isReallyMobile() ? 1000 : 500) . " && !stopAjaxLoad) {indexUrunEkle(); stopAjaxLoad = true;  }
}, false);
		

                                    
		</script>
		
		<style>
		.green-button {
    background-color: #2281f7;
}
a.green-button:hover {
    background-color: #083567 !important;
}
</style>
		";
  }
  return $out;
}
?>