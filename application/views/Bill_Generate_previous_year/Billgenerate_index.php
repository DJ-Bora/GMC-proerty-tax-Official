
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Bill History</h4></div>
					<form name="fetchBillHistory" method="post" action="<?php echo base_url('BillGenerate_previous_year_Controller/fetchBillHistory'); ?>">

                        <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
                            <div class="form-group">
                                <label>Assessment Key :</label>
                                <!-- <input type="text" class="form-control"	name="assmnt_key" value="55-88-10000150"> -->
                                <input type="text" class="form-control"	name="assmnt_key" value="">
                            </div>
						</div>
                        <div class="col-lg-12 MT20"style="padding-left: 29px;">
                            <input type="button" value="&nbsp;Go &nbsp;"  onclick="fnGoToResultPage()" class="btn text-white" style="background-color: #2a75bb;">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include viewPath('footer'); ?>
<script type="text/javascript">

        function fnValidate()
        {
            if(document.fetchBillHistory.assmnt_key.value == '')
            {
                alert("Please enter the Assessment Key!");
                document.fetchBillHistory.assmnt_key.focus();
                return false;
            }
            return true;
        }

        function fnGoToResultPage()
        {
            if( fnValidate()){
                document.fetchBillHistory.submit();
            }
        }
</script>
