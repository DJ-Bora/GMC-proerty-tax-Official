<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public $data;

	public function __construct()
	{
		parent::__construct();

		date_default_timezone_set( setting('timezone') );

		if( !empty($this->db->username) && !empty($this->db->hostname) && !empty($this->db->database) ){ }else{
			die('Database is not configured');
		}

		if(is_logged()){
			redirect('dashboard','refresh');
		}

		$this->data = [
			'assets' => assets_url(),
			'body_classes'	=> setting('login_theme') == '1' ? 'login-page login-background' : 'login-page-side login-background'
		];

	}

	public function index()
	{
		$this->load->view('account/login', $this->data, FALSE);
	}

	public function Inhouse()
	{
		$this->load->view('account/loginIndex', $this->data, false);
	}

	public function get_otp()
	{
		$username = $this->input->post('username');
	    $password = $this->input->post('password');

		
		$attempt = $this->users_model->attempt( compact('username', 'password') );

		if($attempt=='valid'){
			$user_info = $this->users_model->get_mobileno($username);
			
			$role= $this->users_model->get_role_by_userID($username);
			// print_r($role);exit;
				//OTP send to number Directly
				date_default_timezone_set('Asia/Kolkata');
				$date = date('Y-m-d H:i:s');
				
				$Mobile = $user_info->mobile_no;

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
				$response['status'] = true;
				$response['role'] = $role;

				// print_r($response);exit;

				echo json_encode($response);
			}
			else{
			$response['status'] = false;
			$response['message'] = 'User Id / Password not Match';
			// print_r($response);exit;

			echo json_encode($response);
			}
	}
	public function verify_otp()
        {   
            $this->form_validation->set_error_delimiters('<div class="error" style="color:red">', '</div>');

            $otp = $this->input->post('otp');
            $org_otp = $this->session->userdata('otp');

            if($otp==$org_otp)
            { 
                $response['status'] = true;
                $response['data'] = 'user_validate';
                $response['message'] = ""; 
 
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

	public function authResponseConsumer()
	{
		print_r('RECEIVED');
		echo('<br><br>');
		print_r($_POST); exit;
	}

	public function check()
	{


        $this->load->library('form_validation');

        $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[5]|xss_clean|callback_validate_username');
        $this->form_validation->set_rules('password', 'Password', 'required');

        $is_recaptcha_enabled = (setting('google_recaptcha_enabled') == '1');

        if($is_recaptcha_enabled)
        	$this->form_validation->set_rules('g-recaptcha-response', 'Google Recaptcha', 'callback_validate_recaptcha');

        if ($this->form_validation->run() == FALSE)
        {
            $this->Inhouse();
            return;
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // $username = post('username');
        // $password = post('password');

        $attempt = $this->users_model->attempt( compact('username', 'password') );

        

        if( $attempt=='valid' ){

        	// If Allowed, then retreive user row and login the user
			$user = $this->db->where( 'UserId', $username )->get( $this->users_model->table )->row();
        	$this->users_model->login( $user, post('remember_me') );

			$response['status'] = true;
			
			echo json_encode($response);

        }elseif( $attempt=='invalid_password' ){

        	// Show Message if invalid password

            $this->data['message'] = 'Invalid Password';
            $this->data['message_type'] = 'danger';
			
            $this->Inhouse();
            return;
        }elseif( $attempt=='not_allowed' ){

        	// Show Message if invalid password

            $this->data['message'] = 'You are not allowed to Login ! Contact Admin';
            $this->data['message_type'] = 'danger';

            $this->Inhouse();
            return;
        }else{
        	
        	// if invalid value or false returned by $attempt
            
           // $this->data['message'] = 'Something Went Wrong !';
            $this->data['message'] = ' Password or OTP is wrong. Please try again !';
            $this->data['message_type'] = 'danger';

            $this->Inhouse();
            return;

        }

        redirect('/','refresh');

	}

	public function validate_recaptcha($recaptchaResponse)
	{
		
		$userIp=$this->input->ip_address();
        $secret = setting('google_recaptcha_secretkey');

        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$recaptchaResponse."&remoteip=".$userIp;
 
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        $output = curl_exec($ch); 
        curl_close($ch);      
         
        $status= json_decode($output, true);
 
        if ($status['success']) {
			return true;
		}else{
			$this->form_validation->set_message('validate_recaptcha', 'Google Recaptcha not valid !');  
			return false;
		}
	}

	public function validate_username($username)
	{
		$table = $this->users_model->table;
		$this->db->where('UserId', $username);
		// $this->db->or_where('email', $username);

		$exists = $this->db->get($table)->num_rows();

		if($exists > 0){
			return true;
		}else{
			$this->form_validation->set_message('validate_username', 'Invalid Username/Email');  
			return false;
		}
	}

	public function forget()
	{
		$this->load->view('account/forget', $this->data, FALSE);
	}

	public function reset_password()
	{
		
		postAllowed();

		$this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[5]|xss_clean|callback_validate_username');

		if($this->form_validation->run() == FALSE){
			$this->forget();
			return;
		}

		$reset = $this->users_model->resetPassword( [ 'username' => post('username') ] );

		$this->data['message']	=	'Reset Link Sent to <a href="#">'.obfuscate_email($reset).'</a> ! Please check your email';
		$this->data['message_type']	=	'info';

		if($reset==='invalid'){
			$this->data['message']	=	'Invalid Email/Username';
			$this->data['message_type']	=	'danger';
		}

		$this->forget();

	}

	public function new_password()
	{
		$reset_token = !empty(get('token')) ? get('token') : false;

		$user = $this->users_model->getByWhere(['reset_token' => $reset_token]);

		if(!$reset_token || !$user || empty($user)){
			echo 'Invalid Request';
			redirect('login/forget', 'refresh'); return;
		}

		$user = $user[0];

		$this->data['user']	=	$user;

		$this->load->view('account/reset_password', $this->data, FALSE);

	}

	public function set_new_password()
	{

		postAllowed();

		$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
		$this->form_validation->set_rules('password_confirm', 'Password Confirm', 'required|matches[password]');

		if($this->form_validation->run() == FALSE){
			$this->data['user']	=	$this->users_model->getByWhere(['reset_token' => post('token')])[0];
			$this->load->view('account/reset_password', $this->data, FALSE);
			return;
		}

		$reset_token = post('token');

		$user	=	$this->users_model->getByWhere(compact('reset_token'))[0];

		$this->users_model->update($user->id, [
			'password'	=>	hash( "sha256", post('password') ),
			'reset_token'	=>	'',
		]);

		$this->session->set_flashdata('message', 'New Password has been Updated, You can login now');
		$this->session->set_flashdata('message_type', 'success');
		redirect('login', 'refresh');

	}
	public function userOnlinePayment()
	{
		$this->load->view('userOnlinePayment', $this->page_data);
	}
	public function pp()
	{
	 	$this->load->view('privacy');
	}
	public function cp()
	{
	 	$this->load->view('refund');
	}
	public function lp()
	{
	 	$this->load->view('listofproducts');
	}
	public function UserRegistration()
	{
		$this->load->model('Assessement_model','assmt');

		

		$data['zone'] = $this->assmt->fetch_zone();
        $this->page_data['zone']=$data['zone'];

		$this->load->view('userregistration', $this->page_data);
	}
}

/* End of file Login.php */
/* Location: ./application/controllers/Admin/Login.php */