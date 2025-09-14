
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<style>
    .error{
    color:red;
  }
</style>
<div class="container">
<div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="panel panel-default">                            
<div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Online Bill Payment</h4></div>
    <form name="bill_form" id="bill_form" action="<?php echo base_url('QuickPay_Monthly_Controller/OnlineBill_Monthly_DeskPayment'); ?>" method="post">
                
                <div class="row">
                    <div class="form-group col-lg-4">
                        <label> Bill No. : </label> 
                           <input type="text" name="bill_no" readonly class="form-control"  maxlength="16" value="<?=$bill->BillNumber?>"/>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-lg-4">
                        <label>Assessment key  : </label> 
                           <input type="text" name="assessment_id" readonly class="form-control" value="<?=$bill->AssessmentKey?>"/>
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Owner Name  : </label> 
                           <input type="text" name="ownername" readonly class="form-control" value="<?=$name?>"/>
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Father Name : </label> 
                           <input type="text" name="ownername" readonly class="form-control" value="<?=$fname?>"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" align="center">
                        <div class="form-group">
                            <table class="table table-striped table-bordered table-hover" >
                                <!-- HEADERS -->
                                <tr>
                                    <th ><input type="checkbox" name="allQtrs" onclick="fnAllChecked()" value='1' id="6"></td>
                                    <th >Quarter</th>
                                    <th >Quarter Bill Amount</th>
                                    <th >Pay By Date</th>
                                    <th >Status</th>
                                </tr>

                                <!-- ARREAR -->
                                <?php if($bill->arrear_status_text != 'Paid'){?>
                                <tr>
                                    <td>
                                        <?php if($bill->arrear_bill_amount > 0 && $check_paid_or_not == 0 && $bill->arr_fr_discount > 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" onclick="Arrears201920Clicked()" value="7" id="7">
                                        <?php
                                        }
                                        ?>
                                       
                                    </td>
                                    <td>Arrear upto 201920</td>
                                    <td>

                                       

                                        <?php
                                        if($bill->arrear_discount>0 && $check_paid_or_not == 0)
                                        {

                                        //    print_r($bill->arrear_discount);
                                            $new_amount = $bill->arrear_discount;
                                        ?>
                                            

                                            <span>
                                                <?php
                                                           if(!empty($bill->arrear_yrly_info))
                                                           {
                                                             foreach($bill->arrear_yrly_info as $record)
                                                             { if($record->FinancialYear=='202021'){?>

                                                              
                                                                <?php echo $record->ArrearAmount ?>
                                                                     
                                                                     <span class="badge badge-pill badge-success" style="font-size: 15px;"><?php echo $bill->coupon_info[0]->dicount_amount.' % OFF '.$bill->coupon_info[0]->coupon_name ?></span>
                                                                 
                                                             <?php }}
                                                           } ?>
                                            </span>
                                            <input type="hidden" name="arrearAmt_2019" value='<?=$new_amount?>'>
                                            <input type="hidden" name="arrearAmtPristine_2019" value='<?=$new_amount?>'>
                                        <?php
                                        }
                                        else{
                                        ?>
                                            <input type="hidden" name="arrearAmt_2019" value='0'>
                                            <input type="hidden" name="arrearAmtPristine_2019" value='0'>
                                            <span>
                                                <?php
                                                           if(!empty($bill->arrear_yrly_info))
                                                           {
                                                             foreach($bill->arrear_yrly_info as $record)
                                                             { if($record->FinancialYear=='202021'){?>

                                                              
                                                                <?php echo $record->ArrearAmount ?>
                                                                     
                                                                 
                                                             <?php }}
                                                           } ?>
                                            </span>
                                        <?php
                                            }
                                        ?>
                                    </td>
                                    <td></td>
                                    <td><?=$arrear_status_text_2019?></td>
                                </tr>
                                <?php } else{?>
                                        <input type="hidden" name="arrearAmt_2019" value='0'>
                                        <input type="hidden" name="arrearAmtPristine_2019" value='0'>
                                <?php } ?>
                                <!-- ARREAR -->
                                <tr>
                                    <td>
                                        <?php if($bill->arrear_bill_amount > 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" onclick="ArrearsClicked()" value="5" id="5">
                                        <?php
                                        }
                                        ?>
                                        <!-- <input type="checkbox" name="quaterSelect" class="checkbox" onclick="ArrearsClicked()" value="5" id="5"> -->
                                    </td>
                                    <td>Arrear</td>
                                    <td>

                                        <?php if($bill->arr_fr_discount>0){?>
                                                <?=$bill->ArrearAmount-$bill->arr_fr_discount?> (Arrear for last two years)
                                        <?php }else{?>

                                            <?=$bill->ArrearAmount?> (Arrear )

                                        <?php } ?>



                                        
                                        <!-- <input type="hidden" name="arrearAmt" value='<?=$bill->arrear_bill_amount?>'>
                                        <input type="hidden" name="arrearAmtPristine" value='<?=$bill->arrear_bill_amount?>'> -->

                                        <?php
                                        if($bill->arrear_discount>0)
                                        {
                                            // print_r($bill->arrear_discount);
                                            // print_r($bill->coupon_info[0]->dicount_amount.' % OFF '.$bill->coupon_info[0]->coupon_name);
                                            $new_amount = $bill->arrear_bill_amount - $bill->arr_fr_discount;
                                        ?>
                                            

                                           
                                            <input type="hidden" name="arrearAmt" value='<?=$new_amount?>'>
                                            <input type="hidden" name="arrearAmtPristine" value='<?=$new_amount?>'>
                                        <?php
                                        }
                                        else{
                                        ?>
                                            <input type="hidden" name="arrearAmt" value='<?=$bill->arrear_bill_amount?>'>
                                            <input type="hidden" name="arrearAmtPristine" value='<?=$bill->arrear_bill_amount?>'>
                                        <?php
                                            }
                                        ?>
                                    </td>
                                    <td></td>
                                    <td><?=$bill->arrear_status_text?></td>
                                </tr>

                                <!-- Q1 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q1_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="1"id="1" onclick="qtr1Clicked()" checked hidden>
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="1"id="1" onclick="qtr1Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>1</td>
                                    <td>
                                        <?=$bill->Q1BillAmount?>

                                        <input type="hidden" name="Q1Amt" value="<?=$bill->q1_bill_amount?>">
                                        <input type="hidden" name="Q1AmtPristine" value="<?=$bill->q1_bill_amount?>">
                                        <input type="hidden" name="Q1PaidDate" value="<?=$bill->Q1PayByDate?>">
                                    
                                    </td>
                                    <td><?=$bill->Q1PayByDate?></td>
                                    <td><?=$bill->q1_Status_text?></td>
                                </tr>

                                 <!-- Q2 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q2_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="2"id="2" onclick="qtr2Clicked()" checked hidden>
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="2"id="2" onclick="qtr2Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>2</td>
                                    <td>
                                        <?=$bill->Q2BillAmount?>

                                        <input type="hidden" name="Q2Amt" value="<?=$bill->q2_bill_amount?>">
                                        <input type="hidden" name="Q2AmtPristine" value="<?=$bill->q2_bill_amount?>">
                                        <input type="hidden" name="Q2PaidDate" value="<?=$bill->Q2PayByDate?>">
                                        
                                    </td>
                                    <td><?=$bill->Q2PayByDate?></td>
                                    <td><?=$bill->q2_Status_text?></td>
                                </tr>
                                
                                <!-- Q3 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q3_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="3"id="3" onclick="qtr3Clicked()" checked hidden>
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="3"id="3" onclick="qtr3Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>3</td>
                                    <td>
                                        <?=$bill->Q3BillAmount?>
                                        
                                        <input type="hidden" name="Q3Amt" value="<?=$bill->q3_bill_amount?>">
                                        <input type="hidden" name="Q3AmtPristine" value="<?=$bill->q3_bill_amount?>">
                                        <input type="hidden" name="Q3PaidDate" value="<?=$bill->Q3PayByDate?>">
                                        
                                    </td>
                                    <td><?=$bill->Q3PayByDate?></td>
                                    <td><?=$bill->q3_Status_text?></td>
                                </tr>
                                
                                <!-- Q4 -->
                                <tr>
                                    <td>
                                        <?php
                                        
                                        // print_r($bill->q4_bill_amount);
                                        if($bill->q4_bill_amount == 0){ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="4"id="4" onclick="qtr4Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="4"id="4" onclick="qtr4Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>4</td>
                                    <td>
                                        <?=$bill->Q4BillAmount?>
                                        <!-- print_r($bill->q4_bill_amount); -->
                                        
                                        <input type="hidden" name="Q4Amt" value="<?=$bill->q4_bill_amount?>">
                                        <input type="hidden" name="Q4AmtPristine" value="<?=$bill->q4_bill_amount?>">
                                        <input type="hidden" name="Q4PaidDate" value="<?=$bill->Q4PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q4PayByDate?></td>
                                    <td><?=$bill->q4_Status_text?></td>
                                </tr>

                                <!-- Q5 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q5_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="8"id="8" onclick="qtr5Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="8"id="8" onclick="qtr5Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>5</td>
                                    <td>
                                        <?=$bill->Q5BillAmount?>
                                        
                                        <input type="hidden" name="Q5Amt" value="<?=$bill->q5_bill_amount?>">
                                        <input type="hidden" name="Q5AmtPristine" value="<?=$bill->q5_bill_amount?>">
                                        <input type="hidden" name="Q5PaidDate" value="<?=$bill->Q5PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q5PayByDate?></td>
                                    <td><?=$bill->q5_Status_text?></td>
                                </tr>

                                <!-- Q6 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q6_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="9"id="9" onclick="qtr6Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="9"id="9" onclick="qtr6Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>6</td>
                                    <td>
                                        <?=$bill->Q6BillAmount?>
                                        
                                        <input type="hidden" name="Q6Amt" value="<?=$bill->q6_bill_amount?>">
                                        <input type="hidden" name="Q6AmtPristine" value="<?=$bill->q6_bill_amount?>">
                                        <input type="hidden" name="Q6PaidDate" value="<?=$bill->Q6PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q6PayByDate?></td>
                                    <td><?=$bill->q6_Status_text?></td>
                                </tr>

                                <!-- Q7 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q7_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="10"id="10" onclick="qtr7Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="10"id="10" onclick="qtr7Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>7</td>
                                    <td>
                                        <?=$bill->Q7BillAmount?>
                                        
                                        <input type="hidden" name="Q7Amt" value="<?=$bill->q7_bill_amount?>">
                                        <input type="hidden" name="Q7AmtPristine" value="<?=$bill->q7_bill_amount?>">
                                        <input type="hidden" name="Q7PaidDate" value="<?=$bill->Q7PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q7PayByDate?></td>
                                    <td><?=$bill->q7_Status_text?></td>
                                </tr>
                                <!-- Q8 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q8_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="11"id="11" onclick="qtr8Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="11"id="11" onclick="qtr8Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>8</td>
                                    <td>
                                        <?=$bill->Q8BillAmount?>
                                        
                                        <input type="hidden" name="Q8Amt" value="<?=$bill->q8_bill_amount?>">
                                        <input type="hidden" name="Q8AmtPristine" value="<?=$bill->q8_bill_amount?>">
                                        <input type="hidden" name="Q8PaidDate" value="<?=$bill->Q8PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q8PayByDate?></td>
                                    <td><?=$bill->q8_Status_text?></td>
                                </tr>
                                <!-- Q9 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q9_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="12"id="12" onclick="qtr9Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="12"id="12" onclick="qtr9Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>9</td>
                                    <td>
                                        <?=$bill->Q9BillAmount?>
                                        
                                        <input type="hidden" name="Q9Amt" value="<?=$bill->q9_bill_amount?>">
                                        <input type="hidden" name="Q9AmtPristine" value="<?=$bill->q9_bill_amount?>">
                                        <input type="hidden" name="Q9PaidDate" value="<?=$bill->Q9PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q9PayByDate?></td>
                                    <td><?=$bill->q9_Status_text?></td>
                                </tr>
                                <!-- Q10 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q10_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="13"id="13" onclick="qtr10Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="13"id="13" onclick="qtr10Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>10</td>
                                    <td>
                                        <?=$bill->Q10BillAmount?>
                                        
                                        <input type="hidden" name="Q10Amt" value="<?=$bill->q10_bill_amount?>">
                                        <input type="hidden" name="Q10AmtPristine" value="<?=$bill->q10_bill_amount?>">
                                        <input type="hidden" name="Q10PaidDate" value="<?=$bill->Q10PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q10PayByDate?></td>
                                    <td><?=$bill->q10_Status_text?></td>
                                </tr>
                                <!-- Q11 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q11_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="14"id="14" onclick="qtr11Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="14"id="14" onclick="qtr11Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>11</td>
                                    <td>
                                        <?=$bill->Q11BillAmount?>
                                        
                                        <input type="hidden" name="Q11Amt" value="<?=$bill->q11_bill_amount?>">
                                        <input type="hidden" name="Q11AmtPristine" value="<?=$bill->q11_bill_amount?>">
                                        <input type="hidden" name="Q11PaidDate" value="<?=$bill->Q11PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q11PayByDate?></td>
                                    <td><?=$bill->q11_Status_text?></td>
                                </tr>
                                <!-- Q12 -->
                                <tr>
                                    <td>
                                        <?php if($bill->q12_bill_amount == 0){?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="15"id="15" onclick="qtr12Clicked()" checked hidden >
                                        <?php } else{ ?>
                                            <input type="checkbox" name="quaterSelect" class="checkbox" value="15"id="15" onclick="qtr12Clicked()">
                                        <?php } ?>
                                    </td>
                                    <td>12</td>
                                    <td>
                                        <?=$bill->Q12BillAmount?>
                                        
                                        <input type="hidden" name="Q12Amt" value="<?=$bill->q12_bill_amount?>">
                                        <input type="hidden" name="Q12AmtPristine" value="<?=$bill->q12_bill_amount?>">
                                        <input type="hidden" name="Q12PaidDate" value="<?=$bill->Q12PayByDate?>">

                                    </td>
                                    <td><?=$bill->Q12PayByDate?></td>
                                    <td><?=$bill->q12_Status_text?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                        
                <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label"><b>Total Bill Amount : <?=$bill->TotalBillAmount?></b></label>
                                
                             <input type="hidden" name="totalBillAmount" value="">
                            </div>
                        </div>
                </div>

                <div class="row" style="display: none">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label"> Penalty : <?=$bill->TotalPenaltyAmount?></label> 
                             <input type="hidden" value="0.00" name="setPenalty" id="penalty">
                        </div>
                    </div>
                </div>
                <div class="row" style="display: none">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Previous paid penalty: <?=$bill->TotalPenaltyAmount?></label>
                        </div>
                    </div>
                </div>

                <div class="row" style="display: none">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Previous Paid Bill Amount : <?=$bill->TotalPenaltyAmount?></label>                                              
                        </div>
                    </div>
                </div>
                <h4 class="form-section" style="color: #2a75bb;border-bottom: 3px dashed rgb(94 94 94);">Payment Details</h4>

                <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                            <label class="control-label">Arrear Amount upto 201920 : </label>
                            <input type="text" name="arrearAmount_201920" readonly value="0.00" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"> Penalty Amount upto 201920:</label> 
                                
                                 <input type="text" name="penaltyAmountRO__201920" readonly value="0.00" class="form-control">
                            </div>
                        </div>
                </div>

                <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                            <label class="control-label">Arrear Amount : </label>
                            <input type="text" name="arrearAmount" readonly value="0.00" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label"> Penalty Amount :</label> 
                                
                                 <input type="text" name="penaltyAmountRO" readonly value="0.00" class="form-control">
                            </div>
                        </div>
                </div>
                <div class="row">
                        <div class="col-md-4 ">
                            <div class="form-group">

                                <label class="control-label">selected Quarter(s) Amount :<span
                                    style="color: #F00">*</span></label> 
                                    <input type="text" name="quarterAmount" readonly value="0.00" class="form-control">
                                    
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Total Amount : <span
                                    style="color: #F00">*</span></label> 
                                    <input type="text" name="amount" id="amount" readonly value="0.00" class="form-control">
                            </div>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Enter Your Apdcl Consumer ID 1: </label>
                                    <input type="text" name="apdcl_consumer_id" id="apdcl_consumer_id" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <!-- <label class="control-label">Enter Your Apdcl Consumer ID: </label>
                                    <input type="number" name="apdcl_consumer_id1" id="apdcl_consumer_id1" class="form-control"> -->
                                    <p id="field"></p>
                                </div>
                                <input type="button" value="Add More Connection" id="apdcl1" onclick="Add_field()" class="btn btn-primary">        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <p id="field1"></p>
                                </div>
                                    <input type="button" value="Add More Connection" id="apdcl2" onclick="Add_field1()" class="btn btn-primary">        
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <p id="field2"></p>
                                </div>
                                    <input type="button" value="Add More Connection" id="apdcl3" onclick="Add_field2()" class="btn btn-primary">        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <p id="field3"></p>
                                </div>
                                    <input type="button" value="Add More Connection" id="apdcl4" onclick="Add_field3()" class="btn btn-primary"> 
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-lg-12 MT12">
                            <?php if($bill->Q4AmountPaid > 0){?>
                                    <input type="button" value="Pay Now" class="btn text-white " onclick="alreadyDone()" style="background-color: #2a75bb;">
                                <?php } else{ ?>
                                    <input type="button" value="Pay Now" class="btn text-white" onclick="fnValidate()" style="background-color: #2a75bb;">
                                    <input type="submit" id="submit" disabled="true" hidden class="btn btn-default">    
                                <?php } ?>
                                <!-- <input type="submit" value="Pay Now" class="btn "  onclick="fnValidate()" style="background-color: #2a75bb;"> -->
                                <input type="button" value="Back" class="btn btn-default"onclick="javascript:history.go(-1)">
                            </div>  
                        </div>
    </form>
</div>
</div>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script type="text/javascript">

function fnValidate() {
    var totalamount =$("#amount").val();

    if(totalamount == 0.00)
    {
        alert('Plese Select CheckBox');exit;
    }
    else
    {
        $('#submit').removeAttr('disabled');
        $('#submit').trigger("click");
    } 
}

function Add_field()
{
    var fild1 =document.getElementById('field').innerHTML="<label class='control-label'>Enter Your Apdcl Consumer ID 2: </label><input type='text' name='apdcl_consumer_id1' id='apdcl_consumer_id1' class='form-control'>";
    document.getElementById('apdcl1').style.display = 'none';
    document.getElementById('apdcl2').style.display = 'block';
}
function Add_field1()
{
    var fild1 =document.getElementById('field1').innerHTML="<label class='control-label'>Enter Your Apdcl Consumer ID 3: </label><input type='text' name='apdcl_consumer_id2' id='apdcl_consumer_id2' class='form-control'>";
    document.getElementById('apdcl2').style.display = 'none';
    document.getElementById('apdcl3').style.display = 'block';
}
function Add_field2()
{
    var fild1 =document.getElementById('field2').innerHTML="<label class='control-label'>Enter Your Apdcl Consumer ID 4: </label><input type='text' name='apdcl_consumer_id3' id='apdcl_consumer_id3' class='form-control'>";
    document.getElementById('apdcl3').style.display = 'none';
    document.getElementById('apdcl4').style.display = 'block';
}
function Add_field3()
{
    var fild1 =document.getElementById('field3').innerHTML="<label class='control-label'>Enter Your Apdcl Consumer ID 5: </label><input type='text' name='apdcl_consumer_id4' id='apdcl_consumer_id4' class='form-control'>";
    document.getElementById('apdcl1').style.display = 'none';
    document.getElementById('apdcl2').style.display = 'none';
    document.getElementById('apdcl3').style.display = 'none';
    document.getElementById('apdcl4').style.display = 'none';
}
$(document).ready(function(){
    document.getElementById('apdcl2').style.display = 'none';
    document.getElementById('apdcl3').style.display = 'none';
    document.getElementById('apdcl4').style.display = 'none';
    fnDisableQuarters();
});


$("#bill_form").validate({
    errorPlacement: function(label, element) {
        label.addClass('arrow');
        label.insertAfter(element);
    },
    wrapper: 'span',

    rules: {
        assessment_id: {
            required: true,
        },
        apdcl_consumer_id: {
            required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id1: {
            // required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id2: {
            // required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id3: {
            // required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id4: {
            // required: true,
            minlength:12, 
            maxlength:12
        }


    }
});


function alreadyDone(){
    alert('All Quarters Paid');
}

function fnAllChecked()
        {
            //  alert('zjdhs');
            var x;

            
                            
            if(document.getElementById('5') != null)
                x=0; // when arrears are there
            if (document.getElementById('5') == null && document.getElementById('1') != null )
                x=1;
            if (document.getElementById('5') == null && document.getElementById('1') == null && document.getElementById('2') != null )
                x=2;
            if (document.getElementById('5') == null && document.getElementById('1') == null && document.getElementById('2') == null && document.getElementById('3') != null)
                x=3;
            if (document.getElementById('5') == null && document.getElementById('1')== null && document.getElementById('2') == null&& document.getElementById('3') == null && document.getElementById('4') != null )
                x=4;
            if(document.getElementById('7') != null)
                x=5; // when 201920 arrears are there
                            
            //  alert("x value =" +x);

            switch(x)
            {

                case 5: if(document.getElementById('6') != null)
                    {
                        // alert('test');
                        if (document.getElementById('6').checked)
                        {
                            document.getElementById('15').disabled = false;
                            document.getElementById('14').disabled = false;
                            document.getElementById('13').disabled = false;
                            document.getElementById('12').disabled = false;
                            document.getElementById('11').disabled = false;
                            document.getElementById('10').disabled = false;
                            document.getElementById('9').disabled = false;
                            document.getElementById('8').disabled = false;

                            document.getElementById('7').disabled = false;
                            document.getElementById('5').disabled = false;
                            document.getElementById('4').disabled = false;
                            document.getElementById('3').disabled = false;
                            document.getElementById('2').disabled = false;
                            document.getElementById('1').disabled = false;
                            
                            document.getElementById('15').checked = true;
                            document.getElementById('14').checked = true;
                            document.getElementById('13').checked = true;
                            document.getElementById('12').checked = true;
                            document.getElementById('11').checked = true;
                            document.getElementById('10').checked = true;
                            document.getElementById('9').checked = true;
                            document.getElementById('8').checked = true;

                            document.getElementById('7').checked = true;
                            document.getElementById('5').checked = true;
                            document.getElementById('4').checked = true;
                            document.getElementById('3').checked = true;
                            document.getElementById('2').checked = true;
                            document.getElementById('1').checked = true;
                            
                            document.bill_form.arrearAmt_2019.value = document.bill_form.arrearAmtPristine_2019.value;
                            document.bill_form.arrearAmt.value = document.bill_form.arrearAmtPristine.value;
                            document.bill_form.Q1Amt.value = document.bill_form.Q1AmtPristine.value;
                            document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                            document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value; //this 5-12
                            document.bill_form.Q5Amt.value = document.bill_form.Q5AmtPristine.value; //this 5-12
                            document.bill_form.Q6Amt.value = document.bill_form.Q6AmtPristine.value; //this 5-12
                            document.bill_form.Q7Amt.value = document.bill_form.Q7AmtPristine.value; //this 5-12
                            document.bill_form.Q8Amt.value = document.bill_form.Q8AmtPristine.value; //this 5-12
                            document.bill_form.Q9Amt.value = document.bill_form.Q9AmtPristine.value; //this 5-12
                            document.bill_form.Q10Amt.value = document.bill_form.Q10AmtPristine.value; //this 5-12
                            document.bill_form.Q11Amt.value = document.bill_form.Q11AmtPristine.value; //this 5-12
                            document.bill_form.Q12Amt.value = document.bill_form.Q12AmtPristine.value; //this 5-12
                
                    arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);
                    arrAmt = Math.round((document.bill_form.arrearAmtPristine.value),2);
                    // var preArrAmt = Math.round((document.bill_form.preArrearAmt.value),2);
                    q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                    q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                    q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                    q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); // this 5-12
                    q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); // this 5-12
                    q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); // this 5-12
                    q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); // this 5-12
                    q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2); // this 5-12
                    q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2); // this 5-12
                    q10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2); // this 5-12
                    q11Amt = Math.round((document.bill_form.Q11AmtPristine.value),2); // this 5-12
                    q12Amt = Math.round((document.bill_form.Q12AmtPristine.value),2); // this 5-12
                    
                    // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);
                    
                    
                    
                    qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt) + parseFloat(q10Amt) + parseFloat(q11Amt) + parseFloat(q12Amt); //plus 5-12
                    qtrAmt = Math.round((qtrAmt),2);
                            // alert(qtrAmt);
                            // arrearPaidDate = document.bill_form.arrearPaidDate.value ;
                            // var strshortened = arrearPaidDate.slice(0,4);
                            var penaltyAmount =0;
                            var penaltyAmount_2019 =0;
                       
                                                        var aPenalty = ((1/10)* arrAmt) ;
                                                        var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;


                                                            var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                                                            //alert(roundedNumberPenalty_2019);

                                                            var roundedNumberPenalty =Math.round(Math.round(aPenalty,0),2);

                                                            document.bill_form.setPenalty.value = roundedNumberPenalty;
                                                            var getPenaltyValue = Math.round((document.bill_form.setPenalty.value),2);
                                                            totalAmount  = parseFloat(qtrAmt) + parseFloat(arrAmt)+ parseFloat(getPenaltyValue)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                                                            totAmt1 = Math.round((totalAmount),2);
                                                            document.bill_form.amount.value = totAmt1;
                                                            document.getElementById('penalty').innerHTML = roundedNumberPenalty;
                                                            document.bill_form.penaltyAmountRO.value = roundedNumberPenalty;
                                                           
                                                  
                                                     document.bill_form.arrearAmount.value = arrAmt;
                                                     document.bill_form.quarterAmount.value = qtrAmt ;

                                                     document.bill_form.arrearAmount_201920.value = arrAmt_2019;
                                                     document.bill_form.penaltyAmountRO__201920.value = roundedNumberPenalty_2019 ;
                
                
                        }
                        else
                        {
                            document.getElementById('15').disabled = false;
                            document.getElementById('14').disabled = false;
                            document.getElementById('13').disabled = false;
                            document.getElementById('12').disabled = false;
                            document.getElementById('11').disabled = false;
                            document.getElementById('10').disabled = false;
                            document.getElementById('9').disabled = false;
                            document.getElementById('8').disabled = false;

                            document.getElementById('7').disabled = false;
                            document.getElementById('5').disabled = false;
                            document.getElementById('4').disabled = true;
                            document.getElementById('3').disabled = true;
                            document.getElementById('2').disabled = true;
                            document.getElementById('1').disabled = false;
                            
                            document.getElementById('15').checked = false;
                            document.getElementById('14').checked = false;
                            document.getElementById('13').checked = false;
                            document.getElementById('12').checked = false;
                            document.getElementById('11').checked = false;
                            document.getElementById('10').checked = false;
                            document.getElementById('9').checked = false;
                            document.getElementById('8').checked = false;
                            
                            document.getElementById('7').checked = false;
                            document.getElementById('5').checked = false;
                            document.getElementById('4').checked = false;
                            document.getElementById('3').checked = false;
                            document.getElementById('2').checked = false;
                            document.getElementById('1').checked = false;
                            
                            document.bill_form.arrearAmt.value = "0.00";
                            document.bill_form.Q1Amt.value = "0.00";
                            document.bill_form.Q2Amt.value = "0.00";
                            document.bill_form.Q3Amt.value = "0.00";
                            document.bill_form.Q4Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q5Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q6Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q7Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q8Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q9Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q10Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q11Amt.value = "0.00"; //this 5-12
                            document.bill_form.Q12Amt.value = "0.00"; //this 5-12
                            
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                            document.getElementById('penalty').innerHTML = '0.00';
                            document.bill_form.penaltyAmountRO.value = "0.00";
                            document.bill_form.arrearAmount_201920.value = "0.00";
                            document.bill_form.penaltyAmountRO__201920.value = "0.00";
                
                        }
                    }break;

                case 0: if(document.getElementById('6') != null)
                    {
                       //  alert('dsgh')
                        if (document.getElementById('6').checked)
                        {
                            document.getElementById('15').disabled = false;
                            document.getElementById('14').disabled = false;
                            document.getElementById('13').disabled = false;
                            document.getElementById('12').disabled = false;
                            document.getElementById('11').disabled = false;
                            document.getElementById('10').disabled = false;
                            document.getElementById('9').disabled = false;
                            document.getElementById('8').disabled = false;

                            document.getElementById('5').disabled = false;
                            document.getElementById('4').disabled = false;
                            document.getElementById('3').disabled = false;
                            document.getElementById('2').disabled = false;
                            document.getElementById('1').disabled = false;
                            
                            document.getElementById('15').checked = true;
                            document.getElementById('14').checked = true;
                            document.getElementById('13').checked = true;
                            document.getElementById('12').checked = true;
                            document.getElementById('11').checked = true;
                            document.getElementById('10').checked = true;
                            document.getElementById('9').checked = true;
                            document.getElementById('8').checked = true;

                            document.getElementById('5').checked = true;
                            document.getElementById('4').checked = true;
                            document.getElementById('3').checked = true;
                            document.getElementById('2').checked = true;
                            document.getElementById('1').checked = true;
                            
                            document.bill_form.arrearAmt.value = document.bill_form.arrearAmtPristine.value;
                            document.bill_form.Q1Amt.value = document.bill_form.Q1AmtPristine.value;
                            document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                            document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;
                            document.bill_form.Q5Amt.value = document.bill_form.Q5AmtPristine.value;
                            document.bill_form.Q6Amt.value = document.bill_form.Q6AmtPristine.value;
                            document.bill_form.Q7Amt.value = document.bill_form.Q7AmtPristine.value;
                            document.bill_form.Q8Amt.value = document.bill_form.Q8AmtPristine.value;
                            document.bill_form.Q9Amt.value = document.bill_form.Q9AmtPristine.value;
                            document.bill_form.Q10Amt.value = document.bill_form.Q10AmtPristine.value;
                            document.bill_form.Q11Amt.value = document.bill_form.Q11AmtPristine.value;
                            document.bill_form.Q12Amt.value = document.bill_form.Q12AmtPristine.value;
    
                    arrAmt = Math.round((document.bill_form.arrearAmtPristine.value),2);
                    // var preArrAmt = Math.round((document.bill_form.preArrearAmt.value),2);
                    q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                    q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                    q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                    q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                    q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);
                    q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);
                    q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);
                    q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);
                    q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2);
                    q10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2);
                    q11Amt = Math.round((document.bill_form.Q11AmtPristine.value),2);
                    q12Amt = Math.round((document.bill_form.Q12AmtPristine.value),2);
                    
                    // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);
                    
                    
                    // alert(arrAmt);
                    qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt) + parseFloat(q10Amt) + parseFloat(q11Amt) + parseFloat(q12Amt); //plus 5-12
                    qtrAmt = Math.round((qtrAmt),2);
    
                            // arrearPaidDate = document.bill_form.arrearPaidDate.value ;
                            // var strshortened = arrearPaidDate.slice(0,4);
                            var penaltyAmount =0;
                       
                                                        var aPenalty = ((1/10)* arrAmt) ;
                                                          
                                                            var roundedNumberPenalty =Math.round(Math.round(aPenalty,0),2);
                                                            document.bill_form.setPenalty.value = roundedNumberPenalty;
                                                            var getPenaltyValue = Math.round((document.bill_form.setPenalty.value),2);
                                                            totalAmount  = parseFloat(qtrAmt) + parseFloat(arrAmt)+ parseFloat(getPenaltyValue);
                                                            totAmt1 = Math.round((totalAmount),2);
                                                            document.bill_form.amount.value = totAmt1;
                                                            document.getElementById('penalty').innerHTML = roundedNumberPenalty;
                                                            document.bill_form.penaltyAmountRO.value = roundedNumberPenalty;
    
                                                     document.bill_form.arrearAmount.value = arrAmt;
                                                     document.bill_form.quarterAmount.value = qtrAmt ;
    
    
                        }
                        else
                        {
                            document.getElementById('15').disabled = true;
                            document.getElementById('14').disabled = true;
                            document.getElementById('13').disabled = true;
                            document.getElementById('12').disabled = true;
                            document.getElementById('11').disabled = true;
                            document.getElementById('10').disabled = true;
                            document.getElementById('9').disabled = true;
                            document.getElementById('8').disabled = true;

                            document.getElementById('5').disabled = false;
                            document.getElementById('4').disabled = true;
                            document.getElementById('3').disabled = true;
                            document.getElementById('2').disabled = true;
                            document.getElementById('1').disabled = true;
                            
                            document.getElementById('15').checked = false;
                            document.getElementById('14').checked = false;
                            document.getElementById('13').checked = false;
                            document.getElementById('12').checked = false;
                            document.getElementById('11').checked = false;
                            document.getElementById('10').checked = false;
                            document.getElementById('9').checked = false;
                            document.getElementById('8').checked = false;

                            document.getElementById('5').checked = false;
                            document.getElementById('4').checked = false;
                            document.getElementById('3').checked = false;
                            document.getElementById('2').checked = false;
                            document.getElementById('1').checked = false;
                            
                            document.bill_form.arrearAmt.value = "0.00";
                            document.bill_form.Q1Amt.value = "0.00";
                            document.bill_form.Q2Amt.value = "0.00";
                            document.bill_form.Q3Amt.value = "0.00";
                            document.bill_form.Q4Amt.value = "0.00";
                            document.bill_form.Q5Amt.value = "0.00";
                            document.bill_form.Q6Amt.value = "0.00";
                            document.bill_form.Q7Amt.value = "0.00";
                            document.bill_form.Q8Amt.value = "0.00";
                            document.bill_form.Q9Amt.value = "0.00";
                            document.bill_form.Q10Amt.value = "0.00";
                            document.bill_form.Q11Amt.value = "0.00";
                            document.bill_form.Q12Amt.value = "0.00";
                            
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                            document.getElementById('penalty').innerHTML = '0.00';
                            document.bill_form.penaltyAmountRO.value = "0.00";
    
                        }
                    }break;
                    
                    
                case 1: if(document.getElementById('6') != null)
                    {
                        // alert('ss');
                        if ( document.getElementById('6').checked ) // when no arrears
                        {
                            document.getElementById('15').disabled = false;
                            document.getElementById('14').disabled = false;
                            document.getElementById('13').disabled = false;
                            document.getElementById('12').disabled = false;
                            document.getElementById('11').disabled = false;
                            document.getElementById('10').disabled = false;
                            document.getElementById('9').disabled = false;
                            document.getElementById('8').disabled = false;

                            document.getElementById('4').disabled = false;
                            document.getElementById('3').disabled = false;
                            document.getElementById('2').disabled = false;
                            document.getElementById('1').disabled = false;
                                
                                
                            document.getElementById('15').checked = true;
                            document.getElementById('14').checked = true;
                            document.getElementById('13').checked = true;
                            document.getElementById('12').checked = true;
                            document.getElementById('11').checked = true;
                            document.getElementById('10').checked = true;
                            document.getElementById('9').checked = true;
                            document.getElementById('8').checked = true;

                            document.getElementById('4').checked = true;
                            document.getElementById('3').checked = true;
                            document.getElementById('2').checked = true;
                            document.getElementById('1').checked = true;
                                
                            document.bill_form.Q1Amt.value = document.bill_form.Q1AmtPristine.value;
                            document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                            document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;
                            document.bill_form.Q5Amt.value = document.bill_form.Q5AmtPristine.value;
                            document.bill_form.Q6Amt.value = document.bill_form.Q6AmtPristine.value;
                            document.bill_form.Q7Amt.value = document.bill_form.Q7AmtPristine.value;
                            document.bill_form.Q8Amt.value = document.bill_form.Q8AmtPristine.value;
                            document.bill_form.Q9Amt.value = document.bill_form.Q9AmtPristine.value;
                            document.bill_form.Q10Amt.value = document.bill_form.Q10AmtPristine.value;
                            document.bill_form.Q11Amt.value = document.bill_form.Q11AmtPristine.value;
                            document.bill_form.Q12Amt.value = document.bill_form.Q12AmtPristine.value;
                                
                            qtrAmount = (parseFloat(document.bill_form.Q1AmtPristine.value)) + parseFloat(document.bill_form.Q2AmtPristine.value) + parseFloat(document.bill_form.Q3AmtPristine.value) + parseFloat(document.bill_form.Q4AmtPristine.value);
                                
                            // alert(qtrAmount);
                            
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                            document.bill_form.amount.value = Math.round((qtrAmount), 2);
                                
                                
                                
                                
                        }else
                        {
                            document.getElementById('15').disabled = true;
                            document.getElementById('14').disabled = true;
                            document.getElementById('13').disabled = true;
                            document.getElementById('12').disabled = true;
                            document.getElementById('11').disabled = true;
                            document.getElementById('10').disabled = true;
                            document.getElementById('9').disabled = true;
                            document.getElementById('8').disabled = true;

                            document.getElementById('4').disabled = true;
                            document.getElementById('3').disabled = true;
                            document.getElementById('2').disabled = true;
                            document.getElementById('1').disabled = false;
                                
                            document.getElementById('15').checked = false;
                            document.getElementById('14').checked = false;
                            document.getElementById('13').checked = false;
                            document.getElementById('12').checked = false;
                            document.getElementById('11').checked = false;
                            document.getElementById('10').checked = false;
                            document.getElementById('9').checked = false;
                            document.getElementById('8').checked = false;

                            document.getElementById('4').checked = false;
                            document.getElementById('3').checked = false;
                            document.getElementById('2').checked = false;
                            document.getElementById('1').checked = false;
                                
                            document.bill_form.arrearAmt.value = "0.00";
                            document.bill_form.Q1Amt.value = "0.00";
                            document.bill_form.Q2Amt.value = "0.00";
                            document.bill_form.Q3Amt.value = "0.00";
                            document.bill_form.Q4Amt.value = "0.00";
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                        }
                              
                    }break;
                           
                case 2: if(document.getElementById('6') != null)
                    {
                        // alert('sssss');
                        if ( document.getElementById('6').checked ) // when no arrears
                        {
                            document.getElementById('4').disabled = false;
                            document.getElementById('3').disabled = false;
                            document.getElementById('2').disabled = false;
                                
                                
                                
                            document.getElementById('4').checked = true;
                            document.getElementById('3').checked = true;
                            document.getElementById('2').checked = true;
                                
                                
                                
                            document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                            document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;
                                
                            qtrAmount = (document.bill_form.Q2AmtPristine.value) + (document.bill_form.Q3AmtPristine.value) + (document.bill_form.Q4AmtPristine.value);
                                
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                            document.bill_form.amount.value = Math.round((qtrAmount), 2);
                                
                                
                                
                                
                        }else
                        {
                            // document.getElementById('5').disabled = false;
                            document.getElementById('4').disabled = true;
                            document.getElementById('3').disabled = true;
                            document.getElementById('2').disabled = false;
                                
                                
                            // document.getElementById('5').checked = false;
                            document.getElementById('4').checked = false;
                            document.getElementById('3').checked = false;
                            document.getElementById('2').checked = false;
                                
                                
                            document.bill_form.Q2Amt.value = "0.00";
                            document.bill_form.Q3Amt.value = "0.00";
                            document.bill_form.Q4Amt.value = "0.00";
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                        }
                              
                    }break;
                           
                case 3: if(document.getElementById('6') != null)
                    {
                        if ( document.getElementById('6').checked ) // when no arrears
                        {
                            document.getElementById('4').disabled = false;
                            document.getElementById('3').disabled = false;
                                
                            document.getElementById('4').checked = true;
                            document.getElementById('3').checked = true;
                                
                            document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;
                                
                            qtrAmount = (document.bill_form.Q3AmtPristine.value) + (document.bill_form.Q4AmtPristine.value);
                                
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                            document.bill_form.amount.value = Math.round((qtrAmount), 2);
                                
                        }else
                        {
                                
                            document.getElementById('4').disabled = true;
                            document.getElementById('3').disabled = false;
                                
                            document.getElementById('4').checked = false;
                            document.getElementById('3').checked = false;
                                
                            document.bill_form.Q3Amt.value = "0.00";
                            document.bill_form.Q4Amt.value = "0.00";
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                        }
                              
                    }break;
                           
                case 4: if(document.getElementById('6') != null)
                    {
                        if ( document.getElementById('6').checked ) // when no arrears
                        {
                            document.getElementById('4').disabled = false;
                                
                            document.getElementById('4').checked = true;
                                
                            document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;
                                
                            qtrAmount = (document.bill_form.Q4AmtPristine.value);
                                
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                            document.bill_form.amount.value = Math.round((qtrAmount), 2);
                                
                        }else
                        {
                                
                            document.getElementById('4').disabled = false;
                                                            
                            document.getElementById('4').checked = false;
                                
                            document.bill_form.Q4Amt.value = "0.00";
                                
                            document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                            document.bill_form.quarterAmount.value = "0.00";
                            document.bill_form.amount.value = "0.00";
                        }
                              
                    }break;
                           
                             
            }
        }
    

function fnDisableQuarters()
            {
                // checkQrpe();
                // alert('abcd');
                
                var i,j;
                var n=4;
                                
                if(document.getElementById(1) == null && document.getElementById(2) != null)
                {
                    document.getElementById(3).disabled = true;
                    document.getElementById(4).disabled = true;
                    document.getElementById(8).disabled = true;
                                           
                    if(document.getElementById('2').checked || document.getElementById('2') == null)
                               
                        document.getElementById('3').disabled = false;
                               
                    if(document.getElementById('3').checked || document.getElementById('3') == null )
                                
                        document.getElementById('4').disabled = false;
        }
        if(document.getElementById(2) == null && document.getElementById(3) != null)
        {
            document.getElementById(4).disabled = true;
            if(document.getElementById('3').checked || document.getElementById('3') == null )
                document.getElementById('4').disabled = false;
        }
        if(document.getElementById(3) == null && document.getElementById(4) != null)
        {
            // alert('sdsds');
            document.getElementById(8).disabled = true;
            if(document.getElementById('4').checked || document.getElementById('4') == null )
                document.getElementById('8').disabled = false;
        }
        if(document.getElementById('5') == null)
        {
            document.getElementById('1').disabled = false;  // disable all 4 quarters if arreards are ther
            document.getElementById('2').disabled = true;
            document.getElementById('3').disabled = true;
            document.getElementById('4').disabled = true;

            document.getElementById('8').disabled = true;
            document.getElementById('9').disabled = true;
            document.getElementById('10').disabled = true;
            document.getElementById('11').disabled = true;
            document.getElementById('12').disabled = true;
            document.getElementById('13').disabled = true;
            document.getElementById('14').disabled = true;
            document.getElementById('15').disabled = true;


            if(document.getElementById('1').checked || document.getElementById('1') == null)
                document.getElementById('2').disabled = false;
            if(document.getElementById('2').checked || document.getElementById('2') == null)
                document.getElementById('3').disabled = false;
            if(document.getElementById('3').checked || document.getElementById('3') == null )
                document.getElementById('4').disabled = false;
            if(document.getElementById('4').checked || document.getElementById('4') == null )
                document.getElementById('8').disabled = false;
            if(document.getElementById('8').checked || document.getElementById('8') == null )
                document.getElementById('9').disabled = false;
            if(document.getElementById('9').checked || document.getElementById('9') == null )
                document.getElementById('10').disabled = false;
            if(document.getElementById('10').checked || document.getElementById('10') == null )
                document.getElementById('11').disabled = false;
            if(document.getElementById('11').checked || document.getElementById('11') == null )
                document.getElementById('12').disabled = false;
            if(document.getElementById('12').checked || document.getElementById('12') == null )
                document.getElementById('13').disabled = false;
            if(document.getElementById('13').checked || document.getElementById('13') == null )
                document.getElementById('14').disabled = false;
            if(document.getElementById('14').checked || document.getElementById('14') == null )
                document.getElementById('15').disabled = false;
        }
        // arrears are there and quarters in order
                
        if(document.getElementById('5')!=null)
        {
            // document.getElementById('1').disabled = true;  // disable all 4 quarters if arreards are ther
            document.getElementById('2').disabled = true;
            document.getElementById('3').disabled = true;
            document.getElementById('4').disabled = true;
            document.getElementById('8').disabled = true;

            document.getElementById('9').disabled = true;
            document.getElementById('10').disabled = true;
            document.getElementById('11').disabled = true;
            document.getElementById('12').disabled = true;
            document.getElementById('13').disabled = true;
            document.getElementById('14').disabled = true;
            document.getElementById('15').disabled = true;
        }
        if(document.getElementById('5').checked)
        {
            // alert('ss');
            document.getElementById('1').disabled = false;
            if(document.getElementById('1').checked)
                document.getElementById('2').disabled = false;
            if(document.getElementById('2').checked)
                document.getElementById('3').disabled = false;
            if(document.getElementById('3').checked)
                document.getElementById('4').disabled = false;

            if(document.getElementById('4').checked)
                document.getElementById('8').disabled = false;
            if(document.getElementById('8').checked)
                document.getElementById('9').disabled = false;
            if(document.getElementById('9').checked)
                document.getElementById('10').disabled = false;
            if(document.getElementById('10').checked)
                document.getElementById('11').disabled = false;
            if(document.getElementById('11').checked)
                document.getElementById('12').disabled = false;
            if(document.getElementById('12').checked)
                document.getElementById('13').disabled = false;
            if(document.getElementById('13').checked)
                document.getElementById('14').disabled = false;
            if(document.getElementById('14').checked)
                document.getElementById('15').disabled = false;
        }
    }



                
        function qtr1Clicked()
        {


            if(document.getElementById('1') != null)
            {
            if(document.getElementById('1').checked)
            {

                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);
                
                q1Amt = (document.bill_form.Q1AmtPristine.value);
                
                qtrAmt = Math.round((q1Amt), 2);
                
                var aPenalty = ((1/10)* arrAmt) ;
                       
                       //var aPenalty = ((1/10)* preArrAmt) ;
                       
                var roundedNumberPenalty =Math.round(Math.round(aPenalty,0),2);
                
                document.bill_form.setPenalty.value = roundedNumberPenalty;
                
                penaltyAmount = Math.round(Math.round((document.bill_form.setPenalty.value),0),2);

                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                
                document.bill_form.arrearAmount_201920.value = arrAmt_2019;
                document.bill_form.penaltyAmountRO__201920.value = roundedNumberPenalty_2019;

                document.bill_form.arrearAmount.value = arrAmt;
                document.bill_form.penaltyAmountRO.value = penaltyAmount;

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;

                if(document.getElementById('2') != null){
                    document.getElementById('2').disabled = false;
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = '0.00';
                    document.bill_form.Q3Amt.value = '0.00';
                    document.bill_form.Q4Amt.value = '0.00';

                } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = '0.00';
                    document.bill_form.Q3Amt.value = '0.00';
                    document.bill_form.Q4Amt.value = '0.00';
                    }

                    document.getElementById('5').checked =true;
                    document.getElementById('7').checked =true;
            }
            else
            {
              //  alert("qtr 1 clicked null");

                // document.bill_form.arrearAmount.value = "0.00";
                document.bill_form.quarterAmount.value = "0.00";
                document.bill_form.amount.value = "0.00";
                document.bill_form.Q1Amt.value = "0.00";
                document.bill_form.Q2Amt.value = "0.00";
                document.bill_form.Q3Amt.value = "0.00";
                document.bill_form.Q4Amt.value = "0.00";

                document.getElementById('2').checked = false;
                document.getElementById('3').checked = false;
                document.getElementById('4').checked = false;
                // document.getElementById('5').checked = false;
                document.getElementById('6').checked = false;

                // document.getElementById('1').disabled = true;
                document.getElementById('2').disabled = true;
                document.getElementById('3').disabled = true;
                document.getElementById('4').disabled = true;
                // document.bill_form.penaltyAmountRO.value = "0.00" ;
            // document.getElementById('penalty').innerHTML = "0.00";
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt = parseFloat(arrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = '0.00';
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    function qtr2Clicked()
    {


        if(document.getElementById('2') != null)
        {
            if(document.getElementById('2').checked)
            {
                

                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                console.log(q2Amt);
                penaltyAmount = Math.round(Math.round((document.bill_form.setPenalty.value),0),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt);
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;

                if(document.getElementById('3') != null)
                    {
                    document.getElementById('3').disabled = false;
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = '0.00';
                    document.bill_form.Q4Amt.value = '0.00';
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = '0.00';
                    document.bill_form.Q4Amt.value = '0.00'; 
                    }
                
            }
            else
            {
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                document.bill_form.quarterAmount.value = qtr1Amt;
                // totAmt = parseFloat(qtr1Amt)+ parseFloat(penalty) + parseFloat(arrearAmt);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.amount.value =  totAmt1 ;
                document.bill_form.Q2Amt.value = "0.00";
                document.bill_form.Q3Amt.value = "0.00";
                document.bill_form.Q4Amt.value = "0.00";

                document.getElementById('3').checked = false;
                document.getElementById('4').checked = false;
                document.getElementById('6').checked = false;
                document.getElementById('3').disabled = true;
                document.getElementById('4').disabled = true;

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt = parseFloat(qtr1Amt)+ parseFloat(penalty) + parseFloat(arrearAmt)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtr1Amt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }
                            
                            
                            
    function qtr3Clicked()
    {


        if(document.getElementById('3') != null)
        {
            if(document.getElementById('3').checked)
            {
                
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt);
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                if(document.getElementById('4')!=null)
                    {
                    document.getElementById('4').disabled = false;
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = '0.00';   
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = '0.00';    
                        
                    }

            }
            else
            {
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = parseFloat(qtr1Amt) + parseFloat(qtr2Amt);
                // totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = math.round(qtrAmt, 2);
                // document.bill_form.amount.value = totAmt1;
                document.bill_form.Q3Amt.value = "0.00";
                document.bill_form.Q4Amt.value = "0.00";

                document.getElementById('4').checked = false;
                document.getElementById('6').checked = false;

                document.getElementById('4').disabled = true;

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }
           
        
                            
    function qtr4Clicked()
    {   

        if(document.getElementById('4') != null)
        {
            if(document.getElementById('4').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);

                // alert(q4Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt);
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;

                if(document.getElementById('8')!=null)
                    {
                    document.getElementById('8').disabled = false;
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = '0.00';   
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = '0.00';    
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt),2);
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('6').checked = false;

                document.getElementById('8').checked = false;

                document.getElementById('8').disabled = true;
                document.bill_form.Q4Amt.value = "0.00";

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    function qtr5Clicked()
    {   

        if(document.getElementById('8') != null)
        {
            if(document.getElementById('8').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt)+ parseFloat(q5Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; //this

                if(document.getElementById('9')!=null)
                    {
                    document.getElementById('9').disabled = false;
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;   //this
                    document.bill_form.Q6Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    //this
                    document.bill_form.Q6Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt),2); //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('8').checked = false;   //this

                document.getElementById('9').checked = false;   //this

                document.getElementById('9').disabled = true;   //this
                document.bill_form.Q5Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    function qtr6Clicked()
    {   

        if(document.getElementById('9') != null)
        {
            if(document.getElementById('9').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this

                if(document.getElementById('10')!=null) //this
                    {
                    document.getElementById('10').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt)+ parseFloat(qtr5Amt),2); //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('9').checked = false;   //this

                document.getElementById('10').checked = false;   //this

                document.getElementById('10').disabled = true;   //this
                document.bill_form.Q6Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    function qtr7Clicked()
    {   

        if(document.getElementById('10') != null)
        {
            if(document.getElementById('10').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this

                if(document.getElementById('11')!=null) //this
                    {
                    document.getElementById('11').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('10').checked = false;   //this

                document.getElementById('11').checked = false;   //this

                document.getElementById('11').disabled = true;   //this
                document.bill_form.Q7Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    function qtr8Clicked()
    {   

        if(document.getElementById('11') != null)
        {
            if(document.getElementById('11').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this
                q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this
                document.bill_form.Q8Amt.value = q8Amt; //this

                if(document.getElementById('12')!=null) //this
                    {
                    document.getElementById('12').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = q8Amt;   //this
                    document.bill_form.Q9Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = q8Amt;    //this
                    document.bill_form.Q9Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this
                qtr7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt) + parseFloat(qtr7Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('11').checked = false;   //this

                document.getElementById('12').checked = false;   //this

                document.getElementById('12').disabled = true;   //this
                document.bill_form.Q8Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    
    function qtr9Clicked()
    {   

        if(document.getElementById('12') != null)
        {
            if(document.getElementById('12').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this
                q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);  // this
                q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this
                document.bill_form.Q8Amt.value = q8Amt; //this
                document.bill_form.Q9Amt.value = q9Amt; //this

                if(document.getElementById('13')!=null) //this
                    {
                    document.getElementById('13').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = q8Amt;   //this
                    document.bill_form.Q9Amt.value = q9Amt;   //this
                    document.bill_form.Q10Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = q8Amt;    //this
                    document.bill_form.Q9Amt.value = q9Amt;    //this
                    document.bill_form.Q10Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this
                qtr7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); //this
                qtr8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt) + parseFloat(qtr7Amt) + parseFloat(qtr8Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('12').checked = false;   //this

                document.getElementById('13').checked = false;   //this

                document.getElementById('13').disabled = true;   //this
                document.bill_form.Q9Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

    

    function qtr10Clicked()
    {   

        if(document.getElementById('13') != null)
        {
            if(document.getElementById('13').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this
                q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);  // this
                q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2);  // this
                q10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt) + parseFloat(q10Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this
                document.bill_form.Q8Amt.value = q8Amt; //this
                document.bill_form.Q9Amt.value = q9Amt; //this
                document.bill_form.Q10Amt.value = q10Amt; //this

                if(document.getElementById('14')!=null) //this
                    {
                    document.getElementById('14').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = q8Amt;   //this
                    document.bill_form.Q9Amt.value = q9Amt;   //this
                    document.bill_form.Q10Amt.value = q10Amt;   //this
                    document.bill_form.Q11Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = q8Amt;    //this
                    document.bill_form.Q9Amt.value = q9Amt;    //this
                    document.bill_form.Q10Amt.value = q10Amt;    //this
                    document.bill_form.Q11Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this
                qtr7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); //this
                qtr8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2); //this
                qtr9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt) + parseFloat(qtr7Amt) + parseFloat(qtr8Amt) + parseFloat(qtr9Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('13').checked = false;   //this

                document.getElementById('14').checked = false;   //this

                document.getElementById('14').disabled = true;   //this
                document.bill_form.Q10Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }

   
    function qtr11Clicked()
    {   

        if(document.getElementById('14') != null)
        {
            if(document.getElementById('14').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this
                q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);  // this
                q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2);  // this
                q10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2);  // this
                q11Amt = Math.round((document.bill_form.Q11AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt) + parseFloat(q10Amt) + parseFloat(q11Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this
                document.bill_form.Q8Amt.value = q8Amt; //this
                document.bill_form.Q9Amt.value = q9Amt; //this
                document.bill_form.Q10Amt.value = q10Amt; //this
                document.bill_form.Q11Amt.value = q11Amt; //this

                if(document.getElementById('15')!=null) //this
                    {
                    document.getElementById('15').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = q8Amt;   //this
                    document.bill_form.Q9Amt.value = q9Amt;   //this
                    document.bill_form.Q10Amt.value = q10Amt;   //this
                    document.bill_form.Q11Amt.value = q11Amt;   //this
                    document.bill_form.Q12Amt.value = '0.00';   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = q8Amt;    //this
                    document.bill_form.Q9Amt.value = q9Amt;    //this
                    document.bill_form.Q10Amt.value = q10Amt;    //this
                    document.bill_form.Q11Amt.value = q11Amt;    //this
                    document.bill_form.Q12Amt.value = '0.00';    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this
                qtr7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); //this
                qtr8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2); //this
                qtr9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2); //this
                qtr10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt) + parseFloat(qtr7Amt) + parseFloat(qtr8Amt) + parseFloat(qtr9Amt) + parseFloat(qtr10Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                document.getElementById('14').checked = false;   //this

                document.getElementById('15').checked = false;   //this

                document.getElementById('15').disabled = true;   //this
                document.bill_form.Q11Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }
 

    function qtr12Clicked()
    {   

        if(document.getElementById('15') != null)
        {
            if(document.getElementById('15').checked)
            {
              
                
                arrAmt = Math.round((document.bill_form.arrearAmt.value),2);
                q1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                q2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                q3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                q4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2);
                q5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2);  
                q6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2);  // this
                q7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2);  // this
                q8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2);  // this
                q9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2);  // this
                q10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2);  // this
                q11Amt = Math.round((document.bill_form.Q11AmtPristine.value),2);  // this
                q12Amt = Math.round((document.bill_form.Q12AmtPristine.value),2);  // this

                // alert(q5Amt);

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                penaltyAmount = Math.round((document.bill_form.setPenalty.value),2);
               // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

                qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt) + parseFloat(q5Amt) + parseFloat(q6Amt) + parseFloat(q7Amt) + parseFloat(q8Amt) + parseFloat(q9Amt) + parseFloat(q10Amt) + parseFloat(q11Amt) + parseFloat(q12Amt); //this
                qtrAmt = Math.round((qtrAmt),2);
                totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
                        
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = q4Amt;
                document.bill_form.Q5Amt.value = q5Amt; 
                document.bill_form.Q6Amt.value = q6Amt; //this
                document.bill_form.Q7Amt.value = q7Amt; //this
                document.bill_form.Q8Amt.value = q8Amt; //this
                document.bill_form.Q9Amt.value = q9Amt; //this
                document.bill_form.Q10Amt.value = q10Amt; //this
                document.bill_form.Q11Amt.value = q11Amt; //this
                document.bill_form.Q12Amt.value = q12Amt; //this

                if(document.getElementById('16')!=null) //this
                    {
                    document.getElementById('16').disabled = false; //this
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;   
                    document.bill_form.Q5Amt.value = q5Amt;  
                    document.bill_form.Q6Amt.value = q6Amt;   //this
                    document.bill_form.Q7Amt.value = q7Amt;   //this
                    document.bill_form.Q8Amt.value = q8Amt;   //this
                    document.bill_form.Q9Amt.value = q9Amt;   //this
                    document.bill_form.Q10Amt.value = q10Amt;   //this
                    document.bill_form.Q11Amt.value = q11Amt;   //this
                    document.bill_form.Q12Amt.value = q12Amt;   //this
                    } else {
                    document.bill_form.arrearAmt.value = arrAmt;
                    document.bill_form.Q1Amt.value = q1Amt;
                    document.bill_form.Q2Amt.value = q2Amt;
                    document.bill_form.Q3Amt.value = q3Amt;
                    document.bill_form.Q4Amt.value = q4Amt;    
                    document.bill_form.Q5Amt.value = q5Amt;    
                    document.bill_form.Q6Amt.value = q6Amt;    //this
                    document.bill_form.Q7Amt.value = q7Amt;    //this
                    document.bill_form.Q8Amt.value = q8Amt;    //this
                    document.bill_form.Q9Amt.value = q9Amt;    //this
                    document.bill_form.Q10Amt.value = q10Amt;    //this
                    document.bill_form.Q11Amt.value = q11Amt;    //this
                    document.bill_form.Q12Amt.value = q12Amt;    //this
                        
                    }
            }
            else
            {
               // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
                penalty = Math.round((document.bill_form.setPenalty.value),2);
                qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value),2);
                qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value),2);
                qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value),2);
                qtr4Amt = Math.round((document.bill_form.Q4AmtPristine.value),2); 
                qtr5Amt = Math.round((document.bill_form.Q5AmtPristine.value),2); //this
                qtr6Amt = Math.round((document.bill_form.Q6AmtPristine.value),2); //this
                qtr7Amt = Math.round((document.bill_form.Q7AmtPristine.value),2); //this
                qtr8Amt = Math.round((document.bill_form.Q8AmtPristine.value),2); //this
                qtr9Amt = Math.round((document.bill_form.Q9AmtPristine.value),2); //this
                qtr10Amt = Math.round((document.bill_form.Q10AmtPristine.value),2); //this
                qtr11Amt = Math.round((document.bill_form.Q11AmtPristine.value),2); //this

                arrearAmt =Math.round((document.bill_form.arrearAmount.value),2);
                qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt)+ parseFloat(qtr4Amt) + parseFloat(qtr5Amt) + parseFloat(qtr6Amt) + parseFloat(qtr7Amt) + parseFloat(qtr8Amt) + parseFloat(qtr9Amt) + parseFloat(qtr10Amt) + parseFloat(qtr11Amt),2) ; //this
                // totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
                // totAmt1 = Math.round((totAmt),2);
                // document.bill_form.quarterAmount.value = qtrAmt;
                // document.bill_form.amount.value = totAmt1 ;
                // document.getElementById('15').checked = false;   //this

                // document.getElementById('16').checked = false;   //this

                // document.getElementById('16').disabled = true;   //this
                document.bill_form.Q12Amt.value = "0.00";    //this

                arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);

                var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);

                totAmt =parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                totAmt1 = Math.round((totAmt),2);
                

                document.bill_form.quarterAmount.value = qtrAmt;
                document.bill_form.amount.value = totAmt1;
            }
        }
    }
 

    




    function ArrearsClicked()
                   {
                       if(document.getElementById(5) != null)
                       {
                           if(document.getElementById('5').checked)
                           {
                            //    alert('sds');
                               arrAmt = Math.round((document.bill_form.arrearAmtPristine.value),2);
                               arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);
                            //    arrearPaidDate = document.bill_form.arrearPaidDate.value ;
                            totAmt = arrAmt;
                            
                            // var preArrAmt = Math.round((document.bill_form.preArrearAmt.value),2);
                            
                            
                            
                            var newDate1 = new Date(2016, 05, 12);
                            var newDate2 = new Date(2016, 05, 15);
                            var currentDate = new Date();
                            
                            
                            
                            if(newDate1<=currentDate && newDate2>=currentDate )
                            {
                                // alert('dfsdf');
                                document.getElementById('1').checked = false;
                                document.getElementById('1').disabled = true;
                                document.getElementById('2').disabled = true;
                                document.getElementById('1').value="N";
                                qtrAmt=0.00;
                            }
                            else
                            {
                               document.getElementById('1').value="Y";
                                //    document.getElementById('1').checked = true;

                                   if(arrAmt_2019 > 0)
                                   {
                                        document.getElementById('7').checked = true;
                                   }
                                   
                               document.getElementById('1').disabled = true;
                            //    document.getElementById('2').disabled = false;
                            //    q1Amt = eval(document.bill_form.Q1AmtPristine.value);
                               q1Amt = 0.00;
                               document.bill_form.Q1Amt.value = q1Amt;
                               qtrAmt = Math.round((q1Amt), 2);
                               }
    
                           
                           //var strshortened = arrearPaidDate.slice(0,4);
                                   
    
    
                       var aPenalty = ((1/10)* arrAmt) ;
                       
                       //var aPenalty = ((1/10)* preArrAmt) ;
                       
                       var roundedNumberPenalty =Math.round(Math.round(aPenalty,0),2);
                       
                       document.bill_form.setPenalty.value = roundedNumberPenalty;
                       var getPenaltyValue = Math.round((document.bill_form.setPenalty.value),2);
                       
                       var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                       
                       var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);
                       
                       document.bill_form.arrearAmount_201920.value = arrAmt_2019;
                       document.bill_form.penaltyAmountRO__201920.value = roundedNumberPenalty_2019 ;
                       
                       totalAmount  = parseFloat(totAmt) + parseFloat(getPenaltyValue) +parseFloat(qtrAmt)+parseFloat(arrAmt_2019)+parseFloat(roundedNumberPenalty_2019);
                        
                       totAmt1 = Math.round((totalAmount),2);
                     
    
                       document.bill_form.penaltyAmountRO.value = roundedNumberPenalty ;
                    //    alert(roundedNumberPenalty);
                       document.getElementById('penalty').innerHTML = roundedNumberPenalty;
    
        
    
    
    
    
                           document.bill_form.arrearAmount.value = arrAmt;    // assign to botm table
                           document.bill_form.quarterAmount.value = qtrAmt;
                           document.bill_form.amount.value = totAmt1;
                          // document.bill_form.amount.value = totAmt;
    
                           if(document.getElementById('1').value== "Y"){
                               document.getElementById('1').disabled = false;
    //                          document.getElementById('1').checked = true;
                            //    document.getElementById('2').disabled = false;
                               //
                               document.bill_form.arrearAmt.value = arrAmt;
                               document.bill_form.Q1Amt.value = q1Amt;
                               //document.bill_form.Q1Amt.value = '0.00';
                               document.bill_form.Q2Amt.value = '0.00';
                               document.bill_form.Q3Amt.value = '0.00';
                               document.bill_form.Q4Amt.value = '0.00'; //q5-12
                               document.bill_form.Q5Amt.value = '0.00'; //q5-12
                               document.bill_form.Q6Amt.value = '0.00'; //q5-12
                               document.bill_form.Q7Amt.value = '0.00'; //q5-12
                               document.bill_form.Q8Amt.value = '0.00'; //q5-12
                               document.bill_form.Q9Amt.value = '0.00'; //q5-12
                               document.bill_form.Q10Amt.value = '0.00'; //q5-12
                               document.bill_form.Q11Amt.value = '0.00'; //q5-12
                               document.bill_form.Q12Amt.value = '0.00'; //q5-12
    
                           } else{
                               document.bill_form.arrearAmt.value = arrAmt;
                               document.bill_form.Q1Amt.value = '0.00';
                               document.bill_form.Q2Amt.value = '0.00';
                               document.bill_form.Q3Amt.value = '0.00';
                               document.bill_form.Q4Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q5Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q6Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q7Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q8Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q9Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q10Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q11Amt.value = '0.00';  //q5-q12
                               document.bill_form.Q12Amt.value = '0.00';  //q5-q12
                           }
    
                       }
                       else
                       {
                        // alert('hgh')
;                           document.bill_form.arrearAmount.value = "0.00";    // assign to botm table
                           document.bill_form.quarterAmount.value = "0.00";
                           document.bill_form.amount.value = "0.00";

                           document.bill_form.arrearAmount_201920.value = "0.00";
                           document.bill_form.penaltyAmountRO__201920.value = "0.00" ;
    
                           document.bill_form.arrearAmt.value = "0.00";
                           document.bill_form.Q1Amt.value = "0.00";
                           document.bill_form.Q2Amt.value = "0.00";
                           document.bill_form.Q3Amt.value = "0.00";
                           document.bill_form.Q4Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q5Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q6Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q7Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q8Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q9Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q10Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q11Amt.value = "0.00";  // quarter 5-12
                           document.bill_form.Q12Amt.value = "0.00";  // quarter 5-12
    
                           document.getElementById('1').checked = false;
                           document.getElementById('2').checked = false;
                           document.getElementById('3').checked = false;
                           document.getElementById('4').checked = false;
                           document.getElementById('5').checked = false;
                           document.getElementById('6').checked = false;
                        //    document.getElementById('7').checked = false;   // 8-15

                           document.getElementById('8').checked = false;   // 8-15
                           document.getElementById('9').checked = false;   // 8-15
                           document.getElementById('10').checked = false;   // 8-15
                           document.getElementById('11').checked = false;   // 8-15
                           document.getElementById('12').checked = false;   // 8-15
                           document.getElementById('13').checked = false;   // 8-15
                           document.getElementById('14').checked = false;   // 8-15
                           document.getElementById('15').checked = false;   // 8-15
    
                           document.getElementById('1').disabled = false;
                           document.getElementById('2').disabled = true;
                           document.getElementById('3').disabled = true;
                           document.getElementById('4').disabled = true; //8-15

                           document.getElementById('8').disabled = true; //8-15
                           document.getElementById('9').disabled = true; //8-15
                           document.getElementById('10').disabled = true; //8-15
                           document.getElementById('11').disabled = true; //8-15
                           document.getElementById('12').disabled = true; //8-15
                           document.getElementById('13').disabled = true; //8-15
                           document.getElementById('14').disabled = true; //8-15
                           document.getElementById('15').disabled = true; //8-15
    //                        document.getElementById('5').disabled = true;
                           document.bill_form.penaltyAmountRO.value = "0.00" ;
                           document.getElementById('penalty').innerHTML = "0.00";
                           
    
                       }
    
                   }
               }  


    function Arrears201920Clicked()
                   {
                       if(document.getElementById(7) != null)
                       {
                           if(document.getElementById('7').checked)
                           {
                            //    alert('sds');
                               arrAmt_2019 = Math.round((document.bill_form.arrearAmtPristine_2019.value),2);
                            //    arrAmt = Math.round((document.bill_form.arrearAmtPristine.value),2);
                            //    arrearPaidDate = document.bill_form.arrearPaidDate.value ;
                            
                            var penaltyAmount_2019 = ((1/10)* arrAmt_2019) ;
                            
                            var roundedNumberPenalty_2019 =Math.round(Math.round(penaltyAmount_2019,0),2);
                            
                            document.bill_form.arrearAmount_201920.value = arrAmt_2019;
                            document.bill_form.penaltyAmountRO__201920.value = roundedNumberPenalty_2019 ;
                            
                            totAmt = arrAmt_2019+roundedNumberPenalty_2019;
    
                        //    document.bill_form.arrearAmount.value = arrAm
                           document.bill_form.amount.value = totAmt;
                           
                           document.bill_form.arrearAmt.value = "0.00";
                           document.bill_form.Q1Amt.value = "0.00";
                           document.bill_form.Q2Amt.value = "0.00";
                           document.bill_form.Q3Amt.value = "0.00";
                           document.bill_form.Q4Amt.value = "0.00";
    
                       }
                       else
                       {
                           document.bill_form.amount.value = "0.00";
                           document.bill_form.arrearAmount_201920.value = "0.00";
                           

                           document.bill_form.penaltyAmountRO__201920.value = "0.00" ;

                           document.getElementById('1').checked = false;
                           document.getElementById('2').checked = false;
                           document.getElementById('3').checked = false;
                           document.getElementById('4').checked = false;
                           document.getElementById('5').checked = false;

                           document.getElementById('1').disabled = false;
                           document.getElementById('2').disabled = true;
                           document.getElementById('3').disabled = true;
                           document.getElementById('4').disabled = true;

                           document.bill_form.arrearAmount.value = "0.00";
                           document.bill_form.quarterAmount.value = "0.00";
                           document.bill_form.penaltyAmountRO.value = "0.00";
    
                       }
    
                   }
               }  
</script>



              
<?php include 'footer.php' ?>
