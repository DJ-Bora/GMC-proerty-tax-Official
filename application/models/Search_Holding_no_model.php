<?php


    class Search_Holding_no_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }

    public function check_no($mobile_no)
    {
        $this->db->select('t1.AssesseId,t1.FatherName, t1.PresentAddress, t1.MobileNo1');
        $this->db->from('assesse t1');
        $this->db->where('MobileNo1', $mobile_no);

        $query = $this->db->get();
         
        // return $query->result();
        return $query->row();
    }

    public function get_assessment_details($AssesseId)
    {
        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->where('AssesseId', $AssesseId);

        $query = $this->db->get();
         
        // return $query->result();
        return $query->row();
    }

    public function check_name($name_search)
    {
        $sql = "SELECT a.*,ae.* from `assessement` as a 
                inner join `assesse` as ae on ae.`AssesseId` = a.`AssesseId`
                WHERE a.`OwnerName` LIKE '%$name_search%'";

        $query=$this->db->query($sql);
        $result = $query->result();

        // print_r($result); exit;
        return $result;
    }

    public function check_mutation_name($name_search)
    {

        $sql = "SELECT a.*,ae.PresentAddress, ae.MobileNo1 from `assessment_mutation` as a 
                    inner join `assesse` as ae on ae.`AssesseId` = a.`AssesseId`
                    WHERE a.`OwnerName` LIKE '%$name_search%'";

        $query=$this->db->query($sql);
        $result = $query->result();

        // print_r($result); exit;
        return $result;
    }
    
    public function check_holdingno($holdingno_search)
    {
        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        // $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('HoldingNo', $holdingno_search);
        $this->db->where('ReAssessmentflag', 'N');
        
        $query = $this->db->get();
         
        return $query->row();
    }
    public function check_mutation_holdingno($holdingno_search)
    {
        $this->db->select('t1.*');
        $this->db->from('assessment_mutation t1');
        // $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('HoldingNo', $holdingno_search);
        $this->db->where('ReassessFlag', 'N');
        
        $query = $this->db->get();
         
        return $query->row();
    }
    //Get address by Assess_id
    public function get_address_by_assess_id($AssesseId)
    {
        $this->db->select('t1.*');
        $this->db->from('assesse t1');
        $this->db->where('AssesseId', $AssesseId);
        
        $query = $this->db->get();
         
        return $query->row();
    }

    public function check_old_holdingno($holdingno_search)
    {
        $this->db->select('t1.*, t2.*');
        $this->db->from('assessement t1');
        $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('HoldingNo_Old', $holdingno_search);
        $this->db->where('ReAssessmentflag', 'N');

        
        // print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get();

        return $query->result();
    }

    public function check_old_mutation_holdingno($holdingno_search)
    {
        $this->db->select('t1.*, t2.*');
        $this->db->from('assessment_mutation t1');
        $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('HoldingNo_Old', $holdingno_search);
        $this->db->where('ReassessFlag', 'N');
        
        $query = $this->db->get();
         
        return $query->result();
    }
}
?>    