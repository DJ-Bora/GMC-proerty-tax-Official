<?php


    class Mutation_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    }
   
    public function getOlddata($as_key)
    {
        // print_r('asdsa');exit;
        $this->db->select('aa.*,bl.*');
        $this->db->from('assessement as aa');
        $this->db->join('assesse as bl', 'bl.AssesseId = aa.AssesseId');
        $this->db->where('aa.AssessmentKey ', $as_key);
        
        $query = $this->db->get();
       
        // return $query->row();

        $if_exists = $query->num_rows();
        
        if($if_exists > 0){
            $result = $query->row();
        }

        else if($if_exists == 0){

            $this->db->select('t1.*,t2.*');
            $this->db->from('assessment_mutation t1');
            $this->db->join('assesse t2', 't1.AssesseId = t2.AssesseId');
            $this->db->where('t1.AssessmentKey', $as_key);
            
            $query = $this->db->get();

            $result = $query->row();
        }
        return $result;
    }

    public function get_assessment_data($as_key)
    {

        $this->db->select('aa.*,bl.*');
        $this->db->from('assessement as aa');
        $this->db->join('assesse as bl', 'bl.AssesseId = aa.AssesseId');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
       
        // return $query->row();

        $if_exists = $query->num_rows();
        
        if($if_exists > 0){
            $result = $query->row();
        }

        else if($if_exists == 0){

            $this->db->select('t1.*,t2.*');
            $this->db->from('assessment_mutation t1');
            $this->db->join('assesse t2', 't1.AssesseId = t2.AssesseId');
            $this->db->where('t1.AssessmentKey', $as_key);
            
            $query = $this->db->get();

            $result = $query->row();
        }
        return $result;

    }

    public function getmasterdata($id)
    {
        $this->db->select('*');
        $this->db->from('master_configuration');
        $this->db->where('ConfigurationId ', $id);
        
        $query = $this->db->get();
       
        return $query->row()->ConfigurationName;
    }
    
    public function New_assessment_data($as_key)
    {
        $this->db->select('*');
        $this->db->from('assessment_mutation_2023');
        $this->db->where('AssessmentKey ', $as_key);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        
        $query = $this->db->get();
       
        return $query->row();
    }

    public function getRoadName($id,$ward)
    {
        $this->db->select('*');
        $this->db->from('master_configuration');
        $this->db->where('ConfigurationName ', $id);
        $this->db->where('WardName ', $ward);
        
        $query = $this->db->get();
       
        return $query->row()->RoadName;
    }

    public function insert_re_assessment($table,$data)
    {
        // print_r($data);exit; 
        return $this->db->insert($table,$data);
        // return $this->db->insert_id();
    }

    public function insert_mutation_data($table,$data)
    {
        // print_r($data);exit; 
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }

    function update_mutation_data($data,$id)
    {
        $this->db->where('id', $id);
        $this->db->update('assessment_mutation_2023', $data);
        
        return TRUE;
    }

    public function get_tax_data($as_key)
    {

        $this->db->select('*');
        $this->db->from('re_assessment_dummy_data');
        $this->db->where('AssessmentKey ', $as_key);
        $this->db->order_by('Id','desc');
        $this->db->limit(1);
        
        $query = $this->db->get();
       
        return $query->row();
    }
    
    public function get_old_billdetails($as_key)
    {

        $this->db->select('*');
        $this->db->from('re_assessment_dummy_data');
        $this->db->where('AssessmentKey ', $as_key);
        $this->db->order_by('Id','desc');
        $this->db->limit(1);
        
        $query = $this->db->get();
       
        return $query->row();
    }

    public function get_mobile_no($ass_id)
    {
        $this->db->select('t2.MobileNo1,t1.AssessmentKey,t1.ReAssessmentflag');
        $this->db->from('assessement t1');
        $this->db->join('assesse t2', 't1.AssesseId = t2.AssesseId');
        $this->db->where('t1.AssessmentKey', $ass_id);
        
        $query = $this->db->get();
        
        // print_r($query->row());exit;

        $if_exists = $query->num_rows();
        
        if($if_exists > 0){
            $result = $query->row();
        }

        else if($if_exists == 0){

            $this->db->select('t2.MobileNo1, t1.AssessmentKey,t1.ReassessFlag');
            $this->db->from('assessment_mutation t1');
            $this->db->join('assesse t2', 't1.AssesseId = t2.AssesseId');
            $this->db->where('t1.AssessmentKey', $ass_id);
            
            $query = $this->db->get();

            $result = $query->row();
        }
        return $result;
    }
}
?>    