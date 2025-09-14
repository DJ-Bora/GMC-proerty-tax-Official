<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');


class s2s_response_send extends CI_Controller
{
	//constructor of Assessment (Assessment Model)...
	function __construct()
	{

		parent::__construct();

		
		$this->load->model('api_model/s2s_response_send_model','s2sm');		

	}
    
    public function send_response()
	{

        print($_POST);exit;

        $txn_no =$_POST['tnx_no'];
        $txtAdditionalInfo1 =$_POST['txtAdditionalInfo1'];
        $send_response = $this->s2sm->send_s2s_data($txn_no,$txtAdditionalInfo1);

        foreach ($send_response as $data)
        {
            echo '<pre>';
            print_r($data);
        }
        exit;


	}
   
}
