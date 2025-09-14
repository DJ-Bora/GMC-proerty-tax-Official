<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class S2SMerge extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('s2s_merge_model','s2sm');
        $this->load->library('session');
    }

    public function index()
    {
        $i=1;
        $response = $this->s2sm->get_response();
        foreach($response as $res)
        {
            $data=array(
                'payment_tnx_id'    =>$res->payment_tnx_id,
                'auth_status'       =>$res->auth_status,
                'status'            =>$res->status,
            );
            
            $result = $this->s2sm->update_response($res->tnx_no, $res->txtAdditionalInfo1, $res->txtAdditionalInfo2, $res->amount, $data);
            
            if($result == 1)
            {
                $status =array(
                    'insert'            =>1
                );
                $new_result = $this->s2sm->update_insert($res->tnx_no, $res->txtAdditionalInfo1, $res->txtAdditionalInfo2, $res->amount, $status);
            }
            $i++;
            echo '<pre>';
            print_r($i);
        }
        print_r('Success'.$i);exit;
    }
}
?>