<?
if (!$_SESSION['orandStr'])
   $_SESSION['orandStr'] = $_SESSION['randStr'];
$orandStr = $_SESSION['orandStr'];

function tiktokPixelSearchID()
{
   $q = getSearchQuery($_GET['str']);
   while ($d = my_mysql_fetch_array($q)) {
      $ID[] = '{content_id:'.$d['ID'].', content_name:\''.addslashes($d['name']).'\',content_category:\''.str_replace('/','>',addslashes(hq("select namePath from kategori where ID=".(int)$d['catID']))).'\',brand:\''.hq("select name from marka where ID=".(int)$d['markaID']).'\',quantity:1,price:'.(float)$d['fiyat'].' }';
   }
   return implode(',', $ID);
}

function tiktokPixelCatID()
{
   $q = my_mysql_query("select * from urun where (catID='" . $_GET['catID'] . "' OR showCatIDs like '%|" . $_GET['catID'] . "|%') AND active = 1");
   while ($d = my_mysql_fetch_array($q)) {
      $ID[] = '{content_id:'.$d['ID'].', content_name:\''.addslashes($d['name']).'\',content_category:\''.str_replace('/','>',addslashes(hq("select namePath from kategori where ID=".(int)$d['catID']))).'\',brand:\''.hq("select name from marka where ID=".(int)$d['markaID']).'\',quantity:1,price:'.(float)$d['fiyat'].' }';
   }
   return implode(',', $ID);
}

function tiktokPixelBasket($randStr, $single = false)
{
   $q = my_mysql_query("select * from sepet where randStr = '" . $randStr . "' AND adet > 0 " . ($single ? 'order by ID desc limit 0,1' : ''));
   while ($d = my_mysql_fetch_array($q)) {
      $d['catID'] = hq("select catID from urun where ID=".(int)$d['urunID']);
      $d['markaID'] = hq("select markaID from urun where ID=".(int)$d['urunID']);

      if ($d['urunID']) $ID[] = '{content_id:'.$d['urunID'].', content_name:\''.addslashes($d['urunName']).'\',content_category:\''.str_replace('/','>',addslashes(hq("select namePath from kategori where ID=".(int)$d['catID']))).'\',brand:\''.hq("select name from marka where ID=".(int)$d['markaID']).'\',quantity:'.$d['adet'].',price:'.(float)$d['fiyat'].' }';
   }
   return implode(',', $ID);
}

function tiktokPixel($act = null, $op = null, $urunID = null)
{
   global $tamamlandi, $orandStr;

   if ($act == null)
      $act = $_GET['act'];
   if ($op == null)
      $op = $_GET['op'];
   if ($urunID == null)
      $urunID = $_GET['urunID'];
   $out = '';
   switch ($act) {
      case 'urunDetay':
         $out .= "<script type='text/javascript'>
						ttq('track', 'ViewContent', {
						content_id: '" . urun('ID') . "',
						content_type: 'product',
						value: " . str_replace(',', '', my_money_format('', YTLfiyat(urun('fiyat'), urun('fiyatBirim')))) . ",
						currency: 'TRY'
						});
						</script>";


         $data = '{
                        "data": [
                           {
                              "event_name": "ViewContent",
                              "event_time": ' . time() . ',
                              "event_source_url": "' . selfURL() . '",         
                              "action_source": "website",
                              "user_data": {
                                 "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                                 "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '"
                              },
                              "custom_data": {
                                 contents: [
                                    ' . urun('ID') . '
                                 ],
                                 value: ' . str_replace(',', '', my_money_format('', YTLfiyat(urun('fiyat'), urun('fiyatBirim')))) . ',
                                 currency: "TRY",
                                 content_type: "product"
                              },
                              "opt_out": false
                           }
                        ]
                     }';
         break;
      case 'kategoriGoster':
         $out .= "<script type='text/javascript'>
					ttq('track', 'ViewCategory', {
					content_category: '" . str_replace('/', '>', kat('namePath')) . "',
					contents: [" . tiktokPixelCatID() . "],
					content_type: 'product',
					});
					</script>";

         $data = '{
                        "data": [
                           {
                              "event_name": "ViewCategory",
                              "event_time": ' . time() . ',
                              "event_source_url": "' . selfURL() . '",         
                              "action_source": "website",
                              "user_data": {
                                 "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                                 "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '"
                              },
                              "custom_data": {
                                 content_category: "' . str_replace('/', '>', kat('namePath')) . '",
                                 contents: [
                                    ' . tiktokPixelCatID() . '
                                 ],
                                 content_type: "product"
                              },
                              "opt_out": false
                           }
                        ]
                     }';
         break;
      case 'sepet':
         // if($op == 'ekle')
         {
            $out .= "<script type='text/javascript'>
						ttq('track', 'AddToCart', {
						contents: [" . tiktokPixelBasket($_SESSION['randStr']) . "],
						content_type: 'product',
						value: " . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $_SESSION['randStr']))) . ",
						currency: 'TRY'
						});
						</script>";
         }
         if ($op == 'ekle')
            $data = '{
                "data": [
                   {
                      "event_name": "AddToCart",
                      "event_time": ' . time() . ',
                      "event_source_url": "' . selfURL() . '",         
                      "action_source": "website",
                      "user_data": {
                         "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                         "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '"
                      },
                      "custom_data": {
                         "contents": [
                            ' . tiktokPixelBasket($orandStr, $urunID) . '
                         ],
                         value: ' . str_replace(',', '', my_money_format('', ytlFiyat(hq("select fiyat from urun where ID='" . $_GET['urunID'] . "'"), hq("select fiyatBirim from urun where ID='" . $_GET['urunID'] . "'")))) . ',
                         currency: "TRY",
                         content_type: "product"
                      },
                      "opt_out": false
                   }
                ]
             }';
         break;
      case 'arama':
         if ($_GET['str']) {
            $out .= "
					<script type='text/javascript'>
					ttq('track', 'Search', {
					search_string: '" . addslashes(strip_tags($_GET['str'])) . "',
					contents: [" . tiktokPixelSearchID() . "],
					content_type: 'product'
					});
					</script>";
         }
         $data = '{
                    "data": [
                       {
                          "event_name": "Search",
                          "event_time": ' . time() . ',
                          "event_source_url": "' . selfURL() . '",         
                          "action_source": "website",
                          "user_data": {
                             "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                             "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '"
                          },
                          "custom_data": {
                             search_string: "' . addslashes(strip_tags($_GET['str'])) . '",
                             "contents": [
                                ' . tiktokPixelSearchID($orandStr) . '
                             ],
                             "content_type": "product"
                          },
                          "opt_out": false
                       }
                    ]
                 }';
         break;
      case 'register':
         if (!$_POST['data_name']) {
            $track = 'Lead';
            $out .= "<script type='text/javascript'>
					ttq('track', 'Lead');
					</script>
					 ";
         } else {
            $track = 'CompleteRegistration';
            $out .= "<script type='text/javascript'>
					ttq('track', 'CompleteRegistration', {
                        value: 0,
                        currency: 'TRY'
                        });
					</script>
					 ";
         }
         $data = '{
                        "data": [
                           {
                              "event_name": "' . $track . '",
                              "event_time": ' . time() . ',
                              "event_source_url": "' . selfURL() . '",         
                              "action_source": "website",
                              "user_data": {
                                 "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                                 "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '",
                                 "em": [
                                    "' . hash('sha256', $_POST['data_email']) . '"
                                 ],
                                 "ph": [
                                    "' . hash('sha256', $_POST['data_ceptel']) . '"
                                 ]
                              }
                           }
                        ]
                     }';
         break;
      case 'satinal':
         if ($op == 'odeme' && !$tamamlandi) {
            $track = 'InitiateCheckout';
            $out .= "<script type='text/javascript'>
						ttq('track', 'InitiateCheckout');
						</script>";
         }
         if ($op == 'secim' && !$tamamlandi) {
            $track = 'AddPaymentInfo';
            $out .= "<script type='text/javascript'>
                ttq('track', 'AddPaymentInfo');
                </script>";
         }
         if ($op == 'odeme' && $tamamlandi) {
            $track = 'Purchase';

            $out .= "<script type='text/javascript'>
					ttq('track', 'Purchase', {
					contents: [" . tiktokPixelBasket($orandStr) . "],
					content_type: 'product',
					value: " . str_replace(',', '', mf2(basketInfo('ModulFarkiIle', $orandStr))) . ",
					currency: 'TRY'
					});
					</script>
					
					";
         }

         $data = '{
                    "data": [
                       {
                          "event_name": "' . $track . '",
                          "event_time": ' . time() . ',
                          "event_source_url": "' . selfURL() . '",         
                          "action_source": "website",
                          "user_data": {
                             "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                             "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '",
                             "em": [
                                "' . hash('sha256', hq("select email from siparis where randStr = '$orandStr'")) . '"
                             ],
                             "ph": [
                                "' . hash('sha256', hq("select ceptel from siparis where randStr = '$orandStr'")) . '"
                             ]
                          },
                          "custom_data": {
                             "value": ' . str_replace(',', '', my_money_format('', basketInfo('ModulFarkiIle', $orandStr))) . ',
                             "currency": "TRY",
                             "contents": [
                                ' . tiktokPixelBasket($orandStr) . '
                             ],
                             "content_type": "product"
                          },
                          "opt_out": false
                       }
                    ]
                 }';

         break;
      default:
         $out .= "<script type='text/javascript'>
            ttq('track', 'PageView');
            </script>";
         $data = '{
                  "data": [
                     {
                        "event_name": "PageView",
                        "event_time": ' . time() . ',
                        "event_source_url": "' . selfURL() . '",         
                        "action_source": "website",
                        "user_data": {
                           "client_ip_address": "' . $_SERVER['REMOTE_ADDR'] . '",
                           "client_user_agent": "' . $_SERVER['HTTP_USER_AGENT'] . '"
                        },
                        "opt_out": false
                     }
                  ]
               }';
         break;
   }

   if (siteConfig('facebook_token') && $data) {
      $ch = curl_init('https://graph.facebook.com/v13.0/' . siteConfig('facebook_pixelID') . '/events?access_token=' . siteConfig('facebook_token'));;
      curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 2);
      $result = curl_exec($ch);
      echo "<!--Facebook Result : $result | Data : $data-->";
      curl_close($ch);
   }
   return $out;
}
