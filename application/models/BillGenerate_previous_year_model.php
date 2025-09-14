<?php

class BillGenerate_previous_year_model extends CI_Model 
{

    function __consturct()
    {
        parent::__construct();
    }
   

    public function fetchBillHistory($as_key)
    {
        // $sql = "SELECT t1.* 
        // FROM `property_tax_yearly_bills` t1
        // INNER JOIN `assessement` t2 ON t1.`AssessmentKey`=t2.`AssessmentKey`
        // WHERE t1.`AssessmentKey`='$as_key'";

        //check re assesment
        $sql = "SELECT t1.* FROM `property_tax_yearly_bills` t1
        INNER JOIN `assessement` t2 ON t1.`AssessmentKey`=t2.`AssessmentKey`
        WHERE t1.`AssessmentKey`='$as_key' 
        AND t1.`FinancialYear`='202223' OR t1.`FinancialYear`='202122' OR t1.`FinancialYear`='202021' OR t1.`FinancialYear`='201920' ORDER BY t1.`FinancialYear` DESC";
        
        $query=$this->db->query($sql);
        
        $if_exists = $query->num_rows();
        
        if($if_exists > 0){
            $result = $query->result();
        }

        else if($if_exists == 0){
            $sql = "SELECT t1.* 
            FROM `property_tax_yearly_bills` t1
            INNER JOIN `assessment_mutation` t2 ON t1.`AssessmentKey`=t2.`AssessmentKey`
            WHERE t1.`AssessmentKey`='$as_key' 
            AND t1.`FinancialYear`='202223' OR t1.`FinancialYear`='202122' OR t1.`FinancialYear`='202021' OR t1.`FinancialYear`='201920' ORDER BY t1.`FinancialYear` DESC";

            $query=$this->db->query($sql);

            $result = $query->result();
        }

        $i=0;

        foreach ($result as $response) {

            $pdf_download = false;
            if($response->Q1BillAmount==$response->Q1AmountPaid){
                $result[$i]->q1_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q1_pay_status = "N";
                
            }
            if($response->Q2BillAmount==$response->Q2AmountPaid){
                $result[$i]->q2_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q2_pay_status = "N";
            }
            if($response->Q3BillAmount==$response->Q3AmountPaid){
                $result[$i]->q3_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q3_pay_status = "N";
            }
            if($response->Q4BillAmount==$response->Q4AmountPaid){
                $result[$i]->q4_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q4_pay_status = "N";
            }

            $result[$i]->pdf_download =  $pdf_download;

            $i++;
    
        }
    
        return $result;
    }
    
    public function fetchBillHistory_M_ASSESSMENT($as_key)
    {
        $sql = "SELECT t1.* 
        FROM `property_tax_yearly_bills` t1
        INNER JOIN `assessment_mutation` t2 ON t1.`AssessmentKey`=t2.`AssessmentKey`
        WHERE t1.`AssessmentKey`='$as_key' 
        AND t1.`FinancialYear`='202223' OR t1.`FinancialYear`='202122' OR t1.`FinancialYear`='202021' OR t1.`FinancialYear`='201920' ORDER BY t1.`FinancialYear` DESC";

        $query=$this->db->query($sql);
        $result = $query->result();

        $i=0;

        foreach ($result as $response) {

            $pdf_download = false;
            if($response->Q1BillAmount==$response->Q1AmountPaid){
                $result[$i]->q1_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q1_pay_status = "N";
                
            }
            if($response->Q2BillAmount==$response->Q2AmountPaid){
                $result[$i]->q2_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q2_pay_status = "N";
            }
            if($response->Q3BillAmount==$response->Q3AmountPaid){
                $result[$i]->q3_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q3_pay_status = "N";
            }
            if($response->Q4BillAmount==$response->Q4AmountPaid){
                $result[$i]->q4_pay_status = "Y";
                $pdf_download = true;
            }
            else{
                $result[$i]->q4_pay_status = "N";
            }

            $result[$i]->pdf_download =  $pdf_download;

            $i++;
    
        }
    
        return $result;
    }

    public function fetchDetailsForPDF($assmnt_key,$billNo)
    {
        $sql = "SELECT yb.*, bp.* FROM `property_tax_yearly_bills` AS yb
        INNER JOIN `bill_payments_2009_10` AS bp ON bp.`BillId` = yb.`BillId`
        WHERE yb.`AssessmentKey` = '$assmnt_key' AND yb.`BillNumber` = '$billNo'";

        $query=$this->db->query($sql);
        $result = $query->result();
        return $result; 
    }

    function get_ASSESSMENT_Name($assmnt_key)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $assmnt_key);
        $query = $this->db->get();

        $result = $query->row();

        $result->flag = $query->num_rows();

        return $result;
    }

    function get_M_ASSESSMENT_Name($assmnt_key)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $assmnt_key);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        return $result;
    }

    public function insert_property_tax_yearly_bills($r_data)
    {
        // echo "<pre>";
        // print_r($r_data);exit;
        $this->db->insert('property_tax_yearly_bills',$r_data);
		return $this->db->insert_id();
    }

    public function check_bill_payment($ass_id,$year)
    {
        // print_r($ass_id);exit;
        $this->db->select('*');
        $this->db->from('property_tax_yearly_bills');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('FinancialYear', $year);
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;

        if ($query->num_rows() > 0){

            return 1;
        }
        else{
            return 0;
        }
    }

    public function check_bill_payment_next_availability($ass_id,$year)
    {
        $this->db->select('*');
        $this->db->from('property_tax_yearly_bills');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('FinancialYear', $year);
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;
        return $query->row();
    }
    public function check_bill_payment_previous_availability($ass_id,$year)
    {
        $this->db->select('*');
        $this->db->from('property_tax_yearly_bills');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('FinancialYear', $year);
        
        $query = $this->db->get();
        
        // print_r($query->num_rows());exit;
        return $query->row();
    }
    
    public function check_flag($as_key)
    {
        $sql="SELECT * FROM `assessement` 
        WHERE `AssessmentKey` ='$as_key' AND ReAssessmentflag ='N'";

        $query=$this->db->query($sql);
                
        $if_exists = $query->num_rows();

        if($if_exists > 0){
            return 1;
        }
        else if($if_exists == 0){
            $sql = "SELECT * FROM `assessment_mutation` 
            WHERE `AssessmentKey` ='$as_key' AND ReassessFlag ='N'";

            $query=$this->db->query($sql);

            if($query->num_rows() > 0){
                return 1;
            }
            else{
                return 0;
            }
        }
    }
}
?>    