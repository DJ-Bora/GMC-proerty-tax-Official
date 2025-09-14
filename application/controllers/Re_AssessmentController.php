<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Re_AssessmentController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Re_Assessement_model','rassmt');
        $this->load->model('Assessement_model','assmt');
        $this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('Re_Assessment/re_assessment_index');
    }

    public function get_otp_by_ass_id()
    {
        // print_r($this->input->post('assess_id'));exit;
        $assess_id = $this->input->post('assess_id');
        
        $get_mobile_no = $this->rassmt->get_mobile_no($assess_id);
        // print_r($get_mobile_no);exit;
        
      
        if($get_mobile_no == '')
        {
            // print_r($get_mobile_no->MobileNo1);exit;
            // $mobile_no = $get_mobile_no->MobileNo1;
            $response['status'] = false;
            $response['message'] = "No Data Found";
            
            echo json_encode($response);
        }
        else
        {
            if($get_mobile_no->ReAssessmentflag == 'N' || $get_mobile_no->ReassessFlag == 'N')
            {
                if($get_mobile_no->MobileNo1 == '')
                {
                    $response['status'] = 3;
                    $response['message'] = "Your Assessment Id does not Link with any Mobile no";
                    
                    echo json_encode($response);

                }
                else
                {

                    $Mobile = $get_mobile_no->MobileNo1;
                    $response['status'] = true;
                    $response['message'] = "OTP sent successfully to your mobile number";
        
                    echo json_encode($response);
                }
            }
            else
            {
                $response['status'] = 4;
                $response['message'] = "Your Property is Already Re-Assess";
                    
                echo json_encode($response);
            }
        }
        
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');
        
        // $Mobile = $mobile_no;

        $rndno=rand(1000, 9999);
        $message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);

        $this->session->set_userdata('otp',$rndno);

        $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

        $ch = curl_init($url); // init the curl with jawalb API url
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
        // echo $response;exit;
        
        /* Print error if any */
        if(curl_errno($ch))
        {
            echo 'error:' . curl_error($ch);
                $response['status'] = false;
                $response['data'] = null;
                $response['message'] = curl_error($ch);

                echo json_encode($response);
        }else{
            $sms_details = array(
            'mobile_no' =>  $Mobile,
            'sms_count' =>  1,
            'message'   =>  urldecode($message),
            'sent_on'   =>  $date);
            $this->db->insert('sms_history',$sms_details);
            
        }
        
    }
    
    public function getOlddata()
    {
        $data['asmt_data']=$this->rassmt->getOlddata($_POST['assmnt_key']);
        // print_r($data['asmt_data']);exit;
        $data['ptax']=$data['asmt_data']->GeneralTax+$data['asmt_data']->LightTax+$data['asmt_data']->WaterTax+$data['asmt_data']->ScavengingTax;
        $data['total_yrtax']=($data['ptax']*4)+$data['asmt_data']->UrbanTax;

        $assessment_id = explode("-", $data['asmt_data']->AssessmentKey);

        $data['AssessmentKey']= ($assessment_id[0]."-".$assessment_id[1]."-".($assessment_id[2]+1));
        
        // print_r($data['AssessmentKey']);exit;
        // echo '<pre>';
        // print_r($data['asmt_data']);exit;
        
        $data['bilding_usage'] = $this->rassmt->getmasterdata($data['asmt_data']->BuildingUsage);
        $data['land_type'] = $this->rassmt->getmasterdata($data['asmt_data']->LandType);
        $data['bilding_type'] = $this->rassmt->getMasterData($data['asmt_data']->BuildingType);

        $data['road_no'] = $this->rassmt->getRoadName($data['asmt_data']->RoadNo,$data['asmt_data']->Ward_Old);
        // print_r($data['road_no']);exit;
        
        // $this->session->unset_userdata('data');
        $this->load->view('Re_Assessment/re_assessment_old_details', $data);
        // $this->load->view('Re_Assessment/re_assessment_old_details', $data);
    }

    public function re_assessment()
    {
        // print_r($_POST); 

        $this->load->view('Re_Assessment/re_assessment_details', $_POST);
    }

    public function assessment_record_step1()
    {
        // echo '<pre>';
        // print_r($_POST);
        
        //    $this->session->set_userdata('data','a');
        
        
        // if($this->session->userdata('data') == $_POST)
        // {
        //     echo 'no';
        //     // $this->session->unset_userdata('data',$_POST);
        // }
        // else{
        //     $this->session->set_userdata('data',$_POST);
        //     echo 'yes';
        // }
        

        // $asmt_data=$_POST;
        $this->load->view('Re_Assessment/re_assessment_cal', $_POST);

            
        
    }

    public function calculate()
    {
        // print_r($_POST);exit;
        // print_r($_FILES);exit;
        // print_r($this->input->post('residential'));exit;
        // $this->load->model('Self_assesment');

        // $this->load->helper('file'); 
        // print_r($this->input->post('Zone'));exit;

        $zone =$this->input->post('Zone');
        $ward =$this->input->post('Ward');
        // $roadname =$this->assmt->get_road_name($this->input->post('RoadName'));
        $roadname =$this->input->post('RoadName');;
        
        $BuildingType =$this->input->post('BuildingType_id');
        // print_r($roadname);exit;


        $lv_result=$this->assmt->get_land_value($zone,$ward,$roadname);
        $lv_per_lesa=round($lv_result/20); // per lesa cost lv
        // print_r($lv_result);exit;     
        
        $user_id= 1; 
        
        $totalannualratablevalue=0;
        
        $tile_rate=0;
        $w_tile_rate=0;
        $parking = 0;  
        $imaginary = 1;   
        $machinerycost = 0;  
        $mezzanine = 0;
        $lvparking = 0;

        // $typeofbuilding =$this->input->post('buildingtypedisplay');
        // $typeofbuilding=trim($typeofbuilding);

        // // print_r($typeofbuilding);exit;
        
            if($user_id)
            {
                    switch($BuildingType){
                    
                        case '387':     //RCC
                            $tile_rate=1076.42; // 1076.42 sq. m
                            $w_tile_rate=1076.42;// 968.78 sq. m
                            $mazz_rate= 538.20;

                            if($this->input->post('rcctype') == 'Y') // RCC Own Building parking Mezzanine Machine Cost caluculation
                            {
                                $parking = $this->input->post('parkingmeasure'); //parking
                                if($parking == '')
                                {
                                    $parking = 0;
                                }
                                else{
                                    $parking =round(($parking/10.76),2);
                                }
                                // print_r($parking);exit; 
                                $machinerycost = $this->input->post('machinerymeasure'); //machine cost
                                if($machinerycost == ''){
                                    $machinerycost = 0;
                                }
                                $mezzanine = $this->input->post('mezzanine'); //mezzanine 
                                if($mezzanine == ''){
                                    $mezzanine = 0;
                                }
                                else{
                                    $mezzanine = round(($mezzanine/10.76),2);
                                    $mezzanine = round(($mezzanine*$mazz_rate),2);
                                }
                                // print_r($mezzanine);exit;    
                            }
                            elseif($this->input->post('rcctype') == 'N') // RCC Flat parking Mezzanine Machine Cost caluculation
                            {
                                $flatunit = $this->input->post('howmanyflat'); //flat in a building
                                // print_r($flatunit);exit;

                                $parking = $this->input->post('parkingmeasure'); //parking/flat in a building
                                if($parking == '')
                                {
                                    $parking = 0;
                                }
                                else{
                                    $parking =round(($parking/10.76),2);
                                    $parking =round($parking/$flatunit);
                                }
                                $lvparking =round(($parking/13.38),2);
                                // print_r($parking);exit; 
                                $machinerycost = $this->input->post('machinerymeasure'); //machine cost/flat in a building
                                if($machinerycost == ''){
                                    $machinerycost = 0;
                                }else{
                                    $machinerycost =round($machinerycost/$flatunit);
                                }
                                // print_r($machinerycost);exit;    
                            }
                            break;
                            
                        case '388':     //SRCC     
                            $parking = $this->input->post('parkingmeasure'); //SRCC Parking imaginary machine cost calculation
                            if($parking == '')
                            {
                                $parking = 0;
                            }else{
                                $parking =round(($parking/10.76),2);
                            }
                            $imaginary = $this->input->post('imaginary');
                            if($imaginary =='Y'){
                                $imaginary =2; 
                            }
                            else{
                                $imaginary = 1;
                            }
                            // print_r($imaginary);exit;               
                            $machinerycost = $this->input->post('machinerymeasure');
                            if($machinerycost == ''){
                                $machinerycost = 0;
                            }
                            // print_r($machinerycost);exit;               
                            
                            $tile_rate=753.48;// 753.48 sq. m
                            $w_tile_rate=753.48;// 645.84 sq. m
                            break;
                                
                        case '389':     //ASSAM TYPE
                            
                            // print_r('jsdjg');exit;
                            $tile_rate=538.20; // 538.20 sq. m
                            $w_tile_rate=538.20; //538.20 sq. m
                            break;
                                
                        case '391':      //THATCHED HOUSE

                            $tile_rate=215.20; //215.20 sq. m
                            $w_tile_rate=215.20; // 215.20 sq. m
                            break;

                        default:
                            break;
                    }
                    if(!empty($this->input->post('Amount')))
                    {
                            if ($this->input->post('residential') || $this->input->post('rented_residential') || $this->input->post('commercial'))
                            {
                                $vacantland=$this->input->post('vacantland'); //vacantland as user input
                                $vacantland=round(($vacantland/10.76),2);
                                // print_r($vacantland);exit; 
                                $vl_per_lesa=round($vacantland/13.38); // per lesa cost of vl
                                // print_r($vl_per_lesa);exit; 
                                
                                
                                $total_construction_cost=0;
                                
                                $total_cost=0;
                                $house_cover_land =0;
                                

                                if($this->input->post('residential')) // residentsial amount
                                {
                                    $total=$this->input->post('residential');
                                }
                                elseif($this->input->post('rented_residential')) // rented residential amount
                                {
                                    $total=$this->input->post('rented_residential');
                                }
                                elseif($this->input->post('commercial')) // commercial amount
                                {
                                    $total=$this->input->post('commercial');
                                }

                                    $total=round(($total/10.76),2);
                                    // print_r($total);exit; 
                                    
                                    // var_dump($avalue); exit;//Total Construction Cost
                                    
                                    $total_cost+=round($total, 2);
                                    // print_r($total_cost);exit;
                                    
                                    if ($this->input->post('checktiles')){
                                        // $total_construction_cost=round((($total_cost+$parking+$machinerycost+$mezzanine)*$tile_rate)*$imaginary); // ((total cost + parking + machinery + mezzanine)*Tiles_rate)*imaginary)

                                    $total_construction_cost=round((($total_cost+$parking+$mezzanine)*$tile_rate)*$imaginary+$machinerycost); 

                                    }
                                    else{
                                        // $total_construction_cost=round((($total_cost+$parking+$machinerycost+$mezzanine)*$w_tile_rate)*$imaginary); // ((total cost + parking + machinery + mezzanine)*Tiles_rate)*imaginary)
                                        // print_r($total_construction_cost);exit;

                                        $total_construction_cost=round((($total_cost+$parking+$mezzanine)*$w_tile_rate)*$imaginary+$machinerycost);
                                    }


                                // print_r($total_construction_cost);exit;
                                
                                $house_cover_land =round(($total_cost)/13.38); // per lesal = 13.38 sq m 
                                // print_r($house_cover_land);exit; 
                                
                                // print_r($lvparking);exit; 
                                $land_value=($house_cover_land+$lvparking)*$lv_per_lesa; // land value= (house_cover_land + perking_area) * land value per lesa
                                // print_r($land_value);exit; 
                                
                                $lbv=round($total_construction_cost+$land_value);
                                // print_r($lbv);exit;
                                $annualratablevalue=round($lbv*.075); // 7.5% of lvb
                                
                                $deductSelfresidence = 0; //if self resident then 25% deducted
                                
                                if($this->input->post('residential')){
                                    $deductSelfresidence = round($annualratablevalue*.25); //if self resident then 25% deducted
                                }
                                // print_r($deductSelfresidence);exit; 
                                                                
                                $afterdeduction = $annualratablevalue-$deductSelfresidence; //after deduction
                                
                                $deductrepaircost = round($afterdeduction*.1); //reparing cost 10%
                                
                                $vacandlandtax =round($vl_per_lesa*$lv_per_lesa); //vl 
                                
                                $addvacandlandtax =round($vacandlandtax*.05);//5 % add vl
                                
                                
                                //   print_r($addvacandlandtax);exit;
                                $totalannualratablevalue= round(($afterdeduction-$deductrepaircost+$addvacandlandtax),2);

                            }

                            if($this->input->post('residential') && $this->input->post('rented_residential'))
                            {
                                $vacantland=$this->input->post('vacantland'); //vacantland as user input
                                $vacantland=round(($vacantland/10.76),2);
                                // print_r($vacantland);exit; 
                                $vl_per_lesa=round($vacantland/13.38); // per lesa cost of vl
                                // print_r($vl_per_lesa);exit; 
                                
                                
                                $total_construction_cost=0;
                                
                                $total_cost=0;
                                $house_cover_land =0;

                                $totalresidential=$this->input->post('residential');
                                $totalresidential=round(($total/10.76),2);
                                // print_r($total);exit; 
                                
                                // var_dump($avalue); exit;//Total Construction Cost
                                
                                $total_cost+=round($totalresidential, 2);
                                // print_r($total_cost);exit;
                                
                                if ($this->input->post('checktiles')){
                                    $total_construction_costresidential=round(($total_cost)*$tile_rate);
                                }
                                else{
                                    $total_construction_costresidential=round(($total_cost)*$w_tile_rate);
                                    // print_r($total_construction_cost);exit;
                                }
                                $house_cover_land =round(($total_cost)/13.38); // per lesal = 13.38 sq m 
                                // print_r($house_cover_land);exit; 
                                
                                
                                $land_value=$house_cover_land*$lv_per_lesa; // land value= house_cover_land * land value per lesa
                                // print_r($land_value);exit; 
                                
                                $lbv=round($total_construction_cost+$land_value);
                                // print_r($lbv);exit; 
                                
                                $annualratablevalue=round($lbv*.075); // 7.5% of lvb
                                // print_r($annualratablevalue);exit;
                                
                                $deductSelfresidence = 0; //if self resident then 25% deducted
                                
                                if($this->input->post('residential')){
                                    $deductSelfresidence = round($annualratablevalue*.25); //if self resident then 25% deducted
                                }
                                // print_r($deductSelfresidence);exit; 
                                
                                // print_r($deductSelfresidence);exit;
                                
                                $afterdeduction = $annualratablevalue-$deductSelfresidence; //after deduction
                                
                                $deductrepaircost = round($afterdeduction*.1); //reparing cost 10%
                                
                                $vacandlandtax =round($vl_per_lesa*$lv_per_lesa); //vl 
                                
                                $addvacandlandtax =round($vacandlandtax*.05);//5 % add vl
                                
                                
                                $totalannualratablevalue= round(($afterdeduction-$deductrepaircost+$addvacandlandtax),2);
                            }
                    }
            }
        

        // panalty calculation
        $year = date("Y"); 
        $penaltyyear=$year - $_POST['wef'];

        // Discount coupon part
        $lastTwoYeararrear = 0;
        $arrearupto201920 = 0;

        if($penaltyyear >2)
        {
            $lastTwoYeararrear = 2;

            $arrearupto201920 = $penaltyyear-$lastTwoYeararrear;
        }
        else
        {
            $lastTwoYeararrear = $penaltyyear;
        }
        
        // print_r($lastTwoYeararrear);
        // print_r($arrearupto201920);exit;

        // if($arrearupto201920>0)
        // {

        // }
        $data['title']= 'Dashboard';
        $data['total_construction_cost']= $total_construction_cost;
        $data['yearofconstruction']= $_POST['yearofconstruction'];
        $data['wef']= $_POST['wef'];
        $data['totalannualratablevalue']= $totalannualratablevalue;
        
        // $data['penaltyyear'] = $penaltyyear;
        $data['lasttwoyeararrear'] = $lastTwoYeararrear;
        $data['arrearupto201920'] = $arrearupto201920;

        $dis_info=$this->assmt->getDicountedArearBill();

        $data['coupon_id']=$dis_info['coupon_info'][0]->id;
        $data['coupon_scheme']=$dis_info['coupon_info'][0]->coupon_name;
        $data['dicount_amount']=$dis_info['coupon_info'][0]->dicount_amount;

        // $data['totalanvdeductamount']= $totalanvdeductamount;
        $data['Old_AssessmentKey']= $this->input->post('Old_AssessmentKey');
        $data['AssessmentKey']= $this->input->post('AssessmentKey');
        
        $assessment_id = $this->input->post('Old_AssessmentKey');
        
        $billdetails = $this->db->query("SELECT * from property_tax_yearly_bills where AssessmentKey='$assessment_id' and FinancialYear='202223'")->row();
        
        // echo '<pre>';
        // print_r($billdetails);exit;
        $amount = 0;
        $arrear_amount = 0;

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
            $arrear_amount += $billdetails->ArrearAmount;
        }
        // print_r($amount);exit;
        $data['old_quarter_bill_amount']= $amount;
        $data['old_arrear_bill_amount']= $arrear_amount;
        
        if($totalannualratablevalue>0){
            // print_r($totalannualratablevalue);exit;
            $this->assessment_record_step3($data);
        }
        else{
            $this->index();
        }
        //Add Floor and Apdcl in database
        $floors = $_POST['floors'];
        // print_r($_POST['flatpart']);exit;
        // print_r($_POST['BuildingType']);exit;
        if($_POST['BuildingType'] == 388)
        {
            for($i=1;$i<=$floors;$i++)
            {
                $data =array(
                    'AssessmentKey'     => $data['AssessmentKey'],
                    'floor'             => $i-1 ,
                    'floor_measurement' => $_POST['Amount'][$i+1],
                    'apdcl_consumerid'  => $_POST['ApdclId'][$i]
                );
                // print_r($data['apdcl_consumerid']);exit;
                if($data['apdcl_consumerid'] != '' || $data['floor_measurement'] !='')
                {
                    $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
                }
            }
        }
        if($_POST['BuildingType'] == 387 && $_POST['rcctype'] == 'N')
        {
                $data =array(
                    'AssessmentKey'     => $data['AssessmentKey'],
                    'floor'             => $_POST['flatpart'],
                    'floor_measurement' => $_POST['Amount'][1],
                    'apdcl_consumerid'  => $_POST['ApdclId'][0]   
                );
                // print_r($data);exit;
                
                if($data['apdcl_consumerid'] != '' || $data['floor_measurement'] !='')
                {
                    $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
                }
            }
            if($_POST['BuildingType'] == 387 && $_POST['rcctype'] == 'Y')
            {
                for($i=1;$i<=$floors;$i++)
                {
                    $data =array(
                        'AssessmentKey'     => $data['AssessmentKey'],
                        'floor'             => $i-1,
                        'floor_measurement' => $_POST['Amount'][$i+1],
                        'apdcl_consumerid'  => $_POST['ApdclId'][$i]
                    );
                if($data['apdcl_consumerid'] != '' || $data['floor_measurement'] != '')
                {
                    $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
                }
            }
            // print_r($data);exit;

        }
        else{
            $data =array(
                'AssessmentKey'     => $data['AssessmentKey'],
                'floor'             => 0,
                'floor_measurement' => $_POST['Amount'][0],
                'apdcl_consumerid'  => $_POST['ApdclId']
            );
            // print_r($data);
            $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
        }
        // print_r($_POST['ApdclId'][0]);exit;    
        // if($_POST['ApdclId'] != null)
        // {
        //     // print_r($data);exit;
            
        // }

        // print_r($_POST['ApdclId']);exit;
        // print_r('fanu');exit;
        //Document upload section
            if(!empty( $_FILES['namjari']["name"] )) {
                $ext = pathinfo($_FILES['namjari']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['namjari']["name"]);
                move_uploaded_file($_FILES['namjari']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  1,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['saledeed']["name"] )) {
                $ext = pathinfo($_FILES['saledeed']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['saledeed']["name"]);
                move_uploaded_file($_FILES['saledeed']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  2,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['buildingpermission']["name"] )) {
                $ext = pathinfo($_FILES['buildingpermission']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['buildingpermission']["name"]);
                move_uploaded_file($_FILES['buildingpermission']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  3,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['machinecost']["name"] )) {
                $ext = pathinfo($_FILES['machinecost']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['machinecost']["name"]);
                move_uploaded_file($_FILES['machinecost']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  4,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['builderallotment']["name"] )) {
                $ext = pathinfo($_FILES['builderallotment']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['builderallotment']["name"]);
                move_uploaded_file($_FILES['builderallotment']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  5,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['idproof']["name"] )) {
                $ext = pathinfo($_FILES['idproof']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['idproof']["name"]);
                move_uploaded_file($_FILES['idproof']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  6,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['buildingphoto']["name"] )) {
                $ext = pathinfo($_FILES['buildingphoto']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['buildingphoto']["name"]);
                move_uploaded_file($_FILES['buildingphoto']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  7,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }
            if(!empty( $_FILES['affidavit']["name"] )) {
                $ext = pathinfo($_FILES['affidavit']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).rand(1000,9999).md5($_FILES['affidavit']["name"]);
                move_uploaded_file($_FILES['affidavit']["tmp_name"],"data/documents/".$enclosure);
                $docdata = array( 
                    'AssessmentKey' =>  $data['AssessmentKey'],
                    'Doucments' =>  $enclosure,
                    'document_id' =>  8,
                    'doc_ext' =>  $ext 
                );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }

    }

    public function assessment_record_step3($asmt_data)
    {
        // echo '<pre>';
        // print_r($asmt_data);exit;        
        
        $curr_year = date("Y");
        $data['wef_years'] = range($curr_year, 1961);     
        // $data['zone'] = $this->assmt->fetch_zone();

        // $this->page_data['zone']=$data['zone'];
        $this->page_data['wef_years']=$data['wef_years'];
        $this->page_data['asmt_cal']=$asmt_data;
        // print_r($this->page_data['asmt_cal']);exit;
        $this->page_data['wtax']=$_POST['WaterTax'];
        $this->page_data['building_usage']=$this->assmt->getBuildingUsageByKey($asmt_data['AssessmentKey']);
        // print_r($data);exit;
        // var_dump($this->page_data);    
            
        $this->load->view('Re_Assessment/re_assessmentStep3', $this->page_data);       
        
    }

    public function assessment_record_final()
    {
        // echo '<pre>';
        // print_r($_POST);exit;

        // $count=0;
        // if(isset($_POST))
        // {
        //     $count
        // }
        if($this->session->userdata('data') == $_POST)
        {
            // echo 'no';
            // $this->session->unset_userdata('data',$_POST);
            $msg = 'Property Re-Assessment Successfully';

            $this->page_data['msg']=$msg;
            $this->page_data['post_data']=$_POST;
            // print_r($this->page_data['post_data']);exit;
        


            $this->load->view('Re_Assessment/re_assessementResponse', $this->page_data);
        }
        else{
            $this->session->set_userdata('data',$_POST);
            // echo 'yes';
            if($_POST['total_arrear_amount']>0)
            {
                $rawdata=array(
                    'AssessmentKey'          => $AssessmentKey,
                    'coupon_id'              =>$_POST['coupon_id'],
                    'Orginal_amount'        =>$_POST['orginal_amount'],
                    'discount_amount'        =>$_POST['total_arrear_amount']
                );
                // print_r($rawdata);exit;

                $coupone_result = $this->assmt->insert_Coupon_data("self_assessment_coupons",$rawdata);
            }

            $insert_data= array(
                'Grossarv'              =>$_POST['Grossarv'],
                'generaltax'            =>$_POST['generaltax'],
                'scavangingtax'         =>$_POST['scavangingtax'],
                'watertax'              =>$_POST['watertax'],
                'lighttax'              =>$_POST['lighttax'],
                'urbantax'              =>$_POST['urbantax'],
                'totalannualtax'        =>$_POST['totalannualtax'],
                'totalquarterlytax'     =>$_POST['totalquarterlytax'],
                'yearofconstruction'    =>$_POST['yearofconstruction'],
                'wef'                   =>$_POST['wef'],
                'old_pending_yearly_tax'=>$_POST['old_amount'],
                'old_arrear'            =>$_POST['old_arrear_amount'],
                'totalamount'           =>$_POST['totalamount'],
                'AssessmentKey'         =>$_POST['AssessmentKey'],
                'Old_AssessmentKey'     =>$_POST['Old_AssessmentKey'],
            );
            // print_r($insert_data);exit;
                $insert_result = $this->rassmt->insert_re_assessment("re_assessment_dummy_data",$insert_data);

            if($insert_result == 1){

                $msg = 'Property Re-Assessment Successfully';

                $this->page_data['msg']=$msg;
                $this->page_data['post_data']=$_POST;
                // print_r($this->page_data['post_data']);exit;
            


                $this->load->view('Re_Assessment/re_assessementResponse', $this->page_data);
            }
        }

        
    }

    public function ReAssessmentPayment()
    {  
        // echo '<pre>';
        // print_r($_POST);exit;
        $this->session->unset_userdata('data',$_POST);
        // print_r($this->session->userdata('data'));exit; 

        $assmt_info=$this->assmt->get_unique_no($_POST['Old_AssessmentKey']);
        $zone_short ='';
        switch ($assmt_info->Zone) {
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
        $data['reference_no'] = strtoupper('GMC/'.$zone_short.'/'.$assmt_info->UniqueNo);
        // print_r($data['reference_no']);exit;
        $data['AssessmentKey'] = $_POST['AssessmentKey'];
        $data['Old_AssessmentKey'] = $_POST['Old_AssessmentKey'];
        $data['totalQT'] = $_POST['totalquarterlytax']; //Quarter Tax
        $data['urbantax'] = $_POST['urbantax'];
        $data['totalArrear']= $_POST['previouspanalty'];
        $data['penalty']= $_POST['penalty'];
        
        $data['totalArrearupto201920']= $_POST['previouspanalty201920'];
        $data['penaltyupto201920']= $_POST['penalty201920'];

        $data['old_amount']= $_POST['old_amount'];
        $data['old_arrear_amount']= $_POST['old_arrear_amount'];

        $data['totalArrearlasttwoyear'] =$data['totalArrear']+$data['totalArrearupto201920'];
        $data['penaltylasttwoyear'] =$data['penalty']+$data['penaltyupto201920'];


        $data['totalAT'] = ($data['totalQT']*4)+$data['urbantax']+$data['totalArrear']+$data['penalty']+$data['totalArrearupto201920']+ $data['penaltyupto201920']+$data['old_arrear_amount']+ $data['old_amount']; //Anunal Tax
        // $data['totalamount']= $_POST['totalamount'];



        // print_r($data['totalAT']);exit;

        $this->load->view('Re_Assessment/re_assessmentBillDeskPayment',$data);
    }

    public function billdesk_payment()
    {
    
    // print_r($_POST);exit;    
    // if(isset($_SESSION['csc']['user']->csc_id)){
        
        //     $data['csc_id'] =$_SESSION['csc']['user']->csc_id;
        //     $data['totalamount'] =$_POST['totalamount'];
        //     $data['assessment_id']=$_POST['assessment_id'];
        
        //     $this->load->view('csc/csc_payment', $data);
        // }
        
    $assessment_id= $_POST['Old_AssessmentKey'];
    // print_r($assessment_id);exit;    
   // $reference_no= $_POST['reference_no'];
    
     $totalamount= $_POST['totalamount'];
    //$totalamount= 1;
    

        $data=array();
        $data['title']='Payment';

        $trans =array();
             
        $security_id = "gmc";

        $checksum_key = "7tolz2oatmCl";

        $merchant_id = "GMC";

        $tnx_no = rand(1000,9999);

        $amount = number_format((float)$totalamount, 2, '.', '');
        // $amount = number_format((float)1, 2, '.', '');

        $txtAdditionalInfo1 = $assessment_id;
        $txtAdditionalInfo2 = $_POST['assessment_id'];


        $return_url = base_url('Re_AssessmentController/billdesk_response');

        // echo $return_url;exit;
        $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo2.'|NA|NA|NA|NA|'.$return_url;
        $newmsg = $str.'|'.$checksum_key;

        $checksumlower= hash('sha256', $newmsg ); 
        
        $checksum = strtoupper($checksumlower);

        $newmsg = $str.'|'.$checksum;

        $data['msg']=$newmsg;
        print_r($data['msg']);exit;
        $sending_data=array(
            'merchant_id'           =>$merchant_id,
            'tnx_no'                =>$tnx_no,
            'amount'                =>$amount,
            'security_id'           =>$security_id,
            'txtAdditionalInfo1'    =>$txtAdditionalInfo1,
            'txtAdditionalInfo2'    =>$txtAdditionalInfo1,
            'checksum'              =>$checksum
        );

        $insert = $this->qpay->insert_sending_data("billdesk_s2s_response",$sending_data);

        $this->load->view('bill_deskpayment_request', $data);
        
    }

    public function billdesk_response()
    {
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        $msg="GMC|1587558|YHMP1549590492|037463|1912.00|HMP|545964|02|INR|DIRECT|02-037463|NA|00000000.00|09-11-2022 10:02:03|0300|NA|NA|19-85-1000020|19-85-1000021|NA|NA|NA|NA|NA|PGS10001-Success|5406D99A746A7D96860B4E7EA46C61C2BA2D51506AE53F7268E21CBEC94C446E";
        // $msg=$_POST['msg'];
        // $msg="test";
        $splitdata = explode('|', $msg);
        //get unique no
        $assmt_info=$this->rassmt->get_assessment_data($splitdata[17]);

        // print_r($assmt_info);exit;
        
        $zone_short = substr($assmt_info->Zone, 0,1);
        // echo '<pre>';
        // print_r($assmt_info);exit;

        $FinancialYear = 202223;
        $zone_short ='';
        switch ($assmt_info->Zone) {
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
        $reference_no = strtoupper('GMC/'.$zone_short.'/'.$assmt_info->UniqueNo);
        // print_r($splitdata[24]);exit;
        
    //    var_dump($splitdata);

        $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk

        if($msg!="")
        {
        $code = substr(strrchr($msg, '|'), 1); //Last check sum value
        $string_new=str_replace('|'.$code,"",$msg);//string replace : with empy space
        $new_new = $string_new."|".$checksum_key;
        $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum
   
        if($splitdata[14]=='0300') // success trans condition
        // if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition

        {
            $lid=$splitdata[18];
            $msg="<label style='color:green;'>Thank you we have received your payment </label>";

            $payment =array();
            $payment['AssessmentKey']       =$lid;
            $payment['prn']                 =$splitdata[1];
            $payment['BillType']            ='SELF';
            $payment['Quarter']             = 4;
            $payment['Status']              =$splitdata[24];
            $payment['BillAmount']          =$splitdata[4];
            $payment['AmountPaid']          =$splitdata[4];
            $payment['PaymentMode']         ='Online';
            $payment['IsPaymentConfirmed']  ='Y';
            $payment['ReceivedDateTime']    = $date;
            $payment['Zone']                = $zone_short;
            $payment['OwnerName']           = $assmt_info->OwnerName;
            $payment['Year']                = $FinancialYear;
            

            $check_bill_payment = $this->assmt->check_bill_payment($lid, $FinancialYear);
            // $check_bill_payment = 0;
            
            
            if($check_bill_payment == 0){
                $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);

                $assesse_data=array(
                    'FirstName'                     =>$assmt_info->FirstName,
                    'FatherName'                    =>$assmt_info->FatherName,
                    'Gender'                        =>$assmt_info->Gender,
                    'DateOfBirth'                   =>$assmt_info->DateOfBirth,
                    'EmailId1'                      =>$assmt_info->EmailId1,
                    'Emailid2'                      =>$assmt_info->EmailId2,
                    'MobileNo1'                     =>$assmt_info->MobileNo1,
                    'LandLineNo1'                   =>$assmt_info->LandLineNo1,
                    'PresentAddress'                =>$assmt_info->PresentAddress,
                    'PermanentAddress'              =>$assmt_info->PermanentAddress,
                    'Zone'                          =>$assmt_info->Zone,
                    'Ward'                          =>$assmt_info->Ward,
                    'dag_no'                        =>$assmt_info->dag_no,
                    'patta_no'                      =>$assmt_info->patta_no,
                    'CreatedBy'                     =>'SELF'
                );
                // print_r($assesse_data);exit;
                $assid=$this->assmt->insert_assesse_data($assesse_data);
                // print_r($assid);exit;
                
                $tax_data = $this->rassmt->get_tax_data($lid);
                // print_r($tax_data);exit;

                if($assmt_info->Wef)
                {
                    $wef = $assmt_info->Wef;
                }
                if($assmt_info->WEF)
                {
                    $wef = $assmt_info->WEF;
                }
                
                $re_assessment_data=array(
                    'AssesseId'                     =>$assid,
                    'PropertyId'                     =>$assmt_info->PropertyId,
                    'Zone'                          =>$assmt_info->Zone,
                    'Zone_Old'                      =>$assmt_info->Zone_Old,
                    'Ward'                          =>$assmt_info->Ward,
                    'Ward_Old'                      =>$assmt_info->Ward_Old,
                    'AssessmentKey'                 =>$lid,
                    'AssessmentKey_Old'             =>$splitdata[17],
                    'UniqueNo'                      =>$assmt_info->UniqueNo,
                    'HoldingNo'                     =>($assmt_info->HoldingNo)+1,
                    'HoldingNo_Old'                 =>$assmt_info->HoldingNo,
                    'ReAssessmentNo'                =>1,
                    'OwnerName'                     =>$assmt_info->OwnerName,
                    'FatherName'                    =>$assmt_info->FathersName,
                    'GeneralFlag'                   =>'SELF',
                    'HouseNo'                       =>$assmt_info->HouseNo,
                    'LocationName'                  =>$assmt_info->LocationName,
                    'LaneDetails'                   =>$assmt_info->LaneDetails,
                    'ByLaneDetails'                 =>$assmt_info->ByLaneDetails,
                    'BuildingUsage'                 =>$assmt_info->BuildingUsage,
                    'LandType'                      =>$assmt_info->LandType,
                    'BuildingType'                  =>$assmt_info->BuildingType,
                    'WaterConnAvailability'         =>'N',
                    // 'WaterConnAvailability'         =>$assmt_info->AvailOfWaterPipeConn,
                    'Wef'                           =>$wef,
                    
                    'GrossArv'                      =>$tax_data->Grossarv,
                    'GeneralTax'                    =>$tax_data->generaltax,
                    'LightTax'                      =>$tax_data->lighttax,
                    'WaterTax'                      =>$tax_data->watertax,
                    'ScavengingTax'                 =>$tax_data->scavangingtax,
                    // 'PropertyTax'                   =>$tax_data->totalquarterlytax,
                    'PropertyTax'                   =>1,

                    'UrbanTax'                      =>$tax_data->urbantax,
                    
                    'YearOfConstruction'            =>$assmt_info->YearOfConstruction,           
                    'RoadNo'                        =>$assmt_info->RoadNo,         
                    'RoadNo_Old'                    =>$assmt_info->RoadNo_Old,
                    'IssuedBy'                      =>'SELF',
                    'IssuedDate'                    =>$date,
                    'ReassessMutationId'            =>0,
                    'ReassessFlag'                  =>'N',          
                    'ReAssessmentDate'              =>$date,          
                    'dag_no'                        =>$assmt_info->dag_no,
                    'patta_no'                      =>$assmt_info->patta_no,
                    
                );
                // print_r($re_assessment_data);exit;
                
                $re_assessment_data_id = $this->rassmt->insert_re_assessment("assessment_mutation",$re_assessment_data);
                // print_r($re_assessment_data_id);exit;
                
                $update= array(
                    'ReAssessmentflag'      =>'Y'
                );
                
                $update_data = $this->assmt->updateToSRO($splitdata[17],$update);
            }
            
            $couponinfo = $this->assmt->get_coupon_details($splitdata[17]);
            
            $data['PRN']    =$splitdata[1];
            $data['AssessmentKey']    =$splitdata[17];
            $data['Status']=$splitdata[24];
            $data['msg']=$msg;
            $data['BillAmount']=$splitdata[4];
            $data['tracking_id']=$splitdata[2];
            $data['bank_ref_no']=$splitdata[3];
            $data['reference_no']=$reference_no;
            $data['OwnerName']=$assmt_info->OwnerName;
            $data['Zone']=$assmt_info->Zone;
            $data['FatherName']=$assmt_info->FatherName;
            $data['Year']=$FinancialYear;
            $data['YearOfConstruction']=$assmt_info->YearOfConstruction;
            $data['couponinfo']=$couponinfo;



            // print_r($couponinfo);exit;
             $this->load->view('Re_Assessment/re_assmt_payment_response',$data);
            
        }else{
        //  echo "<pre>";
        // print_r($splitdata);
            $msg="<label style='color:red;'>Sorry, your payment didnt went through. Please try again</label>";

            $data['msg']=$msg;
            $data['Status']=$splitdata[24];
            $data['page']='payment_response';
            

            //$this->load->view('home_theme',$data);           
           $this->load->view('selfpayment_fail',$data);
             

        }

        }
    }

    public function ReAssessmentBillDeskPayment()
    {

        // print_r($_POST);exit;
        $data['Year']=$_POST['Year'];
        $data['OwnerName']=$_POST['OwnerName'];
        $data['FatherName']=$_POST['FatherName'];
        $data['AssessmentKey']=$_POST['AssessmentKey'];
        $data['reference_no']=$_POST['reference_no'];
        $data['Zone']=$_POST['Zone'];
        $data['YearOfConstruction']=$_POST['YearOfConstruction'];

        $data['PRN']=$_POST['PRN'];
        $data['Status'] =$_POST['Status'];
        $data['BillAmount']=$_POST['BillAmount'];

        $data['discount_amount']=$_POST['discount_amount'];
        $data['Orginal_amount'] =$_POST['Orginal_amount'];
        $data['coupon_name']=$_POST['coupon_name'];

       /* $data['PRN']='asdasd';
        $data['Status'] ="Success";
        $data['BillAmount']="5654";*/

        $this->load->library('pdf');
        $filename=$_POST['PRN'];
       // $filename='dasd';
        $html = $this->load->view('Re_Assessment/re_assmt_money_receipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }
}

/* End of file Starter.php */
/* Location: ./application/controllers/Starter.php */