<?php

use PhpParser\Node\Expr\Print_;

defined('BASEPATH') OR exit('No direct script access allowed');

class OperatorPaymentController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('OperatorPayment_model','opaym');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('operator_payment', $this->page_data);
	}  

	public function GetBillDetailsForOnlinePayment()
	{
        // print_r($_POST);exit;
        extract($_POST);

        $holdingNo=$this->input->post('holdingNo');
        
        
        $finYear='202223';

        $billDetails = $this->opaym->getBillDetailsForOnlinePayment_ASSESSMENT($holdingNo,$finYear);

		$name = $this->opaym->get_ASSESSMENT_Name($holdingNo,$finYear);
		

        if($billDetails->flag != 1){
            $billDetails = $this->opaym->getBillDetailsForOnlinePayment_M_ASSESSMENT($holdingNo,$finYear);// FROM ASSESSMENT MUTATION TABLE
			$name = $this->opaym->get_M_ASSESSMENT_Name($holdingNo,$finYear);// FROM ASSESSMENT MUTATION TABLE

			$this->page_data['name']=$name->OwnerName;
			$this->page_data['fname']=$name->FatherName;
        }
		else{
            $this->page_data['name']=$name->OwnerName;
            $this->page_data['fname']=$name->FathersName;
        }
		
        $this->page_data['bill']=$billDetails;
		$this->page_data['name']=$name->OwnerName;
        
		// print_r($name->OwnerName);exit;
        if($billDetails->flag !=1)
        {
            $this->index();
        }
        else
        {
            $this->load->view('operator_yearly_payment', $this->page_data);
        }

	}       

	public function OnlineBillDeskPayment()
    {
        // print_r($_POST);exit;
        extract($_POST);
        
        $billDetails = array(
            'bill_no'       =>$bill_no,
            'assessment_id' =>$assessment_id,
            'Q1Amt' 		=>$Q1Amt,
            'Q2Amt' 		=>$Q2Amt,
            'Q3Amt' 		=>$Q3Amt,
            'Q4Amt' 		=>$Q4Amt,
            'arrearamount'  =>$arrearAmount,
            'penaltyamount' =>$setPenalty,
            'totalamount' 	=>$amount,
        );
        // print_r($billDetails);exit;

		$Quarter=0;

        if($Q1Amt != 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 1;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 2;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }

        //Q2
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 2;
        }
        //Q3
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }

        //Q4
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }

        // Q2 + Q3
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }
        // Q2 + Q3 + Q4
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }
        
        //Q3 + Q4
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }

        $this->page_data['bill']=$billDetails;
        $this->page_data['Quarter']=$Quarter;

        $this->load->view('operator_bill_payment', $this->page_data);
    }
	public function insert_receipt_booklet_no()
	{
		// print_r($_POST);exit;
		$this->load->view('operator_cash_booklet_no', $_POST);
	}
	
	public function insert_bill_details()
	{		
		// print_r($_POST);exit;
		$assessment_id= $_POST['assessment_id'];
		$holding_no =explode('-', $assessment_id);
		
		$billDetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
		// print_r($billDetails);exit;
		$zone = substr($billDetails->Zone,0,1);
		
		$get_owner_name = $this->opaym->Receipt_ASSESSMENT_Name($assessment_id);

        if($get_owner_name->flag !=1){            
            $get_owner_name = $this->opaym->Receipt_M_ASSESSMENT_Name($assessment_id);// FROM ASSESSMENT MUTATION TABLE
        }

		date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

		if($_POST['payment_mode'] == 'Cash')
		{	
			$satus = 'Paid';
		}
		else{
			$satus = 'Pending';
		}
		switch ($zone) {
            case 'C':
                $zone_short ='CZ';
                break;
            case 'D':
                $zone_short ='DZ';
                break;
            case 'E':
                $zone_short ='EZ';
                break;
            case 'L':
                $zone_short ='LZ';
                break;
            case 'S':
                $zone_short ='SZ';
                break;
            case 'W':
                $zone_short ='WZ';
                break;
            
            default:
                break;
        }
		$ReceiptNo= strtoupper('GMC/'.$zone_short.'/'.rand(1000000,9999999));
		// print_r($ReceiptNo);exit;

		if($_POST['Quarter'] == 1)
		{
			$q1=$billDetails->Q1BillAmount;
			$q2='0.00';
			$q3='0.00';
			$q4='0.00';
			$q1date=$date;
			$q2date='NA';
			$q3date='NA';
			$q4date='NA';
			
		}
		if($_POST['Quarter'] == 2)
		{
			$q1=$billDetails->Q1BillAmount;
			$q2=$billDetails->Q2BillAmount;
			$q3='0.00';
			$q4='0.00';
			$q1date=$date;
			$q2date=$date;
			$q3date='NA';
			$q4date='NA';
			
		}
		if($_POST['Quarter'] == 3)
		{
			$q1=$billDetails->Q1BillAmount;
			$q2=$billDetails->Q2BillAmount;
			$q3=$billDetails->Q3BillAmount;
			$q4='0.00';
			$q1date=$date;
			$q2date=$date;
			$q3date=$date;
			$q4date='NA';
			
		}
		if($_POST['Quarter'] == 4)
		{
			$q1=$billDetails->Q1BillAmount;
			$q2=$billDetails->Q2BillAmount;
			$q3=$billDetails->Q3BillAmount;
			$q4=$billDetails->Q4BillAmount;
			$q1date=$date;
			$q2date=$date;
			$q3date=$date;
			$q4date=$date;
			
		}
		if($billDetails){
			$payment =array(
				'BillId'			=>$billDetails->BillId,
				'Quarter'			=>$_POST['Quarter'],
				'Prn'				=>$_POST['booklet_no'],
				'PaymentMode'		=>$_POST['payment_mode'],
				'BillAmount'		=>$_POST['totalamount'],
				'AmountPaid'		=>$_POST['totalamount'],
				'penaltyAmount'		=>$_POST['penaltyamount'],
				'IsPaymentConfirmed'=>'Y',
				'ChequeOrDDNo'		=>$_POST['cheque_no'],
				'ReceiptNo'			=>$_POST['receipt_no'],
				'ReceivedDateTime'	=>$date,
				// 'ReceivedBy'		=>'GMC',
				'Status'			=>$satus,
				'AssessmentKey'     => $assessment_id,
				'Zone'     			=> $zone,
				'Year'     			=> $billDetails->FinancialYear,
				'OwnerName'     	=> $get_owner_name->OwnerName
				
			);
			$data=array(
				'Q1AmountPaid'=>$q1,
				'Q2AmountPaid'=>$q2,
				'Q3AmountPaid'=>$q3,
				'Q4AmountPaid'=>$q4,
				'ArrearAmountPaid'=>$billDetails->ArrearAmount,
				'TotalAmountPaid'=>$_POST['totalamount'],
				'Q1PaidDateTime'=>$q1date,
				'Q2PaidDateTime'=>$q2date,
				'Q3PaidDateTime'=>$q3date,
				'Q4PaidDateTime'=>$q4date,
				'ArrearPaidDateTime'=>$date,
				'GeneratedDateTime'=>'NA',
				'PaymentStatus'=>'N'
			 );
			// print_r($payment);exit;	
			
			$lastid = $this->opaym->get_last_inserted_id("bill_payments_2009_10",$payment);
			
			// print_r($lastid);exit;	
			//$result = $this->opaym->update_assessment_data($data,$assessment_id);
			$result = $this->opaym->update_ptax_data($data,$billDetails->BillId);
			
			// print_r($result);exit;	
			
			if($lastid == 1 && $result == 1)
			{
				$data['AssessmentKey']=$assessment_id;
				$data['holding_no']=$holding_no[2];
				$data['BillAmount']=$_POST['totalamount'];
				$data['ReceiptNo']=$ReceiptNo;
				$data['PaymentMode']=$_POST['payment_mode'];
				$data['OwnerName']=$get_owner_name->OwnerName;
				$data['bill_no']=$_POST['bill_no'];
				$data['arrearamount']=$_POST['arrearamount'];
				$data['penaltyamount']=$_POST['penaltyamount'];
				$data['booklet_no']=$_POST['booklet_no'];
				$data['receipt_no']=$_POST['receipt_no'];
				$data['Quarter']=$_POST['Quarter'];
				
				

				$this->load->view('operator_payment_respose',$data);
				
			}
			else{
				echo 'Data Inserted Unsuccefully';
				// $msg = 'Data Insert Unsuccefully';
				// echo 
			}
		}
	}
	public function Operator_Payment_slip()
    {

        // print_r($_POST);exit;

		$data['OwnerName']=$_POST['OwnerName'];
		$data['AssessmentKey']=$_POST['AssessmentKey'];
		$data['holding_no']=$_POST['holding_no'];
		$data['BillAmount']=$_POST['BillAmount'];
		$data['ReceiptNo']=$_POST['ReceiptNo'];
		$data['PaymentMode']=$_POST['PaymentMode'];
		$data['bill_no']=$_POST['bill_no'];
		$data['arrearamount']=$_POST['arrearamount'];
		$data['penaltyamount']=$_POST['penaltyamount'];
		$data['booklet_no']=$_POST['booklet_no'];
		$data['receipt_no']=$_POST['receipt_no'];
		$data['Quarter']=$_POST['Quarter'];

        $this->load->library('pdf');
        $filename=$_POST['bill_no'];
        $html = $this->load->view('operator_money_recipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }

}

