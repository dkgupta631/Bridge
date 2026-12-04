<?php 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$inv_stas = [1,2,3];

$hs_del_qry = '';
if($_SESSION['login_type'] != 5) {
  $hs_del_qry=" AND a.is_delete<>1";
}

$inv_id_qry='';

$invs = [];
if(isset($_GET['rec_id']) && $_GET['rec_id']) {
  $rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.receipt_id='$_GET[rec_id]'");
  while ($rec_all_row = mysql_fetch_array($rec_all_qry)) {
    array_push($invs, $rec_all_row['invoice_id']);
  }
}

if(sizeof($invs) != 0) {
  $inv_id_qry = " AND a.invoice_id IN (" . implode(',', $invs) . ")";
}

$available_credit_limit = 0;
$inv_net_total = 0;
$rec_total = 0;
$out_stand_bal = 0;
  
$deal_id = 0;
$result_iv = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$_GET['lead_id']." AND a.status IN (" . implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry);
while($row_iv = mysql_fetch_array($result_iv)){
  $inv_net_total = $inv_net_total + $row_iv['invoice_net_total'];

  $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row_iv[invoice_id]'");
  while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
      $rec_total = $rec_total + $inv_all_row['amount_paid'];
  }

  $deal_id = $row_iv['deal_id'];
}

if($deal_id) {
  $inv_acl_qry = mysql_query("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id='$deal_id'");
  if ($inv_acl_row = mysql_fetch_array($inv_acl_qry)) {
    $available_credit_limit = $available_credit_limit + $inv_acl_row['available_credit_limit'];
  }
}


$out_stand_bal = $inv_net_total - $rec_total;

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['list'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && $_GET['id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);

    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `invoice` WHERE invoice_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `invoice_details` WHERE invoice_id = ".$_GET['id'];
  mysql_query($sqlxx,$link); 
    
  
  $delinfo = 'block';
}

if(isset($_GET['v_id']) && $_GET['v_id'] != '' && $_GET['v_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);

    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $update_void = "UPDATE `invoice` SET `is_delete`=1 WHERE invoice_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); 

  /*$update_void = "UPDATE `invoice_details` SET `is_delete`=1 WHERE invoice_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); */
    
  
  $voidinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Invoice</h1>

  <div class="gj_inv_amt_dets">
    <span class="gj_inv_bal label label-success">Total Invoice Amount : $ <?php echo number_format((float)$inv_net_total, 2, '.', ','); ?></span>

    <span class="gj_rec_bal label label-warning">Total Receipt Amount Paid : $ <?php echo number_format((float)$rec_total, 2, '.', ','); ?></span>

    <span class="gj_out_bal label label-danger">Total Over Due Amount : $ <?php echo number_format((float)$out_stand_bal, 2, '.', ','); ?></span>

    <span class="gj_cct_bal label label-default">Credits in Contract : $ <?php echo number_format((float)$available_credit_limit, 2, '.', ','); ?></span>

    <span class="gj_acl_bal label label-primary">Available Credits : $ <?php echo number_format((float)($available_credit_limit - $out_stand_bal), 2, '.', ','); ?></span>
  </div>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Invoice List</li>
  </ol>
  <div class="topbackplusaddzzq gj_gen_invs">
    <?php if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){ 
      $res_qry_ck = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checklist_forin_id=".$_GET['lead_id']);
      $res_row_ck = mysql_fetch_array($res_qry_ck);
      ?>
        <?php if(($res_row_ck['contract_extension'] == 2) || ($res_row_ck['c_status'] == 3)){ ?>
          <a class="btn btn-primary gj_add_invs_but" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Invoice">Generate Invoice</a>
        <?php } else { ?>
          <a class="btn btn-primary gj_add_invs_but" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_invoice.php?lead_id='.$_GET['lead_id']; ?>" data-original-title="Generate Invoice">Generate Invoice</a>
        <?php } ?>
    <?php } ?>

          
    </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      Void Invoice successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Invoice</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Peak</a></li>

            <?php 
              $lead_id = 0;
              if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){
                $lead_id = $_GET['lead_id'];
              }

              $his_ststs = ['confirmed', 'reserved'];
              $his_ststs = implode("','", $his_ststs);

              $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
              $row_deal = mysql_fetch_array($result_deal);
            //   die(json_encode($row_deal)); 
            
              $contract =  mysql_query("SELECT * FROM tbl_contract where contract_booking_id=".$row_deal['checlist_his_id']);
              $rowconr =  mysql_fetch_array($contract);
            //   die(json_encode($rowconr)); 
              
              if(isset($row_deal['complex']) && $row_deal['complex']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['complex'].'</a></li>';
              }

              if(isset($row_deal['sub_division']) && $row_deal['sub_division']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['sub_division'].'</a></li>';
              }

              if(isset($row_deal['unit_no']) && $row_deal['unit_no']) {
                echo '<li class="active"><a href="javascript:void(0);">'.$row_deal['unit_no'].'</a></li>';
              }
              
              if(isset($rowconr)){
                 echo '<li class="active"><a target="__blank" href="'.WEB_URL.'/contract/edit_contract.php?id='.$row_deal['checlist_his_id'].'&contractid=">'.$rowconr['contreact_ref_no'].'</a></li>'; 
              }
            ?>
          </ol>
        </div>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">
          <div class="row gj_invlst_classforfilterserach classforfilterserach ahcjjchick">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <input placeholder="Invoice No" class="form-control" type="text" name="inv_no_filter" id="inv_no_filter">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Date" class="form-control" type="date" data-date-format="DD MMMM YYYY" name="inv_date_filter" id="inv_date_filter">
            </div>
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>

        <input type="hidden" name="rec_id" id="rec_id" class="gj_rec_id" value="<?php if(isset($_GET['rec_id']) && $_GET['rec_id']) { echo $_GET['rec_id']; } ?>" placeholder="Rec Id">
       
        <table class="table checklists inv_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Invoice No</th>
              <th>Issue Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Balance</th>
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
            
        $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no,tbl_contract.available_credit_limit FROM invoice as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = a.deal_id WHERE a.lead_id=".$_GET['lead_id']." AND a.status IN (" . implode(',', $inv_stas) . ")".$hs_del_qry.$inv_id_qry);
        
        while($row = mysql_fetch_array($result)){
          $res_qry = mysql_query("SELECT a.*, b.* FROM tbl_checklist_history as a LEFT JOIN tbl_contract as b ON a.checlist_his_id = b.contract_booking_id where a.checlist_his_id=".$row['deal_id']);
          $res_row = mysql_fetch_array($res_qry);
          // print_r($res_row);die();
          $rec_avl = 0;
          $recp_amt = 0;
          $recinv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$row[invoice_id]'");
          while ($recinv_all_row = mysql_fetch_array($recinv_all_qry)) {
              $rec_avl = 1;
              $recp_amt = $recp_amt + $recinv_all_row['amount_paid'];
          }
        ?>
            <tr>
              <td>
                <?php echo $row['invoice_no']; 
                
                 if($row['auto_or_manual'] == 'auto'){
                    echo ' <span class="btn btn-success " style="padding: 1px 14px;"> <b>AUTO </b></span>';  
                 }else{
                     echo ' <span class="btn btn-danger " style="padding: 1px 14px;"> <b> MANUAL </b></span>'; 
                 }
                
                
                ?>

                <?php if($row['cron_invoice'] == 1){ echo '<span class="badge badge-pill badge-success gj_inv_badge">Auto Invoice</span>';} ?>

                <?php if($res_row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>
                
              <td>
                <?php if($row['invoice_date']) {
                  echo date('d-m-Y', strtotime($row['invoice_date']));
                } else {
                  echo "-----";
                } ?>
              </td>

              <td>
                <?php echo $row['complex']; ?>
              </td>

              <td>
                <?php echo $row['flr_no']; ?>
              </td>

              <td>
                <?php echo $row['unit_no']; ?>
              </td>

              <td>
                $ <?php echo number_format((float)$row['invoice_net_total'], 2, '.', ','); ?>
              </td>                        

               <td>
                <?php 
                if($row['invoice_net_total'] == 0){
                  echo "Paid"; 
                }else{
                if($row['status'] == 1) {
                  echo "Unpaid";
                } else if($row['status'] == 2) {
                  echo "Paid";
                } else if($row['status'] == 3) {
                  echo "Partial";
                } else if($row['status'] == 4) {
                  echo "Bad Dept";
                } else if($row['status'] == 5) {
                  echo "Void";
                } else {
                  echo "-----";
                }
                }
                ?>                  
                </td>                

                <td>
                  $ <?php echo number_format((float)($row['invoice_net_total'] - $recp_amt), 2, '.', ','); ?>
                </td>
             
                <td>
                    <?php if($row['invoice_complete'] == 1) { ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                        <?php if(($res_row['contract_extension'] == 2) || ($res_row['c_status'] == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>
                    <?php } ?>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?id='.$row['invoice_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/view_invoice.php?pdf=1&id='.$row['invoice_id']; ?>" data-original-title="Generate PDF" target="_blank">Generate PDF</a>


                    <?php if($row['invoice_complete'] == 1) { ?>
                        <?php if($_SESSION['login_type'] == 5) { ?>
                          <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                        <?php } ?>

                        <a class="btn btn-warning gj_inv_sndml" data-id="<?php echo $row['invoice_id']; ?>" data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                    <?php } else { ?>
                        <?php if($rec_avl == 1) {
                          if($_SESSION['login_type'] == 5) { ?>
                            <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                          <?php } else { ?>
                            <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                          <?php }
                        } else { ?>
                          <?php if(($res_row['contract_extension'] == 2) || ($res_row['c_status'] == 3)){ ?>
                            <?php if($_SESSION['login_type'] == 5) { ?>
                              <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                            <?php } else { ?>
                              <a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                            <?php } ?>
                          <?php } else { ?>
                            <?php if($_SESSION['login_type'] == 5) { ?>
                              <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                            <?php } else { ?>
                              <a class="btn btn-danger" data-toggle="tooltip" onclick="VoidInvoice(<?php echo $row['invoice_id']; ?>, <?php echo $_GET['lead_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a>
                            <?php } ?>
                          <?php } ?>
                        <?php } ?>

                        <a class="btn btn-warning" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Send Mail">Send Mail</a>
                    <?php } ?>

                    <?php if($row['status'] == 1) {
                    if($row['invoice_net_total'] != 0){
                     ?>
                        <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$_GET['lead_id'].'&inv_id='.$row['invoice_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                    <?php }
                    } else { ?>
                      <?php if($rec_avl == 1) { ?>
                        <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/all_receipt.php?inv_id='.$row['invoice_id']; ?>" data-original-title="View Receipt">View Receipt</a>
                      <?php } else { ?>
                      
                        <a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/add_receipt.php?lead_id='.$_GET['lead_id'].'&inv_id='.$row['invoice_id']; ?>" data-original-title="Generate Receipt">Generate Receipt</a>
                      <?php } ?>
                    <?php } ?>
                </td>  
             
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
     
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteInvoice(Id, lead_id){
    var iAnswer = confirm("Are you sure you want to delete this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/invoice_list.php?id=' + Id + '&lead_id=' + lead_id;
  }
}

function VoidInvoice(Id, lead_id){
    var iAnswer = confirm("Are you sure you want to void this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>invoice/invoice_list.php?v_id=' + Id + '&lead_id=' + lead_id;
  }
}
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
      $("#me_void").hide(700);
  }, 7000);

var tablecheck=$('.inv_lists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#inv_no_filter').on( 'keyup', function () {
    tablecheck
        .columns( 0 )
        .search( this.value )
        .draw();
} );

 $('#inv_date_filter').on( 'change', function () {
    var d = new Date(this.value),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

    if (month.length < 2) 
        month = '0' + month;
    if (day.length < 2) 
        day = '0' + day;

    var fd = [day, month, year].join('-');

    // alert(fd);

    tablecheck
        .columns( 1 )
        .search( fd )
        .draw();
} );

});
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/

        $('body').on('click', '.gj_inv_sndml', function(){
          if($(this).attr('data-id')) {
            var inv_id = $(this).attr('data-id');
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."invoice/ajax_send_mail.php"; ?>',
              
              data: {inv_id : inv_id, type : 'send_mail'},
              success: function(data){
                // $('#unitselect').html(data);
                if(data == 1) {
                  alert('Mail Send Successfully')
                } else if(data == 2) {
                  alert('Mail Send Failed')
                } else {
                  alert('No Action Performed, Please try after sometime')
                }           
              },         
            });
          }
        });
</script>
<?php include('../footer.php'); ?>