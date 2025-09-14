<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BillGenerate_previous_year_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->page_data['page']->title = 'Bill History';
		$this->load->model('BillGenerate_previous_year_model','bgm');
        $this->load->library('session');
		
	}

	public function index()
	{
		$this->load->view('Bill_Generate_previous_year/Billgenerate_index', $this->page_data);
	}
    
    public function fetchBillHistory()
    {
        // print_r("expression");exit;
        $assmnt_key=$_POST['assmnt_key'];
        // $assmnt_key='20-85-10000090';
        
        $result = $this->bgm->check_flag($assmnt_key);
        if($result == 0)
        {
            print_r("This Property already Reassess");exit;
        }

        $historyDetails = $this->bgm->fetchBillHistory($assmnt_key);
        // echo '<pre>';
        // print_r($historyDetails); exit;    

        $this->page_data['historyDetails']  =   $historyDetails;
        //$this->page_data['status']          =   $status;
        //$this->page_data['pdf_download']    =   $pdf_download;
        $this->page_data['assmnt_key']      =   $assmnt_key;

        $this->load->view('Bill_Generate_previous_year/billHistory_List', $this->page_data);
    }
    public function check_and_create()
    {
        $assmnt_key=$_POST['assmnt_key'];
        $financialyear=$_POST['financialyear'];
        
        $check_bill_payment = $this->bgm->check_bill_payment($assmnt_key, $financialyear);
        // print_r($check_bill_payment);exit;
        
        if($check_bill_payment >0)
        {
            $response['flag'] = false;
            $response['data'] = null;
            $response['msg'] = 'Bills for Financial Year '.wordwrap($financialyear , 4 , '-' , true ).' Already Generated';
            echo json_encode($response);
        }
        else
        {
            $check_bill_payment_next_availability = $this->bgm->check_bill_payment_next_availability($assmnt_key, $financialyear+101);
            if($check_bill_payment_next_availability != '')
            {
                // print_r($check_bill_payment_next_availability);exit;
                $ArrearAmount = $check_bill_payment_next_availability->ArrearAmount-$check_bill_payment_next_availability->TotalBillAmount;
                // $PropertyTax = $check_bill_payment_next_availability->PropertyTax;

                // print_r($ArrearAmount);exit;

                $quarter_date =substr($financialyear,0,4);

                $bill_no=$financialyear.substr($check_bill_payment_next_availability->Zone, 0, 1).'ZN'.rand(10000,99999);
                
                // $ArrearAmount = $ArrearAmount-$PropertyTax;

                $data=array(
                    'AssessmentKey'         =>$check_bill_payment_next_availability->AssessmentKey,
                    'AssessmentKey_Old'     =>$check_bill_payment_next_availability->AssessmentKey_Old,
                    'OwnerName'             =>$check_bill_payment_next_availability->OwnerName,
                    'AnnualRateableValue'   =>$check_bill_payment_next_availability->AnnualRateableValue,//need minus
                    'FinancialYear'         =>$financialyear,
                    'Zone'                  =>$check_bill_payment_next_availability->Zone,
                    'Zone_Old'              =>$check_bill_payment_next_availability->Zone_Old,
                    'PropertyTax'           =>$check_bill_payment_next_availability->PropertyTax,
                    'UrbanTax'              =>$check_bill_payment_next_availability->UrbanTax,
                    'Q1BillAmount'          =>$check_bill_payment_next_availability->Q1BillAmount,
                    'Q2BillAmount'          =>$check_bill_payment_next_availability->Q2BillAmount,
                    'Q3BillAmount'          =>$check_bill_payment_next_availability->Q3BillAmount,
                    'Q4BillAmount'          =>$check_bill_payment_next_availability->Q4BillAmount,
                    'ArrearAmount'          =>$ArrearAmount.'.00', //need minus
                    'TotalBillAmount'       =>$check_bill_payment_next_availability->TotalBillAmount,
                    'TotalPenaltyAmount'    =>$check_bill_payment_next_availability->TotalPenaltyAmount,
                    'BillNumber'            =>$bill_no,
                    'Q1PayByDate'           =>$quarter_date.'-06-30',
                    'Q2PayByDate'           =>$quarter_date.'-09-30',
                    'Q3PayByDate'           =>$quarter_date.'-12-31',
                    'Q4PayByDate'           =>($quarter_date+1).'-03-31',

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
                // print_r($data);exit;
                $check_bill_payment = $this->bgm->check_bill_payment($check_bill_payment_next_availability->AssessmentKey, $financialyear);
                if($check_bill_payment == 0){
                    $result = $this->bgm->insert_property_tax_yearly_bills($data);
                    // print_r("Bills for Financial Year ".$financialyear." Generated <br>");
                    $response['flag'] = false;
                    $response['data'] = null;
                    $response['msg'] = 'Bills for Financial Year '.wordwrap($financialyear , 4 , '-' , true ).' Generated';
                    
                    echo json_encode($response);    
                }      
            }
            else
            {
                $check_bill_payment_previous_availability = $this->bgm->check_bill_payment_previous_availability($assmnt_key, $financialyear-101);
                if($check_bill_payment_previous_availability != '')
                {
                    // print_r($check_bill_payment_previous_availability->ArrearAmount);exit;
                    $ArrearAmount = $check_bill_payment_previous_availability->ArrearAmount+$check_bill_payment_previous_availability->TotalBillAmount;
                    // $PropertyTax = $check_bill_payment_previous_availability->PropertyTax;

                    // print_r($ArrearAmount);exit;

                    $quarter_date =substr($financialyear,0,4);

                    $bill_no=$financialyear.substr($check_bill_payment_previous_availability->Zone, 0, 1).'ZN'.rand(10000,99999);
                    
                    // $ArrearAmount = $ArrearAmount-$PropertyTax;

                    $data=array(
                        'AssessmentKey'         =>$check_bill_payment_previous_availability->AssessmentKey,
                        'AssessmentKey_Old'     =>$check_bill_payment_previous_availability->AssessmentKey_Old,
                        'OwnerName'             =>$check_bill_payment_previous_availability->OwnerName,
                        'AnnualRateableValue'   =>$check_bill_payment_previous_availability->AnnualRateableValue,//need minus
                        'FinancialYear'         =>$financialyear,
                        'Zone'                  =>$check_bill_payment_previous_availability->Zone,
                        'Zone_Old'              =>$check_bill_payment_previous_availability->Zone_Old,
                        'PropertyTax'           =>$check_bill_payment_previous_availability->PropertyTax,
                        'UrbanTax'              =>$check_bill_payment_previous_availability->UrbanTax,
                        'Q1BillAmount'          =>$check_bill_payment_previous_availability->Q1BillAmount,
                        'Q2BillAmount'          =>$check_bill_payment_previous_availability->Q2BillAmount,
                        'Q3BillAmount'          =>$check_bill_payment_previous_availability->Q3BillAmount,
                        'Q4BillAmount'          =>$check_bill_payment_previous_availability->Q4BillAmount,
                        'ArrearAmount'          =>$ArrearAmount.'.00', //need minus
                        'TotalBillAmount'       =>$check_bill_payment_next_availability->TotalBillAmount,
                        'TotalPenaltyAmount'    =>$check_bill_payment_previous_availability->TotalPenaltyAmount,
                        'BillNumber'            =>$bill_no,
                        'Q1PayByDate'           =>$quarter_date.'-06-30',
                        'Q2PayByDate'           =>$quarter_date.'-09-30',
                        'Q3PayByDate'           =>$quarter_date.'-12-31',
                        'Q4PayByDate'           =>($quarter_date+1).'-03-31',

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
                    // print_r($data);exit;
                    $check_bill_payment = $this->bgm->check_bill_payment($check_bill_payment_previous_availability->AssessmentKey, $financialyear);
                    // print_r($check_bill_payment);exit;
                    if($check_bill_payment == 0){
                        $result = $this->bgm->insert_property_tax_yearly_bills($data);
                        // print_r("Bills for Financial Year ".$financialyear." Generated <br>");
                        // print_r($result);exit;
                        $response['flag'] = false;
                        $response['data'] = null;
                        $response['msg'] = 'Bills for Financial Year '.wordwrap($financialyear , 4 , '-' , true ).' Generated';
                        
                        echo json_encode($response);
                    }      
                }
                else
                {
                    $response['flag'] = true;
                    $response['data'] = null;
                    $response['msg'] = 'There as no Previous or Next Year Bills for Generate Financial Year '.wordwrap($financialyear , 4 , '-' , true );
                    
                    echo json_encode($response);
                }
            }
        }
     
    }

    // public function test()
    // {
    //  // $historyDetails = $this->bgm->fetchBillHistory($assmnt_key);
    //     // date_default_timezone_set('Asia/Kolkata');
    //     // $currentyear = date('Y');
    //     // // $billform_year =$currentyear-$year_split;
    //     // $billform_year=2019;
        
    //     // $ArrearAmount = $historyDetails[0]->ArrearAmount+$historyDetails[0]->PropertyTax;
    //     // $PropertyTax = $historyDetails[0]->PropertyTax;

    //     // for($i=$currentyear;$i>=$billform_year;$i--)
    //     // {
    //     //     $financialyear=$i.substr(($i+1),2);
    //     //     $financialyear = intval($financialyear);
    //     //     // print_r($financialyear."\n");
    //     //     $bill_no=$financialyear.substr($historyDetails[0]->Zone, 0, 1).'ZN'.rand(10000,99999);
            
    //     //     $ArrearAmount = $ArrearAmount-$PropertyTax;

    //     //     $data=array(
    //     //         'AssessmentKey'         =>$historyDetails[0]->AssessmentKey,
    //     //         'AssessmentKey_Old'     =>$historyDetails[0]->AssessmentKey_Old,
    //     //         'OwnerName'             =>$historyDetails[0]->OwnerName,
    //     //         'AnnualRateableValue'   =>$historyDetails[0]->AnnualRateableValue,//need minus
    //     //         'FinancialYear'         =>$financialyear,
    //     //         'Zone'                  =>$historyDetails[0]->Zone,
    //     //         'Zone_Old'              =>$historyDetails[0]->Zone_Old,
    //     //         'PropertyTax'           =>$historyDetails[0]->PropertyTax,
    //     //         'UrbanTax'              =>$historyDetails[0]->UrbanTax,
    //     //         'Q1BillAmount'          =>$historyDetails[0]->Q1BillAmount,
    //     //         'Q2BillAmount'          =>$historyDetails[0]->Q2BillAmount,
    //     //         'Q3BillAmount'          =>$historyDetails[0]->Q3BillAmount,
    //     //         'Q4BillAmount'          =>$historyDetails[0]->Q4BillAmount,
    //     //         'ArrearAmount'          =>$ArrearAmount.'.00', //need minus
    //     //         'TotalBillAmount'       =>$ArrearAmount+$PropertyTax,
    //     //         'TotalPenaltyAmount'    =>$historyDetails[0]->TotalPenaltyAmount,
    //     //         'BillNumber'            =>$bill_no,
    //     //         'Q1PayByDate'           =>$i.'-06-30',
    //     //         'Q2PayByDate'           =>$i.'-09-30',
    //     //         'Q3PayByDate'           =>$i.'-12-31',
    //     //         'Q4PayByDate'           =>($i+1).'-03-31',

    //     //         'Q1AmountPaid'=>'0.00',
    //     //         'Q2AmountPaid'=>'0.00',
    //     //         'Q3AmountPaid'=>'0.00',
    //     //         'Q4AmountPaid'=>'0.00',
    //     //         'ArrearAmountPaid'=>'0.00',
    //     //         'TotalAmountPaid'=>'0.00',
    //     //         'Q1PaidDateTime'=>'NA',
    //     //         'Q2PaidDateTime'=>'NA',
    //     //         'Q3PaidDateTime'=>'NA',
    //     //         'Q4PaidDateTime'=>'NA',
    //     //         'ArrearPaidDateTime'=>'NA',
    //     //         'GeneratedDateTime'=>'NA',
    //     //         'PaymentStatus'=>'N'
                
    //     //     );
    //     //     $check_bill_payment = $this->bgm->check_bill_payment($historyDetails[0]->AssessmentKey, $financialyear);
    //     //     // print_r($check_bill_payment);exit;
    //     //     if($check_bill_payment == 0){
    //     //         $result = $this->bgm->insert_property_tax_yearly_bills($data);
    //     //         print_r("Bills for Financial Year ".$financialyear." Generated <br>");
                
    //     //     }
    //     //     else{
    //     //         print_r("Bills for Financial Year ".$financialyear." Already Generated <br>");
    //     //     }
    //     //     //  print_r($result."\n");
    //     // }
    // }

    public function generatePDF()
    {

        $assmnt_key = $_POST['assmnt_key'];
        $billNo = $_POST['bill_No'];

        $name = $this->bgm->get_ASSESSMENT_Name($assmnt_key);

        if($name->flag == 0)
        {
            $name = $this->bgm->get_M_ASSESSMENT_Name($assmnt_key);// FROM ASSESSMENT MUTATION TABLE
        }
        
        $fetchDetails = $this->bgm->fetchDetailsForPDF($assmnt_key,$billNo);

        //var_dump($fetchDetails); exit;
        
         $data['fetchDetails']               =$fetchDetails;
         $data['OwnerName']                  =$name->OwnerName;

        //  print_r($data['OwnerName']);exit;


        $this->load->library('pdf');
        $filename=$_POST['billDate'].'_'.$_POST['AssessmentKey_new'];
        $html = $this->load->view('billHistory_PDF', $data, true);
        print_r($html);exit;
        //$this->pdf->createPDF($html, $filename, true);

    }
}