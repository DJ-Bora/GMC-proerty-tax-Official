<?php

class AssessmentMutation_model extends CI_Model 
{

    function insert_assessment_mutation_data($insert_data)
    {

        return $this->db->insert('assessment_mutation',$insert_data);

    } 
    function fetch_UniqueNo()
    {
        $sql= "SELECT UniqueNo FROM assessment_mutation ORDER BY UniqueNo DESC LIMIT 1";
        $query=$this->db->query($sql);
        $result = $query->result();
        foreach ($result as $obj)
        {
            return $obj->UniqueNo;
        }
    }
    function fetch_AssesseId()
    {
        $sql= "SELECT AssesseId FROM assesse ORDER BY AssesseId DESC LIMIT 1";
        $query=$this->db->query($sql);
        $result = $query->result();
        foreach ($result as $obj)
        {
            return $obj->AssesseId;
        }
    }



}
