<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class QuickPayController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('userOnlinePayment', $this->page_data);
	}

	public function GetBillDetailsForOnlinePayment()
	{
        // print_r($_POST);exit;
        extract($_POST);

        $holdingNo=$this->input->post('holdingNo');
        
        
        $finYear='202223';

        $billDetails = $this->qpay->getBillDetailsForOnlinePayment($holdingNo,$finYear);
        $this->page_data['bill']=$billDetails;
        
        // var_dump($billDetails);exit;
        if($billDetails == NULL)
        {
            $this->index();
        }
        else
        {
            $this->load->view('UserOnlineYearlyPayments', $this->page_data);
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

                                 'BillNumber'=>$bill_no,
                                 'BillDate'=>'01-04-2022',


                                 'ArrearAmount'=>$arrearAmount,
                                 'Penalty'=>$arrearAmount*.01,
                                 'TotalBillAmount'=>$asmt_key->PropertyTax,
                                 'TotalPenaltyAmount'=>$asmt_key->PropertyTax,
                                 'Q1PayByDate'=>'2022-06-30',
                                 'Q2PayByDate'=>'2022-09-30',
                                 'Q3PayByDate'=>'2022-12-31',
                                 'Q4PayByDate'=>'2023-03-31',
                                 'Q1AmountPaid'=>'0.00',
                                 'Q2AmountPaid'=>'0.00',
                                 'Q3AmountPaid'=>'0.00',
                                 'Q4AmountPaid'=>'0.00',
                                 'ArrearAmountPaid'=>'0.00',
                                 'TotalAmountPaid'=>'0.00',
                                 'Q1PaidDateTime'=>'NA',
                                 'Q2PaidDateTime'=>'NA',
                                 'Q3PaidDateTime'=>'NA',
                                 'Q4PaidDateTime'=>'NA',
                                 'ArrearPaidDateTime'=>'NA',
                                 'GeneratedDateTime'=>'NA',
                                 'PaymentStatus'=>'N',
                              /*   'TstAs_key'=>$asmt_key->PropertyTax,
                                 'myFlg'=>$asmt_key->PropertyTax,
                                 'myFlg_Old'=>$asmt_key->PropertyTax,
                                 'ArrearPaid'=>$asmt_key->PropertyTax,
                                 'ArrearPaidInArrear'=>$asmt_key->PropertyTax,
                                 'BillPaidInNormal'=>$asmt_key->PropertyTax,
                                 'TotalPaidInN'=>$asmt_key->PropertyTax,
                                 'ArrearInArrear'=>$asmt_key->PropertyTax,
                                 'Normal'=>$asmt_key->PropertyTax,
                                 'BillPaidInNormalF'=>$asmt_key->PropertyTax,
                                 'NormalF'=>$asmt_key->PropertyTax,
                                 'ArrearNotPaid'=>$asmt_key->PropertyTax,
                                 'BillNotSPaid'=>$asmt_key->PropertyTax,
                                 'BillFNotPaid'=>$asmt_key->PropertyTax,
                                 'TotalArrear'=>$asmt_key->PropertyTax,
                                 'TotalBill'=>$asmt_key->PropertyTax,
                                 'TotalBillExtra'=>$asmt_key->PropertyTax,
                                 'TotalArrearBill'=>$asmt_key->PropertyTax,
                                 'AssExists'=>$asmt_key->PropertyTax,
                                 'BackUpArrear'=>$asmt_key->PropertyTax,
                                 'QtaxPaidUpto'=>$asmt_key->PropertyTax,
                                 'UtaxPaidUpto'=>$asmt_key->PropertyTax,
                                 'BillModificationFlag'=>$asmt_key->PropertyTax,
                                 'IPAddress'=>$asmt_key->PropertyTax,
                                 'BillModifiedBy'=>$asmt_key->PropertyTax,
                                 'CalcArAmout'=>$asmt_key->PropertyTax,
                                 'preArrearAmt'=>$asmt_key->PropertyTax,*/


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

    public function OnlineBillDeskPayment()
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
            'arrearamount' =>$arrearAmount,
            'penaltyamount' =>$setPenalty,
            'totalamount' =>$amount,
        );
        // print_r($billDetails);exit;
        
        $this->page_data['bill']=$billDetails;
        


        $this->load->view('OnlineBillDeskPayment', $this->page_data);
    }
    public function QuickPayBillDeskPayment()
    {

        // print_r($_POST);exit;
        $data['AssessmentKey']=$_POST['AssessmentKey'];
        $data['PRN']=$_POST['PRN'];
        $data['Status'] =$_POST['Status'];
        $data['BillAmount']=$_POST['BillAmount'];

        $this->load->library('pdf');
        $filename=$_POST['AssessmentKey'];
        $html = $this->load->view('quickpaymoney_receipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }
    
    public function billdesk_response()
        {
            $msg=$_POST['msg'];
    		// $msg="test";
            $splitdata = explode('|', $msg);

           // var_dump($splitdata);

            $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk

            if($msg!="")
            {
            $code = substr(strrchr($msg, '|'), 1); //Last check sum value
            $string_new=str_replace('|'.$code,"",$msg);//string replace : with empy space
            $new_new = $string_new."|".$checksum_key;
            $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum
       
            if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition

            {
            	$lid=$splitdata[17];
                $msg="<label style='color:green;'>Thank you we have received your payment </label>";

                $payment =array();
               	$payment['AssessmentKey']=$lid;
                $payment['prn']    =$splitdata[1];
                $payment['Status']=$splitdata[24];
                $payment['BillAmount']=$splitdata[4];
                $payment['PaymentMode']= 'Online';
                
                // $payment['tracking_id']=$splitdata[2];
                // $payment['bank_ref_no']=$splitdata[3];
                // $payment['payment_gateway']="billdesk";

                $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
     
                $this->_output['PRN']    =$splitdata[1];
                $this->_output['AssessmentKey']    =$splitdata[17];
                $this->_output['Status']=$splitdata[24];
                $this->_output['msg']=$msg;
                $this->_output['BillAmount']=$splitdata[4];
                $this->_output['tracking_id']=$splitdata[2];
                $this->_output['bank_ref_no']=$splitdata[3];
                
                
               // $this->_output['license_applied_id']=$lid;
                date_default_timezone_set('Asia/Kolkata');
    			$date = date('Y-m-d H:i:s');

		
				//	$this->db->where(array('trade_license_id'=>$lid))->update('trade_t_registration_details',array('application_status'=>1,'tlReciptNo'=>$splitdata[3],'tlBookletNo'=>$splitdata[1]));
		
                // $this->_output['payment_mode']=$payment_mode;
                // $this->_output['page']='payment_response';
                 $this->load->view('payment_response',$this->_output);
					// redirect('license-preview/'. $lid);
				
            }else{
            // 	echo "<pre>";
            // print_r($splitdata);
                $msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";

                $this->_output['msg']=$msg;
                $this->_output['page']='payment_response';

                $this->_output['PRN']    =$splitdata[1];
                $this->_output['AssessmentKey']    =$splitdata[17];
                $this->_output['Status']=$splitdata[24];
                $this->_output['msg']=$msg;
                $this->_output['BillAmount']=$splitdata[4];
                $this->_output['tracking_id']=$splitdata[2];
                $this->_output['bank_ref_no']=$splitdata[3];

                $this->load->view('payment_fail',$this->_output);
               

            }

            }
        }

    public function billdesk_payment()
    {
        
        $assessment_id= $_POST['assessment_id'];
        $page_type= $_POST['page_type'];
        //print_r($page_type);exit;
        //  $totalamount= $_POST['totalamount'];
        $totalamount= 1;
        

            $data=array();
            $data['title']='Payment';

            if($page_type == 1){
                $billDetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id'")->row();
            }
            elseif($page_type == 2){
                $billDetails=1;
            }

            // print_r($license);

            if($billDetails){
                $trans =array();
                 
                    $security_id = "gmc";

                    $checksum_key = "7tolz2oatmCl";

                    $merchant_id = "GMC";

                    $tnx_no = rand(8,10000);

                     $amount = number_format((float)$totalamount, 2, '.', '');
                    // $amount = number_format((float)1, 2, '.', '');

                    $txtAdditionalInfo1 = $assessment_id;


                    $return_url = base_url('QuickPayController/billdesk_response');

                    // echo $return_url;exit;
                   $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo1.'|NA|NA|NA|NA|'.$return_url;
                   $newmsg = $str.'|'.$checksum_key;

                   $checksumlower= hash('sha256', $newmsg ); 
                    
                   $checksum = strtoupper($checksumlower);

                   $newmsg = $str.'|'.$checksum;

                   $data['msg']=$newmsg;
                   $this->load->view('bill_deskpayment_request', $data);
            }
        }


        
}

