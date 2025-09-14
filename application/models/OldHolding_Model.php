<?php


    class OldHolding_Model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }
    public function insert_old_holding_data($data)
    {
        return $this->db->insert('old_holding_details',$data);
    }

    function update_old_holding_data($old_ref_no,$data)
    {
        // print_r($data);exit;
        $this->db->where('ref_no', $old_ref_no);
        $this->db->update('old_holding_details', $data);
        
        return TRUE;
    }

    function get_arrear_upto_2009($old_ref_no)
    {
        $this->db->select('*');
        $this->db->from('old_holding_details');
        $this->db->where('ref_no', $old_ref_no);
       
        $query = $this->db->get();
        
        return $query->row()->arrear;
    }

    function get_annual_tax_upto_2022($old_ref_no)
    {
        $this->db->select('*');
        $this->db->from('old_holding_details');
        $this->db->where('ref_no', $old_ref_no);
       
        $query = $this->db->get();
        
        return $query->row()->yearly_tax_amount;
    }

    function tax_paid_upto($old_ref_no)
    {
        $this->db->select('*');
        $this->db->from('old_holding_details');
        $this->db->where('ref_no', $old_ref_no);
       
        $query = $this->db->get();
        
        return $query->row()->tax_paid_upto;
    }

}
?>    