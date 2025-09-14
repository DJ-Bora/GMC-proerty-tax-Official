<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selfassesment extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

        $this->load->model('Self_assesment');
        $this->load->model('Assessement_model','assmt');
        $this->load->library('session');
		
	}

	public function index()
	{


           $data['title']= 'Dashboard';

           $data['MasterZones'] = $this->Self_assesment->getMasterZones();

           //  var_dump( $data['MasterZones']);
        
               foreach($data['MasterZones'] as $zoneresult)
               {
                   $data['zones'][] = array(
                  'zoneid' => $zoneresult['ZoneId'],
                  'Name'    => $zoneresult['Name']
                    );
                 
               }

               $data['Land_type'] = $this->Self_assesment->getLandType();




              foreach($data['Land_type'] as $Landtyperesult)
              {
                
                $data['Landtype'][] = array(
                  'Landtypeid' => $Landtyperesult['ConfigurationId'],
                  'Name'    => $Landtyperesult['ConfigurationName']

                    );
                
              }

            $data['building_type'] = $this->Self_assesment->getbuildingtype();



            foreach($data['building_type'] as $buildingtyperesult)
            {
                $data['buildingtype'][] = array(
                'id' => $buildingtyperesult['ConfigurationId'],
                'Name'    => $buildingtyperesult['ConfigurationName']

                  );
              
            }

              $data['building_usage'] = $this->Self_assesment->getbuildingusage();

               //  var_dump( $data['building_usage']);

              foreach($data['building_usage'] as $buildingusageeresult)
              {
                
                $data['buildingusage'][] = array(
                  'id' => $buildingusageeresult['ConfigurationId'],
                  'Name'=> $buildingusageeresult['ConfigurationName']

                    );
                
              }
/*
          $this->load->view('template/header', $data);
         
          $this->load->view('template/nav');

          $this->load->view('selfassesment/selfassesmentform',$data);

        //  $this->load->view('dashboard/index');
         
          $this->load->view('template/footer');*/




		//$this->load->view('selfassesmentform', $data);
        $this->load->view('SelfAssessmentCal', $data);
	}



        public function assessment($asmt_data)
        {

           // print_r("expression".$asmt_data);exit;



            $curr_year = date("Y");
            $data['wef_years'] = range($curr_year, 1961);     
            $data['zone'] = $this->assmt->fetch_zone();


            $this->page_data['zone']=$data['zone'];
            $this->page_data['wef_years']=$data['wef_years'];
            $this->page_data['asmt_cal']=$asmt_data;
            // print_r($data);exit;
            $this->load->view('SelfAssessment', $this->page_data);
        }




       public function getWards()

    {

      $postData = $this->input->post();

      $this->load->model('Self_assesment');

      $data = $this->Self_assesment->displayWardZones($postData);

       //var_dump( $data);

      echo json_encode($data); 
    
      }



         public function newform()

      {

        $data['title']= 'Dashboard';

        $data['MasterZones'] = $this->Self_assesment->getMasterZones();

           //  var_dump( $data['MasterZones']);
        
               foreach($data['MasterZones'] as $zoneresult)
               {
                   $data['zones'][] = array(
                  'zoneid' => $zoneresult['ZoneId'],
                  'Name'    => $zoneresult['Name']
                    );
                 
               }
        $this->load->view('selfassesmentnewform', $data);

      
        }




             public function calculate()
             {




                 $this->load->model('Self_assesment');

                 //$this->load->library('upload', $config);

                 $this->load->helper('file');  

                $user_id= 1; 

                if($user_id)
                 {

                if(!empty($this->input->post('Amount'))  )
                   {

                     if ($this->input->post('checktiles'))
                     {

                       if ($this->input->post('residential'))
                       {

                     //Cost of construction = Measurement as per Sqmt X 1076.42/sqmtr

                     $vacantland=$this->input->post('vacantland')  ;  

                   $total_construction_cost=0;

                   $total_cost=0;

                   foreach( $this->input->post('Amount') as $total  )

                   {

                     $avalue=$this->input->post('Amount');

                     $total=implode(',' ,$avalue);

                 // var_dump($avalue); Total Construction Cost

                  @$total_cost+=$total;

                  $total_construction_cost=($total_cost)*1076.42;


                 // echo "total amt is $total_cost";


                  // echo  "total_construction_cost is $total_construction_cost";

                 // (Land, Building ,Value  TCC (Total Construction Cost)+ LV(Land Value)

              //   echo "<br>";

                //  Land Value= GF+FF+SF (In lecha) X per lecha rate

               
                   ///if 

              //  Annual Ratable Value)
                  
                           }


                           $land_value=$vacantland*100;


                           $lbv=$total_construction_cost+$land_value;
              
                          // echo " lbv is $lbv" ;
              
                          // echo "<br>";
              
                          $annualratablevalue=$lbv*.075;
              
                          $totalannualratablevalue= $annualratablevalue;
              
                          //echo  "total arv is  $totalannualratablevalue " ;
              
                          /// total is 35% ddeuction for residental 
              
                          $totalanvdeductamount=($totalannualratablevalue/100)*65;

                 }

                // echo  "total arv is  $totalannualratablevalue " ;

                 //echo "total arv  is  $totalanvdeductamount" ;

                     //echo " total arv after residental deduction is $totalanvdeductamount ";

                 //return;


               if (!$this->input->post('residential') && $this->input->post('commercial'))
               {

             //Cost of construction = Measurement as per Sqmt X 1076.42/sqmtr

                 $total_construction_cost=0;
                 foreach( $this->input->post('Amount') as $total )

               {

                   $avalue=$this->input->post('Amount');

                   $total=implode(',' ,$avalue);

           // var_dump($avalue); Total Construction Cost

                 @$total_cost+=$total;

                 $total_construction_cost=($total_cost)*1076.42;

               //  echo "commercial";

                

                 // (Land, Building ,Value  TCC (Total Construction Cost)+ LV(Land Value)

              //   echo "<br>";

               //  Land Value= GF+FF+SF (In lecha) X per lecha rate

               $land_value=$total_cost*100;


             $lbv=$total_construction_cost+$land_value;

             $annualratablevalue=$lbv*7.5;

             $totalannualratablevalue= $annualratablevalue;
            

            // echo  "<p  class='mycss'>Total Amount is =" .$totalannualratablevalue."<p>";


         /// total is 35% ddeuction for commercial 

         $totalanvdeductamount=($totalannualratablevalue/100)*90;

        // echo "<p class='mycss'>Total by Deducting is = ". $totalanvdeductamount."<p>";



         ///if 

        //  Annual Ratable Value)
            
                     }

           }

         //  echo  "<p class='mycss'>Total_Construction_Cost is = " .$total_construction_cost."<p>";

           

           
        //   echo  "<p class='mycss'>Total arv is = " .$totalannualratablevalue."<p>";
          

         //  echo "<p class='mycss'>Total arv after residental deduction is =".$totalanvdeductamount."<p>";

           

                  }

            }

           
                 }



            $data['title']= 'Dashboard';
            $data['total_construction_cost']= $total_construction_cost;
            $data['totalannualratablevalue']= $totalannualratablevalue;
            $data['totalanvdeductamount']= $totalanvdeductamount;

            $this->assessment($data);



                 

             }







    

	


}

