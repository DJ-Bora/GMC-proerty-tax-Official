<?php


    class Reports_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }
    public function get_daily_Selfassessment_reports($date)
    {
        // print_r($date);exit;
        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('DateOfAssessment', $date);
        $query = $this->db->get();
    
        // print_r($query->num_rows());exit;
        return $query->num_rows();
    }
    public function get_daily_Collection_Self_reports($pay_date)
    {
        $sql ="SELECT t1.`PaymentMode`,SUM(t1.AmountPaid) as amount_paid, COUNT(*) as num_trans FROM `bill_payments_2009_10` t1
                WHERE ReceivedDateTime LIKE '$pay_date%' 
                     GROUP BY  t1.`PaymentMode`";
        $query=$this->db->query($sql);
        $result = $query->result();
        return $result;
        // echo "<pre>";
        // print_r($result);exit;        
    }
   
}
?>    