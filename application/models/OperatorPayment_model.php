<?php


	class OperatorPayment_model extends CI_Model {


	function __consturct(){
	parent::__construct();
	
	}
   


    function getBillDetailsForOnlinePayment_ASSESSMENT($holdingNo,$finYear)
    {
        $this->db->select('t1.*');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();
        
        $result = $query->row();
        
        $result->flag = $query->num_rows();
        
        
        //Q1
        if($result->Q1BillAmount==$result->Q1AmountPaid){               
            $result->q1_pay_status = "Y"; 
            $result->q1_Status_text = "Paid"; 
            $result->q1_bill_amount = "0.00";
            
        }
        else{
            $result->q1_pay_status = "N";
            $result->q1_Status_text = "Not Paid";
            $result->q1_bill_amount = $result->Q1BillAmount;
        }

        //Q2
        if($result->Q2BillAmount==$result->Q2AmountPaid){               
            $result->q2_pay_status = "Y";  
            $result->q2_Status_text = "Paid"; 
            $result->q2_bill_amount = "0.00";
            
        }
        else{
            $result->q2_pay_status = "N";
            $result->q2_Status_text = "Not Paid";
            $result->q2_bill_amount = $result->Q2BillAmount;
        }

        //Q3
        if($result->Q3BillAmount==$result->Q3AmountPaid){               
            $result->q3_pay_status = "Y";  
            $result->q3_Status_text = "Paid"; 
            $result->q3_bill_amount = "0.00";
            
        }
        else{
            $result->q3_pay_status = "N";
            $result->q3_Status_text = "Not Paid";
            $result->q3_bill_amount = $result->Q3BillAmount;
        }

        //Q4
        if($result->Q4BillAmount==$result->Q4AmountPaid){               
            $result->q4_pay_status = "Y";  
            $result->q4_Status_text = "Paid"; 
            $result->q4_bill_amount = "0.00";
            
        }
        else{
            $result->q4_pay_status = "N";
            $result->q4_Status_text = "Not Paid";
            $result->q4_bill_amount = $result->Q4BillAmount;
        }
       
        //ARREAR
        if($result->ArrearAmount==$result->ArrearAmountPaid){               
            $result->arrear_pay_status = "Y";  
            $result->arrear_status_text = "Paid";
            $result->arrear_bill_amount = "0.00";
            
        }
        else{
            $result->arrear_pay_status = "N";
            $result->arrear_status_text = "Not Paid";
            $result->arrear_bill_amount = $result->ArrearAmount;
        }
        //print_r($result->insert_flag); exit;
        return $result;

    }

    function getBillDetailsForOnlinePayment_M_ASSESSMENT($holdingNo,$finYear)
    {
        $this->db->select('t1.*');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        

        //Q1
        if($result->Q1BillAmount==$result->Q1AmountPaid){               
            $result->q1_pay_status = "Y"; 
            $result->q1_Status_text = "Paid"; 
            $result->q1_bill_amount = "0.00";
            
        }
        else{
            $result->q1_pay_status = "N";
            $result->q1_Status_text = "Not Paid";
            $result->q1_bill_amount = $result->Q1BillAmount;

        }

        //Q2
        if($result->Q2BillAmount==$result->Q2AmountPaid){               
            $result->q2_pay_status = "Y";  
            $result->q2_Status_text = "Paid"; 
            $result->q2_bill_amount = "0.00";
            
        }
        else{
            $result->q2_pay_status = "N";
            $result->q2_Status_text = "Not Paid";
            $result->q2_bill_amount = $result->Q2BillAmount;

        }

        //Q3
        if($result->Q3BillAmount==$result->Q3AmountPaid){               
            $result->q3_pay_status = "Y";  
            $result->q3_Status_text = "Paid"; 
            $result->q3_bill_amount = "0.00";
            
        }
        else{
            $result->q3_pay_status = "N";
            $result->q3_Status_text = "Not Paid";
            $result->q3_bill_amount = $result->Q3BillAmount;

        }

        //Q4
        if($result->Q4BillAmount==$result->Q4AmountPaid){               
            $result->q4_pay_status = "Y";  
            $result->q4_Status_text = "Paid"; 
            $result->q4_bill_amount = "0.00";
            
        }
        else{
            $result->q4_pay_status = "N";
            $result->q4_Status_text = "Not Paid";
            $result->q4_bill_amount = $result->Q4BillAmount;

        }
       
        //ARREAR
        if($result->ArrearAmount==$result->ArrearAmountPaid){               
            $result->arrear_pay_status = "Y";  
            $result->arrear_status_text = "Paid";
            $result->arrear_bill_amount = "0.00";

        }
        else{
            $result->arrear_pay_status = "N";
            $result->arrear_status_text = "Not Paid";
            $result->arrear_bill_amount = $result->ArrearAmount;

        }
        
        return $result;
       

    }

    
    function get_last_inserted_id($table,$data)
    {
        // print_r($table);exit;
        return $this->db->insert($table,$data);
        // return $this->db->insert_id();
    }

    function update_assessment_data($data,$asmt_key)
    {
        $this->db->where('AssessmentKey', $asmt_key);
	 $this->db->where('FinancialYear', '202223');
        $this->db->update('property_tax_yearly_bills', $data);
        
        return TRUE;
    }

     function update_ptax_data($data,$bill_id)
    {
        // print_r($data);exit;
        $this->db->where('BillId', $bill_id);
        $this->db->update('property_tax_yearly_bills', $data);
        
        return TRUE;
    }

    function get_ownername_byholding_ASSESSMENT($holdingNo)
    {
        $this->db->select('OwnerName');
        $this->db->from('assessement');
        $this->db->where('HoldingNo', $holdingNo);

        $query = $this->db->get();
        return $query->row('OwnerName');
    }
    function get_ownername_byholding_M_ASSESSMENT($holdingNo)
    {
        $this->db->select('OwnerName');
        $this->db->from('assessment_mutation');
        $this->db->where('HoldingNo', $holdingNo);

        $query = $this->db->get();
        return $query->row('OwnerName');
    }

    function get_ownername_byassessmentkey_ASSESSMENT($ass_id)
    {
        $this->db->select('OwnerName');
        $this->db->from('assessement');
        $this->db->where('AssessmentKey', $ass_id);

        $query = $this->db->get();
        return $query->row('OwnerName');
    }
    function get_ownername_byassessmentkey_M_ASSESSMENT($ass_id)
    {
        $this->db->select('OwnerName');
        $this->db->from('assessment_mutation');
        $this->db->where('AssessmentKey', $ass_id);

        $query = $this->db->get();
        return $query->row('OwnerName');
    }

    function get_ASSESSMENT_Name($holdingNo,$finYear)
    {
        
        $this->db->select('t2.OwnerName,t2.FathersName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        $result = $query->row();

        $result->flag = $query->num_rows();
        // print_r($result);exit;
        return $result;
    }

    function get_M_ASSESSMENT_Name($holdingNo,$finYear)
    {
        $this->db->select('t2.OwnerName,t2.FatherName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        return $result;
    }

    function Receipt_ASSESSMENT_Name($AssessmentKey)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $AssessmentKey);
        $this->db->where('t1.FinancialYear ', 202223);
        $query = $this->db->get();

        $result = $query->row();

        $result->flag = $query->num_rows();

        return $result;
    }

    function Receipt_M_ASSESSMENT_Name($AssessmentKey)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $AssessmentKey);
        $this->db->where('t1.FinancialYear ', 202223);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        return $result;
    }
}
   
   
?>    
