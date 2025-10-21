<?php
session_start();
if (!isset($_SESSION['orandStr']) && isset($_SESSION['randStr'])) {
    $_SESSION['orandStr'] = $_SESSION['randStr'];
}
$orandStr = $_SESSION['orandStr'] ?? '';
function getIp() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ipList[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
function facebookPixelSearchID() {
    $ID = [];
    $q = getSearchQuery($_GET['str']);
    $q = my_mysql_query($q);
    while ($d = my_mysql_fetch_array($q)) {
        $ID[] = "'" . $d['ID'] . "'";
    }
    return implode(',', $ID);
}
function facebookPixelCatID() {
    $ID = [];
    $q = my_mysql_query("SELECT * FROM urun WHERE (catID='" . addslashes($_GET['catID']) . "' OR showCatIDs LIKE '%|" . addslashes($_GET['catID']) . "|%') AND active = 1");
    while ($d = my_mysql_fetch_array($q)) {
        $ID[] = "'" . $d['ID'] . "'";
    }
    return implode(',', $ID);
}
function facebookPixelBasket($randStr, $single = false) {
    $ID = [];
    $query = "SELECT urunID FROM sepet WHERE randStr = '" . addslashes($randStr) . "' AND adet > 0 ";
    if ($single) {
        $query .= "ORDER BY ID DESC LIMIT 1";
    }
    $q = my_mysql_query($query);
    while ($d = my_mysql_fetch_array($q)) {
        if (!empty($d['urunID'])) {
            $ID[] = "'" . $d['urunID'] . "'";
        }
    }
    return implode(',', $ID);
}
function facebookPixel($act = null, $op = null, $urunID = null) {
    global $orandStr, $tamamlandi;
    if (!$act) $act = $_GET['act'] ?? '';
    if (!$op) $op = $_GET['op'] ?? '';
    if (!$urunID) $urunID = $_GET['urunID'] ?? '';
    $out = '';
    $track = '';
    $event_id = '';
    
    switch ($act) {
        case 'urunDetay':
            $track = 'ViewContent';
            $event_id = md5("ViewContent_" . urun('ID') . "_" . time());
            $out .= "<script type='text/javascript'>
                fbq('track', 'ViewContent', {
                    content_ids: ['" . urun('ID') . "'],
                    content_type: 'product',
                    value: " . str_replace(',', '', my_money_format('', YTLfiyat(urun('fiyat'), urun('fiyatBirim')))) . ",
                    currency: 'TRY'
                }, {eventID: '" . $event_id . "'});
            </script>";
            break;
            
        case 'kategoriGoster':
            $track = 'ViewCategory';
            $event_id = md5("ViewCategory_" . $_GET['catID'] . "_" . time());
            $out .= "<script type='text/javascript'>
                fbq('track', 'ViewCategory', {
                    content_category: '" . str_replace('/', '>', kat('namePath')) . "',
                    content_ids: [" . facebookPixelCatID() . "],
                    content_type: 'product'
                }, {eventID: '" . $event_id . "'});
            </script>";
            break;
            
        case 'sepet':
            $track = 'AddToCart';
            $event_id = md5("AddToCart_" . $orandStr . "_" . time());
            $out .= "<script type='text/javascript'>
                fbq('track', 'AddToCart', {
                    content_ids: [" . facebookPixelBasket($_SESSION['randStr']) . "],
                    content_type: 'product',
                    value: " . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $_SESSION['randStr']))) . ",
                    currency: 'TRY'
                }, {eventID: '" . $event_id . "'});
            </script>";
            break;
            
        case 'arama':
            if ($_GET['str']) {
                $track = 'Search';
                $event_id = md5("Search_" . $_GET['str'] . "_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'Search', {
                        search_string: '" . addslashes(strip_tags($_GET['str'])) . "',
                        content_ids: [" . facebookPixelSearchID() . "],
                        content_type: 'product'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            break;
            
        case 'register':
            if (!$_POST['data_name']) {
                $track = 'Lead';
                $event_id = md5("Lead_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'Lead', {}, {eventID: '" . $event_id . "'});
                </script>";
            } else {
                $track = 'CompleteRegistration';
                $event_id = md5("CompleteRegistration_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'CompleteRegistration', {
                        value: 0,
                        currency: 'TRY'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            break;
            
        case 'satinal':
            if ($op == 'odeme' && !$tamamlandi) {
                $track = 'InitiateCheckout';
                $event_id = md5("InitiateCheckout_" . $orandStr . "_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'InitiateCheckout', {
                        content_ids: [" . facebookPixelBasket($orandStr) . "],
                        content_type: 'product',
                        value: " . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr))) . ",
                        currency: 'TRY'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            if ($op == 'secim' && !$tamamlandi) {
                $track = 'AddPaymentInfo';
                $event_id = md5("AddPaymentInfo_" . $orandStr . "_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'AddPaymentInfo', {
                        content_ids: [" . facebookPixelBasket($orandStr) . "],
                        content_type: 'product',
                        value: " . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr))) . ",
                        currency: 'TRY'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            if ($op == 'adres' && !$tamamlandi) {
                $track = 'InitiateCheckout';
                $event_id = md5("InitiateCheckout_address_" . $orandStr . "_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'InitiateCheckout', {
                        content_ids: [" . facebookPixelBasket($orandStr) . "],
                        content_type: 'product',
                        value: " . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr))) . ",
                        currency: 'TRY'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            if ($op == 'odeme' && $tamamlandi) {
                $track = 'Purchase';
                $contentIds = facebookPixelBasket($orandStr);
                $value = str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr)));
                $event_id = md5("Purchase_" . $orandStr . "_" . time());
                $out .= "<script type='text/javascript'>
                    fbq('track', 'Purchase', {
                        content_ids: [$contentIds],
                        content_type: 'product',
                        value: $value,
                        currency: 'TRY'
                    }, {eventID: '" . $event_id . "'});
                </script>";
            }
            break;
    }

    // Facebook Conversions API için server-side tracking
    if (!empty($track) && siteConfig('facebook_token') && siteConfig('facebook_pixelID')) {
        // fbc ve fbp parametrelerini al
        $fbc = isset($_COOKIE['_fbc']) ? $_COOKIE['_fbc'] : null;
        if (empty($fbc) && isset($_GET['fbclid'])) {
            $fbc = 'fb.1.' . time() . '.' . $_GET['fbclid']; 
        }

        if (!empty($_COOKIE['_fbp'])) {
            $fbp = $_COOKIE['_fbp'];
            if (!preg_match('/^fb\.1\.\d+\.\d+$/', $fbp)) {
                $fbp = 'fb.1.' . time() . '.' . rand(1000000000, 9999999999);
            }
        } else {
            $fbp = 'fb.1.' . time() . '.' . rand(1000000000, 9999999999);
        }

        // User data hazırla
        $user_data = [
            "client_ip_address" => getIp(),
            "client_user_agent" => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ];
        
        if ($fbc) $user_data["fbc"] = $fbc;
        if ($fbp) $user_data["fbp"] = $fbp;
        
        // Email ve telefon varsa hash'le
        if (!empty($_POST['data_email'])) {
            $user_data["em"] = [hash('sha256', strtolower(trim($_POST['data_email'])))];
        }
        if (!empty($_POST['data_ceptel'])) {
            $user_data["ph"] = [hash('sha256', preg_replace('/[^0-9]/', '', $_POST['data_ceptel']))];
        }

        // Custom data hazırla
        $custom_data = [];
        switch ($track) {
            case 'ViewContent':
                $custom_data = [
                    "content_ids" => [urun('ID')],
                    "content_type" => "product",
                    "value" => (float)str_replace(',', '', my_money_format('', YTLfiyat(urun('fiyat'), urun('fiyatBirim')))),
                    "currency" => "TRY"
                ];
                break;
            case 'ViewCategory':
                $custom_data = [
                    "content_category" => str_replace('/', '>', kat('namePath')),
                    "content_ids" => explode(',', str_replace("'", "", facebookPixelCatID())),
                    "content_type" => "product"
                ];
                break;
            case 'AddToCart':
            case 'InitiateCheckout':
            case 'AddPaymentInfo':
            case 'Purchase':
                $custom_data = [
                    "content_ids" => explode(',', str_replace("'", "", facebookPixelBasket($orandStr))),
                    "content_type" => "product",
                    "value" => (float)str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr))),
                    "currency" => "TRY"
                ];
                break;
            case 'Search':
                $custom_data = [
                    "search_string" => addslashes(strip_tags($_GET['str'])),
                    "content_ids" => explode(',', str_replace("'", "", facebookPixelSearchID())),
                    "content_type" => "product"
                ];
                break;
        }

        // API data hazırla
        $api_data = [
            "data" => [[
                "event_name" => $track,
                "event_time" => time(),
                "event_source_url" => selfURL(),
                "action_source" => "website",
                "event_id" => $event_id,
                "user_data" => $user_data,
                "custom_data" => $custom_data,
                "opt_out" => false
            ]]
        ];

        // API çağrısı yap
        $ch = curl_init('https://graph.facebook.com/v18.0/' . siteConfig('facebook_pixelID') . '/events?access_token=' . siteConfig('facebook_token'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($api_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        // Debug için yorum satırı
        echo "<!--Facebook API Result: $result | HTTP Code: $http_code | Data: " . json_encode($api_data) . "-->";
    }
    
    return $out;
}