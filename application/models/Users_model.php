<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_model extends MY_Model {
	

	public $table = 'gmc_user_login_accounts';

	public function attempt($data)
	{

		
		/*$this->db->where('UserId', $data['username']);
		// $this->db->or_where('email', $data['username']);

		$query = $this->db->get($this->table);*/

		$u_id=$data['username'];
		$sql = "SELECT t1.*,t1.`Password`,DECODE(t1.`Password`,'gmcportal') as u_pass FROM `gmc_user_login_accounts` t1 WHERE t1.`UserId`='$u_id'";
		$query = $this->db->query($sql);

		//$result = $query->row();
		//return $result; 

		// validate user
		if(!empty($query) && $query->num_rows() > 0){

			// checks the password
			if($query->row()->u_pass == $data['password']){

				//print_r($query->row()->AccessibilityStatus);exit;

				if ($query->row()->AccessibilityStatus==='Y')
					return 'valid'; // if valid password and username and allowed
				else
					return 'not_allowed';

			}
			else
				return 'invalid_password'; // if invalid password

		}

		return false;

	}

	public function login($row, $remember = false)
	{

		$remember=false;

		
		$time = time();

		// encypting userid and password with current time $time
		$login_token = sha1($row->LoginId.$row->password.$time);


		if($remember===false){
			$array = [
				'login' => true,
				// saving encrypted userid and password as token in session
				'login_token' => $login_token,
				'logged' => [
					'id' => $row->LoginId,
					'role' => $row->RoleId,
					'username' => $row->UserId,
					'time' => $time,
				]
			];
			$this->session->set_userdata( $array );

			//print_r("expression".$array['logged']['time']);exit;
		}

		else{

			$data = [
				'id' => $row->LoginId,
				'time' => time(),
			];
			$expiry = strtotime('+7 days');

			set_cookie( 'login', true, $expiry );
			set_cookie( 'logged', json_encode($data), $expiry );
			set_cookie( 'login_token', $login_token, $expiry );

		}

		//setUserlang('es');


		/*$this->update($row->LoginId, [
			'last_login' => date('Y-m-d H:m:i')
		]);*/



		//$this->activity_model->add($row->name.' ('.$row->username.') Logged in', $row->id);

	}

	public function logout()
	{
		// Deleting Sessions
		$this->session->unset_userdata('login');
		$this->session->unset_userdata('logged');
		// Deleting Cookie
		delete_cookie('login');
		delete_cookie('logged');
		delete_cookie('login_token');
	}
	

	public function resetPassword($data)
	{

		$this->db->where('username', $data['username']);
		$this->db->or_where('email', $data['username']);

		$user = $this->db->get_where($this->table)->row();

		if(!empty($user)){ }else{
			return 'invalid';
		}

		$reset_token	=	password_hash((time().$user->id), PASSWORD_BCRYPT);

		$this->db->where('id', $user->id);
		$this->db->update($this->table, compact('reset_token'));

		$this->email->from(setting('company_email'), setting('company_name') );
		$this->email->to($user->email);

		$this->email->subject('Reset Your Account Password | ' . setting('company_name') );

		$reset_link = url('login/new_password?token='.$reset_token);

		$data = getEmailShortCodes();
		$data['user_id'] = $user->id;
		$data['user_name'] = $user->name;
		$data['user_email'] = $user->email;
		$data['user_username'] = $user->username;
		$data['reset_link'] = $reset_link;

		$html = $this->parser->parse('templates/email/reset', $data, true);

		$this->email->message( $html );

		$this->email->send();

		return $user->email;

	}

	public function getUserById($id) {
			$this->db->select('*');
			$this->db->from('gmc_user_login_accounts');
			$this->db->where('LoginId',$id);       
			$query = $this->db->get();			
			$result = $query->row();        
			return $result;
	}

	public function appendToSelectStr() {
			return NULL;
	}

	public function fromTableStr() {
		return 'users';
	}

	public function joinArray(){
		return NULL;
	}

	public function whereClauseArray(){
		return NULL;
	}
	public function get_mobileno($username)
	{
		$this->db->select('t2.mobile_no');
        $this->db->from('gmc_user_login_accounts t1');
        $this->db->join('user_zone t2', 't1.LoginId = t2.user_id');
        $this->db->where('UserId', $username);

        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();
	}
	public function get_role_by_userID($username)
	{
		$this->db->select('t1.RoleId');
        $this->db->from('gmc_user_login_accounts t1');
        $this->db->where('UserId', $username);

        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row()->RoleId;
	}


}

/* End of file Users_model.php */
/* Location: ./application/models/Users_model.php */