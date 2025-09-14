<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');


class s2s_response_get extends CI_Controller
{
	//constructor of Assessment (Assessment Model)...
	function __construct()
	{

		parent::__construct();

		
		$this->load->model('api_model/s2s_response_model','s2sm');		

	}
    
    public function get_response()
	{

        $get_response = $this->s2sm->get_s2s_data();

        foreach ($get_response as $data)
        {
            echo '<pre>';
            print_r($data);
        }
        exit;
	}
    public function update_get_data()
    {
        print_r($_POST);
        $txn_no = $_POST['txn_no'];
        $txtAdditionalInfo1 = $_POST['txtAdditionalInfo1'];


        $data= array(
            'payment_tnx_id'    =>$_POST['payment_tnx_id'],
            'auth_status'       =>$_POST['auth_status'],
            'status'            =>$_POST['status']
        );
        
        $update_response = $this->s2sm->update_response($data,$txn_no,$txtAdditionalInfo1);
    }
   
}
