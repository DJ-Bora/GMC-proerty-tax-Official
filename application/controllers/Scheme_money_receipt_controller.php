<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scheme_money_receipt_controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('BillGenerate_previous_year_model','bgm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('Bill_Generate_previous_year/Scheme_money_receipt_index', $this->page_data);
	}

	public function fetchBillHistory()
	{
        // print_r($_POST);exit;
		// $this->load->view('Bill_Generate_previous_year/Scheme_money_receipt_index', $this->page_data);
        $assmnt_key=$_POST['assmnt_key'];
        // $assmnt_key='20-85-10000090';
        
        $result = $this->bgm->check_flag($assmnt_key);
        if($result == 0)
        {
            print_r("This Property already Reassess");exit;
        }

        $historyDetails = $this->bgm->fetchBillHistory($assmnt_key);
        // echo '<pre>';
        // print_r($historyDetails); exit;    

        $this->page_data['historyDetails']  =   $historyDetails;
        //$this->page_data['status']          =   $status;
        //$this->page_data['pdf_download']    =   $pdf_download;
        $this->page_data['assmnt_key']      =   $assmnt_key;

        $this->load->view('Bill_Generate_previous_year/billHistory_List', $this->page_data);
	}
  
}