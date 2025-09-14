<?php

use PhpParser\Node\Expr\Print_;

defined('BASEPATH') OR exit('No direct script access allowed');

class MoneyReceipt_generate extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('MoneyReceipt_generate_model','bhm');
        $this->load->model('Assessement_model','assmt');
        $this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
		
	}
    //Self  assessment Money_receipt
	public function index()
	{
		$this->load->view('money_receipt/SelfAssessment_money_receipt', $this->page_data);
	}
    public function selfassessment_money_receipt()
    // public function fetchBillHistory()
    {
        if(!empty($_POST['mobile_no'])){
            
            $check_no = $this->bhm->check_no($_POST['mobile_no']);
            
            $FinancialYear="202223";
            // print_r($check_no);exit;


            // Check Already record Available in Bill_Payment_200910  

            $fetch_bill = $this->bhm->fetch_bill($check_no->AssessmentKey, $FinancialYear);
            // print_r($fetch_bill);exit;

            //If Bill available Direct Get Receipt
            if($fetch_bill != '')
            {
                // print_r($fetch_bill);exit;
                $couponinfo = $this->assmt->get_coupon_details($check_no->AssessmentKey);
                
                $data['PRN']                =$fetch_bill->Prn;
                $data['AssessmentKey']      =$check_no->AssessmentKey;
                $data['Status']             =$fetch_bill->Status;
                // $data['msg']=$msg;
                $data['BillAmount']         =$fetch_bill->BillAmount;
                // $data['tracking_id']=$splitdata[2];
                // $data['bank_ref_no']        =$check_payment->payment_tnx_id;
                $data['reference_no']       ='GMC/'.$fetch_bill->Zone.'/'.$check_no->UniqueNo;
                $data['OwnerName']          =$check_no->OwnerName;
                $data['Zone']               =$check_no->Zone;
                $data['FatherName']         =$check_no->FathersName;
                $data['Year']               =$FinancialYear;
                $data['YearOfConstruction'] =$check_no->YearOfConstruction;
                $data['couponinfo']         =$couponinfo;

                // print_r($couponinfo);exit;
                $this->load->view('selfpayment_response',$data);

            }
            //If bill not available check billdesk_s2s_response then generate bill
            else{
                $check_payment = $this->bhm->check_payment_self($check_no->AssessmentKey); 
            
                print_r($check_payment);exit;

                if($check_payment == '')
                {
                    $this->session->set_flashdata('error','Money Receipt Not Generated');
                    redirect('MoneyReceipt_generate');
                }
                $zone_short ='';
                switch ($check_no->Zone) {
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
                
                $reference_no = strtoupper('GMC/'.$zone_short.'/'.$check_no->UniqueNo);
                
                // print_r($check_payment);
                if($check_payment->auth_status == '0300')
                {
                    // print_r('aaa');exit;
                    $lid=$check_payment->txtAdditionalInfo1;
                    // $msg="<label style='color:green;'>Thank you we have received your payment </label>";
    
                    $payment =array();
                    $payment['AssessmentKey']   =$lid;
                    $payment['prn']             =$check_payment->tnx_no;
                    $payment['BillType']        ='SELF';
                    $payment['Quarter']         = 4;
                    $payment['Status']          =$check_payment->status;
                    $payment['BillAmount']      =floatval($check_payment->amount);
                    $payment['PaymentMode']     ='Online';
                    $payment['ReceivedDateTime']= $check_payment->created_on;
                    $payment['Zone']= $zone_short;
                    $payment['OwnerName']= $check_no->OwnerName;
                    $payment['Year']= $FinancialYear;
                    
                    // $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
    
                    $check_bill_payment = $this->assmt->check_bill_payment($lid, $FinancialYear);
                    
                    // print_r($payment);exit;
                    if($check_bill_payment == 0){
                        $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
                    }
                    // print_r($lastid);exit;
    
                    $couponinfo = $this->assmt->get_coupon_details($check_no->AssessmentKey);
                    
                    $data['PRN']    =$check_payment->tnx_no;
                    $data['AssessmentKey']    =$check_no->AssessmentKey;
                    $data['Status']=$check_payment->status;
                    // $data['msg']=$msg;
                    $data['BillAmount']=floatval($check_payment->amount).".00";
                    // $data['tracking_id']=$splitdata[2];
                    $data['bank_ref_no']=$check_payment->payment_tnx_id;
                    $data['reference_no']=$reference_no;
                    $data['OwnerName']=$check_no->OwnerName;
                    $data['Zone']=$check_no->Zone;
                    $data['FatherName']=$check_no->FathersName;
                    $data['Year']=$FinancialYear;
                    $data['YearOfConstruction']=$check_no->YearOfConstruction;
                    $data['couponinfo']=$couponinfo;
    
                    // print_r($couponinfo);exit;
                    $this->load->view('selfpayment_response',$data);
                }
            }
        }
        else{
            $this->session->set_flashdata('error','Input Valid Mobile No Then Click on Check');
            redirect('MoneyReceipt_generate');
        }
    }

    public function get_otp()
    {
        $mobile_no = $this->input->post('mobile_no');

        $check_no = $this->bhm->check_no($mobile_no);

        if($check_no == '')
        {
            $response['status'] = false;
            $response['message'] = "No Data Found";
            
            echo json_encode($response);
        }
        else{
            $Mobile = $mobile_no;
            $response['status'] = true;
            $response['message'] = "OTP sent successfully to your mobile number";

            echo json_encode($response);
        }
        
        //OTP send to number Directly
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');
        
        // $Mobile = $mobile_no;

        $rndno=rand(1000, 9999);
        $message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);

        $this->session->set_userdata('otp',$rndno);

        $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

        $ch = curl_init($url); // init the curl with jawalb API url
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
        // echo $response;exit;
        
        /* Print error if any */
        if(curl_errno($ch))
        {
            echo 'error:' . curl_error($ch);
                $response['status'] = false;
                $response['data'] = null;
                $response['message'] = curl_error($ch);

                echo json_encode($response);
        }else{
            $sms_details = array(
            'mobile_no' =>  $Mobile,
            'sms_count' =>  1,
            'message'   =>  urldecode($message),
            'sent_on'   =>  $date);
            $this->db->insert('sms_history',$sms_details);
            
        }
    }


    public function verify_otp()
    {   
        $this->form_validation->set_error_delimiters('<div class="error" style="color:red">', '</div>');

            $mobile = $this->input->post('number');

            $otp = $this->input->post('otp');
            $org_otp = $this->session->userdata('otp');

            if($otp==$org_otp)
            { 
                $response['status'] = true;
                // $response['data'] = 'Self_assesment';
                // $response['message'] = "";
                echo json_encode($response);
            }
            else
            { //echo '$org_otp';exit;
                $response['status'] = false;
                $response['message'] = "<label style='color:red'>Wrong OTP</b></label>";
                echo json_encode($response);
            }
            // echo json_encode($org_otp);
        
    }

    //Quick Pay Money Receipt
    
    public function quickpay_index()
	{
		$this->load->view('money_receipt/QuickPay_money_receipt', $this->page_data);
	}

    public function get_otp_by_ass_id()
    {
        // print_r($this->input->post('assess_id'));exit;
        $assess_id = $this->input->post('assess_id');

        
        $get_mobile_no = $this->bhm->get_mobile_no($assess_id);

        // print_r($get_mobile_no);exit;

        if($get_mobile_no == '')
        {
            // print_r($get_mobile_no->MobileNo1);exit;
            // $mobile_no = $get_mobile_no->MobileNo1;
            $response['status'] = false;
            $response['message'] = "No Data Found";
            
            echo json_encode($response);
        }
        else
        {
            if($get_mobile_no->MobileNo1 == '')
            {
                $response['status'] = 3;
                $response['message'] = "Your Assessment Id not Link with any Mobile no";
                
                echo json_encode($response);

            }
            else
            {

                $Mobile = $get_mobile_no->MobileNo1;
                $response['status'] = true;
                $response['message'] = "OTP sent successfully to your mobile number";
    
                echo json_encode($response);
            }
        }
        
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');
        
        // $Mobile = $mobile_no;

        $rndno=rand(1000, 9999);
        $message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);

        $this->session->set_userdata('otp',$rndno);

        $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

        $ch = curl_init($url); // init the curl with jawalb API url
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
        // echo $response;exit;
        
        /* Print error if any */
        if(curl_errno($ch))
        {
            echo 'error:' . curl_error($ch);
                $response['status'] = false;
                $response['data'] = null;
                $response['message'] = curl_error($ch);

                echo json_encode($response);
        }else{
            $sms_details = array(
            'mobile_no' =>  $Mobile,
            'sms_count' =>  1,
            'message'   =>  urldecode($message),
            'sent_on'   =>  $date);
            $this->db->insert('sms_history',$sms_details);
            
        }
        
    }

    public function quickpay_money_receipt()
    {
        // print_r($_POST);exit;
        $assessment_id = $_POST['assmnt_key'];
        $FinancialYear =202223;
        
        $bill = $this->bhm->fetch_bill($assessment_id, $FinancialYear);
        // print_r($fetch_bill);exit;
        
        //If Bill available Direct Get Receipt
        if($bill[0] != '')
        {
            foreach ($bill as $fetch_bill) {  
                // print_r($fetch_bill);
                $billDetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
                // print_r($billDetails);exit;
                $arrear_yrly_info=$this->qpay->getYearWiseArearBill($assessment_id);
                $dis_info=$this->qpay->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);
    
                $coupon_id=$dis_info['coupon_info'][0]->id;
                $coupon_scheme=$dis_info['coupon_info'][0]->coupon_name;
                $discount_amount=$dis_info['dis_arrear_amount'];
    
                $this->_output['PRN'] =$fetch_bill->Prn;
                $this->_output['AssessmentKey']    =$assessment_id;
                $this->_output['Status']=$fetch_bill->Status;
                // $this->_output['msg']=$msg;
                $this->_output['BillAmount']=floatval($fetch_bill->BillAmount);
                // $this->_output['tracking_id']=$splitdata[2];
                $this->_output['bank_ref_no']=$fetch_bill->payment_tnx_id;
                $this->_output['bill_no']=$billDetails->BillNumber;//sdasd
    
                $this->_output['PaymentMode']='Online';
                $this->_output['OwnerName']=$fetch_bill->OwnerName;
                $this->_output['arrearamount']=$billDetails->ArrearAmount;//sfsdfd
                $this->_output['penaltyamount']=$billDetails->TotalPenaltyAmount;//sdjui87
                $this->_output['Quarter']=$fetch_bill->Quarter;
                $this->_output['dateofpayment']=substr($fetch_bill->ReceivedDateTime, 0,10);
                $this->_output['Year']=$FinancialYear;
    
                $this->_output['discount_amount']=$discount_amount;
                $this->_output['coupon_scheme']=$coupon_scheme;
                $this->_output['dis_info']=$dis_info;
    
                $r_data=[
                    'PRN'               =>$fetch_bill->Prn,
                    'AssessmentKey'     =>$assessment_id,
                    'Status'            =>$fetch_bill->status,
                    'BillAmount'        =>floatval($fetch_bill->BillAmount),
                    'bank_ref_no'       =>$fetch_bill->payment_tnx_id,
                    'bill_no'           =>$billDetails->BillNumber,
                    'PaymentMode'       =>'Online',
                    'OwnerName'         =>$fetch_bill->OwnerName,
                    'arrearamount'      =>$billDetails->ArrearAmount,
                    'penaltyamount'     =>$billDetails->TotalPenaltyAmount,
                    'Quarter'           =>$fetch_bill->Quarter,
                    'dateofpayment'     =>substr($fetch_bill->ReceivedDateTime, 0,10),
                    'Year'              =>$FinancialYear,
                    'discount_amount'   =>$discount_amount,
                    'coupon_scheme'     =>$coupon_scheme,
                    'dis_info'          =>$dis_info
                ];
                $rcpt_data[]=$r_data;
            }

           
            $data['rcpt_data'] = $rcpt_data; 
            //var_dump($this->_output);exit;
            
            $this->load->view('money_receipt/payment_response',$data);
        }
        // If bill not available check billdesk_s2s_response then generate bill
        else{
            $billDetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
            $zone = substr($billDetails->Zone,0,1);

            // print_r($billDetails);exit;
            
            $check_pay = $this->bhm->check_payment($assessment_id);  

            foreach ($check_pay as $check_payment) {           
                // echo '<pre>';
                // print_r($check_payment);
                
                $get_owner_name = $this->qpay->Receipt_ASSESSMENT_Name($assessment_id,$FinancialYear);
                
                
                if($get_owner_name->flag == 0){            
                    $get_owner_name = $this->qpay->Receipt_M_ASSESSMENT_Name($assessment_id,$FinancialYear);// FROM ASSESSMENT MUTATION TABLE
                }
    
                date_default_timezone_set('Asia/Kolkata');
                $date = date('Y-m-d H:i:s');
                // print_r($date);exit;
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
                
                
                
                if($check_payment->txtAdditionalInfo2 == 1)
                {
                    $q1=$billDetails->Q1BillAmount;
                    $q2='0.00';
                    $q3='0.00';
                    $q4='0.00';
                    $q1date=$check_payment->created_on;
                    $q2date='NA';
                    $q3date='NA';
                    $q4date='NA';
                    
                }
                if($check_payment->txtAdditionalInfo2 == 2)
                {
                    $q1=$billDetails->Q1BillAmount;
                    $q2=$billDetails->Q2BillAmount;
                    $q3='0.00';
                    $q4='0.00';
                    $q1date=$check_payment->created_on;
                    $q2date=$check_payment->created_on;
                    $q3date='NA';
                    $q4date='NA';
                    
                }
                if($check_payment->txtAdditionalInfo2 == 3)
                {
                    $q1=$billDetails->Q1BillAmount;
                    $q2=$billDetails->Q2BillAmount;
                    $q3=$billDetails->Q3BillAmount;
                    $q4='0.00';
                    $q1date=$check_payment->created_on;
                    $q2date=$check_payment->created_on;
                    $q3date=$check_payment->created_on;
                    $q4date='NA';
                    
                }
                if($check_payment->txtAdditionalInfo2 == 4)
                {
                    $q1=$billDetails->Q1BillAmount;
                    $q2=$billDetails->Q2BillAmount;
                    $q3=$billDetails->Q3BillAmount;
                    $q4=$billDetails->Q4BillAmount;
                    $q1date=$check_payment->created_on;
                    $q2date=$check_payment->created_on;
                    $q3date=$check_payment->created_on;
                    $q4date=$check_payment->created_on;
                    
                }
                if(($check_payment->auth_status == '0300') ) // success trans condition
    
                {
                    $lid=$assessment_id;
                    $msg="<label style='color:green;'>Thank you we have received your payment </label>";
        
                    $payment =array();
                    $payment['BillId']=$billDetails->BillId;
                    $payment['Quarter']=$check_payment->txtAdditionalInfo2;
                    $payment['AssessmentKey']=$assessment_id;
                    $payment['prn']    =$check_payment->tnx_no;
                    $payment['Status']=$check_payment->status;
                    $payment['BillAmount']=$check_payment->amount;
                    $payment['AmountPaid']=$check_payment->amount;
                    $payment['PaymentMode']= 'Online';
                    $payment['IsPaymentConfirmed']= 'Y';
                    $payment['ReceivedDateTime']= $check_payment->created_on;
                    $payment['Zone']= $zone_short;
                    $payment['Year']= $billDetails->FinancialYear;
                    $payment['OwnerName']= $get_owner_name->OwnerName;
                    $payment['penaltyAmount']= $billDetails->TotalPenaltyAmount;
                    $payment['Year']= $FinancialYear;
                    
        
                    $data=array(
                        'Q1AmountPaid'=>$q1,
                        'Q2AmountPaid'=>$q2,
                        'Q3AmountPaid'=>$q3,
                        'Q4AmountPaid'=>$q4,
                        'ArrearAmountPaid'=>$billDetails->ArrearAmount,
                        'TotalAmountPaid'=>$check_payment->amount,
                        'Q1PaidDateTime'=>$q1date,
                        'Q2PaidDateTime'=>$q2date,
                        'Q3PaidDateTime'=>$q3date,
                        'Q4PaidDateTime'=>$q4date,
                        'ArrearPaidDateTime'=>$check_payment->created_on,
                        'GeneratedDateTime'=>$check_payment->created_on,
                        'PaymentStatus'=>'N'
                    );
                    
                    
                    $lastid = $this->qpay->get_last_inserted_id("bill_payments_2009_10",$payment);
                    
                    
                    $result = $this->qpay->update_ptax_data($data,$billDetails->BillId);
                    // print_r($result);exit;
        
                            if($billDetails->ArrearAmount !=$billDetails->ArrearAmountPaid){
        
                                $arrear_yrly_info=$this->qpay->getYearWiseArearBill($assessment_id);
                                $dis_info=$this->qpay->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);
        
        
                                
        
                                $coupon_id=$dis_info['coupon_info'][0]->id;
                                $coupon_scheme=$dis_info['coupon_info'][0]->coupon_name;
                                $discount_amount=$dis_info['dis_arrear_amount'];
        
                                $rawdata=array(
                                    'AssessmentKey' => $assessment_id,
                                    'coupon_id'     =>$coupon_id,
                                    'original_amount'        =>$billDetails->ArrearAmount,
                                    'discount_amount'        =>$discount_amount
                                );
        
                                $coupone_result = $this->qpay->insert_Coupon_data("assessment_coupons",$rawdata);
                            }
    
                            // $this->_output['PRN']    =$s$splitdata[3];
                    if($lastid >= 1 && $result == 1)
                    // if(1==1)
                    {
                        // print_r("LAST ID".$lastid);
                        // print_r("RESULT".$result);exit;
        
        
                        // $this->_output['msg']=$msg;
                        $this->_output=array();
                        $this->_output['PRN'] =$check_payment->tnx_no;
                        $this->_output['AssessmentKey']    =$assessment_id;
                        $this->_output['Status']=$check_payment->status;
                        // $this->_output['msg']=$msg;
                        $this->_output['BillAmount']=$check_payment->amount;
                        // $this->_output['tracking_id']=$splitdata[2];
                        $this->_output['bank_ref_no']=$check_payment->payment_tnx_id;
                        $this->_output['bill_no']=$billDetails->BillNumber;
        
                        $this->_output['PaymentMode']='Online';
                        $this->_output['OwnerName']=$get_owner_name->OwnerName;
                        $this->_output['arrearamount']=$billDetails->ArrearAmount;
                        $this->_output['penaltyamount']=$billDetails->TotalPenaltyAmount;
                        $this->_output['Quarter']=$check_payment->txtAdditionalInfo2;
                        $this->_output['dateofpayment']=substr($check_payment->created_on, 0,10);
                        $this->_output['Year']=$FinancialYear;
        
                        $this->_output['discount_amount']=$discount_amount;
                        $this->_output['coupon_scheme']=$coupon_scheme;
                        $this->_output['dis_info']=$dis_info;

                        
                        //var_dump($this->_output);exit;
                        $r_data=[
                            'PRN'=>$check_payment->tnx_no,
                            'AssessmentKey'     =>$assessment_id,
                            'Status'            =>$check_payment->status,
                            'BillAmount'        =>$check_payment->amount,
                            'bank_ref_no'       =>$check_payment->payment_tnx_id,
                            'bill_no'           =>$billDetails->BillNumber,
                            'PaymentMode'       =>'Online',
                            'OwnerName'         =>$get_owner_name->OwnerName,
                            'arrearamount'      =>$billDetails->ArrearAmount,
                            'penaltyamount'     =>$billDetails->TotalPenaltyAmount,
                            'Quarter'           =>$check_payment->txtAdditionalInfo2,
                            'dateofpayment'     =>substr($check_payment->created_on, 0,10),
                            'Year'              =>$FinancialYear,
                            'discount_amount'   =>$discount_amount,
                            'coupon_scheme'     =>$coupon_scheme,
                            'dis_info'          =>$dis_info
                        ];
                        $rcpt_data[]=$r_data;
                    }
                    
                }
            }

            $data['rcpt_data'] = $rcpt_data; 
         
            $this->load->view('money_receipt/payment_response',$data);
            // exit;

           
        }
    }

    public function transaction_id_check()
    {
        // print_r($_POST);exit;

        $get_details = $this->bhm->check_payment_by_txnid($_POST['transaction_id']); 
        
        // print_r($get_details);exit;
        if($get_details == '')
        {
            $this->session->set_flashdata('error','Input Valid Transaction Id');
            redirect('MoneyReceipt_generate/quickpay_index');
        }

        $FinancialYear=202223;

        $assessment_id = $get_details->txtAdditionalInfo1;

        $billDetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
            $zone = substr($billDetails->Zone,0,1);
            
            // print_r($check_payment->created_on);exit;

            $get_owner_name = $this->qpay->Receipt_ASSESSMENT_Name($assessment_id,$FinancialYear);

            if($get_owner_name->flag == 0){            
                $get_owner_name = $this->qpay->Receipt_M_ASSESSMENT_Name($assessment_id,$FinancialYear);// FROM ASSESSMENT MUTATION TABLE
            }

            date_default_timezone_set('Asia/Kolkata');
            $date = date('Y-m-d H:i:s');
            // print_r($date);exit;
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
            
            
            if($get_details->txtAdditionalInfo2 == 1)
            {
                $q1=$billDetails->Q1BillAmount;
                $q2='0.00';
                $q3='0.00';
                $q4='0.00';
                $q1date=$get_details->created_on;
                $q2date='NA';
                $q3date='NA';
                $q4date='NA';
                
            }
            if($get_details->txtAdditionalInfo2 == 2)
            {
                $q1=$billDetails->Q1BillAmount;
                $q2=$billDetails->Q2BillAmount;
                $q3='0.00';
                $q4='0.00';
                $q1date=$get_details->created_on;
                $q2date=$get_details->created_on;
                $q3date='NA';
                $q4date='NA';
                
            }
            if($get_details->txtAdditionalInfo2 == 3)
            {
                $q1=$billDetails->Q1BillAmount;
                $q2=$billDetails->Q2BillAmount;
                $q3=$billDetails->Q3BillAmount;
                $q4='0.00';
                $q1date=$get_details->created_on;
                $q2date=$get_details->created_on;
                $q3date=$get_details->created_on;
                $q4date='NA';
                
            }
            if($get_details->txtAdditionalInfo2 == 4)
            {
                $q1=$billDetails->Q1BillAmount;
                $q2=$billDetails->Q2BillAmount;
                $q3=$billDetails->Q3BillAmount;
                $q4=$billDetails->Q4BillAmount;
                $q1date=$get_details->created_on;
                $q2date=$get_details->created_on;
                $q3date=$get_details->created_on;
                $q4date=$get_details->created_on;
                
            }
            if(($get_details->auth_status == '0300') ) // success trans condition

            {
                $lid=$assessment_id;
                $msg="<label style='color:green;'>Thank you we have received your payment </label>";
    
                $payment =array();
                $payment['BillId']=$billDetails->BillId;
                $payment['Quarter']=$get_details->txtAdditionalInfo2;
                $payment['AssessmentKey']=$assessment_id;
                $payment['prn']    =$get_details->tnx_no;
                $payment['Status']=$get_details->status;
                $payment['BillAmount']=floatval($get_details->amount);
                $payment['AmountPaid']=$get_details->amount;
                $payment['PaymentMode']= 'Online';
                $payment['IsPaymentConfirmed']= 'Y';
                $payment['ReceivedDateTime']= $get_details->created_on;
                $payment['Zone']= $zone_short;
                $payment['Year']= $billDetails->FinancialYear;
                $payment['OwnerName']= $get_owner_name->OwnerName;
                $payment['penaltyAmount']= $billDetails->TotalPenaltyAmount;
                $payment['Year']= $FinancialYear;
                
    
                $data=array(
                    'Q1AmountPaid'=>$q1,
                    'Q2AmountPaid'=>$q2,
                    'Q3AmountPaid'=>$q3,
                    'Q4AmountPaid'=>$q4,
                    'ArrearAmountPaid'=>$billDetails->ArrearAmount,
                    'TotalAmountPaid'=>floatval($get_details->amount),
                    'Q1PaidDateTime'=>$q1date,
                    'Q2PaidDateTime'=>$q2date,
                    'Q3PaidDateTime'=>$q3date,
                    'Q4PaidDateTime'=>$q4date,
                    'ArrearPaidDateTime'=>$get_details->created_on,
                    'GeneratedDateTime'=>$get_details->created_on,
                    'PaymentStatus'=>'N'
                );
    
                
                        $lastid = $this->qpay->get_last_inserted_id("bill_payments_2009_10",$payment);
                        
                        $result = $this->qpay->update_ptax_data($data,$billDetails->BillId);
    
                        if($billDetails->ArrearAmount !=$billDetails->ArrearAmountPaid){
    
                            $arrear_yrly_info=$this->qpay->getYearWiseArearBill($assessment_id);
                            $dis_info=$this->qpay->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);
    
    
                            
    
                            $coupon_id=$dis_info['coupon_info'][0]->id;
                            $coupon_scheme=$dis_info['coupon_info'][0]->coupon_name;
                            $discount_amount=$dis_info['dis_arrear_amount'];
    
                            $rawdata=array(
                                'AssessmentKey' => $assessment_id,
                                'coupon_id'     =>$coupon_id,
                                'original_amount'        =>$billDetails->ArrearAmount,
                                'discount_amount'        =>$discount_amount
                            );
    
                            $coupone_result = $this->qpay->insert_Coupon_data("assessment_coupons",$rawdata);
                        }

                        // $this->_output['PRN']    =$s$splitdata[3];
                if($lastid >= 1 && $result == 1)
                {
                    // print_r("LAST ID".$lastid);
                    // print_r("RESULT".$result);exit;
    
    
                    // $this->_output['msg']=$msg;
    
                    $this->_output['PRN'] =$get_details->tnx_no;
                    $this->_output['AssessmentKey']    =$assessment_id;
                    $this->_output['Status']=$get_details->status;
                    // $this->_output['msg']=$msg;
                    $this->_output['BillAmount']=floatval($get_details->amount);
                    // $this->_output['tracking_id']=$splitdata[2];
                    $this->_output['bank_ref_no']=$get_details->payment_tnx_id;
                    $this->_output['bill_no']=$billDetails->BillNumber;
    
                    $this->_output['PaymentMode']='Online';
                    $this->_output['OwnerName']=$get_owner_name->OwnerName;
                    $this->_output['arrearamount']=$billDetails->ArrearAmount;
                    $this->_output['penaltyamount']=$billDetails->TotalPenaltyAmount;
                    $this->_output['Quarter']=$get_details->txtAdditionalInfo2;
                    $this->_output['dateofpayment']=substr($get_details->created_on, 0,10);
                    $this->_output['Year']=$FinancialYear;
    
                    $this->_output['discount_amount']=$discount_amount;
                    $this->_output['coupon_scheme']=$coupon_scheme;
                    $this->_output['dis_info']=$dis_info;
    
                    //var_dump($this->_output);exit;
                    
                    $this->load->view('payment_response',$this->_output);
                }
                
            }
    }
}