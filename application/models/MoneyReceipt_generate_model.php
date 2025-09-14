<?php

class MoneyReceipt_generate_model extends CI_Model 
{

    function __consturct()
    {
        parent::__construct();
    }
   
    public function check_no($mobile_no)
    {
        $this->db->select('t2.AssessmentKey,t2.Zone,t2.OwnerName,t2.UniqueNo,t2.FathersName,t2.YearOfConstruction');
        $this->db->from('assesse t1');
        $this->db->join('assessement t2', 't1.AssesseId = t2.AssesseId');
        $this->db->where('t1.MobileNo1', $mobile_no);
        $this->db->order_by('t1.AssesseId', 'DESC');

        $query = $this->db->get();
         
        // return $query->result();
        return $query->row();
    }

    public function check_payment($assmnt_key)
    {
        // print_r($assmnt_key);exit;
        $this->db->select('*');
        $this->db->from('billdesk_s2s_response');
        $this->db->where('txtAdditionalInfo1', $assmnt_key);
        $this->db->where('auth_status', '0300');

        $query = $this->db->get();
         
        return $query->result();
    }

    public function check_payment_self($assmnt_key)
    {
        // print_r($assmnt_key);exit;
        $this->db->select('*');
        $this->db->from('billdesk_s2s_response');
        $this->db->where('txtAdditionalInfo1', $assmnt_key);
        $this->db->where('auth_status', '0300');

        $query = $this->db->get();
         
        return $query->row();
    }

    public function fetch_bill($ass_id,$year)
    {
        $this->db->select('*');
        $this->db->from('bill_payments_2009_10');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('Year', $year);
        
        $query = $this->db->get();
        
        // print_r($query->row());exit;

        return $query->result();
    
    }

    public function get_mobile_no($ass_id)
    {
        $this->db->select('t2.MobileNo1,t1.AssessmentKey');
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

            $this->db->select('t2.MobileNo1, t1.AssessmentKey');
            $this->db->from('assessment_mutation t1');
            $this->db->join('assesse t2', 't1.AssesseId = t2.AssesseId');
            $this->db->where('t1.AssessmentKey', $ass_id);
            
            $query = $this->db->get();

            $result = $query->row();
        }
        return $result;
    }

    public function check_payment_by_txnid($txn_id)
    {
        $this->db->select('*');
        $this->db->from('billdesk_s2s_response');
        $this->db->where('payment_tnx_id', $txn_id);
        $this->db->where('auth_status', '0300');

        $query = $this->db->get();
         
        return $query->row();
    }
    
}
?>    