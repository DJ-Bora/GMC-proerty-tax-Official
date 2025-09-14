<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Monthly_bill_generate extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Monthly_bill_generate_model','mbgm');
        $this->load->library('session');
        
    }

    public function index()
    {
        $this->page_data['zone'] = $this->mbgm->fetch_zone();

        $this->load->view('MonthlyBillpayment', $this->page_data);
    }
    

    public function get_assessment_details()
    {
        $assmt_details= $this->mbgm->assmt_details($_POST['zone']);
        // print_r($_POST);exit;

        foreach($assmt_details as $data)
        {
            // print_r($data);exit;
            $billdetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$data->AssessmentKey' and FinancialYear='202223'")->row();
        
           // echo '<pre>';
            // print_r($billdetails);exit; 
            $amount = 0;
            

            if($billdetails->Q1BillAmount != $billdetails->Q1AmountPaid)
            {
                $amount += $billdetails->Q1BillAmount;
            }
            if($billdetails->Q2BillAmount != $billdetails->Q2AmountPaid)
            {
                $amount += $billdetails->Q2BillAmount;
            }
            if($billdetails->Q3BillAmount != $billdetails->Q3AmountPaid)
            {
                $amount += $billdetails->Q3BillAmount;
            }
            if($billdetails->Q4BillAmount != $billdetails->Q4AmountPaid)
            {
                $amount += $billdetails->Q4BillAmount;
            }
            if($billdetails->ArrearAmount != $billdetails->ArrearAmountPaid)
            {
                $amount += $billdetails->ArrearAmount;
            }
            
            $yearly_tax= $data->GeneralTax+$data->LightTax+$data->WaterTax+$data->ScavengingTax;
            
            $monthly_tax = round($yearly_tax/12);
            $first_month_tax = round($monthly_tax+$data->UrbanTax);
            // print_r($first_month_tax);exit;
            
            $bill_no=$_POST['fin_yr']."N".substr($data->Zone, 0, 1).rand(100000,999999);


            $qr_img_name=$data->AssessmentKey;
                         
            /*$qr_data="Assessment Key: ".$asmt_key->AssessmentKey."\n".
                   "Bill no: ".$asmt_key->AssessmentKey;*/

             $qr_data="https://gmcpropertytax.com/ptax/QuickPayController/index";
             
             $qr   = $this->generateQrCode($qr_data,$qr_img_name);


            
            $r_data=[

                'AssessmentKey'=>$data->AssessmentKey,
                'AssessmentKey_Old'=>$data->AssessmentKey_Old,
                'OwnerName'=>$data->OwnerName,
                'AnnualRateableValue'=>$data->GrossArv,
                'FinancialYear'=>$_POST['fin_yr'],
                'Zone'=>$data->Zone,
                'Zone_Old'=>$data->Zone_Old,
                'PropertyTax'=>$monthly_tax,
                'UrbanTax'=>+$data->UrbanTax,

                'Q1BillAmount'=>$first_month_tax,
                'Q2BillAmount'=>$monthly_tax,
                'Q3BillAmount'=>$monthly_tax,
                'Q4BillAmount'=>$monthly_tax,
                'Q5BillAmount'=>$monthly_tax,
                'Q6BillAmount'=>$monthly_tax,
                'Q7BillAmount'=>$monthly_tax,
                'Q8BillAmount'=>$monthly_tax,
                'Q9BillAmount'=>$monthly_tax,
                'Q10BillAmount'=>$monthly_tax,
                'Q11BillAmount'=>$monthly_tax,
                'Q12BillAmount'=>$monthly_tax,

                'BillNumber'=>$bill_no,

                'ArrearAmount'=>$amount,
                'TotalPenaltyAmount'=>round($amount*.1),
                // 'TotalBillAmount'=>$asmt_key->PropertyTax,
                'TotalBillAmount'=>($monthly_tax*12)+$data->UrbanTax,
                'Q1PayByDate'=>'2023-04-30',
                'Q2PayByDate'=>'2023-05-31',
                'Q3PayByDate'=>'2023-06-30',
                'Q4PayByDate'=>'2023-07-31',
                'Q5PayByDate'=>'2023-08-31',
                'Q6PayByDate'=>'2023-09-30',
                'Q7PayByDate'=>'2023-10-31',
                'Q8PayByDate'=>'2023-11-30',
                'Q9PayByDate'=>'2023-12-31',
                'Q10PayByDate'=>'2024-01-31',
                'Q11PayByDate'=>'2024-02-29',
                'Q12PayByDate'=>'2024-03-31',
                'Q1AmountPaid'=>'0.00',
                'Q2AmountPaid'=>'0.00',
                'Q3AmountPaid'=>'0.00',
                'Q4AmountPaid'=>'0.00',
                'Q5AmountPaid'=>'0.00',
                'Q6AmountPaid'=>'0.00',
                'Q7AmountPaid'=>'0.00',
                'Q8AmountPaid'=>'0.00',
                'Q9AmountPaid'=>'0.00',
                'Q10AmountPaid'=>'0.00',
                'Q11AmountPaid'=>'0.00',
                'Q12AmountPaid'=>'0.00',
                'ArrearAmountPaid'=>'0.00',
                'TotalAmountPaid'=>'0.00',
                'Q1PaidDateTime'=>'NA',
                'Q2PaidDateTime'=>'NA',
                'Q3PaidDateTime'=>'NA',
                'Q4PaidDateTime'=>'NA',
                'Q5PaidDateTime'=>'NA',
                'Q6PaidDateTime'=>'NA',
                'Q7PaidDateTime'=>'NA',
                'Q8PaidDateTime'=>'NA',
                'Q9PaidDateTime'=>'NA',
                'Q10PaidDateTime'=>'NA',
                'Q11PaidDateTime'=>'NA',
                'Q12PaidDateTime'=>'NA',
                'ArrearPaidDateTime'=>'NA',
                'GeneratedDateTime'=>'NA',
                'PaymentStatus'=>'N'
            ];
                // print_r($r_data);exit;
                // 
                
           $result = $this->mbgm->insert_into_ptax_monthly_bill($r_data); //insert into monthly bill table


           $asmt_data=[
            'LocationName'=>$data->LocationName,           
            'BuildingUsage'=>$data->BuildingUsage,           
            'HouseNo'=>$data->HouseNo,           
            'RoadNo'=>$data->RoadNo,           
            'HoldingNo'=>$data->HoldingNo,           
            'Ward'=>$data->Ward,           
            'GeneralTax'=>round(($data->GeneralTax)/12),           
            'LightTax'=>round(($data->LightTax)/12),           
            'WaterTax'=>round(($data->WaterTax)/12),
            'ScavengingTax'=>round(($data->ScavengingTax)/12),
            'qr'=>$qr['file']          
           ];
            //generate pdf
            
            
            $rcpt_data=[];
            $rcpt_data[]=array_merge($r_data,$asmt_data);



            $pdf_data['pageTitle'] = 'GMC_Ptax_Bills_'.$data->AssessmentKey;                
           $pdf_data['rcpt_data'] = $rcpt_data;
          // print_r("test1");exit;
            

            // print bills  
            $this->load->library('pdf');
            $html = $this->load->view('pdf', $pdf_data,true);
            //print_r($html);
            
            $this->pdf->createPDF($html, 'GMC_Ptax'.$bill_no, false);



            
            
            if($result > 0)
            {   
                $counter += 1;
                $msg = "Imported Successfully";
            }
            else{
                $msg = "Something went wrong 1"; 
            }
        }
        $this->session->set_flashdata('info', $counter.' Records '.$msg);
        redirect('Monthly_bill_generate/index');
    }

    public function generateQrCode($data,$qr_img_name){
        /* Load QR Code Library */
        $this->load->library('ciqrcode');
        
        /* Data */
        //$hex_data   = bin2hex($data);
        //$save_name  = $hex_data.'.png';
        $save_name  = $qr_img_name.'.png';

        /* QR Code File Directory Initialize */
        $dir = 'assets/images/qrcode/ptaxbill/';
        if (!file_exists($dir)) {
            //mkdir($dir, 0775, true);
        }

        /* QR Configuration  */
        $config['cacheable']    = true;
        $config['imagedir']     = $dir;
        $config['quality']      = true;
        $config['size']         = '1024';
        $config['black']        = array(255,255,255);
        $config['white']        = array(255,255,255);
        $this->ciqrcode->initialize($config);
  
        /* QR Data  */
        $params['data']     = $data;
        $params['level']    = 'L';
        $params['size']     = 10;
        $params['savename'] = FCPATH.$config['imagedir']. $save_name;
        
        $this->ciqrcode->generate($params);
        /* Return Data */
        $return = array(
            'content' => $data,
            'file'    => $dir. $save_name
        );
        return $return;
    } 
}


   