<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LrAssesment extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('LRAssessment_model','assmt');
        $this->load->library('session');
    }

    public function index()
    {   
         // print_r("expression asas".$this->session->logged['role']);exit;
         
         if($this->session->logged['role']==5 || $this->session->logged['role']==8){

             $result=$this->assmt->getLrAssesmentList();
         }
         elseif ($this->session->logged['role']==1) {
             $result=$this->assmt->getLrAssesmentList();
         }
        // print_r($result);exit;
         $this->page_data['assmt_list']=$result;
         $this->load->view('LrAssessementList', $this->page_data);
    }
    
   


      public function lrAssesmentDetails($asmt_key="")
    {

        $assmt_info=$this->assmt->get_assessment_data($asmt_key);



       // $a = $this->assmt->fetch_doc($assmt_info->AssessmentKey);

        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
      /*  $this->page_data['Zone']=$this->assmt->zone_view($assmt_info->Zone);
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);*/
      //  $this->page_data['document']=$a;

        // $this->load->view('SelfAssessementDetailView', $assmt_info);
        $this->load->view('LrAssessementDetailView', $this->page_data);
        
        
    }


   

}

/* End of file Starter.php */
/* Location: ./application/controllers/Starter.php */