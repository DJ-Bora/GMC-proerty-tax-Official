<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dentry_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Dentry_Model','dem');
        $this->load->library('session');
        
    }

    function index()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://localhost/dentry/index.php/api/Ptax_entry/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
        "OwnerName":"ptax",
        "holding_no":"1000005",
        "amount":20000
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Cookie: ci_session=f9g5vka9rl89pidb1nhc9igabmi47nlt'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // echo $response;

    }
}