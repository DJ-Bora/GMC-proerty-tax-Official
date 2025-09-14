<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ReAssessment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">ReAssessment</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<section class="content">
<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Owner Details</h3>
        </div>
        <div class="card-body card-block">
          <form method="post" action="AssessmentMutationController/insert_assessment_mutation_record" class="comment_form" id="form" enctype="multipart/form-data">
          <div class="row">
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">OwnerName</label>
                            <input type="text" name="ownername" id="ownername" placeholder="Enter Your Name" value="<?=$asse_info->OwnerName;?>" class="form-control">
                        </div>
                        <div class="form-group col-lg-5 col-sm-12">
                          <label class=" form-control-label" name="guardlabel" id="label1">Father's/Husband's/Guardian Name</label>
                          <select class="col-sm-3 ms-4">
                            <option >SELECT</option>
                            <option value="FATHER">FATHER</option>
                            <option value="HUSBAND">HUSBAND</option>
                            <option value="GUARDIAN">GUARDIAN</option>
                          </select>
                          <input type="text" name="guardname" id="guardname" placeholder="Enter Your Guardian Name" value="<?=$asse_info->FathersName;?>" class="col-lg-12 form-control">
                        </div>
                        <div class="form-group col-lg-3 col-sm-2">
                          <label class=" form-control-label" id="label1">Gender</label>
                          <select  name="gender"  class=" form-control col-sm-12 ms-4" >
                            <option >SELECT</option>
                            <option value="MALE">MALE</option>
                            <option value="FEMALE">FEMALE</option>
                            <option value="OTHERS">OTHERS</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">Dath of Birth</label>
                            <input type="date" name="dob" id="dob" placeholder="" class="form-control" value="<?=$asse_info->DateOfBirth;?>">
                        </div>
          </div>
          <div class="row">
                          <div class="card-header col-lg-12 col-sm-12">
                            <h3 class="card-title">Propery details</h3>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">Zone :</label>
                              <select  name="zone" id="zone" class=" form-control col-sm-12 ms-4" >
                                <option value="" >SELECT</option>
                                
                                <?php 
                                  foreach($zone as $row)
                                  { 
                                    echo '<option value="'. $row->ZoneId.'">'. $row->Name.'</option>';
                                  }
                                  ?> 
                              </select>
                            </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">WardNo :</label>
                              <input type="hidden" name="wardtemp" value="<?=$asse_info->Ward;?>">
                              <select  name="wardno" id="wardno" class=" form-control col-sm-12 ms-4" >
                                <option >SELECT</option>
                                <option selected="selected" value="<?=$asse_info->Ward;?>"><?=$asse_info->Ward;?></option>
                            </select>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">RoadNo :</label>
                            <select  name="roadno" id="roadno" class=" form-control col-sm-12 ms-4" >
                                <option >SELECT</option>
                                <option selected="selected" value="<?=$asse_info->HouseNo;?>"><?=$asse_info->RoadNo;?></option>
                              </select>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">RoadName</label>
                            <input type="text" name="roadname" id="roadname" placeholder="Enter Your Road Name" class="form-control" value="<?=$asse_info->RoadName;?>">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Lane</label>
                              <input type="text" name="lane" id="lane" placeholder="Enter Your Lane No" class="form-control" value="<?=$asse_info->LaneDetails;?>">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">By lane</label>
                              <input type="text" name="bylane" id="bylane" placeholder="Enter Your By lane No" class="form-control" value="<?=$asse_info->ByLaneDetails;?>">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Dag No</label>
                              <input type="text" name="dagno" id="dagno" placeholder="Enter Your Dag No" class="form-control" value="<?=$asse_info->dag_no;?>">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Patta No</label>
                              <input type="text" name="pattano" id="pattano" placeholder="Enter Your Patta No" class="form-control" value="<?=$asse_info->patta_no;?>">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Location</label>
                              <input type="text" name="location" id="location" placeholder="Enter Your Location" class="form-control" value="<?=$asse_info->LocationName;?>">
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label" id="label1">House No</label>
                            <input type="text" name="houseno" id="houseno" placeholder="Enter Your House No" class="form-control" value="<?=$asse_info->HouseNo;?>">
                          </div>
                          <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Tax to be paid from (W.E.F) :</label>
                                <select  name="wef"  class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                  <option value="1">A</option>
                                  <option value="2">B</option>
                                </select>
                          </div>
          </div>
          <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Construction details</h3>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Year of Construction</label>
                              <input type="text" name="yearofconstruction" id="yearofconstruction" placeholder="Enter Measurement" class="form-control" value="<?=$asse_info->YearOfConstruction;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Date Of Assesment</label>
                                <input type="text" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control" value="<?=$asse_info->DateOfAssessment;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Land Type :</label>
                                <select  name="landtype"  class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                  <?php 
                                  foreach($Landtype as $row)
                                  { 
                                    echo '<option value="'. $row['Landtypeid'].'">'.$row['Name'].'</option>';

                                  }
                                  ?> 
                                </select>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Building Type :</label>
                                <select  name="buildingtype"  class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                  <?php 
                                  foreach($buildingtype as $row)
                                  { 
                                    echo '<option value="'. $row['id'].'">'.$row['Name'].'</option>';

                                  }
                                  ?> 
                                </select>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Building Usage :</label>
                                <select  name="buildingusage"  class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                  <?php 
                                  foreach($buildingusage as $row)
                                  { 
                                    echo '<option value="'. $row['id'].'">'.$row['Name'].'</option>';

                                  }
                                  ?> 
                                </select>
                            </div>
          </div>
          <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Tax details</h3>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Grossarv</label>
                              <input type="text" name="Grossarv" id="Grossarv" placeholder="Enter Gross Arv" class="form-control" value="<?=$asse_info->GrossArv;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">WaterTax is Applicable arv</label><br>
                              Yes  <input type="radio" class="" name="WaterTax" id="measurement"  value="yes" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                              No <input type="radio" class="" name="WaterTax" id="measurement"  value="no" data-parsley-errors-container=".errorspannewpassinput" data-parsley-required-message="Please enter your new password."data-parsley-required />
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">General Tax (Qtrly)</label>
                              <input type="text" name="generaltaxqtrly" id="generaltaxqtrly" placeholder="Enter General Tax (Qtrly)" class="form-control" value="<?=$asse_info->QtaxPaidUpto;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">General Tax</label>
                              <input type="text" name="generaltax" id="generaltax" placeholder="Enter General Tax" class="form-control" value="<?=$asse_info->GeneralTax;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label>
                              <input type="text" name="lighttax" id="lighttax" placeholder="Enter Light Tax (Qtrly)" class="form-control" value="<?=$asse_info->LightTax;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label>
                              <input type="text" name="watertax" id="watertax" placeholder="Enter Water Tax (Qtrly)" class="form-control" value="<?=$asse_info->WaterTax;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label>
                              <input type="text" name="scavangingtax" id="scavangingtax" placeholder="Enter Scavanging Tax (Qtrly)" class="form-control" value="<?=$asse_info->ScavengingTax;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">UrbanTax (Annually)</label>
                              <input type="text" name="urbantax" id="urbantax" placeholder="Enter UrbanTax (Annually)" class="form-control" value="<?=$asse_info->UrbanTax;?>">
                            </div>
          </div>
          <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Contact details</h3>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Email ID 1:</label>
                              <input type="text" name="EmailID1" id="EmailID1" placeholder="Enter Your EmailID 1" class="form-control" value="<?=$asse_info->EmailId1;?>">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Email ID 2:</label>
                              <input type="text" name="EmailID2" id="EmailID2" placeholder="Enter Your EmailID 2" class="form-control" value="<?=$asse_info->Emailid2;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Land Line No.</label>
                                <input type="text" name="landlineno" id="landlineno" placeholder="Enter Your Land Line No" class="form-control" value="<?=$asse_info->LandLineNo1;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Mobile No.</label>
                                <input type="text" name="mobilenumber" id="mobilenumber" placeholder="Enter Your Mobile No" class="form-control" value="<?=$asse_info->MobileNo1;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Present Staying Address</label>
                                <input type="text" name="presentaddress" id="presentaddress" placeholder="Enter Your Present Staying Address" class="form-control" value="<?=$asse_info->PresentAddress;?>">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Permanent Address</label>
                                <input type="text" name="permanentaddress" id="permanentaddress" placeholder="Enter Your Permanent Address" class="form-control" value="<?=$asse_info->PermanentAddress;?>">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Location</label>
                                <input type="text" name="location" id="location" placeholder="Enter Your Location" class="form-control" value="<?=$asse_info->LocationName;?>">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">House No</label>
                                <input type="text" name="HouseNo" id="HouseNo" placeholder="Enter Your House No" class="form-control" value="<?=$asse_info->HouseNo;?>">
                              </div>
          </div>
          <div class="row">
                      <div class="col-lg-12 ">
                      <input type="submit" name="submit" class="btn btn-primary" value="Submit Details">
                      </div>
          </div>
          </form>
        </div>
      </div>
    </div>
</div>
</section>
<script>
  $(document).ready(function(){
    $('#zone').change(function(){
      var zone_id =$('#zone').val();
      // alert(zone_id);exit;
      if (zone_id != '')
      {
        $.ajax({
          url:"<?php echo base_url(); ?>AssessementController/fetch_ward",
          method: "POST",
          data:{zone_id:zone_id},
          success: function(data)
          {
            console.log(data);
            $("#wardno").html(data);
            $('#roadno').html('<option value="" >SELECT</option>')
          }
        })
      }
    })
    $('#wardno').change(function(){
      var ward_id =$('#wardno').val();
      // alert(ward_id);exit;
      if (ward_id != '')
      {
        $.ajax({
          url:"<?php echo base_url(); ?>AssessementController/fetch_road",
          method: "POST",
          data:{ward_id:ward_id},
          success: function(data)
          {
            console.log(data);
            $("#roadno").html(data);
            // $('#roadno').html('<option value="" >SELECT</option>')
          }
        })
      }
    })
  })
</script>
<?php include 'includes/footer.php' ?>
