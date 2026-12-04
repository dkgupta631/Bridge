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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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

$srh_show_type = '';
if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") {
  $srh_show_type = "Deal";
}

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$voidinfo = 'none';
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && $_GET['id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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

  $sqlx= "DELETE FROM `tbl_call_checklist` WHERE call_checklist_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    
  
  $delinfo = 'block';
}

if(isset($_GET['v_id']) && $_GET['v_id'] != '' && $_GET['v_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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

  $update_void = "UPDATE `tbl_call_checklist` SET `is_delete`=1 WHERE call_checklist_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); 
    
  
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

$form_url = WEB_URL . "booking/checklist.php";

if(isset($_GET['con_sts']) && $_GET['con_sts']) {} else {
  $_GET['con_sts'] = "Active";
}
// echo $form_url;die();
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <?php $void_info_msg = 'Void Lead successfully'; ?>
  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
    <?php $void_info_msg = 'Void Deal successfully'; ?>
    <h1>Deals</h1>
  <?php } else { ?>
    <h1>Leads</h1>
  <?php } ?>

  <div class="gj_filt_contract_div">
    <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        
       <div class="row" style="display: none;margin-left: 10px" id="filter_1">
           <div class="row" style="display: flex;flex-direction: row">
               <div class="col">
                   <select id="gj_srh_history_type" name="srh_history_type" class="srh_history_type">
                       <option value="">Select Type</option>
                       <option value="rental"> Rent </option>
                       <option value="deal"> Deal </option>
                   </select>
               </div>

               <input type="hidden" name="srh_show_type" value="<?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type']) { echo $_GET['srh_show_type']; } ?>" class="gj_srh_show_type">

               <div class="col">
                   <select id="gj_srh_status" name="con_sts" class="srh_status">
                       <option data-val="Active"  value="Active"  <?php echo $_GET['con_sts'] == 'Active' ?  'selected' : '' ?> >Active</option>

                       <option data-val="Expired" value="Expired" <?php echo $_GET['con_sts'] == 'Expired' ?  'selected' : '' ?> >Expired</option>
                       <option data-val="Terminated" value="Terminated"  <?php echo $_GET['con_sts'] == 'Terminated' ?  'selected' : '' ?> >Terminated</option>
                       <option data-val="Closed" value="Closed"  <?php echo $_GET['con_sts'] == 'Closed' ?  'selected' : '' ?> >Closed</option>
                       <option data-val="Generate" value="Generate"  <?php echo $_GET['con_sts'] == 'Generate' ?  'selected' : '' ?> >Contract Not  Generate</option>
                       <option data-val="Adjust" value="Adjust"  <?php echo $_GET['con_sts'] == 'Adjust' ?  'selected' : '' ?> >Adjustment Receipt</option>
                       <option data-val="Reserved" value="Reserved" <?php echo $_GET['con_sts'] == 'Reserved' ?  'selected' : '' ?> >Reserved</option>

                   </select>
               </div>
               <div class="col">
                   <input type="text" name="srh_guest" value="<?php echo (!empty($_GET['srh_guest'])?$_GET['srh_guest']:"");?>" class="gj_srh_guest" placeholder="Guest Name">

               </div>
               <div class="col">
                   <input type="text" name="srh_cont_no" value="<?php echo (!empty($_GET['srh_cont_no'])?$_GET['srh_cont_no']:"");?>" class="gj_srh_cont_no" placeholder="CONTACT NO">

               </div>
           </div>
           <div class="row"  style="display: flex;flex-direction: row">
               <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                       <div class="col">
                           <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
                               <option value="">Select Complex</option>
                               <?php
                               $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                               while($buildrow = mysql_fetch_array($buildings)){ ?>
                                   <option <?php if(isset($_GET['srh_complex']) && $_GET['srh_complex'] == $buildrow['bldid']) { echo "selected"; } ?>
                                           value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                                   <?php
                               }
                               ?>
                           </select>
                       </div>
                       <div class="col">
                           <select id="floorselect" name="srh_floor" class="gj_srh_floor">
                               <option value="">Select Sub Division</option>
                           </select>
                       </div>
                       <div class="col">
                           <select id="unitselect" name="srh_unit" class="gj_srh_unit">
                               <option value="">Select Unit</option>
                           </select>

                       </div>
               <?php } ?>
           </div>
      
 </div>

 <a class="btn btn-primary" onclick="filterMode()" id="btn-filter"> Advanced Filter </a> &nbsp; &nbsp;
      <button type="submit" class="btn btn-primary gj_srh_unit_but"  style="display: none;margin-left: 5px" id="filter_btn" >Submit</button>
      <a href="<?php echo WEB_URL?>booking/checklist.php?srh_show_type=Deal" style="display: none;margin-left: 5px;height: 35px"
         id="reset_btn" class="btn btn-primary">Reset</a>
    </form>
  </div>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>

    <li><a href="<?php echo WEB_URL?>booking/checklist.php">All Leads</a></li>
    
    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
      <li class="active">Deals</li>
    <?php } else { ?>
      <li class="active">Leads</li>
    <?php } ?>
  </ol>

  <div class="topbackplusaddzzq gj_add_lead_but">
    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
      <a class="btn btn-primary gj_add_deal_buttz" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php'; ?>" data-original-title="Add Deal">Add Deal</a>
    <?php } else { ?>
      <a class="btn btn-primary gj_add_deal_buttz" align="right" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php'; ?>" data-original-title="Add Lead">Add Lead</a>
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
      <?php echo $void_info_msg; ?> </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Leads</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">
          <div class="row classforfilterserach">
            <div class="col-xs-2" style="margin-bottom:1%;">
              <!--<input placeholder="Date" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">-->
              <input placeholder="Name" class="form-control" type="text" name="datefilterforchecklist" id="datefilterforchecklist">
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
               <select name="txtagent" id="txtagent" class="form-control">
            <option value="">--Choose Agent--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option value="<?php echo $rows['floor_no'];?>"><?php echo $rows['floor_no'];?></option>
            <?php } ?>
             </select>
            </div>
             <div class="col-xs-2" style="margin-bottom:1%;">
              <input placeholder="Contact No" class="form-control" type="text" name="txtcontactno" id="txtcontactno">
            </div>
            <!--  <div class="col-xs-2" style="margin-bottom:1%;">
                <button id="searchleed">Search</button>
              </div> -->
        </div>
       
        <table class="table checklists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <!--<th><?php echo $_data['add_new_form_field_text_0'];?></th>-->
              <th></th>
              <th>Name</th>
              <!--<th>Book Id</th>-->
           <!--    <th>Position</th> -->
              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit No</th>
              <?php } ?>
              
              <?php if(isset($_GET['con_sts']) && $_GET['con_sts']=="Reserved"){ ?>
              <th>Reservation No</th>
              <th>Reserve From</th>
              <th>Reserve To</th>
              <?php } ?>

              <th>Agent</th>
              <th>Contact NO</th>
              <!-- <th>Email</th> -->
              <th>Available Credits</th>
              <!-- <th>Status</th> -->
                  <!--<th >Date</th> --->        
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
            $hs_del_qry = '';
            $hs_type_qry = '';
            $hs_sts_qry = '';
            $hs_uno_qry = '';
            $hs_cno_qry = '';
            $hs_clx_qry='';
            $hs_flr_qry='';
            $hs_unt_qry='';
            $hs_gun_qry='';
            $hs_con_sts_qry='';
            $con_sts = '';

            if(isset($_GET['con_sts']) && $_GET['con_sts']){
            } else {
              $_GET['con_sts'] = "Active";
            }

            $show_type_qry = '';
            if(isset($_GET['srh_history_type']) && $_GET['srh_history_type']){
              $hs_type_qry=" AND c.history_type='".$_GET['srh_history_type']."'";
            }

            if(isset($_GET['srh_status']) && $_GET['srh_status']){
              $hs_sts_qry=" AND a.checklist_status='".$_GET['srh_status']."'";
            }

            /*if(isset($_GET['srh_unit_no']) && $_GET['srh_unit_no']){
              $hs_uno_qry=" AND u.unit_no LIKE '%".$_GET['srh_unit_no']."%'";
            }*/

            if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
              $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
            }

            if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
              $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
            }

            if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
              $hs_unt_qry=" AND u.uid='".$_GET['srh_unit']."'";
            }

            if(isset($_GET['srh_cont_no']) && $_GET['srh_cont_no']){
              $hs_cno_qry=" AND a.checklist_contact_no LIKE '%".$_GET['srh_cont_no']."%'";
            }

            if(isset($_GET['srh_guest']) && $_GET['srh_guest']){
              $hs_gun_qry=" AND (a.guest_name LIKE '%".$_GET['srh_guest']."%' or a.checklist_name like '%".$_GET['srh_guest']."%')";
            }

            if(isset($_GET['srh_show_type']) && $_GET['srh_show_type']){
              if($_GET['srh_show_type'] == "Deal") {
                $show_type_qry=" AND a.direct_deal=1";
                // $show_type_qry=" AND c.history_status='confirmed'";
              } else {
                $show_type_qry=" AND a.direct_deal=2";
              }
            } else {
              $show_type_qry=" AND a.direct_deal=2";
            }

            if($_SESSION['login_type'] != 5) {
              $hs_del_qry=" AND a.is_delete<>1";
            }

            $current_date=date('Y-m-d');

        $result = mysql_query("SELECT a.*,b.floor_no,b.fid,u.unit_no, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building WHERE a.call_checklist_id IS NOT NULL".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry.$hs_cno_qry.$hs_del_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_gun_qry." order by a.call_checklist_id DESC");

        // echo "SELECT a.*,b.floor_no,b.fid FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checlist_his_id=a.call_checklist_id left join tbl_add_unit as u on u.uid=c.history_unit WHERE a.call_checklist_id IS NOT NULL".$hs_sts_qry.$hs_type_qry.$show_type_qry.$hs_uno_qry." order by a.call_checklist_id DESC";die;
        
        while($row = mysql_fetch_array($result)){
          $is_adj = 0;
          $result_adj = mysql_query("SELECT * FROM receipt_adjustment WHERE lead_id = ".$row['call_checklist_id']);
          if($row_adj = mysql_fetch_array($result_adj)) {
            $is_adj = 1;
          }

          $result_history = mysql_query("SELECT a.* FROM tbl_checklist_history as a 
    left join tbl_add_unit as u on u.uid=a.history_unit WHERE a.checklist_forin_id = ".$row['call_checklist_id']);
          $row_history = mysql_fetch_array($result_history);

          $row_contract= array();
          if($row_history) {
              if($_GET['con_sts']=="Active"){
                  $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c
    join contract_billing as cb on cb.contract_id=c.contract_id WHERE cb.billing_to>='$current_date' and c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                  $row_contract = mysql_fetch_array($result_contract);
              }else{
                  $result_contract = mysql_query("SELECT c.* FROM tbl_contract as c
    join contract_billing as cb on cb.contract_id=c.contract_id WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                  $row_contract = mysql_fetch_array($result_contract);
              }
          }

          $now = date('Y-m-d');
          //$now_7 = date('Y-m-d',strtotime('-7 days',strtotime($row_contract['contract_check_out'])));
          if(isset($_GET['con_sts']) && $_GET['con_sts']=="Reserved"){
            if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") { ?>
                <tr>
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="gj_deal_active">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php if($row_history['reserve_status'] == 2){echo '<span class="badge badge-pill badge-danger gj_reservecan_badge">Reserved Cancel</span>';} ?>
                  </td>
                    
                  </td>
                  <td>
                    <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php  
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = strtotime($row_contract['contract_check_out']);
                          $exp_con = $con_exp - $now_time;
                          $exp_con = round($exp_con / (60 * 60 * 24));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row_history['reservation_no']; ?>
                   </td>

                   <td>
                    <?php echo date('d-m-Y', strtotime($row_history['history_date'])); ?>

                    <p>
                      <?php  
                        if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                          $now_time = time(); // or your date as well
                          $rev_exp = strtotime($row_history['history_to_date']);
                          $exp_rev = $rev_exp - $now_time;
                          $exp_rev = round($exp_rev / (60 * 60 * 24));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_rev.' Days(s)</span>';
                        }
                      ?>
                    </p>
                   </td>

                   <td>
                    <?php echo date('d-m-Y', strtotime($row_history['history_to_date'])); ?>
                    <p>
                      <?php  
                        if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                          $rev_now = date('Y-m-d');
                          $resv_exp = date('Y-m-d',strtotime($row_history['history_to_date']));
                          if($resv_exp < $rev_now) {
                            echo '<span class="badge badge-pill badge-danger label-danger">Expired</span>';
                          }
                        }
                      ?>
                    </p>
                   </td>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                   
                  <!-- <td><?php echo $row['checklist__email']; ?></td>    -->
                  
                  <td>
                    <?php  
                      if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                        echo "$ ".$row_contract['available_credit_limit'];
                      } else {
                        echo "-----";
                      }
                    ?>
                  </td> 

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td>  
                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if($_SESSION['login_type'] == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>

                              <?php if($row_history['history_status'] != "reserved") { ?>
                              
                              <?php } else { ?>
                                <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                                <?php if($row_history['reserve_status'] == 1) { ?>
                                  <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>
                                  <?php
                                  
                                  $query = mysql_query("SELECT * FROM tbl_contract  WHERE contract_booking_id = ".$row_history['checlist_his_id'],$link);
                                  if($row = mysql_fetch_array($query)){
                                  }
                                  
                                  ?>
                                  <a <?php echo $row == false ? 'disabled' : '' ?> class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover </a>
                                <?php } else { ?>
                                  <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                                <?php } ?>

                                <?php  
                                  if(isset($row_history['history_to_date']) && $row_history['history_to_date']) {
                                    $rev_now = date('Y-m-d');
                                    $resv_exp = date('Y-m-d',strtotime($row_history['history_to_date']));
                                    if($resv_exp < $rev_now) { ?>
                                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?renew=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Renew">Renew</a>
                                    <?php }
                                  }
                                ?>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                              <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>
                            <?php }  ?>

                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                   
                  </td>  
                 
                </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Active"){
            if(($row_history['history_status'] == "confirmed") && ($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
              if(isset($row_contract['contract_check_out']) && $now <= date('Y-m-d', strtotime($row_contract['contract_check_out']))) { ?>
                <tr>
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="gj_deal_active">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php  
                      if((isset($row_contract['contract_checkin']) && $row_contract['contract_checkin']) && (isset($row_contract['contract_check_out']) && $row_contract['contract_check_out'])) {
                        $srt_con = strtotime($row_contract['contract_checkin']);
                        $end_con = strtotime($row_contract['contract_check_out']);
                        $bet_con = $end_con - $srt_con;
                        $bet_con = round($bet_con / (60 * 60 * 24));
                        if($bet_con > 0) {
                          echo '<span class="badge badge-pill badge-danger label-danger gj_labl_danger">'.$bet_con.' Days(s)</span>';
                        } else {
                          echo '<span class="badge badge-pill badge-warning label-danger gj_labl_danger">0 Days(s)</span>';
                        }

                        echo '<p>'.date('d-m-Y', strtotime($row_contract['contract_checkin'])).' - '.date('d-m-Y', strtotime($row_contract['contract_check_out'])).'</p>';
                      }
                    ?>
                  </td>
                    
                  </td>
                  <td>
                    <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php  
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = strtotime($row_contract['contract_check_out']);
                          $exp_con = $con_exp - $now_time;
                          $exp_con = round($exp_con / (60 * 60 * 24));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                        
                  <td>
                    <?php  
                      if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                        echo "$ ".$row_contract['available_credit_limit'];
                      } else {
                        echo "-----";
                      }
                    ?>
                  </td>  

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td>  
                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if($_SESSION['login_type'] == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                              <?php if($row_history['history_status'] != "reserved") { ?>
                                <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                                <?php } ?>

                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if($is_adj == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                                <?php } ?>

                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if($is_adj == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>

                                <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                                <?php if($row_history['reserve_status'] == 1) { ?>
                                  <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>

                                  <a class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                                <?php } ?>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                              <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>
                            <?php }  ?>

                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                   
                  </td>  
                 
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Generate"){
            if(!isset($row_contract['contract_check_out'])) { ?>
              <tr>
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="gj_deal_active">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                    if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                      echo "$ ".$row_contract['available_credit_limit'];
                    } else {
                      echo "-----";
                    }
                  ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                
               
                <td>  
                      <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if($_SESSION['login_type'] == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal")) { ?>
                            <?php if($row_history['history_status'] != "reserved") { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?reserved=1&id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>

                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>

                              <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a> -->

                              <?php if($row_history['reserve_status'] == 1) { ?>
                                <a class="btn btn-primary gj_reserv_cancel" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Cancel">Cancel</a>

                                <a class="btn btn-warning gj_deal_confirm" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Ready to Handover">Ready to Handover</a>
                              <?php } else { ?>
                                <a class="btn btn-primary gj_reserv_react" data-toggle="tooltip" data-chk_id="<?php echo $row_history['checlist_his_id']; ?>" href="javascript:void(0);" data-original-title="Reactivate">Reactivate</a>
                              <?php } ?>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                            <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>
                          <?php }  ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Expired"){
            if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
              if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) { ?>
                <tr>
                  <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                  <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                  <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                  <td class="label-warning gj_deal_expired">
                    <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                    <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                    <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                    <?php  
                      if((isset($row_contract['contract_checkin']) && $row_contract['contract_checkin']) && (isset($row_contract['contract_check_out']) && $row_contract['contract_check_out'])) {
                        /*$srt_con = strtotime($row_contract['contract_checkin']);
                        $end_con = strtotime($row_contract['contract_check_out']);
                        $bet_con = $end_con - $srt_con;
                        $bet_con = round($bet_con / (60 * 60 * 24));
                        if($bet_con > 0) {
                          echo '<span class="badge badge-pill badge-danger label-danger gj_labl_danger">'.$bet_con.' Days(s)</span>';
                        } else {
                          echo '<span class="badge badge-pill badge-warning label-danger gj_labl_danger">0 Days(s)</span>';
                        }*/

                        echo '<p>'.date('d-m-Y', strtotime($row_contract['contract_checkin'])).' - '.date('d-m-Y', strtotime($row_contract['contract_check_out'])).'</p>';
                      }
                    ?>
                  </td>
                    
                  </td>
                  <td>
                    <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                    <p>
                      <?php  
                        if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                          echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                        }

                        if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                          $now_time = time(); // or your date as well
                          $con_exp = strtotime($row_contract['contract_check_out']);
                          $exp_con = $con_exp - $now_time;
                          $exp_con = round($exp_con / (60 * 60 * 24));
                          echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                        }
                      ?>
                    </p>
                  </td>

                  <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                    <td>
                      <?php echo $row['complex']; ?>
                    </td>

                    <td>
                      <?php echo $row['flr_no']; ?>
                    </td>

                    <td>
                      <?php echo $row['unit_no']; ?>
                    </td>
                  <?php } ?>

                   <td>
                    <?php echo $row['floor_no']; ?>
                   </td>
                 <!--  <td>
                    <?php echo $row['checklist_position']; ?>
                   </td> -->
            
                  <td><?php echo $row['checklist_contact_no']; ?></td>
                        
                  <td>
                    <?php  
                      if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                        echo "$ ".$row_contract['available_credit_limit'];
                      } else {
                        echo "-----";
                      }
                    ?>
                  </td> 

                   <!-- <td>
                    <?php 
                    if($row['checklist_status'] == "active") {
                      // echo "Active";
                      echo '<span class="label label-success">Active</span>';
                    } else if($row['checklist_status'] == "inactive") {
                      // echo "Inactive";
                      echo '<span class="label label-danger">Expired</span>';
                    } else if($row['checklist_status'] == "on hold") {
                      // echo "Inactive";
                      echo '<span class="label label-warning">On Hold</span>';
                    } else if($row['checklist_status'] == "suspended") {
                      // echo "Inactive";
                      echo '<span class="label label-primary">Suspended</span>';
                    } else if($row['checklist_status'] == "completed") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Completed</span>';
                    } else if($row['checklist_status'] == "reserved") {
                      // echo "Inactive";
                      echo '<span class="label label-success">Reserved</span>';
                    }
                    ?>
                      
                    </td>   -->   

                  

                   <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                  
                 
                  <td>  
                        <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?edit=1&cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                         

                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                          
                   
                          

                          
                          
                          <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                          
                          <?php if($_SESSION['login_type'] == 5) { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                          <?php } else { ?>
                            <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                          <?php } ?>

                          <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                          <?php  
                            if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                                <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                                <?php } else { ?>
                                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'contract/edit_contract.php?id='.$row_history['checlist_his_id'].'&contractid='.$row_contract['contract_id']; ?>" data-original-title="View Contract">Renew Contracts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                              <?php } ?>

                              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                                <?php if($is_adj == 1) { ?>
                                  <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                                <?php } ?>
                              <?php } else { ?>
                                <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                                <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>

                              <?php } ?>
                            <?php }
                          ?>

                          <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                        <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                          
                           
                          <?php } ?>
                   
                  </td>  
                 
                </tr>
              <?php }
            }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Terminated"){
            if($row_contract['contract_extension'] == 2){ ?>
              <tr>
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="label-danger gj_deal_terminated">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                  <?php if($row_contract['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                    if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                      echo "$ ".$row_contract['available_credit_limit'];
                    } else {
                      echo "-----";
                    }
                  ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                
               
                <td>  
                      <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> -->
                      <?php } else { ?>
                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> -->
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if($_SESSION['login_type'] == 5) { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                              <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Closed"){
            if($row_contract['c_status'] == 3){ ?>
              <tr>
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td class="label-primary gj_deal_closed">
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                    if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                      echo "$ ".$row_contract['available_credit_limit'];
                    } else {
                      echo "-----";
                    }
                  ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                
               
                <td>  
                      <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if($_SESSION['login_type'] == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                              <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                 
                </td>  
               
              </tr>
            <?php }
          } else if(isset($_GET['con_sts']) && $_GET['con_sts']=="Adjust"){
            if($is_adj == 1) { ?>
              <tr>
                <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
                <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
                <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
                <td>
                  <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                  <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                  <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                  <?php if($row_contract['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                </td>
                  
                </td>
                <td>
                  <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                  <p>
                    <?php  
                      if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                        echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                      }
                    ?>
                  </p>
                </td>

                <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td>
                <?php } ?>

                 <td>
                  <?php echo $row['floor_no']; ?>
                 </td>
               <!--  <td>
                  <?php echo $row['checklist_position']; ?>
                 </td> -->
          
                <td><?php echo $row['checklist_contact_no']; ?></td>
                      
                <td>
                  <?php  
                    if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                      echo "$ ".$row_contract['available_credit_limit'];
                    } else {
                      echo "-----";
                    }
                  ?>
                </td> 

                 <!-- <td>
                  <?php 
                  if($row['checklist_status'] == "active") {
                    // echo "Active";
                    echo '<span class="label label-success">Active</span>';
                  } else if($row['checklist_status'] == "inactive") {
                    // echo "Inactive";
                    echo '<span class="label label-danger">Expired</span>';
                  } else if($row['checklist_status'] == "on hold") {
                    // echo "Inactive";
                    echo '<span class="label label-warning">On Hold</span>';
                  } else if($row['checklist_status'] == "suspended") {
                    // echo "Inactive";
                    echo '<span class="label label-primary">Suspended</span>';
                  } else if($row['checklist_status'] == "completed") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Completed</span>';
                  } else if($row['checklist_status'] == "reserved") {
                    // echo "Inactive";
                    echo '<span class="label label-success">Reserved</span>';
                  }
                  ?>
                    
                  </td>   -->   

                

                 <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
                
               
                <td>  
                      <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } else { ?>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <?php } ?>

                       

                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                        
                 
                        

                        
                        
                        <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                        
                        <?php if($_SESSION['login_type'] == 5) { ?>
                          <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                        <?php } else { ?>
                          <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                        <?php } ?>

                        <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                        <?php  
                          if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                              <?php } else { ?>
                                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                            <?php } ?>

                            <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                              <?php if($is_adj == 1) { ?>
                                <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                              <?php } ?>
                            <?php } else { ?>
                              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                              <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>

                            <?php } ?>
                          <?php }
                        ?>

                        <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                      <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                        
                         
                        <?php } ?>
                 
                </td>  
               
              </tr>
            <?php }
          } else { ?>
            <tr>
              <?php //echo 'direct_deal--'.$row['direct_deal']; ?>
              <?php //echo 'sts---'.$row_history['contract_generated_status']; ?>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php //echo $image;  ?>" /></td>-->
              <td>
                <?php if($row['checklist_hot_cold_warm']=='hot'){echo '<span class="badge badge-pill badge-danger">Hot</span>';}elseif($row['checklist_hot_cold_warm']=='warm'){echo '<span class="badge badge-pill badge-primary">Warm</span>';}elseif($row['checklist_hot_cold_warm']=='cold'){echo '<span class="badge badge-pill badge-success">Cold</span>';} ?>

                <?php // if($row['direct_deal'] == 1){echo '<span class="badge badge-pill badge-success gj_deal_badge">Deal</span>';} ?>

                <?php if($row_history['history_status'] == "reserved"){echo '<span class="badge badge-pill badge-warning gj_reserve_badge">Reserved</span>';} ?>

                <?php if($row_contract['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger gj_terminate_badge">Contract Terminated</span>';} ?>
              </td>
                
              </td>
              <td>
                <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>

                <p>
                  <?php  
                    if(isset($row_contract['contreact_ref_no']) && $row_contract['contreact_ref_no']) {
                      echo "<b><a href='".WEB_URL."contract/edit_contract.php?id=$row_history[checlist_his_id]&contractid=$row_contract[contract_id]' target='_blank'>".$row_contract['contreact_ref_no']."</a></b>";
                    }

                    if(isset($row_contract['contract_check_out']) && $row_contract['contract_check_out']) {
                      $now_time = time(); // or your date as well
                      $con_exp = strtotime($row_contract['contract_check_out']);
                      $exp_con = $con_exp - $now_time;
                      $exp_con = round($exp_con / (60 * 60 * 24));
                      echo '<span class="badge badge-pill badge-warning gj_labl_warning">'.$exp_con.' Days(s)</span>';
                    }
                  ?>
                </p>
              </td>

              <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal"){ ?>
                <td>
                  <?php echo $row['complex']; ?>
                </td>

                <td>
                  <?php echo $row['flr_no']; ?>
                </td>

                <td>
                  <?php echo $row['unit_no']; ?>
                </td>
              <?php } ?>

               <td>
                <?php echo $row['floor_no']; ?>
               </td>
             <!--  <td>
                <?php echo $row['checklist_position']; ?>
               </td> -->
        
              <td><?php echo $row['checklist_contact_no']; ?></td>
                
               <!-- <td><?php echo $row['checklist__email']; ?></td>     -->
              <td>
                <?php  
                  if(isset($row_contract['available_credit_limit']) && $row_contract['available_credit_limit']) {
                    echo "$ ".$row_contract['available_credit_limit'];
                  } else {
                    echo "-----";
                  }
                ?>
              </td>  

               <!-- <td>
                <?php 
                if($row['checklist_status'] == "active") {
                  // echo "Active";
                  echo '<span class="label label-success">Active</span>';
                } else if($row['checklist_status'] == "inactive") {
                  // echo "Inactive";
                  echo '<span class="label label-danger">Expired</span>';
                } else if($row['checklist_status'] == "on hold") {
                  // echo "Inactive";
                  echo '<span class="label label-warning">On Hold</span>';
                } else if($row['checklist_status'] == "suspended") {
                  // echo "Inactive";
                  echo '<span class="label label-primary">Suspended</span>';
                } else if($row['checklist_status'] == "completed") {
                  // echo "Inactive";
                  echo '<span class="label label-success">Completed</span>';
                } else if($row['checklist_status'] == "reserved") {
                  // echo "Inactive";
                  echo '<span class="label label-success">Reserved</span>';
                }
                ?>
                  
                </td>   -->   

              

               <!--<td  ><?php echo date("d-m-Y", strtotime($row['added_date'])); ?></td>-->
              
             
              <td>  
                    <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } else { ?>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                    <?php } ?>

                     

                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/checklisthistory.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit">Edit History</a>-->

                      
               
                      

                      
                      
                      <!--<a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/callplan.php?id='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>-->
                      
                      <?php if($_SESSION['login_type'] == 5) { ?>
                        <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>-->
                      <?php } else { ?>
                        <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="voidMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Void"><i class="fa fa-times"></i></a> -->
                      <?php } ?>

                      <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/document_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Documents">Documents</a>

                      <?php  
                        if((isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") && ($row_history['history_status'] != "reserved")) { ?>
                          <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                            <?php if($row['direct_deal'] == 1 && $row_history['contract_generated_status'] == 0){ ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>contract/generate_contract.php?id=<?php echo $row_history['checlist_his_id']; ?>" data-original-title="Generate Contract">Generate Contract</a>
                            <?php } else { ?>
                              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/booking_list_final.php?checklist_id='.$row['call_checklist_id']; ?>" data-original-title="View Contract">View Contracts</a>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_deal.php?cc_id='.$row['call_checklist_id']; ?>" data-original-title="Convert to Deal">Convert to Deal</a>
                          <?php } ?>

                          <?php if(isset($_GET['srh_show_type']) && $_GET['srh_show_type'] == "Deal") { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/invoice_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Invoices">Invoices</a>

                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Receipts">Receipts</a>

                            <?php if($is_adj == 1) { ?>
                              <a class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/adj_receipt_list.php?lead_id='.$row['call_checklist_id']; ?>" data-original-title="Adjustment Receipts">Adjustment Receipts</a>
                            <?php } ?>
                          <?php } else { ?>
                            <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/viewdetailedchecklistlead.php?id='.$row['call_checklist_id']; ?>" data-original-title="Lead History">Lead History</a>

                            <a class="btn btn-danger" data-toggle="tooltip" href="<?php echo WEB_URL.'callplan/leadcallplanview.php?lid='.$row['call_checklist_id']; ?>" data-original-title="Call Plan">Call Plan</a>

                          <?php } ?>
                        <?php }
                      ?>

                      <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'bill/viewcontractbills.php?bill_id='.$row['call_checklist_id']; ?>" data-original-title="Bills">Bills</a> -->

                    <?php if($_SESSION['login_type'] == '5' || $_SESSION['login_type'] == '9'){ ?>

                      
                       
                      <?php } ?>
               
              </td>  
             
            </tr>
          <?php } 
        } mysql_close($link); ?>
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
function deleteMemberType(Id){
  var iAnswer = confirm("Are you sure you want to delete this checklist ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>booking/checklist.php?id=' + Id + '&srh_show_type=<?php echo $srh_show_type; ?>';
  }
}

function filterMode(){
    $('#filter_1').show();
    $('#filter_btn').show();
    $('#reset_btn').show();
    $('#btn-filter').hide();
}

function voidMemberType(Id){
  var iAnswer = confirm("Are you sure, you want to void this checklist ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>booking/checklist.php?v_id=' + Id + '&srh_show_type=<?php echo $srh_show_type; ?>';
  }
}
  
  $( document ).ready(function() {
      
      
      
        $("#selectionc").change(function() {
           var c = $("#selectionc option:selected").val();
            window.location.href='?srh_history_type=&srh_status=&srh_show_type=Deal&srh_guest=&srh_cont_no=&srh_complex=&srh_floor=&srh_unit=&con_sts='+c
            
        });
      
      
  setTimeout(function() {
      $("#me").hide(700);
      $("#me_void").hide(700);
      $("#you").hide(700);
  }, 7000);

var tablecheck=$('.checklists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#datefilterforchecklist').on( 'keyup', function () {
    tablecheck
        .columns( 1 )
        .search( this.value )
        .draw();
} );

 $('#txtcontactno').on( 'keyup', function () {
    tablecheck
        .columns( 3 )
        .search( this.value )
        .draw();
} );

 $('#txtagent').on( 'change', function () {
    tablecheck
        .columns( 2 )
        .search( this.value )
        .draw();
} );

  /*$('.srh_history_type').on( 'change', function () {
      $(this).closest('form').submit();
  } );*/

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



  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
        $('#floorselect').children().not(':first').remove();
        $('#unitselect').children().not(':first').remove();
        loadFloors($(this).val());
    });

    $('body').on('change', '#floorselect', function(){
        $('#unitselect').children().not(':first').remove();
        loadUnits($(this).val());
    });

      function loadFloors(building_id){
          $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
              data: {buildid : building_id,floor:'<?php echo (!empty($_GET['srh_floor'])?$_GET['srh_floor']:0);?>'},
              success: function(data){
                  $('#floorselect').html(data);
              },
          });
      }

    function loadUnits(floor){
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            data: {floorid : floor, all : 'all',unit:'<?php echo (!empty($_GET['srh_unit'])?$_GET['srh_unit']:0);?>'},
            success: function(data){
                $('#unitselect').html(data);
            },
        });
    }

    <?php
      if(!empty($_GET['srh_complex'])){
          ?>
      loadFloors('<?php echo $_GET['srh_complex'];?>');
      <?php
      }
      if(!empty($_GET['srh_floor'])){
      ?>
      loadUnits('<?php echo $_GET['srh_floor'];?>');
      <?php
      }
      ?>

    $('body').on('click', '.gj_reserv_cancel', function(){
      var can_iAnswer = confirm("Are you sure you want to cancel this reserved deal ?");
      if(can_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'cancel'},
            success: function(data){
              if(data == 1) {
                alert('Cancelled Successfully!');
                window.location.reload();
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_reserv_react', function(){
      var can_iAnswer = confirm("Are you sure you want to Reactivate this reserved deal ?");
      if(can_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'reactivate'},
            success: function(data){
              if(data == 1) {
                alert('Reactivated Successfully!');
                window.location.reload();
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_deal_confirm', function(){
      var conf_iAnswer = confirm("Are you sure you want to Confirm this Deal ?");
      if(conf_iAnswer){
        if($(this).attr('data-chk_id')) {
          var chk_id = $(this).attr('data-chk_id');
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_deals_actions.php"; ?>',
            
            data: {chk_id : chk_id, type : 'confirm'},
            success: function(data){
              if(data == 1) {
                alert('Confirmed Successfully!');
                window.location.reload();
              } else if(data == 2) {
                alert('Unit Not Available!');
              } else {
                alert('Please Try again later!');
              }           
            },           
          });
        } else {
          alert('Whoops Something Went Wrong!');
        }
      }
    });

    $('body').on('click', '.gj_res_con_sts, .gj_act_con_sts, .gj_exp_con_sts, .gj_ter_con_sts, .gj_clo_con_sts, .gj_cng_con_sts, .gj_adj_con_sts', function(){
      if($(this).attr('data-val')) {
        $('.gj_srh_con_sts').val($(this).attr('data-val'));
        $(this).closest('form').submit();
      }
    });
  });
</script>
<?php include('../footer.php'); ?>