<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Import_Xls_Controller extends CI_Controller
{

	function __construct()
	{

		parent::__construct();

		$this->load->model('Import_xls_model','ixm');

	}


public function index()
	{
		
		$this->load->view('import_xls');
       
	}


	public function importProductXls()
	{
        $file_name='';
		$file_path='';
        
		if(!empty($_FILES['prod_xls_file']['name'])){
            $file_name=$_FILES['prod_xls_file']['name']; 
            $file_path="./data/import_xls/".$file_name;
            move_uploaded_file($_FILES["prod_xls_file"]["tmp_name"],$file_path);   	 
            
        }
		
        
		$file_name  = $file_path;
		$arr_file   = explode('.', $file_name);
		$extension  = end($arr_file);
        // print_r($extension);exit;
		$reader     = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
		$spreadsheet    = $reader->load($file_name);          
		$worksheet = $spreadsheet->getActiveSheet();
		
		$sheet_data   = $worksheet->toArray();
        
        $sheet_data   = $spreadsheet->getActiveSheet()->toArray();
        
        // print_r($sheet_data);exit;
        $list       = [];
        foreach($sheet_data as $key => $val) {
            if($key != 0) {
                
	           $list= [
	            'name'  => $val[1],
	            'description'  => $val[2],
	            //'image'  => $val[3],
	            'price'  => $val[12],
	            'sku'  => $val[29],
	            //'color'  => $val[6],
	            'brand'  => $val[5],
	            'status'  => 1,


	            'unit' => $val[6],
			  'moq' => $val[7],
			  'dimensions' => $val[8],
			  'weight' => $val[9],
			  'master_carton' => $val[10],
			  'mrp' => $val[11],
			  'factory_loc' => $val[13],
			  'ex_factory_loc' => $val[14],
			  'tax' => $val[15],
			  'c_inv_avail' => $val[16],
			  'unit_price' => $val[17],
			  'sample_avail' => $val[18],
			  'sample_price' => $val[19],
			  'brand_space' => $val[20],
			  'brand_cost' => $val[21],
			  'pack_cost' => $val[22],
			  'ship_cost' => $val[24],
			  'slab_cost' => $val[25],
			  'bulk_price' => $val[26],
			  'keywords' => $val[28],
	             
	           ];

	         try {
	       
	         $product_id=$this->pm->insertProductXls($list);//insert product

	         $this->pm->insertProductCatXls($val[3],$product_id);//insert product category

	         $this->pm->insertProductImageXls($val[27],$product_id);//insert product images


		      } 
		      catch (Exception $ex) {
		             echo $ex->getMessage() . "<br>"; 
		         }

	       }
	     }


	}

}
