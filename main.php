<?php
class Stripe {
	private $fees = [
		"standart_eee" => ["1.5%", 025]
	];
	function __construct() {
		define('__Stripe', $this);


		include __Root . 'usr/plugin/floaggSystem/stripe-php/init.php';
		\Stripe\Stripe::setApiKey(__OmsyMain->__Applications->stripe->secret);

		include __Root . "sys/module/OmsyHttp.php";

		// $res = new OmsyHttp('GET', 'http://127.0.0.1/api/spotify/v1/playing');
		// var_dump($res);
	}

	public function payementCreate(int $amount) {
		$intent = \Stripe\PaymentIntent::create([
			'amount' => $amount,
			'currency' => 'eur',
		]);

		if(!isset($intent->id)) return null;

		return [
			'payment_amount' => $amount,
			'clientSecret' => $intent->client_secret,
			'paymentId' => $intent->id
		];
	}

	public function accountCreate() {
		$account = \Stripe\Account::create([
			'type' => 'express',
			'country' => 'FR',
		]);
		
		$session = json_encode([
			'id' => $account->id,
			'status' => false,
		]);

		$accountLink = \Stripe\AccountLink::create([
			'account' => $session['id'],
			'refresh_url' => $_SERVER['HTTP_HOST'] . __OmsyMain->__Applications->stripe->refresh,
			'return_url' => 'https://' . $_SERVER['HTTP_HOST'] . '/api/stripe/v1/connect_success',
			'type' => 'account_onboarding',
		]);
	}

	public function payementCancel($payment_intent) {
		$pi = \Stripe\PaymentIntent::retrieve($payment_intent);
		$pi->cancel();
		return $pi;
	}
}