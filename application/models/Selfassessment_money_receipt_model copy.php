<?php

class Selfassessment_money_receipt_model extends CI_Model 
{

    function __consturct()
    {
        parent::__construct();
    }

    public function check_payment($ass_id)
    {
        $this->db->select('*');
        $this->db->from('bill_payments_2009_10');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('Year', '202223');
        $this->db->order_by("PaymentId", "DESC");
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;
        return $query->row();
    }
   
    public function Receipt_details($ass_id)
    {
        $this->db->select('t1.*, t2.*');
        $this->db->from('assessement t1');
        $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('t1.AssessmentKey', $ass_id);

        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();
    }

}
?>    