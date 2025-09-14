<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AssessementController extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Assessement_model','assmt');
        $this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
    }

    public function index()
    {   
        $curr_year = date("Y");
        $data['wef_years'] = range($curr_year, 1961);     
        $data['ward'] = $this->assmt->new_fetch_ward();
        // $data['zone'] = $this->assmt->fetch_zone();
        // print_r($data['ward']);exit;


        // $this->page_data['zone']=$data['zone'];
        $this->page_data['ward']=$data['ward'];
        $this->page_data['wef_years']=$data['wef_years'];
        // print_r($data);exit;
        // $this->load->view('selfpayment_response', $this->page_data);
        $this->load->view('Assessment', $this->page_data);
    }
    
    public function AssessementKeyDetails()
    {

        $as_key=$_GET['As_key'];

        //String asmentProId = billHelp.checkAssessmentWhetherReAssessedReturnPropertyId(as_key);
        //print_r("as_key : ".$as_key);exit;

        $yearDetails = $this->assmt->DisplayYearlyBillDetailsInBillBox($as_key);

        $this->page_data['yearDetails']=$yearDetails;



        $this->load->view('YearlyBillDetails', $this->page_data);
    }


    public function assessment_record_step1()
    {

        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d');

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
        
        $ward_new=$_POST['wardnonew'];
        $ward_new=substr($ward_new, 0, 2);
        // print_r($ward_new);exit;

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
            'patta_no'                      =>$_POST['pattano']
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
            'Zone'                          =>$_POST['zone'],
            'Ward'                          =>$ward_new,
            'Ward_Old'                      =>$_POST['wardno'],
            'HouseNo'                       =>$_POST['houseno'],
            'LocationName'                  =>$location,
            'LaneDetails'                   =>$_POST['lane'],
            'ByLaneDetails'                 =>$_POST['bylane'],
            'OwnerName'                     =>$_POST['ownername'],
            'FathersName'                   =>$_POST['guardname'],
            'GeneralFlag'                   =>'SRA',
            'YearOfConstruction'            =>$_POST['yearofconstruction'],           
            'BuildingUsage'                 =>$_POST['buildingusage'],
            'QtaxPaidUpto'                  =>$_POST['generaltaxqtrly'],           
            'LandType'                      =>$_POST['landtype'],
            'BuildingType'                  =>$_POST['buildingtype'],
            'RoadNo'                        =>$_POST['roadno'],         
            'RoadName'                      =>$_POST['roadname'],
            'WEF'                           =>$_POST['yearofconstruction'],
            'DateOfAssessment'              =>$date,          
            'dag_no'                        =>$_POST['dagno'],
            'patta_no'                      =>$_POST['pattano'],
            'AssessmentKeyIssuedBy'         =>'GMC',
           
        );
        


        $ass_result=$this->assmt->insert_assessment_data($insert_data);

        $this->assessment_record_step2($insert_data,$assesse_data);
        
    }


    public function assessment_record_step2($asmt_data,$assesse_data)
    {
        
        $this->page_data['asmt_info']=$asmt_data;
        $this->page_data['asse_info']=$assesse_data;
        
        if($asmt_data['BuildingUsage'] == 386){

            $msg = 'Assessment Created Successfully';
            $this->page_data['msg']=$msg;
            $this->page_data['assmt_key']=$asmt_data['AssessmentKey'];
            // print_r($asmt_data['AssessmentKey']);exit;

                $this->load->view('SelfAssessementResponse', $this->page_data);
        }
        
        elseif($asmt_data['Zone']){
            
            
            $this->load->view('assessmentCal', $asmt_data);
            
        }
        
        else{
            
            $this->index();
            
        }
        
        
        
        
        
    }
    
    public function assessment_record_step3($asmt_data)
    {
        
        // print_r($asmt_data);exit;        
        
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
        $this->load->view('AssessmentStep3', $this->page_data);       
        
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

            if($ass_result){
                
                $msg = 'Assessment Created Successfully';
                
                $this->page_data['msg']=$msg;
                $this->page_data['post_data']=$_POST;
                // print_r($this->page_data['post_data']);exit;
                
                
                $asmt_key=$this->assmt->get_assessment_data($_POST['AssessmentKey']);
                // print_r($asmt_key);exit;    
                
                $this->page_data['holding_no']=$asmt_key->HoldingNo;
                
                $g_zone_hid=$asmt_key->Zone;
                // print_r($g_zone_hid);exit;
                $g_ward=$asmt_key->Ward;
                $g_finyear='202223';    
                $g_no_bills=1;

                $pdf_counter=$this->assmt->getAssessePdfCount($g_zone_hid,$g_ward);

               // print_r($pdf_counter);exit;

                $sl_no=sprintf('%05s', $pdf_counter);


                         $bill_no='202223'.substr($g_zone_hid, 0, 1).$g_ward.$sl_no;

                         // $i++;
                         // $pdf_counter++;

                        // $bill_no=$asmt_key->BillNumber;

                         $prev_fin_yr='202122';

                         $arrearAmount=$_POST['previouspanalty'];
                        //  print_r(round(($arrearAmount*.1)));exit;

                        // exit;
                         $billid=$this->assmt->fetch_BillId();
                            if($billid == '')
                            {
                                $billid = 1;
                            }
                            else
                            {
                                $billid=$billid+1;
                            }
                        $totalbillamount= ($asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->ScavengingTax)*4+$asmt_key->UrbanTax+$arrearAmount+round($arrearAmount*.1)+$asmt_key->PropertyTax;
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
                    'Q2BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->ScavengingTax,
                    'Q3BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->ScavengingTax,
                    'Q4BillAmount'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->ScavengingTax,

                    'BillNumber'=>$bill_no,

                    'ArrearAmount'=>$arrearAmount,
                    'TotalPenaltyAmount'=>round($arrearAmount*.1),
                    // 'TotalBillAmount'=>$asmt_key->PropertyTax,
                    'TotalBillAmount'=>$totalbillamount,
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
                 );
                    // print_r($r_data);exit;
                    // 
                    
                $result = $this->assmt->insert_property_tax_yearly_bills($r_data);
                // print_r($asmt_keys);exit;

                $this->load->view('AssessementResponse', $this->page_data);
            }

        }

        else{

           // print_r($_POST['AssessmentKey']);exit;
            $this->index();

        }

        
    }
    public function calculate()
    {
        // print_r($_POST);exit;
        // print_r($this->input->post('residential'));exit;
        $this->load->model('Self_assesment');

        $this->load->helper('file'); 
        // print_r($this->input->post('Ward'));exit;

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
                                        $total_construction_cost=round((($total_cost+$parking+$mezzanine)*$tile_rate)*$imaginary+$machinerycost); // ((total cost + parking + machinery + mezzanine)*Tiles_rate)*imaginary)
                                    }
                                    else{
                                        $total_construction_cost=round((($total_cost+$parking+$mezzanine)*$w_tile_rate)*$imaginary+$machinerycost); // ((total cost + parking + machinery + mezzanine)*Tiles_rate)*imaginary)
                                        // print_r($total_construction_cost);exit;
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
        $penaltyyear=$year - $_POST['yearofconstruction'];
        // print_r($penaltyyear);exit;

        $data['ass_key'] =$_POST;
        $data['title']= 'Dashboard';
        $data['total_construction_cost']= $total_construction_cost;
        $data['yearofconstruction']= $_POST['yearofconstruction'];
        $data['totalannualratablevalue']= $totalannualratablevalue;
        
        $data['penaltyyear'] = $penaltyyear;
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
        for($i=0;$i<$floors;$i++)
            {
                $data =array(
                    'AssessmentKey'     => $data['AssessmentKey'],
                    'floor'             => $_POST['floors'],
                    'floor_measurement' => $_POST['Amount'][$i],
                    'apdcl_consumerid'  => $_POST['ApdclId'][$i]
                );
                // print_r($data);
                $datainsert = $this->assmt->apdcldata_inserted('assessement_apdcl',$data);
            }
        //Document upload section
        if ($_FILES['namjari']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure = $str."".rand(8,10000)."".$_FILES["namjari"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["namjari"]["tmp_name"],"data/documents/".$enclosure);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                // print_r($docdata);exit;
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['saledeed']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure1 = $str."".rand(8,10000)."".$_FILES["saledeed"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["saledeed"]["tmp_name"],"data/documents/".$enclosure1);
                
                $docdata = array(                                   
                    'Doucments' =>  $enclosure1,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['buildingpermission']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure2 = $str."".rand(8,10000)."".$_FILES["buildingpermission"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["buildingpermission"]["tmp_name"],"data/documents/".$enclosure2);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure2,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['machinecost']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure3 = $str."".rand(8,10000)."".$_FILES["machinecost"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["machinecost"]["tmp_name"],"data/documents/".$enclosure3);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure3,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['builderallotment']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure4 = $str."".rand(8,10000)."".$_FILES["builderallotment"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["builderallotment"]["tmp_name"],"data/documents/".$enclosure4);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure4,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['idproof']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure5 = $str."".rand(8,10000)."".$_FILES["idproof"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["idproof"]["tmp_name"],"data/documents/".$enclosure5);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure5,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       
            if ($_FILES['buildingphoto']['name']) 
            {
                $str=strtotime(date('d-m-y'));
                $enclosure6 = $str."".rand(8,10000)."".$_FILES["buildingphoto"]["name"];
                // echo $enclosure;
                move_uploaded_file($_FILES["buildingphoto"]["tmp_name"],"data/documents/".$enclosure6);
                $docdata = array(                                   
                    'Doucments' =>  $enclosure6,
                    'AssessmentKey' =>  $data['AssessmentKey']
                    );
                $docinsert = $this->assmt->get_doc_inserted_id('assessement_documents',$docdata);
            }       

    }
    
    public function get_assessment_record()
    {
        $ass_key=$_GET['AssessmentKey'];

        $result=$this->asm->get_assessment_data($ass_key);
        
        if($result)
        {          
            $output = $result;         
        }

        else
        {   
            $output = $this->get_reassessment_record($ass_key);
        }
        
        echo json_encode($output);  
    }


    public function get_reassessment_record($ass_key)
    {
        

        $result=$this->asm->get_reassessment_data($ass_key);
        
        if($result)
        {          
            $output = $result;         
        }

        else
        {   
            $output = 'Assessment Info Error';       
        }
        
        return $output; 
    }

    function fetch_zone()
    {
        // print_r($this->input->post('ward_id'));exit;
        if($this->input->post('ward_id'))
        {
            echo $this->assmt->fetch_zone($this->input->post('ward_id'));
        }
    }
    function fetch_new_ward()
    {
        if($this->input->post('ward_name'))
        {
            echo $this->assmt->fetch_new_ward($this->input->post('ward_name'));
        }
    }
    function fetch_road()
    {
        $zone_name=$this->input->post('zone');
        $ward_name=$this->input->post('ward');

    //    print_r($this->input->post('zone'));exit;

        if($zone_name)
        {
            echo $this->assmt->fetch_road($zone_name,$ward_name);
        }
    }
    function fetch_road_no()
    {
        $road_name=$this->input->post('road');

        if($road_name)
        {
            echo $this->assmt->fetch_road_no($road_name);
        }
    }

    function fetch_build_type()
    {

        echo $this->assmt->fetch_build_type();
    }    

    function fetch_build_usage()
    {
        
        echo $this->assmt->fetch_build_usage();
    }

     function fetch_land_type()
    {
        
        echo $this->assmt->fetch_land_type();
    }



     function generateIndPtaxBill($asmt_data,$g_zone_hid)
    {
      
        $g_zone=$asmt_data['zone'];
        $g_zone_hid=$g_zone_hid;
        $g_ward=$asmt_data['ward'];
        $g_finyear='202223';    
        $g_no_bills=1;

        //get assesse

        $asmt_keys=$this->assmt->getAssesse($g_zone,$g_ward,$g_no_bills);
        $pdf_counter=$this->assmt->getAssessePdfCount($g_zone,$g_ward,$g_no_bills);
        $i=0;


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

                         $arrearAmount=$this->assmt->getArrearAmount($asmt_key->AssessmentKey,$prev_fin_yr);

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
                              


                             'qr'=>$qr['file']
                         ];

                        

                    }

                    else{
                        exit;
                       // redirect('GenerateBill');
                    }                                        

                }
    }
    function billgenerate($asmt_key,$g_zone_hid="Central")
    {
        // print_r($asmt_key);exit;
        

        $asmt_keys=$this->assmt->getAssesseBill($asmt_key);
        foreach ($asmt_keys as $asmt_keys => $asmt_key){
                        $g_zone=$asmt_key->Zone;
                        $g_zone_hid=$g_zone_hid;
                        $g_ward=$asmt_key->Ward;
                        $g_finyear='202223';    
                        $g_no_bills=1;

                        $pdf_counter=$this->assmt->getAssessePdfCount($g_zone,$g_ward,$g_no_bills);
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

                         $arrearAmount=$this->assmt->getArrearAmount($asmt_key->AssessmentKey,$prev_fin_yr);

                        // exit;
                         $billid=$this->assmt->fetch_BillId();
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
        $result = $this->assmt->insert_property_tax_yearly_bills($r_data);

         // print_r($result);exit;
         return $result;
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



    public function selfAssesmentList()
    {

        // print_r("expression asas".$this->session->logged['role']);exit;
        
        if($this->session->logged['role']==5 || $this->session->logged['role']==8){

            $result=$this->assmt->selfAssesmentList();
        }
        elseif ($this->session->logged['role']==1) {
            $result=$this->assmt->selfAssesmentList();
        }
       // print_r($result);exit;

        $this->page_data['assmt_list']=$result;



        $this->load->view('SelfAssessementList', $this->page_data);
        
        
    }

     public function selfAssesmentDetails($asmt_key="")
    {
        // print_r($asmt_key);exit;

        $assmt_info=$this->assmt->get_assessment_data($asmt_key);
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);
        // print_r($assmt_info);exit;

        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        $this->page_data['document']=$fetch_document;
        
        // print_r($this->page_data['document']);exit;
        
        
        // $this->load->view('SelfAssessementDetailView', $assmt_info);
        $this->load->view('SelfAssessementDetailView', $this->page_data);
        
        
    }
    
    
    public function assessment_verify()
    {
        $assmt_info=$this->assmt->get_assessment_data($_POST['AssessmentKey']);
        // print_r($assmt_info);exit;
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);
        // print_r($fetch_document);exit;
    
        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        $this->page_data['document']=$fetch_document;

        $AssessmentKey=$_POST['AssessmentKey'];


        if($_POST['verify_stat']=='Approve'){            

            $GeneralFlag='SRA'; //SRA (Self Registration Approved)

        }

        elseif($_POST['verify_stat']=='Reject'){
            $GeneralFlag='SRR'; //SRR (Self Registration Rejected), 

           

        } else {
              $GeneralFlag='SRO'; //SRR (Self Registration Objec), 
         }
         


                      
        $update_data=array(
            'GeneralFlag'     =>$GeneralFlag,
           
        );


        $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);



        $assmt_info=$this->assmt->get_assessment_data($AssessmentKey);
        // var_dump($assmt_info);

        if($GeneralFlag=='SRO'){
            $this->load->view('SelfAssessementDetailViewPub', $assmt_info);
        }

        elseif($GeneralFlag=='SRA'){
            
            $result =$this->billgenerate($AssessmentKey);
            // print_r($result);exit;
            if($result == 1)
            {
                $this->load->view('SelfAssessementDetailView', $this->page_data);
            }
            else{
                echo "SelfAssessment Detail Insert Unsuccessfull";
            }
        }
        else{
            $this->load->view('SelfAssessementDetailView', $assmt_info);
        }
        
    }


    public function selfAssesmentListPublic()
    {

       // print_r("expression");
        

        $result=$this->assmt->selfAssesmentList();

    //    print_r($result);exit;

        $this->page_data['assmt_list']=$result;



        $this->load->view('SelfAssessementListPublic', $this->page_data);
        
        
    }


     public function selfAssesmentDetailsPub($asmt_key="")
    {

        $assmt_info=$this->assmt->get_assessment_data($asmt_key);

        //var_dump($result);

       // $this->page_data['assmt_info']=$result;



        $this->load->view('SelfAssessementDetailViewPub', $assmt_info);
        
        
    }
    public function pp()
    {
        $this->load->view('privacy');
    }
    public function cp()
    {
        $this->load->view('refund');
    }
    public function lp()
    {
        $this->load->view('listofproducts');
    }
    public function tc()
    {
        $this->load->view('terms_condition');
    }

    //opt

        //sms send

        public function getotp()
        {
        
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        $Mobile = $_POST['number'];
        $rndno=rand(1000, 9999);
        // $rndno=1111;
        $message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);

       // print_r("expression");exit;

        $this->session->set_userdata('otp',$rndno);
        // // echo $message;exit;
        // $uname = 'gmcassam';
        // $pswd = 'gmc@1234';
        // $groupname = 'GMCSRV';

        // $url = "http://103.8.249.55/smsgwam/form_/send_api_gmc_get.php?username=$uname&password=$pswd&groupname=$groupname&to=$Mobile&msg=$message";
        // $url = 'http://promotional.mysmsbasket.com/V2/http-api.php?apikey= GSEJHyRpNOpRot8V&senderid=TAPOTP&number=$Mobile&message=$message&format=json';
        $url="http://promotional.mysmsbasket.com/V2/http-api.php?apikey=2HCiMbZx2thufrnT&senderid=TAPOTP&number=$Mobile&message=$message";

        $ch = curl_init($url); // init the curl with jawalb API url
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $curl_response = curl_exec($ch);  //run curl api call, on success curl call, $data will contain the API call response
        // echo $response;exit;
      
        /* Print error if any */
        if(curl_errno($ch))
        {

            // echo 'error:' . curl_error($ch);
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
           $response['status'] = true;
            $response['data'] = null;
            $response['message'] = "OTP sent successfully to your mobile number";
            echo json_encode($response);
        }
        }




        public function verify_otp()
        {   
            $this->form_validation->set_error_delimiters('<div class="error" style="color:red">', '</div>');

            $mobile = $this->input->post('number');
            $otp = $this->input->post('otp');
            $org_otp = $this->session->userdata('otp');

            if($otp==$org_otp)
            { 
                $response['status'] = true;
                $response['data'] = 'Self_assesment';
                $response['message'] = "";
                echo json_encode($response);
            //  // redirect('apply');
                // echo json_encode($count);
            }
            else
            { //echo '$org_otp';exit;
                $response['status'] = false;
                $response['message'] = "<label style='color:red'>Wrong OTP</b></label>";
                echo json_encode($response);
            }
            // echo json_encode($org_otp);
        }
        public function check_mobileno_availability()
        {
            $mobilenumber = $this->input->post('mobilenumber');
            $exists = $this->assmt->isMobileNoExist($mobilenumber);

                if($exists == 1)    {
                    $response['message'] = "Mobile No Already Registered";
                    $response['flag'] = true;
        
                }
                else {
                    $response['message'] = "";
                    $response['flag'] = false;
                }

            echo json_encode($response);
        }

}