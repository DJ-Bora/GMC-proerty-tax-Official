<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class OperatorQuerryList extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('OperatorQuerryList_model','oqlm');
        $this->load->library('session');
    }

    public function index()
    {
        if($this->session->logged['role']==8){

            
            //get zone of user
            $zone_data=$this->oqlm->get_user_zone($this->session->logged['id']);
            // print_r($zone_data);exit;
            $result=$this->oqlm->selfAssesmentListZonewise($zone_data->Name);
        }
        elseif ($this->session->logged['role'] == 1) {
            $result=$this->oqlm->selfAssesmentList();
        }

        foreach ($result as $resultkey) {
            
            $refer[]='GMC/'.substr($resultkey->Zone, 0,1).'Z/'.$resultkey->UniqueNo;
        }
        
        
        $this->page_data['assmt_list']=$result;
        $this->page_data['ref']=$refer;        


        $this->load->view('selfAssesmentQuerryList', $this->page_data);
    }

    public function selfAssesmentDetails($asmt_key="")
    {
        
        $assmt_info=$this->oqlm->get_assessment_data($asmt_key);
        $fetch_document = $this->oqlm->fetch_doc($asmt_key);
        $if_query = $this->oqlm->check_if_query_raised($asmt_key);
        // print_r($if_query);exit;
        $fetch_reupload_document_count = $this->oqlm->fetch_reupload_doc_count($assmt_info->AssessmentKey);
        // if($fetch_reupload_document_count > 0){
            $fetch_reupload_document = $this->oqlm->fetch_reupload_doc($assmt_info->AssessmentKey);
        // }      
       
        
    //    print_r($fetch_reupload_document);exit;

        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->oqlm->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->oqlm->road_name_view($assmt_info->RoadName);
        
        $this->page_data['BuildingType']=$this->oqlm->building_type_view($assmt_info->BuildingType);
        $this->page_data['BuildingUsage']=$this->oqlm->building_usage_view($assmt_info->BuildingUsage);
        $this->page_data['document']=$fetch_document;
        $this->page_data['if_query']=$if_query;
        $this->page_data['reupload_count']=$fetch_reupload_document_count;
        $this->page_data['reuploads']=$fetch_reupload_document;
        
        // print_r($this->page_data['reuploads']);exit;
        $this->load->view('SelfAssessementQuerryDetailView', $this->page_data);
        
        
    }
}