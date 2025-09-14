
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Online Bill Payment</h4></div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('QuickPay_Monthly_Controller/GetBillDetailsForOnlinePayment'); ?>">
                        <input type="hidden" name="bill_no"  class="form-control" onchange="isSpecialCharacter(this)" maxlength="15" >
                        <input type="hidden" name="typeapp">
                        <input type="hidden" name="type">
                        <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
								<div class="form-group">
                                    <label>Holding Number :</label>
                                    <input type="text" class="form-control"	name="holdingNo">
								</div>
						</div>
                        <div class="col-lg-12 MT20"style="padding-left: 29px;">
                            <input type="button" value="&nbsp;Go &nbsp;"  onclick="fnGoToResultPage()" class="btn green" style="background-color: #2a75bb;">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>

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
                    document.payBillsDefault.action="/QuickPay_Monthly_Controller/GetBillDetailsForOnlinePayment?type=pay";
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
