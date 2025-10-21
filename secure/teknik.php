<?php
@set_time_limit(0);
$title = 'Teknik İşlemler';
$apiNumber = 'ONyfrW1w72FrdveY0n9Yyip/MwMA2UG2GZr0eWx/Qj0=';
$editUTF8OK = $editUTF8Skip = 0;

function changeFileToUTF8($v)
{
	global $editUTF8OK, $editUTF8Skip;
	if (!is_file($v))
		return;
	$file = file_get_contents($v);
	if (!isUTF8($file)) {
		file_put_contents($v, iconv('iso-8859-9', 'utf-8', $file));
		$editUTF8OK++;
	} else
		$editUTF8Skip++;
}
function changeDirToUTF8($v)
{
	$dirArray = scandir($v);
	foreach ($dirArray as $vn) {
		$vx = $v . '/' . $vn;
		changeFileToUTF8($vx);
	}
}
function updateUrunResim($url, $ID, $field, $name = '')
{
	global $siteDizini;
	if (!$name) {
		$name = hq("select name from urun where ID='$ID' limit 0,1");
	}
	$resimLocation = seoFix($name) . (str_replace('resim', '', $field)) . '-' . $ID . '.jpg';
	XMLdownloadFile($url, '../images/urunler/', $resimLocation);
	my_mysql_query("update urun set $field = '$resimLocation' where ID='$ID' limit 1");
	return adminInfov5('<strong>' . $name . ' (' . $ID . ')</strong> ürün ' . $field . ' <strong>' . $resimLocation . '</strong> (' . $url . ') ile güncellendi.');
}

function buildAutoBreadCrumb($ID)
{
	$idPath = hq("select idPath from kategori where ID='" . $ID . "'");
	$q = my_mysql_query('select ID from kategori where idPath like \'%' . $idPath . '%\' order by namePath');
	while ($d = my_mysql_fetch_array($q)) {
		$breadCrumb = generateBreadCrumb('', $d['ID']);
		unset($breadCrumbFixed);
		for ($i = (sizeof($breadCrumb) - 1); $i >= 0; $i--) {
			$breadCrumbFixed[] = $breadCrumb[$i];
		}
		$breadCrumb = $breadCrumbFixed;
		$idPath = implode("/", $breadCrumb);
		for ($i = 0; $i < sizeof($breadCrumb); $i++) $breadCrumb[$i] = hq("select name from kategori where ID='" . $breadCrumb[$i] . "'");
		$namePath = implode("/", $breadCrumb);
		$level = count(explode("/", $idPath));
		my_mysql_query("update kategori set level = '" . $level . "' , idPath = '" . $idPath . "' , namePath = '" . addslashes($namePath) . "' where ID='" . $d['ID'] . "'");
		//echo $namePath.':'.$d['ID'].'<br />';
	}
}

if ($shopphp_demo && $_GET['act']) {
	echo v5Admin::adminHeader();
	echo v5Admin::fullBlock('Teknik İşlemler', adminWarnv5('Güvenlik nedeniyle teknik işlemler devre dışıdır.'));
} else {
	$tempInfo = adminWarnv5('<strong>*Önemli* </strong>Teknik işlemlerden <strong>yapılan işlemler geri alınamaz</strong>. Tüm işlemlerde mutlaka <a href="s.php?f=yedekdosya.php" target="_blank">site</a> ve <a href="s.php?f=yedek.php" target="_blank">veri tabanı</a> yedeği almanız önerilir.');
	switch ($_GET['act']) {
		case 'breadcrumb':
			//my_mysql_query("update urun set showCatIDs = ''");
			@set_time_limit(0);
			//error_reporting(E_ALL);
			$cat = 0;
			$q = my_mysql_query("select ID from kategori order by namePath");
			while ($d = my_mysql_fetch_array($q)) {
				buildAutoBreadCrumb($d['ID']);
				$cat++;
			}
			$urun = 0;
			$q = my_mysql_query("select ID from urun order by showCatIDs");
			while ($d = my_mysql_fetch_array($q)) {
				updateUrunShowCatIDs($d['ID']);
				$urun++;
			}
			$tempInfo .= adminInfov5("Toplam <strong>$urun</strong> ürün ve <strong>$cat</strong> kategori güncellendi.");
			if ($_GET['act'] == 'remove-empty-cats') {
				$q = my_mysql_query("select * from kategori where active = 1");
				while ($d = my_mysql_fetch_array($q)) {
					if (!hq("select count(*) from urun where catID='" . $d['ID'] . "' OR showCatIDs like '%|" . $d['ID'] . "|%'"))
						my_mysql_query("update kategori set active = 0 where ID='" . $d['ID'] . "' limit 1");
				}
				$q = my_mysql_query("select * from kategori where active = 0");
				while ($d = my_mysql_fetch_array($q)) {
					if (!hq("select count(*) from urun where catID='" . $d['ID'] . "' OR showCatIDs like '%|" . $d['ID'] . "|%'"))
						my_mysql_query("update kategori set active = 1 where ID='" . $d['ID'] . "' limit 1");
				}
			}
			my_mysql_query("update urun set userGroup = '' where userGroup is null");
			break;
		case 'updatepics-bingall':
			$q = my_mysql_query("select ID,name from urun where active = 1 AND resim = ''");
			while ($d = my_mysql_fetch_array($q)) {
				$url = 'http://api.bing.net/json.aspx?AppId=' . $apiNumber . '&Query=' . urlencode($d['name']) . '&Sources=Image&Version=2.2&Market=en-us&Adult=Strict&Image.Count=1&Image.Offset=0&JsonType=raw';
				$json = file_get_contents($url);
				$data = json_decode($json);
				$first = $data->SearchResponse->Image->Results;
				$firstURL = $first[0];
				$tempInfo .= updateUrunResim($firstURL->Url, $d['ID'], 'resim', $d['name']);
			}
		case 'updatepics-bing':
			if ($_POST['catID']) {
				if ($_POST['catID'] == $_POST['pcatID']) {
					foreach ($_POST as $k => $v) {
						if (substr($k, 0, 7) == 'picarr_') {
							list($a, $ID) = explode('_', $k);
							$i = 1;
							foreach ($v as $url) {
								$tempInfo .= updateUrunResim($url, $ID, 'resim' . ($i > 1 ? $i : ''));
								$i++;
							}
						}
					}
				} else {
					$pout .= '<input type="hidden" name="pcatID" value="' . $_POST['catID'] . '">';
					$q = my_mysql_query("select ID,name from urun where active = 1 AND (catID='" . $_POST['catID'] . "' OR showCatIDs like '%|" . $_POST['catID'] . "|%') AND resim = ''");
					while ($d = my_mysql_fetch_array($q)) {
						$pout .= '<span class="st-labeltext" style="white-space:nowrap; font-weight:bold;">' . $d['name'] . ' : </span><br /><br />';
						$url = 'http://api.bing.net/json.aspx?AppId=' . $apiNumber . '&Query=' . urlencode($d['name']) . '&Sources=Image&Version=2.2&Market=en-us&Adult=Strict&Image.Count=5&Image.Offset=0&JsonType=raw';
						$json = file_get_contents('http://ajax.googleapis.com/ajax/services/search/images?imgsz=medium|large|xlarge&v=1.0&q=' . urlencode($d['name']));
						$data = json_decode($json);
						$i = 0;
						$pout .= '<table style="width:100%;"><tr>';
						foreach ($data->SearchResponse->Image->Results as $result) {
							if ($i >= 5) break;
							if ($result->url)
								$pout .= '<td style="width:25%;" valign="top"><input type="checkbox" name="picarr_' . $d['ID'] . '[]" value="' . $result->Url . '" id="pic_' . $d['ID'] . '_' . $i . '"><br /><label for="pic_' . $d['ID'] . '_' . $i . '"><a href="' . $result->Url . '" target="_blank" title="' . strip_tags(utf8fix($result->title)) . '"><img src="' . $result->Url . '" style="width:80%;" alt=""/></label></td>';
							$i++;
						}
						$pout .= '</tr></table><div style="clear:both">&nbsp;</div><hr size="1" color="#eee"><div style="clear:both">&nbsp;</div>' . "\n";
					}
				}
			}
			break;
		case 'updatepics-googleall':
			$q = my_mysql_query("select ID,name from urun where active = 1 AND resim = ''");
			while ($d = my_mysql_fetch_array($q)) {
				$url = 'https://www.googleapis.com/customsearch/v1?cx=005819046430719673548:qzahlnoxtdu&key=AIzaSyAV4mEd1tcYNgKgCCr2XdUDKKDkJYPnLRk&imgsz=large|xlarge&v=1.0&q=' . urlencode($d['name']);
				$json = file_get_contents($url);
				$data = json_decode($json);
				$first = $data->items;
				$firstURL = $first[0];
				$tempInfo .= updateUrunResim($firstURL->pagemap->cse_image[0]->src, $d['ID'], 'resim', $d['name']);
			}
		case 'updatepics-google':
			if ($_POST['catID']) {
				if ($_POST['catID'] == $_POST['pcatID']) {
					foreach ($_POST as $k => $v) {
						if (substr($k, 0, 7) == 'picarr_') {
							list($a, $ID) = explode('_', $k);
							$i = 1;
							foreach ($v as $url) {
								$tempInfo .= updateUrunResim($url, $ID, 'resim' . ($i > 1 ? $i : ''));
								$i++;
							}
						}
					}
				} else {
					$pout .= '<input type="hidden" name="pcatID" value="' . $_POST['catID'] . '">';
					$q = my_mysql_query("select ID,name from urun where active = 1 AND (catID='" . $_POST['catID'] . "' OR showCatIDs like '%|" . $_POST['catID'] . "|%') AND resim = ''");
					while ($d = my_mysql_fetch_array($q)) {
						$pout .= '<span class="st-labeltext" style="white-space:nowrap; font-weight:bold;">' . $d['name'] . ' : </span><br /><br />';

						$url = 'https://www.googleapis.com/customsearch/v1?cx=005819046430719673548:qzahlnoxtdu&key=AIzaSyAV4mEd1tcYNgKgCCr2XdUDKKDkJYPnLRk&imgsz=large|xlarge&v=1.0&q=' . urlencode($d['name']);
						$json = file_get_contents($url);

						$data = json_decode($json);
						$i = 0;
						$pout .= '<table style="width:100%;"><tr>';
						foreach ($data->items as $result) {

							$resim = $result->pagemap->cse_image[0]->src;
							if ($i >= 5) break;
							if ($resim)
								$pout .= '<td style="width:25%;" valign="top"><input type="checkbox" name="picarr_' . $d['ID'] . '[]" value="' . $resim . '" id="pic_' . $d['ID'] . '_' . $i . '"><br /><label for="pic_' . $d['ID'] . '_' . $i . '"><a href="' . $resim . '" target="_blank" title="' . strip_tags(utf8fix($result->title)) . '"><img src="' . $resim . '" style="width:80%;" alt=""/></label></td>';
							$i++;
						}
						$pout .= '</tr></table><div style="clear:both">&nbsp;</div><hr size="1" color="#eee"><div style="clear:both">&nbsp;</div>' . "\n";
					}
				}
			}
			break;
		case 'repairdb':
			$rs2 = my_mysql_query("show tables");
			while ($arr2 = my_mysql_fetch_array($rs2)) {
				if ($arr2[0] != 'cache' && $arr2[0] != 'iller' && $arr2[0] != 'odemeDurum');
				my_mysql_query("delete from $arr2[0] where ID=0");
				my_mysql_query("DELETE FROM $arr2[0] WHERE ID IN (SELECT ID	FROM $arr2[0] GROUP BY ID HAVING COUNT(*) > 1");
				my_mysql_query("ALTER TABLE $arr2[0] DROP INDEX IF EXISTS `PRIMARY`,ADD PRIMARY KEY(`ID`)");
				my_mysql_query("ALTER TABLE $arr2[0] ADD PRIMARY KEY (`ID`)");
				my_mysql_query("ALTER TABLE $arr2[0] CHANGE `ID` `ID` INT(11) NOT NULL AUTO_INCREMENT");
				my_mysql_query("ALTER TABLE $arr2[0] MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT");
				my_mysql_query("ALTER TABLE $arr2[0] ENGINE=INNODB");
				my_mysql_query("ALTER TABLE $arr2[0] CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
				$q = my_mysql_query("repair table $arr2[0]");


				$d = my_mysql_fetch_array($q);
				$tempInfo .= adminInfov5('<strong>' . $arr2[0] . '</strong> tablosuna tamir konutu gönderildi. <strong>(' . $d['Msg_text'] . ')</strong>');
			}

			$checkArray = array('ozellik1detay', 'ozellik2detay', 'ozellik3detay', 'ozellik4detay', 'ozellik5detay', 'amazon_asin', 'amazon_var_id', 'ozellik1', 'ozellik2', 'ozellik3', 'ozellik4', 'ozellik5', 'PCToplama', 'tarihFirsatOK', 'filtre_gg', 'deneme', 'baskasi', 'barkodNo');
			foreach ($checkArray as $c) {
				if (!hq("select ID from urun where $c != '' limit 0,1"))
					my_mysql_query("ALTER TABLE `urun` DROP `$c`");
			}
			my_mysql_query("update urun set userGroup = '' where userGroup is null");
			$rs2 = my_mysql_query("show tables");
			while ($arr2 = my_mysql_fetch_array($rs2)) {
				my_mysql_query("ALTER TABLE $arr2[0] CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
				if (hq("select ID from  $arr2[0] order by ID desc limit 0,1"))
					my_mysql_query("ALTER TABLE $arr2[0] AUTO_INCREMENT = " . hq("select (ID + 1) from  $arr2[0] order by ID desc limit 0,1"));
				$tempInfo .= adminInfov5('<strong>' . $arr2[0] . '</strong> tablosu çoklu dile uygun hale getirildi.');
			}

			break;
		case 'repair-basket':
			$q = my_mysql_query("select siparis.durum,siparis.randStr from siparis,sepet where siparis.randStr = sepet.randStr AND siparis.durum != sepet.durum group by siparis.randStr");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("update sepet set durum = '" . $d['durum'] . "' where randStr = '" . $d['randStr'] . "'");
			}
			$tempInfo .= adminInfov5('Sepet sipariş durum değerleri güncellendi.');
			break;
		case 'optimizedb':
			$rs2 = my_mysql_query("show tables");
			while ($arr2 = my_mysql_fetch_array($rs2)) {

				$q = my_mysql_query("SHOW INDEX FROM `$arr2[0]`");
				while ($d = my_mysql_fetch_array($q)) {
					my_mysql_query("ALTER TABLE  `$arr2[0]` DROP INDEX  " . $d['Key_name'] . "");
				}
				my_mysql_query("ALTER TABLE $arr2[0] ROW_FORMAT=DYNAMIC");
				$q = my_mysql_query("optimize table `$arr2[0]`");
				my_mysql_query("ALTER TABLE $arr2[0] CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
				$d = my_mysql_fetch_array($q);
				$tempInfo .= adminInfov5('<strong>' . $arr2[0] . '</strong> tablosuna optimize konutu gönderildi. <strong>(' . $d['Msg_text'] . ')</strong>');
			}

			$indexes = 'alarmListe:userID 
alarmListe:urunID 
alarmListe:type 
banka:paymentModulURL 
banka:minsiparis 
banka:active 
banka:ID 
banka:hide 
banka:userGroup 
banka:seq 
banka:bakiye 
bannerYonetim:aktif 
bannerYonetim:bannerYer 
bannerYonetim:bannerOto 
bannerkategori:body 
bannerkategori:catIDs 
bannerkategori:footer 
config:ckey 
epostalog:tarih 
epostalog:durum 
esantiyon:kategoriler 
esantiyon:kategoriler 
esantiyon:urunler 
esantiyon:urunler 
esantiyon:indirimOran 
filitre:icerik 
fiyatbirim:code 
iller:plakaID 
kampanyaJSBanner:active 
kategori:seo 
kategori:parentID 
kategori:seq 
kategori:name 
kategori:idPath 
kategori:active 
kategoripromosyon:finish 
kategoripromosyon:start 
kategoripromosyon:kategori 
kombine:ind 
kombine:tut 
lang:key 
langs:code 
marka:seo 
noindirim:auto 
promosyon:code 
promosyon:used 
promosyon:auto 
redirect:urlc 
redirect:active 
sepet:randStr 
sepet:urunID 
sepet:durum 
sepet:urunName 
sepet:randStr 
sepet:prefix 
sepet:prefix 
sepet:durum 
sepetindirim:finish 
sepetindirim:start 
sepetindirim:minadet 
siparis:randStr 
siparis:data1 
siparis:toplamTutarTLx 
siparis:randStr 
siparis:durum 
sliderkategori:catIDs 
sliderkategori:seq 
smsrapor:islemNo 
sss:catIDs 
stats:v 
stats:k 
stats_IP:tarih 
stats_IP:IP 
stats_anlik:tarih 
stats_gunluk:type 
stats_gunluk:typeID 
stats_ziyaret:Tarih 
teklif:userID 
topluindirim:langs 
topluindirim:finish 
topluindirim:start 
topluindirim:kategori 
topluindirim:marka 
topluindirim:mail 
topluindirim:indirimOran 
urun:seo 
urun:name 
urun:userGroup 
urun:catID 
urun:stok 
urun:tedarikciCode 
urun:bakiyeOdeme 
urun:fiyat 
urun:onsiparis 
urun:resim 
urun:active 
urun:hit 
urun:virtualCatIDs 
urun:showCatIDs 
urun:prefix 
urun:urunID 
urunYorum:tip 
urunYorum:urunID 
urunYorum:onay 
urunvar:urunID 
urunvar:varName 
urunvars:up 
urunvars:urunID 
urunvars:varID 
urunvarstok:var1 
urunvarstok:var1 
urunvarstok:stok 
urunvarstok:var1 
urunvarstok:up 
urunvarstok:urunID 
urunvarstok:up 
userGroupDiscounts:userGroupID 
userGroupDiscounts:marka 
userauto:fieldname 
var:ID';
			$okarr = array();
			$iarr = explode("\n", $indexes);
			foreach ($iarr as $i) {
				$i = trim($i);
				list($table, $key) = explode(':', $i);
				if (!$okarr[$table][$key]) {
					my_mysql_query("ALTER TABLE `$table` DROP INDEX `$key`");
					my_mysql_query("ALTER TABLE `$table` ADD INDEX (`$key`)");
					$tempInfo .= adminInfov5('<strong>' . $table . '</strong> tablosuna <strong>' . $key . '</strong> index kontrol edildi.');
				}

				$okarr[$table][$key] = true;
			}
			break;
		case 'langdb':
			$rs2 = my_mysql_query("show tables");
			while ($arr2 = my_mysql_fetch_array($rs2)) {
				my_mysql_query("ALTER TABLE $arr2[0] CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
				$tempInfo .= adminInfov5('<strong>' . $arr2[0] . '</strong> tablosu çoklu dile uygun hale getirildi.');
			}
			break;
		case 'langurun':
			$rs2 = my_mysql_query("SHOW COLUMNS FROM urun");
			while ($d = my_mysql_fetch_array($rs2)) {
				if (!(stristr($d['Type'], 'varchar') === false)) {
					my_mysql_query("ALTER TABLE `urun` CHANGE `" . $d['Field'] . "` `" . $d['Field'] . "` TEXT  CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL");
					$tempInfo .= adminInfov5('<strong>' . $d['Field'] . '</strong> field TEXT olarak değiştirikdi.');
				}
			}
		case 'cleanbrand':
			$mi = 0;
			$q = my_mysql_query("select * from marka group by name");
			while ($d = my_mysql_fetch_array($q)) {
				$markaID = $d['ID'];
				$markaName = trim($d['name']);
				$q2 = my_mysql_query("select * from marka where name like '$markaName' AND ID != '$markaID'");
				//$tempInfo.=adminInfov5($markaName.' Kontrol.');
				while ($d2 = my_mysql_fetch_array($q2)) {
					my_mysql_query("update urun set markaID='" . $markaID . "' where markaID='" . $d2['ID'] . "'");
					my_mysql_query("delete from marka where ID='" . $d2['ID'] . "'");
					$tempInfo .= adminInfov5('<strong>' . $d2['name'] . ' (' . $d2['ID'] . ')</strong> markasından birden fazla olduğundan silindi.');
					$mi++;
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> marka ismi benzer olduğu için silindi ve ürünleri güncellendi.');
			break;
		case 'fixgtin':
			$mi = 0;
			$q = my_mysql_query("select ID from urun where gtin = '' OR gtin = '0'");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("update urun set gtin='" . generateRandomEANCode() . "' where ID='" . $d['ID'] . "' limit 1");
				$mi++;
			}
			$q = my_mysql_query("select ID from urunvarstok where gtin = '' OR gtin = '0'");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("update urunvarstok set gtin='" . generateRandomEANCode() . "' where ID='" . $d['ID'] . "' limit 1");
				$mi++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün / varyasyon GTIN değeri güncellendi.');
			break;
		case 'fixgtin2':
			$mi = 0;
			$q = my_mysql_query("select ID from urun");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("update urun set gtin='" . generateRandomEANCode() . "' where ID='" . $d['ID'] . "' limit 1");
				$mi++;
			}
			$q = my_mysql_query("select ID from urunvarstok");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("update urunvarstok set gtin='" . generateRandomEANCode() . "' where ID='" . $d['ID'] . "' limit 1");
				$mi++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün / varyasyon GTIN değeri eklendi.');
			break;
		case 'fixbrand':
			$mID = hq("select ID from marka where name like 'diger' OR name like 'diğer' OR name like 'DİĞER'");
			$mi = 0;
			$q = my_mysql_query("select * from urun");
			while ($d = my_mysql_fetch_array($q)) {
				if (!hq("select ID from marka where ID='" . $d['markaID'] . "' limit 0,1")) {
					$mi++;
					my_mysql_query("update urun set markaID='$mID' where ID='" . $d['ID'] . "' limit 1");
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün marka seçilmediği için güncellendi.');
			break;
		case 'updateproductIDs':
			$id = 1;
			$q2 = my_mysql_query("select ID from urun");
			while ($d2 = my_mysql_fetch_array($q2)) {
				my_mysql_query("update urun set ID='" . $id . "' where ID='" . $d2['ID'] . "'");
				my_mysql_query("update urunvar set urunID='" . $id . "' where urunID='" . $d2['ID'] . "'");
				my_mysql_query("update urunvars set urunID='" . $id . "' where urunID='" . $d2['ID'] . "'");
				my_mysql_query("update urunvarstok set urunID='" . $id . "' where urunID='" . $d2['ID'] . "'");
				my_mysql_query("update sepet set urunID='" . $id . "' where urunID='" . $d2['ID'] . "'");
				$id++;
			}
			my_mysql_query("ALTER TABLE urun AUTO_INCREMENT = " . hq("select (ID + 1) from urun order by ID desc limit 0,1"));
			$tempInfo .= adminInfov5('Toplam <strong>' . $id . '</strong> ürün ID güncellendi.');
			break;
		case 'updateproductnames':
			$id = 1;
			$q2 = my_mysql_query("select ID,name from urun");
			while ($d2 = my_mysql_fetch_array($q2)) {
				$d2['name'] = str_replace(array('I'), array('ı'), $d2['name']);

				$name = str_replace('-', '', mb_convert_case($d2['name'], MB_CASE_TITLE, "UTF-8"));
				if (!$name)
					continue;
				my_mysql_query("update urun set name='" . $name . "' where ID='" . $d2['ID'] . "'");
				$id++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $id . '</strong> ürün adı güncellendi.');
			break;
		case 'updateproductprices':
			$id = 1;
			$q2 = my_mysql_query("select ID,name,fiyat,fiyat1,fiyat2,fiyat3,fiyat4,fiyat5 from urun");
			while ($d2 = my_mysql_fetch_array($q2)) {
				my_mysql_query("update urun set fiyat=ROUND(fiyat,0),fiyat1=ROUND(fiyat1,0),fiyat2=ROUND(fiyat2,0),fiyat3=ROUND(fiyat3,0),fiyat4=ROUND(fiyat4,0),fiyat5=ROUND(fiyat5,0) where ID='" . $d2['ID'] . "'", 1);
				$id++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $id . '</strong> ürün adı güncellendi.');
			break;
		case 'updateproductsales':
			$id = 1;
			$q2 = my_mysql_query("select ID from urun");
			while ($d2 = my_mysql_fetch_array($q2)) {
				my_mysql_query("update urun set sold = '" . (int) hq("select sum(adet) from sepet where urunID='" . $d2['ID'] . "' AND durum > 0 AND durum < 90") . "' where ID='" . $d2['ID'] . "' limit 1");
				$id++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $id . '</strong> ürün satış adet kolonu güncellendi.');
			break;
		case 'cleanproduct':
			$mi = 0;
			$q = my_mysql_query("select ID,name,tedarikciCode from urun where tedarikciCode != ''group by tedarikciCode order by active desc, ID asc");
			while ($d = my_mysql_fetch_array($q)) {
				$urunID = $d['ID'];
				$tedarikciCode = addslashes($d['tedarikciCode']);
				$name = stripslashes($d['name']);
				$name = stripslashes($name);
				$name = addslashes($name);
				my_mysql_query("update urun set name = '$name' where ID = '" . $d['ID'] . "'");


				$q2 = my_mysql_query("select ID,name,tedarikciCode from urun where tedarikciCode like '$tedarikciCode' AND ID != '$urunID'");
				while ($d2 = my_mysql_fetch_array($q2)) {
					my_mysql_query("update urun set active = 0 where ID = '" . $d2['ID'] . "'");
					$tempInfo .= adminInfov5('<strong>' . $d2['name'] . ' (' . $d2['tedarikciCode'] . ' : ' . $d2['ID'] . ')</strong> ürününden birden fazla olduğundan, diğer ürün pasif yapıldı.');
					$mi++;
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün, kodu benzer olduğu için pasif edildi.');
			break;
		case 'cleanvars':
			$mi = 0;
			$q = my_mysql_query("select ID,urunID from urunvars");
			while ($d = my_mysql_fetch_array($q)) {
				if (!hq("select ID from urun where ID='" . $d['urunID'] . "'")) {
					my_mysql_query("delete from urunvars where ID='" . $d['ID'] . "'");
					$mi++;
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> varyasyon, silindi.');
			$mi = 0;
			$q = my_mysql_query("select ID,urunID from urunvarstok");
			while ($d = my_mysql_fetch_array($q)) {
				if (!hq("select ID from urun where ID='" . $d['urunID'] . "'")) {
					my_mysql_query("delete from urunvarstok where ID='" . $d['ID'] . "'");
					$mi++;
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> varyasyon stoğu, silindi.');

			$mi = 0;
			$q = my_mysql_query("select ID from urun where varID1 ='' AND varID2=''");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("delete from urunvarstok where urunID='" . $d['ID'] . "'");
				my_mysql_query("delete from urunvars where urunID='" . $d['ID'] . "'");

				$mi++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün varyasyon kontrolü yapıldı.');

			break;
		case 'cleancat':
			$mi = 0;
			$q = my_mysql_query("select * from kategori group by name  order by tedarikciID desc");
			while ($d = my_mysql_fetch_array($q)) {
				$catID = $d['ID'];
				$catName = $d['name'];
				$catParentID = $d['parentID'];
				//echo ("select * from kategori where name like '$catName' AND parentID='$catParentID' AND ID != '$catID'").'<br />';
				$q2 = my_mysql_query("select * from kategori where name like '$catName' AND parentID='$catParentID' AND ID != '$catID'");
				while ($d2 = my_mysql_fetch_array($q2)) {
					my_mysql_query("update urun set catID='" . $catID . "' where catID='" . $d2['ID'] . "'");
					my_mysql_query("delete from kategori where ID='" . $d2['ID'] . "'");
					$tempInfo .= adminInfov5('<strong>' . $d2['name'] . ' (' . $d2['ID'] . ')</strong> kategorisinden birden fazla olduğundan silindi.');
					$mi++;
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> kategori ismi benzer olduğu için silindi ve ürünleri güncellendi.');
			break;

		case 'updatev3stocks':
			$mi = 0;
			$q = my_mysql_query("select ID,varID1,varID2,ozellik1,ozellik2,ozellik1detay,ozellik2detay,stok from urun where ozellik1 != ''");
			while ($d = my_mysql_fetch_array($q)) {

				if ($d['varID1']) {
					$d['ozellik1'] = hq("select ozellik from var where ID='" . $d['varID1'] . "'");
					$d['ozellik1detay'] = hq("select ozellikdetay from var where ID='" . $d['varID1'] . "'");
				}
				if ($d['varID2']) {
					$d['ozellik2'] = hq("select ozellik from var where ID='" . $d['varID2'] . "'");
					$d['ozellik2detay'] = hq("select ozellikdetay from var where ID='" . $d['varID2'] . "'");
				}
				updateItemOptions($d);
				$mi++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün varyasyon kontrolü yapıldı ve güncellendi.');
			break;

		case 'updatevarstocks':
			$q = my_mysql_query("select * from urunvars");
			$mi = $mx = 0;
			while ($d = my_mysql_fetch_array($q)) {
				list($name, $fark) = explode('|', $d['var']);
				if (!hq("select ID from urunvarstok where urunID='" . $d['urunID'] . "' AND (var1 like '" . $name . "' OR var2 like'" . $name . "') ")) {
					$stok = hq("select stok from urun where ID='" . $d['urunID'] . "'");
					my_mysql_query("update urunvars set var ='$name' where ID='" . $d['ID'] . "'");
					my_mysql_query("insert into urunvarstok (ID,urunID,var1,fark,stok,up) VALUES (null,'" . $d['urunID'] . "','$name','$fark','" . $stok . "',1)");
					my_mysql_query("update var set ozellikdetay = concat(ozellikdetay,'" . addslashes($name) . "\n') where ozellikdetay not like '%" . addslashes($name) . "%' AND ID='" . $d['varID'] . "'");
					$mx++;
				}
				$mi++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün varyasyon kontrolü yapıldı ve <strong>' . $mx . '</strong> kayıt güncellendi.');
			break;

		case 'updatestocks':
			$mi = 0;
			$q = my_mysql_query("select * from urun where varID1 != ''");
			while ($d = my_mysql_fetch_array($q)) {
				$toplamVarStok = hq("select sum(stok) from urunvarstok where urunID='" . $d['ID'] . "' AND up=1");
				if (hq("select count(*) from urunvarstok where urunID='" . $d['ID'] . "' AND up=1")) {
					my_mysql_query("update urun set stok = '$toplamVarStok' where ID='" . $d['ID'] . "' limit 1");
					$mi++;
				}
			}
			$q = my_mysql_query("select * from urun where varID1 = ''");
			while ($d = my_mysql_fetch_array($q)) {
				my_mysql_query("delete from urunvarstok where urunID='" . $d['ID'] . "'");
				my_mysql_query("delete from urunvars where urunID='" . $d['ID'] . "'");
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün stok sayısı, varyasyon stok sayısı ile eşitlendi.');
			break;
		case 'resizepics':
			include('resizeFile.php');
			$mi = 0;
			$q = my_mysql_query("select * from urun where " . ($_GET['catID'] ? 'catID= \'' . (int) $_GET['catID'] . '\' AND ' : '') . " resim != ''");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 10; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')]) {
						if (is_array(getimagesize('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]))) {

							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' - (' . resize(1000, '../images/urunler/r_' . $d['resim' . ($i > 1 ? $i : '')], '../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]) . ') yeniden boyutlandırıldı.');
							my_mysql_query("update urun set " . 'resim' . ($i > 1 ? $i : '') . " =  'r_" . $d['resim' . ($i > 1 ? $i : '')] . "' where ID='" . $d['ID'] . "'", 1);
							$mi++;
						} else
							$tempInfo .= adminWarnv5('<strong>' . $d['name'] . ' (' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' geçersiz algılandı. Bu paneldenki "Hatalı resimleri sil" seçeneği ile bu resimleri toplu silebilirsiniz.');
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün resmi yeniden boyutlandırıldı.');
			break;
		case 'allpics':
			$ri = 0;
			$ci = 0;
			foreach (glob('../images/urunler/*.*') as $v) {
				$r = basename($v);
				//if(!hq("select ID from urun where resim like '$r' OR resim2 like '$r' OR resim3 like '$r' OR resim4 like '$r' OR resim5 like '$r'"))
				{
					if (getimagesize($v)) {
						$tempInfo .= adminInfov5('<strong>' . $v . '</strong> isimli resim  silindi.');
						$ri++;
						unlink('../images/urunler/' . $v);
					} else {
						$tempInfo .= adminInfov5('<strong>' . $v . '</strong> dosyası bir resim değil. Üzerinde işlem yapılmadı.');
					}
				}
				$ci++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $ci . '</strong> dosya kontrol edildi. <strong>' . $ri . '</strong> resim için silindi.');
			break;
		case 'convertpics':
			$mi = 0;
			$q = my_mysql_query("select name,ID,resim,resim2,resim3,resim4,resim5,seo from urun where resim != '' AND resim not like '%.webp'");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 10; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')] && (file_exists('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]) || getimagesize('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update urun set resim" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Ürün - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['name'] . ' (Ürün - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}

			$q = my_mysql_query("select * from urunvar where resim1 != '' AND resim1 not like '%.webp'");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 5; $i++) {
					if ($d['resim' . $i] && (file_exists('../images/urunler/var/' . $d['resim' . $i]) || getimagesize('../images/urunler/var/' . $d['resim' . $i]))) {

						$newfile = webpConvert2('../images/urunler/var/' . $d['resim' . $i], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update urunvar set resim" . $i . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>Varyasyon - ' . $d['varName'] . ' (Ürün - ' . $d['urunID'] . ')</strong> ait resim' . $i . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>Varyasyon - ' . $d['varName'] . ' (Ürün - ' . $d['urunID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}



			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün resmi webp kontrolü tamamlandı.');
			$mi = 0;
			$q = my_mysql_query("select name,ID,resim,seo from kategori where resim != '' AND resim not like '%.webp'");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 1; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')] && (file_exists('../images/kategoriler/' . $d['resim' . ($i > 1 ? $i : '')]) || getimagesize('../images/kategoriler/' . $d['resim' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/kategoriler/' . $d['resim' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update kategori set resim" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Kategori - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['name'] . ' (Kategori - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> kategori resmi webp kontrolü tamamlandı.');
			$mi = 0;
			$q = my_mysql_query("select name,ID,resim,seo from makaleler where resim != '' AND resim not like '%.webp'");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 1; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')] && (file_exists('../images/makaleler/' . $d['resim' . ($i > 1 ? $i : '')]) || getimagesize('../images/makaleler/' . $d['resim' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/makaleler/' . $d['resim' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update makaleler set resim" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Makale - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['name'] . ' (Makale - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> makale resmi webp kontrolü tamamlandı.');
			$mi = 0;
			$q = my_mysql_query("select ID,name,bannerPic from bannerYonetim where bannerPic != '' AND bannerPic not like '%.webp'", 1);
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 1; $i++) {
					if ($d['bannerPic' . ($i > 1 ? $i : '')] && (file_exists('../images/banner/' . $d['bannerPic' . ($i > 1 ? $i : '')]) || getimagesize('../images/banner/' . $d['bannerPic' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/banner/' . $d['bannerPic' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update bannerYonetim set bannerPic" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['name'] . ' (Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> banner resmi webp kontrolü tamamlandı.');

			$mi = 0;
			$q = my_mysql_query("select ID,title,resim,thumb from kampanyaBanner where resim != '' AND resim not like '%.webp'", 1);
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 1; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')] && (file_exists('../images/kampanya/' . $d['resim' . ($i > 1 ? $i : '')]) || getimagesize('../images/kampanya/' . $d['bannerPic' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/kampanya/' . $d['resim' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile && filesize($newfile)) {
							my_mysql_query("update kampanyaBanner set resim" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['title'] . ' (Vitrin #1 Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['title'] . ' (Vitrin #1 Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> banner resmi webp kontrolü tamamlandı.');


			$mi = 0;
			$q = my_mysql_query("select ID,title,resimJS from kampanyaJSBanner where resimJS != '' AND resimJS not like '%.webp'", 1);
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 1; $i++) {
					if ($d['resimJS' . ($i > 1 ? $i : '')] && (file_exists('../images/kampanya/' . $d['resimJS' . ($i > 1 ? $i : '')]) || getimagesize('../images/kampanya/' . $d['resimJS' . ($i > 1 ? $i : '')]))) {

						$newfile = webpConvert2('../images/kampanya/' . $d['resimJS' . ($i > 1 ? $i : '')], 80, $d);
						if ($newfile) {
							my_mysql_query("update kampanyaJSBanner set resimJS" . ($i > 1 ? $i : '') . " = '" . basename($newfile) . "' where ID ='" . $d['ID'] . "'");
							$tempInfo .= adminInfov5('<strong>' . $d['title'] . ' (Vitrin #2 Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürüldü.');
						} else
							$tempInfo .= adminErrorv5('<strong>' . $d['title'] . ' (Vitrin #2 Banner - ' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' webp formatına dönüştürülemedi.');
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> banner resmi webp kontrolü tamamlandı.');

			break;

		case 'brokenpics':
			$mi = 0;
			$q = my_mysql_query("select name,ID,resim,resim2,resim3,resim4,resim5 from urun where resim != ''");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 5; $i++) {
					if ($d['resim' . ($i > 1 ? $i : '')] && (!file_exists('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]) || !getimagesize('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]))) {
						my_mysql_query("update urun set resim" . ($i > 1 ? $i : '') . " = '' where ID ='" . $d['ID'] . "'");
						$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' bulunamadığından veya hatalı olduğundan field boşaltıldı.');
						if (!getimagesize('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')])) {
							unlink('../images/urunler/' . $d['resim' . ($i > 1 ? $i : '')]);
							$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (' . $d['ID'] . ')</strong> ait resim' . ($i > 1 ? $i : '') . ' hatalı olduğundan silindi.');
						}
						$mi++;
					}
				}
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün resmi bulunamadığı için, resim field\'ı boşaltıldı.');
			break;
		case 'seopics':
			$mi = 0;
			$q = my_mysql_query("select ID,name,resim,resim2,resim3,resim4,resim5 from urun where resim != ''");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 5; $i++) {
					$field = 'resim' . ($i > 1 ? $i : '');
					if (!$d[$field])
						continue;

					$ext = pathinfo('../images/urunler/' . $d[$field], PATHINFO_EXTENSION);
					$filename = seoFix($d['name']) . '-' . $d['ID'] . '-' . $i . '.' . $ext;
					if ($d[$field] == $filename)
						continue;

					my_mysql_query("update urun set $field = '$filename' where ID='" . $d['ID'] . "' limit 1");
					if (my_mysql_affected_rows()) {
						rename('../images/urunler/' . $d[$field], '../images/urunler/' . $filename);
						$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Ürün  ID : ' . $d['ID'] . ')</strong> ait ' . $field . ' SEO ya uygun olarak "' . $filename . '" dosya adıyla güncellendi.');
						$mi++;
					}
				}
			}
			$q = my_mysql_query("select ID,name,resim,resim2,resim3,resim4,resim5 from urunpaket where resim != ''");
			while ($d = my_mysql_fetch_array($q)) {
				for ($i = 1; $i <= 5; $i++) {
					$field = 'resim' . ($i > 1 ? $i : '');
					if (!$d[$field])
						continue;

					$ext = pathinfo('../images/paketler/' . $d[$field], PATHINFO_EXTENSION);
					$filename = seoFix($d['name']) . '-' . $d['ID'] . '-' . $i . '.' . $ext;
					if ($d[$field] == $filename)
						continue;

					my_mysql_query("update urunpaket set $field = '$filename' where ID='" . $d['ID'] . "' limit 1");
					if (my_mysql_affected_rows()) {
						rename('../images/paketler/' . $d[$field], '../images/paketler/' . $filename);
						$tempInfo .= adminInfov5('<strong>' . $d['name'] . ' (Paket ID :' . $d['ID'] . ')</strong> ait ' . $field . ' SEO ya uygun olarak "' . $filename . '" dosya adıyla güncellendi.');
						$mi++;
					}
				}
			}


			$tempInfo .= adminInfov5('Toplam <strong>' . $mi . '</strong> ürün resmi SEO uygun bir şekilde güncellendi.');
			break;
		case 'passivepics':
			$ri = 0;
			$ci = 0;
			my_mysql_query("update urun set active = 0 where resim = ''");
			$tempInfo .= adminInfov5('Toplam <strong>' . my_mysql_affected_rows() . '</strong> ürün, resmi olmadığı için pasif edildi.');
			break;
		case 'fixpics':
			$ri = 0;
			$ci = 0;
			foreach (glob('../images/urunler/*.*') as $v) {
				$r = basename($v);
				if (!hq("select ID from urun where resim like '$r' OR resim2 like '$r' OR resim3 like '$r' OR resim4 like '$r' OR resim5 like '$r'") && !hq("select ID from urun where resim6 like '$r' OR resim7 like '$r' OR resim8 like '$r' OR resim9 like '$r' OR resim10 like '$r'")) {
					if (getimagesize($v)) {

						$mainArray = explode('.', $v);
						$ext = array_pop($mainArray);

						$imgNameArray = explode('-', implode('.', $mainArray));
						$toplam = sizeof($imgNameArray);
						$urunID = $imgNameArray[($toplam - 1)];
						$field = $imgNameArray[($toplam - 2)];

						if (!$urunID || !$ext || !$field || (stristr($field, 'resim') === false)) {
							$tempInfo .= adminInfov5('<strong>' . $v . '</strong> dosya bilgileri (ID:' . $urunID . '|Ext:' . $ext . '|Field:' . $field . ') yetersiz. İşlem yapılmadı.');
						}
						continue;

						$checkResim = hq("select $field from urun where ID='$urunID'");
						if (file_exists('../images/urunler/' . $checkResim)) {
							$tempInfo .= adminInfov5($urunID . ' IDe sahip üründe ' . $field . ' geçerli olduğu için güncellenmedi.');
						} else {
							my_mysql_query("update urun set $field = '$r' where ID='$urunID'");
							$tempInfo .= adminInfov5('<strong>' . $v . '</strong> isimli ' . $field . ' | ' . $urunID . ' IDe sahip ürün için güncellendi.');
							$ri++;
						}
					} else {
						$tempInfo .= adminInfov5('<strong>' . $v . '</strong> dosyası bir resim değil. İşlem yapılmadı.');
					}
				} else
					$tempInfo .= adminInfov5('<strong>' . $v . '</strong> dosyası zaten biri üründe kayırlı olduğu için işlem yapılmadı.');
				$ci++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $ci . '</strong> dosya kontrol edildi. <strong>' . $ri . '</strong> resim veri tabanında güncellendi.');
			break;
		case 'cleanpics':
			$ri = 0;
			$ci = 0;
			foreach (glob('../images/urunler/*.*') as $v) {
				$r = basename($v);
				if (!hq("select ID from urun where resim like '$r' OR resim2 like '$r' OR resim3 like '$r' OR resim4 like '$r' OR resim5 like '$r'") && !hq("select ID from urun where resim6 like '$r' OR resim7 like '$r' OR resim8 like '$r' OR resim9 like '$r' OR resim10 like '$r'")) {
					if (getimagesize($v)) {
						$tempInfo .= adminInfov5('<strong>' . $v . '</strong> isimli resim kullanılmadığından silindi.');
						$ri++;
						unlink($v);
					} else {
						$tempInfo .= adminInfov5('<strong>' . $v . '</strong> dosyası bir resim değil. Üzerinde işlem yapılmadı.');
					}
				}
				$ci++;
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . $ci . '</strong> dosya kontrol edildi. <strong>' . $ri . '</strong> resim kullanılmadığı için silindi.');
			break;
		case 'cleanimagecache':
			delTree('../images/cache/');
			delTree('images/cache/');
			$tempInfo .= adminInfov5('images/cache dizini boşaltıldı.');
			break;
		case 'emaillogclean':
			my_mysql_query("delete from epostalog");
			$tempInfo .= adminInfov5('E-Posta logları silindi.');
			break;
		case 'query':
			if ($_POST['query']) {
				$_POST['query'] = stripslashes($_POST['query']);
				if (!$_SESSION['admin_isAdmin'] || $shopphp_demo || !(stristr($_POST['query'], 'adminlog') === false))
					$tempInfo .= adminInfov5('Bu işlem sadece admin yetkisindeki kullanıcılar tarafından kullanılabilir.');
				else {
					require_once('../doc/import-lib.php');
					if (stristr($_POST['query'], ';') === false)
						$_POST['query'] .= ';';
					mysql_import_text($_POST['query']);
					$tempInfo .= adminInfov5('<pre>' . $_POST['query'] . '</pre>Veri tabanı sorgusu çalıştırıldı.', 'data');
				}
			}
			break;
		case 'utf8-bom':
			$check_extensions = array('php');
			// MAIN
			////////////////////////////////////////////////////////////////////////////////
			define('STR_BOM', "\xEF\xBB\xBF");
			$file = null;
			$directory = '../include/';
			$rit = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory), RecursiveIteratorIterator::CHILD_FIRST);
			echo '<h1>BOM Check</h1>';
			try {
				foreach ($rit as $file) {
					if ($file->isFile()) {
						$path_parts = pathinfo($file->getRealPath());
						if (isset($path_parts['extension']) && in_array($path_parts['extension'], $check_extensions)) {
							$object = new SplFileObject($file->getRealPath());
							$line = $object->getCurrentLine();
							if (false !== strpos($line, STR_BOM)) {
								$tempInfo .= adminInfov5($file->getRealPath() . ' Dosyasında UTF8 BOM başlangıcı var.');
							} else if (substr($line, 0, 1) != '<') {
								$tempInfo .= adminInfov5($file->getRealPath() . ' Dosyasında UTF8 BOM yok fakat PHP tag öncesi bir karakter var.');
							}
						}
					}
				}
			} catch (Exception $e) {
				die('Exception caught: ' . $e->getMessage());
			}
			$tempInfo .= adminInfov5('UTF-8 BOM bulunan dosyaların bir editör ile açılıp, BOM Singature \'ın kaldırılması gerekmektedir.');
			break;
		case 'temp-2-utf8':
			//$dirArray = scandir('../templates/');
			//foreach($dirArray as $v)
			{
				$tempName = '../templates/' . $v;
				$tempName = siteConfig('templateName');
				changeDirToUTF8('../templates/' . $tempName . '/');
				changeDirToUTF8('../templates/' . $tempName . '/systemDefault');
				changeDirToUTF8('../templates/' . $tempName . '/blocks');
				changeDirToUTF8('../templates/' . $tempName . '/lists');
			}
			$tempInfo .= adminInfov5('Toplam <strong>' . (int) $editUTF8OK . '</strong> dosya encode UTF-8 olarak güncellendi. Kontrol edilen <strong>' . (int) $editUTF8Skip . '</strong> dosya zaten UTF-8 olduğundan güncellenmedi.');
			break;
		case 'repair-seo':
			setAllSEOFields('urun', 'name');
			setAllSEOFields('kategori', 'name');
			setAllSEOFields('marka', 'name');
			setAllSEOFields('makalekategori', 'name');
			setAllSEOFields('makaleler', 'baslik');
			setAllSEOFields('haberler', 'baslik');
			setAllSEOFields('pages', 'title');

			my_mysql_query("update urun set seo = replace(seo,'--','-')");
			my_mysql_query("update urun set seo = replace(seo,'--','-')");

			$tempInfo .= adminInfov5('Ürun, kategori, marka, makale, makalekategori,haberler ve pages tablolarında SEO fieldları düzenlendi.');
			break;
		case 'update-lang':
			updateTLang();
			break;
		case 'update-tempemail':
			updateTEmail();
			break;
		case 'update-menu':
			updateAdminMenu(true);
			break;
		case 'updateuserorder':
			$q = my_mysql_query("select ID,name,lastname from user order by name");
			while ($d = my_mysql_fetch_array($q)) {
				updateUserOrderDB($d['ID']);
				$tempInfo .= adminInfov5('Kullanıcı : ' . $d['name'] . ' ' . $d['lastname'] . ' cirosu güncellendi.');
			}
			break;
		case 'var-filter':
			$q = my_mysql_query("select ID,ozellik from var");
			while ($d = my_mysql_fetch_array($q)) {
				$var[$d['ID']] = $d['ozellik'];
			}

			$q = my_mysql_query("select urunvars.*,urun.name from urunvars,urun where urunvars.urunID=urun.ID AND urunvars.up=1");
			while ($d = my_mysql_fetch_array($q)) {
				$title = $var[$d['varID']];
				filitreAutoKontrol($title, $d['var'], $d['urunID']);
				$tempInfo .= adminInfov5('Ürün ' . $d['name'] . ' (' . $d['urunID'] . ') için <strong>' . $title . '</strong> özelliğinde ve <strong>' . $d['var'] . '</strong> değerinde filtre kontrolü yapıldı.');
			}
			break;
		case 'cronjoblogview':
			$tempInfo .= adminInfov5('
					<div id="cron-job-log">Cron job çalıştırıldı. Lütfen bekleyin ...</div>
					<script>
						$( "#cron-job-log" ).load( "../update.php?up=1" );
					</script>
				');
			break;
		case 'emptycats':
			$q = my_mysql_query("select ID,name,idPath from kategori where active=1 order by namePath", 1);
			$tempInfo .= adminInfov5('Toplam ' . (int) my_mysql_num_rows($q) . ' kategori kontrol edilecek.');
			while ($d = my_mysql_fetch_array($q)) {
				if (!hq("select ID from urun where active = 1 AND (urun.catID='" . $d['ID'] . "' OR urun.virtualCatIDs like '%," . $d['ID'] . ",%' OR showCatIDs like '%|" . $d['ID'] . "|%')")) {
					my_mysql_query("update kategori set active = 0 where ID='" . $d['ID'] . "'");
					$tempInfo .= adminInfov5('Kategori ' . $d['name'] . ' (' . $d['ID'] . ') içinde aktif ürün bulunmadığından pasif edildi.');
				} else 
						if (!$d['active']) {
					my_mysql_query("update kategori set active = 1 where ID='" . $d['ID'] . "'");
					$tempInfo .= adminInfov5('Kategori ' . $d['name'] . ' (' . $d['ID'] . ') içinde aktif ürün bulunduğundan aktif edildi.');
				}
			}

			break;
		case 'backup-basket':
			$toplame = 0;
			$toplams = 0;
			$tempInfo .= adminInfov5('Bu adımda bir yıldan eski sepet satırları sepet_arşiv tablosuna taşınır. Eski siparişlerdeki sepet bilgileri, bu arşiv tablosundan okunur ve kaynak kullanımı azalır.');
			//my_mysql_query("DROP TABLE sepet_arsiv",1);
			my_mysql_query("CREATE TABLE sepet_arsiv LIKE sepet");

			// Check for missing fields in sepet_arsiv and add them if necessary
			$sepetFields = [];
			$sepetArsivFields = [];

			// Get fields from sepet table
			$q1 = my_mysql_query("SHOW COLUMNS FROM sepet");
			while ($field = my_mysql_fetch_array($q1)) {
				$sepetFields[] = $field['Field'];
			}

			// Get fields from sepet_arsiv table
			$q2 = my_mysql_query("SHOW COLUMNS FROM sepet_arsiv");
			while ($field = my_mysql_fetch_array($q2)) {
				$sepetArsivFields[] = $field['Field'];
			}

			// Find missing fields in sepet_arsiv
			$missingFields = array_diff($sepetFields, $sepetArsivFields);

			// Add missing fields to sepet_arsiv
			foreach ($missingFields as $missingField) {
				$fieldType = hq("SHOW FIELDS FROM sepet WHERE Field = '$missingField'");
				my_mysql_query("ALTER TABLE sepet_arsiv ADD $missingField $fieldType");
			}
			
			$q = my_mysql_query("select ID from sepet where tarih < DATE_SUB(NOW(),INTERVAL 1 YEAR) ", 1);
			while ($d = my_mysql_fetch_array($q)) {
				if (!hq("select ID from sepet_arsiv where ID='" . $d['ID'] . "'")) {
					
					$sepetColumns = implode(',', $sepetFields);
					$sepetArsivColumns = implode(',', $sepetArsivFields);
					my_mysql_query("INSERT INTO sepet_arsiv ($sepetArsivColumns) SELECT $sepetArsivColumns FROM sepet WHERE sepet.ID='" . $d['ID'] . "'", 1);
					$toplame++;
				}
				if (hq("select ID from sepet_arsiv where ID='" . $d['ID'] . "'")) {
					my_mysql_query("delete from sepet where ID='" . $d['ID'] . "'", 1);
					$toplams++;
				}
			}
			$tempInfo .= adminInfov5('Toplam ' . $toplame . ' sepet satırı arşivlendi.');
			break;
		case 'update':
			$currentV = siteConfig('version');
			switch ($currentV) {
				case '3.0':
					$gArr = array('v30_to_v31_sql.txt', 'v31_to_v32_sql.txt', 'v32_to_v33_sql.txt', 'v33_to_v34_sql.txt', 'v34_to_v35_sql.txt', 'v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.1':
					$gArr = array('v31_to_v32_sql.txt', 'v32_to_v33_sql.txt', 'v33_to_v34_sql.txt', 'v34_to_v35_sql.txt', 'v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.2':
					$gArr = array('v32_to_v33_sql.txt', 'v33_to_v34_sql.txt', 'v34_to_v35_sql.txt', 'v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.3':
					$gArr = array('v33_to_v34_sql.txt', 'v34_to_v35_sql.txt', 'v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.4':
					$gArr = array('v34_to_v35_sql.txt', 'v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.5':
					$gArr = array('v35_to_v36_sql.txt', 'v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.6':
					$gArr = array('v36_to_v37_sql.txt', 'v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.7':
					$gArr = array('v37_to_v38_sql.txt', 'v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.8':
					$gArr = array('v38_to_v39_sql.txt', 'v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.9':
					$gArr = array('v39_to_v395_sql.txt', 'v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '3.95':
					$gArr = array('v395_to_v4_sql.txt', 'v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.0':
					$gArr = array('v40_to_v41_sql.txt', 'v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.1':
					$gArr = array('v41_to_v42_sql.txt', 'v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.2':
					$gArr = array('v42_to_v43_sql.txt', 'v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.3':
					$gArr = array('v43_to_v44_sql.txt', 'v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.4':
					$gArr = array('v44_to_v45_sql.txt', 'v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.5':
					$gArr = array('v45_to_v46_sql.txt', 'v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.6':
					$gArr = array('v46_to_v47_sql.txt', 'v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.7':
					$gArr = array('v47_to_v48_sql.txt', 'v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.8':
					$gArr = array('v48_to_v49_sql.txt', 'v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.9':
					$gArr = array('v49_to_v495_sql.txt', 'v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.95':
					$gArr = array('v495_to_v499_sql.txt', 'v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '4.99':
					$gArr = array('v499_to_v500_sql.txt', 'v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '5.00':
					$gArr = array('v500_to_v505_sql.txt', 'v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '5.05':
					$gArr = array('v505_to_v51_sql.txt', 'v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '5.1':
					$gArr = array('v51_to_v52_sql.txt', 'v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '5.2':
					$gArr = array('v52_to_v53_sql.txt', 'v53_to_v54_sql.txt');
					break;
				case '5.3':
					$gArr = array('v53_to_v54_sql.txt');
					break;
				case '5.4':
					$tempInfo .= adminInfov5('Yazılım sürümünüz güncel. <strong>(v' . siteConfig('version') . ')</strong>');
					break;
				default:
					$tempInfo .= adminErrorv3('Desteklenmeyen yazılım sürümü (v' . siteConfig('version') . '). Otomatik güncelleme modülü için, bir önceki sürümünüzün v3.0 ve üzeri olması gerekmektedir.<br><a href="http://yardim.shopphp.net/page.php?act=kategoriGoster&katID=322">Sorguları manuel çalıştırmak için bu siteyi ziyaret edin.</a>.');
					break;
			}

			if (is_array($gArr)) {
				updateTLang();
				updateTEmail();
				require_once('../doc/import-lib.php');
				foreach ($gArr as $file) {
					$gi = 0;
					if (mysql_import('../doc/sql/' . $file)) {
						$tempInfo .= adminInfov5($file . ' sorgusu başarıyla çalıştırıldı.');
						$gi++;
					}
				}
				$tempInfo .= adminInfov5('Toplam ' . $gi . ' sorgu başarıyla çalıştırıldı.');

				$rs2 = my_mysql_query("show tables");
				while ($arr2 = my_mysql_fetch_array($rs2)) {
					my_mysql_query("ALTER TABLE $arr2[0] CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
					$tempInfo .= adminInfov5('<strong>' . $arr2[0] . '</strong> tablosu çoklu dile uygun hale getirildi.');
				}

				if ((float)$currentV < 5)
					updateAdminMenu(true);
				else
					updateAdminMenu(false);

				changeDirToUTF8('../templates/system/email/');
				$tempName = siteConfig('templateName');
				changeDirToUTF8('../templates/' . $tempName);
				changeDirToUTF8('../templates/' . $tempName . '/systemDefault');
				changeDirToUTF8('../templates/' . $tempName . '/blocks');
				@unlink('../templates/' . $tempName . '/blocks/SepetBlock.php');
				@mkdir('../images/gallery/');

				/*
					setAllSEOFields('urun','name');
					setAllSEOFields('kategori','name');
					setAllSEOFields('marka','name');
					setAllSEOFields('makalekategori','name');
					setAllSEOFields('makaleler','baslik');
					setAllSEOFields('haberler','baslik');
					setAllSEOFields('pages','title');
					*/

				my_mysql_query("delete from stats where k like 'urunhit_%'");
				my_mysql_query("update user set password = md5(password) where length(password) < 30");

				delTree('include/3rdparty/PHPMailer-master/examples/');
				delTree('include/3rdparty/PHPMailer-master/test/');
				delTree('include/3rdparty/PHPMailer-master/docs/');

				$tempInfo .= adminInfov5('Toplam <strong>' . (int) $editUTF8OK . '</strong> dosya encode UTF-8 olarak güncellendi. Kontrol edilen <strong>' . (int) $editUTF8Skip . '</strong> dosya zaten UTF-8 olduğundan güncellenmedi.');
				//	$tempInfo.=adminInfov5('Güncel dil dosyası kontrolü için <a href="s.php?f=teknik.php&act=update-lang"><strong>tıklayın.</strong></a>');
				$tempInfo .= adminInfov5('Şablon dizinideki pasif olan diğer şablonların UTF-8 encode kontrolü için <a href="s.php?f=teknik.php&act=temp-2-utf8"><strong>tıklayın.</strong></a>');
			}
			//	mysql_query("DELETE FROM adminmenu WHERE ID NOT IN (SELECT * FROM (SELECT MAX(n.ID) FROM adminmenu n where n.Aktif = 1 AND n.parentID = adminmenu.parentID GROUP BY n.Adi) x)") or die(mysql_error());
			break;
	}
	echo v5Admin::adminHeader();
	if ($_GET['act'] == 'query') {
		echo v5Admin::fullBlock('Veri tabanı Sorgusu', sqlQueryWindow()) . '<div class="clear-space">&nbsp;</div>';
		unset($tempInfo);
	}
	if ($_GET['act'] == 'updatepics-google' || $_GET['act'] == 'updatepics-bing') {
		echo v5Admin::fullBlock('Resim Güncelle', noPicCatList()) . '<div class="clear-space">&nbsp;</div>';
		unset($tempInfo);
	}
	echo v5Admin::fullBlock('Teknik İşlemler', teknik());
	if ($_GET['act'])
		cleancache();
}

function noPicCatList()
{
	global $tempInfo, $pout;
	$q = my_mysql_query("select * from kategori where active = 1 order by namePath");
	$select = '<select name="catID"  class="teknik-select form-control input-lg mb-md">';
	$totals = 0;
	while ($d = my_mysql_fetch_array($q)) {
		$total = hq("select count(*) from urun,kategori where urun.active = 1 AND kategori.active = 1 AND urun.catID=kategori.ID AND urun.resim = '' AND (urun.catID = '" . $d['ID'] . "' OR urun.showCatIDs like '%|" . $d['ID'] . "|%')");
		$totals += $total;
		if ($total)
			$select .= '<option value="' . $d['ID'] . '" ' . ($d['ID'] == $_POST['catID'] ? 'selected' : '') . '>' . $d['namePath'] . ' (' . $total . ')</option>' . "\n";
	}
	$select .= '</select>';
	if (!$totals)
		$select = 'Resimsiz ürün bulunamadı.';

	$out = '	<form method="post" action="" class="form-horizontal form-bordered">
			' . v5Admin::simpleFormGroup('Resimsiz Ürün Kategorileri', $pout . ' ' . $select) . '			
			' . v5Admin::simpleFormFooter('Resimleri Güncelle') . '

	</form>';
	$tempInfo .= adminInfov5('Resim olmayan <strong>' . (int) $totals . '</strong> ürün bulundu.');
	return $out;
}

function webpConvert2($file, $compression_quality = 80, $d)
{
	@ini_set('memory_limit', '94096M');
	global $tempInfo;
	// check if file exists
	if (!file_exists($file) || !(stristr($file, '.webp') === false)) {
		return false;
	}


	$file_type = exif_imagetype($file);
	//https://www.php.net/manual/en/function.exif-imagetype.php
	//exif_imagetype($file);
	// 1    IMAGETYPE_GIF
	// 2    IMAGETYPE_JPEG
	// 3    IMAGETYPE_PNG
	// 6    IMAGETYPE_BMP
	// 15   IMAGETYPE_WBMP
	// 16   IMAGETYPE_XBM
	$ea = explode('.', basename($file));
	array_pop($ea);
	$filename = implode('.', $ea);
	$output_file = str_replace(basename($file), '', $file) . $filename . '.webp';
	if (file_exists($output_file)) {
		return false;
	}
	if (function_exists('imagewebp')) {

		switch ($file_type) {
			case '1': //IMAGETYPE_GIF
				$image = imagecreatefromgif($file);
				imagepalettetotruecolor($image);
				//	imagealphablending($image, true);
				//	imagesavealpha($image, true);
				break;
			case '2': //IMAGETYPE_JPEG
				$image = imagecreatefromjpeg($file);
				break;
			case '3': //IMAGETYPE_PNG
				$image = imagecreatefrompng($file);
				imagepalettetotruecolor($image);
				imagealphablending($image, true);
				imagesavealpha($image, true);
				break;
			case '6': // IMAGETYPE_BMP
				$image = imagecreatefrombmp($file);
				break;
			case '15': //IMAGETYPE_Webp
				return false;
				break;
			case '16': //IMAGETYPE_XBM
				$image = imagecreatefromxbm($file);
				break;
			default:
				$tempInfo .= adminError($file . ' Hatalı ürün formatı.');
				return false;
		}
		// Save the image
		$result = imagewebp($image, $output_file, $compression_quality);
		if (false === $result) {
			$tempInfo .= adminError($file . ' Resim kayıt hatası.');
			return false;
		}
		// Free up memory
		imagedestroy($image);
		return $output_file;
	} elseif (class_exists('Imagick')) {
		$image = new Imagick();
		$image->readImage($file);
		if ($file_type === "3") {
			$image->setImageFormat('webp');
			$image->setImageCompressionQuality($compression_quality);
			$image->setOption('webp:lossless', 'true');
		}
		$image->writeImage($output_file);
		return $output_file;
	}
	$tempInfo .= adminError($file . ' Sunucunuzda imagewebp bulunmuyor.');
	return false;
}

function sqlQueryWindow()
{
	$out = '<form method="post" id="SQLQuery" action="">
		<div class="st-form-line">	
        	<span class="st-labeltext">SQL Query : </span><br /><br />
			<textarea class="form-control" rows="30" name="query"></textarea>
		</div>
		' . v5Admin::simpleFormFooter() . '
	</form>';
	return $out;
}

function teknik()
{
	$tArray = array(
		'query' => 'Veri tabanı sorgusu çalıştır',
		'update' => 'Sürüm güncelleme kontrolünü çalıştır',
		'update-lang' => 'Dil güncelleme kontrolünü çalıştır',
		'update-tempemail' => 'E-Posta şablonları güncelleme kontrolünü çalıştır',
		'update-menu' => 'Yönetim Menüsünü yenile',
		'temp-2-utf8' => 'Şablon dosyası encode düzenle',
		'utf8-bom' => 'UTF-8 BOM veya hatalı PHP başlangıç olan dosyaları göster',
		'repair-seo' => 'SEO URLleri düzenle',
		'repair-basket' => 'Sepet durumlarını güncelle',
		'repairdb' => 'Veri tabanını tamir et',
		'optimizedb' => 'Veri tabanını optimize et',
		'langdb' => 'Veri tabanını çoklu dile uygun hale getir',
		'langurun' => 'Ürün tablo fieldları tiplerini (varchar) TEXT olarak güncelle.',
		'breadcrumb' => 'Breadcrumb güncelle',
		'var-filter' => 'Ürün varyasyonları, filtreler ile eşitle',
		'updatev3stocks' => 'Ürün v3 varyasyonlarını, v4 varyasyon yapısı ile güncelle',
		'updatestocks' => 'Ürün stoklarını, varyasyon stoklar ile eşitle',
		'updatevarstocks' => 'Olmayan varyason stoklarını, ürün stoğu baz alarak olarak ekle',
		'updateproductIDs' => 'Ürün IDlerini sıfırla (API/XML kullanımında çalıştırılmamalıdır.)',
		'updateproductnames' => 'Ürün başlıklarını düzenle (Ör : İlk Harfleri Büyük Ürün)',
		'updateproductprices' => 'Ürün fiyatlarını yuvarla (Kuruşları kaldırır.)',
		'updateproductsales' => 'Ürün satış adet alanlarını güncelle',
		'cleanproduct' => 'Aynı ürünleri temizle',
		'cleanvars' => 'Gereksiz varyasyon girişlerini temizle',
		'cleancat' => 'Aynı kategorileri temizle',
		'cleanbrand' => 'Aynı markaları temizle',
		'fixgtin' => 'GTIN girilmeyen ürün / varyasyonlara, rastgele GTIN değeri yükle',
		'fixgtin2' => 'Tüm ürün / varyasyonlara, rastgele GTIN değeri yükle',
		'fixbrand' => 'Markasız ürünleri düzenle',
		'emptycats' => 'Ürünsüz kategorileri pasif et',
		'resizepics' => 'Ürün büyük resimleri boyutlandır (1000px)',
		'convertpics' => 'Resimleri webp formatına dönüştür (* Bazı pazaryerleri webp desteklememektedir. *)',
		'brokenpics' => 'Hatalı resimleri sil',
		'seopics' => 'Ürün ve paket resim adlarını SEO ya uygun güncelle',
		'cleanpics' => 'Kullanılmayan resimleri sil',
		'passivepics' => 'Resmi olmayan ürünleri pasif et',
		'allpics' => 'Resim klasörünü boşalt',
		'cleanimagecache' => 'Resim Cache i sil',
		'updateuserorder' => 'Tüm Kullanıcı Cirolarını Güncelle',
		'emaillogclean' => 'E-Posta Loglarını Sil',
		'cronjoblogview' => 'Cron-Job Log Göster',
		'updatepics-google' => 'Resimsiz ürünleri güncelle (Google Images - Manuel)',
		'updatepics-googleall' => 'Resimsiz ürünleri güncelle (Google Images - Otomatik)',
		'backup-basket' => 'Eski Sepet verilerini arşive taşı (1 Yıldan Eski)',
		//'updatepics-bing'=>'Resimsiz ürünleri güncelle (Bing Images - Manuel)',
		//'updatepics-bingall'=>'Resimsiz ürünleri güncelle (Bing Images - Otomatik)',

	);
	uasort($tArray, "Ascending");
	$out = '<div class="button-box"><table class="teknik-table"><tr><td><select id="teknik" class="form-select"><option value="">Lütfen işlemi seçin </option>';
	foreach ($tArray as $k => $v) {
		$out .= "<option value='$k' " . ($k == $_GET['act'] ? 'selected' : '') . ">$v</option>\n";
	}
	$out .= '</select></td><td>&nbsp;</td><td>' . v4Admin::simpleButton('#', 'window.location.href = \'s.php?f=teknik.php&act=\'+$(\'#teknik\').val();', 'btn-primary', 'Gönder', '_self') . '</td></tr></table></div>';
	return $out;
}

function Ascending($a, $b)
{
	static $charOrder = array('a', 'b', 'c', 'ç', 'd', 'e', 'f', 'g', 'ğ', 'h', 'ı', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'ö', 'p', 'r', 's', 'ş', 't', 'u', 'ü', 'v', 'y', 'z');

	$a = mb_strtolower($a);
	$b = mb_strtolower($b);

	for ($i = 0; $i < mb_strlen($a) && $i < mb_strlen($b); $i++) {
		$chA = mb_substr($a, $i, 1);
		$chB = mb_substr($b, $i, 1);
		$valA = array_search($chA, $charOrder);
		$valB = array_search($chB, $charOrder);
		if ($valA == $valB) continue;
		if ($valA > $valB) return 1;
		return -1;
	}

	if (mb_strlen($a) == mb_strlen($b)) return 0;
	if (mb_strlen($a) > mb_strlen($b))  return -1;
	return 1;
}

function generateRandomEANCode()
{
	$time = rand(1000000000, 9999999999);

	$code = '20' . str_pad($time, 10, '0');
	$weightflag = true;
	$sum = 0;

	for ($i = strlen($code) - 1; $i >= 0; $i--) {
		$sum += (int)$code[$i] * ($weightflag ? 3 : 1);
		$weightflag = !$weightflag;
	}
	$code .= (10 - ($sum % 10)) % 10;
	return $code;
}

function generateRandomEANCode2()
{
	$no = rand(0, 999999999999);
	$no = str_pad($no, 12, "0", STR_PAD_LEFT);
	return $no;
}

function generateRandomEAN($number)
{
	$code = '8697204' . str_pad($number, 4, '0');
	$weightflag = true;
	$sum = 0;
	// Weight for a digit in the checksum is 3, 1, 3.. starting from the last digit. 
	// loop backwards to make the loop length-agnostic. The same basic functionality 
	// will work for codes of different lengths.
	for ($i = strlen($code) - 1; $i >= 0; $i--) {
		$sum += (int) $code[$i] * ($weightflag ? 3 : 1);
		$weightflag = !$weightflag;
	}
	$code .= (10 - ($sum % 10)) % 10;
	return $code;
}

function updateTLang()
{
	my_mysql_query("ALTER TABLE `lang` ADD UNIQUE(`ID`)");
	my_mysql_query("ALTER TABLE `lang` CHANGE `ID` `ID` INT(11) NOT NULL AUTO_INCREMENT");

	global $tempInfo;
	if (!function_exists('curl_init')) {
		$tempInfo .= adminErrorv5('Sunucunuzda cURL aktif değil. Dil güncellemenin tamamlanamabilmesi için cURL desteğinin aktid edilmesi gerekmetedir.');
		return;
	}

	$url = 'https://v5.shopphpdemo.com/langxml.php';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 59);
	$result = curl_exec($ch);
	curl_close($ch);

	$open = simplexml_load_string($result);
	$dili = 0;
	foreach ($open->dil as $dil) {
		$dil->xkey = trim($dil->xkey);
		if (!$dil->xkey)
			continue;

		if (!hq("select ID from lang where `key` like '" . $dil->xkey . "'")) {
			$dil->xvalue = htmlspecialchars_decode(trim($dil->xvalue));
			my_mysql_query("INSERT INTO `lang` (`ID`, `key`, `code`, `value`) VALUES (null, '" . $dil->xkey . "', 'TR', '" . addslashes($dil->xvalue) . "')");
			$tempInfo .= adminInfov5('Dil veri tabanında ' . $dil->xkey . ' olmadığından <xmp>' . $dil->xvalue . '</xmp> değeri ile eklendi.');
			$dili++;
		}
	}
	if ($dili)
		$tempInfo .= adminInfov5('Dil güncelleme kontrolü tamamlandı. Veri tabanında bulunmayan toplam ' . $dili . ' satır eklendi.');
	else
		$tempInfo .= adminInfov5('Dil güncelleme kontrolü tamamlandı. Veri tabanında eksik dil satırı bulunmuyor.');
}

function updateTEmail()
{
	global $tempInfo;
	if (!function_exists('curl_init')) {
		$tempInfo .= adminErrorv5('Sunucunuzda cURL aktif değil. E-posta şablon güncellemenin tamamlanamabilmesi için cURL desteğinin aktid edilmesi gerekmetedir.');
		return;
	}
	$url = 'https://v5.shopphpdemo.com/emailxml.php';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 59);
	$result = curl_exec($ch);
	curl_close($ch);

	$open = simplexml_load_string($result);
	$dili = 0;
	foreach ($open->item as $t) {
		$t->code = trim($t->code);
		$t->email = trim($t->email);
		if (!$t->code)
			continue;
		// // (`ID`, `code`, `email`, `name`, `title`, `body`)
		if (!hq("select ID from sablonEmail where `code` like '" . $t->code . "'")) {
			my_mysql_query("INSERT INTO `sablonEmail` (`ID`, `code`, `email`, `name`, `title`, `body`) VALUES (null, '" . $t->code . "', '" . $t->email . "', '" . addslashes($t->name) . "', '" . addslashes($t->title) . "', '" . addslashes($t->body) . "')");
			$tempInfo .= adminInfov5('E-Posta şablon veri tabanında ' . $t->code . ' olmadığından <xmp>' . $t->title . '</xmp> başlığı ile eklendi.');
			$dili++;
		}
	}
	if ($dili)
		$tempInfo .= adminInfov5('E-posta şablon güncelleme kontrolü tamamlandı. Veri tabanında bulunmayan toplam ' . $dili . ' şablon eklendi.');
	else
		$tempInfo .= adminInfov5('E-posta şablon güncelleme kontrolü tamamlandı. Veri tabanında eksik şablon bulunmuyor.');
}

function updateAdminMenu($clean = false)
{
	global $tempInfo;
	if (!function_exists('curl_init')) {
		$tempInfo .= adminErrorv5('Sunucunuzda cURL aktif değil. Yönetim menü güncellemenin tamamlanamabilmesi için cURL desteğinin aktid edilmesi gerekmetedir.');
		return;
	}
	if ($clean)
		my_mysql_query("truncate table adminmenu", 1);
	$url = 'https://v5.shopphpdemo.com/menuxml.php';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 59);
	$result = curl_exec($ch);
	curl_close($ch);

	$open = simplexml_load_string($result);
	$menu = 0;
	foreach ($open->item as $item) {
		if (!hq("select ID from adminmenu where Adi = '" . $item->Adi . "' AND parentID='" . $item->parentID . "'")) {
			my_mysql_query("INSERT INTO `adminmenu` (`ID`, `Adi`, `parentID`, `Icon`, `Dosya`, `Sira`, `SiteTipi`, `Aktif`) 
				VALUES 
				('" . $item->ID . "', '" . $item->Adi . "', '" . $item->parentID . "', '" . $item->Icon . "', '" . $item->Dosya . "', '" . $item->Sira . "', '" . $item->SiteTipi . "', '" . $item->Aktif . "')");
			$tempInfo .= adminInfov5('Yönetim menü veri tabanında ' . $item->Adi . ' eklendi.');
			$menu++;
		}
	}
	$tempInfo .= adminInfov5('Yönetim menü güncelleme kontrolü tamamlandı. Toplam ' . $menu . ' satır eklendi.');
	cleanCache();
}
