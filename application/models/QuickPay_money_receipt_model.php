<?php

class QuickPay_money_receipt_model extends CI_Model 
{

    function __consturct()
    {
        parent::__construct();
    }

    public function check_payment($ass_id)
    {
        $this->db->select('*');
        $this->db->from('property_tax_yearly_bills');
        $this->db->where('AssessmentKey ', $ass_id);
        $this->db->where('FinancialYear ', '202223');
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










    // public function check_payment($ass_id)
    // {
    //     $this->db->select('*');
    //     $this->db->from('bill_payments_2009_10');
    //     $this->db->where('AssessmentKey', $ass_id);
    //     $this->db->where('Year', '202223');
    //     $this->db->order_by("PaymentId", "DESC");
        
    //     $query = $this->db->get();
        
    //     // print_r($query->num_rows());exit;
    //     return $query->row();
    // }
   
    public function Receipt_details($ass_id)
    {
        // print_r($ass_id);exit;
        $this->db->select('t1.*, t2.*');
        $this->db->from('assessement t1');
        $this->db->join('assesse t2', 't2.AssesseId = t1.AssesseId');
        $this->db->where('t1.AssessmentKey', $ass_id);

        // print_r($this->db->get_compiled_select());exit;
       
        $query = $this->db->get();
         
        return $query->row();
    }

}
?>    