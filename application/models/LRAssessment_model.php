<?php

class LRAssessment_model extends CI_Model 
{

    function insert_lr_assessment_data($master_data)
    {

        $this->db->insert('lr_master',$master_data);
        $master_id = $this->db->insert_id();
        return $master_id;

    } 
    
    function insert_land_details_data($land_detail)
    {

        return $this->db->insert('lr_land_details',$land_detail);

    } 
    
    function insert_party_details_data($party_detail)
    {

        return $this->db->insert('lr_party_details',$party_detail);

    } 

    function insert_assesse_details($assesse_data)
    {

        // return $this->db->insert('assesse',$assesse_data);

        $this->db->insert('lr_assesse',$assesse_data);
        $assesse_id = $this->db->insert_id();
        return $assesse_id;

    } 

    function insert_assessment_data($insert_data)
    {

        return $this->db->insert('lr_assessement',$insert_data);

    } 


    function getLrAssesmentList()
    {
        $this->db->select('*');
        $this->db->from('lr_assessement');
        //$this->db->where('AssessmentKeyIssuedBy', 'SELF');
        //print_r($this->db->get_compiled_select());exit;

        $query = $this->db->get();        
        return $query->result();

    }



    public function get_assessment_data($as_key)
    {

        $this->db->select('aa.*,bl.*');
        $this->db->from('lr_assessement as aa');
        $this->db->join('lr_assesse as bl', 'bl.AssesseId = aa.AssesseId', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);

        //print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get();
        
        return $query->row();

    }


    public function get_lr_data($id)
    {

        $this->db->select('aa.*');
        $this->db->from('lr_master as aa');
        $this->db->where('aa.applicant_name ', $id);

        //print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get();
        
        return $query->row();

    }
   

}
