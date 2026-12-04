<?php include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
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

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_buildingfloor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['did']) && $_GET['did'] != '' && $_GET['did'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);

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

  //$sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['did'];
  //mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_floor_id  = ".$_GET['did'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_floor_id = ".$_GET['did'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Sub Division List<?php //echo $_data['title'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Sub Division Information<?php //echo $_data['add_new_building_information_breadcam'];?></li>
  <li class="active">Sub Division List <?php //echo $_data['title'];?></li>
  </ol>
   <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a>  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>building/add_building_floor.php" data-original-title="Add Sub Division <?php //echo $_data['add_new_building_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php //echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo $_data['add_new_form_field_text_0'];?></th>
              <th><?php echo $_data['add_new_form_field_text_2'];?></th>
              <th><?php //echo $_data['add_new_form_field_text_1'];?> Sub Division Name</th>
              <th><?php echo $_data['add_new_form_field_text_3'];?></th>
              <th><?php  //echo $_data['add_new_form_field_text_4'];?>Square Meter</th>
              <th><?php echo $_data['add_new_form_field_text_14'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
            $branchids=$_SESSION['objLogin']['branch_id'];
            $usercondition='';
            if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
      }

      if(isset($_GET['id'])) {
        $idgetcondition = " AND a.building_id='".$_GET['id']."'";
      } else{
        $idgetcondition = "";
      }


      $result = mysql_query("SELECT a.*,b.name,c.floor_no FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid WHERE a.building_floor_id IS NOT NULL".$usercondition.$idgetcondition);

      //$result = mysql_query("SELECT a.*,b.name,c.floor_no FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid WHERE a.building_id='".$_GET['id']."' and a.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . "");
      
        //$result = mysql_query("SELECT b.*,o.* FROM tbl_add_building_info AS b INNER JOIN tbl_add_owner AS o ON b.ownername = o.ownid");
        while($row = mysql_fetch_array($result)){
          $image = WEB_URL . 'img/no_image.jpg';  
          if(file_exists(ROOT_PATH . '/img/upload/' . $row['floor_image']) && $row['floor_image'] != ''){
            $image = WEB_URL . 'img/upload/' . $row['floor_image'];
          }
        
        ?>
            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td>
        <?php echo $row['name']; ?>
        </td>
              <td><?php echo $row['floor_no']; ?></td>
              <td><?php echo $row['price']; ?></td>
              <td><?php echo $row['sqft']; ?></h3>
              <td><a class="" href="<?php echo WEB_URL;?>unit/unitlist.php?id=<?php echo $row['building_floor_id']; ?>" >View Units</a></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/viewbuilding_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> 
        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>building/edit_building_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
         <a class="btn btn-danger" data-toggle="tooltip" onClick="deletefloor(<?php echo $row['building_floor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
function deletefloor(Id){
    var iAnswer = confirm("Make sure your units also deleted?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/managefloorlist.php?did=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>