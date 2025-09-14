<?php


class importAssmnt_model extends CI_Model {


    function __consturct(){
        parent::__construct();
    }

    function fetch_AssesseId()
    {
        $sql= "SELECT AssesseId FROM assesse ORDER BY AssesseId DESC LIMIT 1";
        $query=$this->db->query($sql);
        $result = $query->result();
        foreach ($result as $obj)
        {
            return $obj->AssesseId;
        }
    }

    function fetch_UniqueNo()
    {
        $sql= "SELECT UniqueNo FROM assessement ORDER BY UniqueNo DESC LIMIT 1";
        $query=$this->db->query($sql);
        $result = $query->result();
        foreach ($result as $obj)
        {
            return $obj->UniqueNo;
        }
    }

    public function insert_assessment_data($insert_data)
    {
        // print_r($insert_data);exit;
        $query = $this->db->insert('assessement',$insert_data);
        //print_r($this->db->last_query()); exit;
        return $query;
    }

    public function insert_assesse_data($assesse_data)
    {
        $this->db->insert('assesse',$assesse_data);
        ////sprint_r($this->db->last_query()); exit;
        //return $query;
        return $this->db->insert_id();
    } 

    public function insert_uniqueno($asseseid)
    {
         $this->db->insert('assessment_unique',$asseseid);

         return $this->db->insert_id();
    } 

    // function fetch_new_ward($ward_name)
    // {
    //     // print_r($ward_id);exit;
    //     $this->db->where('Name_Old', $ward_name);
    //     $this->db->order_by('Name', 'ASC');
    //     $query =$this->db->get('master_wards_new');

    //     $output = '<option value="" >SELECT</option>';
    //     foreach($query->result() as $row)
    //     {
    //         $output .='<option value="'.$row->Name.'">'.$row->Name.'</option>';
    //     }
    //     return $output;
    // }

    public function fetch_building_type_id($name)
    {

        $this->db->select('m.ConfigurationId');
        $this->db->from('master_configuration m');
        $this->db->where('m.ConfigurationName', $name);
        $this->db->where('m.TypeOfConfiguration', 'BuildingType');
        $result = $this->db->get()->row()->ConfigurationId;
        
        return $result;
    }
    
    public function fetch_building_usage_id($name)
    {

        $this->db->select('m.ConfigurationId');
        $this->db->from('master_configuration m');
        $this->db->where('m.ConfigurationName', $name);
        $this->db->where('m.TypeOfConfiguration', 'BuildingUsage');
        $result = $this->db->get()->row()->ConfigurationId;
        
        return $result;
    }
    
    // public function fetch_road_name_id($name)
    // {

    //     $this->db->select('m.ConfigurationId');
    //     $this->db->from('master_configuration m');
    //     $this->db->where('m.ConfigurationName', $name);
    //     $this->db->where('m.TypeOfConfiguration', 'RoadNumber');
    //     $result = $this->db->get()->row()->ConfigurationId;
        
    //     return $result;
    // }

    public function fetch_land_type_id($name)
    {
        $this->db->select('m.ConfigurationId');
        $this->db->from('master_configuration m');
        $this->db->where('m.ConfigurationName', $name);
        $this->db->where('m.TypeOfConfiguration', 'TypeOfLand');
        $result = $this->db->get()->row()->ConfigurationId;
        
        return $result;
    }

    function getAssesseBill($asmt_key)
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('AssessmentKey', $asmt_key);
        $this->db->where('GeneralFlag', 'XLX');
        $query = $this->db->get();
        // $r =$query->result();
        // foreach($r as $row)

        // print_r($r);exit;
        
        return $query->result();

    }

    function getAssessePdfCount($zone,$ward)
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('Zone', $zone);
        $this->db->where('Ward', $ward);
       // $this->db->where('pdfGen', 1);

        //print_r($this->db->get_compiled_select());exit;
        
        $count =$this->db->count_all_results();

        //print_r($count);exit;
        
        return $count;


    }

    function getArrearAmount($a_key,$fin_yr)
    {
        $arrearAmount=0;

        $this->db->select('*');
        $this->db->from('property_tax_yearly_bills');
        $this->db->where('AssessmentKey', $a_key);
        $this->db->where('FinancialYear', $fin_yr);
        $this->db->limit(1);
        $query = $this->db->get();
        //print_r($a_key.'    '.$fin_yr.'      ');

        foreach ($query->result() as $row)
        {
               

                $ar_amt=(float)$row->ArrearAmount; 
                $ar_amt_paid=(float)$row->ArrearAmountPaid;
                $q1_paid=(float)$row->Q1AmountPaid;
                $q2_paid=(float)$row->Q2AmountPaid;
                $q3_paid=(float)$row->Q3AmountPaid;
                $q4_paid=(float)$row->Q4AmountPaid;

                 $q1_pay=(float)$row->Q1BillAmount;
                 $q2_pay=(float)$row->Q2BillAmount;
                 $q3_pay=(float)$row->Q3BillAmount;
                 $q4_pay=(float)$row->Q4BillAmount;


                if($ar_amt>0){

                    //print_r('manoj');
                    if($ar_amt_paid==0 && $q1_paid==0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0){
                        $arrearAmount=$ar_amt+ $q1_pay+ $q2_pay+ $q3_pay+ $q4_pay;
                    }
                    elseif ($ar_amt_paid!=0 && $q1_paid==0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q1_pay+ $q2_pay+ $q3_pay+ $q4_pay;
                    }
                    elseif ($ar_amt_paid!=0 && $q1_paid!=0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q2_pay+ $q3_pay+ $q4_pay;
                    }

                    elseif ($ar_amt_paid!=0 && $q1_paid!=0 && $q2_paid!=0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q3_pay+ $q4_pay;
                    }
                    elseif ($ar_amt_paid!=0 && $q1_paid!=0 && $q2_paid!=0 && $q3_paid!=0 && $q4_paid==0) {
                        $arrearAmount=$q4_pay;
                    }
                    elseif ($ar_amt_paid!=0 && $q1_paid!=0 && $q2_paid!=0 && $q3_paid!=0 && $q4_paid!=0) {
                        $arrearAmount=0;
                    }
                }
                else{
                    if($q1_paid==0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0){
                        $arrearAmount=$ar_amt+ $q1_pay+ $q2_pay+ $q3_pay+ $q4_pay;
                    }
                    elseif ($q1_paid==0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q1_pay+ $q2_pay+ $q3_pay+ $q4_pay;
                    }
                    elseif ($q1_paid!=0 && $q2_paid==0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q2_pay+ $q3_pay+ $q4_pay;
                    }

                    elseif ($q1_paid!=0 && $q2_paid!=0 && $q3_paid==0 && $q4_paid==0) {
                        $arrearAmount=$q3_pay+ $q4_pay;
                    }
                    elseif ($q1_paid!=0 && $q2_paid!=0 && $q3_paid!=0 && $q4_paid==0) {
                        $arrearAmount=$q4_pay;
                    }
                    elseif ($q1_paid!=0 && $q2_paid!=0 && $q3_paid!=0 && $q4_paid!=0) {
                        $arrearAmount=0;
                    }

                }

               // print_r($arrearAmount);
        }
        
        return $arrearAmount;

    }

    function fetch_BillId()
    {
        $sql= "SELECT BillId FROM `property_tax_yearly_bills` ORDER BY BillId DESC LIMIT 1";
        $query=$this->db->query($sql);
        $result = $query->result();
        foreach ($result as $obj)
        {
            return $obj->BillId;
        }
    }

    public function insert_property_tax_yearly_bills($r_data)
    {
        $this->db->insert('property_tax_yearly_bills',$r_data);
        //print_r($this->db->last_query()); exit;
		// return $this->db->insert_id();
        return true;
    }
    
}
?>    