<?php


    class csc_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }

    function insert_csc_response($table,$data)
    {
        $this->db->insert($table,$data);
        $result = $this->get_csc_txn($this->db->insert_id());

        return $result;
        // print_r($result);exit;
    }

    function get_csc_txn($id)
    {
        $this->db->select('csc_txn');
        $this->db->from('csc_payment_response');
        $this->db->where('id', $id);

        $query = $this->db->get();
        // $result = $query->result();
        return $query->row()->csc_txn;
    }

    function insert_csc_reversal($table,$data)
    {
        // print_r($data);exit;
        return $this->db->insert($table,$data);
		
    }
    

    public function check_data($ass_id)
    {
        $this->db->select('*');
        $this->db->from('csc_payment_response');
        $this->db->where('AssessmentKey', $ass_id);

        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;

        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }
    public function get_csc_txn_no($ass_id)
    {
        $this->db->select('csc_txn');
        $this->db->from('csc_payment_response');
        $this->db->where('AssessmentKey', $ass_id);

        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;

        return $query->row()->csc_txn;
    }

    function update_csc_txn($merchant_txn,$csc_txn)
    {
        $this->db->where('merchant_txn', $merchant_txn);
        $this->db->update('csc_payment_response', $csc_txn);
        
        return TRUE;
    }
}
?>