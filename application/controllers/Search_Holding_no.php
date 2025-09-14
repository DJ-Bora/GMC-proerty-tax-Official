<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Search_Holding_no extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Search_Holding_no_model','shm');
        $this->load->library('session');
    }


    public function index()
    {   
        $this->load->view('search_holding_no');
    }

    public function old_holding()
    {   
        $this->load->view('Search_old_holding_no');
    }
    
    public function get_otp()
        {
            $mobile_no = $this->input->post('mobile_no');

            $check_no = $this->shm->check_no($mobile_no);
            
            $assmt_details =  $this->shm->get_assessment_details($check_no->AssesseId);
            // print_r($assmt_details);exit;

            if($assmt_details->GeneralFlag != "SELF" && $assmt_details->GeneralFlag != "SRO" && $assmt_details->GeneralFlag != "SRR")
            {
                if($check_no == '')
                {
                    $response['status'] = false;
                    $response['message'] = "No Data Found Please Check Your Mobile No";
                    
                    echo json_encode($response);
                }
                else{
                    $Mobile = $mobile_no;
                    $response['status'] = true;
                    $response['message'] = "OTP sent successfully to your mobile number";

                    echo json_encode($response);
                }
            }
            else{
                $response['status'] = 'other';
                $response['message'] = "Your application is currently being processed. Please check your status on the home page under Check Application Status";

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


            $check_no = $this->shm->check_no($mobile);

            $assmt_details =  $this->shm->get_assessment_details($check_no->AssesseId);

            $otp = $this->input->post('otp');
            $org_otp = $this->session->userdata('otp');

            if($otp==$org_otp)
            { 
                $response['status'] = true;
                $response['data'] = 'Self_assesment';
                $response['message'] = "";
                $response['holdingno'] = $assmt_details->HoldingNo;
                $response['ass_key'] = $assmt_details->AssessmentKey;

                $response['OwnerName'] = $assmt_details->OwnerName;
                $response['FatherName'] = $check_no->FatherName;
                $response['PresentAddress'] = $check_no->PresentAddress;
                $response['MobileNo'] = $check_no->MobileNo1;
                
                echo json_encode($response);
            //  // redirect('apply');
                // echo json_encode($count);
            }
            else
            { //echo '$org_otp';exit;
                $response['status'] = false;
                $response['message'] = "<label style='color:red'>Wrong OTP</b></label>";
                echo json_encode($response);
            }
            // echo json_encode($org_otp);
        }
        
        
        public function name_check()
        {
            if(!empty($_POST['name_search'])){
                $check_name = $this->shm->check_name($_POST['name_search']); //assessment table
                $check_mutation_name = $this->shm->check_mutation_name($_POST['name_search']); //Mutation table
                // print_r($check_name);exit;
                if($check_name == false && $check_mutation_name == false)
                {
                    $data['msg']='No Record Found';
                }
                $data['assmt_list']=$check_name;
                $data['mutation_list']=$check_mutation_name;
                
                // print_r($data['mutation_list']);exit;

                $this->load->view('Holding_Name_search_view', $data);
            }
            else{
                $this->session->set_flashdata('error','Input Name Then Click on Check');
                redirect('Search_Holding_no/operator_Search_by_name');
            }
        }
        
        
        public function holding_search()
        {
            if(!empty($_POST['holding_search'])){

                $result=$this->shm->check_holdingno($_POST['holding_search']);
                // print_r($result);exit;

                // print_r($assessment_address);exit;
                
                
                if($result == '')
                {
                    $mutationresult=$this->shm->check_mutation_holdingno($_POST['holding_search']);
                    $assessment_address =$this->shm->get_address_by_assess_id($mutationresult->AssesseId);
                }
                else{
                    $assessment_address =$this->shm->get_address_by_assess_id($result->AssesseId);
                }


                if($result == false && $mutationresult == false)
                {
                        $data['msg']='No Record Found';    
                }

                $data['assmt_list']=$result;
                $data['assess_list']=$assessment_address;

                $data['mutation_list']=$mutationresult;
                // print_r($data['assess_list']);exit;

                $this->load->view('Holding_search_view', $data);
            }
            else{
                $this->session->set_flashdata('error','Input Holding No Then Click on Check');
                redirect('Search_Holding_no');
            }
        }
        public function old_holding_search()
        {
            // print_r($_POST['old_holding_search']);exit;
            if(!empty($_POST['old_holding_search'])){
                

                $old_data_result=$this->shm->check_old_holdingno($_POST['old_holding_search']);
                
                $old_mutationresult=$this->shm->check_old_mutation_holdingno($_POST['old_holding_search']);

                if($old_data_result == false && $old_mutationresult == false){
                    $data['msg']='No Record Found';    
                }

                $data['old_assmt_list']=$old_data_result;
                $data['old_mutation_list']=$old_mutationresult;
                // print_r($data['assmt_list']);exit;

                $this->load->view('Old_Holding_search_view', $data);
            }
            else{
                $this->session->set_flashdata('error','Input Holding No Then Click on Check');
                redirect('Search_Holding_no/old_holding');
            }
        }

        function operator_Search_by_name()
        {
            $this->load->view('operator_holding_Search_by_name');
        }
        
}