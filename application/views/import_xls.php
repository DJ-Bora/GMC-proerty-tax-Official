<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Import Product</h4></div>
                    <form action="<?php echo base_url('Import_Xls_Controller/importProductXls');?>" method="post" enctype="multipart/form-data">
                        <div class="form-group-inner">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label for="prod_xls_file" class="login2 pull-right pull-right-pro">File:</label>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-9 col-xs-12">
                                    <input type="file" class="form-control" name="prod_xls_file" id="prod_xls_file" required value="<?php echo set_value('prod_xls_file'); ?>" />
                                    <span style="color:red;"><?php echo form_error('prod_xls_file'); ?></span>
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <button class="btn btn-primary" type="submit">Submit</button>
                                </div>
                            </div>                                                       
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php' ?>