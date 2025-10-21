<?php

/**
 * SodexoPay class
 *
 * @package     SodexoPay
 * @author      Enes SÖNMEZ <enes@sonmez.net>
 * @copyright   Copyright (c) 2020, fellows
 * @license     fellows corp.
 * @link        https://www.fellows.com.tr
 * @since       Version 1.0
 */
class SodexoPay {

	/**
	 * sodexopay config
	 *
	 * @var array;
	 */
	protected $config = [];

	/**
	 * api auth data
	 *
	 * @var array
	 */
	protected $auth = [];

	/**
	 * auth token
	 *
	 * @var string
	 */
	protected $wsToken = null;

	/**
	 * action token
	 *
	 * @var string
	 */
	protected $actionToken = null;

	/**
	 * SodexoPay constructor.
	 *
	 * @param $account
	 *
	 * @throws \Exception
	 */
	public function __construct($account) {

		$account = 'prod';
		// load config
		$this->config = [

			/**
			 * Public Key dosyası
			 *
			 * OTP şifreleme için gereklidir
			 */
			'public_key_file' => 'PaymentPublic.key',
		
			/**
			 * API hesapları
			 */
			'auth' => [
				'test' => [
					'username' => dbInfo('banka', 'username', $_GET['paytype']),
					'password' => dbInfo('banka', 'password', $_GET['paytype']),
					'merchant_no' => dbInfo('banka', 'clientID', $_GET['paytype']) ,
					'terminal_no' => dbInfo('banka', 'modData1', $_GET['paytype']),
				],
				'prod' => [
					'username' => dbInfo('banka', 'username', $_GET['paytype']),
					'password' => dbInfo('banka', 'password', $_GET['paytype']),
					'merchant_no' => dbInfo('banka', 'clientID', $_GET['paytype']) ,
					'terminal_no' => dbInfo('banka', 'modData1', $_GET['paytype']),
				]
			]
		
		];

		if (!isset($this->config['auth'][$account])) {
			throw new Exception("Account data for {$account} not defined in Sodexpay config file");
		}

		if (!file_exists(__DIR__ . '/' . $this->config['public_key_file'])) {
			throw new Exception("Public key file does not exist!");
		}

		$this->auth = $this->config['auth'][$account];

	}

	/**
	 * login to ws
	 *
	 * @return string
	 * @throws \Exception
	 */
	protected function createWsToken(): string {

		$authEndpoint = 'https://www.sodexopayment.com/LoginWS.svc?wsdl';

		$client = new SoapClient($authEndpoint, [
			"trace" => 1,
			"exception" => false,
			'cache_wsdl' => WSDL_CACHE_NONE
		]);
		$response = $client->LoginWsUser([
			'wsUserInfo' => [
				'UserName' => $this->auth['username'],
				'Password' => $this->auth['password']
			]
		]);

		// token başarılı
		if (isset($response->LoginWsUserResult->ResultCode) && $response->LoginWsUserResult->ResultCode === 0) {
			return $response->LoginWsUserResult->Token;
		}

		// başarısız
		$err = 'Couldn\'t login to web service.';
		if (isset($response->LoginWsUserResult->ResultMessage)) {
			$err.= " Reason: " . $response->LoginWsUserResult->ResultMessage;
		}

		throw new Exception($err);

	}

	/**
	 * log in to service and create auth token
	 *
	 * @return string
	 * @throws \Exception
	 */
	protected function createActionToken(): string {

		$authEndpoint = 'https://www.sodexopayment.com/LoginWS.svc?wsdl';

		$client = new SoapClient($authEndpoint, [
			"trace" => 1,
			"exception" => 0,
			'cache_wsdl' => WSDL_CACHE_NONE
		]);

		$wsToken = $this->getWsToken();

		$response = $client->CreateActionToken([
			'actionTokenRequest' => [
				'ActionType' => 'SodexoPayment',
				'WsToken' => $wsToken,
				'ExternalProfileId' => null
			]
		]);

		// token başarılı
		if (isset($response->CreateActionTokenResult->ResultCode) && $response->CreateActionTokenResult->ResultCode === 0) {
			return $response->CreateActionTokenResult->Token;
		}

		// başarısız
		$err = 'Action token could not been created.';
		if (isset($response->CreateActionTokenResult->ResultMessage)) {
			$err.= " Reason: " . $response->CreateActionTokenResult->ResultMessage;
		}

		throw new Exception($err);

	}

	/**
	 * make a payment using OTP code
	 *
	 * @param array $data
	 * @param string $otp - tek kullanımlık şifre
	 *
	 * @return array
	 * @throws \Exception
	 */
	public function makePayment(array $data, string $otp): array {

		$_data = [
			'WsToken' => $this->createActionToken(),
			'TxnType' => 'OtpPayment',
			'TxnStatus' => 'N', // normal satış. N/V/R/RV
			'MerchantNo' => $this->auth['merchant_no'],
			'TerminalNo' => $this->auth['terminal_no'],
			'TxnCode' => null,
			'ServiceId' => null,
			'Amount' => null,
			'ExternalRrn' => null,
			'Rrn' => null,
			'Gsm' => null
		];


		$data = array_merge($_data, $data);

		// miktar kontrol
		if (!isset($data['Amount'])) {
			throw new Exception('Amount not set at makePayment()');
		}
		// miktar kontrol
		if (!isset($data['Gsm'])) {
			throw new Exception('GSM not set at makePayment()');
		}

		// generate encoded TXN code
		require_once('include/3rdparty/phpseclib/Crypt/RSA.php');
		$rsa = new Crypt_RSA();

		$keyXML = file_get_contents(__DIR__ . '/' . $this->config['public_key_file']);

		$rsa->loadKey($keyXML);
		$otp = iconv('UTF-8', 'UTF-16LE', $otp);

		$data['TxnCode'] = base64_encode($rsa->encrypt($otp));

		// api endpoint
		$authEndpoint = 'https://www.sodexopayment.com/PaymentWS.svc?wsdl';

		$client = new SoapClient($authEndpoint, [
			"trace" => 1,
			"exception" => 0,
			'cache_wsdl' => WSDL_CACHE_NONE
		]);

		// call API
		$response = $client->MakePayment(['paymentInfo' => $data]);

		if (isset($response->MakePaymentResult->ResultCode)) {
			// ödeme başarılı
			if ($response->MakePaymentResult->ResultCode == 0) {
				return [
					'status' => 'success',
					'rrn' => $response->MakePaymentResult->Rrn
				];
			}

			// ödeme başarısız (api doc a göre yeniden token alınmalı...)
			if (in_array($response->MakePaymentResult->ResultCode, [33, 34]))  {
				return [
					'status' => 'try-again',
					'code' => $response->MakePaymentResult->ResultCode,
					'message' => 'Yeni bir şifre ile tekrar deneyin.'
				];
			}

			// ödeme başarısız
			return [
				'status' => 'try-again',
				'code' => $response->MakePaymentResult->ResultCode,
				'message' => $response->MakePaymentResult->ResultMessage
			];
		}


	}

	/**
	 * void a payment using RRN code
	 *
	 * @param string $external_rrn_code
	 * @param string $rrn_code
	 * @param float $amount
	 *
	 * @return array
	 * @throws \Exception
	 */
	public function voidPayment(string $external_rrn_code, string $rrn_code, float $amount): array {

		$data = [
			'WsToken' => $this->createActionToken(),
			'TxnType' => 'OtpPayment',
			'TxnStatus' => 'V', // işlem iptali. N/V/R/RV
			'MerchantNo' => $this->auth['merchant_no'],
			'TerminalNo' => $this->auth['terminal_no'],
			'TxnCode' => null,
			'ServiceId' => null,
			'Amount' => $amount,
			'ExternalRrn' => $external_rrn_code,
			'Rrn' => $rrn_code,
			'Gsm' => null
		];

		// api endpoint
		$authEndpoint = 'https://www.sodexopayment.com/PaymentWS.svc?wsdl';

		$client = new SoapClient($authEndpoint, [
			"trace" => 1,
			"exception" => 0,
			'cache_wsdl' => WSDL_CACHE_NONE
		]);

		// call API
		$response = $client->MakePayment(['paymentInfo' => $data]);

		if (isset($response->MakePaymentResult->ResultCode)) {
			// ödeme başarılı
			if ($response->MakePaymentResult->ResultCode == 0) {
				return [
					'status' => 'success',
					'rrn' => $response->Rrn
				];
			}

			// ödeme başarısız (api doc a göre yeniden token alınmalı...)
			if (in_array($response->MakePaymentResult->ResultCode, [33, 34]))  {
				return [
					'status' => 'try-again',
					'code' => $response->MakePaymentResult->ResultCode,
					'message' => 'Yeni bir şifre ile tekrar deneyin.'
				];
			}

			// ödeme başarısız
			return [
				'status' => 'try-again',
				'code' => $response->MakePaymentResult->ResultCode,
				'message' => $response->MakePaymentResult->ResultMessage
			];
		}

	}

	/**
	 * create action token
	 *
	 * @return string
	 * @throws \Exception
	 */
	protected function getActionToken(): string {

		// token not exists?
		if (is_null($this->actionToken)) {
			$this->actionToken = $this->createActionToken();
		}

		return $this->actionToken;
	}

	/**
	 * login to ws and get token
	 *
	 * @return string
	 * @throws \Exception
	 */
	protected function getWsToken(): string {

		// token not exists?
		if (is_null($this->wsToken)) {
			$this->wsToken = $this->createWsToken();
		}

		return $this->wsToken;
	}

}