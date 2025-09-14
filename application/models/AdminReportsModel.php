<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminReportsModel extends Ci_Model {

	

	public function __construct()
	{
		parent::__construct();
	}

	
	public function getAssessmentRecord($date)
    {
        // print_r($date);exit;
        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.DateOfAssessment', $date);
       // $this->db->where('t1.GeneralFlag', 'SELF');
       // $this->db->limit(10);
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();
         $i=0;
         foreach ($result as $res) {
             if($res->GeneralFlag=='SELF' || $res->GeneralFlag=='SRO'){

                $zone_short ='';
                switch ($res->Zone) {
                    case 'Central':
                        $zone_short ='CZ';
                        break;
                    case 'Dispur':
                        $zone_short ='DZ';
                        break;
                    case 'East':
                        $zone_short ='EZ';
                        break;
                    case 'Lokhra':
                        $zone_short ='LZ';
                        break;
                    case 'South':
                        $zone_short ='SZ';
                        break;
                    case 'West':
                        $zone_short ='WZ';
                        break;
                    
                    default:
                        break;
                }

                $result[$i]->ref_no='GMC/'.$zone_short.'/'.$res->UniqueNo;
             }
             $i++;             
         }

         //var_dump($result);exit;  
        
         return $result;
    }


	public function getSelfAssessmentRecord($date)
    {
        // print_r($date);exit;
        $this->db->select('t1.*');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.DateOfAssessment', $date);
        $this->db->where('t1.GeneralFlag', 'SELF');
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();
         
         //var_dump($result);exit;  
        
         return $result;
    }


    //for payment records

    public function getAssessmentPayRecord($date)
    {
        // print_r($date);exit;
        $this->db->select('t1.*,t2.`PaymentMode`,t2.`AmountPaid` as TotAmountPaid,t2.`BillAmount` as TotBillAmtPay , t1.zone as asmt_zone');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->like('t2.ReceivedDateTime', $date);
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();         
         //var_dump($result);exit;  

         $i=0;
         foreach ($result as $res) {
             if($res->GeneralFlag=='SELF' || $record->GeneralFlag=='SRO'){

                $zone_short ='';
                switch ($res->asmt_zone) {
                    case 'Central':
                        $zone_short ='CZ';
                        break;
                    case 'Dispur':
                        $zone_short ='DZ';
                        break;
                    case 'East':
                        $zone_short ='EZ';
                        break;
                    case 'Lokhra':
                        $zone_short ='LZ';
                        break;
                    case 'South':
                        $zone_short ='SZ';
                        break;
                    case 'West':
                        $zone_short ='WZ';
                        break;
                    
                    default:
                        break;
                }

                $result[$i]->ref_no='GMC/'.$zone_short.'/'.$res->UniqueNo;
             }
             $i++;             
         }


        
         return $result;
    }


    public function getSelfAssessmentPayRecord($date)
    {
        // print_r($date);exit;
        $this->db->select('t1.*,t2.`PaymentMode`,t2.`AmountPaid` as TotAmountPaid, t2.`BillAmount` as TotBillAmtPay');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.GeneralFlag', 'SELF');
        $this->db->like('t2.ReceivedDateTime', $date);
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();



         
         //var_dump($result);exit;  
        
         return $result;
    }



    public function getAllPayRecordByDate($date)
    {
        // print_r($date);exit;
        $this->db->select('`t2`.`PaymentMode`, SUM(`t2`.`AmountPaid`) AS `TotAmountPaid`, SUM(`t2`.`BillAmount`)AS `TotBillAmtPay` ,COUNT(*) AS trans_nos');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->like('t2.ReceivedDateTime', $date);
        $this->db->group_by('t2.`PaymentMode`');
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();         
         //var_dump($result);exit;  


        
         return $result;
    }



        public function getAssessmentRecordByRange($frmDate,$toDate)
        {
            // print_r($date);exit;
            $this->db->select('t1.*');
            $this->db->from('assessement t1');
            $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
            //$this->db->where('t1.DateOfAssessment', $date);
            $this->db->where("t1.DateOfAssessment BETWEEN '$frmDate' AND '$toDate'");
           // $this->db->where('t1.GeneralFlag', 'SELF');
           // $this->db->limit(10);
            
            // print_r($this->db->get_compiled_select());exit; 
             $query = $this->db->get();
             
             $result = $query->result();
             $i=0;
             foreach ($result as $res) {
                 if($res->GeneralFlag=='SELF' || $record->GeneralFlag=='SRO'){

                    $zone_short ='';
                    switch ($res->Zone) {
                        case 'Central':
                            $zone_short ='CZ';
                            break;
                        case 'Dispur':
                            $zone_short ='DZ';
                            break;
                        case 'East':
                            $zone_short ='EZ';
                            break;
                        case 'Lokhra':
                            $zone_short ='LZ';
                            break;
                        case 'South':
                            $zone_short ='SZ';
                            break;
                        case 'West':
                            $zone_short ='WZ';
                            break;
                        
                        default:
                            break;
                    }

                    $result[$i]->ref_no='GMC/'.$zone_short.'/'.$res->UniqueNo;
                 }
                 $i++;             
             }

             //var_dump($result);exit;  
            
             return $result;
        }


            public function getSelfAssessmentRecordByRange($frmDate,$toDate)
            {
                // print_r($date);exit;
                $this->db->select('t1.*');
                $this->db->from('assessement t1');
                $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
                $this->db->where("t1.DateOfAssessment BETWEEN '$frmDate' AND '$toDate'");
                $this->db->where('t1.GeneralFlag', 'SELF');
                
                // print_r($this->db->get_compiled_select());exit; 
                 $query = $this->db->get();
                 
                 $result = $query->result();
                 
                 //var_dump($result);exit;  
                
                 return $result;
            }





     public function getAssessmentPayRecordByRange($frmDate,$toDate)
    {
        // print_r($date);exit;
        $this->db->select('t1.*,t2.`PaymentMode`,t2.`AmountPaid` as TotAmountPaid,t2.`BillAmount` as TotBillAmtPay,t1.zone as asmt_zone ');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
       // $this->db->like('t2.ReceivedDateTime', $date);
        $this->db->where("t2.ReceivedDateTime BETWEEN '$frmDate' AND '$toDate'");
        
       //  print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();


         $result = $query->result();
         $i=0;
         foreach ($result as $res) {
             if($res->GeneralFlag=='SELF' || $record->GeneralFlag=='SRO'){

                $zone_short ='';
                switch ($res->asmt_zone) {
                    case 'Central':
                        $zone_short ='CZ';
                        break;
                    case 'Dispur':
                        $zone_short ='DZ';
                        break;
                    case 'East':
                        $zone_short ='EZ';
                        break;
                    case 'Lokhra':
                        $zone_short ='LZ';
                        break;
                    case 'South':
                        $zone_short ='SZ';
                        break;
                    case 'West':
                        $zone_short ='WZ';
                        break;
                    
                    default:
                        break;
                }

                $result[$i]->ref_no='GMC/'.$zone_short.'/'.$res->UniqueNo;
             }
             $i++;             
         }


         
         $result = $query->result();         
         //var_dump($result);exit;  


        
         return $result;
    }


    public function getSelfAssessmentPayRecordByRange($frmDate,$toDate)
    {
        // print_r($date);exit;
        $this->db->select('t1.*,t2.`PaymentMode`,t2.`AmountPaid` as TotAmountPaid, t2.`BillAmount` as TotBillAmtPay');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
        $this->db->where('t1.GeneralFlag', 'SELF');
      //  $this->db->like('t2.ReceivedDateTime', $date);

        $this->db->where("t2.ReceivedDateTime BETWEEN '$frmDate' AND '$toDate'");
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();

         
         //var_dump($result);exit;  
        
         return $result;
    }


    public function getAllPayRecordByRange($frmDate,$toDate)
    {
        // print_r($date);exit;
        $this->db->select('`t2`.`PaymentMode`, SUM(`t2`.`AmountPaid`) AS `TotAmountPaid`, SUM(`t2`.`BillAmount`)AS `TotBillAmtPay` ,COUNT(*) AS trans_nos');
        $this->db->from('assessement t1');
        $this->db->join('bill_payments_2009_10 t2', 't2.AssessmentKey = t1.AssessmentKey');
       $this->db->where("t2.ReceivedDateTime BETWEEN '$frmDate' AND '$toDate'");
        $this->db->group_by('t2.`PaymentMode`');
        
        // print_r($this->db->get_compiled_select());exit; 
         $query = $this->db->get();
         
         $result = $query->result();         
         //var_dump($result);exit;  


        
         return $result;
    }


}

/* End of file Roles_model.php */
/* Location: ./application/models/Roles_model.php */