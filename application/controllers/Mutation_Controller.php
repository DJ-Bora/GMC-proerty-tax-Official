<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Mutation_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mutation_model','mm');
        $this->load->model('Assessement_model','assmt');
        $this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('mutation/mutation_index');
    }

    public function get_otp_by_ass_id()
    {
        // print_r($this->input->post('assess_id'));exit;
        $assess_id = $this->input->post('assess_id');
        
        $get_mobile_no = $this->mm->get_mobile_no($assess_id);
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
            // if($get_mobile_no->ReAssessmentflag == 'N' || $get_mobile_no->ReassessFlag == 'N')
            // {
                if($get_mobile_no->MobileNo1 == '')
                {
                    $response['status'] = 3;
                    $response['message'] = "Your Assessment Id does not Link with any Mobile no";
                    
                    echo json_encode($response);

                }
                else
                {

                    $Mobile = $get_mobile_no->MobileNo1;
                    $response['status'] = true;
                    $response['message'] = "OTP sent successfully to your mobile number";
        
                    echo json_encode($response);
                }
            // }
            // else
            // {
            //     $response['status'] = 4;
            //     $response['message'] = "Your Property is Already Re-Assess";
                    
            //     echo json_encode($response);
            // }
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

    public function mutationdata()
    {
        // Print_r($_POST);exit;
        $data['AssessmentKey'] = $_POST['assmnt_key'];

        $this->load->view('mutation/mutation_details', $data);
    }
    
    public function getOlddata()
    {
        // print_r($_POST);exit;

        if(!empty( $_FILES['stamp_duty']["name"] )) {
            $ext = pathinfo($_FILES['stamp_duty']["name"], PATHINFO_EXTENSION);
            $enclosure = strtotime(date('d-m-y')).rand(1000,9999).'.'.$ext;
            move_uploaded_file($_FILES['stamp_duty']["tmp_name"],"data/mutation_documents/".$enclosure);

            $stamp_duty_doc =$enclosure;
        }
        $data['asmt_data']=$this->mm->getOlddata($_POST['assmnt_key']);
        // print_r($data['asmt_data']);exit;

        $Mutation_data = array(
            'AssessmentKey'         =>$data['asmt_data']->AssessmentKey,
            'AssesseId'             =>$data['asmt_data']->AssesseId,
            'old_ownername'         =>$data['asmt_data']->OwnerName,
            'old_guardname'         =>$data['asmt_data']->FathersName,
            'stamp_dutty_doc'       =>$stamp_duty_doc,
            'stamp_dutty_duration'  =>$_POST['stamp_duty_duration'],
            'amount'                =>$_POST['amount'],
        );

        $insert_id=$this->mm->insert_mutation_data("assessment_mutation_2023",$Mutation_data);
        // print_r($insert_id);exit;

        $data['id']= $insert_id;
        $data['amount']=$_POST['amount'];

        $data['ptax']=$data['asmt_data']->GeneralTax+$data['asmt_data']->LightTax+$data['asmt_data']->WaterTax+$data['asmt_data']->ScavengingTax;
        $data['total_yrtax']=($data['ptax']*4)+$data['asmt_data']->UrbanTax;
        
        $data['stamp_duty_duration'] = $_POST['stamp_duty_duration'];

                
        // print_r($data['AssessmentKey']);exit;
        // echo '<pre>';
        // print_r($data['asmt_data']);exit;
        
        $data['bilding_usage'] = $this->mm->getmasterdata($data['asmt_data']->BuildingUsage);
        $data['land_type'] = $this->mm->getmasterdata($data['asmt_data']->LandType);
        $data['bilding_type'] = $this->mm->getMasterData($data['asmt_data']->BuildingType);

        $data['road_no'] = $this->mm->getRoadName($data['asmt_data']->RoadNo,$data['asmt_data']->Ward_Old);
        // print_r($data['road_no']);exit;
        
        $this->load->view('mutation/mutation_old_details', $data);
    }

    public function mutation_submit()
    {
        // print_r($_POST);exit; 
        $assmnt_id = $_POST['AssessmentKey'];

        $Update_data = array(
            'ownername'         =>$_POST['ownername'],
            'guardname'         =>$_POST['guardname']
        );

        $this->mm->update_mutation_data($Update_data,$_POST['id']);

        $data['ownername']  =$_POST['ownername'];
        $data['guardname']  =$_POST['guardname'];
        $data['total_yrtax']=$_POST['total_yrtax'];
        $data['AssessmentKey']=$assmnt_id;
        $data['Year']= 202223;
        // $data['stamp_duty_duration']=$stamp_duty_duration;

        if($_POST['stamp_duty_duration'] == 0)
        {
            $this->load->view('mutation/mutation_payment_response', $data);
        }      
        if($_POST['stamp_duty_duration'] == 1)
        {
            $amount=round($_POST['amount']*.05);
            $this->billdesk_payment($amount,$assmnt_id);
            // print_r($totalamount);exit;
        }  
        if($_POST['stamp_duty_duration'] == 2)
        {
            $amount=round($_POST['amount']*.08);
            $this->billdesk_payment($amount,$assmnt_id);
            // print_r($totalamount);exit;
        }  
    }

    public function billdesk_payment($amount ='',$assmnt_id='')
    {
        // print_r($amount.'sdfd');exit;
    $assessment_id= $assmnt_id;
    
     $totalamount= $amount;
    //$totalamount= 1;
    

        $data=array();
        $data['title']='Payment';

        $trans =array();
             
        $security_id = "gmc";

        $checksum_key = "7tolz2oatmCl";

        $merchant_id = "GMC";

        $tnx_no = rand(100000,999999);

        $amount = number_format((float)$totalamount, 2, '.', '');
        // $amount = number_format((float)1, 2, '.', '');

        $txtAdditionalInfo1 = $assessment_id;


        $return_url = base_url('Mutation_Controller/billdesk_response');

        // echo $return_url;exit;
        $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo1.'|NA|NA|NA|NA|'.$return_url;
        $newmsg = $str.'|'.$checksum_key;

        $checksumlower= hash('sha256', $newmsg ); 
        
        $checksum = strtoupper($checksumlower);

        $newmsg = $str.'|'.$checksum;

        $data['msg']=$newmsg;
        // print_r($data['msg']);exit;
        $sending_data=array(
            'merchant_id'           =>$merchant_id,
            'tnx_no'                =>$tnx_no,
            'amount'                =>$amount,
            'security_id'           =>$security_id,
            'txtAdditionalInfo1'    =>$txtAdditionalInfo1,
            'txtAdditionalInfo2'    =>$txtAdditionalInfo1,
            'checksum'              =>$checksum
        );

        $insert = $this->qpay->insert_sending_data("billdesk_s2s_response",$sending_data);

        $this->load->view('bill_deskpayment_request', $data);
        
    }

    public function billdesk_response()
    {
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        // $msg="GMC|262548|YHMP1549590492|037463|50.00|HMP|545964|02|INR|DIRECT|02-037463|NA|00000000.00|09-11-2022 10:02:03|0300|NA|NA|25-73-1009630|25-73-1009630|NA|NA|NA|NA|NA|PGS10001-Success|5406D99A746A7D96860B4E7EA46C61C2BA2D51506AE53F7268E21CBEC94C446E";
        $msg=$_POST['msg'];
        // $msg="test";
        $splitdata = explode('|', $msg);
        //get unique no
        $assmt_info=$this->mm->get_assessment_data($splitdata[17]);
        $new_assmt_info=$this->mm->New_assessment_data($splitdata[17]);

        // print_r($assmt_info);exit;
        
        $zone_short = substr($assmt_info->Zone, 0,1);
        // echo '<pre>';
        // print_r($assmt_info);exit;

        $FinancialYear = 202223;
        $zone_short ='';
        switch ($assmt_info->Zone) {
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
        // $reference_no = strtoupper('GMC/'.$zone_short.'/'.$assmt_info->UniqueNo);
        // print_r($splitdata[4]);exit;
        
    //    var_dump($splitdata);

        $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk

        if($msg!="")
        {
        $code = substr(strrchr($msg, '|'), 1); //Last check sum value
        $string_new=str_replace('|'.$code,"",$msg);//string replace : with empy space
        $new_new = $string_new."|".$checksum_key;
        $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum
   
        // if($splitdata[14]=='0300') // success trans condition
        if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition

        {
            $lid=$splitdata[17];
            $msg="<label style='color:green;'>Thank you we have received your payment </label>";

            $payment =array();
            $payment['AssessmentKey']       =$lid;
            $payment['prn']                 =$splitdata[1];
            $payment['BillType']            ='Re_ASS';
            $payment['Quarter']             = 4;
            $payment['Status']              =$splitdata[24];
            $payment['BillAmount']          =$splitdata[4];
            $payment['AmountPaid']          =$splitdata[4];
            $payment['PaymentMode']         ='Online';
            $payment['IsPaymentConfirmed']  ='Y';
            $payment['ReceivedDateTime']    = $date;
            $payment['Zone']                = $zone_short;
            $payment['OwnerName']           = $new_assmt_info->ownername;
            $payment['Year']                = $FinancialYear;
            

            $check_bill_payment = $this->assmt->check_bill_payment($lid, $FinancialYear);
            // $check_bill_payment = 0;
            
            
            if($check_bill_payment == 0){
                $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
            }

            $data['PRN']    =$splitdata[1];
            $data['AssessmentKey']    =$splitdata[17];
            $data['Status']=$splitdata[24];
            $data['msg']=$msg;
            $data['BillAmount']=$splitdata[4];
            $data['bank_ref_no']=$splitdata[3];
            $data['ownername']=$new_assmt_info->ownername;
            $data['guardname']=$new_assmt_info->guardname;
            $data['Year']=$FinancialYear;
            $data['stamp_duty_duration']=$new_assmt_info->stamp_dutty_duration;
            $data['total_yrtax']=round((($assmt_info->GeneralTax+$assmt_info->LightTax+$assmt_info->WaterTax+$assmt_info->ScavengingTax)*4)+$assmt_info->UrbanTax).".00";

             $this->load->view('mutation/mutation_payment_response',$data);
            
        }else{
        //  echo "<pre>";
        // print_r($splitdata);
            $msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";

            $data['msg']=$msg;
            $data['Status']=$splitdata[24];
            $data['page']='payment_response';
            

            //$this->load->view('home_theme',$data);           
           $this->load->view('selfpayment_fail',$data);
             

        }

        }
    }

    public function mutationBillDeskPayment()
    {

        // print_r($_POST);exit;
        $data['OwnerName']=$_POST['OwnerName'];
        $data['FatherName']=$_POST['FatherName'];
        $data['AssessmentKey']=$_POST['AssessmentKey'];
        $data['total_yrtax']=$_POST['total_yrtax'];
        $data['BillAmount']=$_POST['BillAmount'];
        $data['stamp_duty_duration']=$_POST['stamp_duty_duration'];
        $data['PRN']=$_POST['PRN'];
        $data['Status']=$_POST['Status'];
        $data['Year']=$_POST['Year'];

        $this->load->library('pdf');
        $filename=$_POST['PRN'];
       // $filename='dasd';
        $html = $this->load->view('mutation/mutation_money_receipt.php', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }
}

/* End of file Starter.php */
/* Location: ./application/controllers/Starter.php */