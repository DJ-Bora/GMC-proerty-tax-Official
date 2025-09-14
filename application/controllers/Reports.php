<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('Reports_model','rm');
        $this->load->library('session');
	}

	public function index()
	{
		$this->load->view('reports');
	}
    public function get_daily_reports()
    {
        // print_r($_POST);exit;
        $date= $_POST['date'];
        $pay_date= date("Y-m-d", strtotime($date));
        $data['Self_Count']=$this->rm->get_daily_Selfassessment_reports($date);
        
        $data['Self_pay_Count']=$this->rm->get_daily_Collection_Self_reports($pay_date);
        // echo "<pre>";
        // print_r($data['Self_pay_Count']);exit;

        echo json_encode($data);




    }
}