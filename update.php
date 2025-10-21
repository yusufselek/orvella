<?php
@set_time_limit(0);
require('include/all.php');
require('include/xmlExport.php');
if ($_GET['clean']) {
	my_mysql_query('delete from cache');
	cleancache();
	exit();
}
/*
$q = my_mysql_query("SHOW COLUMNS FROM urun");
while($d = my_mysql_fetch_array($q))
{
	echo debugArray($d);
	if(!(stristr($d['Type'],'varchar') === false))
		my_mysql_query("ALTER TABLE `urun` CHANGE `".$d['Field']."` `".$d['Field']."` TEXT  CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL");
}

exit();
*/

function piyasalarUpdate($doviz)
{
	$doviz = str_replace('USD', 'Dolar', $doviz);	
	$doviz = str_replace('EUR', 'Euro', $doviz);	

	$url = 'https://www.shopphp.net/doviz.php?d=' . $doviz . '&t=' . siteConfig('dovizType');
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 5);
	$result = curl_exec($ch);
	curl_close($ch);
	return (float)$result;
}


function piyasalarUpdate2($doviz)
{
    $url = "https://www.tcmb.gov.tr/kurlar/today.xml";
    
    $xml = simplexml_load_file($url);
    if (!$xml) {
        die("TCMB verisi çekilemedi.");
    }
    
    foreach ($xml->Currency as $currency) {
        if ($currency['CurrencyCode'] == $doviz) {
            return (float) $currency->BanknoteSelling;
        }
    }
    
    return null;
}

function dovizGuncelle()
{
	global $pazarArray;
	$doviz = array();
	$out = '';
	{
		$bArray = array('USD' => 'USD', 'EUR' => 'EUR', 'GBP' => 'GBP', 'CHF' => 'CHF', 'JPY' => 'JPY', 'ZAR' => 'ZAR');
		foreach ($bArray as $k => $v) {

			if (hq("select ID from fiyatbirim where code like '" . $v . "'")) {
					$doviz[$v] = (float)piyasalarUpdate($k);
				$doviz[$v] *= (float)(1 + (float)str_replace(',', '.', siteConfig('dovizfark')));
				$out .= '<strong>' . $k . '</strong> : ' . $doviz[$v] . ' TL<br />';
			}

			if ((float)$doviz[$v] > 2)
				my_mysql_query("update fiyatbirim set value='" . $doviz[$v] . "' where code like '" . $v . "'");
			if (my_mysql_affected_rows()) {
				foreach ($pazarArray as $p) {
					my_mysql_query("update urun set $p = 1 where fiyatBirim = '" . $v . "'");
				}
			}
		}
	}
	return $out;
}
$out = '';
function updateCheck()
{
	global $out,$autoPaymentStatus;
	autoAddFormField('urun', 'nsold', 'INT');
	try {
		$out .= (Sepet::sepetZamanAsimiKontrol() ? 'Sepet zaman aşımı kontrolü çalıştırıldı.<br />' : '');
		$out .= (Sepet::sepetHatirlatmaKontrol() ? 'Sepet hatırlatma kontrolü çalıştırıldı.<br />' : '');
	} catch (Exception $e) {
		$mail = '<div class="error">';
		$mail .= 'Sepet zaman aşımı gönderimi sırasında hata alındı.<br />';
		$mail .= 'Hata : ' . $e->getMessage();
		$mail .= '</div>';
		$out .= $mail;
		my_mail(siteConfig('adminMail'), 'Cron Hatasi Alindi - Sepet', $mail, getHeaders(siteConfig('adminMail')));
	}

	try {
		spEmail::progressQueue();
		$out .= 'Bekleyen e-postalar gönderildi.<br />';
	} catch (Exception $e) {
		$mail = '<div class="error">';
		$mail .= 'Bekleyen e-postalar gönderilirken hata alındı.<br />';
		$mail .= $e->getMessage();
		$mail .= '</div>';
		$out .= $mail;
		my_mail(siteConfig('adminMail'), 'Cron Hatasi Alindi - E-Posta', $mail, getHeaders(siteConfig('adminMail')));
	}

	if(siteConfig('kupongonder'))
	{
		require_once($yonetimDizini . 'include/xmlImport.php');
		require_once($yonetimDizini . 'include/lib-template.php');
		
		$autoPaymentStatus = 52;
		$q = my_mysql_query("select siparis.ID from siparis,sepet,grupkupon where sepet.randStr = siparis.randStr AND (siparis.durum=2 OR (siparis.durum =1 AND odemeID=13)) AND grupkupon.urunID=sepet.urunID AND sepet.adet > 0 group by sepet.randStr",1);
		while($d = my_mysql_fetch_array($q))
		{
			$_POST['durum'] = 52;
			changeOrderStatus($d['ID'], 52);
			my_mysql_query("update siparis set durum = 52 where ID='".$d['ID']."'");
			$out.=$d['ID'].' ID sipariş durumu online teslim edildi olarak güncellendi.<br />';

		}
	}

	$q = my_mysql_query("select * from smsrapor where islemNo= 'BEKLEMEDE' order by ID limit 0,100");
	while ($d = my_mysql_fetch_array($q)) {
		sendSMS($d['mesaj'], $d['tel'], $d['ID']);
		$out .= 'Bekleyen ' . $d['ID'] . ' ID numaralı SMS mesajı gönderildi.<br />';
	}
	$check = mktime((date('H')), (date('i') - 30), date('s'), date('m'), date('d'), date('Y'));
	$dateConfig = strtotime(siteConfig('crontabLastUpdate'));
	$out .= "Son Cron-job çalışma zamanı : " . (siteConfig('crontabLastUpdate')) . "<br />";
	$randStr = $_SESSION['randStr'];
	/*
	if (!$_SESSION['checkPayTR_' . $randStr] && ($_GET['act'] != 'tamamlandi') && ($_GET['act'] != 'satinal') && hq("select ID from siparis where data1='OK' AND toplamTutarTLx != '' AND randStr= '" . $_SESSION['randStr'] . "'")) {
		exit('r_finished');
	}
*/
	return ($check > $dateConfig);
}
if (siteConfig('cacheSuresi') >= 3) {
	$check = date('Y-m-d H:i:s', mktime(date('H'), date('i'), (date('s') - 3600), date('m'), date('d'), date('Y')));
	my_mysql_query("delete from cache where tarih < '$check'");
}
if (siteConfig('cacheSuresi') == 1) {
	for ($i = 0; $i <= 10; $i++) {
		$dirArray = scandir('cache/' . $i . '/');
		foreach ($dirArray as $v) {
			$v = 'cache/' . $i . '/' . $v;
			if ((time() - 3600) > filemtime($v)) {
				if (stristr($v, 'index') === false) {
					$out .= "cache dizininden $v silindi.<br>";
					unlink($v);
				}
			}
		}
	}
}
if ($_GET['doviz']) {
	if (siteConfig('updateDoviz')) {
		exit(dovizGuncelle());
	}
	exit('DISABLED');
}

function updateSameCodeStocks()
{
	$i = $j = 0;

	$q = my_mysql_query("select tedarikciCode from urun where tedarikciCode != '' group by tedarikciCode HAVING COUNT(tedarikciCode) > 1)");
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("update urun set active = 0 where stok = 0 AND tedarikciCode = '" . $d['tedarikciCode'] . "'");
		$i++;
	}

	$q = my_mysql_query("select ID,tedarikciCode from urun where active=1 AND tedarikciCode != '' order by fiyat desc group by tedarikciCode HAVING COUNT(tedarikciCode) > 1)");
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("update urun set active = 0 where ID!='" . $d['ID'] . "' AND tedarikciCode = '" . $d['tedarikciCode'] . "'");
		$j++;
	}
	return "Toplam $i ürün kodu stok için kontrol edildi. Toplam $j ürün kodu fiyat için kontrol edildi.<br />";
}

if (updateCheck() || $_GET['up']) {

	if ($shopphp_demo) {
		my_mysql_query("delete from iletisim");
		my_mysql_query("update urun set stok = 100");
		my_mysql_query("update urunvarstok set stok = 100");
	}
	my_mysql_query('update siteConfig set crontabLastUpdate = \'' . (date('Y-m-d H:i:s', mktime(date('H'), date('i'), date('s'), date('m'), date('d'), date('Y')))) . '\'', 1);

	$q = my_mysql_query("select randStr from siparis where tarih < '" . date('Y-m-d H:i:s', mktime(date('H'), date('i'), (date('s') + 600), date('m'), date('d'), date('Y'))) . "' AND durum < 1 AND toplamTutarTLx != '' AND data1 = 'OK' AND DATE(tarih) = CURDATE()", 1);
	while ($d = my_mysql_fetch_array($q)) {
		spPayment::finalizeDB($d['randStr'], 1);
		my_mysql_query("update siparis set durum = 1 where randStr = '" . $d['randStr'] . "'");
		my_mysql_query("update sepet set durum = 1 where randStr = '" . $d['randStr'] . "'");
	}
	$q = my_mysql_query("select randStr,cdurum from siparis where tarih < '" . date('Y-m-d H:i:s', mktime(date('H'), date('i'), (date('s') + 600), date('m'), date('d'), date('Y'))) . "' AND durum = 0 AND cdurum > 0 AND DATE(tarih) = CURDATE()", 1);
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("update siparis set notYonetici='Sipariş ShopPHP tarafından IP kontrolde güncellendi.' where randStr = '" . $d['randStr'] . "'");
		spPayment::finalizeDB($d['randStr'], 1);
		my_mysql_query("update siparis set durum = " . $d['cdurum'] . " where randStr = '" . $d['randStr'] . "'", 1);
		my_mysql_query("update sepet set durum = " . $d['cdurum'] . " where randStr = '" . $d['randStr'] . "'", 1);
	}
	$check = date('Y-m-d H:i:s', mktime(date('H'), date('i'), (date('s')), (date('m') - 1), date('d'), date('Y')));
	my_mysql_query("delete from adminlog where tarih < '$check'", 1);
	my_mysql_query("ALTER TABLE adminlog AUTO_INCREMENT = " . (int)hq("select (ID + 1) from adminlog order by ID desc limit 0,1"), 1);
	my_mysql_query("delete from siparis where randStr = '' OR randStr= '0' OR (email = '' AND name = '')", 1);
	my_mysql_query("ALTER TABLE siparis AUTO_INCREMENT = " . (int)hq("select (ID + 1) from siparis order by ID desc limit 0,1"), 1);

	my_mysql_query("delete from urunvars where urunID='' OR urunID=0");
	my_mysql_query("delete from urunvarstok where urunID='' OR urunID=0");
	my_mysql_query("delete from sepet where adet = 0");


	if (function_exists('autoUpdateDownload'))
		$out .= autoUpdateDownload();
	clearStats();
	if (siteConfig('updateDoviz')) {
		$out .= dovizGuncelle();
	}
	if (siteConfig('updateAltin') && function_exists('spAltin')) {
		$hg = spAltin();
		if ($hg > 800) {
			mysql_query("update fiyatbirim set value = '" . $hg . "' where code like 'HA'");
			$out .= 'Has altın fiyatı : ' . $hg . '<br />';
		}
	}
	$q = my_mysql_query("select urunID from pazaryeri where hata = 1 AND DATE(tarih) < DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("update urun set pazok = 1 where ID='" . $d['urunID'] . "'");
		$t++;
	}
	if ((int)$t > 0) $out .= ('Toplam <strong>' . (int)$t . '</strong> ürün cron servisine eklendi. Ürünler sırası ile tekrar gönderilecek. Hata alınmaması durumunda log bu listede güncellenecektir.<br />');
	$path = 'secure/bayiXML/';
	if ($handle = opendir($path)) {
		while (false !== ($file = readdir($handle))) {
			if ((stristr($file,'.xml') === false)) continue;
			if ((time() - filectime($path . $file)) > (60 * 60 * 24 * 3)) {
				unlink($path . $file);
			}
		}
	}
	if (hq("select ID from otopromosyon limit 0,1")) {
		$gun1 = hq("select gun from otopromosyon order by gun asc limit 0,1");
		$gun2 = hq("select son from otopromosyon order by son desc limit 0,1");
		$q = my_mysql_query("select randStr from siparis where datediff(CURDATE(), tarih) > " . (int)$gun1 . " AND datediff(CURDATE(), tarih) < " . (int)$gun2 . " AND otopromosyon = 0 AND durum > 2 AND durum < 90");
		while ($d = my_mysql_fetch_array($q)) {
			$out .= ''.otoPromosyon($d['randStr']);
		}
	}
	if (siteConfig('sepetteslimform')) {
		$q = my_mysql_query("select * from siparis where randStr not like '%-%' AND durum = 81 AND yorum = '' AND tarih > '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 14, date("Y"))) . "' AND tarih < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 2, date("Y"))) . "' group by randStr");
		while ($d = my_mysql_fetch_array($q)) {
			$sepet = new Sepet($d['randStr']);
			$sepet->sepetInfoMail($d, 'Sepet_Puan');
			my_mysql_query("update siparis set yorum = 'Ürün yorum e-postası gönderildi.' where ID='" . $d['ID'] . "'", 1);
			$out .= $d['randStr'] . ' numaralı sipariş için ürün değelendirme e-postası gönderildi.<br />';
		}
	}
	$silinen = 0;
	$q = my_mysql_query("select siparis.ID,siparis.randStr from siparis,sepet where siparis.randStr = sepet.randStr AND siparis.koruma != 1 AND siparis.durum = 0 AND siparis.tarih != '0000-00-00' AND siparis.tarih < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 15, date("Y"))) . "'");
	while ($d = my_mysql_fetch_array($q)) {
		if (!hq("select ID from sepet where durum > 0 AND randStr = = '" . $d['randStr'] . "'")) {
			my_mysql_query("delete from siparis where durum = 0 AND randStr = '" . $d['randStr'] . "'");
			my_mysql_query("delete from sepet where durum = 0 AND randStr = '" . $d['randStr'] . "'");
			$silinen++;
		}
	}
	$q = my_mysql_query("select ID,randStr from sepet where durum = 0 AND tarih != '0000-00-00' AND tarih < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 15, date("Y"))) . "'");
	while ($d = my_mysql_fetch_array($q)) {
		if (!hq("select ID from siparis where (durum > 0 OR koruma = 1) AND randStr = = '" . $d['randStr'] . "'")) {
			my_mysql_query("delete from siparis where durum = 0 AND randStr = '" . $d['randStr'] . "'");
			my_mysql_query("delete from sepet where durum = 0 AND randStr = '" . $d['randStr'] . "'");
			$silinen++;
		}
	}
	my_mysql_query("delete from siparis where koruma != 1 AND durum = 0 AND tarih != '0000-00-00' AND tarih < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 15, date("Y"))) . "'", 1);
	if (my_mysql_affected_rows())
		$out .= $silinen . ' tamamlanmamış sipariş bilgisi 15 günü geçtiği, koruma olmadığı ve zaman aşımına uğradığı için silindi.<br />';
	my_mysql_query("delete from userLog where `date` < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 30, date("Y"))) . "'", 1);
	my_mysql_query("delete from adminlog where `tarih` < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), (date("Y") - 1))) . "'", 1);
	my_mysql_query("delete from stats where k like 'urunhit_%' AND k not like 'urunhit_" . date('Y') . "%'", 1);
	my_mysql_query("delete from stats where k like 'mailc_%' AND v != '" . date('Y-m-d') . "'");
	my_mysql_query("delete from epostalog where `to` like '' OR subject like '' OR  subject like '%mail order%' OR `tarih` < '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 120, date("Y"))) . "'", 1);
	if (my_mysql_affected_rows())
		$out .= max(0, my_mysql_affected_rows()) . ' eposta log 120 günü geçtiği için silindi.<br />';
	my_mysql_query("ALTER TABLE siparis AUTO_INCREMENT = " . hq("select (ID + 1) from siparis order by ID desc limit 0,1"));
	my_mysql_query("ALTER TABLE stats AUTO_INCREMENT = " . hq("select (ID + 1) from stats order by ID desc limit 0,1"));
	my_mysql_query("ALTER TABLE sepet AUTO_INCREMENT = " . hq("select (ID + 1) from sepet order by ID desc limit 0,1"));
	my_mysql_query("ALTER TABLE userLog AUTO_INCREMENT = " . hq("select (ID + 1) from userLog order by ID desc limit 0,1"));
	my_mysql_query("ALTER TABLE adminlog AUTO_INCREMENT = " . hq("select (ID + 1) from adminlog order by ID desc limit 0,1"));
	my_mysql_query("ALTER TABLE epostalog AUTO_INCREMENT = " . hq("select (ID + 1) from epostalog order by ID desc limit 0,1"));
	my_mysql_query("update urun set fiyatBirim = 'TL' where fiyatBirim = ''");
	spEmail::checkForUserDays('birthdate', 'automail_BirthDay', 'Dogum_Gunu');
	$out .= 'Bekleyen, doğum günü tebrik e-postaları gönderildi.<br />';
	my_mysql_query("update config set cvalue = '0," . hq("select (urun.fiyat * fiyatbirim.value) x from urun,fiyatbirim where urun.active = 1 AND urun.fiyatBirim = fiyatbirim.code order by x desc limit 0,1") . "' where ckey = 'filterFiyat' AND cvalue like '%,%'");
	$q = my_mysql_query("select ID from urun where pakID != ''");
	while ($vd = my_mysql_fetch_array($q)) {
		urunPaketGuncelle($vd['ID']);
	}
	$url = 'https://www.shopphp.net/xml.php?domain=' . $_SERVER['HTTP_HOST'];
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 3);
	$xmlFile = curl_exec($ch);
	curl_close($ch);
	if ($xmlFile) {
		my_mysql_query("update temp set text= '' where code like 'news\\_%'");
		$xml = new SimpleXMLElement($xmlFile);
		foreach ($xml->news as $news) {
			if (!$disablehelp)
				$out .= "Haber kodu : news_" . $news->ID . " (" . $news->title . ") kontrol edildi.<br>";
			tempUpdate('news_' . $news->ID, '<' . '?xml version="1.0" encoding="UTF-8"?' . '><newscontent>' . $news->asXML() . '</newscontent>');
		}
		my_mysql_query("delete from temp where text='' AND code like 'news\\_%'");
	}
	$url = 'https://www.shopphp.net/xml.php?check=' . $_SERVER['HTTP_HOST'];
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 3);
	$result = curl_exec($ch);
	curl_close($ch);
	if (!(stristr($result, '<destek>') === false)) {
		$xml = new SimpleXMLElement($result);
		set_stats('destek_tarih', $xml->destek->date);
		set_stats('destek_gun', $xml->destek->day);
		$out .= "Destek Süresi : " . $xml->destek->date . " (" . $xml->destek->day . ")<br/>";
	} else {
		set_stats('destek_tarih', '');
		set_stats('destek_gun', '');
	}
	$url = 'https://www.shopphp.net/ip.php';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 3);
	$result = curl_exec($ch);
	curl_close($ch);
	set_stats('outIP', $result);
	$out .= "Server Out IP : $result<br/>";
	$url = 'https://www.shopphp.net/gelecek.txt';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 3);
	$result = curl_exec($ch);
	curl_close($ch);
	list($surum, $oran) = explode('|', $result);
	set_stats('gelecek_surum', $surum);
	set_stats('gelecek_oran', $oran);
	$out .= "Gelecek Sürüm : $surum, %$oran<br/>";
	$sitemapUrl = str_replace('update.php', 'sitemap.xml', selfURL());
	function myCurl($url)
	{
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 5);
		curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		return $httpCode;
	}
	//Google
	$url = "https://www.google.com/webmasters/sitemaps/ping?sitemap=" . $sitemapUrl;
	$returnCode = myCurl($url);
	$out .= "<p>Google Sitemap ping tamamlandı. (Dönüş kodu: $returnCode).</p>";
	/*
	//Bing / MSN
	$url = "https://www.bing.com/ping?siteMap=" . $sitemapUrl;
	$returnCode = myCurl($url);
	$out .=  "<p>Bing / MSN Sitemap ping tamamlandı. (Dönüş kodu: $returnCode).</p>";
	//ASK
	$url = "https://submissions.ask.com/ping?sitemap=" . $sitemapUrl;
	$returnCode = myCurl($url);
	$out .=  "<p>ASK.com Sitemap ping tamamlandı. (Dönüş kodu: $returnCode).</p>";
	*/
	$dirArrays = array('include/', 'secure/');
	foreach ($dirArrays as $dir) {

		$dirArray = (array)scandir($dir);
		foreach ($dirArray as $v) {
			if (substr($v, 0, 4) != 'log-')
				continue;
			$v = $dir . $v;
			if ((time() - 259200) > filemtime($v)) {
				$out .= "Süresi geçen log dosyası <strong>$v</strong> silindi.<br />";
				unlink($v);
			}
		}
	}
	autoAddFormField('urun', 'syorum', 'INT');
	$q = my_mysql_query("select urunID from urunYorum where onay =1 AND tip =0 group by urunID", 1);
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("update urun set syorum = '" . hq("select count(ID) from urunYorum where tip=0 AND urunID='" . $d['urunID'] . "' AND onay=1") . "' where ID='" . $d['urunID'] . "' limit 1");
	}
	$out .= "Ürün yorum sayıları güncellendi.<br />";
	$out .= "Update Tamamlandı.";
	if ($_SESSION['admin_isAdmin'])
		echo '<html>
		<head>
		<link rel="stylesheet" href="assets/css/cron.css" />
		</head>
		<body>
		<div id="cron-log">
			<h1>Cron-Job Log</h1>
			<hr />
			' . $out . '</div>
		</body>
		</html>';
	else
		echo "Cron-Job başarıyla çalıştı.";
} else exit('Update Cron : update-cron-waits-for-time');
