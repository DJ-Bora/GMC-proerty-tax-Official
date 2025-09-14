<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title></title>
    <style type="text/css">
      
      
    </style>
  </head>
  <body>
  <table border="1" cellpadding="5" cellspacing="0" align="center">
    <tr>
      <td colspan="4" style="text-align: center;">
      <img width="82" height="90" src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.jpg" />
    </td>
    </tr>
    <tr>
      <td colspan="4" style="text-align: center;"><b>Selfassessment Acknowledgement for Property Tax: <?=wordwrap($Year , 4 , '-' ,true)?></b></td>
    </tr>
    <tr>
        <td colspan="2">Owner Name :</td>
        <td colspan="2"><?=ucwords($OwnerName)?></td>
    </tr>
    <tr>
        <td colspan="2">Father's/ Husband's/ Guardian Name :</td>
        <td colspan="2"><?=ucwords($FatherName)?></td>
    </tr>
    <tr>
        <td colspan="2">Assessment Id :</td>
        <td colspan="2"><?=$AssessmentKey?></td>
    </tr>
    <tr>
        <td colspan="2">Yearly Tax :</td>
        <td colspan="2"><?=$total_yrtax?></td>
    </tr>
    <tr>
        <td colspan="2">FinancialYear :</td>
        <td colspan="2"><?=$Year?></td>
    </tr>
    <?php if($stamp_duty_duration != 0)
    {
    ?>
   <tr>
        <td colspan="2">PRN</td>
        <td colspan="2"><?=$PRN?></td>
    </tr>
   <tr>
        <td colspan="2">Status</td>
        <td colspan="2"><?=$Status?></td>
    </tr>
   <tr>
        <td colspan="2">BillAmount</td>
        <td colspan="2"><?=$BillAmount?></td>
    </tr>
    <?php
    }
    ?>

</table>
  <p style="text-align: center;">Note : Generation of holding number is not a proof of property ownership</p>
  </body>
</html>