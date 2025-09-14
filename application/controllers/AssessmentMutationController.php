<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AssessmentMutationController extends MY_Controller {

	function __construct()
	{

		parent::__construct();

		// if($this->session->userdata('admin_id') == '')
		// {
		// 	redirect('login');
		// }
        $this->load->model('Assessement_model','assmt');
		$this->load->model('assessmentMutation_model','asmm');		

	}
    public function index()
    {
        $this->load->view('assessement_key', $this->page_data);
    }
    public function fetch_assessementkey()
    {
        $ass_key=$_POST['AssessmentKey'];
        $result=$this->assmt->get_assessment_data($ass_key);
        // echo "<pre>";
        // print_r($result);exit;
        $this->page_data['asse_info']=$result;
        $this->load->view('reassessement', $this->page_data);
    }

    public function insert_assessment_mutation_record()
	{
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
        if($_POST['wardno'] != $_POST['wardtemp'])
        {
            $ward_old = $_POST['wardtemp'];
        }
        // $EncodedData = file_get_contents('php://input');
        // $DecodedData = json_decode($EncodedData);
		
        $insert_data=array(
            // 'MutationId'                    =>$DecodedData->MutationId,
            'AssesseId'                     =>$assid,
            'PropertyId'                    =>$DecodedData->PropertyId,
            // 'PropertyId_Old'                =>$DecodedData->PropertyId_Old,
            'Zone'                          =>$_POST['zone'],
            'Zone_Old'                      =>$DecodedData->Zone_Old,
            'Ward'                          =>$_POST['wardno'],
            'Ward_Old'                      =>$ward_old,
            'AssessmentKey'                 =>$_POST['wardno'].'-'.$_POST['roadno'].'-'.$unique*100+1,
            // 'AssessmentKey_Old'             =>$DecodedData->AssessmentKey_Old,
            'UniqueNo'                      =>$unique,
            'HoldingNo'                     =>$unique*100+1,
            // 'HoldingNo_Old'                 =>$DecodedData->HoldingNo_Old,
            // 'ReAssessmentNo'                =>$DecodedData->ReAssessmentNo,
            'OwnerName'                     =>$_POST['ownername'],
            'FathersName'                   =>$_POST['guardname'],
            'GeneralFlag'                   =>$_POST['generalFlag'],
            'HouseNo'                       =>$_POST['houseno'],
            'LocationName'                  =>$_POST['location'],
            'LaneDetails'                   =>$_POST['lane'],
            'ByLaneDetails'                 =>$_POST['bylane'],
            'BuildingUsage'                 =>$_POST['buildingusage'],
            'LandType'                      =>$_POST['landtype'],
            'BuildingType'                  =>$_POST['buildingtype'],
            'GrossArv'                      =>$_POST['Grossarv'],
            'GeneralTax'                    =>$_POST['generaltax'],
            'LightTax'                      =>$_POST['lighttax'],
            'WaterTax'                      =>$_POST['watertax'],
            'ScavengingTax'                 =>$_POST['scavangingtax'],
            // 'PropertyTax'                   =>$DecodedData->PropertyTax,
            'UrbanTax'                      =>$_POST['urbantax'],
            'QtaxPaidUpto'                  =>$_POST['generaltaxqtrly'],
            // 'UTaxPaidUpto'                  =>$DecodedData->UTaxPaidUpto,
            'YearOfConstruction'            =>$_POST['yearofconstruction'],
            // 'WaterConnAvailability'         =>$DecodedData->WaterConnAvailability,         
            'RoadNo'                        =>$_POST['roadno'],
            'RoadNo_Old'                    =>$DecodedData->RoadNo_Old,
            'Wef'                           =>$_POST['wef'],
            // 'Remarks'                       =>$DecodedData->Remarks,
            // 'IssuedBy'                      =>$DecodedData->IssuedBy,
            // 'IssuedDate'                    =>$DecodedData->IssuedDate,
            // 'ReassessMutationId'            =>$DecodedData->ReassessMutationId,
            // 'ReassessFlag'                  =>$DecodedData->ReassessFlag,
            // 'ReAssessmentDate'              =>$DecodedData->ReAssessmentDate,
            // 'ActualPropertyTax'             =>$DecodedData->ActualPropertyTax,
            // 'ActualUrbanTax'                =>$DecodedData->ActualUrbanTax,
            'dag_no'                        =>$_POST['dagno'],
            'patta_no'                      =>$_POST['pattano']
            // 'isdeleted'                     =>$DecodedData->isdeleted,
            // 'remark'                        =>$DecodedData->remark
        );

        $result=$this->asmm->insert_assessment_mutation_data($insert_data);
        
        if($result==1)
        {
            
            $output = 'Assessment Mutation Info Inserted Successfully';
            
        }
        else
        {
            
            $output = 'Assessment Mutation Info Insert Unsuccessfull';
           
        }

        echo json_encode($output);
		
	}




}
