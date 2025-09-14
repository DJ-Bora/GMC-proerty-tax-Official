<?php

class Report_model extends CI_Model 
{

   function get_selfassessment_report($date)
   {
    $sql="SELECT COUNT(*) AS num_asmt FROM `assessement` t1 WHERE t1.`AssessmentKeyIssuedBy`='SELF' AND `DateOfAssessment` ='$date'";
   // print_r($sql);exit;

    $query=$this->db->query($sql);
    $result = $query->row()->num_asmt;
    return $result; 
   }  

   function get_operator_assessment_report($date)
   {
    $sql="SELECT COUNT(*) AS num_asmt FROM `assessement` t1 WHERE t1.`AssessmentKeyIssuedBy`='GMC' AND `DateOfAssessment` ='$date'";

    $query=$this->db->query($sql);
    $result = $query->row()->num_asmt;
    return $result; 
   }  



}
