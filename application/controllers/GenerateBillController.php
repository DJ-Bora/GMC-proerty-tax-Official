<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

require 'vendor/autoload.php';




class GenerateBillController extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('GenerateBillModel', 'gbm');
        $this->isLoggedIn();   
    }

    /**
     * This is default routing method
     * It routes to default listing page
     */
    public function index()
    {
            $this->global['pageTitle'] = 'P-TAX : Bill'; 
            $data['zones'] = $this->gbm->getAllZones();               
            $this->loadViews("bill_generate/index", $this->global, $data, NULL);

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

    
}