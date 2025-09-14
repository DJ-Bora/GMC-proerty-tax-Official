<?php

class Assessment_model extends CI_Model 
{

    function insert_assessment_data($insert_data)
    {

        return $this->db->insert('assessement',$insert_data);

    } 

    function get_assessment_data($as_key)
    {

        $this->db->select('aa.AssessmentKey, aa.HoldingNo, aa.Zone, aa.HouseNo, aa.LocationName, 
        aa.OwnerName, FathersName, aa.BuildingUsage, QtaxPaidUpto, aa.DateOfAssessment, aa.RoadNo,aa.RoadName, aa.Ward');
        $this->db->from('assessement aa');
        $this->db->join('bill_payments_2009_10 bl', 'bl.AssessmentKey = aa.AssessmentKey', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
        
        return $query->row();

    }
   
    function get_reassessment_data($as_key)
    {

        $this->db->select('aa.AssessmentKey, aa.HoldingNo, aa.Zone, aa.HouseNo, aa.LocationName, 
        aa.OwnerName, BuildingUsage, aa.IssuedDate, RoadNo, aa.Ward');
        $this->db->from('assessment_mutation aa');
        $this->db->join('bill_payments_2009_10 bl', 'bl.AssessmentKey = aa.AssessmentKey', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
        
        return $query->row();

    }



   

}
