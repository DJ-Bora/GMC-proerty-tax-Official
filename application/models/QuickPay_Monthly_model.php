<?php


    class QuickPay_Monthly_model extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }
   


    function getBillDetailsForOnlinePayment_ASSESSMENT($holdingNo,$finYear)
    {
        $this->db->select('t1.*');
        $this->db->from('property_tax_monthly_bills t1');
       $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
       $this->db->where('t2.HoldingNo ', $holdingNo);
        // $this->db->like('t1.AssessmentKey', $holdingNo);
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
        //Q5
        if($result->Q5BillAmount==$result->Q5AmountPaid){               
            $result->q5_pay_status = "Y";  
            $result->q5_Status_text = "Paid"; 
            $result->q5_bill_amount = "0.00";
            
        }
        else{
            $result->q5_pay_status = "N";
            $result->q5_Status_text = "Not Paid";
            $result->q5_bill_amount = $result->Q5BillAmount;
        }
        //Q6
        if($result->Q6BillAmount==$result->Q6AmountPaid){               
            $result->q6_pay_status = "Y";  
            $result->q6_Status_text = "Paid"; 
            $result->q6_bill_amount = "0.00";
            
        }
        else{
            $result->q6_pay_status = "N";
            $result->q6_Status_text = "Not Paid";
            $result->q6_bill_amount = $result->Q6BillAmount;
        }
        //Q7
        if($result->Q7BillAmount==$result->Q7AmountPaid){               
            $result->q7_pay_status = "Y";  
            $result->q7_Status_text = "Paid"; 
            $result->q7_bill_amount = "0.00";
            
        }
        else{
            $result->q7_pay_status = "N";
            $result->q7_Status_text = "Not Paid";
            $result->q7_bill_amount = $result->Q7BillAmount;
        }
        //Q4
        if($result->Q8BillAmount==$result->Q8AmountPaid){               
            $result->q8_pay_status = "Y";  
            $result->q8_Status_text = "Paid"; 
            $result->q8_bill_amount = "0.00";
            
        }
        else{
            $result->q8_pay_status = "N";
            $result->q8_Status_text = "Not Paid";
            $result->q8_bill_amount = $result->Q8BillAmount;
        }
        //Q9
        if($result->Q9BillAmount==$result->Q9AmountPaid){               
            $result->q9_pay_status = "Y";  
            $result->q9_Status_text = "Paid"; 
            $result->q9_bill_amount = "0.00";
            
        }
        else{
            $result->q9_pay_status = "N";
            $result->q9_Status_text = "Not Paid";
            $result->q9_bill_amount = $result->Q9BillAmount;
        }
        //Q10
        if($result->Q10BillAmount==$result->Q10AmountPaid){               
            $result->q10_pay_status = "Y";  
            $result->q10_Status_text = "Paid"; 
            $result->q10_bill_amount = "0.00";
            
        }
        else{
            $result->q10_pay_status = "N";
            $result->q10_Status_text = "Not Paid";
            $result->q10_bill_amount = $result->Q10BillAmount;
        }
        //Q11
        if($result->Q11BillAmount==$result->Q11AmountPaid){               
            $result->q11_pay_status = "Y";  
            $result->q11_Status_text = "Paid"; 
            $result->q11_bill_amount = "0.00";
            
        }
        else{
            $result->q11_pay_status = "N";
            $result->q11_Status_text = "Not Paid";
            $result->q11_bill_amount = $result->Q11BillAmount;
        }
        //Q12
        if($result->Q12BillAmount==$result->Q12AmountPaid){               
            $result->q12_pay_status = "Y";  
            $result->q12_Status_text = "Paid"; 
            $result->q12_bill_amount = "0.00";
            
        }
        else{
            $result->q12_pay_status = "N";
            $result->q12_Status_text = "Not Paid";
            $result->q12_bill_amount = $result->Q12BillAmount;
        }
       
        //ARREAR
        if($result->ArrearAmount==$result->ArrearAmountPaid){               
            $result->arrear_pay_status = "Y";  
            $result->arrear_status_text = "Paid";
            $result->arrear_bill_amount = "0.00";

            $result->arrear_discount = 0;
            
        }
        else{
            $result->arrear_pay_status = "N";
            $result->arrear_status_text = "Not Paid";
            $result->arrear_bill_amount = $result->ArrearAmount;

            //get all fy arrear info
            $arrear_yrly_info=$this->getYearWiseArearBill($result->AssessmentKey);


           // var_dump($arrear_yrly_info['arr_fr_discount']);exit;

            $dis_info=$this->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);
            // print_r($dis_info);exit;
            $result->arr_fr_discount = $arrear_yrly_info['arr_fr_discount'];
            $result->arrear_discount = $dis_info['dis_arrear_amount'];
            $result->coupon_info = $dis_info['coupon_info'];
            $result->arrear_yrly_info = $arrear_yrly_info['arr_yrly_data'];
        }
        //print_r($result->insert_flag); exit;
        return $result;
    }



    public  function getYearWiseArearBill($AssessmentKey)
    {
        
        $this->db->select('t1.`FinancialYear`,t1.`ArrearAmount`,t1.`ArrearAmountPaid`');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->where('t1.AssessmentKey ', $AssessmentKey);
        $this->db->order_by('t1.FinancialYear ', ASC);

        $query = $this->db->get();

        $result=$query->result();

        $arr_fr_discount=0;
        $arr_202021=0;
        $arr_paid_202021=0;
        $arr_202122=0;
        $arr_paid_202122=0;
        $arr_202223=0;
        $arr_paid_202223=0;

        $response[]='';

        foreach ($result as $res) {
            if($res->FinancialYear=='202021'){
                $arr_202021=$res->ArrearAmount;
                $arr_paid_202021=$res->ArrearAmountPaid;
            } 
            if($res->FinancialYear=='202122'){
                $arr_202122=$res->ArrearAmount;
                $arr_paid_202122=$res->ArrearAmountPaid;
            } 
            if($res->FinancialYear=='202223'){
                $arr_202223=$res->ArrearAmount;
                $arr_paid_202223=$res->ArrearAmountPaid;
            }            
        }

        //print_r($arr_202122);exit;

        if($arr_202122!=0 && $arr_paid_202122==0 && $arr_paid_202021==0){
                $arr_fr_discount=$arr_202021;
            } 
             
        $response['arr_yrly_data']=$result;
        $response['arr_fr_discount']=$arr_fr_discount;

        return $response;
    }

    public  function getDicountedArearBill($ArrearAmount)
    {
        $dis_arrear_amount=0;
        $response[]='';
        $date = date('Y-m-d');
        $this->db->select('t1.*');
        $this->db->from('ptax_coupon t1');
        $this->db->where("'$date' BETWEEN t1.valid_from AND t1.valid_to");
        $this->db->where('t1.status ', 1);

        $query = $this->db->get();

        if($query->num_rows()>0)
        {
            $dis_percent = $query->row()->dicount_amount;

            // $dis_arrear_amount = ($ArrearAmount*$dis_percent)/100;
            $dis_arrear_amount = $ArrearAmount-(($ArrearAmount*$dis_percent)/100);

            $response['coupon_info']= $query->result();
        }

        $response['dis_arrear_amount']=$dis_arrear_amount;

        return $response;
    }


    function getBillDetailsForOnlinePayment_M_ASSESSMENT($holdingNo,$finYear)
    {
        // $this->db->select('t1.*');
        // $this->db->from('property_tax_yearly_bills t1');
        // $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        // $this->db->where('t2.HoldingNo ', $holdingNo);
        // $this->db->where('t1.FinancialYear ', $finYear);

        $this->db->select('t1.*');
        $this->db->from('property_tax_yearly_bills t1');
       // $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
       // $this->db->where('t2.HoldingNo ', $holdingNo);
         $this->db->like('t1.AssessmentKey', $holdingNo);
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
        //Q5
        if($result->Q5BillAmount==$result->Q5AmountPaid){               
            $result->q5_pay_status = "Y";  
            $result->q5_Status_text = "Paid"; 
            $result->q5_bill_amount = "0.00";
            
        }
        else{
            $result->q5_pay_status = "N";
            $result->q5_Status_text = "Not Paid";
            $result->q5_bill_amount = $result->Q5BillAmount;

        }
        //Q6
        if($result->Q6BillAmount==$result->Q6AmountPaid){               
            $result->q6_pay_status = "Y";  
            $result->q6_Status_text = "Paid"; 
            $result->q6_bill_amount = "0.00";
            
        }
        else{
            $result->q6_pay_status = "N";
            $result->q6_Status_text = "Not Paid";
            $result->q6_bill_amount = $result->Q6BillAmount;

        }
        //Q7
        if($result->Q7BillAmount==$result->Q7AmountPaid){               
            $result->q7_pay_status = "Y";  
            $result->q7_Status_text = "Paid"; 
            $result->q7_bill_amount = "0.00";
            
        }
        else{
            $result->q7_pay_status = "N";
            $result->q7_Status_text = "Not Paid";
            $result->q7_bill_amount = $result->Q7BillAmount;

        }
        //Q8
        if($result->Q8BillAmount==$result->Q8AmountPaid){               
            $result->q8_pay_status = "Y";  
            $result->q8_Status_text = "Paid"; 
            $result->q8_bill_amount = "0.00";
            
        }
        else{
            $result->q8_pay_status = "N";
            $result->q8_Status_text = "Not Paid";
            $result->q8_bill_amount = $result->Q8BillAmount;

        }
        //Q9
        if($result->Q9BillAmount==$result->Q9AmountPaid){               
            $result->q9_pay_status = "Y";  
            $result->q9_Status_text = "Paid"; 
            $result->q9_bill_amount = "0.00";
            
        }
        else{
            $result->q9_pay_status = "N";
            $result->q9_Status_text = "Not Paid";
            $result->q9_bill_amount = $result->Q9BillAmount;

        }
        //Q10
        if($result->Q10BillAmount==$result->Q10AmountPaid){               
            $result->q10_pay_status = "Y";  
            $result->q10_Status_text = "Paid"; 
            $result->q10_bill_amount = "0.00";
            
        }
        else{
            $result->q10_pay_status = "N";
            $result->q10_Status_text = "Not Paid";
            $result->q10_bill_amount = $result->Q10BillAmount;

        }
        //Q11
        if($result->Q11BillAmount==$result->Q11AmountPaid){               
            $result->q11_pay_status = "Y";  
            $result->q11_Status_text = "Paid"; 
            $result->q11_bill_amount = "0.00";
            
        }
        else{
            $result->q11_pay_status = "N";
            $result->q11_Status_text = "Not Paid";
            $result->q11_bill_amount = $result->Q11BillAmount;

        }
        //Q12
        if($result->Q12BillAmount==$result->Q12AmountPaid){               
            $result->q12_pay_status = "Y";  
            $result->q12_Status_text = "Paid"; 
            $result->q12_bill_amount = "0.00";
            
        }
        else{
            $result->q12_pay_status = "N";
            $result->q12_Status_text = "Not Paid";
            $result->q12_bill_amount = $result->Q12BillAmount;

        }
       
        //ARREAR
        if($result->ArrearAmount==$result->ArrearAmountPaid){               
            $result->arrear_pay_status = "Y";  
            $result->arrear_status_text = "Paid";
            $result->arrear_bill_amount = "0.00";

            $result->arrear_discount = 0;
            
        }
        else{
            $result->arrear_pay_status = "N";
            $result->arrear_status_text = "Not Paid";
            $result->arrear_bill_amount = $result->ArrearAmount;

             //get all fy arrear info
             $arrear_yrly_info=$this->getYearWiseArearBill($result->AssessmentKey);


            // var_dump($arrear_yrly_info['arr_fr_discount']);exit;

             $dis_info=$this->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);
             // print_r($dis_info);exit;
             $result->arr_fr_discount = $arrear_yrly_info['arr_fr_discount'];
             $result->arrear_discount = $dis_info['dis_arrear_amount'];
             $result->coupon_info = $dis_info['coupon_info'];
             $result->arrear_yrly_info = $arrear_yrly_info['arr_yrly_data'];

           
        }
        
        return $result;
       

    }



    function get_last_inserted_id($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }
    function update_ptax_data($data,$bill_id)
    {
        $this->db->where('BillId', $bill_id);
        $this->db->update('property_tax_yearly_bills', $data);
        
        return TRUE;
    }

    function insert_Coupon_data($table,$data)
    {
        // print_r($table);exit;
        return $this->db->insert($table,$data);
    }

    function check_prn($prn)
    {
        $this->db->select('*');
        $this->db->from('bill_payments_2009_10');
        $this->db->where('Prn', $prn);

        $query = $this->db->get();

        if($query->num_rows()>0)
        {
            return TRUE;
        }
        else{
            return FALSE;
        }
        
    }
    //Owner Name display Quick Pay
    function get_ASSESSMENT_Name($holdingNo,$finYear)
    {
        // $this->db->select('t2.OwnerName');
        // $this->db->from('property_tax_yearly_bills t1');
        // $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        // $this->db->where('t2.HoldingNo ', $holdingNo);
        // $this->db->where('t1.FinancialYear ', $finYear);
         $this->db->select('t1.OwnerName, t1.FathersName');
        $this->db->from('assessement t1');
       // $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t1.HoldingNo ', $holdingNo);
        // $this->db->like('t1.AssessmentKey', $holdingNo);
       // $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        $result = $query->row();

        $result->flag = $query->num_rows();

        return $result;
    }

    function get_M_ASSESSMENT_Name($holdingNo,$finYear)
    {
        $this->db->select('t2.OwnerName, t2.FatherName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.HoldingNo ', $holdingNo);
        $this->db->where('t1.FinancialYear ', $finYear);
        
        // $this->db->select('t1.OwnerName');
        // $this->db->from('assessment_mutation t1');
        // //$this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        // $this->db->where('t1.HoldingNo ', $holdingNo);
        // //$this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        return $result;
    }

    function Receipt_ASSESSMENT_Name($AssessmentKey,$finYear)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessement t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $AssessmentKey);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        $result = $query->row();

        $result->flag = $query->num_rows();

        return $result;
    }

    function Receipt_M_ASSESSMENT_Name($AssessmentKey,$finYear)
    {
        $this->db->select('t2.OwnerName');
        $this->db->from('property_tax_yearly_bills t1');
        $this->db->join('assessment_mutation t2', 't1.AssessmentKey = t2.AssessmentKey', 'inner');
        $this->db->where('t2.AssessmentKey ', $AssessmentKey);
        $this->db->where('t1.FinancialYear ', $finYear);
        $query = $this->db->get();

        
        $result = $query->row();
        
        $result->flag = $query->num_rows();

        return $result;
    }

    function insert_apdcl_consumer_no($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }

    function insert_sending_data($table,$data)
    {
        // print_r($table);exit;
        return $this->db->insert($table,$data);
        // return $this->db->insert_id();
    }

    function inserted_arrear_ditails($table,$data)
    {
        // print_r($table);exit;
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }

    function check_paid_or_not($ass_id,$amount)
    {
        // print_r($ass_id);exit;
        $this->db->select('*');
        $this->db->from('assessment_arrear_201920');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('arrear_201920', $amount);

        $query = $this->db->get();

        if($query->num_rows() >0)
        {
            return 1;
        }
        else{
            return 0;
        }
    }

    function check_exist_or_not($ass_id,$amount)
    {
        // print_r($ass_id);exit;
        $this->db->select('*');
        $this->db->from('assessment_arrear_201920');
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('arrear_paid', $amount);

        $query = $this->db->get();

        // print_r($query->num_rows());exit;
        if($query->num_rows()> 0)
        {
            return 1;
        }
        else{
            return 0;
        }
    }

    function update_arrear_data($ass_id,$arrear_data,$finYear)
    {
        $this->db->where('AssessmentKey', $ass_id);
        $this->db->where('FinancialYear', $finYear);
        $this->db->update('property_tax_yearly_bills', $arrear_data);
        
        return TRUE;
    }
}
   
   
?>    