<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class OldHoldingAssessmentController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('OldHolding_Model','ohm');
        $this->load->model('Assessement_model','assmt');
        $this->load->library('session');
    }

    public function index()
    {   
    
        $curr_year = '2019';
        $this->page_data['tax_paid_upto'] = range($curr_year, 1961);    

        $this->load->view('header');
        $this->load->view('OldHoldingAssessment/old_holding_details', $this->page_data);
        $this->load->view('footer');
        
    }

    public function old_holding_record()
    {
        // print_r($_POST);exit;
        $old_holding_doc ='';
        $old_receipt_doc ='';
        if(!empty( $_FILES['olddoc']["name"] )) {
            $ext = pathinfo($_FILES['olddoc']["name"], PATHINFO_EXTENSION);
            $enclosure = strtotime(date('d-m-y')).rand(1000,9999).'.'.$ext;
            move_uploaded_file($_FILES['olddoc']["tmp_name"],"data/documents/".$enclosure);

            $old_holding_doc =$enclosure;
        }
        if(!empty( $_FILES['old_receipt']["name"] )) {
            $ext = pathinfo($_FILES['old_receipt']["name"], PATHINFO_EXTENSION);
            $enclosure = strtotime(date('d-m-y')).rand(1000,9999).'.'.$ext;
            move_uploaded_file($_FILES['old_receipt']["tmp_name"],"data/documents/".$enclosure);

            $old_receipt_doc =$enclosure;
        }

        $arrear=0;
        $tax_paid_diff= 2022 - $_POST['taxpaidupto'];
        $arrear = $_POST['ytax']*$tax_paid_diff;

        $ref_no =strtotime(date('d-m-y H:i:s')).rand(1000,9999);
        $data=array(
            'HoldingNo_Old'             =>$_POST['oldholding'],
            'OwnerName'                 =>$_POST['name'],
            'Ward_Old'                  =>$_POST['oldward'],
            'yearly_tax_amount'         =>$_POST['ytax'],
            'tax_paid_upto'             =>$_POST['taxpaidupto'],
            'arrear'                    =>$arrear,
            'old_holding_doc'           =>$old_holding_doc,
            'old_receipt'               =>$old_receipt_doc,
            'ref_no'                    =>$ref_no
        );

        $old_holding_details = $this->ohm->insert_old_holding_data($data);

        // print_r($old_holding_details);
        if($old_holding_details == 1)
        {
            $curr_year = date("Y");
            $data['wef_years'] = range($curr_year, 1961);     
            $data['ward'] = $this->assmt->new_fetch_ward();
            // $data['zone'] = $this->ohm->fetch_zone();
            // print_r($data['ward']);exit;


            // $this->page_data['zone']=$data['zone'];
            $this->page_data['ward']=$data['ward'];
            $this->page_data['wef_years']=$data['wef_years'];

            $this->page_data['old_ref_no']=$ref_no;
            $this->page_data['oldholding']=$_POST['oldholding'];

            
            // $this->load->view('header');
            $this->load->view('OldHoldingAssessment/SelfAssessment', $this->page_data);
            // $this->load->view('footer');
        }
    }

        public function assessment_record_step1()
        {
        // date_default_timezone_set('Asia/Kolkata');
        // $date = date('d-m-Y');
      
        // $assid=$this->assmt->fetch_AssesseId();
        // if($assid == '')
        // {
        //     $assid = 1;
        // }
        // else
        // {
        //     $assid=$assid+1;
        // }

        // $unique=$this->assmt->fetch_UniqueNo();
        // if($unique == '')
        // {
        //     $unique = 1000001;
        // }
        // else
        // {
        //     $unique=$unique+1;
        // }
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d');
        
        $ward_new=$_POST['wardnonew'];
        $ward_new=substr($ward_new, 0, 2);
        // print_r($ward_new);exit;

        $gen_flag='OLD_SELF';
        $Created_by='SELF';

        if($_SESSION['csc']['user']->csc_id  == '')
        {
            $gen_flag = 'OLD_SELF';
            $Created_by='SELF';
            $AssessmentKeyIssuedBy ='SELF';
        }
        else
        {
            $gen_flag = 'OLD_SELF';
            $AssessmentKeyIssuedBy='CSC';
            $Created_by= $_SESSION['csc']['user']->csc_id;
        }
        if($_POST['livelocation'] == '')
        {
            $location = $_POST['showlocation'];
        }
        else{
            $location = $_POST['livelocation'];
        }
        $assesse_data=array(
            'FirstName'                     =>$_POST['ownername'],
            'FatherName'                    =>$_POST['guardname'],
            'Gender'                        =>$_POST['gender'],
            'DateOfBirth'                   =>$_POST['dob'],
            'EmailId1'                      =>$_POST['EmailID1'],
            'Emailid2'                      =>$_POST['EmailID2'],
            'MobileNo1'                     =>$_POST['mobilenumber'],
            'LandLineNo1'                   =>$_POST['landlineno'],
            'PresentAddress'                =>$_POST['presentaddress'],
            'PermanentAddress'              =>$_POST['permanentaddress'],
            'Zone'                          =>$_POST['zone'],
            'Ward'                          =>$_POST['wardno'],
            'dag_no'                        =>$_POST['dagno'],
            'patta_no'                      =>$_POST['pattano'],
            'CreatedBy'                     =>$Created_by
        );

        $assid=$this->assmt->insert_assesse_data($assesse_data);

        $asseseid =array(
            'AssesseId'     =>$assid
        );

        $uniqueno = $this->assmt->insert_uniqueno($asseseid);
        
        $insert_data=array(
            'AssessmentKey'                 =>$ward_new.'-'.$_POST['roadno'].'-'.$uniqueno*10,
            'AssesseId'                     =>$assid,
            'UniqueNo'                      =>$uniqueno,
            'HoldingNo'                     =>$uniqueno*10,
            'HoldingNo_Old'                 =>$_POST['oldholding'],
            'Zone'                          =>$_POST['zone'],
            'Ward'                          =>$ward_new,
            'Ward_Old'                      =>$_POST['wardno'],
            'HouseNo'                       =>$_POST['houseno'],
            'LocationName'                  =>$location,
            'LaneDetails'                   =>$_POST['lane'],
            'ByLaneDetails'                 =>$_POST['bylane'],
            'OwnerName'                     =>$_POST['ownername'],
            'FathersName'                   =>$_POST['guardname'],
            'GeneralFlag'                   =>$gen_flag,
            'YearOfConstruction'            =>$_POST['yearofconstruction'],           
            'BuildingUsage'                 =>$_POST['buildingusage'],
            'QtaxPaidUpto'                  =>$_POST['generaltaxqtrly'],           
            'LandType'                      =>$_POST['landtype'],
            'BuildingType'                  =>$_POST['buildingtype'],
            'RoadNo'                        =>$_POST['roadno'],         
            'RoadName'                      =>$_POST['roadname'],
            'WEF'                           =>$_POST['wef'],
            'DateOfAssessment'              =>$date,          
            'dag_no'                        =>$_POST['dagno'],
            'patta_no'                      =>$_POST['pattano'],
            'AssessmentKeyIssuedBy'         =>$AssessmentKeyIssuedBy,
           
        );
        
        // $data=array(
        //     'AssessmentKey'                 =>$ward_new.'-'.$_POST['roadno'].'-'.$unique*10,
        //     'declaration_check'             =>'Y',
        //     'declaration'                   =>'I '.$_POST['ownername'].' S/o, D/o '.$_POST['guardname'].' Declare That These Property Does not have Any Previous Holding No.'
        // );
        
        $ass_result=$this->assmt->insert_assessment_data($insert_data);
        
        // $result=$this->assmt->insert_assesse_data($assesse_data);
        
        // $declaration=$this->assmt->insert_declaration_data($data);

        //Update old Holding record

        $old_ref_no = $_POST['old_ref_no'];
        // print_r($insert_data['AssessmentKey']);exit;
        $old_holding_data=array(
            'AssessmentKey' =>$insert_data['AssessmentKey']
        );

        $res= $this->ohm->update_old_holding_data($old_ref_no, $old_holding_data);
        
        $this->assessment_record_step2($insert_data,$assesse_data,$old_ref_no);
        
        
    }


    public function assessment_record_step2($asmt_data,$assesse_data,$old_ref_no)
    {
        
        $this->page_data['asmt_info']=$asmt_data;
        $this->page_data['asse_info']=$assesse_data;
        $this->page_data['old_ref_no']=$old_ref_no;
        
        if($asmt_data['BuildingUsage'] == 386){

            $msg = 'Assessment Created Successfully';
            $this->page_data['msg']=$msg;
            $this->page_data['assmt_key']=$asmt_data['AssessmentKey'];
            // print_r($asmt_data['AssessmentKey']);exit;

                $this->load->view('OldHoldingAssessment/SelfAssessementResponse', $this->page_data);
        }
        
        elseif($asmt_data['Zone']){
            
            
            $this->load->view('OldHoldingAssessment/SelfAssessmentCal', $this->page_data);
            
        }
        
        else{
            
            $this->index();
            
        }
          
    }
    
    public function assessment_record_step3($asmt_data)
    {
        
        // print_r($_POST['WaterTax']);exit;        
        
        $curr_year = date("Y");
        $data['wef_years'] = range($curr_year, 1961);     
        // $data['zone'] = $this->assmt->fetch_zone();

        // $this->page_data['zone']=$data['zone'];
        $this->page_data['wef_years']=$data['wef_years'];
        $this->page_data['asmt_cal']=$asmt_data;
        $this->page_data['wtax']=$_POST['WaterTax'];
        $this->page_data['building_usage']=$this->assmt->getBuildingUsageByKey($asmt_data['AssessmentKey']);
        // print_r($data);exit;
        // var_dump($this->page_data);        
        $this->load->view('OldHoldingAssessment/SelfAssessmentStep3', $this->page_data);       
        
    }


    public function assessment_record_final()
    {
        
        // print_r($_POST);exit;    
        if($_POST['AssessmentKey']){

            
            $AssessmentKey=$_POST['AssessmentKey'];
              
            $tax_data=array(
                'GrossArv'                      =>$_POST['Grossarv'],
                'GeneralTax'                    =>$_POST['generaltax'],
                'LightTax'                      =>$_POST['lighttax'],
                'WaterTax'                      =>$_POST['watertax'],
                'ScavengingTax'                 =>$_POST['scavangingtax'],
                'UrbanTax'                      =>$_POST['urbantax'],
            );


            $ass_result=$this->assmt->update_assessment_data($tax_data,$AssessmentKey);
            // print_r($_POST['total_arrear_amount']);exit;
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

            if($ass_result == 1){

                $msg = 'Assessment Created Successfully';

                $this->page_data['msg']=$msg;
                $this->page_data['post_data']=$_POST;
                // print_r($this->page_data['post_data']);exit;
            


                $this->load->view('OldHoldingAssessment/SelfAssessementResponse', $this->page_data);
            }

        }

        else{

           // print_r($_POST['AssessmentKey']);exit;
            $this->index();

        }

        
    }

    public function SelfAssessmentPayment()
    {
        // print_r($_POST);exit;
        $assessment_id= $_POST['AssessmentKey'];
   // $reference_no= $_POST['reference_no'];
    
     $totalamount= $_POST['totalamount'];
    // $totalamount= 1;
    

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


        $return_url = base_url('Selfassesment/billdesk_response');

        // echo $return_url;exit;
        $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo1.'|NA|NA|NA|NA|'.$return_url;
        $newmsg = $str.'|'.$checksum_key;

        $checksumlower= hash('sha256', $newmsg ); 
        
        $checksum = strtoupper($checksumlower);

        $newmsg = $str.'|'.$checksum;

        $data['msg']=$newmsg;
        // print($data['msg']);exit;
        $this->load->view('bill_deskpayment_request', $data);
    
    }
    public function calculate()
    {
        // print_r($_POST);exit;
        // print_r($this->input->post('residential'));exit;
        
        

        // print_r($get_arrear_upto_2009);exit;

        $this->load->model('Self_assesment');

        $this->load->helper('file'); 
        // print_r($this->input->post('Zone'));exit;

        $zone =$this->input->post('Zone');
        $ward =$this->input->post('Ward');
        $roadname =$this->assmt->get_road_name($this->input->post('RoadName'));
        
        $BuildingType =$this->input->post('BuildingType');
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
        // $penaltyyear=$year - 2;

        // // Discount coupon part
        // $lastTwoYeararrear = 0;
        // $arrearupto201920 = 0;

        // if($penaltyyear >2)
        // {
        //     $lastTwoYeararrear = 2;

        //     $arrearupto201920 = $penaltyyear-$lastTwoYeararrear;
        // }
        // else
        // {
        //     $lastTwoYeararrear = $penaltyyear;
        // }
        $data['title']= 'Dashboard';
        $data['total_construction_cost']= $total_construction_cost;
        $data['yearofconstruction']= $_POST['yearofconstruction'];
        $data['wef']= $_POST['wef'];
        $data['totalannualratablevalue']= $totalannualratablevalue;
        
        // $data['penaltyyear'] = $penaltyyear;
        // $data['lasttwoyeararrear'] = $lastTwoYeararrear;
        // $data['arrearupto201920'] = $arrearupto201920;

        $dis_info=$this->assmt->getDicountedArearBill();

        $get_arrear_upto_2009 = $this->ohm->get_arrear_upto_2009($this->input->post('old_ref_no')); //arrear_upto 2009 for old holding no.

        $get_annual_tax_upto_2022 = $this->ohm->get_annual_tax_upto_2022($this->input->post('old_ref_no')); //arrear_upto 2009 for old holding no.
        $tax_paid_upto = $this->ohm->tax_paid_upto($this->input->post('old_ref_no')); //arrear_upto 2009 for old holding no.

        $data['coupon_id']=$dis_info['coupon_info'][0]->id;
        $data['coupon_scheme']=$dis_info['coupon_info'][0]->coupon_name;
        $data['dicount_amount']=$dis_info['coupon_info'][0]->dicount_amount;

        $data['get_annual_tax_upto_2022']=$get_annual_tax_upto_2022*2;
        $data['arrear_upto_2009']=$get_arrear_upto_2009-($get_annual_tax_upto_2022*2);
        $data['tax_paid_upto']=$tax_paid_upto;

        // print_r($get_arrear_upto_2009);exit;

        // $data['totalanvdeductamount']= $totalanvdeductamount;
        $data['AssessmentKey']= $this->input->post('AssessmentKey');
        //print_r("expression".$totalannualratablevalue);exit;
        // print_r($data['AssessmentKey']);exit;

        if($totalannualratablevalue>0){
            $this->assessment_record_step3($data);
        }
        else{
            $this->index();
        }
        //Add Floor and Apdcl in database
        $floors = $_POST['floors'];
        if($_POST['BuildingType'] == 387 ||$_POST['BuildingType'] == 388)
        {
            for($i=0;$i<$floors;$i++)
            {
                $data =array(
                    'AssessmentKey'     => $data['AssessmentKey'],
                    'floor'             => $i,
                    'floor_measurement' => $_POST['Amount'][$i+1],
                    'apdcl_consumerid'  => $_POST['ApdclId'][$i]
                );
                // print_r($data);
                
                $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
            }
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

}