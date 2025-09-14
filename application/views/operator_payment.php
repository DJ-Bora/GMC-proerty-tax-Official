<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Operator Bill Payment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Operator Bill Payment</li>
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
          <h3 class="card-title">Bill Details</h3>
        </div>
        <div class="card-body card-block">
            <form name="payBillsDefault" method="post" action="<?php echo base_url('OperatorPaymentController/GetBillDetailsForOnlinePayment'); ?>">
                <input type="hidden" name="bill_no"  class="form-control" onchange="isSpecialCharacter(this)" maxlength="15" >
                <input type="hidden" name="typeapp">
                <input type="hidden" name="type">
                <div class="col-md-4" style="padding-top: 10px; padding-bottom: 20px;">
                    <div class="form-group">
                        <label>Holding Number :</label>
                        <input type="text" class="form-control"	name="holdingNo">
                    </div>
                </div>
                    <div class="col-lg-12 MT20"style="padding-left: 29px;">
                        <input type="button" value="&nbsp;Go &nbsp;"  onclick="fnGoToResultPage()" class="btn btn-primary" >
                        <input type="button" value="Cancel" onclick="" class="btn btn-default">        
                    </div>
            </form>
        </div>
      </div>
    </div>
</div>
</section>
<script type="text/javascript">

        function fnValidate()
        {
            if((document.payBillsDefault.bill_no.value == '')&& (document.payBillsDefault.holdingNo.value==""))
            {
                alert("Please enter the Bill Number or Holding Number");
                document.payBillsDefault.bill_no.focus();
                return false;
            }
            return true;
        }

        function fnGoToResultPage()
        {


            if( fnValidate())
            {
                var type='';
             if(!(document.payBillsDefault.bill_no.value=="")){
                document.payBillsDefault.typeapp.value="billno";
             }
            if(!(document.payBillsDefault.holdingNo.value=="")){
                document.payBillsDefault.typeapp.value="holding";
                 
             }
                var v=document.payBillsDefault.bill_no.value;
                var finYear='';
                if(v.charAt(0) == 'A')
                {
                    finYear=v.substring(1,7);
                }
                else
                {
                    finYear=v.substring(0,6);
                }
                if(finYear == '200809')
                {
                    document.payBillsDefault.action="/OperatorPaymentController/GetBillDetailsForOnlinePayment?type=pay";
                    document.payBillsDefault.submit();
                }
               if(finYear=='201819'){
                    alert("Please pay for the year 201718.")
                }
                else
                {
                    fnGetBillDetails();
                }
            }
            else
                return false;
        }
        function fnGetBillDetails()
        {

            document.payBillsDefault.type.value="pay";

      
           // document.payBillsDefault.action="ptax/QuickPayController/GetBillDetailsForOnlinePayment?type=pay";
            document.payBillsDefault.submit();
        }
</script>
<?php include 'includes/footer.php' ?>
