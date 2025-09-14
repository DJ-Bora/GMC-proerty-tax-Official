<?php


    class Assessement_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }
   

    public function DisplayYearlyBillDetailsInBillBox($as_key){


        
    $sql = "SELECT t1.* 
      FROM `property_tax_yearly_bills` t1
      INNER JOIN `assessement` t2 ON t1.`AssessmentKey`=t2.`AssessmentKey`
      WHERE t1.`AssessmentKey`='$as_key'";

        

        $query=$this->db->query($sql);
        $result = $query->result();
        return $result; 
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
        // echo "<pre>";
        // print_r($r_data);exit;
        $this->db->insert('property_tax_yearly_bills',$r_data);
		return $this->db->insert_id();
    }
    


    public function insert_assessment_data($insert_data)
    {
        return $this->db->insert('assessement',$insert_data);
    }

    public function insert_assesse_data($assesse_data)
    {
         $this->db->insert('assesse',$assesse_data);

         return $this->db->insert_id();
    } 
    
    public function insert_uniqueno($asseseid)
    {
         $this->db->insert('assessment_unique',$asseseid);

         return $this->db->insert_id();
    } 

    // public function insert_declaration_data($data)
    // {
    //     return $this->db->insert('assessment_declaration',$data);
    // } 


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


    public function get_assessment_data($as_key)
    {

        $this->db->select('aa.*,bl.*');
        $this->db->from('assessement as aa');
        $this->db->join('assesse as bl', 'bl.AssesseId = aa.AssesseId', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
       
        
        return $query->row();

    }
    public function get_land_value($zone,$ward,$roadname)
    {
        // print_r($ward);exit;
        $this->db->where('ZoneName', $zone);
        $this->db->where('WardName', $ward);
        $this->db->where('RoadName', $roadname);
        $this->db->order_by('Landvalue', 'ASC');
        $query =$this->db->get('land_values');
        foreach($query->result() as $row)
        {
            $output =$row->Landvalue;
            // print_r($output);exit;
        }
        return $output;
    }
    public function get_road_name($road_id)
    {
        // print_r($road_id);exit;
        $this->db->where('ConfigurationId', $road_id);
        $this->db->order_by('RoadName', 'ASC');
        $query =$this->db->get('master_configuration');
        foreach($query->result() as $row)
        {
            $output =$row->RoadName;
            // print_r($output);exit;
        }
        return $output;
    }


    public function getBuildingUsageByKey($as_key)
    {
        // print_r($as_key);exit;
        $this->db->select('t2.ConfigurationName as building_usage');
        $this->db->from('assessement t1');
        $this->db->join('master_configuration t2', 't1.BuildingUsage = t2.ConfigurationId', 'inner');
        $this->db->where('t1.AssessmentKey ', $as_key);
        $query = $this->db->get()->row()->building_usage;
        
        return $query;
        //return $query->row();

    }
   
    public function get_reassessment_data($as_key)
    {

        $this->db->select('aa.AssessmentKey, aa.HoldingNo, aa.Zone, aa.HouseNo, aa.LocationName, 
        aa.OwnerName, BuildingUsage, aa.IssuedDate, RoadNo, aa.Ward');
        $this->db->from('assessment_mutation aa');
        $this->db->join('bill_payments_2009_10 bl', 'bl.AssessmentKey = aa.AssessmentKey', 'left');
        $this->db->where('aa.AssessmentKey ', $as_key);
        $query = $this->db->get();
        
        return $query->row();
        
    }
    // function new_fetch_ward()
    // {
    //     $this->db->distinct();
    //     $this->db->order_by('Name', 'ASC');
    //     $query =$this->db->get('master_wards_new');
    //     return $query->result();
    // }


function new_fetch_ward()
    {

        $sql = "SELECT DISTINCT(t1.`Name_Old`),t1.`ZoneId` FROM `master_wards_new` t1 ORDER BY t1.`Name_Old` ASC";
        $query=$this->db->query($sql);

       // $this->db->distinct('Name_Old');
        //$this->db->order_by('Name_Old', 'ASC');
        //print_r($this->db->get_compiled_select());exit;  
       // $query =$this->db->get('master_wards_new');
        return $query->result();
    }


    

    function fetch_zone($ward_id)
    {
        $this->db->where('ZoneId', $ward_id);
        $this->db->order_by('Name', 'ASC');
        $query =$this->db->get('master_zones');
        foreach($query->result() as $row)
        {
            $output =$row->Name;
        }
        return $output;
    }
    function fetch_new_ward($ward_name)
    {
        // print_r($ward_id);exit;
        $this->db->where('Name_Old', $ward_name);
        $this->db->order_by('Name', 'ASC');
        $query =$this->db->get('master_wards_new');

        $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            $output .='<option value="'.$row->id.'">'.$row->Name.'</option>';
        }
        return $output;
    }
    
    function fetch_road($zone_name,$ward_name)
    {
        $this->db->distinct();
        // $this->db->where('TypeOfConfiguration', 'RoadNumber');
        $this->db->where('Description', $zone_name);
        $this->db->where('WardName', $ward_name);
        $this->db->order_by('RoadName', 'ASC');

    //    print_r($this->db->get_compiled_select());exit;  
        $query = $this->db->get('master_configuration');
        
        $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            $output .='<option value="'.$row->ConfigurationId.'">'.$row->RoadName.'</option>';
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

    function fetch_road_no($road_name)
    {
        $this->db->where('TypeOfConfiguration', 'RoadNumber');
        $this->db->where('RoadName', $road_name);
        $this->db->order_by('ConfigurationName', 'ASC');

        $query = $this->db->get('master_configuration');
        
        foreach($query->result() as $row)
        {
            // print_r($row->ConfigurationName);exit;
            $output =$row->ConfigurationName;
        }
        return $output;
    }


    function fetch_build_type()
    {
        $this->db->where('TypeOfConfiguration', 'BuildingType');
        $this->db->order_by('ConfigurationName', 'ASC');

       // print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get('master_configuration');
        
        $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            $output .='<option value="'.$row->ConfigurationId.'">'.$row->ConfigurationName.'</option>';
        }
        return $output;


    }   

     function fetch_build_usage()
    {
        $this->db->where('TypeOfConfiguration', 'BuildingUsage');
        $this->db->order_by('ConfigurationName', 'ASC');

       // print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get('master_configuration');
        
        $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            $output .='<option value="'.$row->ConfigurationId.'">'.$row->ConfigurationName.'</option>';
        }
        return $output;


    }


         function fetch_land_type()
    {
        $this->db->where('TypeOfConfiguration', 'TypeOfLand');
        $this->db->order_by('ConfigurationName', 'ASC');

    //    print_r($this->db->get_compiled_select());exit;
        $query = $this->db->get('master_configuration');
        
        $output = '<option value="" >SELECT</option>';
        foreach($query->result() as $row)
        {
            // var_dump($row->ConfigurationId);
            $output .='<option value="'.$row->ConfigurationId.'">'.$row->ConfigurationName.'</option>';
        }
        return $output;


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


     function getAssesse($zone,$ward,$g_no_bills)
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('Zone', $zone);
        $this->db->where('Ward', $ward);
        $this->db->where('pdfGen', 0);
        $this->db->where('ReassessFlag', 'N');
        $this->db->limit($g_no_bills);
        $query = $this->db->get();
        
        return $query->result();

    }
    function getAssesseBill($asmt_key)
    {

        $this->db->select('*');
        $this->db->from('assessement');
        $this->db->where('AssessmentKey', $asmt_key);
        $this->db->where('GeneralFlag', 'SRA');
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

                    print_r('manoj');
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


    function update_assessment_data($data,$asmt_key)
    {
        $this->db->where('AssessmentKey', $asmt_key);
        $this->db->update('assessement', $data);
        
        return TRUE;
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
    function selfAssesmentListZonewise($zone)
    {

        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.GeneralFlag', 'SELF');
        $this->db->where('t1.Zone', $zone);
        $this->db->order_by("t2.ReceivedDateTime", "asc");
        
        $query = $this->db->get();

        return $query->result();
    }
    
    function get_doc_inserted_id($table,$data)
    {
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }
    function fetch_doc($as_key)
    {
        // print_r($as_key);exit;
        $this->db->where('AssessmentKey', $as_key);
        $query = $this->db->get('assessement_documents');

       // print_r($query->result()); exit;
        // foreach($query->result() as $row){
        //     $output[] =$row->Doucments;
        // }
       // print_r($output);exit;
       $output = $query->result();
        return $output;
    }
    function apdcldata_inserted($table,$apdcldata)
    {
        // print_r($apdcldata);exit;
        
        $this->db->insert($table,$apdcldata);
        // print_r($this->db->insert_id());exit;
        return $this->db->insert_id();
    }
    function get_unique_no($ass_key)
    {

        $this->db->select('UniqueNo, Zone');
        $this->db->from('assessement');
        $this->db->where('AssessmentKey', $ass_key);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();

    }
    public function isMobileNoExist($mobilenumber)
    {
        $this->db->where('MobileNo1',$mobilenumber);
        $query = $this->db->get('assesse');

        $mob_exist=0;
        $ass_id=0;

        foreach($query->result() as $row)
        {
            $ass_id=$row->AssesseId;
            $billresult = $this->checkpaymntByassId($ass_id);
            if($billresult == 1)
            {
                $mob_exist = 1;
            }
            else{
                $ptaxresult = $this->checkptaxByassId($ass_id);
                // print_r($ptaxresult);exit;
                if($ptaxresult == 1)
                {
                    $mob_exist = 1;
                }
            }
        }
        return $mob_exist;
    }

    public function checkpaymntByassId($ass_id)
    {
        # code...
        $this->db->select('t1.AssessmentKey');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.AssesseId', $ass_id);

        $query=$this->db->get();

        // print_r($query->num_rows());exit;
        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }
    public function checkptaxByassId($ass_id)
    {
        $this->db->select('t1.AssessmentKey');
        $this->db->from('assessement t1');
        $this->db->join('property_tax_yearly_bills t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.AssesseId', $ass_id);

        $query=$this->db->get();

        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }
    public function submit_objection($data)
    {
        // print_r($data);exit;
        return $this->db->insert('assessement_objection',$data);
    }
    public function objectionGet($ass_key)
    {
        $this->db->select('Remarks, require_docs');
        $this->db->from('assessement_objection');
        $this->db->where('AssessmentKey', $ass_key);
        $this->db->order_by('Id','desc');
        $this->db->limit(1);

        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();

        // print_r($query->row());exit;  
        return $query->row();
    }
    public function objectionId($ass_key)
    {
        // print
        $this->db->select('Id');
        $this->db->from('assessement_objection');
        $this->db->where('AssessmentKey', $ass_key);
        $this->db->order_by('Id','desc');
        $this->db->limit(1);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();
    }
    public function GetDoumentType($doc_id)
    {
        // print_r($doc_id);exit;
        $this->db->select('document_type, id');
        $this->db->from('assessement_document_type');
        $this->db->where_in('id', $doc_id);
           
        $query = $this->db->get();
        foreach($query->result() as $row)
        {
            // $output[] =$row->document_type;
            $output[$row->id] =$row->document_type;
        }
       // print_r($output);exit;
        return $output;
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
    public function ReferenceNoStatus($reference_no)
    {
        // $this->db->select('t1.GeneralFlag, t1.AssessmentKey, t1.HoldingNo, t1.OwnerName, t2.MobileNo1');
        $this->db->select('t1.GeneralFlag, t1.AssessmentKey, t1.HoldingNo, t1.OwnerName, t1.AssesseId');
        $this->db->from('assessement t1');
        // $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('UniqueNo', $reference_no);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();
    }

    public function get_mobile_no_by_assessId($assesseid)
    {
        $this->db->select('t1.MobileNo1');
        $this->db->from('assesse t1');
        // $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('AssesseId', $assesseid);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row()->MobileNo1;
    }
    // public function ReferenceNoStatus($reference_no)
    // {
    //     $this->db->select('t2.GeneralFlag, t2.AssessmentKey, t2.HoldingNo, t2.OwnerName');
    //     $this->db->from('bill_payments_2009_10 t1');
    //     $this->db->join('assessement t2', 't2.AssessmentKey = t1.AssessmentKey');
    //     $this->db->where('Prn', $reference_no);


    //     // print_r($this->db->get_compiled_select());exit;
       
    //     $query = $this->db->get();
         
    //     return $query->row();
    // }
    public function objection_doc_insert($data)
    {
        return $this->db->insert('objection_document',$data);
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

    public function get_Assessment_Datetime($as_key)
    {
        $sql = "SELECT bp.`ReceivedDateTime` FROM `assessement` AS a
                INNER JOIN `bill_payments_2009_10` AS bp ON bp.`AssessmentKey` = a.`AssessmentKey`
                WHERE a.`AssessmentKey` = '$as_key'";
        
        $query=$this->db->query($sql); 
        $output = $query->row();

        return $output->ReceivedDateTime;       
    }

    public function check_if_Prev_Approved($date, $user_id)
    {

        $getZone = "SELECT mz.`Name` FROM `user_zone` AS uz 
                    INNER JOIN `master_zones` AS mz ON mz.`ZoneId` = uz.`zone_id`
                    WHERE `user_id` = '$user_id'";

        $zone_data = $this->db->query($getZone); 
        $zone_name = $zone_data->row();

        //print_r($zone_name->Name); exit;

        $sql = "SELECT * FROM `assessement` AS a
                INNER JOIN `bill_payments_2009_10` AS bp ON bp.`AssessmentKey` = a.`AssessmentKey`
                WHERE bp.`ReceivedDateTime` < '$date' AND a.`GeneralFlag` = 'SELF' AND a.`Zone` = '$zone_name->Name'";

        $query=$this->db->query($sql); 
        $output = $query->num_rows();

        return $output;
    }

    public function updateToSRO($as_key, $data)
    {
        $this->db->where('AssessmentKey', $as_key);
        $this->db->update('assessement', $data);
        
        return TRUE;
    }
    public function updateToSELF($data, $as_key)
    {
        $this->db->where('AssessmentKey', $as_key);
        $this->db->update('assessement', $data);
        // print_r($data);exit;
        return TRUE;
    }
    
    public function updateBillID($as_key, $data)
    {
        $this->db->where('AssessmentKey', $as_key);
        $this->db->update('bill_payments_2009_10', $data);
        // print_r($data);exit;
        return TRUE;
    }


    public function insertInformation($data, $table_name) {        
        // print_r($table_name);exit;
        $this->db->insert($table_name, $data);
        return $this->db->insert_id();
    }

    public  function getDicountedArearBill()
    {

       // print_r($ArrearAmount);exit;
        // $dis_arrear_amount=0;
        $response[]='';
        $date = date('Y-m-d');
        $this->db->select('t1.*');
        $this->db->from('ptax_coupon t1');
        $this->db->where("'$date' BETWEEN t1.valid_from AND t1.valid_to");
        $this->db->where('t1.status ', 1);

        $query = $this->db->get();

        if($query->num_rows()>0)
        {
            // $dis_percent = $query->row()->dicount_amount;

            // $dis_arrear_amount = ($ArrearAmount*$dis_percent)/100;

            $response['coupon_info']= $query->result();
        }

        // $response['dis_arrear_amount']=$dis_arrear_amount;

        return $response;
    }

    function insert_Coupon_data($table,$data)
    {
        // print_r($table);exit;
        return $this->db->insert($table,$data);
    }

    function get_coupon_details($ass_id)
    {
        $this->db->select('t1.*, t2.coupon_name');
        $this->db->from('self_assessment_coupons t1');
        $this->db->join('ptax_coupon t2', 't2.id = t1.coupon_id');
        $this->db->where('t1.AssessmentKey', $ass_id);

        $query = $this->db->get();
         
        return $query->row();
    }

    function insert_csc_response($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
		return $this->db->insert_id();
    }

    function insert_csc_reversal($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
		return $this->db->insert_id();
    }

    public function billcheck($ass_id)
    {
        $this->db->select('t1.GeneralFlag, t1.AssessmentKey, t1.HoldingNo, t1.OwnerName');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.AssessmentKey', $ass_id);
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;
        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }

    public function check_bill_payment($ass_id,$year)
    {
        $this->db->select('*');
        $this->db->from('bill_payments_2009_10');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('Year', $year);
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;

        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }

    function get_general_flag($ass_key)
    {

        $this->db->select('GeneralFlag');
        $this->db->from('assessement');
        $this->db->where('AssessmentKey', $ass_key);


        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row()->GeneralFlag;

    }
}
?>    