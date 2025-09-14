<?php

	class s2s_merge_model extends CI_Model {

	function __consturct(){
	parent::__construct();

	}

    public function get_response()
    {
        $this->db->select('*');
        $this->db->from('billdesk_s2s_request');
        $this->db->where('insert', 0);
        
        $query = $this->db->get();

        return $query->result();
    }

    public function update_response($tnx_no, $txtAdditionalInfo1, $txtAdditionalInfo2, $amount, $data)
    {
        // print_r($data);exit;
        $this->db->where('tnx_no', $tnx_no);
        $this->db->where('txtAdditionalInfo1', $txtAdditionalInfo1);
        $this->db->where('txtAdditionalInfo2', $txtAdditionalInfo2);
        $this->db->where('amount', $amount);
        
        $this->db->update('billdesk_s2s_response', $data);

        return TRUE;
    }

    public function update_insert($tnx_no, $txtAdditionalInfo1, $txtAdditionalInfo2, $amount, $status)
    {
        // print_r($amount);exit;
        $this->db->where('tnx_no', $tnx_no);
        $this->db->where('txtAdditionalInfo1', $txtAdditionalInfo1);
        $this->db->where('txtAdditionalInfo2', $txtAdditionalInfo2);
        $this->db->where('amount', $amount);

        $this->db->update('billdesk_s2s_request', $status);

        return TRUE;
    }
}
   
   
?>    