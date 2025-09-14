<?php

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

defined('BASEPATH') OR exit('No direct script access allowed');

class importAssmnt extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        //$this->load->model('Assessement_model','assmt');
        $this->load->model('ImportAssmnt_model','iam');
        $this->load->library('session');
    }
    
    public function index()
    {
        $this->load->view('uploadAssmntExcelView');
    }

    public function uploadExcel()
    {
        $file_name='';
        $file_path='';

        if(!empty($_FILES['assmntExcel']['name'])) {
            $file_name=time().$_FILES['assmntExcel']['name']; 
            $file_path="./uploads/assmnt_excel/".$file_name;
            move_uploaded_file($_FILES["assmntExcel"]["tmp_name"],$file_path);
        }
        
        $file_name  = $file_path;

        
        
        $reader         = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        // print_r($reader);exit;
        $spreadsheet    = $reader->load($file_name);          
        $worksheet      = $spreadsheet->getActiveSheet();
        $sheet_data     = $worksheet->toArray();

        $list           = [];
        $msg = '';
        $counter = 0;
         
        foreach($sheet_data as $key => $val) {
            
            if($key != 0) {

                // print_r($val);exit;
                // generate assesse ID
                // $assid=$this->iam->fetch_AssesseId();
                
                // if($assid == '')
                // {
                //     $assid = 1;
                // }
                // else
                // {
                //     $assid=$assid+1;
                // }
                
                // generate unique no.
                // $unique=$this->iam->fetch_UniqueNo();
                // if($unique == '')
                // {
                //     $unique = 1000001;
                // }
                // else
                // {
                //     $unique=$unique+1;
                // }
                
                // decide ward no.
                $ward = $val[2];
                $ward_old = $val[3];

                if($ward == '')
                {
                    $ward = $ward_old;
                    // get new ward no. by old ward
                    //$this->iam->fetch_new_ward($ward_old);
                }
                else
                {
                    $ward = $val[2];
                }

                //Zone & Zone_Old Propercase
                    $zone       = ucfirst(strtolower($val[0]));
                    $zone_old   = ucfirst(strtolower($val[1]));
                //Gender uppercase
                    $gender     = strtoupper($val[32]);
                // get land type id by name
                    //$landTypeId  = $this->iam->fetch_land_type_id(trim($val[21]));
                    $landTypeId  = $val[21];

                //get building type id by name
                    //$building_type = $this->iam->fetch_building_type_id(trim($val[22]));
                    $building_type = $val[22];

                //get building usage Id by name
                    //$building_usage = $this->iam->fetch_building_usage_id(trim($val[11]));
                    $building_usage = $val[11];
                    
                //get road name id by name
                    //$road_name = $this->iam->fetch_road_name_id(trim($val[26]));
                    //print_r($road_name); exit;
                //wef 2022

                //date of assessment ymd
                
                $insert_assesse= [
                    'FirstName'             => $val[8],
                    'FatherName'            => $val[9],
                    'Gender'                => $gender,
                    'MobileNo1'             => $val[33],
                    'LandLineNo1'           => $val[34],
                    'EmailId1'              => $val[35],
                    'Emailid2'              => $val[36],
                    'PresentAddress'        => $val[37],
                    'PermanentAddress'      => $val[38],
                    'Zone'                  => $zone,
                    'Ward'                  => $ward,
                    // 'HoldingType'           => $val[39],
                    'HoldingType'           => 'Property',
                    'dag_no'                => $val[40],
                    'patta_no'              => $val[41],
                ];
                $assid =$this->iam->insert_assesse_data($insert_assesse);
                
                $asseseid =array(
                    'AssesseId'     =>$assid
                );
                
                $unique = $this->iam->insert_uniqueno($asseseid);

                
                $assmnt_key = $ward.'-'.$val[23].'-'.$unique*10;
                
                if($unique > 0) {
                    $insert_assmnt= [
                        'AssessmentKey'         => $assmnt_key,
                        'AssesseId'             => $assid,
                        'UniqueNo'              => $unique,
                        'HoldingNo'             => $unique*10,
                        'Zone'                  => $zone,
                        'Zone_Old'              => $zone_old,
                        'Ward'                  => $ward,
                        'Ward_Old'              => $ward_old,
                        'HouseNo'               => $val[4],
                        'LocationName'          => $val[5],
                        'LaneDetails'           => $val[6],
                        'ByLaneDetails'         => $val[7],
                        'OwnerName'             => $val[8],
                        'FathersName'           => $val[9],
                        'GeneralFlag'           => 'XLX',
                        'YearOfConstruction'    => $val[10],
                        'BuildingUsage'         => $building_usage,
                        'QtaxPaidUpto'          => $val[12],
                        'UtaxPaidUpto'          => $val[13],
                        'GrossArv'              => $val[14],
                        'GeneralTax'            => $val[15],
                        'LightTax'              => $val[16],
                        'WaterTax'              => ($val[17]=='')?0:$val[17],
                        'ScavengingTax'         => $val[18],
                        'PropertyTax'           => $val[19],
                        'UrbanTax'              => $val[20],
                        'LandType'              => $val[21],
                        'BuildingType'          => $building_type,
                        'RoadNo'                => $val[23],
                        'RoadNo_Old'            => $val[24],
                        'AvailOfWaterPipeConn'  => $val[25],
                        'RoadName'              => $val[26],
                        'DateOfAssessment'      => $val[27],
                        'ActualPropertyTax'     => $val[28],
                        'ActualUrbanTax'        => $val[29],
                        'MutationOn'            => $val[30],
                        'MutationCaseNo'        => $val[31],
                        'HoldingType'           => $val[39],
                        'dag_no'                => $val[40],
                        'patta_no'              => $val[41],
                        'AssessmentKeyIssuedBy'     => 'XLX',
                        'AssessementKeyIssuedDate'  => date('Y-m-d'),
                        'WEF'                       => $val[10], //year of construction
                        'MutationCaseNo'            => 0, //unable to alter previous database structure (not null)
                        
                        //'Documents verified by' => $val[42],
                        
                    ];
                    
                    
                    $insert_assmnt_result  = $this->iam->insert_assessment_data($insert_assmnt);
                    
                    // print_r($insert_assmnt_result);exit;
                    //print_r($insert_assmnt_result); exit;
                    
                    if($insert_assmnt_result == 1){
                        //generate BILL
                        $result =$this->billgenerate($assmnt_key);

                        if($result == 1)
                        {   
                            $counter += 1;
                            $msg = "Imported Successfully";
                        }
                        else{
                            $msg = "Something went wrong 1"; 
                        }
                    } //if insert_assmnt_result
                    else{
                        $msg = "Something went wrong 2";
                    }
                    
                } // if assesse_id
                else{
                    $msg = "Something went wrong 3";
                }
            } //if
        } //foreach
        
        $this->session->set_flashdata('info', $counter.' Records '.$msg);
        redirect('importAssmnt/index');

    }


    function billgenerate($asmt_key)
    {
        // print_r($asmt_key);exit;
        

        $asmt_keys=$this->iam->getAssesseBill($asmt_key);
        foreach ($asmt_keys as $asmt_keys => $asmt_key){
                        $g_zone=$asmt_key->Zone;
                        $g_zone_hid=$g_zone;
                        $g_ward=$asmt_key->Ward;
                        $g_finyear='202223';    
                        $g_no_bills=1;

                        $pdf_counter=$this->iam->getAssessePdfCount($g_zone,$g_ward,$g_no_bills);
                        $qr_img_name=$asmt_key->AssessmentKey;
                        

                         
                        /*$qr_data="Assessment Key: ".$asmt_key->AssessmentKey."\n".
                               "Bill no: ".$asmt_key->AssessmentKey;*/

                         $qr_data="https://ptax.gmcassam.in:8443/GMCPortal/GetBillDetailsForOnlinePayment/?type=pay&holdingNo=".$asmt_key->HoldingNo."&qrpay=1";
                         
                         // $qr   = $this->generateQrCode($qr_data,$qr_img_name);
                        

                         //set ptax data
                         $UrbanTax1='0.00';

                         $sl_no=sprintf('%05s', $pdf_counter);


                         $bill_no='202223'.substr($g_zone_hid, 0, 1).$g_ward.$sl_no;

                         // $i++;
                         // $pdf_counter++;

                        // $bill_no=$asmt_key->BillNumber;

                         $prev_fin_yr='202122';

                         $arrearAmount=$this->iam->getArrearAmount($asmt_key->AssessmentKey,$prev_fin_yr);

                        // exit;
                         $billid=$this->iam->fetch_BillId();
                            if($billid == '')
                            {
                                $billid = 1;
                            }
                            else
                            {
                                $billid=$billid+1;
                            }
                        $totalbillamount= ($asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax)*4+$asmt_key->UrbanTax+$arrearAmount+($arrearAmount*.01)+$asmt_key->PropertyTax;
                        // print_r($totalbillamount);exit;

                        $r_data=array(
                                 'BillId'=>$billid,
                                 'AssessmentKey'=>$asmt_key->AssessmentKey,
                                 'AssessmentKey_Old'=>$asmt_key->AssessmentKey_Old,
                                 'OwnerName'=>$asmt_key->OwnerName,
                                 'AnnualRateableValue'=>$asmt_key->GrossArv,
                                 'FinancialYear'=>$g_finyear,
                                 'Zone'=>$g_zone_hid,
                                 'Zone_Old'=>$asmt_key->Zone_Old,
                                 'PropertyTax'=>$asmt_key->PropertyTax,
                                 'UrbanTax'=>$asmt_key->UrbanTax,

                                 'Q1BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->UrbanTax+$asmt_key->ScavengingTax,
                                 'Q2BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q3BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q4BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,

                                 'BillNumber'=>$bill_no,

                                 'ArrearAmount'=>$arrearAmount,
                                 'TotalPenaltyAmount'=>$arrearAmount*.01,
                                 // 'TotalBillAmount'=>$asmt_key->PropertyTax,
                                 'TotalBillAmount'=>$totalbillamount,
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
                                 'PaymentStatus'=>'N'
                              


                             // 'qr'=>$qr['file']
                         );
        // print_r($r_data);exit;
        // 
        }
        $result = $this->iam->insert_property_tax_yearly_bills($r_data);

         // print_r($result);exit;
        return $result;
    }

}