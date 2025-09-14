<?php


	class QuickPay_model extends CI_Model {


	function __consturct(){
	parent::__construct();
	
	}
   


    function getBillDetailsForOnlinePayment($holdingNo,$finYear)
    {
        $this->db->select('t1.*');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        
        return $query->row();

    }
    function get_last_inserted_id($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
		return $this->db->insert_id();
    }

}
   
   
?>    