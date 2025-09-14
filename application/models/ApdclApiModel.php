<?php

class ApdclApiModel extends CI_Model 
{

    function insertApdclData($master_data)
    {

        $this->db->insert('apdcl_consumers',$master_data);
        $master_id = $this->db->insert_id();
        return $master_id;

    } 
   
  

}
