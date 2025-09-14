<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class QuickPay_Monthly_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('QuickPay_Monthly_model','qpay');
        $this->load->library('session');
        
    }

    public function index()
    {
        $this->load->view('userOnline_2ndPayment', $this->page_data);
    }
    // public function index()
    // {
    //     $this->load->view('userOnlinePayment_apdcl_connect', $this->page_data);
    //     // $this->load->view('userOnlinePayment', $this->page_data);
    // }
    // public function userOnlinePayment()
    // {
    //     // print_r($_POST);exit;
    //      $data =array(
    //         'AssessmentKey'         =>$_POST['assessment_id'],
    //         'apdcl_consumer_id'     =>$_POST['apdcl_consumer_id'],
    //         'apdcl_consumer_id2'     =>$_POST['apdcl_consumer_id1'],
    //         'apdcl_consumer_id3'     =>$_POST['apdcl_consumer_id2'],
    //         'apdcl_consumer_id4'     =>$_POST['apdcl_consumer_id3'],
    //         'apdcl_consumer_id5'     =>$_POST['apdcl_consumer_id4']
    //     );

    //     $result = $this->qpay->insert_apdcl_consumer_no("ptax_apdcl_consumer",$data);

    //     $this->load->view('userOnlinePayment', $this->page_data);
    // }

    public function GetBillDetailsForOnlinePayment()
    {
        // print_r($_POST);exit;
        extract($_POST);

        $holdingNo=$this->input->post('holdingNo');
        
        
        $finYear='202324';

        $billDetails = $this->qpay->getBillDetailsForOnlinePayment_ASSESSMENT($holdingNo,$finYear);// FROM ASSESSMENT TABLE
         $name = $this->qpay->get_ASSESSMENT_Name($holdingNo,$finYear);

        //print_r($billDetails); exit;
        
        if($billDetails->flag != 1){
            $billDetails = $this->qpay->getBillDetailsForOnlinePayment_M_ASSESSMENT($holdingNo,$finYear);// FROM ASSESSMENT MUTATION TABLE

             $name = $this->qpay->get_M_ASSESSMENT_Name($holdingNo,$finYear);// FROM ASSESSMENT MUTATION TABLE
             
             $this->page_data['name']=$name->OwnerName;
              $this->page_data['fname']=$name->FatherName;

        }
        else{
            $this->page_data['name']=$name->OwnerName;
            $this->page_data['fname']=$name->FathersName;
        }
        
        $amount = round($billDetails->arrear_discount);
        $check_paid_or_not = $this->qpay->check_paid_or_not($billDetails->AssessmentKey,$amount);
        
        // print_r($check_paid_or_not);exit;
        if($billDetails->arr_fr_discount > 0){
             if($check_paid_or_not > 0)
            {
                $arrear_status_text_2019 = 'Paid';
            }
            else
            {
                $arrear_status_text_2019 ='Not Paid';
            }
        }
        else{
            $arrear_status_text_2019 = 'Paid';
        }

        $this->page_data['bill']=$billDetails;
        $this->page_data['name']=$name->OwnerName;

        $this->page_data['check_paid_or_not']=$check_paid_or_not;
        $this->page_data['arrear_status_text_2019']=$arrear_status_text_2019;
        
        
        if($billDetails->flag !=1)
        {
            $this->index();
        }
        else
        {
            $this->load->view('UserOnlineMonthlyPayments', $this->page_data);
        }

       // print_r("expression".$holdingNo);exit;


    }


    
        public function getZwiseWards($z_id)
    {
        $data['wards']=$this->gbm->getZwiseWards($z_id);
        $output = '';
        $output = $this->load->view('bill_generate/fetch_zone_wards',$data,true);

        echo json_encode($output);

    }


    public function generateWardwiseBill()
    {
        extract($_POST);
        // exit;

        $g_zone=$this->input->post('g_zone');
        $g_zone_hid=$this->input->post('g_zone_hid');
        $g_ward=$this->input->post('g_ward');
        $g_finyear=$this->input->post('g_finyear');
        $g_no_bills=$this->input->post('g_no_bills');

        //get assesse

        $asmt_keys=$this->gbm->getAssesse($g_zone_hid,$g_ward,$g_no_bills);
        $pdf_counter=$this->gbm->getAssessePdfCount($g_zone_hid,$g_ward,$g_no_bills);
        $i=0;

        //print_r($g_zone_hid."   ".$g_ward."      ".$pdf_counter);



         
        foreach ($asmt_keys as $asmt_keys => $asmt_key) {
           // print_r("BILL   ".$i);

                    if($i<=$g_no_bills && $i<=100){
                       // print_r("Within Range   ".$i);

                         $qr_img_name=$asmt_key->AssessmentKey;
                         
                        /*$qr_data="Assessment Key: ".$asmt_key->AssessmentKey."\n".
                               "Bill no: ".$asmt_key->AssessmentKey;*/

                         $qr_data="https://ptax.gmcassam.in:8443/GMCPortal/GetBillDetailsForOnlinePayment/?type=pay&holdingNo=".$asmt_key->HoldingNo."&qrpay=1";
                         
                         $qr   = $this->generateQrCode($qr_data,$qr_img_name);

                         //set ptax data
                         $UrbanTax1='0.00';

                         $sl_no=sprintf('%05s', $pdf_counter);

                         $bill_no='202223'.substr($g_zone_hid, 0, 1).$g_ward.$sl_no;
                         $i++;
                         $pdf_counter++;

                        // $bill_no=$asmt_key->BillNumber;

                         $prev_fin_yr='202122';

                         $arrearAmount=$this->gbm->getArrearAmount($asmt_key->AssessmentKey,$prev_fin_yr);

                        // exit;
                         
                         $r_data=[
                             'LocationName'=>$asmt_key->LocationName,
                             'BuildingUsage'=>$asmt_key->BuildingUsage,
                             'HouseNo'=>$asmt_key->HouseNo,
                             'RoadNo'=>$asmt_key->RoadNo,
                             'Ward'=>$asmt_key->Ward,
                             'Ward_Old'=>$asmt_key->Ward_Old,
                             'HoldingNo'=>$asmt_key->HoldingNo,
                             'HoldingNo_Old'=>$asmt_key->HoldingNo_Old,
                             'AssessmentKey_Old'=>$asmt_key->AssessmentKey_Old,
                             'OldBillNo'=>$asmt_key->AssessmentKey,


                               'AssessmentKey'=>$asmt_key->AssessmentKey,
                                 'AssessmentKey_Old'=>$asmt_key->AssessmentKey_Old,
                                 'OwnerName'=>$asmt_key->OwnerName,
                                 'AnnualRateableValue'=>$asmt_key->GrossArv,
                                 'FinancialYear'=>$g_finyear,
                                 'Zone'=>$g_zone_hid,
                                 'Zone_Old'=>$asmt_key->Zone_Old,
                                 'PropertyTax'=>$asmt_key->PropertyTax,
                                 'UrbanTax'=>$asmt_key->UrbanTax,
                                 'UrbanTax1'=>'0.00',
                                 
                                 'LightTax'=>$asmt_key->LightTax,
                                 'WaterTax'=>$asmt_key->WaterTax,
                                 'ScavengingTax'=>$asmt_key->ScavengingTax,
                                 'GeneralTax'=>$asmt_key->GeneralTax,

                                 'Q1BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->UrbanTax+$asmt_key->ScavengingTax,
                                 'Q2BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q3BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q4BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q5BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q6BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q7BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q8BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q9BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q10BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q11BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q12BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,

                                 'BillNumber'=>$bill_no,
                                //  'BillDate'=>'01-04-2023',


                                 'ArrearAmount'=>$arrearAmount,
                                 'Penalty'=>$arrearAmount*.01,
                                 'TotalBillAmount'=>$asmt_key->PropertyTax,
                                 'TotalPenaltyAmount'=>$asmt_key->PropertyTax,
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
                                 'PaymentStatus'=>'N',

                             'qr'=>$qr['file']
                         ];

                        

                         $rcpt_data=[];
                         $rcpt_data[]=$r_data;
                         $data['pageTitle'] = 'GMC_Ptax_Bills_'.$g_zone_hid.'_'.$g_ward;                
                         $data['rcpt_data'] = $rcpt_data;
                        
                        //check whether pdfGen flag
                        if($this->gbm->checkPdfFlag($asmt_key->AssessmentKey,$g_finyear)==0){

                        //insert update ptax pdfGen flag data
                        
                        $assmtEntry=$this->gbm->updateAssmtData($asmt_key->AssessmentKey,$g_finyear);
                        $ptaxEntry=$this->gbm->updatePtaxData($asmt_key->AssessmentKey,$g_finyear,$bill_no);

                        // print bills  
                        $this->load->library('pdf');
                        $html = $this->load->view('bill_generate/pdf', $data,true);
                        //print_r($html);
                        $this->pdf->createPDF($html, 'GMC_Ptax'.$bill_no, false);

                        }

                    }

                    else{
                        exit;
                       // redirect('GenerateBill');
                    }                                        

                }
       
        redirect('GenerateBill');


    }


    public function generateQrCode($data,$qr_img_name)
    {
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

    public function OnlineBill_Monthly_DeskPayment()
    {
        // print_r($_POST);exit;
        extract($_POST);
        
        $billDetails = array(
            'bill_no'       =>$bill_no,
            'assessment_id' =>$assessment_id,
            'Q1Amt' =>$Q1Amt,
            'Q2Amt' =>$Q2Amt,
            'Q3Amt' =>$Q3Amt,
            'Q4Amt' =>$Q4Amt,
            'Q5Amt' =>$Q5Amt,
            'Q6Amt' =>$Q6Amt,
            'Q7Amt' =>$Q7Amt,
            'Q8Amt' =>$Q8Amt,
            'Q9Amt' =>$Q9Amt,
            'Q10Amt' =>$Q10Amt,
            'Q11Amt' =>$Q11Amt,

            'Q12Amt' =>$Q12Amt,
            'arrearamount' =>$arrearAmount,
            'penaltyamount' =>$setPenalty,

            'arrearamount_2019' =>$arrearAmount_201920,
            'penaltyamount_2019' =>$penaltyAmountRO__201920,

            'totalamount' =>$amount,
        );
        $data =array(
                    'AssessmentKey'         =>$_POST['assessment_id'],
                    'apdcl_consumer_id'     =>$apdcl_consumer_id,
                    'apdcl_consumer_id2'     =>$apdcl_consumer_id1,
                    'apdcl_consumer_id3'     =>$apdcl_consumer_id2,
                    'apdcl_consumer_id4'     =>$apdcl_consumer_id3,
                    'apdcl_consumer_id5'     =>$apdcl_consumer_id4
                );
        
        $result = $this->qpay->insert_apdcl_consumer_no("ptax_apdcl_consumer",$data);
        // print_r($billDetails);exit;
        
        $Quarter=0;

        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00 && $arrearAmount == 0.00)
        {
            $Quarter = 7;
        }
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00 && $arrearAmount != 0.00)
        {
            $Quarter = 6;
        }
        if($Q1Amt != 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 1;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 2;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }
        if($Q1Amt != 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }

        //Q2
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt == 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 2;
        }
        //Q3
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }

        //Q4
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt == 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }

        // Q2 + Q3
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt == 0.00)
        {
            $Quarter = 3;
        }
        // Q2 + Q3 + Q4
        if($Q1Amt == 0.00 && $Q2Amt != 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }
        
        //Q3 + Q4
        if($Q1Amt == 0.00 && $Q2Amt == 0.00 && $Q3Amt != 0.00 && $Q4Amt != 0.00)
        {
            $Quarter = 4;
        }



        $this->page_data['bill']=$billDetails;
        $this->page_data['Quarter']=$Quarter;
        
        //print_r($Quarter); exit;

        $this->load->view('OnlineBill_Monthly_DeskPayment', $this->page_data);
    }


    public function QuickPayBillDeskPayment()
    {
        // print_r($_POST);exit;
        $data['AssessmentKey']=$_POST['AssessmentKey'];
        $data['HoldingNo']=$_POST['HoldingNo'];     //Holding no display

        $data['PRN']=$_POST['PRN'];
        $data['Status'] =$_POST['Status'];
        $data['BillAmount']=$_POST['BillAmount'];
        
        $data['OwnerName']=$_POST['OwnerName'];
        $data['ReceiptNo']=$_POST['ReceiptNo'];
        $data['PaymentMode']=$_POST['PaymentMode'];
        $data['bill_no']=$_POST['bill_no'];
        $data['arrearamount']=$_POST['arrearamount'];
        $data['penaltyamount']=$_POST['penaltyamount'];
        
        $data['arrearamount_201920']=$_POST['arrearamount_201920'];
        $data['penaltyamount_201920']=$_POST['penaltyamount_201920'];

        $data['booklet_no']=$_POST['booklet_no'];
        $data['receipt_no']=$_POST['receipt_no'];
        $data['Quarter']=$_POST['Quarter'];
        $data['dateofpayment']=$_POST['dateofpayment'];
        $data['Year']=$_POST['Year'];

        $data['discount_amount']=$_POST['discount_amount'];
        $data['coupon_scheme']=$_POST['coupon_scheme'];

        $this->load->library('pdf');
        $filename=$_POST['AssessmentKey'];
        $html = $this->load->view('quickpaymoney_receipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }
    
    public function billdesk_response()
    {

       // $msg="GMC|1587551|YHMP1549590492|037463|1.00|HMP|545964|02|INR|DIRECT|02-037463|NA|00000000.00|09-11-2022 10:02:03|0300|NA|NA|20-78-12335450|4|NA|NA|NA|NA|NA|PGS10001-Success|5406D99A746A7D96860B4E7EA46C61C2BA2D51506AE53F7268E21CBEC94C446E";
        $msg="GMC|1587551|YHMP1549590492|037463|9946.00|HMP|545964|02|INR|DIRECT|02-037463|NA|00000000.00|09-11-2022 10:02:03|0300|NA|NA|25-73-1000020|3|NA|NA|NA|NA|NA|PGS10001-Success|5406D99A746A7D96860B4E7EA46C61C2BA2D51506AE53F7268E21CBEC94C446E";
        // $msg=$_POST['msg'];

       // print_r($msg); exit;
        

        $splitdata = explode('|', $msg);
        $assessment_id= $splitdata[17];
        $holding_no =explode('-', $assessment_id);

        $billDetails = $this->db->query("SELECT * from property_tax_monthly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
        $zone = substr($billDetails->Zone,0,1);
        
        $FinancialYear = 202223;
        // echo '<pre>';
        // print_r($billDetails);exit;

        $get_owner_name = $this->qpay->Receipt_ASSESSMENT_Name($assessment_id,$FinancialYear);

        if($get_owner_name->flag == 0){            
            $get_owner_name = $this->qpay->Receipt_M_ASSESSMENT_Name($assessment_id,$FinancialYear);// FROM ASSESSMENT MUTATION TABLE
        }

        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');
        // print_r($date);exit;
        switch ($zone) {
            case 'C':
                $zone_short ='CZ';
                break;
            case 'D':
                $zone_short ='DZ';
                break;
            case 'E':
                $zone_short ='EZ';
                break;
            case 'L':
                $zone_short ='LZ';
                break;
            case 'S':
                $zone_short ='SZ';
                break;
            case 'W':
                $zone_short ='WZ';
                break;
            
            default:
                break;
        }
        $ReceiptNo= strtoupper('GMC/'.$zone_short.'/'.rand(1000000,9999999));
        
        
        if($splitdata[18] == 1)
        {
            $q1=$billDetails->Q1BillAmount;
            $q2='0.00';
            $q3='0.00';
            $q4='0.00';
            $q5='0.00';
            $q6='0.00';
            $q7='0.00';
            $q8='0.00';
            $q9='0.00';
            $q10='0.00';
            $q11='0.00';
            $q12='0.00';
            $q1date=$date;
            $q2date='NA';
            $q3date='NA';
            $q4date='NA';
            $q5date='NA';
            $q6date='NA';
            $q7date='NA';
            $q8date='NA';
            $q9date='NA';
            $q10date='NA';
            $q11date='NA';
            $q12date='NA';
            $amountpaid_update=$billDetails->ArrearAmount+$q1;
            
        }
        if($splitdata[18] == 2)
        {
            $q1=$billDetails->Q1BillAmount;
            $q2=$billDetails->Q2BillAmount;
            $q3='0.00';
            $q4='0.00';
            $q5='0.00';
            $q6='0.00';
            $q7='0.00';
            $q8='0.00';
            $q9='0.00';
            $q10='0.00';
            $q11='0.00';
            $q12='0.00';
            $q1date=$date;
            $q2date=$date;
            $q3date='NA';
            $q4date='NA';
            $q5date='NA';
            $q6date='NA';
            $q7date='NA';
            $q8date='NA';
            $q9date='NA';
            $q10date='NA';
            $q11date='NA';
            $q12date='NA';
            $amountpaid_update=$billDetails->ArrearAmount+$q1+$q2;
            
        }
        if($splitdata[18] == 3)
        {
            $q1=$billDetails->Q1BillAmount;
            $q2=$billDetails->Q2BillAmount;
            $q3=$billDetails->Q3BillAmount;
            $q4='0.00';
            $q5='0.00';
            $q6='0.00';
            $q7='0.00';
            $q8='0.00';
            $q9='0.00';
            $q10='0.00';
            $q11='0.00';
            $q12='0.00';
            $q1date=$date;
            $q2date=$date;
            $q3date=$date;
            $q4date='NA';
            $q5date='NA';
            $q6date='NA';
            $q7date='NA';
            $q8date='NA';
            $q9date='NA';
            $q10date='NA';
            $q11date='NA';
            $q12date='NA';
            $amountpaid_update=$billDetails->ArrearAmount+$q1+$q2+$q3;
            
        }
        if($splitdata[18] == 4)
        {
            $q1=$billDetails->Q1BillAmount;
            $q2=$billDetails->Q2BillAmount;
            $q3=$billDetails->Q3BillAmount;
            $q4=$billDetails->Q4BillAmount;
            $q5=$billDetails->Q5BillAmount;
            $q6=$billDetails->Q6BillAmount;
            $q7=$billDetails->Q7BillAmount;
            $q8=$billDetails->Q8BillAmount;
            $q9=$billDetails->Q9BillAmount;
            $q10=$billDetails->Q10BillAmount;
            $q11=$billDetails->Q11BillAmount;
            $q12=$billDetails->Q12BillAmount;
            $q1date=$date;
            $q2date=$date;
            $q3date=$date;
            $q4date=$date;
            $q5date=$date;
            $q6date=$date;
            $q7date=$date;
            $q8date=$date;
            $q9date=$date;
            $q10date=$date;
            $q11date=$date;
            $q12date=$date;
            $amountpaid_update=$billDetails->ArrearAmount+$q1+$q2+$q3+$q4+$q5+$q6+$q7+$q8+$q9+$q10+$q11+$q12;
            
        }
        if($splitdata[18] == 6)//arear after 1920 and for both 1920 and above 1920
        {
            $q1='0.00';
            $q2='0.00';
            $q3='0.00';
            $q4='0.00';
            $q5='0.00';
            $q6='0.00';
            $q7='0.00';
            $q8='0.00';
            $q9='0.00';
            $q10='0.00';
            $q11='0.00';
            $q12='0.00';
            $q1date='NA';
            $q2date='NA';
            $q3date='NA';
            $q4date='NA';
            $q5date='NA';
            $q6date='NA';
            $q7date='NA';
            $q8date='NA';
            $q9date='NA';
            $q10date='NA';
            $q11date='NA';
            $q12date='NA';
            $amountpaid_update=$billDetails->ArrearAmount;
        }
        if($splitdata[18] == 7) //only 1920 year payment
        {
            $q1='0.00';
            $q2='0.00';
            $q3='0.00';
            $q4='0.00';
            $q5='0.00';
            $q6='0.00';
            $q7='0.00';
            $q8='0.00';
            $q9='0.00';
            $q10='0.00';
            $q11='0.00';
            $q12='0.00';
            $q1date='NA';
            $q2date='NA';
            $q3date='NA';
            $q4date='NA';
            $q5date='NA';
            $q6date='NA';
            $q7date='NA';
            $q8date='NA';
            $q9date='NA';
            $q10date='NA';
            $q11date='NA';
            $q12date='NA';
            $amountpaid_update=0.00;
        }
        

        // var_dump($splitdata);

        $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk


        $discount_amount=0;
        $coupon_scheme='';
        $dis_info='';

        if($msg!="")
        {
        $code = substr(strrchr($msg, '|'), 1); //Last check sum value
        $string_new=str_replace('|'.$code,"",$msg);//string replace : with empty space
        $new_new = $string_new."|".$checksum_key;
        $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum

        // print_r($code);
        // print_r('<br><br>');
        // print_r($checksum);exit;

        // if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition
       if(($splitdata[14]=='0300') ) // success trans condition
        {   
            $arrear_last_twoyear = $billDetails->ArrearAmount;
            $penalty_last_twoyear = $billDetails->TotalPenaltyAmount;

            if($splitdata[18] == 7)
            {
                
                $arrear_upto_201920 = round($splitdata[4]-(($splitdata[4]/(1+0.1)*0.1)));

                // print_r($arrear_upto_201920);exit;  

                $penalty_upto_201920 = round($arrear_upto_201920*0.1);

                $arrear_last_twoyear = 0.00;
                $penalty_last_twoyear = 0.00;
                
                $arrear_data = array(
                    'AssessmentKey'     =>$splitdata[17],
                    'arrear_201920'     =>$arrear_upto_201920,
                    'penalty_201920'    =>$penalty_upto_201920,
                    'arrear_paid'       =>floatval($splitdata[4])
                );
                
                $check_exist_or_not =$this->qpay->check_exist_or_not($splitdata[17],floatval($splitdata[4]));

                //  print_r($check_exist_or_not);exit;
                $data_202021=array(
                    'ArrearAmount'      =>0.00
                );
                $data_202122=array(
                    'ArrearAmount'      =>$billDetails->TotalBillAmount
                );
                $data_202223=array(
                    'ArrearAmount'      =>$billDetails->TotalBillAmount+$billDetails->TotalBillAmount
                );
                
                $this->qpay->update_arrear_data($splitdata[17],$data_202021,'202021');

                $this->qpay->update_arrear_data($splitdata[17],$data_202122,'202122');

                $this->qpay->update_arrear_data($splitdata[17],$data_202223,'202223');


                if($check_exist_or_not == 0)
                {
                     $result = $this->qpay->inserted_arrear_ditails("assessment_arrear_201920",$arrear_data);

                     if($result > 0)
                        {
                            $this->dentryApi($get_owner_name->OwnerName,$holding_no[2],$splitdata[4]);
                        }
                }
               
                
                //  
            }

            $lid=$splitdata[17];
            $msg="<label style='color:green;'>Thank you we have received your payment </label>";

            $payment =array();
            $payment['BillId']=$billDetails->BillId;
            $payment['Quarter']=$splitdata[18];
            $payment['AssessmentKey']=$splitdata[17];
            $payment['prn']    =$splitdata[1];
            $payment['Status']=$splitdata[24];
            $payment['BillAmount']=$billDetails->Q1BillAmount+$billDetails->Q2BillAmount+$billDetails->Q3BillAmount+$billDetails->Q4BillAmount+$billDetails->ArrearAmount;
            $payment['AmountPaid']=$splitdata[4];
            $payment['PaymentMode']= 'Online';
            $payment['IsPaymentConfirmed']= 'Y';
            $payment['ReceivedDateTime']= $date;
            $payment['Zone']= $zone;
            $payment['Year']= $billDetails->FinancialYear;
            $payment['OwnerName']= $get_owner_name->OwnerName;
            $payment['penaltyAmount']= $billDetails->TotalPenaltyAmount;
            $payment['Year']= $FinancialYear;
            

            $data=array(
                'Q1AmountPaid'=>$q1,
                'Q2AmountPaid'=>$q2,
                'Q3AmountPaid'=>$q3,
                'Q4AmountPaid'=>$q4,
                'Q5AmountPaid'=>$q5,
                'Q6AmountPaid'=>$q6,
                'Q7AmountPaid'=>$q7,
                'Q8AmountPaid'=>$q8,
                'Q9AmountPaid'=>$q9,
                'Q10AmountPaid'=>$q10,
                'Q11AmountPaid'=>$q11,
                'Q12AmountPaid'=>$q12,
                'ArrearAmountPaid'=>$billDetails->ArrearAmount,
                'TotalAmountPaid'=>$amountpaid_update,
                'Q1PaidDateTime'=>$q1date,
                'Q2PaidDateTime'=>$q2date,
                'Q3PaidDateTime'=>$q3date,
                'Q4PaidDateTime'=>$q4date,
                'Q5PaidDateTime'=>$q5date,
                'Q6PaidDateTime'=>$q6date,
                'Q7PaidDateTime'=>$q7date,
                'Q8PaidDateTime'=>$q8date,
                'Q9PaidDateTime'=>$q9date,
                'Q10PaidDateTime'=>$q10date,
                'Q11PaidDateTime'=>$q11date,
                'Q12PaidDateTime'=>$q12date,
                'ArrearPaidDateTime'=>$date,
                'GeneratedDateTime'=>'NA',
                'PaymentStatus'=>'N'
            );

            if(isset($splitdata[1]))
            {
                /*$prn_exits = $this->qpay->check_prn($splitdata[1]);
                if($prn_exits)
                {
                    //print_r('exist');exit;
                    $lastid = 1;
                    $result = 1;
                }
                else
                {*/
                    $lastid = $this->qpay->get_last_inserted_id("bill_payments_2009_10",$payment);
                    if($splitdata[18] == 7)
                    {
                        $result = 1;
                    }
                    else
                    {
                        $result = $this->qpay->update_ptax_data($data,$billDetails->BillId);

                        // print_r($result);exit;
                        if($result > 0)
                        {
                            $this->dentryApi($get_owner_name->OwnerName,$holding_no[2],$splitdata[4]);
                        }
                    }

                    if($billDetails->ArrearAmount !=$billDetails->ArrearAmountPaid){

                        $arrear_yrly_info=$this->qpay->getYearWiseArearBill($splitdata[17]);
                        $dis_info=$this->qpay->getDicountedArearBill($arrear_yrly_info['arr_fr_discount']);


                      

                        $coupon_id=$dis_info['coupon_info'][0]->id;
                        $coupon_scheme=$dis_info['coupon_info'][0]->coupon_name;
                        $discount_amount=$dis_info['dis_arrear_amount'];
                        if($discount_amount >0)
                        {
                            $rawdata=array(
                                'AssessmentKey' => $splitdata[17],
                                'coupon_id'     =>$coupon_id,
                                'original_amount'        =>$billDetails->ArrearAmount,
                                'discount_amount'        =>$discount_amount
                            );
    
                            $coupone_result = $this->qpay->insert_Coupon_data("assessment_coupons",$rawdata);
                        }
                    }
                    else{
                        $arrear_last_twoyear =0.00;
                    }
               // }
            }

            
            
            
            // $this->_output['PRN']    =$s$splitdata[3];
            if($lastid >= 1 && $result == 1)
            {
                // print_r("LAST ID".$lastid);
                // print_r("RESULT".$result);exit;


                $this->_output['msg']=$msg;

                $this->_output['PRN'] =$splitdata[1];
                $this->_output['AssessmentKey']    =$splitdata[17];
                $this->_output['HoldingNo']    =$holding_no[2];     //Holding No Display
                $this->_output['Status']=$splitdata[24];
                $this->_output['msg']=$msg;
                $this->_output['BillAmount']=floatval($splitdata[4]);
                $this->_output['tracking_id']=$splitdata[2];
                $this->_output['bank_ref_no']=$splitdata[3];
                $this->_output['bill_no']=$billDetails->BillNumber;

                $this->_output['PaymentMode']='Online';
                $this->_output['OwnerName']=$get_owner_name->OwnerName;

                $this->_output['arrearamount']=$arrear_last_twoyear;
                $this->_output['penaltyamount']=$penalty_last_twoyear;

                $this->_output['arrearamount_201920']=$arrear_upto_201920;
                $this->_output['penaltyamount_201920']=$penalty_upto_201920;

                $this->_output['Quarter']=$splitdata[18];
                $this->_output['dateofpayment']=date('d-m-Y');
                $this->_output['Year']=$FinancialYear;

                $this->_output['discount_amount']=$discount_amount;
                $this->_output['coupon_scheme']=$coupon_scheme;
                $this->_output['dis_info']=$dis_info;

                //var_dump($this->_output);exit;
                
                $this->load->view('payment_response',$this->_output);
            }
            
        }else{
        // print_r($splitdata);
            $msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";

            $data['msg']=$msg;
            $data['Status']=$splitdata[24];
            $data['page']='payment_response';
            $this->load->view('payment_fail',$data);
            

        }

        }
    }

    public function dentryApi($ownerName,$holdingno,$amount)
    {
        // print_r($holdingno);exit;
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://localhost/dentry/index.php/api/Ptax_entry/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "OwnerName":"'.$ownerName.'",
            "holding_no":"'.$holdingno.'",
            "amount":'.$amount.'
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Cookie: ci_session=f9g5vka9rl89pidb1nhc9igabmi47nlt'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // echo $response;
    }
    // public function billdesk_response()
    // {
    //     $msg=$_POST['msg'];
    //     // $msg="test";
    //     $splitdata = explode('|', $msg);

    //     // var_dump($splitdata);

    //     $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk

    //     if($msg!="")
    //     {
    //     $code = substr(strrchr($msg, '|'), 1); //Last check sum value
    //     $string_new=str_replace('|'.$code,"",$msg);//string replace : with empy space
    //     $new_new = $string_new."|".$checksum_key;
    //     $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum
    
    //     if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition

    //     {
    //         $lid=$splitdata[17];
    //         $msg="<label style='color:green;'>Thank you we have received your payment </label>";

    //         $payment =array();
    //         $payment['AssessmentKey']=$lid;
    //         $payment['prn']    =$splitdata[1];
    //         $payment['Status']=$splitdata[24];
    //         $payment['BillAmount']=$splitdata[4];
    //         $payment['PaymentMode']= 'Online';
            
    //         // $payment['tracking_id']=$splitdata[2];
    //         // $payment['bank_ref_no']=$splitdata[3];
    //         // $payment['payment_gateway']="billdesk";

    //         $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
    
    //         $this->_output['PRN']    =$splitdata[1];
    //         $this->_output['AssessmentKey']    =$splitdata[17];
    //         $this->_output['Status']=$splitdata[24];
    //         $this->_output['msg']=$msg;
    //         $this->_output['BillAmount']=$splitdata[4];
    //         $this->_output['tracking_id']=$splitdata[2];
    //         $this->_output['bank_ref_no']=$splitdata[3];
            
            
    //         // $this->_output['license_applied_id']=$lid;
    //         date_default_timezone_set('Asia/Kolkata');
    //         $date = date('Y-m-d H:i:s');

    
    //         //   $this->db->where(array('trade_license_id'=>$lid))->update('trade_t_registration_details',array('application_status'=>1,'tlReciptNo'=>$splitdata[3],'tlBookletNo'=>$splitdata[1]));
    
    //         // $this->_output['payment_mode']=$payment_mode;
    //         // $this->_output['page']='payment_response';
    //             $this->load->view('payment_response',$this->_output);
    //             // redirect('license-preview/'. $lid);
            
    //     }else{
    //     //   echo "<pre>";
    //     // print_r($splitdata);
    //         $msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";

    //         $this->_output['msg']=$msg;
    //         $this->_output['page']='payment_response';

    //         $this->_output['PRN']    =$splitdata[1];
    //         $this->_output['AssessmentKey']    =$splitdata[17];
    //         $this->_output['Status']=$splitdata[24];
    //         $this->_output['msg']=$msg;
    //         $this->_output['BillAmount']=$splitdata[4];
    //         $this->_output['tracking_id']=$splitdata[2];
    //         $this->_output['bank_ref_no']=$splitdata[3];

    //         $this->load->view('payment_fail',$this->_output);
            

    //     }

    //     }
    // }

    public function billdesk_payment()
    {
        
        
        $assessment_id= $_POST['assessment_id'];
        $page_type= $_POST['page_type'];
        $quarter=$_POST['Quarter'];
        //print_r($page_type);exit;
        $totalamount= $_POST['totalamount'];
      // $totalamount= 10;
        
        
        $data=array();
        $data['title']='Payment';

            if($page_type == 1){
                $billDetails = $this->db->query("SELECT * from property_tax_monthly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
            }
            elseif($page_type == 2){
                $billDetails=1;
            }

             //print_r($billDetails);exit;

            if($billDetails){
                $trans =array();
                 
                    $security_id = "gmc";

                    $checksum_key = "7tolz2oatmCl";

                    $merchant_id = "GMC";

                    $tnx_no = rand(8,10000);

                     $amount = number_format((float)$totalamount, 2, '.', '');
                    // $amount = number_format((float)1, 2, '.', '');

                    $txtAdditionalInfo1 = $assessment_id;
                    $txtAdditionalInfo2 = $quarter;

                    // print_r($quarter);exit;
                    
                    $return_url = base_url('QuickPay_Monthly_Controller/billdesk_response');

                    // echo $return_url;exit;
                   $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo2.'|NA|NA|NA|NA|'.$return_url;
                   $newmsg = $str.'|'.$checksum_key;

                   $checksumlower= hash('sha256', $newmsg ); 
                    
                   $checksum = strtoupper($checksumlower);

                   $newmsg = $str.'|'.$checksum;
                   
                   $data['msg']=$newmsg;
                   $sending_data=array(
                        'merchant_id'           =>$merchant_id,
                        'tnx_no'                =>$tnx_no,
                        'amount'                =>$amount,
                        'security_id'           =>$security_id,
                        'txtAdditionalInfo1'    =>$txtAdditionalInfo1,
                        'txtAdditionalInfo2'    =>$txtAdditionalInfo2,
                        'checksum'              =>$checksum
                    );

                    $insert = $this->qpay->insert_sending_data("billdesk_s2s_response",$sending_data);
                   $this->load->view('bill_deskpayment_request', $data);
            }
        }



        
}

