<?php
//////////////////////////////////////////////////////////////////////////////
// Sadece bu sat�rlar� editleyin.
// Eri�im Bilgileri :
$downloadURL = 'https://www.favori.com.tr/xml_urunler.php';
//////////////////////////////////////////////////////////////////////////////
// Bu sat�rlar�, ayn� mod�l� farkl� firma i�in kullanm�yorsan�z, editlemenize gerek yoktur.
$bayiname = 'favori';
$bayiID = 97621;
//////////////////////////////////////////////////////////////////////////////

XMLdownloadFile($downloadURL, 'bayiXML/', $bayiname.'.xml');
$xml = file_get_contents('bayiXML/'.$bayiname.'.xml');

$katalog = new SimpleXMLElement($xml);

if ($_POST['indexKatalog']) {
	$simdi = 0;
	$toplam = sizeof($katalog->urun);
	$dilim = $_GET['dilim'];
	
	foreach ($katalog->urun as $urun) {
		$simdi++;
		$act = donguDurdur($toplam,$simdi,$dilim);
		if ($act == 'continue' && !$_GET['xmlCatCache']) continue;
		if ($act == 'break' && !$_GET['xmlCatCache']) break;
		
		$mainCatID = $_GET['parentID'];
		
		// Kategori ve alt kategori yapısı
		$kategoriYol = strip_tags($urun->kategori);
		if (!empty($urun->altkategori)) {
			$kategoriYol .= ' > ' . strip_tags($urun->altkategori);
		}
		$mainCatID = grupKontrolMap(' > ', $kategoriYol, $bayiID, $_GET['parentID']);

		if ($_GET['xmlCatCache']) continue;
		
		$markaID = markaKontrol($urun->marka, $urun->marka);
		
		// Ürün açıklaması oluştur (taş özellikleri dahil)
		$aciklama = utf8fix($urun->tanim);
		if (!empty($urun->MonturMaden)) {
			$aciklama .= "\nMontur: " . $urun->MonturMaden;
		}
		if (!empty($urun->MonturAgirlik)) {
			$aciklama .= " (" . $urun->MonturAgirlik . ")";
		}
		if (!empty($urun->TasOzellik)) {
			$aciklama .= "\n\nTaş Özellikleri:";
			$taslar = [];
			foreach ($urun->TasOzellik->children() as $key => $value) {
				if ($key == 'TasMaden') {
					$taslar[] = [];
				}
				$sonIndex = count($taslar) - 1;
				$taslar[$sonIndex][$key] = (string)$value;
			}
			foreach ($taslar as $tas) {
				$aciklama .= "\n- " . $tas['TasMaden'];
				if (!empty($tas['TasCarat'])) $aciklama .= " (" . $tas['TasCarat'] . " karat)";
				if (!empty($tas['TasRenk'])) $aciklama .= ", Renk: " . $tas['TasRenk'];
				if (!empty($tas['TasBerraklik'])) $aciklama .= ", Berraklık: " . $tas['TasBerraklik'];
			}
		}
		
		$resim = [];
		$resim[0] = (string)$urun->resim_url_1;
		
		$urunID = urunKontrol($urun->urun_kodu, utf8fix($urun->isim), $mainCatID, $resim[0], $resim[1], $resim[2], $resim[3], $resim[4], $markaID, 0, (20), utf8fix($urun->isim), $aciklama, $bayiID, $info);	
	}
}

if ($_POST['indexFiyat']) {
	$simdi = 0;
	$toplam = sizeof($katalog->urun);
	$dilim = $_GET['dilim'];
	foreach ($katalog->urun as $urun) {
		$simdi++;
		$act = donguDurdur($toplam,$simdi,$dilim);
		if ($act == 'continue') continue;
		if ($act == 'break') break;
		$_POST['kar'] = karHesapla($urun->item, $bayiID);
		
		$varsayilanKarMarji = 0;
		$urunCode = $urun->urun_kodu;
		$urunBayiFiyat = (float)$urun->fiyat;
		$urunBirim = 'TL';
		$varsayilanKarMarji = $_POST['kar'];		 
		$urunFiyat = ($urunBayiFiyat + ($urunBayiFiyat * $varsayilanKarMarji));
		$stok = 10; // XML'de stok bilgisi yok, varsayılan olarak 1
		
		fiyatStokKontrol($urunFiyat, $stok, $urunBirim, $urunCode, $piyasaFiyat, $urunBayiFiyat);
	}		
	fiyatStokKontrolQuery($bayiID);
}
finishXMLImport();
?>