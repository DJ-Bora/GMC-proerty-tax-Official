<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!-- 
<?php var_dump($this->session->logged); ?>
 -->
<?php if($this->session->logged['role'] == 5){?>
<ul class="nav nav-pills nav-sidebar flex-column nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
  <li class="nav-item">
    <a href="<?php echo url('AssessementController') ?>" class="nav-link <?php echo ($page->menu=='AssessementController')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Assessment
      </p>
    </a>
  </li>
  


 <!-- <li class="nav-item">
    <a href="<?php echo url('Selfassesment/selfAssesmentList') ?>" class="nav-link <?php echo ($page->menu=='Selfassesment')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Self assessements <br>Application
      </p>
    </a>
  </li> --> 

<!--   <li class="nav-item">
    <a href="<?php echo url('LrAssesment') ?>" class="nav-link">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Land Revenue <br> assessements 
      </p>
    </a>
  </li>  --> 
  <li class="nav-item">
    <a href="<?php echo url('OperatorPaymentController') ?>" class="nav-link <?php echo ($page->menu=='OperatorPaymentController')?'active':'' ?>">
      <i class="nav-icon fas fa-money-check"></i>
      <p>
        Operator Bill Payment
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Search_Holding_no/operator_Search_by_name') ?>" class="nav-link <?php echo ($page->menu=='Search_Holding_no/operator_Search_by_name')?'active':'' ?>">
      <i class="nav-icon fas fa-money-check"></i>
      <p>
       Search Holding No By <br> Name
      </p>
    </a>
  </li>

</ul>


<?php } ?>

<?php if($this->session->logged['role'] == 8){?>

<ul class="nav nav-pills nav-sidebar flex-column nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
  <li class="nav-item">
    <a href="<?php echo url('Selfassesment/selfAssesmentList') ?>" class="nav-link <?php echo ($page->menu=='Selfassesment')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Self Assessment<br>Applications
      </p>
    </a>
  </li>

  <li class="nav-item">
    <a href="<?php echo url('OperatorQuerryList') ?>" class="nav-link <?php echo ($page->menu=='OperatorQuerryList')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Self Assessment<br>Querry Raised List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Operator_old_holding_list_Controller') ?>" class="nav-link <?php echo ($page->menu=='Operator_old_holding_list_Controller')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Old Holding Conversion<br>Application List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Operator_mutation_list_Controller') ?>" class="nav-link <?php echo ($page->menu=='Operator_mutation_list_Controller')?'active':'' ?>">
      <i class="nav-icon fas fa-layer-group"></i>
      <p>
        Self Mutation List
      </p>
    </a>
  </li>


</ul>


<?php } ?>



<?php if($this->session->logged['role'] == 6){?>

<ul class="nav nav-pills nav-sidebar flex-column nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
  <li class="nav-item">
    <a href="<?php echo url('AdminReportsController/assessementsReports') ?>" class="nav-link <?php echo ($page->menu=='assessementsReports')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Assessment Reports
      </p>
    </a>
  </li>


  <li class="nav-item">
    <a href="<?php echo url('AdminReportsController/paymentsReports') ?>" class="nav-link <?php echo ($page->menu=='paymentsReports')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Payment Reports
      </p>
    </a>
  </li>

</ul>

<?php } ?>

<?php if($this->session->logged['role'] == 20){?>

<ul class="nav nav-pills nav-sidebar flex-column nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/accounts') ?>" class="nav-link <?php echo ($page->menu=='Refund Request')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Refund Request List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/list') ?>" class="nav-link <?php echo ($page->menu=='Forwarded List')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
      Refund Forwarded List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/approve_list') ?>" class="nav-link <?php echo ($page->menu=='Forwarded List')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
      Refund Approve List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/rejected_list') ?>" class="nav-link <?php echo ($page->menu=='Rejected List')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
      Refund Rejected List
      </p>
    </a>
  </li>
</ul>

<?php } ?>

<?php if($this->session->logged['role'] == 21){?>

<ul class="nav nav-pills nav-sidebar flex-column nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/jc_list') ?>" class="nav-link <?php echo ($page->menu=='Refund Request')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
        Refund Request List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/jc_approve_list') ?>" class="nav-link <?php echo ($page->menu=='Forwarded List')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
      Refund Approve List
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo url('Refund_Request_Controller/jc_rejected_list') ?>" class="nav-link <?php echo ($page->menu=='Rejected List')?'active':'' ?>">
      <i class="nav-icon fas fa-tachometer-alt"></i>
      <p>
      Refund Rejected List
      </p>
    </a>
  </li>
</ul>

<?php } ?>
  