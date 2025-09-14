<?php

class s2s_response_send_model extends CI_Model 
{

   function get_s2s_data($txn_no,$txtAdditionalInfo1)
   {
      $this->db->select('*');
      $this->db->from('billdesk_s2s_response');
      $this->db->where('tnx_no' , $txn_no);
      $this->db->where('txtAdditionalInfo1' , $txtAdditionalInfo1);

      $query = $this->db->get();
         
      return $query->result();
      // echo '<pre>';
      // print_r($result);exit;
   }

}
