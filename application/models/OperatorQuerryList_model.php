<?php


    class OperatorQuerryList_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    }

    function get_user_zone($user_id)
    {

        $this->db->select('t2.Name');
        $this->db->from('user_zone t1');
        $this->db->join('master_zones t2', 't2.ZoneId = t1.zone_id');
        $this->db->where('user_id', $user_id);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();

    }
    function selfAssesmentListZonewise($zone)
    {

        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.GeneralFlag', 'SRO');
        $this->db->or_where('t1.GeneralFlag', 'OLD_SRO');
        $this->db->where('t1.Zone', $zone);
        $this->db->order_by("t2.ReceivedDateTime", "asc");
        
        $query = $this->db->get();

        return $query->result();

    }
    function selfAssesmentList()
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('AssessmentKeyIssuedBy', 'SELF');


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
        
        return $query->result();

    }
    public function get_assessment_data($as_key)
    {

        $this->db->select('aa.*,bl.*');
        $this->db->from('assessement as aa');
        $this->db->join('assesse as bl', 'bl.AssesseId = aa.AssesseId', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
       
        
        return $query->row();

    }
    function fetch_doc($as_key)
    {
        // print_r($as_key);exit;
        $this->db->where('AssessmentKey', $as_key);
        $query = $this->db->get('assessement_documents');

       // print_r($query->result()); exit;
        foreach($query->result() as $row){
            $output[] =$row->Doucments;
        }
    //    print_r($output);exit;
       $output = $query->result();
        return $output;
    }

    public function check_if_query_raised($as_key)
    {
        $this->db->where('AssessmentKey', $as_key);
        $this->db->order_by('Id','desc');
        $this->db->limit(1);
        $query = $this->db->get('assessement_objection');

        $data['count'] = $query->num_rows();
        $data['result'] = $query->row();

        return $data;

    }
    function view_land_type($type)
    {
        $this->db->where('TypeOfConfiguration', 'TypeOfLand');
        $this->db->where('ConfigurationId', $type);
        
        $query = $this->db->get('master_configuration');
        
        // $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            // print_r($row->ConfigurationName);exit;
            $output = $row->ConfigurationName;
        }
        return $output;


    }
    function road_name_view($road_no)
    {
        $this->db->where('ConfigurationId', $road_no);
        // $this->db->order_by('RoadName', 'ASC');
        $query =$this->db->get('master_configuration');
        foreach($query->result() as $row)
        {
            $output =$row->RoadName;
        }
        return $output;

    }
    function building_type_view($building_type)
    {
        $this->db->where('ConfigurationId', $building_type);
        $query =$this->db->get('master_configuration');
        foreach($query->result() as $row)
        {
            $output =$row->ConfigurationName;
        }
        return $output;
    }
    function building_usage_view($building_usage)
    {
        $this->db->where('ConfigurationId', $building_usage);
        $query =$this->db->get('master_configuration');
        foreach($query->result() as $row)
        {
            $output =$row->ConfigurationName;
        }
        return $output;
    }

    public function fetch_reupload_doc_count($as_key)
    {
        $sql = "SELECT * FROM `assessement_objection` AS ao
                INNER JOIN `objection_document`AS od ON od.`objection_id` = ao.`Id`
                WHERE ao.`AssessmentKey` = '$as_key'";

        $query=$this->db->query($sql);
        $output = $query->num_rows();
        
        if($output >0)
        {
            $newsql="SELECT Id FROM`assessement_objection` WHERE AssessmentKey ='$as_key'
                        ORDER BY Id DESC LIMIT 1";
            $query1=$this->db->query($newsql);

            $id=$query1->row('Id');
            $newrow="SELECT * FROM `objection_document` WHERE objection_id='$id'";
            
            $query2=$this->db->query($newrow);
            if($query2->row() == false)
            {
                return $output =false;
            }
            else{
                return $output =1;
            }
        }
        else{
            return $output = 0;
        }
    }

    public function fetch_reupload_doc($as_key)
    {
        $sql = "SELECT * FROM `assessement_objection` AS ao
                INNER JOIN `objection_document`AS od ON od.`objection_id` = ao.`Id`
                WHERE ao.`AssessmentKey` = '$as_key'
                ORDER BY ao.Id DESC";

        $query=$this->db->query($sql);

        // foreach($query->result() as $row){
        //     $output[] =$row->documents;
        // }

        $output = $query->result();
        return $output;
    }
}
?>