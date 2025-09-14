<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AssessementController extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Assessement_model','assmt');
        $this->load->library('session');
    }

    public function index()
    {
        $data['zone'] = $this->assmt->fetch_zone();
        $this->page_data['zone']=$data['zone'];
        // print_r($data);exit;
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


    public function insert_assessment_record()
    {

        // $EncodedData = file_get_contents('php://input');
        // $DecodedData = json_decode($EncodedData);

        //echo "okk".$DecodedData['AssessmentKey'];
        //exit;

        // 10032710
        $assid=$this->assmt->fetch_AssesseId();
        if($assid == '')
        {
            $assid = 1;
        }
        else
        {
            $assid=$assid+1;
        }

        $unique=$this->assmt->fetch_UniqueNo();
        if($unique == '')
        {
            $unique = 1000001;
        }
        else
        {
            $unique=$unique+1;
        }
        
        
        $insert_data=array(
            'AssessmentKey'                 =>$_POST['wardno'].'-'.$_POST['roadno'].'-'.$unique*10,
            'AssesseId'                     =>$assid,
            'UniqueNo'                      =>$unique,
            'HoldingNo'                     =>$unique*10,
            'Zone'                          =>$_POST['zone'],
            'Ward'                          =>$_POST['wardno'],
            'HouseNo'                       =>$_POST['houseno'],
            'LocationName'                  =>$_POST['location'],
            'LaneDetails'                   =>$_POST['lane'],
            'ByLaneDetails'                 =>$_POST['bylane'],
            'OwnerName'                     =>$_POST['ownername'],
            'FathersName'                   =>$_POST['guardname'],
            'GeneralFlag'                   =>$_POST['generalFlag'],
            'YearOfConstruction'            =>$_POST['yearofconstruction'],
            // 'PreviousHoldingNo'             =>$_POST['ownername'],
            // 'PreviousArv'                   =>$_POST['ownername'],
            'BuildingUsage'                 =>$_POST['buildingusage'],
            'GrossArv'                      =>$_POST['Grossarv'],
            'QtaxPaidUpto'                  =>$_POST['generaltaxqtrly'],
            // 'UtaxPaidUpto'                  =>$_POST['ownername'],
            // // 'LatestQtaxPaidUpto'            =>$_POST['ownername'],
            // // 'LatestUTaxPaidUpto'            =>$_POST['ownername'],
            'GeneralTax'                    =>$_POST['generaltax'],
            'LightTax'                      =>$_POST['lighttax'],
            'WaterTax'                      =>$_POST['watertax'],
            'ScavengingTax'                 =>$_POST['scavangingtax'],
            // 'PropertyTax'                   =>$_POST['ownername'],
            'UrbanTax'                      =>$_POST['urbantax'],
            'LandType'                      =>$_POST['landtype'],
            'BuildingType'                  =>$_POST['buildingtype'],
            'RoadNo'                        =>$_POST['roadno'],
            // // 'RoadNo_Old'                    =>$_POST['ownername'],
            // 'HoldingType'                   =>$_POST['ownername'],
            // 'AvailOfWaterPipeConn'          =>$_POST['ownername'],
            // 'AssessmentKeyIssuedBy'         =>$_POST['ownername'],
            // 'AssessementKeyIssuedDate'      =>$_POST['ownername'],
            // 'Remarks'                       =>$_POST['ownername'],
            // 'PropertyId'                    =>$_POST['ownername'],
            'RoadName'                      =>$_POST['roadname'],
            // 'ReAssessmentflag'              =>$_POST['ownername'],
            'WEF'                           =>$_POST['wef'],
            'DateOfAssessment'              =>$_POST['dateofassesment'],
            // 'AssessmentModifiedBy'          =>$_POST['ownername'],
            // 'AssessementModifiedDate'       =>$_POST['ownername'],
            // 'ActualPropertyTax'             =>$_POST['ownername'],
            // 'ActualUrbanTax'                =>$_POST['ownername'],
            // 'TstAs_key'                     =>$_POST['ownername'],
            // 'backupGenralTax'               =>$_POST['ownername'],
            // 'backupWaterTax'                =>$_POST['ownername'],
            // 'MutationOn'                    =>$_POST['ownername'],
            'dag_no'                        =>$_POST['dagno'],
            'patta_no'                      =>$_POST['pattano'],
            // 'isdeleted'                     =>$_POST['ownername'],
            // 'remark'                        =>$_POST['ownername'],
            // 'pdfGen'                        =>$_POST['ownername']
        );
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
        // print_r($insert_data);exit;
        
        $ass_result=$this->assmt->insert_assessment_data($insert_data);

        $result=$this->assmt->insert_assesse_data($assesse_data);
        // print_r($insert_data);exit;
        
        if($result==1 && $ass_result==1)
        {
            
            $output = 'Assessment Info Inserted Successfully';
            
        }
        else
        {
            
            $output = 'Assessment Info Insert Unsuccessfull';
           
        }

        echo json_encode($output);
        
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
    function fetch_ward()
    {
        if($this->input->post('zone_id'))
        {
            echo $this->assmt->fetch_ward($this->input->post('zone_id'));
        }
    }
    function fetch_road()
    {
        if($this->input->post('ward_id'))
        {
            echo $this->assmt->fetch_road($this->input->post('ward_id'));
        }
    }

}

/* End of file Starter.php */
/* Location: ./application/controllers/Starter.php */