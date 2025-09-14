<?php


	class S2S_model extends CI_Model {


	function __consturct(){
	parent::__construct();
	
	}
    function update_response($data,$amount,$txn_no,$orginal_stat)
    {

        $this->db->where('amount', $amount);
        $this->db->where('tnx_no', $txn_no);
        $this->db->where('orginal_status', $orginal_stat);
        $this->db->update('billdesk_s2s_response', $data);
        
        return TRUE;
    }   
}
   
   
?>    