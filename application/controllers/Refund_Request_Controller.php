<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Refund_Request_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Refund Request';
		$this->load->model('Refund_Request_model','rrm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('refund/refund_Index', $this->page_data);
	
    }
	public function Refund_Request()
	{
        // print_r($_FILES);exit;

		if(!empty( $_FILES['transactionproof']["name"] )) {
            $ext = pathinfo($_FILES['transactionproof']["name"], PATHINFO_EXTENSION);
            $enclosure = strtotime(date('d-m-y')).rand(1000,9999).'.'.$ext;
            move_uploaded_file($_FILES['transactionproof']["tmp_name"],"data/refund/".$enclosure);

            $txn_proof =$enclosure;
        }

		// print_r($txn_proof);exit;
		
		$data = array(
			'name'				=>$_POST['name'],
			'email'				=>$_POST['email'],
			'mobile_no'			=>$_POST['number'],
			'payment_mode'		=>$_POST['paymentmode'],
			'txn_date'			=>$_POST['transactionDate'],
			'amount'			=>$_POST['amount'],
			'txn_referece_no'	=>$_POST['referenceNumber'],
			'nature_of_query'	=>$_POST['natureOfComplaint'],
			'message'			=>$_POST['description'],
			'txn_proof'			=>$txn_proof
		);

		$new_data['refno'] = $_POST['referenceNumber'];
		// print_r($refno);exit;

		$exist_or_not = $this->rrm->exist_or_not($_POST['referenceNumber']);
		// print_r($exist_or_not);exit;
		if($exist_or_not == 0)
		{
			$refund_request = $this->rrm->insert_refund_request($data);
		}
		$this->load->view('refund/refund_submit',$new_data);

		// print_r($refund_request);exit;
	}

	public function accounts()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->refund_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/refund_request_view', $this->page_data);
	}
	
	public function refund_request_details($txn_referece_no)
	{
		$refund_data=$this->rrm->get_refund_data($txn_referece_no);
		// print_r($refund_data);exit;

		$this->page_data['refund_data']=$refund_data;
		$this->page_data['doc']=$refund_data->txn_proof;
		$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);
		

		$this->load->view('refund/refund_request_detail_view', $this->page_data);
	}

	public function refund_request_verify()
	{
		// print_r($_POST);exit;
		
		if($_POST['verify_stat']=='Approve'){            
			
			$status=1; //(Approved)

			//sms send
			$rndno='Approved';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Approved. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
			
        }
        elseif($_POST['verify_stat']=='Reject'){
			
			$status=2; //(Rejected)
			
			//sms send
			$rndno='Rejected';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        } 
  
		//  SMS Send

		// $Mobile=$_POST['number'];



		// // $this->session->set_userdata('otp',$rndno);

		// $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

		// $ch = curl_init($url); // init the curl with jawalb API url
		// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
		// curl_setopt($ch, CURLOPT_HEADER, 0);
		// $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
		// // echo $response;exit;
		// /* Print error if any */
		// if(curl_errno($ch))
		// {
		// 	echo 'error:' . curl_error($ch);
		// 		$response['status'] = false;
		// 		$response['data'] = null;
		// 		$response['message'] = curl_error($ch);

		// 		echo json_encode($response);
		// }else{
		// 	$sms_details = array(
		// 	'mobile_no' =>  $Mobile,
		// 	'sms_count' =>  1,
		// 	'message'   =>  urldecode($message),
		// 	'sent_on'   =>  $date);
		// 	$this->db->insert('sms_history',$sms_details);
		// }

		//  SMS Send

		$update_data=array(
			'status'     		=>$status,
			'acc_dept_remark'   =>$_POST['remark_submit'],
		);

		$update_result=$this->rrm->update_refund_data($update_data,$_POST['txn_ref_no']);

		$refund_data=$this->rrm->get_refund_data($_POST['txn_ref_no']);

		if($status=='2'){
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->session->set_flashdata('error','Rejected');
			$this->load->view('refund/refund_request_detail_view', $this->page_data);
		}

		elseif($status=='1'){
			
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->session->set_flashdata('success','Approved');
			$this->load->view('refund/refund_request_detail_view', $this->page_data);
		}   
			
		else{
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->load->view('refund/refund_request_detail_view', $this->page_data);
		}
	}
	
	public function CheckStatus()
	{
		$this->load->view('refund/refund_status_check', $this->page_data);
	}
	
	public function get_otp_by_txn_ref_no()
    {
		// print_r($this->input->post('assess_id'));exit;
        $txn_ref_no = $this->input->post('txn_ref_no');
        
        $get_mobile_no = $this->rrm->get_mobile_no($txn_ref_no);
		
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
			$Mobile = $get_mobile_no->mobile_no;
			$response['status'] = true;
			$response['message'] = "OTP sent successfully to your mobile number";
			$response['refund_status'] = $get_mobile_no->status;
			
			echo json_encode($response);
        }
		// print_r($Mobile);exit;
        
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
			
	public function status()
	{
		// print_r($_POST);exit;	

		$data['ref_no'] = $_POST['txn_ref_no'];
		$data['status'] = $_POST['status'];
		
		$this->load->view('refund/status', $data);
	}

	public function list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->frwd_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/refund_request_view', $this->page_data);
	}
	
	public function approve_list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->app_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/refund_request_view', $this->page_data);
	}
	
	public function rejected_list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->reject_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/refund_request_view', $this->page_data);
	}

	public function jc_list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->jc_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/jc_refund_request_view', $this->page_data);
	}

	public function jc_refund_request_details($txn_referece_no)
	{
		// print_r($txn_referece_no);exit;
		$refund_data=$this->rrm->get_refund_data($txn_referece_no);

		$this->page_data['refund_data']=$refund_data;
		$this->page_data['doc']=$refund_data->txn_proof;
		$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);
		

		$this->load->view('refund/jc_refund_request_detail_view', $this->page_data);
	}

	public function jc_approve_list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->app_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/jc_refund_request_view', $this->page_data);
	}
	
	public function jc_rejected_list()
	{
		// print_r($_POST);exit;
		$result=$this->rrm->reject_request_list();
		// echo '<pre>';
		// print_r($result);exit;

		$this->page_data['refund_list']=$result;

        $this->load->view('refund/jc_refund_request_view', $this->page_data);
	}

	public function jc_refund_request_verify()
	{
		// print_r($_POST);exit;
		
		if($_POST['verify_stat']=='Approve'){            
			
			$status=3; //(Approved)

			//sms send
			$rndno='Approved';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Approved. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
			
        }
        elseif($_POST['verify_stat']=='Reject'){
			
			$status=2; //(Rejected)
			
			//sms send
			$rndno='Rejected';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        } 
  
		//  SMS Send

		// $Mobile=$_POST['number'];



		// // $this->session->set_userdata('otp',$rndno);

		// $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

		// $ch = curl_init($url); // init the curl with jawalb API url
		// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
		// curl_setopt($ch, CURLOPT_HEADER, 0);
		// $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
		// // echo $response;exit;
		// /* Print error if any */
		// if(curl_errno($ch))
		// {
		// 	echo 'error:' . curl_error($ch);
		// 		$response['status'] = false;
		// 		$response['data'] = null;
		// 		$response['message'] = curl_error($ch);

		// 		echo json_encode($response);
		// }else{
		// 	$sms_details = array(
		// 	'mobile_no' =>  $Mobile,
		// 	'sms_count' =>  1,
		// 	'message'   =>  urldecode($message),
		// 	'sent_on'   =>  $date);
		// 	$this->db->insert('sms_history',$sms_details);
		// }

		//  SMS Send

		$update_data=array(
			'status'     		=>$status,
			'jc_remark'   		=>$_POST['remark_submit'],
		);

		$update_result=$this->rrm->update_refund_data($update_data,$_POST['txn_ref_no']);

		$refund_data=$this->rrm->get_refund_data($_POST['txn_ref_no']);

		if($status=='2'){
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->session->set_flashdata('error','Rejected');
			$this->load->view('refund/jc_refund_request_detail_view', $this->page_data);
		}

		elseif($status=='3'){
			
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->session->set_flashdata('success','Approved');
			$this->load->view('refund/jc_refund_request_detail_view', $this->page_data);
		}   
			
		else{
			$this->page_data['refund_data']=$refund_data;
			$this->page_data['doc']=$refund_data->txn_proof;
			$this->page_data['doc_extn']=explode('.', $refund_data->txn_proof);

			$this->load->view('refund/jc_refund_request_detail_view', $this->page_data);
		}
	}
	
}