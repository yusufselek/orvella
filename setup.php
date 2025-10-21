<?php

	$zip_file = $_GET['file']?$_GET['file']:'osv540.zip';
    $url = "http://www.creahost.net/download/".$zip_file;

	$zip_resource = fopen($zip_file, "w");
    $ch_start = curl_init();
    curl_setopt($ch_start, CURLOPT_URL, $url);
    curl_setopt($ch_start, CURLOPT_USERPWD, "shopphp:download");
    curl_setopt($ch_start, CURLOPT_FAILONERROR, true);
    curl_setopt($ch_start, CURLOPT_HEADER, 0);
    curl_setopt($ch_start, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch_start, CURLOPT_AUTOREFERER, true);
    curl_setopt($ch_start, CURLOPT_BINARYTRANSFER,true);
    curl_setopt($ch_start, CURLOPT_TIMEOUT, 10000);
    curl_setopt($ch_start, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch_start, CURLOPT_SSL_VERIFYPEER, 0); 
    curl_setopt($ch_start, CURLOPT_FILE, $zip_resource);
    $page = curl_exec($ch_start);
    if(!$page)
    {
        echo "Error :- ".curl_error($ch_start);
    }
    curl_close($ch_start);
    $zip = new ZipArchive;
    if($zip->open($zip_file) != "true")
    {
     echo "Hata :- Zip Dosyası açılamadı!!!";
    }
    else
{
    $zip->extractTo(__DIR__);
    $zip->close();
    unlink($zip_file);
    echo 'Tamamlandı.<hr /><input type="button" value="Kurulum Sayfasına Git" onclick="window.location.href=\'doc/kur.php\';"><br />';
}
sleep(5);

?>