<?php

use FontLib\Table\Type\name;

defined('BASEPATH') OR exit('No direct script access allowed');

class S2SController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('QuickPay_model','qpay');
        $this->load->model('S2S_model','s2sm');
        $this->load->library('session');
        
    }


    public function Billdesk_s2s_response()
    {
        // $msg="GMC|1097   |YHD41623585953|235160398018|00000002.00|HD4|NA    |10|INR|DIRECT|NA       |NA|0.00       |17-12-2022 16:24:35|0380|NA|NA|19-85-10000010|4|NA|NA|NA|NA|NA|Transaction successful|019E04BB136EF456CF4E412D5670FD8B7DDEB1A473CD1BBE12C9E8E7936558C5";

        // print_r($_POST);exit;
        
        $msg=$_GET['msg'];
        // $msg=$_POST['msg'];

        // print_r($msg);

        $splitdata = explode('|', $msg);
        // print_r($splitdata[3]);exit;

        $amount= $splitdata[4];
        $txn_no= $splitdata[1];
        $orginal_stat= 'PENDING';

        $checksum_key = "7tolz2oatmCl";  // checksum key provided by BillDesk

        if($msg!="")
        {
            $code = substr(strrchr($msg, '|'), 1); //Last check sum value
            $string_new=str_replace('|'.$code,"",$msg);//string replace : with empy space
            $new_new = $string_new."|".$checksum_key;
            $checksum = strtoupper(hash('sha256', $new_new));// calculated  check sum
        }

        // if($checksum==$code && ($splitdata[14]=='0300') ) // success trans condition
        if($splitdata[14]=='0300') // success trans condition
        {
            // $data=array(
            //     'status' =>'SUCCESS',
            //     'auth_status' =>$splitdata[14],
            //     'payment_tnx_id' =>$splitdata[3]
            // );
            
            // $update_response = $this->s2sm->update_response($data,$amount,$txn_no,$orginal_stat);
            // $update_response = $this->s2sm->update_response('',$data);
            $data=array(
                //         'status' =>'SUCCESS',
                // 'auth_status' =>$splitdata[14],
                // 'payment_tnx_id' =>$splitdata[3],
                //  'txtAdditionalInfo2' =>$msg
                'merchant_id'           =>$splitdata[0],
                'tnx_no'                =>$splitdata[1],
                'payment_tnx_id'        =>$splitdata[3],
                'amount'                =>$splitdata[4],
                'txtAdditionalInfo1'    =>$splitdata[17],
                'txtAdditionalInfo2'    =>$splitdata[18],
                'auth_status'           =>$splitdata[14],
                'checksum'              =>$splitdata[25],
                'status' =>'SUCCESS'
                );

                    $insert = $this->qpay->insert_sending_data("billdesk_s2s_response",$data);
        }
        else
        {
            // $data=array(
            //     'status' =>'FAILURE',
            //     'auth_status' =>$splitdata[14],
            //     'payment_tnx_id' =>$splitdata[3]
            // );
    
            // $update_response = $this->s2sm->update_response($data,$amount,$txn_no,$orginal_stat);
            $data=array(
                //         'status' =>'FAILURE',
                // 'auth_status' =>$splitdata[14],
                // 'payment_tnx_id' =>$splitdata[3],
                // 'txtAdditionalInfo2' =>$msg
                'merchant_id'           =>$splitdata[0],
                'tnx_no'                =>$splitdata[1],
                'payment_tnx_id'        =>$splitdata[3],
                'amount'                =>$splitdata[4],
                'txtAdditionalInfo1'    =>$splitdata[17],
                'txtAdditionalInfo2'    =>$splitdata[18],
                'auth_status'           =>$splitdata[14],
                'checksum'              =>$splitdata[25],
                'status' =>'FAILURE'
                );

                    $insert = $this->qpay->insert_sending_data("billdesk_s2s_response",$data);

        }
    }



}