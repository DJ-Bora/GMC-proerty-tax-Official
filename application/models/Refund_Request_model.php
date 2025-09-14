<?php


    class Refund_Request_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }

    public function insert_refund_request($data)
    {
        return $this->db->insert('refund_request',$data);
    }

    function refund_request_list()
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('status', 0);
        $this->db->order_by("created_on", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }

    function frwd_request_list()
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('status', 1);
        $this->db->order_by("created_on", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }

    function jc_list()
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('status', 1);
        $this->db->order_by("created_on", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }

    function app_request_list()
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('status', 3);
        $this->db->order_by("created_on", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }

    function reject_request_list()
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('status', 2);
        $this->db->order_by("created_on", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }

    public function get_refund_data($txn_referece_no)
    {

        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('txn_referece_no ', $txn_referece_no);
        $query = $this->db->get();
       
        
        return $query->row();
        
    }
    
    public function update_refund_data($update_data,$txn_referece_no)
    {
        $this->db->where('txn_referece_no', $txn_referece_no);
        $this->db->update('refund_request', $update_data);
        
        return TRUE;
    }
    
    public function exist_or_not($txn_referece_no)
    {
        $this->db->select('*');
        $this->db->from('refund_request');
        $this->db->where('txn_referece_no ', $txn_referece_no);
        $query = $this->db->get();
        
        // return $query->row();
        if ($query->num_rows() > 0){
            return 1;
        }
        else{
            return 0;
        }
    }
    
    public function get_mobile_no($txn_ref_no)
    {
        $this->db->select('mobile_no,status');
        $this->db->from('refund_request');
        $this->db->where('txn_referece_no', $txn_ref_no);
        
        $query = $this->db->get();

        return $query->row();
    }
}
?>    