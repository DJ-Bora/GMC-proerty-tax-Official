<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title></title>
    <style type="text/css">
      
      
    </style>
  </head>
  <body>
  <table border="1" cellpadding="6" cellspacing="0" align="center">
    <tr>
      <td colspan="4" style="text-align: center;">
      <img width="82" height="90" src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.jpg" />
    </td>
    </tr>
    <tr>
      <td colspan="4" style="text-align: center;"><b>Payment Receipt / Acknowledgement for Property Tax Bill of the Financial Year: <?=wordwrap($Year , 4 , '-' ,true)?></b></td>
    </tr>
    <tr>
        <td colspan="2">Owner Name:</td>
        <td colspan="2"><?=$OwnerName?></td>
    </tr>
    <tr>
        <td colspan="2">Holding No:</td>
        <td colspan="2"><?=$HoldingNo?></td>
    </tr>
    <tr>
        <td colspan="2">Assessment Key:</td>
        <td colspan="2"><?=$AssessmentKey?></td>
    </tr>
    <?php
                                if($Quarter == 7)
                                {
                                    ?>
                                    <tr>
                                    <td colspan="2">Arrear Amount Upto 2019-20:</td>
                                    <td colspan="2">
                                        <?=$arrearamount_201920?>
                                    </td>
                                    <tr>
                                    <td colspan="2">Arrear Penalty Upto 2019-20:</td>
                                    <td colspan="2"><?=$penaltyamount_201920?></td>
                                </tr>
                                <?php
                                }
                                else{
                                    ?>
                                    <tr>
                                    <td colspan="2">Arrear Amount Due :</td>
                                    <td colspan="2">
                                        <?=$arrearamount?><br>
                                        <?php 

                                        if($discount_amount>0){
                                          echo $discount_amount." OFF ".$coupon_scheme;
                                        }

                                        ?>
                                        

                                    </td>
                                </tr>
                                
                                <tr>
                                    <td colspan="2">Arrear Penalty Amount Due:</td>
                                    <td colspan="2"><?=$penaltyamount?></td>
                                </tr>
                                    <?php
                                }
                                ?>
    <tr>
        <td colspan="2">Total Amount Paid :</td>
        <td colspan="2"><?=$BillAmount?></td>
    </tr>
    <tr>
        <td colspan="2">PaymentMode :</td>
        <td colspan="2"><?=$PaymentMode?></td>
    </tr>
    <tr>
        <td colspan="2">Date of Payment:</td>
        <td colspan="2"><?=$dateofpayment?></td>
    </tr>
    <!-- <tr>
        <td colspan="2">Manual Receipt No. :</td>
        <td colspan="2"><?=$receipt_no?></td>
    </tr> -->
    <tr>
        <td colspan="2">Paid upto :</td>
        <td colspan="2">
        <?php
            if($Quarter == 7)
            {
                echo "Paid Arrear Upto 2019-20";
            }
            else if($Quarter ==6)
            {
                echo "Paid Arrear Upto Last Year";
            }
            else
            {
                echo "Q".$Quarter;
            }
            ?>
      </td>
    </tr>


 
</table>
<p style="text-align: center;">Note : Generation of holding number is not a proof of property ownership</p>
  </body>
</html>
