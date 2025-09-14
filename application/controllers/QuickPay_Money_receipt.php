<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class QuickPay_Money_receipt extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('QuickPay_money_receipt_model','qmrm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('Selfassessment_Money_receipt/Quickpay_Money_receipt', $this->page_data);
	}

	public function fetchBillHistory()
	{
        $assmnt_key=$_POST['assmnt_key'];
        
        $check_payment = $this->qmrm->check_payment($assmnt_key);
        print_r($check_payment);exit;

        if($check_payment == '')
        {
            print_r('Payment Details Not Avilable');exit;
        }
        
        $Receipt_details = $this->qmrm->Receipt_details($assmnt_key);
        print_r($Receipt_details);exit;
        

        $this->_output['PRN'] =$splitdata[1];
        $this->_output['AssessmentKey']    =$splitdata[17];
        $this->_output['Status']=$splitdata[24];
        $this->_output['msg']=$msg;
        $this->_output['BillAmount']=$splitdata[4];
        $this->_output['tracking_id']=$splitdata[2];
        $this->_output['bank_ref_no']=$splitdata[3];
        $this->_output['bill_no']=$billDetails->BillNumber;

        $this->_output['PaymentMode']='Online';
        $this->_output['OwnerName']=$get_owner_name->OwnerName;
        $this->_output['arrearamount']=$arrear_last_twoyear;
        $this->_output['penaltyamount']=$penalty_last_twoyear;

        $this->_output['arrearamount_201920']=$arrear_upto_201920;
        $this->_output['penaltyamount_201920']=$penalty_upto_201920;

        $this->_output['Quarter']=$splitdata[18];
        $this->_output['dateofpayment']=date('d-m-Y');
        $this->_output['Year']=$FinancialYear;

        $this->_output['discount_amount']=$discount_amount;
        $this->_output['coupon_scheme']=$coupon_scheme;
        $this->_output['dis_info']=$dis_info;

        //var_dump($this->_output);exit;
        
        $this->load->view('payment_response',$this->_output);

        // print_r($Receipt_details);exit;

    //     switch ($Receipt_details->Zone) {
    //         case 'Central':
    //             $zone_short ='CZ';
    //             break;
    //         case 'Dispur':
    //             $zone_short ='DZ';
    //             break;
    //         case 'East':
    //             $zone_short ='EZ';
    //             break;
    //         case 'Lokhra':
    //             $zone_short ='LZ';
    //             break;
    //         case 'South':
    //             $zone_short ='SZ';
    //             break;
    //         case 'West':
    //             $zone_short ='WZ';
    //             break;
            
    //         default:
    //             break;
    //     }
    //     $reference_no = strtoupper('GMC/'.$zone_short.'/'.$Receipt_details->UniqueNo);

    //     $data['Year']=$check_payment->Year;
    //     $data['OwnerName']=$Receipt_details->OwnerName;
    //     $data['FatherName']=$Receipt_details->FathersName;
    //     $data['reference_no']=$reference_no;
    //     $data['Zone']=$Receipt_details->Zone;
    //     $data['YearOfConstruction']=$Receipt_details->YearOfConstruction;

    //     $data['PRN']=$check_payment->Prn;
    //     $data['Status'] =$check_payment->Status;
    //     $data['BillAmount']=$check_payment->BillAmount;

    //     // $data['discount_amount']=$_POST['discount_amount'];
    //     // $data['Orginal_amount'] =$_POST['Orginal_amount'];
    //     // $data['coupon_name']=$_POST['coupon_name'];

    //    /* $data['PRN']='asdasd';
    //     $data['Status'] ="Success";
    //     $data['BillAmount']="5654";*/

    //     $this->load->library('pdf');
    //     $filename=$_POST['PRN'];
    //    // $filename='dasd';
    //     $html = $this->load->view('money_receipt', $data, true);
    //     print_r($html);exit;
    //     $this->pdf->createPDF($html, $filename, true);
	}
  
}