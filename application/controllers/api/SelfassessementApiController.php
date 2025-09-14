<?php if(!defined('BASEPATH')) exit('No direct script access allowed');


class LRAssessmentController extends CI_Controller
{
    //constructor of Assessment (Assessment Model)...
    function __construct()
    {

        parent::__construct();

        // if($this->session->userdata('admin_id') == '')
        // {
        //  redirect('login');
        // }
        $this->load->model('LRAssessment_model','asm');       

    }

    public function insert_lr_assessment_record()
    {

        $EncodedData = file_get_contents('php://input');
        $DecodedData = json_decode($EncodedData, true);

        // print_r($DecodedData['land_details']);   exit;

        $master_data='';
        
        
        $master_data=array(
            'district_code'              =>$DecodedData['district_code'],
            'sro_code'                   =>$DecodedData['sro_code'],
            'document_no'                =>$DecodedData['document_no'],
            'receipt_no'                 =>$DecodedData['receipt_no'],
            'noc_no'                     =>$DecodedData['noc_no'],
            'registration_fee'           =>$DecodedData['registration_fee'],
            'stamp_duty'                 =>$DecodedData['stamp_duty'],
            'cosideration_amount'        =>$DecodedData['cosideration_amount'],
            'applicant_name'             =>$DecodedData['applicant_name'],
            'deed_type'                  =>$DecodedData['deed_type'],
            'zone'                       =>$DecodedData['zone'],
            'wardno'                     =>$DecodedData['wardno'],
            'roadno'                     =>$DecodedData['roadno'],
            'email'                      =>$DecodedData['email'],
            'mobilenumber'               =>$DecodedData['mobilenumber'],
            'gender'                     =>$DecodedData['gender'],
            'dob'                        =>$DecodedData['dob']
        );
        

        $master_id=$this->asm->insert_lr_assessment_data($master_data);
       // print_r($DecodedData['land_details']);  exit;
       

       $master_data=array(
        'district_code'              =>$DecodedData['district_code'],
        'sro_code'                   =>$DecodedData['sro_code'],
        'document_no'                =>$DecodedData['document_no'],
        'receipt_no'                 =>$DecodedData['receipt_no'],
        'noc_no'                     =>$DecodedData['noc_no'],
        'registration_fee'           =>$DecodedData['registration_fee'],
        'stamp_duty'                 =>$DecodedData['stamp_duty'],
        'cosideration_amount'        =>$DecodedData['cosideration_amount'],
        'applicant_name'             =>$DecodedData['applicant_name'],
        'deed_type'                  =>$DecodedData['deed_type'],
        'zone'                       =>$DecodedData['zone'],
        'wardno'                     =>$DecodedData['wardno'],
        'roadno'                     =>$DecodedData['roadno'],
        'email'                      =>$DecodedData['email'],
        'mobilenumber'               =>$DecodedData['mobilenumber'],
        'gender'                     =>$DecodedData['gender'],
        'dob'                        =>$DecodedData['dob']
    );
    

    $master_id=$this->asm->insert_lr_assessment_data($master_data);


       


        if($result1==true && $result2==true)
        {
            //insert into ptax assessment
            $res = $this->insert_ptax_assesse_lr($master_data,$land_detail);

            if($res == true){
                $output = 'LR Assessment Info Inserted Successfully';
            } 
        }
        else
        {
            
            $output = 'LR Assessment Info Insert Unsuccessfull';
           
        }

        echo json_encode($output);
        
    }



        public function insert_ptax_assesse_lr($master_data,$land_detail)
        {


            // echo "okk".$master_data['district_code'];
            // exit;

            // $unique = 1000001;
            $unique = rand(1000000, 9999999);

            $assesse_data=array(
                'FirstName'                     =>$master_data['applicant_name'],
                'FatherName'                    =>'',
                'Gender'                        =>$master_data['gender'],
                'DateOfBirth'                   =>$master_data['dob'],
                'EmailId1'                      =>$master_data['email'],
                'Emailid2'                      =>'',
                'MobileNo1'                     =>$master_data['mobilenumber'],
                'LandLineNo1'                   =>'',
                'PresentAddress'                =>$land_detail['circle'],
                'PermanentAddress'              =>$land_detail['circle'],
                'Zone'                          =>$master_data['zone'],
                'Ward'                          =>$master_data['wardno'],
                'dag_no'                        =>$land_detail['dag_no'],
                'patta_no'                      =>$land_detail['patta_no']
            );

            $assid = $this->asm->insert_assesse_details($assesse_data);


            $assmt_data=array(
                'AssessmentKey'                 =>$master_data['wardno'].'-'.$master_data['roadno'].'-'.$unique*10,
                'AssesseId'                     =>$assid,
                'UniqueNo'                      =>$unique,
                'HoldingNo'                     =>$unique*10,
                'Zone'                          =>$master_data['zone'],
                'Ward'                          =>$master_data['wardno'],
                'HouseNo'                       =>'',
                'LocationName'                  =>$land_detail['circle'],
                'LaneDetails'                   =>$land_detail['circle'],
                'ByLaneDetails'                 =>$land_detail['circle'],
                'OwnerName'                     =>$master_data['applicant_name'],
                'FathersName'                   =>'',
                'GeneralFlag'                   =>'LR',
                'YearOfConstruction'            =>'',           
                'BuildingUsage'                 =>'',
                'QtaxPaidUpto'                  =>'',           
                'LandType'                      =>'',
                'BuildingType'                  =>'',
                'RoadNo'                        =>$master_data['roadno'],         
                'RoadName'                      =>$master_data['roadno'],
                'WEF'                           =>'',
                'DateOfAssessment'              =>'',          
                'dag_no'                        =>$land_detail['dag_no'],
                'patta_no'                      =>$land_detail['patta_no'],
                'AssessmentKeyIssuedBy'         =>'LR',
   
            );

            return $this->asm->insert_assessment_data($assmt_data);    
            
        }










}
