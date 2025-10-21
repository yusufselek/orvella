<?php
$POST = $_POST;
$GET = $_GET;
if ($_GET['bank'] == 'shopier')
	$_SERVER['HTTPS'] = 'on';

include('include/all.php');
include_once "include/3rdparty/BKM/Bex/easy/Bex.php";

use Bex\easy\Bex;

switch ($_GET['bank']) {
	case 'paypal':

		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%paypalauto%'");

		// Log raw JSON input
		$logData = "RAW Input - " . date("Y-m-d H:i:s") . "\n";
		$logData .= file_get_contents('php://input') . "\n\n";
		file_put_contents(__DIR__ . "/paypal_ipn.log", $logData, FILE_APPEND);

		// PayPal LIVE API credentials
		$clientId = hq("select modData1 from banka where ID='" . $_GET['paytype'] . "'"); // Live client ID
		$secret   = hq("select modData2 from banka where ID='" . $_GET['paytype'] . "'"); // Live secret
		$baseUrl  = "https://api-m.paypal.com"; // LIVE API URL

		// Step 1: Get access token
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $baseUrl . "/v1/oauth2/token");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $secret);
		curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Accept: application/json",
			"Accept-Language: en_US"
		]);

		$result = curl_exec($ch);
		$response = json_decode($result, true);
		$accessToken = $response['access_token'] ?? null;
		curl_close($ch);


		if (!$accessToken) {
			file_put_contents(
				__DIR__ . "/paypal_error.log",
				date("Y-m-d H:i:s") . " - Access token alınamadı\n" .
					"-----------------------------\n" .
					"Client ID: $clientId\n" .
					"Secret: $secret\n" .
					"PayPal URL: $baseUrl/v1/oauth2/token\n" .
					"Raw Response:\n" . $result . "\n" .
					"Decoded Response:\n" . print_r($response, true) . "\n\n",
				FILE_APPEND
			);
			echo json_encode(['status' => 'error']);
			exit;
		}

		// Step 2: Get order ID from request
		$data = json_decode(file_get_contents("php://input"), true);
		$orderID = $data['orderID'] ?? null;

		if (!$orderID) {
			echo json_encode(['status' => 'error', 'message' => 'orderID missing']);
			exit;
		}

		// Step 3: Capture the payment
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $baseUrl . "/v2/checkout/orders/$orderID/capture");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Content-Type: application/json",
			"Authorization: Bearer $accessToken"
		]);

		$response = curl_exec($ch);
		$responseData = json_decode($response, true);
		curl_close($ch);

		$customId = $responseData['purchase_units'][0]['custom_id'] ?? null;

		if ($responseData['status'] === 'COMPLETED') {
			// Update your database
			my_mysql_query("update siparis set data1 = 'OK' where randStr='" . addslashes($customId) . "'");
			my_mysql_query("update siparis set koruma = 1 where randStr='" . addslashes($customId) . "'");

			file_put_contents(__DIR__ . "/paypal_success.log", date("Y-m-d H:i:s") . " Order $customId completed\n", FILE_APPEND);
			echo json_encode(['status' => 'success']);
		} else {
			file_put_contents(__DIR__ . "/paypal_error.log", date("Y-m-d H:i:s") . " Order $customId failed: " . $response . "\n", FILE_APPEND);
			echo json_encode(['status' => 'error']);
		}

		exit();
		break;
	case 'papara':
		$data = debugArray($_POST) . debugArray($_GET);
		file_put_contents("files/logs/papara-" . date("y-m-d H:i:s") . ".txt", $data, FILE_APPEND);
		http_response_code(200);
		break;
	case 'payguru':
		$data = debugArray($_POST) . debugArray($_GET);
		file_put_contents("files/logs/payguru-" . date("y-m-d H:i:s") . ".txt", $data, FILE_APPEND);
		break;
	case 'sipay':
	case 'parolapara':
		if ((int)$_POST['status_code'] == 100) {
			my_mysql_query("update siparis set data1 = 'OK' where randStr='" . addslashes($_POST['order_no']) . "'");
			my_mysql_query("update siparis set koruma = 1 where randStr='" . addslashes($_POST['order_no']) . "'");
		}
		logPost('notify', 'Notify : ' . addslashes(debugArray($_POST)), addslashes($_POST['order_no']));
		exit('OK');
		break;
	case 'tfk':
		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%tk_alisveriskredisi%'");
		my_mysql_query("update siparis set data1='" . ($_POST['creditStatus'] ? 'OK' : '') . "',toplamTutarTLx='" . $post['paymentAmount'] . "' where durum < 1 AND randStr ='" . $post['orderId'] . "' AND odemeID='" . $_GET['paytype'] . "'");
		break;
	case 'vallet':
		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%vallet%'");
		$vallet_config = array(
			'userName' => banka('username'),
			'password' => banka('password'),
			'shopCode' => banka('clientID'),
			'hash' => banka('modData1'),
		);

		$post = array();
		$post['status'] = $_POST['status'];
		$post['paymentStatus'] = $_POST['paymentStatus'];
		$post['hash'] = $_POST['hash'];
		$post['paymentCurrency'] = $_POST['paymentCurrency'];
		$post['paymentAmount'] = $_POST['paymentAmount'];
		$post['paymentType'] = $_POST['paymentType'];
		$post['paymentTime'] = $_POST['paymentTime'];
		$post['conversationId'] = $_POST['conversationId'];
		$post['orderId'] = $_POST['orderId'];
		$post['shopCode'] = $_POST['shopCode'];
		$post['orderPrice'] = $_POST['orderPrice'];
		$post['productsTotalPrice'] = $_POST['productsTotalPrice'];
		$post['productType'] = $_POST['productType'];
		$post['callbackOkUrl'] = $_POST['callbackOkUrl'];
		$post['callbackFailUrl'] = $_POST['callbackFailUrl'];

		$hash_string = $post['orderId'] . $post['paymentCurrency'] . $post['orderPrice'] . $post['productsTotalPrice'] . $post['productType'] . $vallet_config["shopCode"] . $vallet_config["hash"];
		$MY_HASH = base64_encode(pack('H*', sha1($hash_string)));
		if ($MY_HASH !== $post['hash']) {
			exit('HATALI_HASH_IMZASI');
		}
		autoAddFormField('siparis', 'toplamTutarTLx', 'TEXTBOX');
		my_mysql_query("update siparis set data1='OK',toplamTutarTLx='" . $post['paymentAmount'] . "' where durum < 1 AND randStr ='" . $post['orderId'] . "' AND odemeID='" . $_GET['paytype'] . "'");

		exit('OK');
		break;
	case 'swedbankpay':
		//if($_SERVER['REMOTE_ADDR'] != '91.132.170.1') exit('Invalid IP Adderss');
		$q = my_mysql_query("select ID,randStr,swpID from siparis where durum = 0 AND swpID != ''");
		while ($d = my_mysql_fetch_array($q)) {
			if (hq("select modData2 from banka where active = 1 AND paymentModulURL = 'include/payment_swedbankpay.php' order by modData2 desc"))
				$swedtest = 'externalintegration.';

			$ch = curl_init('https://api.' . $swedtest . 'payex.com' . $d['swpID']);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', $authorization));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$result = curl_exec($ch);
			logPost('notify', 'Notify : ' . addslashes(debugArray($_POST)), $d['randStr']);
			curl_close($ch);
			$r = json_decode($result);
			if ($r->paymentorder->status == 'Paid') {
				my_mysql_query("update siparis set data1 = 'OK' where ID='" . $d['ID'] . "'");
				my_mysql_query("update siparis set koruma = 1 where ID='" . $d['ID'] . "'");
			}
		}
		exit(header("HTTP/1.1 200 OK"));
		break;
	case 'bkm-taksit':
		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%BKM%'");
		if (isset($_REQUEST['installment']) && $_REQUEST['installment'] == 'checkout') { //Mikroservisden gelen isteğin karşılandığı yer.
			header('Content-type: application/json'); //Dönen response application/json formatında olmalıdır.
			$env = \Bex\enums\Environment::PREPROD;
			$merchantID = dbInfo('banka', 'clientID', $_GET['paytype']);
			$privateKey = dbInfo('banka', 'modData1', $_GET['paytype']);
			$bex = Bex::configure($env, $merchantID, $privateKey);
			$bex->installments(function ($installmentArray) {
				$installments = array();

				$totalAmountStr = $installmentArray["totalAmount"];


				$posConfig = BexUtil::vposConfig("vpos.json", $installmentArray['bank']);

				// iki taksit yapalım
				$qVade = my_mysql_query("select * from bankaVade where bankaID='" . $_GET['paytype'] . "' order by ay,minfiyat desc");
				while ($dVade = my_mysql_fetch_array($qVade)) {
					$installmentAmount = BexUtil::formatTurkishLira(
						BexUtil::toFloat($totalAmountStr) / 1.0
					);
					// 1.ci taksiti ayarlayalım.
					array_push($installments, array(
						'numberOfInstallment' => 1,
						'installmentAmount' => $installmentAmount,
						'totalAmount' => $totalAmountStr,
						//	'vposConfig' => $posConfig
					));
				}

				// iki taksit yapalım
				$installmentAmount = BexUtil::formatTurkishLira(
					BexUtil::toFloat($totalAmountStr) / 2.0
				);

				// 2. Taksiti ayarlayalım.
				array_push($installments, array(
					'numberOfInstallment' => 2,
					'installmentAmount' => $installmentAmount,
					'totalAmount' => $totalAmountStr,
					'vposConfig' => $posConfig
				));
				// Taksitleri bir array olarak dönelim.
				return $installments;
			});
		}
		break;
	case 'shopier':
	case 'shopier.com.tr':
		//echo debugArray($_POST);
		if ($_POST['platform_order_id'] == $_SESSION['shopierID'] && $_POST['payment_id']) {
			$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%payment_shopier%'");
			$callbackurl = $_SESSION['pt_callbackurl'] = 	("http" . (siteConfig('httpsAktif') ? 's' : 's') . "://" . $_SERVER['HTTP_HOST'] . $siteDizini . "page.php?act=satinal&op=odeme&paytype=" . $_GET['paytype'] . '&shopier-ok-c=' . md5($_SESSION['randStr'] . '_' . basketInfo('ModulFarkiIle', $_SESSION['randStr'])));
			redirect($callbackurl);
		} else
			redirect(slink('sepet'));
		/*
		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%payment_shopier%'");
		$key = dbInfo('banka', 'modData3', $_GET['paytype']);
		$username = dbInfo('banka', 'clientID', $_GET['paytype']);
		if (!((isset($_POST['res'])) && (isset($_POST['hash'])))) {
			echo "missing parameter";
			die();
		}
		$hash = hash_hmac('sha256', $_POST['res'] . $username, $key, false);
		if (strcmp($hash, $_POST['hash']) != 0) {
			die();
		}
		$json_result = base64_decode($_POST['res']);
		$array_result = json_decode($json_result, true);
		$email = $array_result['email'];
		$orderid = $array_result['orderid'];
		list($p, $randStr) = explode('_', $orderid);
		$randStr = hq("select randStr from siparis where durum =0 AND email = '" . $array_result['email'] . "' order by ID desc limit 0,1");
		$currency = $array_result['currency']; 
		$price = $array_result['price'];
		$buyername = $array_result['buyername'];
		$buyersurname = $array_result['buyersurname'];
		$productcount = $array_result['productcount'];
		$productid = $array_result['productid'];
		$customernote = $array_result['customernote']; 
		$istest = $array_result['istest']; 
		logPost('notify',json_encode($array_result),$randStr);
		my_mysql_query("update siparis set notYonetici = 'Shopier_Success' where randStr = '" . $randStr . "'", 1);
		exit('success');
		*/
		break;
	case 'iyzico':

		$data = $_SESSION['randStr'] . "\n" . $_SERVER['REMOTE_ADDR'] . "\n" . date('m-d-Y H:i:s') . "\nGET : \n" . print_r($_GET, 1) . "\n JSON : " . debugArray(json_decode(file_get_contents('php://input'), true)) . " POST : \n" . print_r($_POST, 1) . "\n\n";
		file_put_contents("iyzico-" . date("y-m-d") . ".txt", $data, FILE_APPEND);
		$r = json_decode(file_get_contents('php://input'), true);
		$mID = hq("select ID from banka where clientID = '" . addslashes($r['merchantId']) . "'");
		if (!$mid)
			exit('Hatalı Merchant ID');
		if ($r['status'] == 'INIT_CREDIT') {
			mysql_query("update sepet set odemeTipi='Iyzico Kredi Başvurusu Yapıldı'  where iyzicotoken='" . addslashes($r['token']) . "' AND randStr = '" . addslashes($r['paymentConversationId']) . "'");
		}
		if ($r['status'] != 'SUCCESS')
			exit('200');


		// Gerekli değişkenler
		$secretKey = hq("select password from banka where paymentModulURL like '%iyzico%' AND active = 1 order by ID desc");
		$iyziEventType = $r['iyziEventType'];  // Örnek olarak bir event type
		$paymentId = $r['iyziPaymentId'];     // Örnek olarak bir payment ID
		$paymentConversationId = $r['paymentConversationId']; // Örnek olarak bir conversation ID
		$status = $r['status'];             // Örnek olarak bir durum

		// HMAC için key oluşturulur
		$key = $secretKey . $iyziEventType . $paymentId . $paymentConversationId . $status;

		// HMAC SHA256 ile signature üretilir
		$hmac256 = hash_hmac('sha256', $key, $secretKey);

		$headers = getallheaders();

		$iyzSignature = isset($headers['X-IYZ-SIGNATURE-V3']) ? $headers['X-IYZ-SIGNATURE-V3'] : null;

		if ($iyzSignature != $hmac256) {
			exit('hatalı siganture : ' . $iyzSignature . ':' . $hmac256);
		}

		$odemeDurum = 2;
		$durum = (int) hq("select durum from siparis where iyzicotoken='" . addslashes($r['token']) . "' AND randStr like '" . addslashes($r['paymentConversationId']) . "'");
		if (!$durum) {
			$odemeDurum = 1;
			$durum = (int) hq("select durum from siparis where randStr like '" . addslashes($r['paymentConversationId']) . "'");
		}

		if ($durum > 1 || !hq("select ID from siparis where durum <= 1 AND  randStr like '" . addslashes($r['paymentConversationId']) . "'")) exit('200');
		if ($durum == 0 || $durum == 1) {
			$_SESSION['randStr'] = $r['paymentConversationId'];
			$_GET['success'] = 1;
			$_GET['act'] = 'satinal';
			$_GET['op'] = 'odeme';
			$tamamlandi = true;
			$sepetTemizle = true;

			$modulDosya = hq("select paymentModulURL from banka where paymentModulURL like '%iyzico%' AND active = 1 order by ID desc");
			$odemeTipi = hq("select bankaAdi from banka where paymentModulURL like '%iyzico%' AND active = 1 order by ID desc");

			my_mysql_query("update siparis set durum=2, notYonetici = concat(notYonetici,'Notify : " . addslashes(debugArray($r)) . "') where randStr = '" . addslashes($r['paymentConversationId']) . "'", 1);
			my_mysql_query("update sepet set durum=2  where randStr = '" . addslashes($r['paymentConversationId']) . "'", 1);

			//spPayment::finalizePayment();
		}
		//logPost('notify',json_encode($r),$r['paymentConversationId']);
		exit('200');
		break;
	case 'gpay':
		if ((sizeof($_GET) || sizeof($_POST)) && basename($_SERVER['SCRIPT_FILENAME']) != 'resize.php') file_put_contents("files/ipn-log-" . date("y-m-d") . ".txt", $data, FILE_APPEND);
		$_GET['paytype'] = hq("select ID from banka where paymentModulURL like '%payment_gpay%'");
		$bayiiKey = hq("select password from banka where ID='" . $_GET['paytype'] . "'");
		$callback_ip = ["185.197.196.99", "185.197.196.51"];
		$has_ip = false;
		/**
		 * Gelen verileri değişkene atıyoruz. Lütfen test ederken ve hatta üretimde dahi bu gelen verilerin logunu tutunuz.
		 */
		$callback_data = $_POST;
		$siparis_id = $callback_data['siparis_id'];
		$tutar = $callback_data['tutar'];
		$islem_sonucu = $callback_data['islem_sonucu'];
		logPost('notify', json_encode($callback_data), $siparis_id);
		$tutarSite = hq("select toplamTutarTL from siparis where data1 = '$siparis_id' OR randStr = '$siparis_id'");
		if ($islem_sonucu == 2)
			my_mysql_query("update siparis set data2='OK' where data1 = '$siparis_id'");
		else
			my_mysql_query("update siparis set data2='" . addslashes(($callback_data['islem_mesaji'])) . "' where data1 = '$siparis_id'");
		$hash = md5(base64_encode(substr($bayiiKey, 0, 7) . substr($siparis_id, 0, 5) . strval($tutar) . $islem_sonucu));
		if (getenv("HTTP_CLIENT_IP")) {
			$ip = getenv("HTTP_CLIENT_IP");
		} elseif (getenv("HTTP_X_FORWARDED_FOR")) {
			$ip = getenv("HTTP_X_FORWARDED_FOR");
			if (strstr($ip, ',')) {
				$tmp = explode(',', $ip);
				$ip = trim($tmp[0]);
			}
		} else {
			$ip = getenv("REMOTE_ADDR");
		}
		foreach ($callback_ip as $c_ip) {
			if ($ip === $c_ip) {
				$has_ip = true;
				break;
			}
		}
		if ($hash != $callback_data['hash']) {
			exit('4 - ' . $hash . ':' . $callback_data['hash']);
		}
		// burada siparis id ye göre diğer verileri çekeceğiz. örn $res = mysql_fetch_object(mysql_query("select * from table where siparis_id='$siparis_id'"))
		// burada örnek bir row yapıyorum burasını yukarıdaki gibi değiştirebilirsiniz
		$res = (object) array('tutar' => "3.50");
		if (!$res->tutar) {
			die('2');
		}
		if ((int)$tutarSite > (int)$tutar) {
			die('5');
		}
		// burada kendinize özel bir kontrol yapıp eğer hatalı sonuç döndürürse ekrana 3 yazabilirsiniz. örn: die('3') gibi...
		// ...
		//	my_mysql_query("update siparis set durum = 2 where data1 = '$siparis_id' OR randStr = '$siparis_id'");
		// eğer tüm kontroller tamamsa
		echo "1";
		exit();
		break;
}
function ArrayExpand($array)
{
	$retval = "";
	for ($i = 0; $i < sizeof($array); $i++) {
		$size       = strlen(StripSlashes($array[$i]));
		$retval .= $size . StripSlashes($array[$i]);
	}
	return $retval;
}
function hmac($key, $data)
{
	$b = 64; // byte length for md5
	if (strlen($key) > $b) {
		$key = pack("H*", md5($key));
	}
	$key  = str_pad($key, $b, chr(0x00));
	$ipad = str_pad('', $b, chr(0x36));
	$opad = str_pad('', $b, chr(0x5c));
	$k_ipad = $key ^ $ipad;
	$k_opad = $key ^ $opad;
	return md5($k_opad  . pack("H*", md5($k_ipad . $data)));
}
