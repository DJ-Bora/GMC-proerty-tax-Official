
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row">
      <div class="col-md-12">
        <p class="text-center MT10" style="padding-top: 8px;">
          <img src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.png" />
        <h3 class="text-center" style="color: #fff;">Guwahati Municipal
          Corporation</h3>
      </div>
        </div>
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="background-color: #16dbcf; padding: 8px; border-radius: 4px; color: white;">Self-Assessment </div>
          <form name="payBillsDefault" method="post" action="GetBillDetailsForOnlinePayment">


              <div class="ownerdiv">

                        <div class="form-group">

                        <h4>owner details</h4>
                          <label class="col-lg-2 col-sm-4 ms-4" >OwnerName</label>
                          <input type="text" class="col-lg-8 col-sm-5 ms-4"  placeholder="Enter Name" name="Name">
                            </div>

                        <div class="form-group col-sm-12">
                          <label class="col-sm-2 ms-4" >Father's/Husband's/Guardian Name</label>
                          <select class="col-sm-3 ms-4">
                          <option >SELECT</option>
                        <option value="FATHER">FATHER</option>
                        
                        <option value="HUSBAND">HUSBAND</option>
                        <option value="GUARDIAN">GUARDIAN</option>
                        
                          </select>
                          <input type="text"  class="col-sm-5 ms-1" placeholder="ENTERNAME " name="guardname" id="MobileNumber" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                       </div>

                        <div class="form-group">
                          
                         <label class="col-sm-2 ms-4">Gender</label>
                              
                           <select  name="Gender"  class="col-sm-6 ms-4" >
                          <option >SELECT</option>
                        <option value="MALE">MALE</option>
                        
                        <option value="FEMALE">FEMALE</option>
                        
                          </select>
                            </div>

                         <div class="form-group">
                        
                         <label class="col-sm-2 ms-4">Dath of Birth</label>
                        
                         <input type="date" class="col-sm-6 ms-4" placeholder="EnterArea" name="dateofbirth" id="Area" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                        
                        </div>

               </div>  

               <div class="propertydiv">

                        <div class="form-group">

                        <h4>propery details</h4>

                        <hr>

                       </div>
                        
                       
                       <div class=" dropdowninline">
                    
                       <div class="form-group col-lg-3">
                          
                     <label >Zone :</label>
                               
                        <select id="selzone"  name="Zone" >

                        <option >select</option>

                    <?php 
                   

                    foreach($zones as $row)
                    { 
                     // var_dump($zones);
                     echo '<option value="'. $row['zoneid'].'">'. $row['Name'].'</option>';

                     }
                    
                    ?> 

                  </select>
                            
                </div>

                    <div class="form-group col-lg-3">
                        <label>WardNo :</label>
                        <select  id='selwardno'  name="ward">
                                
                        <option >select</option>
                              
                        </select>

                      </div>

                      <div class="form-group col-lg-3">
                          
                          <label >RoadNo :</label>
                               
                            <select  id="roadno"  name="roadno">
                           <option >select</option>
                         <option value="1">A</option>
                         
                         <option value="2">B</option>

                         </select>
                             </div>



                            
                    </div>

                    <div class="form-group">
                        <label  class="col-sm-2 " >ROADNAME</label>
                        <input type="text"  class="col-sm-10 " placeholder="Enter RoadName" name="RoadName" id="RoadName" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                    </div>


                          <div class="form-group">
                              <label>Lane</label>
                              <input type="text" class="col-sm-10 ms-2" placeholder="Enter re_assessment" name="lane" id="re_assessment" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                          </div>

                            <div class="form-group">
                              <label>Bylane</label>
                              <input type="text" class="col-sm-10 ms-2" placeholder="Enter house_no" name="Bylane" id="house_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                          </div>

                          <div class="form-group">
                              <label>DagNo</label>
                              <input type="text" class="col-sm-10 ms-2" placeholder="Enter DagNo" name="DagNo" id="bye_lane_no_and_name" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                          </div>

              <!-- <div class="form-group">
                  <label>measurement</label>
                  <input type="text" class="" placeholder="Enter measurement" name="measurement" id="measurement" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div> -->

                    <div class="form-group">
                        <label>pattaNo</label>
                        <input type="text" class="col-sm-10 ms-2" placeholder="EnterpattaNo" name="pattaNo"  data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                    </div>

                        
                      <div class="form-group">
                      <label>location</label>
                      <input type="text" class="col-sm-10 ms-2" placeholder="Enter location" name="location" id="feedback" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                  </div>
                      

                  <div class="form-group">
                  <label>House No</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="Enter feedback" name="feedback" id="feedback" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                          
                          <label >Tax to be paid from (W.E.F)</label>
                              
                          <select  id="" name="taxtobepaid">
                                  <option >select</option>
                              
                                  <option value="1">A</option>
                    
                                 <option value="2">B</option>
                    
                          </select>
                    
              </div>

              <div class="form-group">
                  <label>Vacant Land</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterVacantLand" name="VacantLand" id="VacantLand" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>Residential</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterResidential" name="Residential" id="Residential" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>RentedResidential</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterRentedResidential" name="RentedResidential" id="RentedResidential" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>RentCollected</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterRentCollected" name="RentCollected" id="RentCollected" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>UploadSentdoc</label>
                  <input type="file" class="col-sm-10 ms-2" placeholder="EnterUploadSentdoc" name="UploadSentdoc" id="UploadSentdoc" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>Commercial</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterCommercial" name="Commercial" id="Commercial" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              

              <div class="form-group">
                  <label>CommercialRentCollected</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="EnterCommercialRentCollected" name="CommercialRentCollected" id="CommercialRentCollected" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>

              <div class="form-group">
                  <label>How Many Floors </label>
                  <input type="number" class="col-sm-10 ms-2" placeholder="Enter feedback" name="floor" id="floors"  />
              </div>

              <div class="form-group" id="boxes">


                </div>

                <div class="form-group">
                  <label>Upload Rent Documents </label>
                  <input type="file" class="col-sm-10 ms-2" placeholder="EnterUpload Rent Documents" name="documentfile"  />
              </div>

              <!-- <div class="form-group">
                  <label>UploadRentdocuments</label>
                  <input type="file" class="col-sm-10 ms-2" placeholder="Enter feedback" name="feedback" id="feedback" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div> -->

             

            

              
                    </div>
                    <br>

                    <div class="constructiondiv">
                   
                 <div class="form-group">

                 <h4>Construction details </h4>
            
                  <hr>

                    </div>

                    <div class="form-group">
                  
                    <label>Year of Construction</label>
                  
                    <input type="text" class="col-sm-10 ms-2" placeholder="Enter measurement" name="YearofConstruction" id="measurement" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              
                     </div>

                    <div class="form-group">
                        <label>Date of Assessment</label>
                        <input type="date" class="col-sm-10 ms-2" placeholder="Enter apdcl_no" name="dateofassesment" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                    </div>


                     <div class="dropdowninline">

                    <div class="form-group">

                    <label >Land Type</label>

                    <select name="landtype" >

                    <option>select</option>
                    <?php 
                
                     foreach($Landtype as $row)
                    { 
                      echo '<option value="'. $row['Landtypeid'].'">'.$row['Name'].'</option>';

                    }
                    
                    ?> 
                  
                    </select>

                      </div>

                       <div class="form-group">

                      <label >Building Type</label>

                      <select name="Buildingtype"  >

                      <option>select</option>

                      <?php 
                      
                       foreach($buildingtype as $row)
                      { 
                        echo '<option value="'.$row['id'].'">'.$row['Name'].'</option>';
                      }
                     
                      ?> 

                 </select>

                          </div>

                          <div class="form-group">

                <label >Building Usage</label>

                <select  name="buildingusage">

                <option>select</option>

                  <?php 
               
                 foreach($buildingusage as $row)
                { 
                  echo '<option value="'.$row['id'].'">'.$row['Name'].'</option>';
                  }
                
                ?> 

                  </select>

                </div>

                    </div>

                </div>

                   <br>

             

              <div class="taxdetailsdiv">

              <div class="form-group">

              <h4>Tax details </h4>

                <hr>

                </div>


              <div class="form-group">
                  <label>Grossarv</label>
                  <input type="text" class="col-sm-10 ms-2" placeholder="Enter gross arv" name="Grossarv" id="measurement" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
              </div>


              <div class="form-group">
                
              <label>WaterTax is Applicable arv </label>

              Yes <input type="radio" class="" name="WaterTax" id="measurement"  value="yes" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
               No <input type="radio" class="" name="WaterTax" id="measurement"  value="no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
              </div>

              <div class="form-group">
                       
              <label>General Tax (Qtrly):</label>
                       
              <input type="text" class="col-sm-10 ms-2" placeholder="Enter generaltax(qtrly)" name="Generaltax" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                   
            
                 </div>

                 <div class="form-group">
                       
                       <label>General Tax (Qtrly):</label>
                                
                       <input type="text" class="col-sm-10 ms-2" placeholder="Enter Generaltax" name="lighttax" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                            
                     
                          </div>

                    <div class="form-group">
                  
                  <label>Light Tax (Qtrly):</label>
                          
                  <input type="text" class="col-sm-10 ms-2" placeholder="Enter Light Tax" name="LightTax" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                      
                
                    </div>

                  <div class="form-group">
                
                <label>WaterTax(Qtrly):</label>
                        
                <input type="text" class="col-sm-10 ms-2" placeholder="Enter WaterTax" name="WaterTax(Qtrly)" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                    
              
                  </div>

                <div class="form-group">
              
              <label>ScavangingTax (Qtrly):</label>
                      
              <input type="text" class="col-sm-10 ms-2" placeholder="Enter WaterTax" name="ScavangingTax" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                  
            
                </div>

              <div class="form-group">
            
            <label>UrbanTax (Annually):</label>
                    
            <input type="text" class="col-sm-10 ms-2" placeholder="Enter WaterTax" name="UrbanTax" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

                </div>

              <br>

              
              <div class="contactdetailsdiv">

              <div class="form-group">

              <h4>Contact details </h4>

                 <hr>

                </div>

              
              <div class="form-group">
            
            <label>EmailID1:</label>
                    
            <input type="text" class="col-sm-10 ms-2" placeholder="Enter EmailID1" name="EmailID1" id="EmailID1" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

             
             <div class="form-group">
            
            <label>EmailID2:</label>
                    
            <input type="text" class="col-sm-10 ms-2" placeholder="Enter EmailID2" name="EmailID2" id="EmailID2" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

               
              <div class="form-group">
            
            <label>LandLineNo:</label>
                    
            <input type="text" class="col-sm-10 ms-2" placeholder="Enter LandLineNo" name="LandLineNo" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

               
              <div class="form-group">
            
            <label>MobileNumber:</label>
                    
            <input type="text" class="col-sm-10 ms-2" placeholder="Enter MobileNumber" name="MobileNumber" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

             
             <div class="form-group">
            
            <label>PresentStayingAddress:</label>
                    
            <input type="textarea" class="col-sm-10 ms-2" placeholder="Enter PresentStayingAddress" name="PresentStayingAddress" id="apdcl_no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                
             </div>

                 <div class="form-group">
                
                <label>PermanentAddress:</label>
                        
                <input type="textarea" class="col-sm-10 ms-2" placeholder="Enter PermanentAddress" name="PermanentAddress" id="PermanentAddress" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                    
                </div>

                </div>

                    
                       <div class="row pt-2">
                          
                          <div class="col-lg-12 m-auto">
                              <input type="submit" name="submit" class="btn btn-primary" value="Submit Details">
                          </div>

                    </div>
                                  
                                  
                                  </div>
                        
          </form>
      </div>
  </div>
</div>
</div>

                              
<?php include 'footer.php' ?>

<script type="text/javascript">
   $('#selzone').change(function(){
     var zone = $(this).val();

  //   alert(zone);

       // AJAX request
       $.ajax({
       url:'<?=base_url()?>Selfassesment/getWards',
       method: 'post',
       data: {zoneid: zone},
       success: function(data){

        // alert(typeof data);

       $('#selwardno').html('');
         
       var jsondata = JSON.parse(data);

       console.log(jsondata);

         $.each(jsondata,function(key,value){

         let wardno=value['Name'];

         // alert("key is "+key);

          //alert("ward_no is "+wardno);

          $('#selwardno').append('<option value="'+key+'">'+wardno+'</option>');

         });

          //alert(typeof jsondata);

         }

       });


     });
</script>

