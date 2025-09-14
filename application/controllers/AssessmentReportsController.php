<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AssessmentReportsController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('AssessmentReportsModel','report');
        $this->load->library('session');

        
    }

    public function assessementsReports()
    {

      $frmDate='';
      $toDate='';
     
     $date=date('Y-m-d');
    // $date='2022-11-12';
     //print_r($date);exit;


      // print_r($frmDate.'       '.$toDate);exit;

       $assmt_records=$this->report->getAssessmentRecordByRange($date,$date);

      // var_dump($assmt_records['self_asmt_records']);exit;


      // var_dump($assmt_records);exit;


       $this->page_data['assmt_records']=$assmt_records;


       $this->page_data['total_assmt']=sizeof($assmt_records['self_asmt_records'])+sizeof($assmt_records['operator_asmt_records']);
       $this->page_data['total_self_assmt']=sizeof($assmt_records['self_asmt_records']);

       $this->page_data['record_date']=$date;



       $response=$this->load->view('reports/AssessmentReport', $this->page_data);



    }



    public function assessementsReportsMonthly()
    {


        $month = $this->input->post('month');

        $year = date("Y"); 

        $frmDate='';
        $toDate='';

        switch ($month) {
            case 'April':

                $frmDate=$year.'-04-01';
                $toDate=$year.'-04-30';

                break;
            case 'May':

                $frmDate=$year.'-05-01';
                $toDate=$year.'-05-31';

                break;
            case 'June':

                $frmDate=$year.'-06-01';
                $toDate=$year.'-06-30';

                break;
            case 'July':

                $frmDate=$year.'-07-01';
                $toDate=$year.'-07-31';

                break;

            case 'August':
                $frmDate=$year.'-08-01';
                $toDate=$year.'-08-31';
                break;

            case 'September':
                $frmDate=$year.'-09-01';
                $toDate=$year.'-09-30';
                break;

            case 'October':
                $frmDate=$year.'-10-01';
                $toDate=$year.'-10-31';
                break;

            case 'November':
                $frmDate=$year.'-11-01';
                $toDate=$year.'-11-30';
                break;

            case 'December':
                $frmDate=$year.'-12-01';
                $toDate=$year.'-12-31';
                break;
            
            default:
                # code...
                break;
        }

       // print_r($frmDate.'       '.$toDate);exit;

        $assmt_records=$this->report->getAssessmentRecordByRange($frmDate,$toDate);

       // var_dump($assmt_records['self_asmt_records']);exit;


       // var_dump($assmt_records);exit;


        $this->page_data['assmt_records']=$assmt_records;


        $this->page_data['total_assmt']=sizeof($assmt_records['self_asmt_records'])+sizeof($assmt_records['operator_asmt_records']);
        $this->page_data['total_self_assmt']=sizeof($assmt_records['self_asmt_records']);

        $this->page_data['record_date']=$date;



        $response=$this->load->view('reports/AssessementReportByRange', $this->page_data);

        echo json_encode($response);
    }



    public function apdclReports()
    {
     
     //$date=date('Y-m-d');
     $date='2022-11-12';    

     $apdcl_records=$this->report->getApdclRecordByRange($date,$date);

     $this->page_data['apdcl_records']=$apdcl_records;


     echo json_encode($apdcl_records);

    
    }

        
}

