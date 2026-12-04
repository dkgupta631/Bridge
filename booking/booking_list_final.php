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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

$form_url = WEB_URL . "booking/booking_list_final.php";

$switch_url = WEB_URL . "booking/booking_list_final.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = implode("','", $his_ststs);

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['del_id']) && $_GET['del_id'] != '' && $_GET['del_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

  $c_delete_qry = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."') AND tbl_contract.contract_id=".$_GET['del_id']);
  if($c_del_qryy = mysql_fetch_array($c_delete_qry)) {
    if(isset($c_del_qryy['contract_deposit']) && $c_del_qryy['contract_deposit'] == 0) {
      $sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['del_id'];
      mysql_query($sqlx,$link); 

      $sqlwx= "DELETE FROM `deposit_history` WHERE contract_id = ".$_GET['del_id'];
      mysql_query($sqlwx,$link); 

      $sqly= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$c_del_qryy['checlist_his_id'];
      mysql_query($sqly,$link); 

      $sqlz= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$c_del_qryy['checklist_forin_id'];
      mysql_query($sqlz,$link);

      $d_i_ids = [];
      $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$c_del_qryy['checklist_forin_id']);
      while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
        array_push($d_i_ids, $d_iall_row['invoice_id']);
      } 

      if(isset($d_i_ids) && sizeof($d_i_ids) != 0) {
        $i_ids = implode("','", $d_i_ids);
        $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_r_sqlx,$link);

        $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_rd_sqlx,$link); 

        $d_r_ids = [];
        $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
        while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
          array_push($d_r_ids, $d_rall_row['receipt_id']);
        }

        if(isset($d_r_ids) && sizeof($d_r_ids) != 0) {
          $ids = implode("','", $d_r_ids);
          $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_r_sqlx,$link);

          $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_rd_sqlx,$link); 
        }
      }

      $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$c_del_qryy['history_unit']."'";  
      mysql_query($sqllead_unt_up,$link);  

      $delinfo = 'block';
    }
  }

  /*$sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['del_id'];
  mysql_query($sqlx,$link); */

  /*$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); */
  // $delinfo = 'block';
}

if(isset($_GET['deal_del_id']) && $_GET['deal_del_id'] != '' && $_GET['deal_del_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

  $delete_qry = mysql_query("SELECT tbl_checklist_history.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."') AND tbl_contract.contract_id=".$_GET['deal_del_id']);
  if($del_qryy = mysql_fetch_array($delete_qry)) {
    if(isset($del_qryy['contract_deposit']) && $del_qryy['contract_deposit'] == 0) {
      $sqlx= "DELETE FROM `tbl_contract` WHERE contract_id = ".$_GET['deal_del_id'];
      mysql_query($sqlx,$link); 

      $sqlwx= "DELETE FROM `deposit_history` WHERE contract_id = ".$_GET['deal_del_id'];
      mysql_query($sqlwx,$link); 

      $sqly= "DELETE FROM `tbl_checklist_history` WHERE checlist_his_id = ".$del_qryy['checlist_his_id'];
      mysql_query($sqly,$link); 

      $sqlz= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$del_qryy['checklist_forin_id'];
      mysql_query($sqlz,$link);

      $d_i_ids = [];
      $d_inv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id=".$del_qryy['checklist_forin_id']);
      while ($d_iall_row = mysql_fetch_array($d_inv_all_qry)) {
        array_push($d_i_ids, $d_iall_row['invoice_id']);
      } 

      if(isset($d_i_ids) && sizeof($d_i_ids) != 0) {
        $i_ids = implode("','", $d_i_ids);
        $d_i_sqlx= "DELETE FROM `invoice` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_r_sqlx,$link);

        $d_id_sqlx= "DELETE FROM `invoice_details` WHERE invoice_id IN ('".$i_ids."')";
        mysql_query($d_rd_sqlx,$link); 

        $d_r_ids = [];
        $d_rec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id IN ('".$i_ids."')");
        while ($d_rall_row = mysql_fetch_array($d_rec_all_qry)) {
          array_push($d_r_ids, $d_rall_row['receipt_id']);
        }

        if(isset($d_r_ids) && sizeof($d_r_ids) != 0) {
          $ids = implode("','", $d_r_ids);
          $d_r_sqlx= "DELETE FROM `receipt` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_r_sqlx,$link);

          $d_rd_sqlx= "DELETE FROM `receipt_details` WHERE receipt_id IN ('".$ids."')";
          mysql_query($d_rd_sqlx,$link); 
        }
      }

      $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$del_qryy['history_unit']."'";  
      mysql_query($sqllead_unt_up,$link);  

      $delinfo = 'block';
    }
  }


  /*$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); */
  
}

if(isset($_GET['chk_his']) && $_GET['chk_his']) {
  if(isset($_GET['type']) && $_GET['type']) {
    $type_dr = "deal";
    if($_GET['type'] == "deal") {
      $type_dr = "rental";
    }

    $update_deal_type = "UPDATE `tbl_checklist_history` SET `history_type`='".$type_dr."' WHERE checklist_forin_id='".$_GET['chk_his']."'";
    if(mysql_query($update_deal_type,$link)) {
      $addinfo = 'block';
      $msg = 'Switch Successfully';
    } else {
      $addinfo = 'block';
      $msg = "Switch Failed";
    }
  }
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_building_successfully'];
}
?>

<?php  
        $hs_type_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $cnt_sts_qry='';
        $hs_gun_qry='';

        if(isset($_GET['con_sts']) && $_GET['con_sts']) {} else {
          $_GET['con_sts'] = "Active";
        }

        if(isset($_GET['srh_history_type']) && $_GET['srh_history_type']){
          $hs_type_qry=" AND tbl_checklist_history.history_type='".$_GET['srh_history_type']."'";
        }

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_contract_status']) && $_GET['srh_contract_status']){
          if($_GET['srh_contract_status'] == 2) {
            $_GET['srh_contract_status'] = 0;
          }

          $cnt_sts_qry=" AND tbl_contract.contract_status='".$_GET['srh_contract_status']."'";
        }

        if($_GET['checklist_id']){
          $wherecondition=" AND tbl_checklist_history.checklist_forin_id='".$_GET['checklist_id']."'";
        }else{
          $wherecondition='';
        }

        if(isset($_GET['his_type']) && $_GET['his_type']){
          $switch_url.= '?his_type='.$_GET['his_type'];
          if($_GET['his_type'] == "closed") {
            $his_type_qry=" AND tbl_contract.c_status=3";
          } else {
            $his_type_qry=" AND tbl_checklist_history.history_type='".$_GET['his_type']."'";
          }
        }else{
          $switch_url.= '?his_type=';
          $his_type_qry='';
        }

        if($_GET['owner']){
          $ownerwherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['owner']."' AND tbl_contract.contract_type='sale'";
        }else{
          $ownerwherecondition ="";
        }

         if($_GET['renter']){
          $renterherecondition = " AND tbl_contract.contract_current_renter_or_owner='".$_GET['renter']."' AND tbl_contract.contract_type='rental'";
        }else{
          $renterherecondition ="";
        }

        if(isset($_GET['srh_guest']) && $_GET['srh_guest']){
          $hs_gun_qry=" AND tbl_call_checklist.guest_name LIKE '%".$_GET['srh_guest']."%'";
        }
        
        $result = mysql_query("SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$his_type_qry.$cnt_sts_qry.$hs_gun_qry." ORDER BY tbl_checklist_history.history_date DESC LIMIT 1");

        $row_final = array();
        if(isset($_GET['checklist_id']) && $_GET['checklist_id']){
          $row_final = mysql_fetch_array($result);
        }
        // print_r($row_final);die();
        
        // echo "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry." ORDER BY tbl_checklist_history.checlist_his_id DESC";die();
      ?>
<!-- Content Header (Page header) -->

<section class="content-header ">
  <h1>Contract List</h1>

  <div class="gj_al_con_filt_div">
    <div class="gj_consrh_sts_div">
        
          <select id="selectionc" class="form-control">
                 
                     <option data-val="Active" value="Active" <?php echo $_GET['con_sts'] == 'Active' ?  'selected' : '' ?> >Active</option>
                     <option data-val="Expired" value="Expired" <?php echo $_GET['con_sts'] == 'Expired' ?  'selected' : '' ?> >Expired</option>
                     <option data-val="Terminated" value="Terminated"  <?php echo $_GET['con_sts'] == 'Terminated' ?  'selected' : '' ?> >Terminated</option>
                     <option data-val="Closed" value="Closed"  <?php echo $_GET['con_sts'] == 'Closed' ?  'selected' : '' ?> >Closed</option>
                  
              </select>
              
        <!--<button type="button" data-val="Active" class="btn btn-success gj_act_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active") { echo 'gj_btn_actived'; } ?>">Active</button>-->
        <!--<button type="button" data-val="Expired" class="btn btn-warning gj_exp_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired") { echo 'gj_btn_actived'; } ?>">Expired</button>-->
        <!--<button type="button" data-val="Terminated" class="btn btn-danger gj_ter_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated") { echo 'gj_btn_actived'; } ?>">Terminated</button>-->
        <!--<button type="button" data-val="Closed" class="btn btn-primary gj_clo_con_sts <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed") { echo 'gj_btn_actived'; } ?>">Closed</button>-->
    </div>
  </div>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>

    <?php if(isset($_GET['checklist_id']) && $_GET['checklist_id']){ ?>
      <li><a href="<?php echo WEB_URL?>booking/checklist.php">Leads</a></li>
      
      <li class="active">View Contract</li>
    <?php }else{ ?>
      <li class="active">Contract List</li>
    <?php } ?>

  </ol>
</section>
<!-- Main content -->
<section class="content gj_all_contract_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>

            <?php 
              $build_id = 0; 
              if(isset($row_final['histor_building']) && $row_final['histor_building']){
                $build_id = $row_final['histor_building'];
              } else {
                if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                  $build_id = $_GET['srh_complex'];
                }                
              }

              if($build_id) {
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if($build_id==$buildrow_se['bldid']){
                    echo '<li class="active"><a href="javascript:void(0);">'.$buildrow_se['name'].'</a></li>';
                  }
                }
              }

              $flr_id = 0; 
              if(isset($row_final['history_floor']) && $row_final['history_floor']){
                $flr_id = $row_final['history_floor'];
              } else {
                if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                  $flr_id = $_GET['srh_floor'];
                }                
              }

              if($flr_id){
                $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id = '".$flr_id."'",$link);

                if($flr_res = mysql_fetch_array($result_all_floor_array)){
                  echo '<li class="active"><a href="javascript:void(0);">'.$flr_res['floor_no'].'</a></li>';
                }
              }

              $unt_id = 0; 
              if(isset($row_final['history_unit']) && $row_final['history_unit']){
                $unt_id = $row_final['history_unit'];
              } else {
                if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                  $unt_id = $_GET['srh_unit'];
                }                
              }

              if($unt_id){
                $result_all_unit_array = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.uid = ".$unt_id,$link);

                if($unt_res = mysql_fetch_array($result_all_unit_array)){
                  echo '<li class="active"><a href="javascript:void(0);">'.$unt_res['unit_no'].'</a></li>';
                }
              }
            ?>
          </ol>
        </div>
      </div>


      <!-- /.box-header -->
      <div class="box-body">
        <div class="gj_filt_unit gj_filt_lead">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data" id="gj_filt_form">
            <select id="gj_srh_history_type" name="srh_history_type" class="srh_history_type">
              <option value="">Select Type</option>
              <option <?php if(isset($row_final['history_type']) && $row_final['history_type'] == "rental") { echo "selected"; } ?> value="rental"> Renter </option>
              <option <?php if(isset($row_final['history_type']) && $row_final['history_type'] == "deal") { echo "selected"; } ?> value="deal"> Dealer </option>
            </select>

            <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(isset($build_id) && $build_id == $buildrow['bldid']) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>

            <select id="floorselect" name="srh_floor" class="gj_srh_floor">
              <option value="">Select Sub Division</option>
            </select>

            <input type="hidden" name="floor" value="<?php if(isset($flr_id) && $flr_id) { echo $flr_id; } ?>" class="gj_hdn_floor">

            <select id="unitselect" name="srh_unit" class="gj_srh_unit">
              <option value="">Select Unit</option>
            </select>

            <select id="gj_srh_contract_status" name="srh_contract_status" class="srh_contract_status">
              <option value="">Select Status</option>
              <option value="1"> Active </option>
              <option value="2"> Expired </option>
            </select>

            <input type="hidden" name="unit" value="<?php if(isset($unt_id) && $unt_id) { echo $unt_id; } ?>" class="gj_hdn_unit">

            <input type="hidden" name="his_type" value="<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>" class="gj_hdn_his_type">

            <input type="text" name="srh_guest" class="gj_srh_guest" placeholder="Guest Name">

            <input type="hidden" name="con_sts" value="<?php if(isset($_GET['con_sts']) && $_GET['con_sts']) { echo $_GET['con_sts']; } else { echo 'Active'; } ?>" class="gj_srh_con_sts">

            <input type="hidden" name="checklist_id" value="<?php if(isset($_GET['checklist_id']) && $_GET['checklist_id']) { echo $_GET['checklist_id']; } ?>" class="gj_srh_checklist_id">

            <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
          </form>
        </div>

        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th>Contract ID</th>
              <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
              <th>Total Days to Expire</th>
              <?php } ?>
              <!--<th>Book Id</th>-->
              <th>Lead ID</th>
              <!--<th>Renter</th>-->
              
              <th>Complex</th>
              <th>Sub Division</th>
              <th><?php echo 'Unit';?></th>
                           
              <th>Renter</th>
              <!-- <th>Owner</th> -->
              <!-- <th>Employee</th> -->
              <th>Contract Status</th>
              <th>Type</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_checklist_history.history_status IN ('".$his_ststs."')".$wherecondition.$ownerwherecondition.$renterherecondition.$hs_type_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$his_type_qry.$cnt_sts_qry.$hs_gun_qry." ORDER BY tbl_checklist_history.history_date DESC";
              // echo $con_qry; die();
              $result_qry = mysql_query($con_qry);
        
        while($row = mysql_fetch_array($result_qry)){
          // $image = WEB_URL . 'img/no_image.jpg'; 
          // if(file_exists(ROOT_PATH . '/img/upload/' . $row['building_image']) && $row['building_image'] != ''){
          //  $image = WEB_URL . 'img/upload/' . $row['building_image'];
          // }
         
          $table = 'tbl_add_unit';
          $idcolumn = 'uid';
          $itemurl='unit/viewunit.php?id=';
          $blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row['history_unit']."'");
          
          //$renter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$row['renter_id']."'");
          //$renterdetail = mysql_fetch_array($renter);
          $blockdetail = mysql_fetch_array($blokandowner);

          $now = date('Y-m-d');
          $now_7 = date('Y-m-d',strtotime('-7 days',strtotime($row['contract_check_out'])));
          
          $swch_url = $switch_url.'&chk_his='.$row['checklist_forin_id'].'&type='.$row['history_type'];

          if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active"){
            if(($row['contract_extension'] != 2) && ($row['c_status'] != 3) && $row['contract_generated_status']=='1' && $row['contract_id']){
              if(isset($row['contract_check_out']) && $now > date('Y-m-d', strtotime($row['contract_check_out']))) {} else { ?>
                <tr>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                  <td>
                    <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out'] && $now >= $row['contract_check_out']) {
                        echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                        // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                      } else {
                        echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                      }
                    ?>
                    
                    <?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>

                    <?php // if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                  </td>

                  <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                    <td>
                      <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        $now_time = time(); // or your date as well
                        $con_exp = strtotime($row['contract_check_out']);
                        $exp_con = $con_exp - $now_time;
                        $exp_con = round($exp_con / (60 * 60 * 24));
                        echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        /*if($exp_con > 0) {
                        } else {
                          echo "------";
                        }*/
                      } else {
                        echo "------";
                      }
                      ?>

                      <p>
                        <?php  
                        if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                          echo date('d-m-Y', strtotime($row['contract_checkin'])).' / ';
                        }

                        if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                          echo date('d-m-Y', strtotime($row['contract_check_out']));                  
                        }
                        ?>
                      </p>
                    </td>
                  <?php } ?>
                  <!-- <td>
                    <?php echo $row['checklist_lead_id']; ?>
                   </td> -->                  

                  <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                  <td ><?php echo $row['complex']; ?></td>
                  
                  <td ><?php echo $row['flr_no']; ?></td>

                  <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                  
                  <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                  <!-- <td ><?php echo $row['o_name']; ?></td> -->


                  
                  
                  <!-- <td ><?php echo $row['e_name']; ?></td> -->
                  <td>
                    <?php if($row['contract_generated_status']=='0'){
                      echo '<span class="label label-danger">Contract Not generated</span>';
                    }elseif($row['contract_generated_status']=='1'){ 

                       echo '<span class="label label-success">Contract gnerated</span>';
                    }

                    ?>
                  </td>

                  <td>
                    <?php echo $row['history_type']; ?>
                   </td>

                  <td>
                    

                    <?php if($row['c_status']=='1'){
                       echo '<span class="label label-success">Open</span>';
                    }elseif($row['c_status']=='2'){ 
                       echo '<span class="label label-warning">Ended</span>';
                    }elseif($row['c_status']=='3'){ 
                      echo '<span class="label label-danger">Closed</span>';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if($row['contract_generated_status']=='0'){  ?>
                        <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } ?>
                   <?php }else if($row['contract_generated_status']=='1'){ ?>
                        <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <!--<a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>-->
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>-->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                  <?php } ?>
                   <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                        <?php if(isset($row['contract_template_lang']) && $row['contract_template_lang']==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                          <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                            <i class="fa fa-file" aria-hidden="true"></i>

                          </a>

                          <?php if($row['deposit_avilable']=='1'){  ?>
                              <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                          <?php } ?>


                          <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Contract Documents</h4>
                                  </div>
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Contract Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                              <label for="txtFBuilding">Witness Document</label>
                                              <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div>


                   <?php } ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                      <?php } ?>
                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                      <?php if($_SESSION['login_type'] == 5) { ?>
                        <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>-->
                      <?php } ?>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>

                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>
                  </td>  
                  
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired"){
            if(($row['contract_extension'] != 2) && ($row['c_status'] != 3)){
              if(isset($row['contract_check_out']) && $now > date('Y-m-d', strtotime($row['contract_check_out']))) { ?>
                <tr>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                  <td>
                    <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out'] && $now >= $row['contract_check_out']) {
                        echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                        echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                      } else {
                        echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                      }
                    ?>

<?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>
                    <?php //if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                  </td>

                  <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                    <td>
                      <?php  
                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        $now_time = time(); // or your date as well
                        $con_exp = strtotime($row['contract_check_out']);
                        $exp_con = $con_exp - $now_time;
                        $exp_con = round($exp_con / (60 * 60 * 24));
                        echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        /*if($exp_con > 0) {
                        } else {
                          echo "------";
                        }*/
                      } else {
                        echo "------";
                      }
                      ?>

                      <p>
                        <?php  
                        if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                          echo date('d-m-Y', strtotime($row['contract_checkin'])).' / ';
                        }

                        if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                          echo date('d-m-Y', strtotime($row['contract_check_out']));                  
                        }
                        ?>
                      </p>
                    </td>
                  <?php } ?>
                  <!-- <td>
                    <?php echo $row['checklist_lead_id']; ?>
                   </td> -->                  

                  <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                  <td ><?php echo $row['complex']; ?></td>
                  
                  <td ><?php echo $row['flr_no']; ?></td>

                  <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                  
                  <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                  <!-- <td ><?php echo $row['o_name']; ?></td> -->


                  
                  
                  <!-- <td ><?php echo $row['e_name']; ?></td> -->
                  <td>
                    <?php if($row['contract_generated_status']=='0'){
                      echo '<span class="label label-danger">Contract Not generated</span>';
                    }elseif($row['contract_generated_status']=='1'){ 

                       echo '<span class="label label-success">Contract gnerated</span>';
                    }

                    ?>
                  </td>

                  <td>
                    <?php echo $row['history_type']; ?>
                   </td>

                  <td>
                   

                    <?php if($row['c_status']=='1'){
                       echo '<span class="label label-success">Open</span>';
                    }elseif($row['c_status']=='2'){ 
                       echo '<span class="label label-warning">Ended</span>';
                    }elseif($row['c_status']=='3'){ 
                      echo '<span class="label label-danger">Closed</span>';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if($row['contract_generated_status']=='0'){  ?>
                        <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                          <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                        <?php } ?>
                   <?php }else if($row['contract_generated_status']=='1'){ ?>
                        <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <!--<a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>-->
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>-->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                  <?php } ?>
                   <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                        <?php if(isset($row['contract_template_lang']) && $row['contract_template_lang']==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                          <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                            <i class="fa fa-file" aria-hidden="true"></i>

                          </a>

                          <?php if($row['deposit_avilable']=='1'){  ?>
                              <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                          <?php } ?>


                          <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Contract Documents</h4>
                                  </div>
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Contract Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                              <label for="txtFBuilding">Witness Document</label>
                                              <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div>


                   <?php } ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                      <?php } ?>
                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                      <?php if($_SESSION['login_type'] == 5) { ?>
                        <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>-->
                      <?php } ?>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>

                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>
                  </td>  
                  
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated"){
            if($row['contract_extension'] == 2){ ?>
              <tr>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                <td>
                  <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out'] && $now >= $row['contract_check_out']) {
                      echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                      // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                    } else {
                      echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                    }
                  ?>
                  
                  <?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>

                  <?php if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>

                <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                  <td>
                    <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = strtotime($row['contract_check_out']);
                      $exp_con = $con_exp - $now_time;
                      $exp_con = round($exp_con / (60 * 60 * 24));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                      /*if($exp_con > 0) {
                      } else {
                        echo "------";
                      }*/
                    } else {
                      echo "------";
                    }
                    ?>

                    <p>
                      <?php  
                      if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                        echo date('d-m-Y', strtotime($row['contract_checkin'])).' / ';
                      }

                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        echo date('d-m-Y', strtotime($row['contract_check_out']));                  
                      }
                      ?>
                    </p>
                  </td>
                <?php } ?>
                <!-- <td>
                  <?php echo $row['checklist_lead_id']; ?>
                 </td> -->                  

                <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                <td ><?php echo $row['complex']; ?></td>
                
                <td ><?php echo $row['flr_no']; ?></td>

                <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                
                <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                <!-- <td ><?php echo $row['o_name']; ?></td> -->


                
                
                <!-- <td ><?php echo $row['e_name']; ?></td> -->
                <td>
                  <?php if($row['contract_generated_status']=='0'){
                    echo '<span class="label label-danger">Contract Not generated</span>';
                  }elseif($row['contract_generated_status']=='1'){ 

                     echo '<span class="label label-success">Contract gnerated</span>';
                  }

                  ?>
                </td>

                <td>
                  <?php echo $row['history_type']; ?>
                 </td>

                <td>
                  

                  <?php if($row['c_status']=='1'){
                     echo '<span class="label label-success">Open</span>';
                  }elseif($row['c_status']=='2'){ 
                     echo '<span class="label label-warning">Ended</span>';
                  }elseif($row['c_status']=='3'){ 
                    echo '<span class="label label-danger">Closed</span>';
                  }
                  ?>
                </td>
                <td>
                  <?php if($row['contract_generated_status']=='0'){  ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } ?>
                 <?php }else if($row['contract_generated_status']=='1'){ ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <!--<a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>-->
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>-->
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                <?php } ?>
                 <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                      <?php if(isset($row['contract_template_lang']) && $row['contract_template_lang']==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                          <i class="fa fa-file" aria-hidden="true"></i>

                        </a>

                        <?php if($row['deposit_avilable']=='1'){  ?>
                            <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                        <?php } ?>


                        <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                            <div class="modal-dialog">

                              <!-- Modal content-->
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Contract Documents</h4>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    <div class="col-md-6">
                                  <div class="form-group">
                                        <label for="txtFBuilding">Contract Document</label>
                                        <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                            <label for="txtFBuilding">Witness Document</label>
                                            <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                          </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                              </div>

                            </div>
                          </div>


                 <?php } ?>
                    <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                    <?php } ?>
                    <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                    <?php if($_SESSION['login_type'] == 5) { ?>
                      <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>-->
                    <?php } ?>

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>
                </td>  
                
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed"){
            if($row['c_status'] == 3){ ?>
              <tr>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
                <td>
                  <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out'] && $now >= $row['contract_check_out']) {
                      echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                      // echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                    } else {
                      echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                    }
                  ?>
                  
                  <?php if($row['contract_status']=='0'){
                      echo '<span class="label label-danger">Expired</span>';
                    }elseif($row['contract_status']=='1'){ 

                       echo '<span class="label label-success">Active</span>';
                    }
                    ?>
                  <?php //if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>

                <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                  <td>
                    <?php  
                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = strtotime($row['contract_check_out']);
                      $exp_con = $con_exp - $now_time;
                      $exp_con = round($exp_con / (60 * 60 * 24));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                      /*if($exp_con > 0) {
                      } else {
                        echo "------";
                      }*/
                    } else {
                      echo "------";
                    }
                    ?>

                    <p>
                      <?php  
                      if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                        echo date('d-m-Y', strtotime($row['contract_checkin'])).' / ';
                      }

                      if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                        echo date('d-m-Y', strtotime($row['contract_check_out']));                  
                      }
                      ?>
                    </p>
                  </td>
                <?php } ?>
                <!-- <td>
                  <?php echo $row['checklist_lead_id']; ?>
                 </td> -->                  

                <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

                <td ><?php echo $row['complex']; ?></td>
                
                <td ><?php echo $row['flr_no']; ?></td>

                <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
                
                <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                <!-- <td ><?php echo $row['o_name']; ?></td> -->


                
                
                <!-- <td ><?php echo $row['e_name']; ?></td> -->
                <td>
                  <?php if($row['contract_generated_status']=='0'){
                    echo '<span class="label label-danger">Contract Not generated</span>';
                  }elseif($row['contract_generated_status']=='1'){ 

                     echo '<span class="label label-success">Contract gnerated</span>';
                  }

                  ?>
                </td>

                <td>
                  <?php echo $row['history_type']; ?>
                 </td>

                <td>
              

                  <?php if($row['c_status']=='1'){
                     echo '<span class="label label-success">Open</span>';
                  }elseif($row['c_status']=='2'){ 
                     echo '<span class="label label-warning">Ended</span>';
                  }elseif($row['c_status']=='3'){ 
                    echo '<span class="label label-danger">Closed</span>';
                  }
                  ?>
                </td>
                <td>
                  <?php if($row['contract_generated_status']=='0'){  ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                      <?php } ?>
                 <?php }else if($row['contract_generated_status']=='1'){ ?>
                      <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <!--<a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>-->
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>-->
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
                <?php } ?>
                 <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                      <?php if(isset($row['contract_template_lang']) && $row['contract_template_lang']==2){  ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } else { ?>
                          <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>

                          <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                          <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                          <i class="fa fa-file" aria-hidden="true"></i>

                        </a>

                        <?php if($row['deposit_avilable']=='1'){  ?>
                            <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                        <?php } ?>


                        <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                            <div class="modal-dialog">

                              <!-- Modal content-->
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Contract Documents</h4>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    <div class="col-md-6">
                                  <div class="form-group">
                                        <label for="txtFBuilding">Contract Document</label>
                                        <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                            <label for="txtFBuilding">Witness Document</label>
                                            <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                          </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                              </div>

                            </div>
                          </div>


                 <?php } ?>
                    <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                    <?php } ?>
                    <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                    <?php if($_SESSION['login_type'] == 5) { ?>
                      <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>-->
                    <?php } ?>

                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>

                    <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>
                </td>  
                
              </tr>
            <?php }
          } else { ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
              <td>
                <?php  
                  if(isset($row['contract_check_out']) && $row['contract_check_out'] && $now >= $row['contract_check_out']) {
                    echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                    echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                  } else {
                    echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                  }
                ?>

                <?php if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>

              <?php if(isset($_GET['his_type']) && $_GET['his_type'] == "rental") { ?>
                <td>
                  <?php  
                  if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                    $now_time = time(); // or your date as well
                    $con_exp = strtotime($row['contract_check_out']);
                    $exp_con = $con_exp - $now_time;
                    $exp_con = round($exp_con / (60 * 60 * 24));
                    echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                    /*if($exp_con > 0) {
                    } else {
                      echo "------";
                    }*/
                  } else {
                    echo "------";
                  }
                  ?>

                  <p>
                    <?php  
                    if(isset($row['contract_checkin']) && $row['contract_checkin']) {
                      echo date('d-m-Y', strtotime($row['contract_checkin'])).' / ';
                    }

                    if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                      echo date('d-m-Y', strtotime($row['contract_check_out']));                  
                    }
                    ?>
                  </p>
                </td>
              <?php } ?>
              <!-- <td>
                <?php echo $row['checklist_lead_id']; ?>
               </td> -->                  

              <td><a href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['checklist_forin_id']; ?>" target="_blank"><?php echo $row['checklist_lead_id']; ?></a></td>

              <td ><?php echo $row['complex']; ?></td>
              
              <td ><?php echo $row['flr_no']; ?></td>

              <td><a href="<?php echo WEB_URL.$itemurl.$blockdetail[$idcolumn]; ?>" ><?php echo $blockdetail['name']; ?></a></td>
              
              <td ><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

              <!-- <td ><?php echo $row['o_name']; ?></td> -->


              
              
              <!-- <td ><?php echo $row['e_name']; ?></td> -->
              <td>
                <?php if($row['contract_generated_status']=='0'){
                  echo '<span class="label label-danger">Contract Not generated</span>';
                }elseif($row['contract_generated_status']=='1'){ 

                   echo '<span class="label label-success">Contract gnerated</span>';
                }

                ?>
              </td>

              <td>
                <?php echo $row['history_type']; ?>
               </td>

              <td>
              

                <?php if($row['c_status']=='1'){
                   echo '<span class="label label-success">Open</span>';
                }elseif($row['c_status']=='2'){ 
                   echo '<span class="label label-warning">Ended</span>';
                }elseif($row['c_status']=='3'){ 
                  echo '<span class="label label-danger">Closed</span>';
                }
                ?>
              </td>
              <td>
                <?php if($row['contract_generated_status']=='0'){  ?>
                    <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                      <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Generate Contract">Generate Contract</a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                    <?php } ?>
               <?php }else if($row['contract_generated_status']=='1'){ ?>
                    <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                      <!--<a class="btn btn-danger" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract">Delete Contract</a>-->
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/edit_contract.php?id=<?php echo $row['checlist_his_id']; ?>&contractid=<?php echo $row['contract_id']; ?>" data-original-title="Edit Contract">Edit Contract</a>

                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Delete Contract" onclick="deleteContract(<?php echo $row['contract_id']; ?>);">Delete Contract</a>-->
                    <?php } ?>

                    <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/contract_user_log.php?con_id='.$row['contract_id']; ?>" data-original-title="User Log">User Log</a>
              <?php } ?>
               <?php if($row['contract_id']!=null && $row['contract_generated_status']=='1'){  ?>
                    <?php if(isset($row['contract_template_lang']) && $row['contract_template_lang']==2){  ?>
                        <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id'].'#googtrans(zh-CN)'; ?>" data-original-title="View">View</a>

                        <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1#googtrans(zh-CN)" data-original-title="Generate PDF">Generate PDF</a> -->

                        <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1#googtrans(zh-CN)" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                      <?php } else { ?>
                        <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>" data-original-title="View">View</a>

                        <!-- <a class="btn btn-success" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&pdf=1" data-original-title="Generate PDF">Generate PDF</a> -->

                        <!-- <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/view_contract.php?eid=<?php echo $row['contract_id']; ?>&doc=1" data-original-title="Generate Doc"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
                      <?php } ?>

                      <a class="btn btn-success" data-toggle="modal" href="javascript:;" data-original-title="Documents" data-toggle="modal" data-target="#documentshow<?php echo $row['contract_id']; ?>">
                        <i class="fa fa-file" aria-hidden="true"></i>

                      </a>

                      <?php if($row['deposit_avilable']=='1'){  ?>
                          <a class="btn btn-warning" data-toggle="tooltip" target="_blank" href="<?php echo WEB_URL;?>contract/deposit_receipt.php?his_id=<?php echo $row['checlist_his_id']; ?>&eid=<?php echo $row['contract_id']; ?>" data-original-title="Deposit Receipt">Deposit Receipt</a>
                      <?php } ?>


                      <div id="documentshow<?php echo $row['contract_id']; ?>" class="modal fade formodalcntrct" role="dialog">
                          <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Contract Documents</h4>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col-md-6">
                                <div class="form-group">
                                      <label for="txtFBuilding">Contract Document</label>
                                      <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['contract_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                          <label for="txtFBuilding">Witness Document</label>
                                          <a target="_blank" href="<?php echo WEB_URL;?>uploads/contract/<?php echo $row['witnes_doc']; ?>"><i class="fa fa-file-pdf-o"></i>Download</a>        
                                        </div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                            </div>

                          </div>
                        </div>


               <?php } ?>
                  <?php if(($row['contract_extension'] == 2) || ($row['c_status'] == 3)){ ?>
                    <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type">Switch Type</a>
                  <?php } else { ?>
                    <a class="btn btn-primary" data-toggle="tooltip" href="javascript:void(0);"  data-original-title="Switch Type" onclick="SwitchType('<?php echo $swch_url;?>');">Switch Type</a>
                  <?php } ?>
                  <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo $swch_url;?>" data-original-title="Switch Type">Switch Type</a> -->

                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['checklist_forin_id']; ?>" data-original-title="Edit Deal"><i class="fa fa-pencil"></i></a>

                  <?php if($_SESSION['login_type'] == 5) { ?>
                    <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteDeal(<?php echo $row['contract_id']; ?>);" href="javascript:;" data-original-title="Delete Deal"><i class="fa fa-trash-o"></i></a>-->
                  <?php } ?>

                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Invoices">Invoices</a>

                  <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['checklist_forin_id']; ?>" data-original-title="Receipts">Receipts</a>
              </td>  
              
            </tr>
          <?php } 
        } 

        mysql_close($link); ?>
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
<style>
  .formodalcntrct .modal-dialog {

    width: 41%;

}
</style>
<script type="text/javascript">
function deleteContract(Id){
    var iAnswer = confirm("Are you sure you want to delete this contract ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/booking_list_final.php?del_id='+ Id +'&his_type=<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>';
  }
}

function deleteDeal(Id){
    var dl_iAnswer = confirm("Do you want to delete the all records including the contract ?");
  if(dl_iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/booking_list_final.php?deal_del_id='+ Id +'&his_type=<?php if(isset($_GET['his_type']) && $_GET['his_type']) { echo $_GET['his_type']; } ?>';
  }
}

function SwitchType(Id){
    var iAnswer_ty = confirm("Do you want to change the Deal type?");
  if(iAnswer_ty){
    window.location = Id;
  }
}

function deleteBuilding(Id){
    var iAnswer = confirm("Are you sure you want to delete this Building ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

$('body').on('change', '[name=leadstatuschange]', function(){
          $(this).attr('disabled','');
          var leadid = $(this).attr('data-leadid');
          var selectedstatus = $(this).val();
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxstatuschangelead.php"; ?>',
          
          data: {leadid : leadid, selectedstatus : selectedstatus},
          success: function(data){
           if(data){
            location.reload(); 
           }
           
          },
         
        });
        
        });



});
</script>

<script type="text/javascript">
  $(document).ready(function(){
      
      
        $("#selectionc").change(function() {
           var c = $("#selectionc option:selected").val();
            window.location.href='?srh_history_type=&srh_complex=&srh_floor=&floor=&srh_unit=&srh_contract_status=&unit=&his_type=rental&srh_guest=&con_sts='+c
            
        });
      
    $('body').on('change', '#buildingselect', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });
  });

  if($('.gj_srh_complex').val()) {
    var buildid = $('.gj_srh_complex').val();
    var floor = $('.gj_hdn_floor').val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid,floor : floor},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
  }

  if($('.gj_hdn_floor').val()) {
    var floorid = $('.gj_hdn_floor').val();
    var unit = $('.gj_hdn_unit').val();
    
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid, unit : unit, all : 'all'},
      success: function(data){
        $('#unitselect').html(data);
       
      },
     
    });
  }

  $('body').on('click', '.gj_act_con_sts, .gj_exp_con_sts, .gj_ter_con_sts, .gj_clo_con_sts', function(){
    if($(this).attr('data-val')) {
      $('.gj_srh_con_sts').val($(this).attr('data-val'));
      $('#gj_filt_form').submit();
    }
  });
</script>
<?php include('../footer.php'); ?>