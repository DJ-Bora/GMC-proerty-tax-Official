<?php


    class Monthly_bill_generate_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }
   
    public function fetch_zone()
    {
        $this->db->order_by('Name', 'ASC');
        $query =$this->db->get('master_zones');
        return $query->result();
    }
   

    
   public function assmt_details($zone)
   {
        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('Zone', $zone);
        $this->db->where('ReAssessmentflag', 'N');
        $query = $this->db->get();
        return $query->result();
    }

    public function insert_into_ptax_monthly_bill($r_data)
    {
        // echo "<pre>";
        // print_r($r_data);exit;
        $this->db->insert('property_tax_monthly_bills',$r_data);
		return $this->db->insert_id();
    }

}