<?php

use PhpParser\Node\Expr\Print_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Coupon_generate_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('Coupon_generate_model','cgm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('Coupons/coupon_generate', $this->page_data);
	}  

}

