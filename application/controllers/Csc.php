<?php

use PhpParser\Node\Expr\Print_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Csc extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		
		$this->load->model('Assessement_model','assmt');
		$this->load->model('Search_Holding_no_model','shm');
		$this->load->model('QuickPay_model','qpay');
		$this->load->model('csc_model','cscm');
		$this->load->library('session');
	}

	public function index()	
	{

			$data['title'] ="CSC Home";
			$this->load->view('csc/home',$data);

	}

	public function csclogin($value='')
	{
			if(isset($_SESSION['csc']['user'] )&& !empty($_SESSION['csc']['user'] )){

				redirect('Csc/holding_generate');
			}else{

				//print_r("Expired");exit;
				$state = rand(10000, 99999);
				$_SESSION['connect_state'] = $state;
				// $_SESSION['connect_state'] = $state;
				$auth_parameters = 
					"response_type=code&client_id=" .CLIENT_ID .
					"&redirect_uri=" . REDIRECT_URI .
					"&state=" . $state;
					
				$url = AUTHORIZATION_ENDPOINT . "?" . $auth_parameters;
		     	//print_r($url);exit;
				header('Location: ' . $url);
				die('Redirect');
			}
	}

	public function cscResponse()
	{
		print_r($_POST);exit;
	}

	public function csclogout($value='')
	{
		$data = array('logout' => date('Y-m-d H:i:s'));
		$this->db->where('csc_id',$_SESSION['csc']['user']->csc_id);
		$this->db->where('logout IS NULL');
		$this->db->update('csc_user_logs', $data);
		

		unset($_SESSION['csc']['user']);

		$this->session->sess_destroy();
		//print_r($_SESSION);exit;
		 // session_destroy();
		////$url="https://connect.csc.gov.in/account/logout?redirect_uri=".base_url('Csc')."?Mode=logout";
		//  $url="https://connect.csc.gov.in/account/logout?redirect_uri=".base_url('Csc')."?Mode=logout";
		//$url="https://connect.csc.gov.in/account/logout?redirect_uri=".REDIRECT_URI."?Mode=logout";

		$url="https://connectuat.csccloud.in/account/logout?redirect_uri=".base_url('Csc')."?Mode=logout";

		//https://connect.csc.gov.in/account/logout?redirect_uri=https://test.com/Default.aspx?Mode=logout
		header('Location: ' . $url);
		die('Redirect');
	}

	public function holding_generate($value='')
	{
			if(isset($_SESSION['csc']['user'] ) && !empty($_SESSION['csc']['user'] )){


				//print_r($_SESSION['csc']['user']);

				$curr_year 					= date("Y");
				$data['wef_years'] 			= range($curr_year, 1961);     
				$data['ward'] 				= $this->assmt->new_fetch_ward();
				$data['csc']				= 'CSC';
				$data['csc_user']			= $_SESSION['csc']['user']->csc_id;

				$this->load->view('SelfAssessment',$data);

			}else{
				$this->session->set_flashdata('error', 'Login the CSC portal');
		    	redirect('Csc');
			}
	}

	public function csc_pay_success()
	{

		
		$this->load->view('csc/BridgePGUtil');
		$bconn = new BridgePGUtil ();
		$bridge_message = $bconn->get_bridge_message();
		$data_array = $bconn->decrypt_message($bridge_message);
		// echo '<pre>';
		// print_r($data_array);exit;

		$array['AssessmentKey'] = $data_array['param_1'];
		$array['merchant_id'] = $data_array['merchant_id'];
		$array['merchant_txn'] = $data_array['merchant_txn'];
		$array['csc_txn'] = $data_array['csc_txn'];
		$array['csc_id'] = $data_array['csc_id'];
		$array['product_id'] = $data_array['product_id'];
		$array['txn_amount'] = $data_array['txn_amount'];
		$array['txn_status'] = $data_array['txn_status'];
		$array['merchant_txn_datetime'] = $data_array['merchant_txn_date_time'] . " 00:00:00";
		$array['merchant_txn_status'] = 'S'; //$data_array['txn_status'];
		$array['merchant_receipt_no'] = $data_array['merchant_receipt_no'];
		$array['txn_status_message'] = $data_array['txn_status_message'];
		$array['status_message'] = $data_array['status_message'];


		$csc_txn = $array['csc_txn'];

		$check_data = $this->cscm->check_data($array['AssessmentKey']);

		if($check_data == 0){
			$insertcscdata = $this->cscm->insert_csc_response( "csc_payment_response",$array);
			if($insertcscdata == ''){
				$bconn->set_mid($array['merchant_id'] );
				$bridge_message = $bconn->get_status($array['merchant_txn'], 'N');
				// print_r($bridge_message);exit;

				$response_data= $bridge_message['response_data'];

				$splitdata = explode('|', $response_data);
				
				$merchant_txn = substr($splitdata[1], 13,17);

				$csc_txn=substr($splitdata[3], 8);

				$data=array(
					'csc_txn' => $csc_txn
				);
				
				$update_csc_txn = $this->cscm->update_csc_txn($merchant_txn, $data);
			}
		}
		else{
			$csc_txn = $this->cscm->get_csc_txn_no($array['AssessmentKey']);
		}

		// $csc_txn ='';
				
		date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

		// $assmt_id = $array['product_id'];
		$assmt_id=$data_array['param_1'];
		
		$assmt_info=$this->assmt->get_assessment_data($assmt_id);
        
        $zone_short = substr($assmt_info->Zone, 0,1);
        // print_r($zone_short);exit;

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
        $reference_no = strtoupper('GMC/'.$zone_short.'/'.$assmt_info->UniqueNo);
		
		
		$msg="<label style='color:green;'>Thank you we have received your payment </label>";
		
		$payment =array();
		$payment['AssessmentKey']   =$assmt_id;
		$payment['prn']             =$csc_txn;
		$payment['BillType']        ='CSC';
		$payment['Quarter']         = 4;
		$payment['Status']          =$array['status_message'];
		$payment['BillAmount']      =$array['txn_amount'];
		$payment['AmountPaid']      =$array['txn_amount'];
		$payment['ReceiptNo']      	=$array['merchant_receipt_no'];
		$payment['PaymentMode']     ='Online';
		$payment['ReceivedDateTime']= $date;
		$payment['Zone']= $zone_short;
		$payment['OwnerName']= $assmt_info->OwnerName;
		$payment['Year']= $FinancialYear;
		
		if($csc_txn == '')
		{
			$data['msg']= "Unable to Complete the Transaction";
			$data['merchant_id']=$array['merchant_id'];
			$data['merchant_txn']=$array['merchant_txn'];
			$data['merchant_txn_datetime']=$array['merchant_txn_datetime'];

			$this->load->view('csc/csc_transaction_reversal',$data);
		}
		else{

			$check_bill_payment = $this->assmt->check_bill_payment($assmt_id, $FinancialYear);
				
			if($check_bill_payment == 0 ){
				$lastid =0;

				$lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);

				if($lastid == 0)
				{
					$data['msg']= "Unable to Complete the Transaction";
					$data['merchant_id']=$array['merchant_id'];
					$data['merchant_txn']=$array['merchant_txn'];
					$data['merchant_txn_datetime']=$array['merchant_txn_datetime'];

					$this->load->view('csc/csc_transaction_reversal',$data);
				}
			}
			// $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
			// print_r($lastid);exit;
	
			$couponinfo = $this->assmt->get_coupon_details($assmt_id);
			
			$data['PRN']    =$csc_txn;
			$data['AssessmentKey']    =$assmt_id;
			$data['Status']=$array['status_message'];
			$data['msg']=$msg;
			$data['BillAmount']=$array['txn_amount'];
			$data['reference_no']=$reference_no;
			$data['OwnerName']=$assmt_info->OwnerName;
			$data['Zone']=$assmt_info->Zone;
			$data['FatherName']=$assmt_info->FatherName;
			$data['Year']=$FinancialYear;
			$data['YearOfConstruction']=$assmt_info->YearOfConstruction;
			$data['couponinfo']=$couponinfo;
	
			$data['merchant_id']=$array['merchant_id'];
			$data['merchant_txn']=$array['merchant_txn'];
			$data['merchant_txn_datetime']=$array['merchant_txn_datetime'];
	
			$this->load->view('csc/csc_pay_success',$data);
		}
	}
	
	public function csc_pay_cancel()
	{
		$this->load->view('csc/BridgePGUtil');
		$bconn = new BridgePGUtil ();
		$bridge_message = $bconn->get_bridge_message();
		$data_array = $bconn->decrypt_message($bridge_message);
		// echo '<pre>';
		// print_r($data_array);exit;

		$array['merchant_id'] = $data_array['merchant_id'];
		$array['merchant_txn'] = $data_array['merchant_txn'];
		$array['csc_id'] = $data_array['csc_id'];
		$array['txn_status'] = $data_array['txn_status'];
		// $array['merchant_txn_status'] = 'S';
		$array['txn_status_message'] = $data_array['txn_status_message'];
		$array['error_code'] = $data_array['error_code'];
		$array['error_message'] = $data_array['error_message'];

		$insertcscdata = $this->assmt->insert_csc_response( "csc_payment_response",$array);
		
		$msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";
		
		$data['merchant_id']=$array['merchant_id'];
		$data['merchant_txn']=$array['merchant_txn'];
		$data['merchant_txn_datetime']=$array['merchant_txn_datetime'];
		// $data['merchant_id']=$array['merchant_id'];
		$data['msg']=$msg;
		$data['Status']='Payment Cancel';
		
		$this->load->view('csc/csc_pay_failed',$data);
	}
	
	public function transaction_reversal()
	{
		// print_r($_POST);exit;
		
		
		$merchant_txn=$_POST['merchant_txn'];
		$merchant_txn_datetime=$_POST['merchant_txn_datetime'];
		
		$this->load->view('csc/BridgePGUtil');
		$bconn = new BridgePGUtil ();
		
		$bconn->set_mid($_POST['merchant_id']);

		$bridge_message = $bconn->transaction_reversal($merchant_txn,$merchant_txn_datetime);

		// print_r($bridge_message);
		
		$response_data= $bridge_message['response_data'];
		$splitdata = explode('|', $response_data);
		
		$data=array(
			'response_code' 		=>$bridge_message['response_code'],
			'response_status' 		=>$bridge_message['response_status'],
			'response_data' 		=>$bridge_message['response_data'],

			'merchant_txn' 			=>substr($splitdata[1], 13),
			'reversal_reference'	=>substr($splitdata[2], 19),
			'txn_status' 			=>substr($splitdata[3], 11),
			'reversal_response' 	=>substr($splitdata[4], 18),

			'response_message' 		=>$bridge_message['response_message'],
			'response_server' 		=>$bridge_message['response_server'],
			'response_date' 		=>$bridge_message['response_date'],
			
		);

		if($bridge_message['response_code'] == 910)
		{
			$insertcscdata = $this->cscm->insert_csc_reversal( "csc_reversal",$data);
	
			$data['msg'] = $bridge_message['response_message'];
	
			$this->load->view('csc/reversal_done_return_csc_home',$data);
		}
		else{
			$data['msg'] = $bridge_message['response_message'];
	
			$this->load->view('csc/reversal_done_return_csc_home',$data);
		}

	}

	public function nameSearch($value='')
	{
			if(isset($_SESSION['csc']['user'] )&& !empty($_SESSION['csc']['user'] )){

				redirect('Csc/searchByName');
			}else{

				//print_r("Expired");exit;
				$state = rand(10000, 99999);
				$_SESSION['connect_state'] = $state;
				// $_SESSION['connect_state'] = $state;
				$auth_parameters = 
					"response_type=code&client_id=" .CLIENT_ID .
					"&redirect_uri=" . REDIRECT_URI .
					"&state=" . $state;
					
				$url = AUTHORIZATION_ENDPOINT . "?" . $auth_parameters;
		     	//print_r($url);exit;
				header('Location: ' . $url);
				die('Redirect');
			}
	}

	public function searchByName()
	{
		if(isset($_SESSION['csc']['user'] )&& !empty($_SESSION['csc']['user'] )){
        	$this->load->view('csc/holding_Search_by_name');
		}else{

			//print_r("Expired");exit;
			$state = rand(10000, 99999);
			$_SESSION['connect_state'] = $state;
			// $_SESSION['connect_state'] = $state;
			$auth_parameters = 
				"response_type=code&client_id=" .CLIENT_ID .
				"&redirect_uri=" . REDIRECT_URI .
				"&state=" . $state;
				
			$url = AUTHORIZATION_ENDPOINT . "?" . $auth_parameters;
			//print_r($url);exit;
			header('Location: ' . $url);
			die('Redirect');
		}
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

                $this->load->view('csc/Holding_Name_search_view', $data);
            }
            else{
                $this->session->set_flashdata('error','Input Name Then Click on Check');
                redirect('Csc/searchByName');
            }
        }
}