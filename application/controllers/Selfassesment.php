<?php

use phpDocumentor\Reflection\PseudoTypes\True_;

defined('BASEPATH') OR exit('No direct script access allowed');

class Selfassesment extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Assessement_model','assmt');
        $this->load->model('QuickPay_model','qpay');
        $this->load->library('session');
    }




    public function index()
    {   
     $code  = isset($_GET['code'])?$_GET['code']:"";

            if($code){
                
                $state = $_GET['state'];

               // print_r($state."  ".$_SESSION['connect_state']);exit;
                
                if(!$state || $state != $_SESSION['connect_state'] ){
                    exit('STATE mismatch');
                }
                unset($_SESSION['connect_state']);

                if(!$code)
                    exit('No code!!');
                //fetch token
                $post_data = array(
                    'code' => $code,
                    'redirect_uri' => REDIRECT_URI,
                    'grant_type' => 'authorization_code',
                    'client_id' => CLIENT_ID,
                    'client_secret' => $this->encrypt(CLIENT_SECRET)
                );
            
                $token_resp = $this->fetch_data(TOKEN_ENDPOINT, $post_data, false);
                $token_resp_data = (array)json_decode($token_resp);
                $access_token = $token_resp_data && isset($token_resp_data['access_token']) ? $token_resp_data['access_token'] : false;
                if (!$access_token){
                     exit('No token');
                }
                       

                $response = $this->fetch_get(RESOURCE_URL . '?access_token=' . $access_token);
                $resp_json = (array) json_decode($response);
                if(!empty($resp_json)){
                    $_SESSION['csc']['user'] = ($resp_json && isset($resp_json['User']) ) ? $resp_json['User'] : false;
                    // print_r($_SESSION['csc']['user']);
                    $insertData=[];
                    $insertData['username']=$_SESSION['csc']['user']->username;
                    $insertData['csc_id']=$_SESSION['csc']['user']->csc_id;
                    $insertData['data']=json_encode($_SESSION['csc']['user']);
                    $csc_id=$this->assmt->insertInformation($insertData, "csc_user_logs");
                    $this->session->set_flashdata('sucess', 'Sucessfully login CSC Portal');



                    redirect('Csc/');
                }else{
                    $this->session->set_flashdata('error', 'Something went wrong');



                    redirect('Csc/');
                }  
                
            }else{
               



                 // print_r($date);exit;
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
        $this->load->view('SelfAssessment', $this->page_data);


            }
        
       
    }
    
    public function fetch_get($url='')
    {
        // $url = "https://reqbin.com/echo";
        // echo $url;
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
         if (!$resp) {
        $httpcode = curl_getinfo($curl);
        print_r(array('Error code' => $httpcode, 'URL' => $url, 'post' => $post, 'LOG' => ""));
        exit("Error: 378972");
        }
        curl_close($curl);
        return $resp;
    }
    function fetch_data($url, $post, $heads) {
    $curl = curl_init();
    $curl_opts = array(
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_URL => $url,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_TIMEOUT => 300,
        CURLOPT_HEADER => false,
        CURLINFO_HEADER_OUT => false,
        CURLOPT_FRESH_CONNECT => true,
        CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.0)',
        CURLOPT_POST => 1,
//          CURLOPT_POSTFIELDS => $post
    );

    if ($post && is_array($post) && count($post) > 0)
        $curl_opts[CURLOPT_POSTFIELDS] = $post;

    if ($heads && is_array($heads) && count($heads) > 0)
        $curl_opts[CURLOPT_HTTPHEADER] = $heads;

    curl_setopt_array($curl, $curl_opts);

    $result = curl_exec($curl);
    if (!$result) {
        $httpcode = curl_getinfo($curl);
        print_r(array('Error code' => $httpcode, 'URL' => $url, 'post' => $post, 'LOG' => ""));
        exit("Error: 378972");
    }

    return $result;
}
    function encrypt($in_t) {
    $pre = ":";
    $post = "@";
    $plaintext = rand(10, 99) . $pre . $in_t . $post . rand(10, 99);
    $pval = 16 - (strlen($plaintext) % 16);
    $data = $plaintext . str_repeat(chr($pval), $pval);
    $method = 'AES-128-CBC';
    $key = CLIENT_TOKEN;
    $iv = "0000000000000000";
    $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
    return bin2hex($encrypted);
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

        $gen_flag='SELF';
        $Created_by='SELF';

        if($_SESSION['csc']['user']->csc_id  == '')
        {
            $gen_flag = 'SELF';
            $Created_by='SELF';
            $AssessmentKeyIssuedBy ='SELF';
        }
        else
        {
            $gen_flag = 'SELF';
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

        // print_r($uniqueno);exit;
        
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
            'AssessmentKeyIssuedBy'         =>$AssessmentKeyIssuedBy
           
        );
        

        $ass_result=$this->assmt->insert_assessment_data($insert_data);

        // $result=$this->assmt->insert_assesse_data($assesse_data);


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
            
            
            $this->load->view('SelfAssessmentCal', $asmt_data);
            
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
        $this->load->view('SelfAssessmentStep3', $this->page_data);       
        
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
            // print_r($ass_result);exit;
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
            


                $this->load->view('SelfAssessementResponse', $this->page_data);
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
                        $g_zone_hid=$g_zone;
                        $g_ward=$asmt_key->Ward;
                        $g_finyear='202223';    
                        $g_no_bills=1;

                        date_default_timezone_set('Asia/Kolkata');
                        $date = date('Y-m-d H:i:s');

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
                                 'Q1AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$asmt_key->UrbanTax+$asmt_key->ScavengingTax,
                                 'Q2AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q3AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'Q4AmountPaid'=>$asmt_key->GeneralTax+$asmt_key->LightTax+$asmt_key->WaterTax+$UrbanTax1+$asmt_key->ScavengingTax,
                                 'ArrearAmountPaid'=>$arrearAmount,
                                 'TotalAmountPaid'=>$totalbillamount,
                                 'Q1PaidDateTime'=>$date,
                                 'Q2PaidDateTime'=>$date,
                                 'Q3PaidDateTime'=>$date,
                                 'Q4PaidDateTime'=>$date,
                                 'ArrearPaidDateTime'=>$date,
                                 'GeneratedDateTime'=>'NA',
                                 'PaymentStatus'=>'Y'
                              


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
        
        if($this->session->logged['role']==8){

            
            //get zone of user
            $zone_data=$this->assmt->get_user_zone($this->session->logged['id']);
            // print_r($zone_data);exit;
            $result=$this->assmt->selfAssesmentListZonewise($zone_data->Name);
        }
        elseif ($this->session->logged['role'] == 1) {
            $result=$this->assmt->selfAssesmentList();
        }

        foreach ($result as $resultkey) {           
            $refer[]='GMC/'.substr($resultkey->Zone, 0,1).'Z/'.$resultkey->UniqueNo;
        }
        
        
        $this->page_data['assmt_list']=$result;
        $this->page_data['ref']=$refer;        


        $this->load->view('SelfAssessementList', $this->page_data);
        
        
    }

     public function selfAssesmentDetails($asmt_key="")
    {
        // print_r($asmt_key);exit;

        $assmt_info=$this->assmt->get_assessment_data($asmt_key);
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);

        // print_r($assmt_info);exit;

        $if_query = $this->assmt->check_if_query_raised($assmt_info->AssessmentKey);

        $fetch_reupload_document_count = $this->assmt->fetch_reupload_doc_count($assmt_info->AssessmentKey);
        // if($fetch_reupload_document_count > 0){
            $fetch_reupload_document = $this->assmt->fetch_reupload_doc($assmt_info->AssessmentKey);
        // }        
        
    //    print_r($fetch_reupload_document);exit;

        // print_r($a[0]);exit;
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        
        $this->page_data['BuildingType']=$this->assmt->building_type_view($assmt_info->BuildingType);
        $this->page_data['BuildingUsage']=$this->assmt->building_usage_view($assmt_info->BuildingUsage);
        $this->page_data['document']=$fetch_document;
        $this->page_data['if_query']=$if_query;
        $this->page_data['reupload_count']=$fetch_reupload_document_count;
        $this->page_data['reuploads']=$fetch_reupload_document;
        
        // print_r($this->page_data['document']);exit;
        
        // $this->load->view('SelfAssessementDetailView', $assmt_info);
        $this->load->view('SelfAssessementDetailView', $this->page_data);
        
        
    }
    
    public function bulkApprRej(){ 

        $bulkSubmit     = $_POST['bulkSubmit'];
        $generalFlag    = $_POST['bulkProcessFlag'];

        //Set General Flag
        if($generalFlag == 'Approve'){
            $GeneralFlag='SRA';
            $flagMsg = 'All selected Assessments Approved Successfully';
            $flagType = "success";
        }
        else if($generalFlag == 'Reject'){
            $GeneralFlag='SRR';
            $flagMsg = 'All selected Assessments Rejected Successfully';
            $flagType = "warning";
        }
        
        //Seperate Assessment Keys
        $assmntKeyArray = explode(",",$bulkSubmit);

        $flag = 0;

        if($GeneralFlag='SRA'){
            foreach ($assmntKeyArray as $AssessmentKey) {
                $update_data=array( 'GeneralFlag' => $GeneralFlag, );
    
                $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);
    
                $result =$this->billgenerate($AssessmentKey);
                if($result > 0 && $ass_result == true)
                {
                    $flag = 1;
                }
                else{
                    $this->session->set_flashdata('error', 'Something Went Wrong');
                    redirect('Selfassesment/selfAssesmentList');
                }
            }
        }
        elseif($GeneralFlag='SRR'){
            foreach ($assmntKeyArray as $AssessmentKey) {
                $update_data=array( 'GeneralFlag' => $GeneralFlag, );
                $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);

                if($ass_result == true)
                {
                    $flag = 1;
                }
                else{
                    $this->session->set_flashdata('error', 'Something Went Wrong');
                    redirect('Selfassesment/selfAssesmentList');
                }
            }
        }
        
        if($flag == 1){
            $this->session->set_flashdata($flagType, $flagMsg);
            redirect('Selfassesment/selfAssesmentList');
        }
        else{
            $this->session->set_flashdata('error', 'Something Went Wrong');
            redirect('Selfassesment/selfAssesmentList');
        }
    }
    
    public function assessment_verify()
    {
        // print_r($_POST);exit;
        $assmt_info=$this->assmt->get_assessment_data($_POST['AssessmentKey']);
        
        $fetch_document = $this->assmt->fetch_doc($assmt_info->AssessmentKey);
        
        $if_query = $this->assmt->check_if_query_raised($assmt_info->AssessmentKey);    
        $fetch_reupload_document_count = $this->assmt->fetch_reupload_doc_count($assmt_info->AssessmentKey);    
        if($fetch_reupload_document_count > 0){ 
            $fetch_reupload_document = $this->assmt->fetch_reupload_doc($assmt_info->AssessmentKey);    
        } 
        
        $this->page_data['assmt_list']=$assmt_info;
        $this->page_data['Zone']=$assmt_info->Zone;
        $this->page_data['Land_type']=$this->assmt->view_land_type($assmt_info->LandType);
        $this->page_data['RoadName']=$this->assmt->road_name_view($assmt_info->RoadName);
        $this->page_data['document']=$fetch_document;
        $this->page_data['if_query']=$if_query; 
        $this->page_data['reupload_count']=$fetch_reupload_document_count;  
        $this->page_data['reuploads']=$fetch_reupload_document;
        
        $AssessmentKey=$_POST['AssessmentKey'];
        
        
        if($_POST['verify_stat']=='Approve'){            
            
            $GeneralFlag='SRA'; //SRA (Self Registration Approved)
            
            //sms send
            $rndno='Approved';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Approved. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        }
        
        elseif($_POST['verify_stat']=='Reject'){
            $GeneralFlag='SRR'; //SRR (Self Registration Rejected), 
            
            //sms send
			$rndno='Rejected';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        } 
        // else {
            //       $GeneralFlag='SRO'; //SRR (Self Registration Objec), 
            // }
        $Mobile=$_POST['number'];
            // print_r($Mobile);exit;
            


		// $this->session->set_userdata('otp',$rndno);

        $this->confirmationmessage($Mobile,$message);

		
                 

        //fetch zone of logged in DC
        $user_id = $this->session->logged['id'];
        // print_r($user_id);exit;

        //fetch assessment date via assessment key
        $assmt_datetime = $this->assmt->get_Assessment_Datetime($_POST['AssessmentKey']);
        
        //check if other non approved data exists
       // $checkPrevAppr = $this->assmt->check_if_Prev_Approved($assmt_datetime, $user_id);
       $checkPrevAppr = 0;

        if($checkPrevAppr == 0){
            //print_r('all clear'); exit;
            $update_data=array(
                'GeneralFlag'     =>$GeneralFlag,
            );
            $ass_result=$this->assmt->update_assessment_data($update_data,$AssessmentKey);



            // var_dump($assmt_info);
            
            // if($GeneralFlag=='SRO'){
            //     $assmt_info=$this->assmt->get_assessment_data($AssessmentKey);
            //     $this->load->view('SelfAssessementDetailViewPub', $assmt_info);
            // }

            if($GeneralFlag=='SRR'){
                $this->page_data['assmt_list']=$this->assmt->get_assessment_data($AssessmentKey);
                $this->session->set_flashdata('error','Rejected');
                $this->load->view('SelfAssessementDetailView', $this->page_data);
            }

            elseif($GeneralFlag=='SRA'){
                
                $result =$this->billgenerate($AssessmentKey);
                // print_r($result);exit;
                if($result > 0)
                {   
                    //print_r($result);exit; 
                    // Update BillId in 2009_10 table
                    $update_data=array(
                        'BillId' => $result,
                    );
                    $updateBillID = $this->assmt->updateBillID($AssessmentKey,$update_data);
                    
                    if($updateBillID == true){
                        $this->page_data['assmt_list']=$this->assmt->get_assessment_data($AssessmentKey);
                        $this->session->set_flashdata('success','Approved');
                        $this->load->view('SelfAssessementDetailView', $this->page_data);
                    }   
                }
                else{
                    echo "SelfAssessment Detail Insert Unsuccessfull";
                }
            }
            else{
                $this->load->view('SelfAssessementDetailView', $this->page_data);
            }
        }
        else{
            $this->session->set_flashdata('error','Cannot Proceed. Previous Applications Pending');
            $this->load->view('SelfAssessementDetailView', $this->page_data);
        }
    }

    public function confirmationmessage($Mobile,$message)
    {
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

    
    public function SelfAssessmentPayment()
    {
        
        // print_r($_POST);exit;
        $assmt_info=$this->assmt->get_unique_no($_POST['AssessmentKey']);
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
        $data['totalQT'] = $_POST['totalquarterlytax']; //Quarter Tax
        $data['urbantax'] = $_POST['urbantax'];
        $data['totalArrear']= $_POST['previouspanalty'];
        $data['penalty']= $_POST['penalty'];
        
        $data['totalArrearupto201920']= $_POST['previouspanalty201920'];
        $data['penaltyupto201920']= $_POST['penalty201920'];

        $data['totalArrearlasttwoyear'] =$data['totalArrear']+$data['totalArrearupto201920'];
        $data['penaltylasttwoyear'] =$data['penalty']+$data['penaltyupto201920'];


        $data['totalAT'] = ($data['totalQT']*4)+$data['urbantax']+$data['totalArrear']+$data['penalty']+$data['totalArrearupto201920']+ $data['penaltyupto201920']; //Anunal Tax
        // $data['totalamount']= $_POST['totalamount'];



        // print_r($data['totalAT']);exit;

        $this->load->view('SelfAssessmentBillDeskPayment',$data);
    }
    
    public function SelfAssessmentBillDeskPayment()
    {

        // print_r($_POST);exit;
        $data['Year']=$_POST['Year'];
        $data['OwnerName']=$_POST['OwnerName'];
        $data['FatherName']=$_POST['FatherName'];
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
        $html = $this->load->view('money_receipt', $data, true);
        print_r($html);exit;
        $this->pdf->createPDF($html, $filename, true);

    }


    public function billdesk_response()
    {
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d H:i:s');

        $msg="GMC|1587558|YHMP1549590492|037463|122.00|HMP|545964|02|INR|DIRECT|02-037463|NA|00000000.00|09-11-2022 10:02:03|0300|NA|NA|19-85-1000020|19-85-1000020|NA|NA|NA|NA|NA|PGS10001-Success|5406D99A746A7D96860B4E7EA46C61C2BA2D51506AE53F7268E21CBEC94C446E";
        // $msg=$_POST['msg'];
        // $msg="test";
        $splitdata = explode('|', $msg);
        //get unique no
        $assmt_info=$this->assmt->get_assessment_data($splitdata[17]);
        
        $zone_short = substr($assmt_info->Zone, 0,1);
        // print_r($zone_short);exit;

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
        
       // var_dump($splitdata);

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
            $lid=$splitdata[17];
            $msg="<label style='color:green;'>Thank you we have received your payment </label>";

            $payment =array();
            $payment['AssessmentKey']   =$lid;
            $payment['prn']             =$splitdata[1];
            $payment['BillType']        ='SELF';
            $payment['Quarter']         = 4;
            $payment['Status']          =$splitdata[24];
            $payment['BillAmount']      =$splitdata[4];
            $payment['PaymentMode']     ='Online';
            $payment['ReceivedDateTime']= $date;
            $payment['Zone']= $zone_short;
            $payment['OwnerName']= $assmt_info->OwnerName;
            $payment['Year']= $FinancialYear;
            
            // $payment['tracking_id']=$splitdata[2];
            // $payment['bank_ref_no']=$splitdata[3];
            // $payment['payment_gateway']="billdesk";

            // $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);

            $check_bill_payment = $this->assmt->check_bill_payment($lid, $FinancialYear);
            
            if($check_bill_payment == 0){
                $lastid = $this->qpay->get_last_inserted_id( "bill_payments_2009_10",$payment);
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
             $this->load->view('selfpayment_response',$data);
            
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

    public function billdesk_payment()
    {
    
    // print_r($_POST);exit;    
    if(isset($_SESSION['csc']['user']->csc_id)){

        $data['csc_id'] =$_SESSION['csc']['user']->csc_id;
        $data['totalamount'] =$_POST['totalamount'];
        $data['assessment_id']=$_POST['assessment_id'];

        $this->load->view('csc/csc_payment', $data);
    }

    $assessment_id= $_POST['assessment_id'];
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


        $return_url = base_url('Selfassesment/billdesk_response');

        // echo $return_url;exit;
        $str = $merchant_id.'|'.$tnx_no.'|NA|'.$amount.'|NA|NA|NA|INR|NA|R|'.$security_id.'|NA|NA|F|NA|'. $txtAdditionalInfo1.'|'. $txtAdditionalInfo1.'|NA|NA|NA|NA|'.$return_url;
        $newmsg = $str.'|'.$checksum_key;

        $checksumlower= hash('sha256', $newmsg ); 
        
        $checksum = strtoupper($checksumlower);

        $newmsg = $str.'|'.$checksum;

        $data['msg']=$newmsg;
        // print_r($data['msg']);exit;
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

        // "Your application has been approved. Get your Holding No. at https://gmcpropertytax.com/ptax/Selfassesment/CheckApplicationStatus";
        // "A query has been raised regarding your application. To respond to your query, please visit https://gmcpropertytax.com/ptax/Selfassesment/CheckApplicationStatus";
       
        // "Refund requests have been Approved. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus";
        // "Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus";


       // print_r("expression");exit;

        $this->session->set_userdata('otp',$rndno);-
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
        public function submit_objection()
        {
            // print_r($_POST);exit;

            $require_docs=$_POST['inlineCheckbox'];
            $require_docs = implode(',', $require_docs);

            $data= array(
                'AssessmentKey' =>$_POST['AssessmentKey'],
                'Remarks'       =>$_POST['remarks'],
                'require_docs'  =>$require_docs,
                'CreatedBy'     =>$this->session->logged['id']
            );
            // print_r($data);exit;
            $result = $this->assmt->submit_objection($data);

            $rndno='Raised Query';
			$message = urlencode("From TAPAPP - The OTP for the software application is ".$rndno);
			// $message = urlencode("Refund requests have been Rejected. Check the status of your refund request here https://gmcpropertytax.com/ptax/Refund_Request_Controller/CheckStatus");
        
            $Mobile =$_POST['number'];

            if($result == true)
            {
                //update general flag to SRO
                $this->confirmationmessage($Mobile,$message);

                $update_data=array(
                    'GeneralFlag' => 'SRO',
                );
                $updateToSRO = $this->assmt->updateToSRO($_POST['AssessmentKey'],$update_data);
                $this->selfAssesmentDetails($_POST['AssessmentKey']);
            }
            // print_r($result);exit;
        }

        public function CheckApplicationStatus()
        {
            $this->load->view('check_application_status');
        }


        public function status_get_opt()
        {
            $reference_no = $this->input->post('reference_no');

            $reference_no = substr($reference_no, 7);
            
            // print_r($reference_no);exit;
            
            $Status = $this->assmt->ReferenceNoStatus($reference_no);
            
            
            
            //OTP send to number Directly
            date_default_timezone_set('Asia/Kolkata');
            $date = date('Y-m-d H:i:s');
            
            $Mobile = $this->assmt->get_mobile_no_by_assessId($Status->AssesseId);
            // print_r($Mobile);exit;

            if($Mobile == null)
            {
                $response['status'] = false;
                // $response['data'] = null;
                $response['message'] = "No Data Found";

                echo json_encode($response);
            }
            else{
                $response['status'] = true;
                // $response['data'] = null;
                $response['message'] = "OTP sent successfully to your mobile number";

                echo json_encode($response);
            }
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
        public function status_verify_otp()
        {
            $reference_no = $this->input->post('reference_no');

            $reference_no = substr($reference_no, 7);
            
            // print_r($reference_no);exit;
            
            $Status = $this->assmt->ReferenceNoStatus($reference_no);
            // print_r($Status->MobileNo1);exit;


            $this->form_validation->set_error_delimiters('<div class="error" style="color:red">', '</div>');

            // $mobile = $Status->MobileNo1;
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

        public function CheckStatus()
        {
            $reference_no = $this->input->post('reference_no');

            $reference_no = substr($reference_no, 7);
            
            // print_r($reference_no);exit;
            
            $Status = $this->assmt->ReferenceNoStatus($reference_no);
            // print_r($Status->MobileNo1);exit;            
            
            $objection = $this->assmt->objectionGet($Status->AssessmentKey);
            // print_r($objection);exit;

            $docs_id =$objection->require_docs;
            $docs_id = explode(",", $docs_id);
            
            $require_docs= $this->assmt->GetDoumentType($docs_id);
            //print_r($require_docs);exit;


             if($Status->GeneralFlag == '')
            {
                $response['msg'] = "No Data Found Please Enter the Correct Referance No";
                $response['flag'] = 0;
            }
            if($Status->GeneralFlag =='SRA') //approved
            {
                $response['reference_no'] = $reference_no;
                $response['applyed_by'] = $Status->OwnerName;
                $response['status'] = "Approved";

                $response['HoldingNo'] =$Status->HoldingNo;
                $response['AssessmentKey'] =$Status->AssessmentKey;
                $response['flag'] = 1;
            }
            // if($Status->GeneralFlag =='SRO') //rejected
            // {
            //     $response['reference_no'] = $reference_no;
            //     $response['applyed_by'] = $Status->OwnerName;
            //     $response['status'] = "Objection Raised";
            //     $response['remarks'] = $objection->Remarks;
            //     $response['AssessmentKey'] =$Status->AssessmentKey;
            //     $response['require_docs'] = $require_docs;
            //     $response['flag'] = 3;
            // }
            // if($Status->GeneralFlag =='SELF') //under process
            // {
            //     $response['reference_no'] = $reference_no;
            //     $response['applyed_by'] = $Status->OwnerName;
            //     $response['status'] = "Under Process";
            //     $response['remarks'] = $objection->Remarks;
            //     $response['AssessmentKey'] =$Status->AssessmentKey;
            //     $response['require_docs'] = $require_docs;
            //     $response['flag'] = 3;
            // }
            
            if($Status->GeneralFlag =='SELF' || $Status->GeneralFlag =='SRO' || $Status->GeneralFlag =='OLD_SELF'|| $Status->GeneralFlag =='OLD_SRO'){

                if($Status->GeneralFlag =='SRO' || $Status->GeneralFlag =='OLD_SRO') //rejected
                {
                    $response['reference_no'] = $reference_no;
                    $response['applyed_by'] = $Status->OwnerName;
                    $response['status'] = "Objection Raised";
                    $response['remarks'] = $objection->Remarks;
                    $response['AssessmentKey'] =$Status->AssessmentKey;
                    $response['require_docs'] = $require_docs;
                    $response['flag'] = 3;
                }
                if($Status->GeneralFlag =='SELF' || $Status->GeneralFlag =='OLD_SELF') //under process
                {
                    // print_r('ss');exit;
                    $fetch_reupload_document_count = $this->assmt->fetch_reupload_doc_count($Status->AssessmentKey);
                    if($fetch_reupload_document_count > 0){
                        $response['flag'] = 'uploaded';
                    } 
                    else{
                    $response['reference_no'] = $reference_no;
                    $response['applyed_by'] = $Status->OwnerName;
                    $response['status'] = "Under Process";
                    $response['flag'] = 4;
                    }

                }
            }
            


            echo json_encode($response);
        }
        public function reupload_doc()
        {
            $objection_id = $this->assmt->objectionId($_POST['ass_key']);
            // print_r($_POST['ass_key']);exit;    

            if(!empty( $_FILES['1']["name"] )) {
                $ext = pathinfo($_FILES['1']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['1']["name"]);
                move_uploaded_file($_FILES['1']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  1,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 
                );
                $docinsert1 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['2']["name"] )) {
                $ext = pathinfo($_FILES['2']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['2']["name"]);
                move_uploaded_file($_FILES['2']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  2,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 

                );
                $docinsert2 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['3']["name"] )) {
                $ext = pathinfo($_FILES['3']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['3']["name"]);
                move_uploaded_file($_FILES['3']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  3,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 

                );
                $docinsert3 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['4']["name"] )) {
                $ext = pathinfo($_FILES['4']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['4']["name"]);
                move_uploaded_file($_FILES['4']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  4,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 



                );

                $docinsert4 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['5']["name"] )) {
                $ext = pathinfo($_FILES['5']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['5']["name"]);
                move_uploaded_file($_FILES['5']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  5,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 

                );
                $docinsert5 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['6']["name"] )) {
                $ext = pathinfo($_FILES['6']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['6']["name"]);
                move_uploaded_file($_FILES['6']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  6,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext 

                );
                $docinsert6 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['7']["name"] )) {
                $ext = pathinfo($_FILES['7']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['7']["name"]);
                move_uploaded_file($_FILES['7']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  7,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext

                );
                $docinsert7 = $this->assmt->objection_doc_insert($docdata);
            }
            if(!empty( $_FILES['8']["name"] )) {
                $ext = pathinfo($_FILES['8']["name"], PATHINFO_EXTENSION);
                $enclosure = strtotime(date('d-m-y')).md5($_FILES['8']["name"]);
                move_uploaded_file($_FILES['8']["tmp_name"],"data/objection_docs/".$enclosure);
                $docdata = array( 
                    'documents' =>  $enclosure,
                    'document_id' =>  8,
                    'objection_id' =>  $objection_id->Id,
                    'doc_ext' =>  $ext

                );
                $docinsert8 = $this->assmt->objection_doc_insert($docdata);
            }

            if($docinsert1 == true || $docinsert2 == true || $docinsert3 == true || $docinsert4 == true || $docinsert5 == true || $docinsert6 == true || $docinsert7 == true || $docinsert8 == true)
            {
                // print_r('Document Upload Successfully');exit;
                $get_general_flag=$this->assmt->get_general_flag($_POST['ass_key']);

                if($get_general_flag == "OLD_SRO")
                {
                    $gen_flag = 'OLD_SELF';
                }
                else{
                    $gen_flag = 'SELF';
                }

                $data['msg'] = 'Document Upload Successfully';
                $update_data=array(
                    'GeneralFlag' => $gen_flag
                );
                $AssessmentKey =$_POST['ass_key'];
                $res=$this->assmt->updateToSELF($update_data, $AssessmentKey);
                // print_r($res);exit;
                $this->load->view('check_application_status', $data);

            }
        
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

/* End of file Starter.php */
/* Location: ./application/controllers/Starter.php */