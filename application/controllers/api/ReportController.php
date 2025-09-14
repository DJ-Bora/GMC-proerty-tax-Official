<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

header('Access-Control-Allow-Origin: *');


class ReportController extends CI_Controller
{
	//constructor of Assessment (Assessment Model)...
	function __construct()
	{

		parent::__construct();

		
		$this->load->model('api_model/Report_model','rm');		

	}
    
    public function get_report()
	{
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d');

        $selfassessment_report=$this->rm->get_selfassessment_report($date);
        // print_r($selfassessment_report);exit;
        
        $operator_assessment_report=$this->rm->get_operator_assessment_report($date);
        
        // print_r($operator_assessment_report);exit;
        $self_assessment=0;
        $operator_assessment=0;
        $status=false;
        
        if($selfassessment_report >0)
        {          
            $self_assessment =$selfassessment_report; 
            $status=true;        
        }

        if($operator_assessment_report >0)
        {          
            $operator_assessment =$operator_assessment_report;  
            $status=true;       
        }

        
        
        echo json_encode(['status'=>$status,'self_assessment'=>$self_assessment,'operator_assessment'=>$operator_assessment]);
	}
   
}
