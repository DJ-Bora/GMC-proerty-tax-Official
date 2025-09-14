<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
header('Access-Control-Allow-Origin: *');

class ApdclApiController extends CI_Controller
{
    //constructor of Assessment (Assessment Model)...
    function __construct()
    {
        parent::__construct();       
        $this->load->model('ApdclApiModel','api');       

    }

    public function insertApdclData()
    {


      $EncodedData = file_get_contents('php://input');
      $DecodedData = json_decode($EncodedData, true);

     // var_dump($DecodedData);exit;

      $master_data='';      
      
      $master_data=array(
          'sub_div'         =>$DecodedData['SUB_DIV'],
          'cons_no'         =>$DecodedData['CONS_NO'],
          'cons_name'       =>$DecodedData['CONS_NAME'],
          'cons_address'    =>$DecodedData['CONS_ADDRESS'],
          'cons_address2'   =>$DecodedData['CONS_ADDRESS_2'],
          'cons_phone_no'   =>$DecodedData['CONS_PHONE_NO'],
          'category'        =>$DecodedData['CATEGORY'],
          'latitude'        =>$DecodedData['LATITUDE'],
          'longitude'       =>$DecodedData['LONGITUDE'],
          'holding_no'      =>$DecodedData['HOLDING_NO']
      );      

      $master_id=$this->api->insertApdclData($master_data);

      if($master_id>0)
      {
          $status = true;
          $msg = 'Data Inserted Successfully';          
      }
      else
      {          
          $status = false;
          $msg = 'Data Insert Unsuccessfull';         
      }

      echo json_encode(['status'=>$status,'message'=>$msg]);      
            
    }

 

}
