<?
if (count(get_included_files()) <= 1) exit("İzinsiz giriş.");

$table = (isset($_GET['type']) && $_GET['type'] == 'irsaliye' ? 'irsaliye' : 'fatura');
$randStr = (isset($_GET['sipNo']) ? $_GET['sipNo'] : false);

if ($randStr) {
	/* Tek seferde tüm sepet bilgileri hazırlanıyor. */
	$sepetFaturaArray = array();
	$siparisToplamKDV18 = array('KH' => 0, 'KD' => 0);
	$siparisToplamKDV8 = array('KH' => 0, 'KD' => 0);
	$siparisToplamKDV1 = array('KH' => 0, 'KD' => 0);

	$siparisToplamKH = 0;
	$siparisToplam = 0;

	$q = my_mysql_query("select * from siparis where randStr = '" . $_GET['sipNo'] . "'");
	$s = my_mysql_fetch_array($q);

	$sepetPrmomosyonFarki = 0;
	if ($s['promotionUsed']) {
		$sepetPrmomosyonFarki = (1 - (((100 * $s['promotionUsed']) / basketInfo('toplamKDVDahil', $s['randStr'])) / 100));
	}
	//exit($sepetPrmomosyonFarki);
	$q = my_mysql_query("select * from sepet where randStr = '$randStr'");
	while ($d = my_mysql_fetch_array($q)) {

		if ($sepetPrmomosyonFarki)
			$d['ytlFiyat'] = ($d['ytlFiyat'] * $sepetPrmomosyonFarki);

		unset($sepet);
		$faturaAdi = hq("select faturaname from urun where ID='" . $d['urunID'] . "'");
		$sepet['urunName'] = ($faturaAdi ? $faturaAdi : $d['urunName']) . ($d['ozellik1'] ? ' (' . $d['ozellik1'] . ')' : '') . ($d['ozellik2'] ? ' (' . $d['ozellik2'] . ')' : '');
		$sepet['urunBirim'] = hq("select urunBirim from urun where ID='" . $d['urunID'] . "'");
		$sepet['urunID'] = hq("select gtin from urun where ID='" . $d['urunID'] . "'");
		$sepet['kdv'] = (($d['kdv'] ? $d['kdv'] : hq("select kdv from urun where ID='" . $d['urunID'] . "'")) * 100);
		$sepet['adet'] = (float)$d['adet'];

		$sepet['ytlFiyat'] = $sepet['sepetFiyat'] = fm($d['ytlFiyat'], false);
		$sepet['ytlFiyatKH'] = fm(($sepet['ytlFiyat'] / (1 + ($sepet['kdv'] / 100))), false);
		$sepet['toplam'] = fm(($sepet['ytlFiyat'] * $sepet['adet']), false);
		$sepet['toplamKH'] = fm(($sepet['ytlFiyatKH'] * $sepet['adet']), false);

		if (!$sepet['urunBirim'])
			$sepet['urunBirim'] = 'Ad.';
		if (!$sepet['urunID'])
			$sepet['urunID'] = $d['urunID'];

		$siparisToplamKH += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplam += ($sepet['ytlFiyat'] * $sepet['adet']);

		switch ($sepet['kdv']) {
			case 20:
			case 18:
				$siparisToplamKDV18['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
				$siparisToplamKDV18['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);
				break;
			case 8:
			case 10:

				$siparisToplamKDV8['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
				$siparisToplamKDV8['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);
				break;
			case 1:
				$siparisToplamKDV1['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
				$siparisToplamKDV1['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);
				break;
		}

		$sepetFaturaArray[] = $sepet;
	}
	/* Eğer kargo tutarı varsa, sepet bilgilerine ekle. */
	if ($s['kargoTutar']) {
		unset($sepet);
		$sepet['urunName'] = 'Kargo Tutarı (' . hq("select name from kargofirma where ID='" . $s['kargoFirmaID'] . "'") . ')';
		$sepet['urunBirim'] = 'Ad.';
		$sepet['kdv'] = 20;
		$sepet['adet'] = 1;

		$sepet['ytlFiyat'] = $sepet['sepetFiyat'] = fm($s['kargoTutar'], false);
		$sepet['ytlFiyatKH'] = fm(($sepet['ytlFiyat'] / (1 + ($sepet['kdv'] / 100))), false);
		$sepet['toplam'] = fm(($sepet['ytlFiyat'] * $sepet['adet']), false);
		$sepet['toplamKH'] = fm(($sepet['ytlFiyatKH'] * $sepet['adet']), false);

		$siparisToplamKH += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplam += ($sepet['ytlFiyat'] * $sepet['adet']);

		$siparisToplamKDV18['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplamKDV18['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);

		$sepetFaturaArray[] = $sepet;
	}

	/* Eğer teslimat farkı varsa, sepet bilgilerine ekle. */
	if ($s['teslimatFark']) {
		unset($sepet);
		$sepet['urunName'] = 'Hizmet Bedeli (' . dbInfo('teslimat', 'name', $s['teslimatID']) . ')';
		$sepet['urunBirim'] = 'Ad.';
		$sepet['kdv'] = 20;
		$sepet['adet'] = 1;
		$sepet['ytlFiyat'] = $sepet['sepetFiyat'] = fm($s['teslimatFark'], false);
		$sepet['ytlFiyatKH'] = fm(($sepet['ytlFiyat'] / (1 + ($sepet['kdv'] / 100))), false);
		$sepet['toplam'] = fm(($sepet['ytlFiyat'] * $sepet['adet']), false);
		$sepet['toplamKH'] = fm(($sepet['ytlFiyatKH'] * $sepet['adet']), false);

		$siparisToplamKH += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplam += ($sepet['ytlFiyat'] * $sepet['adet']);

		$siparisToplamKDV18['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplamKDV18['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);

		$sepetFaturaArray[] = $sepet;
	}

	/* Eğer ödeme tipi farkı varsa, sepet bilgilerine ekle. */
	if ($s['degisimYTL']) {
		unset($sepet);
		$sepet['urunName'] = 'Hizmet Bedeli (' . $s['odemeTipi'] . ')';
		$sepet['urunBirim'] = 'Ad.';
		$sepet['kdv'] = 20;
		$sepet['adet'] = 1;

		$sepet['ytlFiyat'] = $sepet['sepetFiyat'] = fm($s['degisimYTL'], false);
		$sepet['ytlFiyatKH'] = fm(($sepet['ytlFiyat'] / (1 + ($sepet['kdv'] / 100))), false);
		$sepet['toplam'] = fm(($sepet['ytlFiyat'] * $sepet['adet']), false);
		$sepet['toplamKH'] = fm(($sepet['ytlFiyatKH'] * $sepet['adet']), false);

		$siparisToplamKH += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplam += ($sepet['ytlFiyat'] * $sepet['adet']);

		$siparisToplamKDV18['KH'] += ($sepet['ytlFiyatKH'] * $sepet['adet']);
		$siparisToplamKDV18['KD'] += ($sepet['ytlFiyat'] * $sepet['adet']);

		$sepetFaturaArray[] = $sepet;
	}

	$siparisToplam = fm($siparisToplam, false);
	$siparisToplamKH = fm($siparisToplamKH, false);
	$siparisToplamKDV18['KH'] = fm($siparisToplamKDV18['KH'], false);
	$siparisToplamKDV18['KD'] = fm($siparisToplamKDV18['KD'], false);
	$siparisToplamKDV8['KH'] = fm($siparisToplamKDV8['KH'], false);
	$siparisToplamKDV8['KD'] = fm($siparisToplamKDV8['KD'], false);
	$siparisToplamKDV1['KH'] = fm($siparisToplamKDV1['KH'], false);
	$siparisToplamKDV1['KD'] = fm($siparisToplamKDV1['KD'], false);

	$faturaOranCarpim = ((float)$s['toplamTutarTL'] / $siparisToplam);

	foreach ($s as $k => $v) {
		$s[$k] = str_replace(array("\r", "\n"), '', trim(addslashes($v)));
	}

	if (!$s['address2']) $s['address2'] = $s['address'];
	if (!$s['city2']) $s['city2'] = $s['city'];
	if (!$s['semt2']) $s['semt2'] = $s['semt'];

	preg_match_all('!\d+(?:\.\d+)?!', $s['odemeTipi'], $matches);
	list($matches) = explode('(', $s['odemeTipi']);
	$s['odemeTipi'] = $matches;

	list($tt, $ts) = explode(' ', $s['tarih']);
	list($tyil, $tay, $tgun) = explode('-', $tt);
	list($tsa, $tda, $tsan) = explode(':', $ts);

	/* Statik Veriler */
	$v_makro[] = array('key' => 'siparis_no', 'value' => $s['randStr']);
	$v_makro[] = array('key' => 'teslimat_adresi', 'value' => $s['address']);
	$v_makro[] = array('key' => 'teslimat_il', 'value' => hq('select name from iller where plakaID=\'' . $s['city'] . '\''));
	$v_makro[] = array('key' => 'teslimat_ilce', 'value' => hq('select name from ilceler where ID=\'' . $s['semt'] . '\''));
	$v_makro[] = array('key' => 'fatura_ad_soyad', 'value' => ucwords($s['firmaUnvani'] ? $s['firmaUnvani'] : $s['name'] . ' ' . $s['lastname']));
	$v_makro[] = array('key' => 'fatura_ad_soyad2', 'value' => ucwords($s['name'] . ' ' . $s['lastname']));
	if($s['tckNo']){
        $v_makro[] = array('key' => 'fatura_tckno', 'value' => $s['tckNo']);
    }else{
        $v_makro[] = array('key' => 'fatura_tckno', 'value' => 'Nihai Tüketici');
    }

	$v_makro[] = array('key' => 'fatura_firmaUnvani', 'value' => ucwords($s['firmaUnvani']));
	$v_makro[] = array('key' => 'fatura_adresi', 'value' => $s['address2']);
	$v_makro[] = array('key' => 'fatura_ilce', 'value' => hq('select name from ilceler where ID=\'' . $s['semt2'] . '\''));
	$v_makro[] = array('key' => 'fatura_sehir', 'value' => hq('select name from iller where plakaID=\'' . $s['city2'] . '\''));
	$v_makro[] = array('key' => 'fatura_vergi_dairesi', 'value' => ucwords($s['vergiDaire']));
	$v_makro[] = array('key' => 'fatura_vergi_numarasi', 'value' => $s['vergiNo']);
	$v_makro[] = array('key' => 'fatura_duzenleme_tarihi', 'value' => date('d.m.Y'));
	$v_makro[] = array('key' => 'fatura_duzenleme_saati', 'value' => date('H:i'));
	$v_makro[] = array('key' => 'fatura_duzenleme_tarihi2', 'value' => date('d.m.Y'));
	$v_makro[] = array('key' => 'fatura_duzenleme_saati2', 'value' => date('H:i'));
	$v_makro[] = array('key' => 'fatura_siparis_tarihi', 'value' => "$tgun.$tay.$tyil");
	$v_makro[] = array('key' => 'fatura_siparis_saati', 'value' => "$tsa:$tda");
	$v_makro[] = array('key' => 'fatura_siparis_tarihi2', 'value' => "$tgun.$tay.$tyil");
	$v_makro[] = array('key' => 'fatura_siparis_saati2', 'value' => "$tsa:$tda");
	$v_makro[] = array('key' => 'fatura_barkod', 'value' => '<img src="../include/3rdparty/barcode.php?randStr=' . $s['randStr'] . '">');
	$v_makro[] = array('key' => 'kargoSeriNo', 'value' => $s['kargoSeriNo']);
	$v_makro[] = array('key' => 'user_gsmno', 'value' => $s['ceptel']);
	$v_makro[] = array('key' => 'uye_e-posta', 'value' => $s['email']);
	$v_makro[] = array('key' => 'kargo_firma', 'value' => hq("select name from kargofirma where ID='" . $s['kargoFirmaID'] . "'"));
	$v_makro[] = array('key' => 'siparis_data1', 'value' => $s['data1']);
	$v_makro[] = array('key' => 'urun_birim', 'value' => fiyatBirim('TL'));
	$v_makro[] = array('key' => 'teslimat_notu', 'value' => $s['notYonetici']);
	$v_makro[] = array('key' => 'odeme_tipi', 'value' => 'Bu fatura bedeli ' . $s['odemeTipi'] . ' ile ödenmiştir');

	/* Sepet Verileri */
	$v_makro[] = array('key' => 'urun_kodu', 'value' => sepetfaturadetay('urunID'));
	$v_makro[] = array('key' => 'urun_urunbirim', 'value' => sepetfaturadetay('urunBirim'));
	$v_makro[] = array('key' => 'urun_adi', 'value' => sepetfaturadetay('urunName'));
	$v_makro[] = array('key' => 'urun_adi_kisa', 'value' => sepetfaturadetay('urunName_30'));
	$v_makro[] = array('key' => 'urun_kdv', 'value' => sepetfaturadetay('kdv'), true);
	$v_makro[] = array('key' => 'urun_miktari', 'value' => sepetfaturadetay('adet'));
	$v_makro[] = array('key' => 'urun_sepet_tutari', 'value' => sepetfaturadetay('sepetFiyat', true));
	$v_makro[] = array('key' => 'urun_tutari', 'value' => sepetfaturadetay('ytlFiyatKH', true));
	$v_makro[] = array('key' => 'urun_tutari_toplam', 'value' => sepetfaturadetay('toplam', true));
	$v_makro[] = array('key' => 'urun_tutari_toplam_kh', 'value' => sepetfaturadetay('toplamKH', true));
	$v_makro[] = array('key' => 'siparis_aratoplam', 'value' => (sepetfaturadetay('ara_toplam', true)));
	$v_makro[] = array('key' => 'siparis_genel_toplam', 'value' => (sepetfaturadetay('genel_toplam', true)));
	$v_makro[] = array('key' => 'kdv_tutari', 'value' => (sepetfaturadetay('kdv_tutari', true)));

	/* Sipariş Verileri */
	$v_makro[] = array('key' => 'yaziyla_genel_toplam', 'value' => yaziyacevir(sepetfaturadetay('genel_toplam')));
	$v_makro[] = array('key' => 'kdv_tutari_detay18', 'value' => (sepetfaturadetay('kdv_tutari_18', true)));
	$v_makro[] = array('key' => 'kdv_tutari_detay8', 'value' => (sepetfaturadetay('kdv_tutari_8', true)));
	$v_makro[] = array('key' => 'kdv_tutari_detay1', 'value' => (sepetfaturadetay('kdv_tutari_1', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay18', 'value' => (sepetfaturadetay('siparis_tutari_18', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay8', 'value' => (sepetfaturadetay('siparis_tutari_8', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay1', 'value' => (sepetfaturadetay('siparis_tutari_1', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay_kh_18', 'value' => (sepetfaturadetay('siparis_tutari_kh_18', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay_kh_8', 'value' => (sepetfaturadetay('siparis_tutari_kh_8', true)));
	$v_makro[] = array('key' => 'siparis_tutari_detay_kh_1', 'value' => (sepetfaturadetay('siparis_tutari_kh_1', true)));
	$v_makro[] = array('key' => 'kdv_tutari_detay', 'value' => kdvdetay());

//	$v_makro[] = array('key' => 'siparis_fatura_toplami', 'value' => fm($s['toplamIndirimDahil'] + $s['kargoTutar']) . ' ' . fiyatBirim('TL'));
//	$v_makro[] = array('key' => 'siparis_indirim_tutari', 'value' => fm($s['toplamKDVDahil'] - $s['toplamIndirimDahil']) . ' ' . fiyatBirim('TL'));
	/*

	 */
	$v_makro[] = array('key' => 'siparis_odeme_tutari', 'value' => fm($s['toplamTutarTL']) . 'TL');

}

function kdvdetay()
{
	$out = '';
	$kdv18 = sepetfaturadetay('kdv_tutari_18', true);
	$kdv8 = sepetfaturadetay('kdv_tutari_8', true);
	$kdv1 = sepetfaturadetay('kdv_tutari_1', true);
	if ($kdv18)
		$out .= '%20 - ' . $kdv18 . '<br />';
	if ($kdv8)
		$out .= '%10 - ' . $kdv8 . '<br />';
	if ($kdv1)
		$out .= '%1 - ' . $kdv1 . '<br />';
	return $out;
}

function fm($m, $virgul = true)
{
	$out = my_money_format('', $m);
	if (!$virgul)
		$out = str_replace(',', '', $out);
	return $out;
}

function sepetfaturadetay($key, $fiyatBirim = false)
{
	global $sepetFaturaArray, $siparisToplam, $siparisToplamKH, $faturaOranCarpim, $siparisToplamKDV18, $siparisToplamKDV8, $siparisToplamKDV1;
	$out = null;
	$fiyatBirimString = ' ' . fiyatBirim('TL');
	switch ($key) {
		case 'kdv_tutari':
			$out = ($siparisToplam - $siparisToplamKH);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_kh_18':
			$out = ($siparisToplamKDV18['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_kh_8':
			$out = ($siparisToplamKDV8['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_kh_1':
			$out = ($siparisToplamKDV1['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_18':
			$out = ($siparisToplamKDV18['KD']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_8':
			$out = ($siparisToplamKDV8['KD']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'siparis_tutari_1':
			$out = ($siparisToplamKDV1['KD']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'kdv_tutari_18':
			$out = ($siparisToplamKDV18['KD'] - $siparisToplamKDV18['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'kdv_tutari_8':
			$out = ($siparisToplamKDV8['KD'] - $siparisToplamKDV8['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'kdv_tutari_1':
			$out = ($siparisToplamKDV1['KD'] - $siparisToplamKDV1['KH']);
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'ara_toplam':
			$out = $siparisToplamKH;
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		case 'genel_toplam':
			$out = $siparisToplam;
			$out = ($out * $faturaOranCarpim);
			$out = ($fiyatBirim && $out ? fm($out) . $fiyatBirimString : $out);
			break;
		default:
			foreach ($sepetFaturaArray as $sepet) {
				switch ($key) {
					case 'kdv':
						$out .= '%';
						break;
					case 'urunName_30':
						$sepet[$key] = substr($sepet['urunName'], 0, 30) . (strlen($sepet['urunName']) > 30 ? '...' : '');
						break;
				}
				$set = ($sepet[$key] ? $sepet[$key] : '-');
				$set = ($fiyatBirim && $set ? ($set * $faturaOranCarpim) : $set);
				$out .= ($fiyatBirim && $set ? fm($set) . $fiyatBirimString : $set);
				$out .= '<br /><br />';
			}
			break;
	}

	return $out;
}

function makroSelect()
{
	global $f_makro;
	$out = '<select id="f_makro"><option value="0">Makro Seçin</option>';
	foreach ($f_makro as $k) {
		@$out .= '<option title="' . $k['title'] . '" key="' . $k['key'] . '" value="' . $k['key'] . '" width="' . $k['width'] . '" height="' . $k['height'] . '">' . $k['value'] . '</option>' . "\n";
	}
	$out .= '</select>';
	return $out;
}

function makroLoad()
{
	global $v_makro, $table;
	$out = '';
	$q = my_mysql_query("select * from $table where makro not like '%|%'");
	while ($d = my_mysql_fetch_array($q)) {
		my_mysql_query("delete from $table where ID!='" . $d['ID'] . "' AND makro like '" . $d['makro'] . "'") or die(my_mysql_error());
		if (!empty($_GET['sipNo'])) {
			foreach ($v_makro as $v) {
				list($makro) = explode('__', $d['makro']);
				if ($v['key'] == $makro)
					$d['text'] = str_replace(array("\n", "\r"), '', addslashes(trim($v['value'])));
			}

		}
		$out .= "makroEkle('" . $d['makro'] . "','" . $d['text'] . "'); \n";
		$out .= "$('#" . $d['makro'] . "').width(" . $d['width'] . ").height(" . $d['height'] . ").css({'left':'" . $d['left'] . "px','top':'" . $d['top'] . "px'}); \n";
	}
	$out .= "$('#f_makro').val('0'); \n";
	return $out;
}


function yaziyacevir($money = '0.00')
{
	$money = str_replace(',','',$money);
	$money = my_money_format('', $money);
	$money = str_replace(',', '', $money);
	$money = explode('.', $money);
	//if (count($money) != 2) return false;
	$money_left = $money['0'];
	$money_right = $money['1'];

	//DOKUZLAR
	if (strlen($money_left) == 9) {
		$i = (int)floor($money_left / 100000000);
		if ($i == 1) $l9 = "YÜZ";
		if ($i == 2) $l9 = "İKİ YÜZ";
		if ($i == 3) $l9 = "ÜÇ YÜZ";
		if ($i == 4) $l9 = "DÖRT YÜZ";
		if ($i == 5) $l9 = "BEŞ YÜZ";
		if ($i == 6) $l9 = "ALTI YÜZ";
		if ($i == 7) $l9 = "YEDİ YÜZ";
		if ($i == 8) $l9 = "SEKİZ YÜZ";
		if ($i == 9) $l9 = "DOKUZ YÜZ";
		if ($i == 0) $l9 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//SEKİZLER
	if (strlen($money_left) == 8) {
		$i = (int)floor($money_left / 10000000);
		if ($i == 1) $l8 = "ON";
		if ($i == 2) $l8 = "YİRMİ";
		if ($i == 3) $l8 = "OTUZ";
		if ($i == 4) $l8 = "KIRK";
		if ($i == 5) $l8 = "ELLİ";
		if ($i == 6) $l8 = "ALTMIŞ";
		if ($i == 7) $l8 = "YETMİŞ";
		if ($i == 8) $l8 = "SEKSEN";
		if ($i == 9) $l8 = "DOKSAN";
		if ($i == 0) $l8 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//YEDİLER
	if (strlen($money_left) == 7) {
		$i = (int)floor($money_left / 1000000);
		if ($i == 1) {
			if ($i != "NULL") {
				$l7 = "BİR MİLYON";
			} else {
				$l7 = "MİLYON";
			}
		}
		if ($i == 2) $l7 = "İKİ MİLYON";
		if ($i == 3) $l7 = "ÜÇ MİLYON";
		if ($i == 4) $l7 = "DÖRT MİLYON";
		if ($i == 5) $l7 = "BEŞ MİLYON";
		if ($i == 6) $l7 = "ALTI MİLYON";
		if ($i == 7) $l7 = "YEDİ MİLYON";
		if ($i == 8) $l7 = "SEKİZ MİLYON";
		if ($i == 9) $l7 = "DOKUZ MİLYON";
		if ($i == 0) {
			if ($i != "NULL") {
				$l7 = "MİLYON";
			} else {
				$l7 = "";
			}
		}
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//ALTILAR
	if (strlen($money_left) == 6) {
		$i = (int)floor($money_left / 100000);
		if ($i == 1) $l6 = "YÜZ";
		if ($i == 2) $l6 = "İKİ YÜZ";
		if ($i == 3) $l6 = "ÜÇ YÜZ";
		if ($i == 4) $l6 = "DÖRT YÜZ";
		if ($i == 5) $l6 = "BEŞ YÜZ";
		if ($i == 6) $l6 = "ALTI YÜZ";
		if ($i == 7) $l6 = "YEDİ YÜZ";
		if ($i == 8) $l6 = "SEKİZ YÜZ";
		if ($i == 9) $l6 = "DOKUZ YÜZ";
		if ($i == 0) $l6 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//BEŞLER
	if (strlen($money_left) == 5) {
		$i = (int)floor($money_left / 10000);
		if ($i == 1) $l5 = "ON";
		if ($i == 2) $l5 = "YİRMİ";
		if ($i == 3) $l5 = "OTUZ";
		if ($i == 4) $l5 = "KIRK";
		if ($i == 5) $l5 = "ELLİ";
		if ($i == 6) $l5 = "ALTMIŞ";
		if ($i == 7) $l5 = "YETMİŞ";
		if ($i == 8) $l5 = "SEKSEN";
		if ($i == 9) $l5 = "DOKSAN";
		if ($i == 0) $l5 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//DÖRTLER
	if (strlen($money_left) == 4) {
		$i = (int)floor($money_left / 1000);
		if ($i == 1) {
			if ($i != "") {
				$l4 = "BİN";
			} else {
				$l4 = "BİN";
			}
		}
		if ($i == 2) $l4 = "İKİ BİN";
		if ($i == 3) $l4 = "ÜÇ BİN";
		if ($i == 4) $l4 = "DÖRT BİN";
		if ($i == 5) $l4 = "BEŞ BİN";
		if ($i == 6) $l4 = "ALTI BİN";
		if ($i == 7) $l4 = "YEDİ BİN";
		if ($i == 8) $l4 = "SEKİZ BİN";
		if ($i == 9) $l4 = "DOKUZ BİN";
		if ($i == 0) {
			if ($i != "") {
				$l4 = "BİN";
			} else {
				$l4 = "";
			}
		}
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//ÜÇLER
	if (strlen($money_left) == 3) {
		$i = (int)floor($money_left / 100);
		if ($i == 1) $l3 = "YÜZ";
		if ($i == 2) $l3 = "İKİYÜZ";
		if ($i == 3) $l3 = "ÜÇYÜZ";
		if ($i == 4) $l3 = "DÖRTYÜZ";
		if ($i == 5) $l3 = "BEŞYÜZ";
		if ($i == 6) $l3 = "ALTIYÜZ";
		if ($i == 7) $l3 = "YEDİYÜZ";
		if ($i == 8) $l3 = "SEKİZYÜZ";
		if ($i == 9) $l3 = "DOKUZYÜZ";
		if ($i == 0) $l3 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//İKİLER
	if (strlen($money_left) == 2) {
		$i = (int)floor($money_left / 10);
		if ($i == 1) $l2 = "ON";
		if ($i == 2) $l2 = "YİRMİ";
		if ($i == 3) $l2 = "OTUZ";
		if ($i == 4) $l2 = "KIRK";
		if ($i == 5) $l2 = "ELLİ";
		if ($i == 6) $l2 = "ALTMIŞ";
		if ($i == 7) $l2 = "YETMİŞ";
		if ($i == 8) $l2 = "SEKSEN";
		if ($i == 9) $l2 = "DOKSAN";
		if ($i == 0) $l2 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//BİRLER
	if (strlen($money_left) == 1) {
		$i = (int)floor($money_left / 1);
		if ($i == 1) $l1 = "BİR";
		if ($i == 2) $l1 = "İKİ";
		if ($i == 3) $l1 = "ÜÇ";
		if ($i == 4) $l1 = "DÖRT";
		if ($i == 5) $l1 = "BEŞ";
		if ($i == 6) $l1 = "ALTI";
		if ($i == 7) $l1 = "YEDİ";
		if ($i == 8) $l1 = "SEKİZ";
		if ($i == 9) $l1 = "DOKUZ";
		if ($i == 0) $l1 = "";
		$money_left = substr($money_left, 1, strlen($money_left) - 1);
	}

	//SAĞ İKİ
	if (strlen($money_right) == 2) {
		$i = (int)floor($money_right / 10);
		if ($i == 1) $r2 = "ON";
		if ($i == 2) $r2 = "YİRMİ";
		if ($i == 3) $r2 = "OTUZ";
		if ($i == 4) $r2 = "KIRK";
		if ($i == 5) $r2 = "ELLİ";
		if ($i == 6) $r2 = "ALTMIŞ";
		if ($i == 7) $r2 = "YETMİŞ";
		if ($i == 8) $r2 = "SEKSEN";
		if ($i == 9) $r2 = "DOKSAN";
		if ($i == 0 && !(int)floor($money_right / 1)) $r2 = "SIFIR";
		$money_right = substr($money_right, 1, strlen($money_right) - 1);
	}

	//SAĞ BİR
	if (strlen($money_right) == 1) {
		$i = (int)floor($money_right / 1);
		if ($i == 1) $r1 = "BİR";
		if ($i == 2) $r1 = "İKİ";
		if ($i == 3) $r1 = "ÜÇ";
		if ($i == 4) $r1 = "DÖRT";
		if ($i == 5) $r1 = "BEŞ";
		if ($i == 6) $r1 = "ALTI";
		if ($i == 7) $r1 = "YEDİ";
		if ($i == 8) $r1 = "SEKİZ";
		if ($i == 9) $r1 = "DOKUZ";
		if ($i == 0) $r1 = "";
		$money_right = substr($money_right, 1, strlen($money_right) - 1);
	}

	@$out = "$l9 $l8 $l7 $l6 $l5 $l4 $l3 $l2 $l1 TL";
	if ($r2 || $r1)
		$out .= " $r2 $r1 KR.";
	$check = str_replace(' ', '', $out);
	if (substr($check, 0, 6) == 'BİRBİN')
		$out = str_replace('BİR BİN', 'BİN', $out);

	return $out;
}
function updateStyle()
{
	global $table;
	$out = '<style>';
	if (!empty($_GET['sipNo'])) {
		$out .= 'body,div.makroBorder { margin:0; padding:0; }';
		$out .= '.faturaGenelSayfa { font-family:' . hq("select text from $table where makro like 'set|fontfamily' ") . '; font-size:' . hq("select text from $table where makro like 'set|fontsize' ") . 'px;  }';
		$out .= 'div.makro { border:0; background:none; }';
		$out .= 'div.makro .kapat,.makroIcerik { display:none; }';
	}
	if (isset($_GET['yazdir'])) {
		$out .= 'body{ background:none; }';
		$out .= '.faturaGenelSayfa img { display:none; } .textvalue img { display:block; }';
	}
	$out .= '</style>';
	$out .= '<script>';
	if (!empty($_GET['sipNo'])) {
		$out .= "$('div.makro').removeData('resizable');";
		$out .= "$('div.makro').removeData('draggable');";
	}
	if (isset($_GET['yazdir'])) {
		$out .= 'window.print();';
	}
	$out .= '</script>';
	return $out;
}

if (isset($_FILES['fatura']) && is_array($siteConfig) && $_SESSION['admin_isAdmin']) {
	if (!move_uploaded_file($_FILES['fatura']['tmp_name'], 'images/fatura.jpg')) {
		echo "<script>alert('Dosya upload edilmedi!');</script>";
	}

}
if (isset($_GET['faturaKaydet'])) {
	$setArray = array('fontfamily', 'fontsize', 'width', 'height');
	foreach ($setArray as $set) {
		if (!my_mysql_num_rows(my_mysql_query("select ID from $table where `makro` like 'set|$set' "))) {
			$sql = "INSERT INTO `$table` (`ID`, `makro`, `text`, `top`, `left`, `width`, `height`) VALUES (0, 'set|$set', '" . $_GET[$set] . "', '0', '0', '0', '0');";
			my_mysql_query($sql) or die(my_mysql_error());
		} else
			my_mysql_query("update $table set `text` = '" . $_GET[$set] . "',`top`='0',`left`='0',`width`='0',`height`='0' where `makro` like 'set|$set'") or die(my_mysql_error());
	}
	exit('Kaydedildi (' . my_mysql_affected_rows() . ')');
}
if (isset($_GET['faturaUpdate'])) {
	if ($_GET['faturaUpdate'] == -1) {
		my_mysql_query("delete from $table where `makro` like '" . $_GET['makro'] . "' ");
		if (!my_mysql_num_rows(my_mysql_query("select ID from $table where `makro` like '" . $_GET['makro'] . "' "))) {
			exit('OK');
		} else
			exit('ERR');
	}
	$_GET['top'] = (int)$_GET['top'];
	$_GET['left'] = (int)$_GET['left'];
	$_GET['width'] = (int)$_GET['width'];
	$_GET['height'] = (int)$_GET['height'];
	if (!my_mysql_num_rows(my_mysql_query("select ID from $table where `makro` like '" . $_GET['makro'] . "' "))) {
		$sql = "INSERT INTO `$table` (`ID`, `makro`, `text`, `top`, `left`, `width`, `height`) VALUES (0, '" . $_GET['makro'] . "', '" . $_GET['text'] . "', '" . $_GET['top'] . "', '" . $_GET['left'] . "', '" . $_GET['width'] . "', '" . $_GET['height'] . "');";
		my_mysql_query($sql);
	} else
		my_mysql_query("update $table set `text` = '" . $_GET['text'] . "',`top`='" . $_GET['top'] . "',`left`='" . $_GET['left'] . "',`width`='" . $_GET['width'] . "',`height`='" . $_GET['height'] . "' where `makro` like '" . $_GET['makro'] . "'");
	if (hq("select ID from $table where `makro` like '" . $_GET['makro'] . "' AND `top` = '" . $_GET['top'] . "' AND `left` = '" . $_GET['left'] . "' AND `width`='" . $_GET['width'] . "' AND `height`='" . $_GET['height'] . "'"))
		exit('OK');
	else
		exit('ERR');
}
?>