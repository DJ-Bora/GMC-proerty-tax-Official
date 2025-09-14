<?php if(!defined('BASEPATH')) exit('No direct script access allowed');


class WardApiController extends CI_Controller
{
    //constructor of Assessment (Assessment Model)...
    function __construct()
    {

        parent::__construct();
       
        $this->load->model('WardApiModel','api');       

    }

    public function get_ward_record()
    {

       $req_data=$this->input->get();

       $ward=$req_data['ward'];

       $appRecords = $this->api->wardDetails($ward);

       echo json_encode(['status'=>true,'data'=>$appRecords]);        
            
    }

     public function get_all_ward_record()
    {

       $req_data=$this->input->get();

       $ward=$req_data['ward'];

       $appRecords = $this->api->allWardDetails($ward);

       echo json_encode(['status'=>true,'data'=>$appRecords]);        
            
    }

}
