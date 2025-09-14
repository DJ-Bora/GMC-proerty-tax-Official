<?php


class Import_Mutation_model extends CI_Model {


    function __consturct(){
        parent::__construct();
    }

    public function getOlddata($as_key)
    {
        // print_r($as_key);exit;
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
            // print_r($result);exit;
        }
        return $result;
    }

    public function insert_mutation_data($table,$data)
    {
        // print_r($data);exit; 
        return $this->db->insert($table,$data);
        // return $this->db->insert_id();
    }
    
    function update_assesse_data($data,$assesse_id)
    {
        $this->db->where('AssesseId', $assesse_id);
        $this->db->update('assesse', $data);
        
        return TRUE;
    }

    function update_assessment_data($data,$assmnt_id)
    {
        $this->db->where('AssessmentKey', $assmnt_id);
        $this->db->update('assessement', $data);
        
        return TRUE;
    }

    function update_mutation_data($data,$assmnt_id)
    {
        $this->db->where('AssessmentKey', $assmnt_id);
        $this->db->update('assessment_mutation', $data);
        
        return TRUE;
    }

    function update_ptax_data($data,$assmnt_id,$FinancialYear)
    {
        $this->db->where('AssessmentKey', $assmnt_id);
        $this->db->where('FinancialYear', $FinancialYear);
        $this->db->update('property_tax_yearly_bills', $data);
        
        return TRUE;
    }

    
}
?>    