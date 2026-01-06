<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		is_login();
		$this->load->model('checkout_model', 'checkout');
	}
	
	public function index()
	{
		$id 					= $this->session->userdata('id');   
		$data['title']		= 'Checkout';
		$data['page']		= 'pages/checkout/index';
		$data['cart']		= $this->checkout->getCart($id);
		$this->load->view('layouts/app',$data);
	}

	public function create()
	{
		$this->form_validation->set_rules('name', 'Name', 'required',[
			'required' => 'Name is requried.',
		]);
		$this->form_validation->set_rules('address', 'Address', 'required',[
			'required' => 'Address is requried.',
		]);
		$this->form_validation->set_rules('phone', 'Phone', 'required|numeric',[
			'required' => 'Phone is requried.',
			'numeric'  => 'Phone must number.'
		]);

		if($this->form_validation->run() != false) {
			$total = $this->checkout->total($this->session->userdata('id'));
			if ($total <= 0) {
				$this->session->set_flashdata('error', 'Cart is empty or total is invalid.');
				redirect(base_url('home'));
			}

			$data = [
				'user_id'	=> $this->session->userdata('id'),
				'date'		=> date('Y-m-d'),
				'invoice'	=> $this->session->userdata('id') . date('YmdHis'),
				'total'		=> $total,
				'name'		=> $this->input->post('name'),
				'address'	=> $this->input->post('address'),
				'phone'		=> $this->input->post('phone'),
				'status'		=> 'waiting',
			];

			// Masukkan data ke table orders
			if($order = $this->checkout->insertOrder($data)){
				$cart = $this->checkout->getCartByIdUser($this->session->userdata('id'));
				foreach($cart as $c) {
					$c['orders_id'] = $order;
					unset($c['id'], $c['user_id']);
					$this->checkout->insertOrdersDetail($c);
				}

				// Hapus data pada keranjang
				$this->checkout->deleteCart($this->session->userdata('id'));

				$this->session->set_flashdata('success', 'Data saved successfully.');

				// Midtrans Configuration
				$this->config->load('midtrans');
				\Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
				\Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
				\Midtrans\Config::$isSanitized = $this->config->item('midtrans_sanitized');
				\Midtrans\Config::$is3ds = $this->config->item('midtrans_3ds');
				\Midtrans\Config::$curlOptions = [
					CURLOPT_SSL_VERIFYPEER => 0,
					CURLOPT_SSL_VERIFYHOST => 0
				];

				$transaction_details = array(
					'order_id' => $data['invoice'],
					'gross_amount' => (int) $data['total'],
				);

				$customer_details = array(
					'first_name'    => $data['name'],
					'email'         => $this->session->userdata('email'),
					'phone'         => $data['phone'],
				);

				$transaction = array(
					'transaction_details' => $transaction_details,
					'customer_details' => $customer_details,
				);

				$snapToken = \Midtrans\Snap::getSnapToken($transaction);
				$data['snapToken'] = $snapToken;

				$data['title'] 	= 'Checkout Success';
				$data['content']	= $data;
				$data['page']		= 'pages/checkout/success';

				$this->load->view('layouts/app', $data);
			}
		}else{
			$data['title']		= 'Checkout';
			$data['page']		= 'pages/checkout/index';
			$data['cart']		= $this->checkout->getCart($this->session->userdata('id'));
			$this->load->view('layouts/app',$data);
		}
	}

}

/* End of file Checkout.php */
