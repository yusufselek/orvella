<?
$orandStr = $_SESSION['randStr'];
function googleOdeme()
{
	global $tamamlandi, $orandStr, $siteConfig;
	if ($_GET['op'] == 'odeme' && $tamamlandi) {
		$gaq_push = '';
		$qSiparis = my_mysql_query("select * from siparis where randStr = '" . $orandStr . "'");
		$dSiparis = my_mysql_fetch_array($qSiparis);

		$sehir = hq('select name from iller where plakaID=\'' . $dSiparis['city'] . '\' ');
		$semt = hq('select name from ilceler where ID=\'' . $dSiparis['semt'] . '\' ');

		if (siteConfig('googleMerchantID'))
			$gtin = array();
		$q = my_mysql_query("select sepet.*,kategori.name catName from urun,kategori,sepet where urun.ID = sepet.urunID AND urun.catID = kategori.ID AND sepet.randStr like '$orandStr'");
		while ($d = my_mysql_fetch_array($q)) {
			$gaq_push .= '_gaq.push([\'_addItem\',
			\'' . $orandStr . '\', // transaction ID - required
			\'' . $d['urunID'] . '\', // SKU/code - required
			\'' . $d['urunName'] . '\', // product name
			\'' . $d['catName'] . '\', // category or variation
			\'' . $d['ytlFiyat'] . '\', // unit price - required
			\'' . $d['adet'] . '\' // quantity - required
			]);' . "\n";

			if (siteConfig('googleMerchantID')) {
				/*
				$urunKargoGun = hq("select kargoGun from urun where ID='" . $d['urunID'] . "'");
				*/
				$urunGtin = hq("select gtinm from urun where ID='" . $d['urunID'] . "'");
				if (!$urunGtin)
					$urunGtin = hq("select gtin from urun where ID='" . $d['urunID'] . "'");
				if ($urunGtin)
					$gtin[] = '{"gtin":"GTIN1"}';
					/*
				if ((int)$kargoGun < (int)$urunKargoGun)
					$kargoGun = $urunKargoGun;
					*/
			}
		}

		if (siteConfig('javaScript'))
			$out = '<script type="text/javascript">
			var _gaq = _gaq || [];
			_gaq.push([\'_setAccount\', \'' . siteConfig('javaScript') . '\']);
			_gaq.push([\'_trackPageview\']);
			_gaq.push([\'_addTrans\',
			\'' . $orandStr . '\', // transaction ID - required
			\'' . $orandStr . ' Nolu Siparis Odemesi\', // affiliation or store name
			\'' . basketInfo('toplamKDVHaric', $orandStr) . '\', // total - required
			\'' . basketInfo('toplamKDV', $orandStr) . '\', // tax
			\'' . basketInfo('kargo', $orandStr) . '\', // shipping
			\'' . $semt . '\', // city
			\'' . $sehir . '\', // state or province
			\'Turkiye\' // country
			]);
			
			// add item might be called for every item in the shopping cart
			// where your ecommerce engine loops through each item in the cart and
			// prints out _addItem for each
			' . $gaq_push . '
			_gaq.push([\'_trackTrans\']); //submits transaction to the Analytics servers
			
			(function() {
			var ga = document.createElement(\'script\'); ga.type = \'text/javascript\'; ga.async = true;
			ga.src = (\'https:\' == document.location.protocol ? \'https://ssl\' : \'http://www\') + \'.google-analytics.com/ga.js\';
			var s = document.getElementsByTagName(\'script\')[0]; s.parentNode.insertBefore(ga, s);
			})();
			
			</script>';
		list($tarih) = explode(' ', $dSiparis['tarih']);
		if (siteConfig('googleMerchantID'))
			$out .= '<script src="https://apis.google.com/js/platform.js?onload=renderOptIn" async defer></script>
					<script>
					  window.renderOptIn = function() {
						window.gapi.load("surveyoptin", function() {
						  window.gapi.surveyoptin.render(
							{
							  // REQUIRED FIELDS
							  "merchant_id": ' . siteConfig('googleMerchantID') . ',
							  "order_id": "' . $orandStr . '",
							  "email": "' . $dSiparis['email'] . '",
							  "delivery_country": "TR",
							  "estimated_delivery_date": "' . $tarih . '",
					
							  // OPTIONAL FIELDS
							  ' . (sizeof($gtin) > 0 ? '"products": [' . implode(',', $gtin) : '') . ']
							});
						});
					  }
					</script>';
		return $out;
	}
}

function googleDataLayer()
{
	if (!siteConfig('google_datalayer')) return;
	if($_GET['act'] != 'sepet' && $_GET['act'] != 'satinal')
	{
		$cacheName = __FUNCTION__ . $_SERVER['REQUEST_URI'];
		$cache = cacheout($cacheName);
		if ($cache) {
			return $cache;
		}
	}

	$js = "<script>
function trackProductView(productID, productName, productCategory, productBrand, productVariant, productPrice) {
   dataLayer.push({
      'event': 'productView',
      'ecommerce': {
         'currencyCode': 'TRY',
         'detail': {
            'products': [{
               'id': productID,
               'name': productName,
               'category': productCategory,
               'brand': productBrand,
               'variant': productVariant,
               'price': productPrice
            }]
         }
      }
   });
}

function trackAddToCart(productID, productName, productCategory, productBrand, productVariant, productPrice, quantity) {
   dataLayer.push({
      'event': 'addToCart',
      'ecommerce': {
         'currencyCode': 'TRY',
         'add': {
            'products': [{
               'id': productID,
               'name': productName,
               'category': productCategory,
               'brand': productBrand,
               'variant': productVariant,
               'price': productPrice,
               'quantity': quantity
            }]
         }
      }
   });
}

function trackPurchase(orderID, revenue, tax, shipping, products) {
   dataLayer.push({
      'event': 'purchase',
      'ecommerce': {
         'currencyCode': 'TRY',
         'purchase': {
            'actionField': {
               'id': orderID,
               'affiliation': 'Online Store',
               'revenue': revenue,
               'tax': tax,
               'shipping': shipping,
            },
            'products': products
         }
      }
   });
}
</script>";
	global $tamamlandi, $orandStr;;
	switch ($_GET['act']) {
		case 'kategoriGoster':
			$i = 1;
			$impressions = array();
			$q = my_mysql_query("select ID,name,fiyat,fiyatBirim from urun where catID='" . $_GET['catID'] . "' OR showCatIDs like '%|" . $_GET['catID'] . "|%' order by seq desc, ID desc limit 0,100", 1);
			while ($d = my_mysql_fetch_array($q)) {
				$impressions[] = getDataLaterProductJson($d, 'Category List', $i);
				$i++;
			}

			$out = "<script>
			dataLayer.push({
			  'event': 'category_page',				
			  'ecommerce': {
				'currencyCode': 'TRY',
				'impressions': [
				 " . implode(',', $impressions) . "]
			  }
			});
			</script>";
			break;
		case 'arama':
			$i = 1;
			$impressions = array();
			$q = my_mysql_query(getSearchQuery($_GET['str']), 1);
			while ($d = my_mysql_fetch_array($q)) {
				$impressions[] = getDataLaterProductJson($d, 'Search List', $i);
				$i++;
			}

			$out = "<script>
			dataLayer.push({
			  'event': 'search_page',				
			  'ecommerce': {
				'currencyCode': 'TRY',
				'impressions': [
				 " . implode(',', $impressions) . "]
			  }
			});
			</script>";
			break;
		case 'urunDetay':
			$d = urun();
			$out = "<script>
			// Measure a view of product details. This example assumes the detail view occurs on pageload,
			// and also tracks a standard pageview of the details page.
			dataLayer.push({
			  'event': 'product_detail_page',				
			  'ecommerce': {
				'detail': {
				  'products': [" . getDataLaterProductJson($d) . "]
				 }
			   }
			});
			//trackProductView('".urun('ID')."', ".urun('name').", ".kat('name').", productBrand, productVariant, productPrice)
			</script>";
			break;
		case 'sepet':
			$out = "<script>
			/**
			* A function to handle a click on a checkout button. This function uses the eventCallback
			* data layer variable to handle navigation after the ecommerce data has been sent to Google Analytics.
			*/

			dataLayer.push({
			'event': 'checkout',
			'ecommerce': {
			'checkout': {
			'actionField': {'step': 1},
			'products': [" . getDataLayerBasket() . "]
			}
			},
			'eventCallback': function() {
			//document.location = 'checkout.html';
			}
			});
		
			</script>
			";
			break;
		case 'satinal':
			if ($tamamlandi) {
				$out = "<script>
				// Send transaction data with a pageview if available
				// when the page loads. Otherwise, use an event when the transaction
				// data becomes available.
				dataLayer.push({
				  'event': 'purchase',
				  'ecommerce': {
					'purchase': {
					  'actionField': {
						'id': '" . $orandStr . "',                         // Transaction ID. Required for purchases and refunds.
						'affiliation': '" . $_SERVER['HTTP_HOST'] . "',
						'revenue': '" . basketInfo('ModulFarkiIle', $orandStr) . "',                     // Total transaction value (incl. tax and shipping)
						'tax':'" . basketInfo('toplamKDV', $orandStr) . "',
						'shipping': '" . basketInfo('Kargo', $orandStr) . "',
						'coupon': '" . hq("select promotionCode from siparis where randStr = '$orandStr'") . "'
					  },
					  'products': [" . getDataLayerBasket() . "]
					}
				  }
				});
				</script>";
			} else if ($_GET['op'] == 'odeme') {
				$out = "<script>
				/**
				 * A function to handle a click leading to a checkout option selection.
				 */
				function onCheckoutOption(step, checkoutOption) {
				  dataLayer.push({
					'event': 'checkoutOption',
					'ecommerce': {
					  'checkout_option': {
						'actionField': {'step': step, 'option': checkoutOption}
					  }
					}
				  });
				}
				onCheckoutOption(2,'Payment');
				</script>";
			} else {
				$out = "<script>
				/**
				 * A function to handle a click on a checkout button. This function uses the eventCallback
				 * data layer variable to handle navigation after the ecommerce data has been sent to Google Analytics.
				 */
				{
				  dataLayer.push({
					'event': 'checkout',
					'ecommerce': {
					  'checkout': {
						'actionField': {'step': 1},
						'products': [" . getDataLayerBasket() . "]
					 }
				   },
				   'eventCallback': function() {
					 // document.location = 'checkout.html';
				   }
				  });
				}
				</script>";
			}
			break;
	}
	
    return cachein($cacheName, $out);
}

function getDataLaterProductJson($d, $list = '', $position = '', $quantitiy = '', $variant = '')
{
	$out = "{
		'name': '" . addslashes($d['name']) . "',       // Name or ID is required.
		'id': '" . $d['ID'] . "',
		'price': '" . ytlFiyat(fixFiyat($d['fiyat'], $_SESSION['userID'], $d), $d['fiyatBirim']) . "'";
	/*
	'brand': '" . hq("select name from marka where ID='" . $d['markaID'] . "'") . "',
	'category': '" . hq("select name from kategori where ID='" . $d['catID'] . "'") . "'"
	*/

	if ($list)
		$out .= ",'list': '$list'";
	if ($position)
		$out .= ",'position': " . $position;
	if ($quantitiy)
		$out .= ",'quantitiy': " . $quantitiy;

	if ($variant)
		$out .= ",'variant': '" . $variant.'\'';
	$out .= "}";
	return $out;
}

function getDataLayerBasket()
{
	global $orandStr;
	$out = array();
	$q = my_mysql_query("select * from sepet where randStr = '" . $orandStr . "'");
	while ($d = my_mysql_fetch_array($q)) {
		$q2 = my_mysql_query("select ID,name,fiyat,fiyatBirim from urun where ID='" . $d['urunID'] . "'");
		$d2 = my_mysql_fetch_array($q2);
		$out[] = getDataLaterProductJson($d2, '', '', $d['adet'], $d['ozellik1']);
	}
	return implode(',', $out);
}

function googleSepetList()
{
	global $orandStr;
	$out = '';
	$q = my_mysql_query("select urunID from sepet where randStr like '" . $orandStr . "'");
	while ($d = my_mysql_fetch_array($q)) {
		$out .= '"' . $d['urunID'] . '",';
	}
	if ($out) return substr($out, 0, -1);
}

function googleAnalytics4Item($d, $s, $i = 0)
{
	return array(
		'item_id' => $d['ID'],
		'item_name' => $d['name'],
		//'coupon' => (string)hq("select promotionCode from siparis where randStr = '" . $_SESSION['randStr'] . "' limit 0,1"),
		'currency' => 'TRY',
		'index' => (int)$i,
		'item_brand' => hq("select name from marka where ID='" . $d['markaID'] . "'"),
		'item_category' => hq("select name from kategori where ID='" . $d['catID'] . "'"),
		'price' => mf2($s['ytlFiyat'] ? $s['ytlFiyat'] : (float)ytlFiyat($d['fiyat'], $d['fiyatBirim'])),
		'quantity' => max((float)$s['adet'], 1),
	);
}
$googleAnalytics4 = false;
function googleAnalytics4()
{
	
	global $tamamlandi, $orandStr, $googleAnalytics4;
	if($googleAnalytics4) return;
	$googleAnalytics4 = true;
	if (!siteConfig('google_analytics4'))
		return;
	$out = '';

	switch ($_GET['act']) {

		case 'urunDetay':
			$out .= '<script>
			dataLayer.push({"event": "view_item",ecommerce:  {
						currency: "TRY",
						value: '.mf2((float)ytlFiyat(urun('fiyat'), urun('fiyatBirim'))).',
						items: ['.json_encode(googleAnalytics4Item(urun(), array(), 0)).']
					}});</script>';
			break;
		case 'kategoriGoster':
			$query = showCategory($_GET['catID'], getOrderBy(), null, null, true);
			$items = array();
			$i = 0;
			$q = my_mysql_query($query.' limit '.(($_GET['page'] - 1) * siteConfig('icSayfaUrun')) .','.siteConfig('icSayfaUrun'),1);
			while ($d = my_mysql_fetch_array($q)) {
				$items[] = googleAnalytics4Item($d, array(), $i);
				$i++;
			}
			$out .= "<script>
			dataLayer.push({'event': 'view_item_list', ecommerce: {
						'item_list_id': " . (int)$_GET['catID'] . ",
						'item_list_name': '" . addslashes(kat('name')) . "',
						'items':" . json_encode($items) . "
					}});
				</script>
				";
			break;
		case 'sepet':
			$items = array();
			$i = 0;
			if(!$orandStr) $orandStr = $_SESSION['randStr'];
			$q = my_mysql_query("select * from sepet where adet > 0 AND randStr = '$orandStr' order by ID desc");
			while ($d = my_mysql_fetch_array($q)) {
				$uq = my_mysql_query("select * from urun where ID='" . $d['urunID'] . "'");
				$dq = my_mysql_fetch_array($uq);
				$items[] = googleAnalytics4Item($dq, $d, $i);
				$i++;
			}
			switch($_GET['op'])
			{
				case 'ekle':
					$item = $items[0];
					$out .= "<script>
					dataLayer.push({'event': 'add_to_cart', ecommerce:{
								'currency': 'TRY',
								'value': " . (float)YTLfiyat(urun('fiyat',$_GET['urunID']),urun('fiyatBirim',$_GET['urunID'])) . ",
								'items':" . json_encode($item) . "
							}});
						</script>
						";
					break;
				case 'sil':
						$items = array();
						$q = my_mysql_query("select * from sepet where adet > 0 AND randStr = '$orandStr' AND ID='".$_GET['lineID']."' order by ID desc");
						while ($d = my_mysql_fetch_array($q)) {
							$uq = my_mysql_query("select * from urun where ID='" . $d['urunID'] . "'");
							$dq = my_mysql_fetch_array($uq);
							$items[] = googleAnalytics4Item($dq, $d, $i);
							$i++;
						}
						$out .= "<script>
						dataLayer.push({'event': 'remove_from_cart', ecommerce:{
									'currency': 'TRY',
									'value': " . (float)hq("") . ",
									'items':" . json_encode($items) . "
								}});
							</script>
							";
					break;
				default:
					$out .= "<script>
					dataLayer.push({'event': 'view_cart', ecommerce:{
								'currency': 'TRY',
								'value': " . (float)basketInfo('ModulFarkiIle', $orandStr) . ",
								'items':" . json_encode($items) . "
							}});
						</script>
						";
				break;
			}

		case 'satinal':
			$items = array();
			$i = 0;
			if(!$orandStr) $orandStr = $_SESSION['randStr'];
			$q = my_mysql_query("select * from sepet where adet > 0 AND randStr = '$orandStr' order by ID desc");
			while ($d = my_mysql_fetch_array($q)) {
				$uq = my_mysql_query("select * from urun where ID='" . $d['urunID'] . "'");
				$dq = my_mysql_fetch_array($uq);
				$items[] = googleAnalytics4Item($dq, $d, $i);
				$i++;
			}
			if (!$tamamlandi) {
				if ($_GET['act'] == 'satinal') {
					$out .= "<script>
					dataLayer.push({'event': 'begin_checkout', ecommerce:{
					'currency': 'TRY',
					'value': " . (float)basketInfo('ModulFarkiIle', $orandStr) . ",
					'items':" . json_encode($items) . "
				}});
				</script>
				";
				}

				if ($_GET['paytype']) {
					$out = "<script>
					dataLayer.push({'event': 'add_payment_info', ecommerce:{
						'currency': 'TRY',
						'value': " . (float)basketInfo('ModulFarkiIle', $orandStr) . ",
						'payment_type': '" . addslashes(hq("select bankaAdi from banka where ID='" . $_GET['paytype'] . "'")) . "',
						'items':" . json_encode($items) . "
					}});
				</script>
				";
				}

				if ($_GET['op'] == 'adres') {
					$out = "<script>
					dataLayer.push({'event': 'add_shipping_info', ecommerce:{
						'currency': 'TRY',
						'value': " . (float)basketInfo('ModulFarkiIle', $orandStr) . ",
						'items':" . json_encode($items) . "
					}});
				</script>
				";
				}
			} else {
				$out .= "<script>
				dataLayer.push({'event': 'purchase', ecommerce:{
						'currency': 'TRY',
						'transaction_id':'".$_SESSION['randStr']."',
						'value': " . (float)basketInfo('ModulFarkiIle', $orandStr) . ",
						'items':" . json_encode($items) . "
					}});
				</script>
				";
			}
			break;
	}
	return $out;
}

function googledynr()
{
	global $tamamlandi, $orandStr;
	if (!siteConfig('googledynr'))
		return;
	$out = "<script async src='https://www.googletagmanager.com/gtag/js?id=" . siteConfig('googledynr') . "'></script>
			<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', '" . siteConfig('googledynr') . "');
			</script>";
	if ($tamamlandi) {
		$out .= "<script>
		gtag('event', 'purchase', {
		  'send_to': '" . siteConfig('googledynr') . "',
		  'ecomm_pagetype': 'purchase',
		  'ecomm_prodid': '" . $orandStr . "',
		  'ecomm_totalvalue': '" . basketInfo('ModulFarkiIle', $orandStr) . "'
		});
	  </script>
	  ";
	} else {
		switch ($_GET['act']) {
			case '':
				$out .= "<script>
				gtag('event', 'page_view', {
					'send_to': '" . siteConfig('googledynr') . "',
					'ecomm_pagetype': 'home'
				  });
				</script>";
				break;

			case 'urunDetay':
				$out .= "<script>
					gtag('event', 'view_item', {
					'send_to': '" . siteConfig('googledynr') . "',
					'ecomm_pagetype': 'product',
					'ecomm_prodid': '" . (int)$_GET['urunID'] . "',
					'ecomm_totalvalue': '" . ytlFiyat(urun('fiyat'), urun('fiyatBirim')) . "'
					});
				</script>
				";
				break;
			case 'kategoriGoster':
				$out .= "<script>
					gtag('event', 'page_view', {
					'send_to': '" . siteConfig('googledynr') . "',
					'ecomm_pagetype': 'category',
					'ecomm_category': '" . addslashes(kat('name')) . "'
					});
				</script>
				";
				break;
			case 'sepet':
			case 'satinal':
				$out .= "<script>
					gtag('event', 'view_cart', {
					'send_to': '" . siteConfig('googledynr') . "',
					'ecomm_pagetype': 'cart',
					'ecomm_prodid': '" . googleSepetList() . "',
					'ecomm_totalvalue': '" . basketInfo('ModulFarkiIle', $orandStr) . "'
					});
				</script>
				";
				break;
		}
	}
	return $out;
}

$googleReconversion = false;

function googleReconversion()
{
	global $orandStr, $tamamlandi, $googleReconversion;
	if ($googleReconversion)
		return;
	$googleReconversion = true;
	if (siteConfig('googleCustomerReviewsBadge') && siteConfig('googleMerchantID') && $tamamlandi) {
		$out = '<script src="https://apis.google.com/js/platform.js?onload=renderBadge" async defer></script>
				<script>
				  window.renderBadge = function() {
					var ratingBadgeContainer = document.createElement("div");
					document.body.appendChild(ratingBadgeContainer);
					window.gapi.load("ratingbadge", function() {
					  window.gapi.ratingbadge.render(ratingBadgeContainer, {"merchant_id": ' . siteConfig('googleMerchantID') . '});
					});
				  }
				</script>
<script src="https://apis.google.com/js/platform.js?onload=renderOptIn" async defer></script>
<script>
window.renderOptIn = function() {
window.gapi.load("surveyoptin", function() {
window.gapi.surveyoptin.render(
{
"merchant_id": ' . siteConfig('googleMerchantID') . ',
"order_id": "' . $orandStr . '>",
"email": "' . hq("select email from siparis where randStr = '$orandStr'") . '",
"delivery_country": "Turkey",
"estimated_delivery_date": "' . date('Y-m-d') . '"
});
});
}
</script>
<script>
  window.___gcfg = {
    lang: \'tr\'
  };
</script>
<!-- BEGIN GCR Badge Code -->
<script src="https://apis.google.com/js/platform.js?onload=renderBadge" async defer>
</script>
<script>
  window.renderBadge = function() {
    var ratingBadgeContainer = document.createElement("div");
      document.body.appendChild(ratingBadgeContainer);
      window.gapi.load(\'ratingbadge\', function() {
        window.gapi.ratingbadge.render(
          ratingBadgeContainer, {
            // REQUIRED
            "merchant_id":  ' . siteConfig('googleMerchantID') . ',
            // OPTIONAL
            "position": "BOTTOM_LEFT"
          });           
     });
  }
</script>
<!-- END GCR Badge Code -->
				
				
				';
	}
	if (!siteConfig('google_conversion_id'))
		return $out;
	$pt[''] = 'home';
	$pt['urunDetay'] = 'product';
	$pt['kategoriGoster'] = 'category';
	$pt['arama'] = 'searchresults';
	$pt['sepet'] = 'cart';
	$pt['satinal'] = 'purchase';
	$act = (string)$_GET['act'];

	$page = $pt[$act];
	if (!$page) $page = 'other';

	switch ($_GET['act']) {
		case 'urunDetay':
			$pID = '"' . $_GET['urunID'] . '"';
			$total = hq("select fiyat from urun where ID='" . $_GET['urunID'] . "'");
			break;
		case 'sepet':
		case 'satinal':
			$pID = googleSepetList();
			$total = basketInfo('ModulFarkiIle', $orandStr);
			break;
		case 'kategoriGoster':
			$pID = '';
			$total = '0';
			break;
		case 'arama':
			$pID = "'" . addslashes($_GET['str']) . "'";
			$total = '0';
			break;
		default:
			$pID = '';
			$total = '0';
			break;
	}

	$_SESSION['googleConversion'] .=
		$out .= '<script type="text/javascript"> 
				var google_tag_params = { 
				ecomm_prodid: [' . $pID . '], 
				ecomm_pagetype: \'' . $page . '\', 
				ecomm_totalvalue: ' . (float)$total . ' 
				}; 
				</script> 
				<script type="text/javascript"> 
				/* <![CDATA[ */ 
				var google_conversion_id = ' . siteConfig('google_conversion_id') . '; 
				var google_custom_params = window.google_tag_params; 
				var google_remarketing_only = true; 
				/* ]]> */
				</script> 
				<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js"> 
				</script> 
				<noscript> 
				<div style="display:inline;"> 
				<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/' . siteConfig('google_conversion_id') . '/?value=0&amp;guid=ON&amp;script=0"/> 
				</div> 
				</noscript> ';
	return $out;
}
