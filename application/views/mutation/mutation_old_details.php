<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<style>
.error {
    color: red;
}

.mapp:hover {
    color: red;
}
</style>
<div class="container">
    <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; ">
                    <h4>Assessment Details</h4>
                </div>
                <form method="post" action="<?php echo base_url('Mutation_Controller/mutation_submit');?>"
                    class="comment_form" id="AssessmentCreation" name="AssessmentCreation"
                    enctype="multipart/form-data">
                    <div class="row">
                        <div class="card-header col-lg-12 col-sm-12">
                        <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$asmt_data->AssessmentKey?>" class="form-control" readonly>
                        <input type="hidden" name="id" id="id" value="<?=$id?>" class="form-control" readonly>
                        <input type="hidden" name="stamp_duty_duration" id="stamp_duty_duration" value="<?=$stamp_duty_duration?>" class="form-control" readonly>
                        <input type="hidden" name="amount" id="amount" value="<?=$amount?>" class="form-control" readonly>
                            <h4>Owner Details</h4>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Owner Name</label>
                            <input type="text" name="ownername" id="ownername" value="<?=$asmt_data->OwnerName?>"
                                class="form-control">
                        </div>
                        <div class="form-group col-lg-5 col-sm-12">
                            <label class=" form-control-label" name="guardlabel">Father's/ Husband's/ Guardian Name
                            </label>
                            <div class="row">
                                <input type="text" name="guardname" id="guardname"
                                    placeholder="Enter Your Guardian Name" value="<?=$asmt_data->FatherName?>"
                                    class="col-lg-9 form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="card-header col-lg-12 col-sm-12">
                            <h4>Property Details</h4>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Ward Nos. : </label>
                            <input type="text" name="wardnonew" id="wardnonew" value="<?=$asmt_data->Ward?>"
                                class="form-control" readonly>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Zone : </label>
                            <input type="text" name="zone" id="zone" value="<?=$asmt_data->Zone?>"
                            class="form-control" readonly>
                            
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label">Road Name : </label>
                                <input type="hidden" name="roadname_id" id="roadname_id" value="<?=$asmt_data->RoadName?>"
                                class="form-control" readonly>

                                <input type="text" name="roadname" id="roadname" value="<?=$road_no?>"
                                class="form-control" readonly>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Road No. </label>
                            <input type="text" name="roadno" id="roadno" value="<?=$asmt_data->RoadNo?>"
                                class="form-control" readonly>
                        </div>
                        
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Land Type : </label>
                            <input type="hidden" name="landtype_id" id="landtype_id" value="<?=$asmt_data->LandType?>"
                                class="form-control" readonly>
                            
                                <input type="text" name="landtype" id="landtype" value="<?=$land_type?>"
                                class="form-control" readonly>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">House No.</label>
                            <input type="text" name="houseno" id="houseno" value="<?=$asmt_data->HouseNo?>"
                                class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="card-header col-lg-12 col-sm-12">
                            <h4>Construction details</h4>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Year of Construction </label>
                            <input type="text" name="yearofconstruction" id="yearofconstruction" value="<?=$asmt_data->YearOfConstruction?>" class="form-control" readonly>
                            
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Date Of Assessment </label>
                            <!-- <input type="date" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control" > -->
                            <input class="form-control" name="dateofassesment" id="dateofassesment"
                            disabled value="<?=$asmt_data->DateOfAssessment?>">
                          </div>
                          <!-- <input type="hidden" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control"> -->
                          
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Building Type : </label>
                            <input type="hidden" name="buildingtype_id" id="buildingtype_id" value="<?=$asmt_data->BuildingType?>" class="form-control" readonly>
                            <input type="text" name="buildingtype" id="buildingtype" value="<?=$bilding_type?>" class="form-control" readonly>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Building Usage : </label>
                            <input type="hidden" name="buildingusage_id" id="buildingusage_id" value="<?=$asmt_data->BuildingUsage?>" class="form-control" readonly>
                            <input type="text" name="buildingusage" id="buildingusage" value="<?=$bilding_usage?>" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="card-header col-lg-12 col-sm-12">
                            <h4>Tax details</h4>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label">Gross Annual Rental Value</label>
                            <input type="text" name="garv" id="garv" value="<?=$asmt_data->GrossArv?>" class="form-control" readonly>
                            
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Property Tax Per Quarter </label>
                            <input type="text" name="ptax" id="ptax" value="<?=$ptax.'.00'?>" class="form-control" readonly>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Urban Tax Per Year: </label>
                            <input type="text" name="utax" id="utax" value="<?=$asmt_data->UrbanTax?>" class="form-control" readonly>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Total Property Tax Per Year</label>
                            <input type="text" name="total_yrtax" id="total_yrtax" value="<?=$total_yrtax.'.00'?>" class="form-control" readonly>
                          </div>
                    </div>

                    <div class="row">
                      <div class="card-header col-lg-12 col-sm-12">
                        <h4>Contact details</h4>
                      </div>
                      <div class="form-group col-lg-4">
                        <div class="form-group">
                          <label for="mobilenumber">Mobile No.</label>
                                <div class="input-group">
                                    <input type="text" name="mobilenumber" id="mobilenumber"
                                    value="<?=$asmt_data->MobileNo1?>" class="form-control" readonly>
                                </div>
                              </div>
                        </div>
                        <div class="form-group col-lg-4">
                          <label class=" form-control-label">Email ID 1:</label>
                            <input type="text" name="EmailID1" id="EmailID1" value="<?=$asmt_data->EmailId1?>"
                            class="form-control" readonly>
                          </div>
                          <div class="form-group col-lg-4">
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Permanent Address </label>
                            <input type="text" name="parmanentaddress" id="parmanentaddress" value="<?=$asmt_data->PermanentAddress?>" class="form-control" readonly>
                          </div>
                          <div class="form-group col-lg-4">
                            <label class=" form-control-label">Present Staying Address </label>
                            <input type="text" name="presentaddress" id="presentaddress" value="<?=$asmt_data->PresentAddress?>" class="form-control" readonly>
                          </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-12 col-sm-12 text-center">
                            <input type="submit" name="submit" class="btn btn-primary" value="Next >>" id="step1">
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <!-- <input type="button" name="raise_querry" hidden class="btn btn-warning form-control" id="declaration" value="Declaration" data-toggle="modal" data-target="#modal_declaration"> -->
        <!-- model -->
        <div class="modal fade" id="modal_declaration" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Declaration</h4>
                    </div>

                    <!-- <form method="post" id="obj_form" name="obj_form" action="<?php echo base_url('Selfassesment');?>" class="comment_form"  enctype="multipart/form-data" > -->

                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-lg-12">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <h5><b>I <input type="text" name="name" id="name" placeholder="Enter Owner Name"
                                                    class="col-md-4" onkeyup="div_hide();"> S/o, D/o
                                                <input type="text" name="gname" id="gname"
                                                    placeholder="Enter Guardian Name" class="col-md-4"><br> <br>
                                                Declare That These Property Does not have Any Previous Holding No. </b>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"
                            onclick="javascript:history.go(-1)">Close</button>
                        <button type="submit" class="btn btn-primary" data-dismiss="modal" id="dec_submit"
                            disabled="true" onclick=declaration()>Submit</button>

                    </div>
                    <!-- </form> -->
                </div>
            </div>
        </div>
        <!-- model -->
    </div>


    <?php include viewPath('footer'); ?>
    <script>