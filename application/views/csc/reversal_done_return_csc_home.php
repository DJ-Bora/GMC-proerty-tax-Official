
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill</h4></div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <h3 class="text-success">
                                        <b><?=$msg?></b>
                                    </h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <a href="<?=base_url('Csc');?>"><input type="button" value="Back to csc home" class="btn btn-primary"></a>  
                                </div>
                            </div>
                            
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
