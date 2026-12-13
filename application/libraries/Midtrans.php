<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans {

	protected $ci;
	protected $server_key;
	protected $client_key;
	protected $is_production;
	protected $is_sanitized;
	protected $is_3ds;

	public function __construct()
	{
		$this->ci =& get_instance();
		$this->ci->config->load('midtrans', TRUE);
		$midtrans = $this->ci->config->item('midtrans');

		$this->server_key    = isset($midtrans['server_key'])  ? $midtrans['server_key']  : '';
		$this->client_key    = isset($midtrans['client_key'])  ? $midtrans['client_key']  : '';
		$this->is_production = isset($midtrans['is_production']) ? (bool) $midtrans['is_production'] : FALSE;
		$this->is_sanitized  = isset($midtrans['is_sanitized'])  ? (bool) $midtrans['is_sanitized']  : TRUE;
		$this->is_3ds        = isset($midtrans['is_3ds'])        ? (bool) $midtrans['is_3ds']        : TRUE;
	}

	// Ambil base URL Snap sesuai environment
	private function snap_base_url()
	{
		return $this->is_production
			? 'https://app.midtrans.com/snap/v1/transactions'
			: 'https://app.sandbox.midtrans.com/snap/v1/transactions';
	}

	// Buat transaksi Snap, kembalikan array berisi token dan redirect_url
	public function create_transaction($order_id, $gross_amount, $customer_details, $item_details)
	{
		if (empty($this->server_key)) {
			return array('error' => 'Server Key Midtrans belum diatur di application/config/midtrans.php');
		}

		$payload = array(
			'transaction_details' => array(
				'order_id'     => $order_id,
				'gross_amount' => (int) $gross_amount,
			),
			'customer_details'  => $customer_details,
			'item_details'      => $item_details,
			'expiry'            => array(
				'start_time' => date('Y-m-d H:i:s'),
				'unit'       => 'hour',
				'duration'   => 24,
			),
		);

		if ($this->is_3ds) {
			$payload['enabled_payments'] = array('credit_card', 'bank_transfer', 'echannel', 'cimb_clicks', 'bca_klikbca', 'bca_klikpay', 'mandiri_clickpay', 'mandiri_ecash', 'permata_va', 'bca_va', 'bni_va', 'other_va', 'gopay', 'indomaret', 'alfamart');
		}

		$json = json_encode($payload);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $this->snap_base_url());
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Basic ' . base64_encode($this->server_key . ':'),
		));
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($ch);
		curl_close($ch);

		if ($curl_error) {
			return array('error' => 'cURL error: ' . $curl_error);
		}

		$result = json_decode($response, TRUE);

		if ($http_code >= 200 && $http_code < 300 && !empty($result['token'])) {
			return array(
				'success'    => TRUE,
				'token'      => $result['token'],
				'redirect_url' => isset($result['redirect_url']) ? $result['redirect_url'] : '',
			);
		}

		return array(
			'success' => FALSE,
			'error'   => isset($result['error_messages']) ? $result['error_messages'] : ('HTTP ' . $http_code . ': ' . $response),
		);
	}

	// Verifikasi tanda tangan notifikasi Midtrans
	public function verify_notification($order_id, $status_code, $gross_amount, $signature_key)
	{
		if (empty($this->server_key)) {
			return FALSE;
		}

		$string = $order_id . $status_code . $gross_amount . $this->server_key;
		$expected = hash('sha512', $string);

		return ($signature_key === $expected);
	}

}
