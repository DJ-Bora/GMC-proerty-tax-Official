<?php


    class Operator_old_holding_list_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    }

    function selfAssesmentList()
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('AssessmentKeyIssuedBy', 'OLD_SELF');


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
        
        return $query->result();

    }
    function selfAssesmentListZonewise($zone)
    {

        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.GeneralFlag', 'OLD_SELF');
        $this->db->where('t1.Zone', $zone);
        $this->db->order_by("t2.ReceivedDateTime", "asc");
        
        $query = $this->db->get();

        return $query->result();

    }

    public function fetch_old_document($as_key)
    {
        $this->db->where('AssessmentKey', $as_key);
        $query = $this->db->get('old_holding_details');

        $output = $query->row();
        return $output;
    }
}
?>