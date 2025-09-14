<?php

class s2s_response_model extends CI_Model 
{

   function get_s2s_data()
   {
      $this->db->select('tnx_no,txtAdditionalInfo1');
      $this->db->from('billdesk_s2s_response');
      $this->db->where('payment_tnx_id');

      $query = $this->db->get();
         
      return $query->result();
      // echo '<pre>';
      // print_r($result);exit;
   }

   function update_response($data,$txn_no,$txtAdditionalInfo1)
    {

        $this->db->where('tnx_no', $txn_no);
        $this->db->where('txtAdditionalInfo1', $txtAdditionalInfo1);
        $this->db->update('billdesk_s2s_response', $data);
        
        return TRUE;
    }   
}
