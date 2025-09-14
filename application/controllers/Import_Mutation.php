<?php

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

defined('BASEPATH') OR exit('No direct script access allowed');

class Import_Mutation extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        //$this->load->model('Assessement_model','assmt');
        $this->load->model('Import_Mutation_model','imm');
        $this->load->library('session');
    }
    
    public function index()
    {
        $this->load->view('import_mutation/uploadMutationExcelView');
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
        $spreadsheet    = $reader->load($file_name);          
        $worksheet      = $spreadsheet->getActiveSheet();
        $sheet_data     = $worksheet->toArray();
        
        $list           = [];
        $msg = '';
        $counter = 0;
        
        foreach($sheet_data as $key => $val) {
            
            if($key != 0) {
                
                $data['asmt_data']=$this->imm->getOlddata($val[0]);
                
                // print_r($val);exit;  
                // print_r($data['asmt_data']);exit;

                if($data['asmt_data']->FathersName)
                {
                    $father_name=$data['asmt_data']->FathersName;
                }
                if($data['asmt_data']->FatherName)
                {
                    $father_name=$data['asmt_data']->FatherName;
                }

                //Assessment_Mutation_2023 entry
                $Mutation_data = array(
                    'AssessmentKey'         =>$val[0],
                    'AssesseId'             =>$data['asmt_data']->AssesseId,
                    'old_ownername'         =>$data['asmt_data']->OwnerName,
                    'old_guardname'         =>$father_name,
                    'ownername'             =>$val[1],
                    'guardname'             =>$val[2],
                    'stamp_dutty_doc'       =>'XLX',
                    'status'                =>1,
                );

                $insert_id=$this->imm->insert_mutation_data("assessment_mutation_2023",$Mutation_data);

                // print_r($insert_id);exit;

                $insert_assesse= [
                    'FirstName'             => $val[1],
                    'FatherName'            => $val[2],
                    'MobileNo1'             => $val[5],
                    'EmailId1'              => $val[6],
                    'dag_no'                => $val[7],
                    'patta_no'              => $val[8],
                ];
                $assid =$this->imm->update_assesse_data($insert_assesse,$data['asmt_data']->AssesseId);
                
                // print_r(substr("19-85-1000021", -1));exit;  
                // substr($val[0], -1);
                if(substr($val[0], -1) ==0){
                    $insert_assmnt= [
                        'OwnerName'             => $val[1],
                        'FathersName'           => $val[2],
                        'MutationOn'            => date('Y-m-d'),
                        'MutationCaseNo'        => $val[4],
                        'dag_no'                => $val[7],
                        'patta_no'              => $val[8],
                        'AssessmentKeyIssuedBy' => 'XLX',                    
                    ];
                    $insert_assmnt_result  = $this->imm->update_assessment_data($insert_assmnt,$val[0]);
                }
                else{
                    // print_r('data');exit;
                    $insert_assmnt= [
                        'OwnerName'             => $val[1],
                        'FatherName'           => $val[2],
                        'dag_no'                => $val[7],
                        'patta_no'              => $val[8],
                        'IssuedBy'              => 'XLX',                    
                    ];
                    $insert_assmnt_result  = $this->imm->update_mutation_data($insert_assmnt,$val[0]);
                }
                
                
                $FinancialYear = '202223';
                if($insert_assmnt_result == 1){
                    //generate BILL

                    $insert_ptax= [
                        'OwnerName'             => $val[1],
                    ];

                    $insert_ptax_result  = $this->imm->update_ptax_data($insert_ptax,$val[0],$FinancialYear);

                    // $result =$this->billgenerate($assmnt_key);

                    if($insert_ptax_result == 1)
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
                    
            } //if
        } //foreach
        
        $this->session->set_flashdata('info', $counter.' Records '.$msg);
        redirect('Import_Mutation/index');

    }

}