<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BillHistory extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('BillHistory_model','bhm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('billHistory_index', $this->page_data);
	}
    
    public function fetchBillHistory()
    {
        //print_r("expression");exit;
        $assmnt_key=$_POST['assmnt_key'];
        //$assmnt_key='55-88-10000150';
        
       // print_r($yearDetails); exit;
        $historyDetails = $this->bhm->fetchBillHistory($assmnt_key);



       // var_dump($historyDetails); exit;

        //$pdf_download = false;

        

        $this->page_data['historyDetails']  =   $historyDetails;
        //$this->page_data['status']          =   $status;
        //$this->page_data['pdf_download']    =   $pdf_download;
        $this->page_data['assmnt_key']      =   $assmnt_key;



        $this->load->view('billHistory_historyList', $this->page_data);
    }

    public function generatePDF()
    {

        $assmnt_key = $_POST['assmnt_key'];
        $billNo = $_POST['bill_No'];

        $name = $this->bhm->get_ASSESSMENT_Name($assmnt_key);

        if($name->flag == 0)
        {
            $name = $this->bhm->get_M_ASSESSMENT_Name($assmnt_key);// FROM ASSESSMENT MUTATION TABLE
        }
        
        $fetchDetails = $this->bhm->fetchDetailsForPDF($assmnt_key,$billNo);

        //var_dump($fetchDetails); exit;
        
         $data['fetchDetails']               =$fetchDetails;
         $data['OwnerName']                  =$name->OwnerName;

        //  print_r($data['OwnerName']);exit;


        $this->load->library('pdf');
        $filename=$_POST['billDate'].'_'.$_POST['AssessmentKey_new'];
        $html = $this->load->view('billHistory_PDF', $data, true);
        print_r($html);exit;
        //$this->pdf->createPDF($html, $filename, true);

    }
}