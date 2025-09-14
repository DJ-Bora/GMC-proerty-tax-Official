<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Operator_old_holding_list_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Operator_old_holding_list_model','oohm');
        $this->load->model('Assessement_model','assmt');
        $this->load->library('session');
    }

    public function index()
    {
        if($this->session->logged['role']==8){

            
            //get zone of user
            $zone_data=$this->assmt->get_user_zone($this->session->logged['id']);
            // print_r($zone_data);exit;
            $result=$this->oohm->selfAssesmentListZonewise($zone_data->Name);
        }
        elseif ($this->session->logged['role'] == 1) {
            $result=$this->oohm->selfAssesmentList();
        }

        foreach ($result as $resultkey) {           
            $refer[]='GMC/'.substr($resultkey->Zone, 0,1).'Z/'.$resultkey->UniqueNo;
        }
        
        
        $this->page_data['assmt_list']=$result;
        $this->page_data['ref']=$refer;        


        $this->load->view('old_holding_conversion_list.php', $this->page_data);
    }

    public function selfAssesmentDetails($asmt_key="")
    {
        
        $assmt_info=$this->assmt->get_assessment_data($asmt_key);
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);

        //print_r($fetch_document);exit;
        $fetch_old_document = $this->oohm->fetch_old_document($assmt_info->AssessmentKey);
        
        // print_r($fetch_old_document->tax_paid_upto);exit;
        // $extn = explode('.', $fetch_old_document->old_holding_doc);

        // print_r($extn[1]);exit;
        
        $if_query = $this->assmt->check_if_query_raised($assmt_info->AssessmentKey);

        $fetch_reupload_document_count = $this->assmt->fetch_reupload_doc_count($assmt_info->AssessmentKey);
        // if($fetch_reupload_document_count > 0){
            $fetch_reupload_document = $this->assmt->fetch_reupload_doc($assmt_info->AssessmentKey);
        // }        
        
    //    print_r($fetch_reupload_document);exit;

        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        
        $this->page_data['BuildingType']=$this->assmt->building_type_view($assmt_info->BuildingType);
        $this->page_data['BuildingUsage']=$this->assmt->building_usage_view($assmt_info->BuildingUsage);
        $this->page_data['document']=$fetch_document;
        $this->page_data['if_query']=$if_query;
        $this->page_data['reupload_count']=$fetch_reupload_document_count;
        $this->page_data['reuploads']=$fetch_reupload_document;
        
        $this->page_data['old_holding_doc']=$fetch_old_document->old_holding_doc;
        $this->page_data['old_doc_extn']=explode('.', $fetch_old_document->old_holding_doc);

        $this->page_data['old_holding_receipt']=$fetch_old_document->old_receipt;
        $this->page_data['old_receipt_extn']= explode('.', $fetch_old_document->old_receipt);
        
        $this->page_data['tax_paid_upto']=$fetch_old_document->tax_paid_upto;
        // print_r($this->page_data['document']);exit;
        
        // $this->load->view('SelfAssessementDetailView', $assmt_info);
        $this->load->view('old_holding_conversion_DetailView', $this->page_data);
        
        
    }

    public function bulkApprRej(){ 

        $bulkSubmit     = $_POST['bulkSubmit'];
        $generalFlag    = $_POST['bulkProcessFlag'];

        //Set General Flag
        if($generalFlag == 'Approve'){
            $GeneralFlag='SRA';
            $flagMsg = 'All selected Assessments Approved Successfully';
            $flagType = "success";
        }
        else if($generalFlag == 'Reject'){
            $GeneralFlag='SRR';
            $flagMsg = 'All selected Assessments Rejected Successfully';
            $flagType = "warning";
        }
        
        //Seperate Assessment Keys
        $assmntKeyArray = explode(",",$bulkSubmit);

        $flag = 0;

        if($GeneralFlag='SRA'){
            foreach ($assmntKeyArray as $AssessmentKey) {
                $update_data=array( 'GeneralFlag' => $GeneralFlag, );
    
                $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);
    
                $result =$this->billgenerate($AssessmentKey);
                if($result > 0 && $ass_result == true)
                {
                    $flag = 1;
                }
                else{
                    $this->session->set_flashdata('error', 'Something Went Wrong');
                    redirect('Selfassesment/selfAssesmentList');
                }
            }
        }
        elseif($GeneralFlag='SRR'){
            foreach ($assmntKeyArray as $AssessmentKey) {
                $update_data=array( 'GeneralFlag' => $GeneralFlag, );
                $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);

                if($ass_result == true)
                {
                    $flag = 1;
                }
                else{
                    $this->session->set_flashdata('error', 'Something Went Wrong');
                    redirect('Selfassesment/selfAssesmentList');
                }
            }
        }
        
        if($flag == 1){
            $this->session->set_flashdata($flagType, $flagMsg);
            redirect('Selfassesment/selfAssesmentList');
        }
        else{
            $this->session->set_flashdata('error', 'Something Went Wrong');
            redirect('Selfassesment/selfAssesmentList');
        }
    }

    public function assessment_verify()
    {
        $assmt_info=$this->assmt->get_assessment_data($_POST['AssessmentKey']);
      
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);

        $if_query = $this->assmt->check_if_query_raised($assmt_info->AssessmentKey);    
        $fetch_reupload_document_count = $this->assmt->fetch_reupload_doc_count($assmt_info->AssessmentKey);    
        if($fetch_reupload_document_count > 0){ 
            $fetch_reupload_document = $this->assmt->fetch_reupload_doc($assmt_info->AssessmentKey);    
        } 

        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        $this->page_data['document']=$fetch_document;
        $this->page_data['if_query']=$if_query; 
        $this->page_data['reupload_count']=$fetch_reupload_document_count;  
        $this->page_data['reuploads']=$fetch_reupload_document;

        $AssessmentKey=$_POST['AssessmentKey'];


        if($_POST['verify_stat']=='Approve'){            

            $GeneralFlag='SRA'; //SRA (Self Registration Approved)

            $rndno='Approved';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Approved. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
       

        }

        elseif($_POST['verify_stat']=='Reject'){
            $GeneralFlag='SRR'; //SRR (Self Registration Rejected), 

             //sms send
			$rndno='Rejected';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        

        } 

        $this->confirmationmessage($Mobile,$message);

        $user_id = $this->session->logged['id'];
      
        $assmt_datetime = $this->assmt->get_Assessment_Datetime($_POST['AssessmentKey']);
        
       $checkPrevAppr = 0;

        if($checkPrevAppr == 0){
            //print_r('all clear'); exit;
            $update_data=array(
                'GeneralFlag'     =>$GeneralFlag,
            );
            $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);

            if($GeneralFlag=='SRR'){
                $this->page_data['assmt_list']=$this->assmt->get_assessment_data($AssessmentKey);
                $this->session->set_flashdata('error','Rejected');
                $this->load->view('SelfAssessementDetailView', $this->page_data);
            }

            elseif($GeneralFlag=='SRA'){
                
                $result =$this->billgenerate($AssessmentKey);
                // print_r($result);exit;
                if($result > 0)
                {   
                    //print_r($result);exit; 
                    // Update BillId in 2009_10 table
                    $update_data=array(
                        'BillId' => $result,
                    );
                    $updateBillID = $this->assmt->updateBillID($AssessmentKey,$update_data);
                    
                    if($updateBillID == true){
                        $this->page_data['assmt_list']=$this->assmt->get_assessment_data($AssessmentKey);
                        $this->session->set_flashdata('success','Approved');
                        $this->load->view('SelfAssessementDetailView', $this->page_data);
                    }   
                }
                else{
                    echo "SelfAssessment Detail Insert Unsuccessfull";
                }
            }
            else{
                $this->load->view('SelfAssessementDetailView', $this->page_data);
            }
        }
        else{
            $this->session->set_flashdata('error','Cannot Proceed. Previous Applications Pending');
            $this->load->view('SelfAssessementDetailView', $this->page_data);
        }
    }

    function billgenerate($asmt_key,$g_zone_hid="Central")
    {
        // print_r($asmt_key);exit;
        

        $asmt_keys=$this->assmt->getAssesseBill($asmt_key);
        foreach ($asmt_keys as $asmt_keys => $asmt_key){
                        $g_zone=$asmt_key->Zone;
                        $g_zone_hid=$g_zone;
                        $g_ward=$asmt_key->Ward;
                        $g_finyear='202223';    
                        $g_no_bills=1;

                        date_default_timezone_set('Asia/Kolkata');
                        $date = date('Y-m-d H:i:s');

                        $pdf_counter=$this->assmt->getAssessePdfCount($g_zone,$g_ward,$g_no_bills);
                        $qr_img_name=$asmt_key->AssessmentKey;
                        

                         
                        /*$qr_data="Assessment Key: ".$asmt_key->AssessmentKey."\n".
                               "Bill no: ".$asmt_key->AssessmentKey;*/

                         $qr_data="https://ptax.gmcassam.in:8443/GMCPortal/GetBillDetailsForOnlinePayment/?type=pay&holdingNo=".$asmt_key->HoldingNo."&qrpay=1";
                         
                         // $qr   = $this->generateQrCode($qr_data,$qr_img_name);
                        

                         //set ptax data
                         $UrbanTax1='0.00';

                         $sl_no=sprintf('%05s', $pdf_counter);


                         $bill_no='202223'.substr($g_zone_hid, 0, 1).$g_ward.$sl_no;

                         // $i++;
                         // $pdf_counter++;

                        // $bill_no=$asmt_key->BillNumber;

                         $prev_fin_yr='202122';

                         $arrearAmount=$this->assmt->getArrearAmount($asmt_key->AssessmentKey,$prev_fin_yr);

                        // exit;
                         $billid=$this->assmt->fetch_BillId();
                            if($billid == '')
                            {
                                $billid = 1;
                            }
                            else
                            {
                                $billid=$billid+1;
                            }
                        $totalbillamount= ($asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax)*4+$asmt_key->UrbanTax+$arrearAmount+($arrearAmount*.01)+$asmt_key->PropertyTax;
                        // print_r($totalbillamount);exit;

                        $r_data=array(
                                 'BillId'=>$billid,
                                 'AssessmentKey'=>$asmt_key->AssessmentKey,
                                 'AssessmentKey_Old'=>$asmt_key->AssessmentKey_Old,
                                 'OwnerName'=>$asmt_key->OwnerName,
                                 'AnnualRateableValue'=>$asmt_key->GrossArv,
                                 'FinancialYear'=>$g_finyear,
                                 'Zone'=>$g_zone_hid,
                                 'Zone_Old'=>$asmt_key->Zone_Old,
                                 'PropertyTax'=>$asmt_key->PropertyTax,
                                 'UrbanTax'=>$asmt_key->UrbanTax,

                                 'Q1BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->UrbanTax+$asmt_key->ScavengingTax,
                                 'Q2BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q3BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q4BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,

                                 'BillNumber'=>$bill_no,

                                 'ArrearAmount'=>$arrearAmount,
                                 'TotalPenaltyAmount'=>$arrearAmount*.01,
                                 // 'TotalBillAmount'=>$asmt_key->PropertyTax,
                                 'TotalBillAmount'=>$totalbillamount,
                                 'TotalPenaltyAmount'=>$asmt_key->PropertyTax,
                                 'Q1PayByDate'=>'2022-06-30',
                                 'Q2PayByDate'=>'2022-09-30',
                                 'Q3PayByDate'=>'2022-12-31',
                                 'Q4PayByDate'=>'2023-03-31',
                                 'Q1AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->UrbanTax+$asmt_key->ScavengingTax,
                                 'Q2AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q3AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q4AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'ArrearAmountPaid'=>$arrearAmount,
                                 'TotalAmountPaid'=>$totalbillamount,
                                 'Q1PaidDateTime'=>$date,
                                 'Q2PaidDateTime'=>$date,
                                 'Q3PaidDateTime'=>$date,
                                 'Q4PaidDateTime'=>$date,
                                 'ArrearPaidDateTime'=>$date,
                                 'GeneratedDateTime'=>'NA',
                                 'PaymentStatus'=>'Y'
                              


                             // 'qr'=>$qr['file']
                         );
        // print_r($r_data);exit;
        // 
        }
        $result = $this->assmt->insert_property_tax_yearly_bills($r_data);

         // print_r($result);exit;
         return $result;
    }

    public function submit_objection()
    {
        $require_docs=$_POST['inlineCheckbox'];
        $require_docs = implode(',', $require_docs);

        $data= array(
            'AssessmentKey' =>$_POST['AssessmentKey'],
            'Remarks'       =>$_POST['remarks'],
            'require_docs'  =>$require_docs,
            'CreatedBy'     =>$this->session->logged['id']
        );
        // print_r($data);exit;
        $result = $this->assmt->submit_objection($data);

        $rndno='Raised Query';
        $message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
        // $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
    
        $Mobile =$_POST['number'];

        if($result == true)
        {
            $this->confirmationmessage($Mobile,$message);
            //update general flag to SRO
            $update_data=array(
                'GeneralFlag' => 'OLD_SRO',
            );
            $updateToSRO = $this->assmt->updateToSRO($_POST['AssessmentKey'],$update_data);
            $this->selfAssesmentDetails($_POST['AssessmentKey']);
        }
        // print_r($resul
    }

    public function confirmationmessage($Mobile,$message)
    {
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
}