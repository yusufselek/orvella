<?php
header('Access-Control-Allow-Origin: *');
$postSize = @sizeof($_POST);
include('include/all.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR);
ini_set('display_errors', 1);
if (!$_SESSION['randStr']) {
	// ($_SESSION['userID'] && ($_COOKIE['userToken'] != dbInfo('user', 'token', $_SESSION['userID'])))
	if (isset($_COOKIE)) {
		foreach ($_COOKIE as $key => $value) {
			setcookie($key, '', time() - 3600, '/');
		}
	}
	$_COOKIE = [];
	header("Refresh:5");
	exit('Bellek (Session / Cookie) güncelleniyor. Lütfen bekleyin.');
}
$orandStr = $_SESSION['randStr'];
$seo = new SEO();
setRealActnOp();
$customFunction = 'my' . $_GET['act'];
$out .= actHeader();
if (function_exists($customFunction)) $out .= $customFunction();
else if (file_exists('include/mod_page_' . basename(str_replace(array(',', '.', '/', '\\'), '', $customFunction) . '.php'))) {
	include_once('include/mod_page_' . basename(str_replace(array(',', '.', '/', '\\'), '', $customFunction) . '.php'));
	$out .= $customFunction();
} else {
	switch ($_GET['act']) {
		case "login":
			$seo->currentTitle = _lang_titleLogin;
			if ($_SESSION['userID'])
				$out .= generateTableBox(_lang_hesabim, '<div id="shopphp-login">' . generateLoginBox() . '</div>', tempConfig('formlar'));
			else {
				include('include/mod_Login.php');
				$out .= $loginOut;
			}
			if ($_GET['backTo'] && $_SESSION['userID']) {
				header('location:.' . urldecode($_GET['backTo']));
				exit('<script>window.location=".' . urldecode($_GET['backTo']) . '";</script>');
			}
			if ($_GET['op'] == 'satinal' && $_SESSION['userID']) {
				redirect('./ac/satinal/adres');
			}
			if ($_SESSION['userID'] && $_GET['back'] == 'satinal') {
				header('location:./ac/satinal/adres');
				exit('<script>window.location="./ac/satinal/adres";</script>');
			}

			break;
		case "logout": {
				cleancache();
				setRandStr();
				if ($_GET['remove'] && $_SESSION['userID'])
					my_mysql_query("update user set bayiStatus = 0 where ID='" . $_SESSION['userID'] . "'");
				$_SESSION['userID'] = $_SESSION['mUserID'] = $_SESSION['username'] = $_SESSION['password'] = $_SESSION['loginStatus'] = $_SESSION['loginSMS'] = $_SESSION['loginSMS_userID'] = $_SESSION['loginSMS_OK'] = $_SESSION['siparisID'] = $_SESSION['bayi'] = $_SESSION['groupID'] = $_SESSION['userGroupID'] = $_SESSION['token'] = $_SESSION['user_xmlcat'] = null;
				setcookie("sp_username", false, time() + (60 * 60 * 24 * 30));
				setcookie("sp_password", false, time() + (60 * 60 * 24 * 30));
				setcookie('autousercheck', '', time() - 3600, '/', null);

				$key = 'randStr' . ($https ? '_S' : '');
				setcookieForSameSite($key, 0, time() + (60 * 60 * 24 * 34), '/', '.' . $_SERVER['HTTP_HOST'], 1, 1, 'None');
				redirect('index.php');
			}
			break;
		case 'autopay':
			$out .= setautopay($_GET['key']);

			break;
		case 'karsilastir':
			$outX = file_get_contents('http://' . $_SERVER['HTTP_HOST'] . $siteDizini . 'compare.php?act=karsilastir' . ($_GET['pIDs'] ? '&pIDs=' . $_GET['pIDs'] : '') . ($_GET['KarsilastirmaListeTemizle'] ? '&KarsilastirmaListeTemizle=' . $_GET['KarsilastirmaListeTemizle'] : ''));
			$out .= generateTableBox(_lang_listeyiKarsilastir, $outX, tempConfig('sepet'));
			break;
		case "bakiye":
			uyeKontrol();
			if (siteConfig('bakiye')) {
				$out .= generateTableBox(_lang_mb_oncekiKrediYukelemlerim, bakiyeTakipGiris(), tempConfig('formlar'));
				$out .= generateTableBox(_lang_mb_oncekiKrediKullanimlarim, bakiyeTakipCikis(), tempConfig('formlar'));
				if ($_GET['sn']) $out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showOrder(true), tempConfig('sepet'));
				$out .= generateTableBox(_lang_mb_krediYukleme, bakiye(), tempConfig('formlar'));
			} else {
				redirect('index.php');
			}
			break;

		case "filitreDetay":
			$siteConfig['useAjaxPager'] = 0;
			$seo->currentTitle = getFilterName($_GET['filitreID'], $_GET['v']);
			$_GET['v'] = utf8fix(str_replace(array('s', 'i', 'u', 'c', 'g', 'o', ' ', '-', '_'), '_', $_GET['v']));
			$out .= generateTableBox($seo->currentTitle, hq("select icerik from filitredetay where baslik like '" . $_GET['v'] . "'"), tempConfig('urunliste'));
			$out .= generateTableBox('Seçilen Ürünler ', urunList('select * from urun where active=1 AND filitre like \'%[' . $_GET['filitreID'] . '::' . $_GET['v'] . ']%\''), tempConfig('urunliste'));
			break;
		case "fList":
			$siteConfig['useAjaxPager'] = 0;
			$seo->currentTitle = dbInfo('filitre', 'baslik', $_GET['fID']);
			$out .= generateTableBox(dbInfo('filitre', 'baslik', $_GET['fID']), fList(), tempConfig('formlar'));
			break;
		case "liste":
			$out .= generateTableBox(dbInfo('urunliste', 'name', $_GET['ID']), dbInfo('urunliste', 'detay', $_GET['ID']) . urunListe((int)$_GET['ID']), tempConfig('formlar'));
			break;
		case "kuponlar":
				require_once('include/mod_Kuponlar.php');
				$seo->currentTitle =  lc('_lc_kuponListe', 'Kupon Listesi');
				$out .= generateTableBox(_lc_kuponListe, kuponListe(), tempConfig('formlar'));
				break;
		case "kategoriKampanya":
			require_once('include/mod_KampanyaKategori.php');
			$seo->currentTitle = _lang_titleKampanyalar;
			$out .= generateTableBox(_lang_titleKampanyalar, kampanyaKategori(), tempConfig('formlar'));
			break;
		case "sozlesme":
		case "onay":

			$temp = ($_GET['viewPopup'] ? '../../system/default/ModalBlock' : tempConfig('formlar'));

			if (!$_GET['sn'])
				$_GET['sn'] = $_SESSION['randStr'];
			if (!$_GET['tp'] || $_GET['tp'] == 'satinalma') {
				$seo->currentTitle = $_GET['sn'] . ' ' . _lang_pageSiparisSozlesme;
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme, '<textarea class="sozlesme" onkeydown="return false;">' . Sepet::sozlesme($_GET['sn'], $_GET['email']) . '</textarea>', $temp);
			}
			if (!$_GET['tp'] || $_GET['tp'] == 'onsatis') {
				$seo->currentTitle = $_GET['sn'] . ' ' . _lang_pageSiparisSozlesme2;
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme2, '<textarea class="sozlesme" onkeydown="return false;">' . Sepet::sozlesme2($_GET['sn'], $_GET['email']) . '</textarea>', $temp);
			}
			if (!$_GET['tp'] || $_GET['tp'] == 'kvkk') {
				$seo->currentTitle = _lang_pageSiparisSozlesme3;
				$out .= generateTableBox(_lang_pageSiparisSozlesme3, '<textarea class="sozlesme" onkeydown="return false;">' . Sepet::sozlesme3($_GET['sn'], $_GET['email']) . '</textarea>', $temp);
			}
			if ($_GET['tp'] == 'uyekural') {
				$seo->currentTitle = _lang_titleRegisterOnay;
				$out .= generateTableBox(_lang_titleRegisterOnay, '<textarea class="sozlesme" onkeydown="return false;">' . siteConfig('uyelikKural') . '</textarea>', $temp);
			}
			break;
		case "puan":
			uyeKontrol();
			$seo->currentTitle = _lang_titlePuanlarım;
			$out .= generateTableBox(_lang_titlePuanlarım, puanlarim(), tempConfig('formlar'));
			break;
		case "pcToplama":
			$seo->currentTitle = _lang_titlePCToplama;
			$disableRightColumn = true;
			$out .= generateTableBox(_lang_pagePcToplamaSihirbazi, pcToplama(), tempConfig('formlar'));
			break;
		case 'instagram':
			require('include/mod_Instagram.php');
			$out .= generateTableBox('<a href="' . siteConfig('instagram_URL') . '" target="_blank">' . siteConfig('instagram_URL') . '</a> Instagram Feed', spInstagramFeed(), tempConfig('bilgi_sayfalari'));
			break;
		case "modKupon":
			include('include/mod_Kupon.php');
			break;
		case "modDavetListe":
			uyeKontrol();
			$seo->currentTitle = _lang_titleModDavetListe;
			$disableRightColumn = true;
			$out = generateTableBox('Size Özel Davet URL adresiniz', davetURL(), tempConfig('formlar'));
			$out .= generateTableBox('Sitemize Davet Ettiğiniz Üyeler', listInvitedMembers(), tempConfig('formlar'));
			break;
		case "modDavetLink":
			uyeKontrol();
			$seo->currentTitle = _lang_titleModDavetLink;
			$disableRightColumn = true;
			$out .= generateTableBox('Size Özel Davet URL adresiniz', davetURL(), tempConfig('formlar'));
			break;
		case "modDavet":
			uyeKontrol();
			$seo->currentTitle = _lang_titleModDavet;
			$disableRightColumn = true;
			$out .= generateTableBox('Site Davetiye Formu', modDavet(), tempConfig('formlar'));
			break;
		case "alarmList":
			uyeKontrol();
			cleancache();
			$seo->currentTitle = _lang_titleAlarmList;
			$out .= generateTableBox(_lang_aklimdakiler, alarmList('AlarmListem'), tempConfig('urunliste')) . '<br>';
			$out .= generateTableBox(_lang_fiyatAlarm, alarmList('AlarmFiyat'), tempConfig('urunliste')) . '<br>';
			$out .= generateTableBox(_lang_stokAlarm, alarmList('AlarmStok'), tempConfig('urunliste')) . '<br>';
			break;
		case "aylist":
			$seo->currentTitle = $aylar[(int) $_GET[mID]] . ' ' . _lang_titleUrunleri;
			$out .= generateTableBox($aylar[(int) $_GET[mID]] . ' ' . _lang_titleUrunleri, urunList("select * from urun where active=1 AND tarih <= '" . date('Y-m-d', mktime(0, 0, 0, ((int) $_GET[mID]), '31', date('Y'))) . "' AND tarih >= '" . date('Y-m-d', mktime(0, 0, 0, (int) $_GET[mID], '1', date('Y'))) . "' order by urun.seq desc,urun.ID desc"), tempConfig('urunliste'));
			break;
		case "nostok":
			$seo->currentTitle = _lang_titleKacanFirsatlar;
			$out .= generateTableBox(_lang_titleKacanFirsatlar, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND urun.stok < 1 order by urun.seq desc,urun.ID desc'), tempConfig('urunliste'));
			break;
		case "cokSatanlar":
			$seo->currentTitle = _lang_titleCokSatanlar;
			$out .= generateTableBox(_lang_titleCokSatanlar, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 order by urun.sold desc'), tempConfig('urunliste'));
			break;
		case "onerilenler":
			$seo->currentTitle = _lang_titleOnerilenler;
			$out .= generateTableBox(_lang_titleOnerilenler, urunList('select urun.* from urun,kategori where urun.anasayfa=1 AND urun.catID=kategori.ID AND kategori.active=1 order by urun.seq desc,urun.ID desc'), tempConfig('urunliste'));
			break;
		case "yeniUrunler":
		case "yeni":
			$seo->currentTitle = _lang_titleSonEklenenler;
			if (!$_GET['catID'])
				$out .= generateTableBox(_lang_titleSonEklenenler, urunList('select urun.* from urun,kategori where urun.yeni=1 AND urun.catID=kategori.ID AND kategori.active=1 order by urun.ID desc'), tempConfig('urunliste'));
			else
				$out .= generateTableBox(_lang_titleSonEklenenler, urunList('select urun.* from urun,kategori where urun.yeni=1 AND urun.catID=kategori.ID AND kategori.active=1 AND (urun.catID = \'' . (int) $_GET['catID'] . '\' OR urun.showCatIDs like \'%|' . (int) $_GET['catID'] . '|%\')  order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "sonEklenenler":
			$seo->currentTitle = _lang_titleSonEklenenler;
			$out .= generateTableBox(_lang_titleSonEklenenler, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "indirim":
				if($_GET['op'] && !$_GET['ID'])
					$_GET['ID'] = hq("select ID from topluindirim where seo = '".addslashes($_GET['op'])."'");
				$_GET['ID'] = hq("select ID from topluindirim where finish >= now() AND start <= now() AND ID='".$_GET['ID']."'");
				if(!$_GET['ID'])
				{
					redirect(slink('404'));
				}

				$seo->currentMetaKeywords = hq("select metaKeywords from topluindirim where ID='".$_GET['ID']."'");
				$seo->currentMetaDescription = hq("select metaDescription from topluindirim where ID='".$_GET['ID']."'");
				$seo->currentTitle = hq("select baslik from topluindirim where ID='".$_GET['ID']."'");

				$kat = hq("select kategori from topluindirim where ID='".$_GET['ID']."'");
				$mar = hq("select marka from topluindirim where ID='".$_GET['ID']."'");
				$urun = hq("select urun from topluindirim where ID='".$_GET['ID']."'");

				$out .= generateTableBox($seo->currentTitle, hq("select body from topluindirim where ID='".$_GET['ID']."'").'<div class="clear">&nbsp;</div>'.urunList('select urun.* from urun,kategori where ((urun.catID IN ('.($kat?$kat:'0').') AND urun.markaID IN ('.($mar?$mar:'0').')) OR urun.ID IN ('.($urun?$urun:'0').')) AND urun.catID=kategori.ID AND kategori.active=1 order by urun.ID desc'), tempConfig('urunliste'));
				break;
		case "hizliKargo":
			$seo->currentTitle = _lang_iconAnindaGonderim;
			$out .= generateTableBox(_lang_iconAnindaGonderim, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND urun.anindaGonderim=1 order by urun.seq desc,urun.ID desc'), tempConfig('urunliste'));
			break;
		case "ucretsizKargo":
			$seo->currentTitle = _lang_iconUcretsizKargo;
			$out .= generateTableBox(_lang_iconUcretsizKargo, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND urun.ucretsizKargo=1 order by urun.seq desc,urun.ID desc'), tempConfig('urunliste'));
			break;
		case "beklenenler":
			$seo->currentTitle = _lang_titleBeklenenler;
			$out .= generateTableBox(_lang_titleBeklenenler, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND yeni = 1 AND stok = 0 order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "stokaz":
			$seo->currentTitle = _lang_titleStokAz;
			$out .= generateTableBox(_lang_titleStokAz, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND stok < 5 order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "indirimde":
			$seo->currentTitle = _lang_titleIndirimde;
			$out .= generateTableBox(_lang_titleIndirimde, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND urun.indirimde=1 order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "hit":
				$seo->currentTitle = lc('_lc_tumUrunHit', 'En Çok Bakılanlar');
				$out .= generateTableBox(_lc_tumUrunHit, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 order by urun.hit desc'), tempConfig('urunliste'));
				break;
		case "urunler":
			$seo->currentTitle = lc('_lc_tumUrunler', 'Tüm Ürünler');
			$out .= generateTableBox(_lc_tumUrunler, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 order by urun.ID desc'), tempConfig('urunliste'));
			break;
		case "kullaniciUrunleri":
			$title = dbinfo('user', 'name', $_GET['userID']) . ' ' . dbinfo('user', 'lastname', $_GET['userID']);
			$seo->currentTitle = $title;
			$out .= generateTableBox($title, urunList('select urun.* from urun,kategori where urun.catID=kategori.ID AND kategori.active=1 AND urun.userID=\'' . $_GET['userID'] . '\' order by urun.seq desc,urun.ID desc'), tempConfig('urunliste'));
			break;
		case "kullaniciDetay":
			uyeKontrol();
			$title = dbinfo('user', 'name', $_GET['userID']) . ' ' . dbinfo('user', 'lastname', $_GET['userID']);
			$seo->currentTitle = $title;
			$out .= generateTableBox($title, userDetails($_GET['userID'], 'KullaniciGoster'), tempConfig('urunliste'));
			break;
		case 'siparisYorum':
			$out .= generateTableBox(_lang_yorumlar, showOrderComments(), tempConfig('formlar'));
			break;
		case 'googleReviews':
			$out .= generateTableBox('Google ' . _lang_yorumlar, showGoogleComments(), tempConfig('formlar'));
			break;
		case 'urunYorum':
			if (siteConfig('yorumUyelikZorunlu'))
				uyeKontrol();
			if (siteConfig('yorumUyelikZorunlu') && $_GET['siparisID'] && !hq("select ID from siparis where userID='" . $_SESSION['userID'] . "' AND randStr = '" . (int) $_GET['siparisID'] . "'"))
				$out .= generateTableBox('Hata', '<span class="error">Hata : Sipariş / Ürün Hatası.</span>', tempConfig('formlar'));
			else if (siteConfig('yorumUyelikZorunlu') && hq("select ID from urunYorum where urunID='" . (int) $_GET['urunID'] . "' AND userID='" . $_SESSION['userID'] . "'"))
				$out .= generateTableBox('Hata', '<span class="error">Hata : Bu ürün için kayıtlı bir ürün yorumunuz bulunmaktadır.</span>', tempConfig('formlar'));
			else {
				$out .= generateTableBox(_lang_yorumlar, showItemComments((int) $_GET['urunID']), tempConfig('formlar'));
			}
			break;
		case 'yorumlar':
			$out .= generateTableBox(_lang_yorumlar, showSiteComments(), tempConfig('formlar'));
			break;
		case "urunDetay":
		case "seo":
			updateSameGTIN(urun('gtin'), $_GET['urunID'], true);
			if (!hq("select ID from urun where ID='" . $_GET['urunID'] . "'"))
				exit("<script>window.location.href ='index.php';</script>");
			if ($siteTipi == 'TEKURUN' || $siteTipi == 'GRUPSATIS') {
				header('location:index.php?urunID=' . $_GET['urunID']);
				exit();
			}
			$out .= generateTableBox(_lang_titleSikcaSorularnSorular, sss(), tempConfig('bilgi_sayfalari'));
			$out .= generateTableBox(breadCrumb(), showItem($_GET['urunID']), tempConfig('urundetay'));
			$out .= '<br>';
			// $caprazSonra = 1;
			if (!$_GET['viewPopup']) {
				$out .= generateTableBox(_lang_titleIndirimdeAlabileceginizUrunler, caprazPromosyonUrunList(), tempConfig('urunliste'));
				$out .= generateTableBox(_lang_ilgiliUrunler, ilgiliUrunList(), tempConfig('urunliste'));
				$out .= generateTableBox(_lang_kategorininEnCokSatanlari, urunlist('select * from urun where catID=\'' . urun('catID') . '\' AND ID!= \'' . $_GET['urunID'] . '\' order by sold desc limit 0,10', 'UrunListLite', 'UrunListLiteShow'), tempConfig('urunliste'));
				if (function_exists('urunPaketList'))
					$out .= generateTableBox(_lang_urunPaketleri, urunPaketList($_GET['urunID']), tempConfig('urunliste'));
			}

			break;
		case "tumKategoriler":
			$seo->currentTitle = _lang_titleTumKategoriler;
			$out .= generateTableBox(_lang_titleTumKategoriler, listAllCats(0), tempConfig('urunliste'));
			break;
		case "kategoriGoster":
			$out .= autoModLoad('Slider');
			//$defaultOrderBy = 'urun.stok = 0,urun.seq desc,urun.ID desc';
			$defaultOrderBy = "if(urun.resim = '' or urun.resim is null,1,0),if(urun.stok <= 0,1,0),urun.seq desc,urun.ID desc";

			//$out .= generateTableBox(breadCrumb(),itemOrder(),tempConfig('formlar'));
			$out .= generateTableBox(currentCatName() . ' Kategorileri', showCategoryPictures('KategoriList'), tempConfig('formlar'));
			if ((int) $_GET['page'] < 2)
				$out .= showCategoryBanner('body' . $langPrefix);
			if ($_GET['catID'])
				$out .= generateTableBox(_lang_titleSikcaSorularnSorular, sss(), tempConfig('bilgi_sayfalari'));

			if (function_exists('getOrderBy'))
				$order = getOrderBy();
			else
				$order = ($_GET['orderBy'] ? $_GET['orderBy'] : $defaultOrderBy);
			$baslik = ($_GET['catID'] ? breadCrumb() : dbInfo('marka', 'name', $_GET['markaID']));
			if ($_GET['fID'] && !$_GET['catID']) $baslik = $_GET['fVal'];
			$out .= generateTableBox($baslik . '', itemOrder() . showCategory($_GET['catID'], $order), tempConfig('urunliste'));
			//else $out .= generateTableBox($baslik . ' Ürünleri', itemOrder() . listCategory($_GET['catID'], $order, 'UrunListLite', 'UrunListLiteShow'), tempConfig('urunliste'));
			if ((int) $_GET['page'] < 2)
				$out .= showCategoryBanner('footer' . $langPrefix);
			break;
		case "profile":
		case "banka":
		case "affbasvuru":
			uyeKontrol();
			$seo->currentTitle = _lang_titleProfile;
			$out .= generateTableBox(_lang_titleProfile, ($_POST['data_name'] || $_POST['data_aff_web'] ? profileSubmit() : profileForm()), tempConfig('formlar'));
			break;
		case "dsbasvuru":
			uyeKontrol();
			$seo->currentTitle = _lang_titleProfile;
			$out .= generateTableBox(_lang_titleProfile, ($_POST['data_name'] || $_POST['data_aff_banka'] ? profileSubmit() : profileForm()), tempConfig('formlar'));
			break;
		case "qregister":
			$seo->currentTitle = _lang_titleRegisterForm;
			if ($_SESSION['userID']) {
				redirect(slink('profile'));
			}
			$out .= generateTableBox(_lang_titleRegisterForm, ($_POST['data_name'] ? registerSubmit() . ($_SESSION['p-code'] ? '<div style="clear:both;">&nbsp;</div>' . _lang_form_promosyonKodu . ' <strong>' . $_SESSION['p-code'] . '</strong>' : '') : quickRegisterForm()), tempConfig('formlar'));
			if ($_POST['data_name'])
				unset($_SESSION['p-code']);
			break;
		case "register":

			//if (file_exists('include/mod_FacebookConnect.php')) require_once('include/mod_FacebookConnect.php');

			if ($_GET['op'] == 'confirm') {
				$seo->currentTitle = _lang_titleRegisterOnay;
				$out .= registerConfirm();
			} else {
				$seo->currentTitle = _lang_titleRegisterForm;
				if ($_SESSION['userID']) {
					redirect(slink('profile'));
				}
				$out .= generateTableBox(_lang_titleRegisterForm, $facebookConnectLogin . '' . ($_POST['data_name'] ? registerSubmit() : registerForm()), tempConfig('formlar'));
				
			}
			break;
		case "sifre":
		case "forgotPassword":
			if ($_SESSION['userID'])
				redirect(slink('login'));
			$seo->currentTitle = _lang_titleForgotPassword;
			$out .= generateTableBox(_lang_titleForgotPassword, ($_POST['data_email'] ? forgotPasswordSubmit() : forgotPasswordForm()), tempConfig('formlar'));
			break;
		case "smsOnay":
			if (hq("select bayiStatus from user where ID='" . $_SESSION['userID'] . "'"))
				redirect('index.php');
			$seo->currentTitle = _lang_titleSMSOnay;
			$out .= generateTableBox(_lang_titleSMSOnay, ($_POST['data_email'] ? smsOnaySubmit() : smsOnayForm()), tempConfig('formlar'));
			break;
		case "tamamlandi":			
			if($_GET['page'])
			{
				if (hq("select ID from siparis where durum > 0 AND randStr = '" . $_GET['page'] . "'"))
				{
					$seo->currentTitle = lc('_lang_siparisTamamlandiTebrikler','Tebrikler, Sipariş Tamamlandı');
					$out .= generateTableBox(_lang_siparisTamamlandiTebrikler, '<strong>'.$_GET['page'].'</strong> '.lc('_lang_siparisTamamlandiBilgi','Numaralı siparişiniz başarı ile tamamlandı. Siparişinizin durumu ile ilgili tekrar bilgilendirleceksiniz.'), tempConfig('formlar'));
					$randStr = $_GET['page'];
					$out .= $_SESSION['finishPaymentTrackingJS_'.$randStr];
				}
				else
					redirect('index.php');
			}
			else if (hq("select ID from siparis where data1 = 'OK' AND toplamTutarTLx!='' AND randStr = '" . $_SESSION['randStr'] . "'")) {
				my_mysql_query("update siparis set data1='OK-checked', notYonetici = 'Pos kontrol sonrası durum set edildi. Tutarın banka panelinden kontrol edildikten sonra onaylanması gerekir.' where randStr = '" . $_SESSION['randStr'] . "'");
				$randStr = $_SESSION['randStr'];
				$_SESSION['checkPayTR_' . $randStr] = true;

				$_GET['paytype'] = hq("select odemeID from siparis where randStr = '$randStr'");
				if (!$_GET['paytype'])
					$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%paytr%' AND active = 1 order by ID desc");
				$_GET['act'] = 'satinal';
				$_GET['op'] = 'odeme';
				$odemeDurum = 1;
				$tamamlandi = true;
				$sepetTemizle = true;
				$out .= spPayment::finalizePayment();
				my_mysql_query("update siparis set durum = 1 where randStr = '" . $randStr . "'");
				my_mysql_query("update sepet set durum = 1 where randStr = '" . $randStr . "'");
			} else
				redirect('ac/satinal/adres');
			break;
		case "paketler":
			$seo->currentTitle = lc('_lang_urunPaketleri', 'Ürün Paketleri');
			$out .= generateTableBox(_lang_urunPaketleri, paketList(), tempConfig('urunliste'));
			break;
		case "paketGoster":
			$seo->currentTitle = hq("select name from urunpaket where ID='" . (int)$_GET['ID'] . "'");
			$seo->currentMetaDescription = paketUrunList((int)$_GET['ID']);
			$out .= paketIndirim((int)$_GET['ID'], '', '../../system/default/UrunListView', tempConfig('urunliste'));
			break;


		case 'kombine':
			require_once('include/mod_Kombine.php');
			$seo->currentTitle = lc('_lang_kombineUrunler', 'Kombine Ürünler');
			$out .= generateTableBox(_lang_kombineUrunler, kombineList(), tempConfig('urunliste'));
			break;
		case 'kombineGoster':
			require_once('include/mod_Kombine.php');
			$seo->currentTitle = kombineTitle();
			$out .= generateTableBox(kombineTitle(), kombineView(), tempConfig('urundetay'));
			break;
		case "sepet":
			if (isset($_GET['formerror'])) {
				$ekle .= '<div class="sepet-info mt-4">' . lc('_lang_siparisEksilBilgi', 'Sipariş sırasında eksik bilgi tespit edildi. Lütfen sipariş girişini eksiksiz olarak tamamlayın.') . '</div>';
			}
			if ($_GET['op'] == 'hizli' && !hq("select count(*) from promosyon") && !siteConfig('puanAktif'))
				redirect('ac/satinal/adres');
			$_SESSION['bakiyeOdeme'] = '';
			$seo->currentTitle = _lang_titleSepet;
			$showMenu = true;
			Sepet::sepetMenuAct();
			if (siteConfig('sepetzaman'))
				$ekle .= '<div class="sepet-sayac">' . Sepet::sepetSayac() . '</div><div class="clear"></div>';
			$out .= (function_exists('sepetOneri') ? sepetOneri() : '') . generateTableBox(_lang_titleSepet, $ekle . $msg . showBasket($showMenu), tempConfig('sepet'));
			require_once('include/mod_CatSlider.php');
			if (!siteConfig('nokasa'))
				$out .= generateTableBox(_lang_kasaOnuFirsatlari, modCatSlider(), tempConfig('sepet'));
			$sq = sepetIlgiliUrunQuery(siteConfig('sepetIlgiliUrun'));
			if($sq) 
				$out .= generateTableBox(lc('_lang_sepetIlgiliÜrünler', 'Sepetiniz ile İlgili Ürünler'), urunBlockList($sq, 'UrunListView'), tempConfig('sepet'));

			break;
		case "satinal":
			if ($_GET['devam'])
				$_SESSION['devam'] = true;
			if (!$_SESSION['devam'] && !$_SESSION['userID'] && siteConfig('uyelikZorunlu')) {
				redirect('./ac/login/satinal');
			}

			if (!basketInfo('toplamUrun', $_SESSION['randStr']))
				redirect(slink('sepet') . '?toplamUrun');

			if (siteConfig('sepetzaman'))
				$ekle = '<div class="sepet-sayac">' . Sepet::sepetSayac() . '</div><div class="clear"></div>';
			if ((basketInfo('ModulFarkiIle', $_SESSION['randStr']) <= 0 && !$_GET['sRequest'] && !$_GET['viewPopup'] && !$_GET['isAjax']))
				redirect(slink('sepet') . '?toplamTutar');

			$seo->currentTitle = _lang_titleSatinAl;
			disableCaptcha();
			if (siteConfig('minSiparis') && (hq("select sum(sepet.ytlFiyat * sepet.adet) from sepet where sepet.randStr = '" . $_SESSION['randStr'] . "'") < siteConfig('minSiparis')) && !$_SESSION['bakiyeOdeme'] && !$_SESSION['admin_isAdmin'] && !$_GET['sRequest']) {
				$out .= generateTableBox(_lang_titleSepet, '<br />' . str_replace('{%MIN_SIPARIS%}', my_money_format('%i', siteConfig('minSiparis')), _lang_minSiparisError) . '<div class="clear-space"><br /><br /></div>' . showBasket($showMenu), tempConfig('sepet'));
				$_GET['op'] = '';
			}

			if(hq("select disabled from ilceler where ID='".siparis('semt')."'"))
			{
				$out .= generateTableBox(_lang_titleSepet, '<br />' . lc('_lang_siparisSemtError','Seçtiğiniz ilçeye teslimatımız bulunmamaktadır.'). '<div class="clear-space"><br /><br /></div>' . showBasket($showMenu), tempConfig('sepet'));
				$_GET['op'] = '';
			}

			if (siteConfig('minSiparisy') && hq("select count(*) from sepet,urun where sepet.randStr = '" . $_SESSION['randStr'] . "' AND sepet.urunID = urun.ID AND urun.ydisi = 1") && (hq("select sum(sepet.ytlFiyat * sepet.adet) from sepet,urun where sepet.randStr = '" . $_SESSION['randStr'] . "' AND sepet.urunID = urun.ID AND urun.ydisi = 1") < (float)siteConfig('minSiparisy')) && !$_SESSION['bakiyeOdeme'] && !$_GET['sRequest']) {
				$kalan = ((float)siteConfig('minSiparisy') - (hq("select sum(sepet.ytlFiyat * sepet.adet) from sepet,urun where sepet.randStr = '" . $_SESSION['randStr'] . "' AND sepet.urunID = urun.ID AND urun.ydisi = 1")));
				$out .= generateTableBox(_lang_titleSepet, '<br />' . str_replace('{%MIN_SIPARIS%}', my_money_format('%i', siteConfig('minSiparisy')), lc('lang_yurtDisiSiparisUyari', 'Yurt dışından gönderilecek ürünler için asgari sepet tutarı <strong>{%MIN_SIPARIS%} TL</strong> dir.')) . ' ' . lc('_lang_yurtDisiSiparisKalanTutar', 'Siparişi tamamlayabilmek için kalan tutar : <strong>') . my_money_format('%i', $kalan) . ' ' . fiyatBirim('TL') . '</strong>.<div class="clear-space"><br /><br /></div>' . showBasket($showMenu), tempConfig('sepet'));
				$_GET['op'] = '';
			}

			if (function_exists('sepetMarkaKontrol'))
				$sepetMarkaKontrol = sepetMarkaKontrol();
			if ($sepetMarkaKontrol) {
				$out .= generateTableBox(_lang_titleSepet, '<br />' . $sepetMarkaKontrol . '<div class="clear-space"><br /><br /></div>' . showBasket($showMenu), tempConfig('sepet'));
				$_GET['op'] = '';
			}

			$randStr = $_SESSION['randStr'];
			if (($_SESSION[$randStr . '_semt'] && hq("select semt from siparis where randStr = '$randStr'") && !hq("select ID from siparis where semt = '" . $_SESSION[$randStr . '_semt'] . "' AND randStr = '$randStr'"))
				|| ($_SESSION[$randStr . '_city'] && hq("select semt from siparis where randStr = '$randStr'") && !hq("select ID from siparis where city = '" . $_SESSION[$randStr . '_city'] . "' AND randStr = '$randStr'"))
			) {
				$out .= generateTableBox('Hata', lc('_lang_semtHata', 'Farklı şehir / semt seçimi algılandı. Lütfen sipariş sırasında, site girişinde seçtiğiniz semt ve şehir adresinizi seçin veya seçim panelinden, sipariş adresinize uygun şehir / semt seçimi yaparak siparişinizi tamamlayın.'), tempConfig('sepet'));
				$_GET['op'] = '';
			}
			$catError = catError();
			if ($catError) {
				$out .= $catError;
				$_GET['op'] = '';
			}

			switch ($_GET['op']) {
				case "sil":
				case "bosalt":
				case "guncelle":
				case "adres":
					if ($_GET['isAjax']) {
						unset($_POST['data_odemeTipi']);
					}
					if (isReallyMobile())
						$siteConfig['sepet_odeme'] = 2;
					disableCaptcha();
					Sepet::sepetMenuAct();
					$redirectOdemeTipi = $_POST['data_odemeTipi'];
					unset($_POST['data_odemeTipi']);
					if ($_POST['data_lastname'] || $redirectOdemeTipi || $_GET['odeme']) $siparisAdresSubmit = siparisAdresSubmit();
					if ($_POST['data_lastname'] || $redirectOdemeTipi || $_GET['odeme']) redirect('ac/satinal/secim' . ($redirectOdemeTipi ? '?paytype=' . $redirectOdemeTipi : ''));

					$out .= (function_exists('sepetOneri') ? sepetOneri() : '') . generateTableBox(hiddenBasketTitle(), $msg . $ekle . showBasket(1), tempConfig('sepet'));
					$out .= '<script>$(\'.basket-wrap\').parent().hide();</script>';
					if (!$_SESSION['userID']) $out .= "<div class='sepet-info s-6'><a href='ac/login?back=satinal'>" . _lang_uyelikIleSatinAl . "</a></div>";
					$out .= generateTableBox('<div id="shopphp-payment-title-step1">' . _lang_titleTeslimatBilgileriniz . '</div>', '<div id="shopphp-payment-body-step1" class="shopphp-payment-body">' . $msg . ($_POST['data_lastname'] ? $siparisAdresSubmit : siparisAdresForm()) . '</div>', tempConfig('formlar'));

					if ($redirectOdemeTipi) {
						redirect('ac/satinal/secim?paytype=' . $redirectOdemeTipi);
					}
					enableCaptcha();
					break;
				case "secim":
				case 'odeme':
					orderFormCheck();
					$out .= '<style>.basket-button,.discount-coupon { display:none; }</style>';
					$out .= generateTableBox(hiddenBasketTitle(), $msg . $ekle . showBasket(1), tempConfig('sepet'));
					$out .= '<script>$(\'.basket-wrap\').parent().hide();</script>';
					if (!$_SESSION['bakiyeOdeme'] && (siteConfig('sepet_odeme') != '3')) {
						$q = my_mysql_query("select * from siparis where randStr = '" . $_SESSION['randStr'] . "'");
						$d = my_mysql_fetch_array($q);
						$adresForm = '<div class="vfContainer">' . generateTableBox(_lang_titleAdresBilgileriniz, viewForm(getSiparisForm(), $d, '', ''), tempConfig('formlar')) . '</div>';
					}
					if (isset($_GET['paytype'])) {
						if (!hq("select count(*) from sepet where durum = 0 AND randStr = '".$_SESSION['randStr']."'"))
							redirect(slink('sepet') . '?toplamUrun');
						if ($_GET['paytype'] == 'auto')
							$_GET['paytype'] = $_SESSION['paytype'];
						$ccMod = banka('paymentModulURL');
						if ($ccMod) {
							require_once($ccMod);
							$ccPayType = '<script>var modMainPrice = \'' . mf(basketInfo('ModulFarkiIle')) . ' ' . fiyatBirim('TL') . '\';</script>';
							$ccPayType .= '<style>tr.pesin td,tr.pesin.active td { background-color: ' . banka('bcolor') . ' !important; color:' . banka('fcolor') . ' !important; } .shopphp-payment-body tr.pesin .radius-table { border-color:' . banka('bcolor') . ' !important; } </style>';
							$ccPayType .= payment();
							if ($_GET['isAjax']) {
								if (function_exists('finishPaymentTrackingJS')) $ccPayType .= finishPaymentTrackingJS();
								exit('<div><div id="shopphp-payment-body-step3">' . $ccPayType . '</div></div>');
							}
						} else
							$out .= '<span class="error">Hata : ' . $ccMod . ' bulunamadı.</span>';
					}
					$out .= generateTableBox(_lang_titleOdemeSekliniz, '<div class="shopphp-payment-body">' . $msg . siparisOdemeSecim() . '</div>', tempConfig('formlar')) . $adresForm;
					break;
			}
			break;
		case '404':
			$e404ID = hq("select ID from pages where e404 = 1 limit 0,1");
			if ($e404ID)
				$_GET['ID'] = $e404ID;
			else
				exit();
		case "showPage":
			$out .= '<div class="PageBody">' . showPage($_GET['ID']) . '</div>';
			break;
		case "showKeyResult":
			$out .= '<div class="PageBody">' . showKeyResult($_GET['seID']) . '</div>';
			$out .= generateTableBox(_lang_ilgiliUrunler, seoIlgiliUrunList(), tempConfig('urunliste'));
			break;
		case "showUserOrders":
			uyeKontrol();
			$seo->currentTitle = _lang_titleShowOrders;
			tarihFix('start');
			tarihFix('finish');
			foreach ($_POST as $k => $v) $d[str_replace('data_', '', $k)] = $v;
			$out .= generateTableBox(_lang_titleSorgula, generateForm(getSortForm(), $d, '', ''), tempConfig('formlar'));
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showUserOrder(), tempConfig('sepet'));
			if ($_GET['sn']) {
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme, sozlemseCover('', Sepet::sozlesme($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme2, sozlemseCover('', Sepet::sozlesme2($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme3, sozlemseCover('', Sepet::sozlesme3($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
			}
			$out .= generateTableBox(_lang_titleShowOrders, listUserOrders(), tempConfig('sepet'));
			break;
		case "iptal":
			if (isset($_GET['sn']) && $_GET['sn'] != 0 && $_GET['sn'] != '' && !hq("select ID from siparis where userID = '" . $_SESSION['userID'] . "' AND randStr = '" . $_GET['sn'] . "'")) {
				$out .= generateTableBox(_lang_form_iptalNeden, '<div class="single-message">Hata : Kullanıcı ve sipariş no uyumsuzluğu tespit edildi.</div>', tempConfig('formlar'));
			} else if ($_POST['data_message'] && ((int)hq("select durum from siparis where (durum = 1 OR durum = 2) AND userID = '" . $_SESSION['userID'] . "' AND randStr = '" . $_GET['sn'] . "'"))) {
				$mailAdmin = new spPaymentMail();
				$mailAdmin->siparisID = $_GET['sn'];
				$mailAdmin->template = 'Iptal_Talebi';
				$mailAdmin->to = siteConfig('adminMail');
				$mailAdmin->mergeArray = array('MESAJ' => (_lang_form_iptalNeden . ' :<br/>- ' . strip_tags($_POST['data_message'])));
				$mailAdmin->send();
				my_mysql_query("update siparis set notAlici = concat(notAlici,'\n" . addslashes($_POST['data_message']) . "'), durum = 90 where durum > 0 AND durum < 90 AND randStr = '" . $_GET['sn'] . "' && userID = '" . $_SESSION['userID'] . "'");
				my_mysql_query("update sepet set durum = 90 where (durum = 1 OR durum = 2) AND randStr = '" . $_GET['sn'] . "' AND userID = '" . $_SESSION['userID'] . "'");

				$out .= generateTableBox(_lang_form_iptalNeden, '<div class="single-message">' . _lang_form_iptalOK . '</div>', tempConfig('formlar'));
			} else if (((int)hq("select durum from siparis where durum = 90 AND userID = '" . $_SESSION['userID'] . "' AND randStr = '" . $_GET['sn'] . "'"))) {
				$msg = '<div class="single-message">' . _lang_form_iptalOK . '</div>';
				$out .= generateTableBox(lc('_lang_form_iptalTalebi', 'Sipariş İptal Talebi'), $msg, tempConfig('formlar'));
			} else
				$out .= generateTableBox(_lang_form_iptalNeden, _lang_form_iptalBilgi . '<div class="clear-space">&nbsp;</div>' . generateForm(getIptalForm(), $d, '', ''), tempConfig('formlar'));
			break;

		case "degistir":

			$now = time();
			$then = strtotime(hq("select tarih from siparis where randStr = '" . $_GET['sn'] . "'"));
			$difference = $now - $then;
			$days = floor($difference / (60 * 60 * 24));

			$toplamTutarTL = hq("select toplamTutarTL from siparis where (durum = 2) AND randStr = '" . $_GET['sn'] . "' && userID = '" . $_SESSION['userID'] . "'");
			if ($toplamTutarTL && $days < 15) {
				my_mysql_query("update user set bakiye = (bakiye + " . (float) $toplamTutarTL . ") where ID='" . $_SESSION['userID'] . "'");
				my_mysql_query("update siparis set durum = 89 where (durum = 2) AND randStr = '" . $_GET['sn'] . "' && userID = '" . $_SESSION['userID'] . "'");
				my_mysql_query("update sepet set durum = 89 where (durum = 2) AND randStr = '" . $_GET['sn'] . "' && userID = '" . $_SESSION['userID'] . "'");

				$mailAdmin = new spPaymentMail();
				$mailAdmin->siparisID = $_GET['sn'];
				$mailAdmin->template = 'Degisim_Talebi';
				$mailAdmin->to = siteConfig('adminMail');
				$mailAdmin->mergeArray = array();
				$mailAdmin->send();
				redirect(slink('showOrders'));
			} else
				$out = 'Hata oluştu.';
			//	break;
		case "showOrders":
		case "shows":			
			$seo->currentTitle = _lang_titleShowOrders;
			uyeKontrol();
			tarihFix('start');
			tarihFix('finish');
			foreach ($_POST as $k => $v) $d[str_replace('data_', '', $k)] = $v;
			$out .= generateTableBox(_lang_titleSorgula, '<div id="sort-form">' . generateForm(getSortForm(), $d, '', '') . '</div>', tempConfig('formlar'));
			if ($_GET['sn']) {
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliKargoBilgileriniz, showCargoInfo(), tempConfig('sepet'));
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showOrder(false) . (function_exists('showInvoice') ? showInvoice($_GET['sn']) : ''), tempConfig('sepet'));
				//	$out .= generateTableBox(lc('_lang_urunKodlariniz', 'Ürün Kodlarınız'), listCodes(), tempConfig('sepet'));
				$q = my_mysql_query("select * from siparis where randStr= '" . $_GET['sn'] . "'");
				$s = my_mysql_fetch_array($q);
				$out .= '<div class="vfContainer">' . generateTableBox($_GET['sn'] . ' ' . _lang_titleAdresBilgileriniz, viewForm(getSiparisForm(), $s, '', ''), tempConfig('formlar')) . '</div>';
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme, sozlemseCover('', Sepet::sozlesme($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme2, sozlemseCover('', Sepet::sozlesme2($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_pageSiparisSozlesme3, sozlemseCover('', Sepet::sozlesme3($_GET['sn'], $_GET['email'])), tempConfig('formlar'));
			}
			if(isReallyMobile() && 1==2)
				$out .= generateTableBox(_lang_orderOncekiSiparisleriniz, listOrders(), tempConfig('sepet'));
			else
			{
				include_once('include/mod_Siparisler.php');
				if(function_exists('siparisListe')) 
					$out .= generateTableBox(_lang_orderOncekiSiparisleriniz, siparisListe(), tempConfig('sepet'));
				else
					$out .= generateTableBox(_lang_orderOncekiSiparisleriniz, listOrders(), tempConfig('sepet'));	
			}



			break;
		case 'kargoTakip':
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliKargoBilgileriniz, showCargoInfo(), tempConfig('sepet'));
			break;
		case "showCodes":
			$seo->currentTitle = _lang_titleOnayliKuponlar;
			uyeKontrol();
			$out .= generateTableBox($seo->currentTitle, listCodes(), tempConfig('sepet'));
			break;
		case "tekliflerim":
			require_once('include/mod_Teklif.php');
			$seo->currentTitle = _lang_titleTekliflerim;
			uyeKontrol();
			if ($_GET['sn'])
				$out .= generateTableBox($_GET['sn'] . ' ' . _lang_teklifNumaraliTeklif, showOffer(), tempConfig('sepet'));
			$out .= generateTableBox(_lang_teklifKaydedilmisTeklifleriniz, listOffers(), tempConfig('sepet'));
			break;
		case "reOrder":
			uyeKontrol();
			addOrderToBasket($_GET['sn']);
			$_GET['act'] = 'sepet';
			$out .= generateTableBox(_lang_ReOrderSepetim, $_GET['sn'] . ' ' . _lang_noluSiparisSepetinizeEklendi . showBasket(true), tempConfig('sepet'));
			break;
		case "havaleBildirim":
			$showForm = true;
			if ($_POST['data_sn'] && hq("select ID from siparis where email='" . $_POST['data_email'] . "' AND randStr='" . $_POST['data_sn'] . "'")) {
				$_GET['sn'] = $_POST['data_sn'];
				$showForm = false;
			} else if ($_POST['data_sn'])
				$error = _lang_hataHavaleBildirimHataliGiris;
			$seo->currentTitle = _lang_titleHavaleBildirimFormu;
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliHavaleBildirimFormu, generateHavaleForm(), tempConfig('sepet'));
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showOrder(), tempConfig('sepet'));
			if ($showForm)
				$out .= generateTableBox(_lang_titleOdemeOnayiBekleyenSiparisleriniz, ($_SESSION['userID'] ? listOrders() : $error . siparisTakip()), tempConfig('sepet'));
			break;
		case "hataBildirim":
			$out .= checkLoginStatus();
			$seo->currentTitle = _lang_titleSiparisHataBildirim;
			uyeKontrol();
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showOrder(), tempConfig('sepet'));
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSorunBildirimMesajListesi, generateHataMesajForm(), tempConfig('formlar'));
			$out .= generateTableBox($_GET['sn'] . ' ' . _lang_orderNumaraliSorunBildirimFormu, generateHataForm(), tempConfig('formlar'));
			$out .= generateTableBox(_lang_titleGonderimiYapilanSiparisleriniz, listOrders(), tempConfig('sepet'));
			break;
		case "iletisim":
			$seo->currentTitle = _lang_titleMusteriHizmetleri;
			$out .= '<div id="sp-iletisim-form"><div class="col col-md-6">';
			$out .= generateTableBox(lc('_lang_iletisimFormu', 'İletişim Formu'), ($_POST['data_message'] ? contactFormSubmit() : contactForm()) . '<div class="clearfix"></div>', tempConfig('formlar'));
			$out .= '</div><div class="col col-md-6">' . generateTableBox(lc('_lang_iletisimBilgilerimiz', 'İletişim Bilgilerimiz'), '<div class="clearfix"></div>' . dbInfo('pages', 'body' . $langPrefix, 4), tempConfig('formlar')) . '<div class="clearfix"></div>' . siteConfig('google_map') . '</div></div><div class="clearfix">&nbsp;</div>';
			if ($_POST['data_subject']) {
				$_POST['data_tarih'] = date('Y-m-d H:i:s');
				insertToDb('iletisim');
			}
		//	$out .= generateTableBox(_lc_iletisimMesajlarim, contactMsgList(), tempConfig('formlar'));
			break;
		case "sss":
			$seo->currentTitle = _lang_titleSikcaSorularnSorular;
			$out .= generateTableBox(_lang_titleSikcaSorularnSorular, sss(), tempConfig('bilgi_sayfalari'));
			break;
			case "sss":
				$seo->currentTitle = _lang_titleSikcaSorularnSorular;
				$out .= generateTableBox(_lang_titleSikcaSorularnSorular, sss(), tempConfig('bilgi_sayfalari'));
				break;
		case "arama":
		case "Arama":
			$seo->currentTitle = _lang_titleDetayliArama . ' ' . stripslashes($_GET['str']);
			$out .= generateTableBox(hiddenSearchTitle(), searchForm(), tempConfig('formlar'));
			$out .= generateTableBox(_lang_titleSecimiDaralt, searchCatList($_GET['str']), tempConfig('formlar'));
			$out .= generateTableBox(_lang_titleAramaSonuclari, searchResults(), tempConfig('urunliste'));
			$out .= '<div class="clear-space"></div>';
			if (!$shopphp_demo)
				$out .= generateTableBox(_lang_titlecokArananlar, topResults(), tempConfig('formlar'));
			$out .= generateTableBox(_lang_titleEtiket, topSearchResults(), tempConfig('formlar'));

			break;
		case 'etiket':
				$etiket = explode(',',hq("select etiket from urun where etiket like '%|" . $_GET['str'] . "%' AND active=1"));
				foreach($etiket as $e)
				{
					list($a,$b) = explode('|',$e);  
					if($b == $_GET['str'])
					$title = tr_ucfirst($a,'utf-8');  
				}
				$out .= generateTableBox($title, urunList("select * from urun where etiket like '%|" . $str . "%' AND active = 1 order by seq desc,ID desc"), tempConfig('sepet'));
			break;
		case "siparistakip":
		case "siparis":
			if ($_SESSION['userID'] && !$_POST['data_sn']) {
				redirect(slink('shows'));
			}
			$seo->currentTitle = _lang_titleSiparisTakibi;
			if ($_POST['data_sn']) {
				$out .= generateTableBox($_POST['data_sn'] . ' ' . _lang_orderNumaraliSiparisBilgileriniz, showOrder(true), tempConfig('sepet'));
				//$out .= generateTableBox(lc('_lang_urunKodlariniz', 'Ürün Kodlarınız'), listCodes(), tempConfig('sepet'));
			}
			$out .= generateTableBox(_lang_titleSiparisTakibi, siparisTakip() . '<div style="clear:both;">&nbsp;</div>' . dbInfo('pages', 'body', 7), tempConfig('formlar'));
			break;
		case "kuponOnay":
			$out .= generateTableBox('Kupon Onay Formu', kuponOnay(), tempConfig('formlar'));
			if ($_POST['data_code'])
				$out .= generateTableBox($_POST['data_code'] . _lang_titleKuponKoduDogrulama, kuponOnayList(), tempConfig('sepet'));
			$out .= generateTableBox(_lang_titleOnayliKuponlar, listKupon(), tempConfig('formlar'));
			break;
		case "adres":
			uyeKontrol();
			$title = 'Adres Ekle';
			switch ($_GET['op']) {
				case 'adresDuzenle':
					$title = _lang_titleAdresDuzenle;
				case 'adresEkle':
					$out .= generateTableBox($title, ($_POST['data_baslik'] ? adresEkleFormSubmit() : adresEkleForm()), tempConfig('formlar'));
					break;
				case 'adresSil':
					my_mysql_query("delete from useraddress where userID='" . (int) $_SESSION['userID'] . "' AND ID='" . (int) $_GET['adresID'] . "'");
					break;
			}
			$out .= generateTableBox(_lang_titleKayitliAdreslerim, listAddresses(), tempConfig('formlar'));
			break;
		case "listNews":
		case "haber":
			$seo->currentTitle = _lang_titleHaberler;
			$out .= generateTableBox(_lang_titleHaberler, haberList(null, null), tempConfig('bilgi_sayfalari'));
			break;
		case "showNews":
			$seo->currentTitle = hq("select Baslik$langPrefix from haberler where ID= '" . $_GET['ID'] . "'");
			$out .= generateTableBox('<a href="' . slink('haber') . '">' . _lang_titleHaberler . '</a> &raquo; ' . $seo->currentTitle, haberShow($_GET['ID']), tempConfig('bilgi_sayfalari'));
			break;
		case "markaList":
			$seo->currentTitle = _lang_markalar . ($_GET['s'] ? ' ( ' . strtoupper(addslashes($_GET['s'])) . ' )' : '');
			$out .= generateTableBox($seo->currentTitle, '<div class="spBrandList">' . simpleBrandList(addslashes($_GET['s'])) . '</div>', tempConfig('bilgi_sayfalari'));
			break;
		case "listArticles":
		case "showArticles":
		case "showBlog":
		case "blog":
		case "makale":
			if ($_GET['ID']) {
				$seo->currentTitle = dbInfo('makaleler','Baslik',$_GET['ID']);
				$catID = hq("select catID from makaleler where ID= '" . $_GET['ID'] . "'");
				$out .= generateTableBox(_lang_titleMakaleler . ' &raquo; <a href="' . makaleKategoriLink($catID) . '">' . dbInfo('makalekategori','name',$catID). '</a> &raquo; ' . $seo->currentTitle, makaleShow($_GET['ID']), tempConfig('bilgi_sayfalari'));
				$out .= generateTableBox('Yorumlar', showArticleComments($_GET['ID']), tempConfig('bilgi_sayfalari'));
			} else {
				$seo->currentTitle = _lang_titleMakaleler;
				$out .= generateTableBox(_lang_titleMakaleler, makaleList(10), tempConfig('bilgi_sayfalari'));
			}
			break;
		case "makaleListe":
		case "listArticles":
			if ($_GET['mcatID']) {
				$seo->currentTitle = hq("select name from makalekategori where ID='" . $_GET['mcatID'] . "'");
				$out .= generateTableBox(_lang_titleMakaleler . ' &raquo; ' . $seo->currentTitle, makaleList(), tempConfig('bilgi_sayfalari'));
			} else {
				$seo->currentTitle = _lang_titleMakaleler;
				$out .= generateTableBox(_lang_titleMakaleler, makaleList(10), tempConfig('bilgi_sayfalari'));
			}
			$out .= articlePager();
			break;
		case "galleryList":
			$seo->currentTitle = hq("select name from modgallery_cat where ID='" . $_GET['gcatID'] . "'");
			$out .= generateTableBox(_lang_titleGaleri . ' &raquo; ' . $seo->currentTitle, galleryShow($_GET['gcatID']), tempConfig('bilgi_sayfalari'));
			break;
		case "showSession":
			//$out .= generateTableBox('Session Debug',showSession(),tempConfig('formlar'));
			break;
		case "makalelerim":
			uyeKontrol();
			$seo->currentTitle = _lang_titleMakaleler;
			switch ($_GET['op']) {
				case 'makaleDuzenle':
					$makaleLink = makaleLink((int) $_GET['mID']);
					$viewLink = '<div><a target="_blank" href="' . $makaleLink . '"><strong>Makale görünümü için tıklayın.</strong></a></div><br />';
				case 'makaleEkle':
					$out .= generateTableBox(_lang_titleMakaleler, ($_POST['data_name'] ? makaleEkleFormSubmit() : $viewLink . makaleEkleForm()), tempConfig('formlar'));
					break;
				default:
					$out .= generateTableBox(_lang_titleMakaleler, simpleMakaleListEdit(0), tempConfig('urunliste')) . '<br>';
					break;
			}
			break;
		case "urunlerim":
			uyeKontrol();
			$seo->currentTitle = _lang_titleUrunlerim;
			switch ($_GET['op']) {
				case 'urunDuzenle':
					$urunLink = urunLink(urun());
					$viewLink = '<div><a target="_blank" href="' . $urunLink . '"><strong>' . _lang_urunCanliGorunumuIcınTiklayin . '</strong></a></div><br />';
				case 'urunEkle':
					$out .= generateTableBox(_lang_titleUrunlerim, ($_POST['data_name'] ? urunEkleFormSubmit() : $viewLink . urunEkleForm()), tempConfig('formlar'));
					break;
				default:
					$out .= generateTableBox(_lang_urunlerim, urunlerimList(), tempConfig('urunliste')) . '<br>';
					break;
			}
			break;
		default:
			$noindex = 1;
			$out = 'Hatalı İstek veya Modül Kurulu Değil : ' . debugArray($_GET) . '|' . $_SERVER['REQUEST_URI'];
			break;
	}
}
$out .= actFooter();
$PAGE_OUT = processOut($out);
$seo->setPageHeader();
if (!$_GET['viewPopup'])
	include('templates/' . siteConfig('templateName') . '/temp.php');
else {
	if (file_exists('templates/' . siteConfig('templateName') . '/view.php'))
		include('templates/' . siteConfig('templateName') . '/view.php');
	else
		include('view.php');
}

if ($debugBackTrace) {
	//echo debugArray($_SESSION);
	echo '<div style="width:100%; clear:both;"><hr /></div>';
	echo 'toplam :' . $totalQry . '<br><br><br>		' . $totalQryStr;
}
if (hq("select ID from siparis where randStr = '" . $_SESSION['randStr'] . "' AND durum > 0")) {
	setRandStr();
	redirect(slink('sepet'));
}
my_mysql_close($baglanti);
exit();