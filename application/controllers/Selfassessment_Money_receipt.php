<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selfassessment_Money_receipt extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('Selfassessment_money_receipt_model','smrm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('Selfassessment_Money_receipt/Money_receipt', $this->page_data);
	}

	public function fetchBillHistory()
	{
        
        $assmnt_key=$_POST['assmnt_key'];
        
        $check_payment = $this->smrm->check_payment($assmnt_key);

        if($check_payment == '')
        {
            print_r('Payment Details Not Avilable');exit;
        }
        
        // print_r($check_payment);exit;
        $Receipt_details = $this->smrm->Receipt_details($assmnt_key);;
        
        // print_r($Receipt_details);exit;

        switch ($Receipt_details->Zone) {
            case 'Central':
                $zone_short ='CZ';
                break;
            case 'Dispur':
                $zone_short ='DZ';
                break;
            case 'East':
                $zone_short ='EZ';
                break;
            case 'Lokhra':
                $zone_short ='LZ';
                break;
            case 'South':
                $zone_short ='SZ';
                break;
            case 'West':
                $zone_short ='WZ';
                break;
            
            default:
                break;
        }
        $reference_no = strtoupper('GMC/'.$zone_short.'/'.$Receipt_details->UniqueNo);

        $data['Year']=$check_payment->Year;
        $data['OwnerName']=$Receipt_details->OwnerName;
        $data['FatherName']=$Receipt_details->FathersName;
        $data['reference_no']=$reference_no;
        $data['Zone']=$Receipt_details->Zone;
        $data['YearOfConstruction']=$Receipt_details->YearOfConstruction;

        $data['PRN']=$check_payment->Prn;
        $data['Status'] =$check_payment->Status;
        $data['BillAmount']=$check_payment->BillAmount;

        // $data['discount_amount']=$_POST['discount_amount'];
        // $data['Orginal_amount'] =$_POST['Orginal_amount'];
        // $data['coupon_name']=$_POST['coupon_name'];

       /* $data['PRN']='asdasd';
        $data['Status'] ="Success";
        $data['BillAmount']="5654";*/

        $this->load->library('pdf');
        $filename=$_POST['PRN'];
       // $filename='dasd';
        $html = $this->load->view('money_receipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);
	}
  
}