<?php 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Stage Types'",$link);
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

  $cods ='';
  $names='';
  $order = '';
  $types='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "leadhistorysetting/leadhistory_main_stage.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['submitmainstage'])){
    if($_POST['hdnSpid'] == '0'){
    if($_SESSION['login_type'] != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Stage Types'",$link);
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['add'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
  $sql="INSERT INTO `tbl_main_category_lead_history`(`his_cat_name`,`his_cat_code`,`type`,mainstage_order) VALUES ('$_POST[txtnames]','$_POST[txtcode]','$_POST[txtstagetype]','$_POST[txtorder]')";  
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        $url = WEB_URL . 'leadhistorysetting/leadhistory_main_stage.php?m=add';
        header("Location: $url");
    }
else{
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Stage Types'",$link);
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['edit'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
  $sql_update="UPDATE `tbl_main_category_lead_history` set his_cat_name = '$_POST[txtnames]',his_cat_code = '$_POST[txtcode]',type = '$_POST[txtstagetype]',mainstage_order = '$_POST[txtorder]' where his_cat_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'leadhistorysetting/leadhistory_main_stage.php?m=up';
        header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM tbl_main_category_lead_history where his_cat_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $types=$row['type'];
      $cods =$row['his_cat_code'];
      $names=$row['his_cat_name'];
      $order = $row['mainstage_order'];
      $button_text = $_data['update_button_text'];
      $form_url = WEB_URL . "leadhistorysetting/leadhistory_main_stage.php?id=".$_GET['spid'];
      $hval = $row['his_cat_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Main Stage Settings</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Main Stage Setting</li>
  </ol>
  
   <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_main_stage.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
   
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body outercontainercustomise">
           
            <div class="form-group">
          <label for="txtFSqft">Type</label>
            <select class="form-control" name="txtstagetype" id="txtstagetype" required="" >
              <option value="">
                --SELECT--
              </option>
              <option value="rental" <?php if($types=='rental'){ echo 'selected'; } ?> >
                Rental
              </option>
              <option value="deal" <?php if($types=='deal'){ echo 'selected'; } ?>>
                Deal
              </option>
            </select>
          </div>
      
          <div class="form-group">
            <label for="txtcode">Code :</label>
            <input type="text" name="txtcode" value="<?php echo $cods;?>" id="txtcode" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtnames">Name :</label>
            <input type="text" name="txtnames" value="<?php echo $names;?>" id="txtnames" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtnames">Order :</label>
            <input type="text" name="txtorder" value="<?php echo $order;?>" id="txtorder" class="form-control" />
          </div>
          <div class="form-group fars buttonrightclass">
            <input type="submit" name="submitmainstage" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
      &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/member_type_setup.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="btn btn-primary ouis ppp ggis"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
       
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && $_GET['delid'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Stage Types'",$link);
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

    $sqlx= "DELETE FROM `tbl_main_category_lead_history` WHERE his_cat_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_5'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_6'];
}
?>      
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
            <?php echo $_data['text_7'];?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                     <th>Stage type</th>
                    <th>Stage code</th>
                    <th>Stage Name</th>
                    <th>Order</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * FROM tbl_main_category_lead_history order by type DESC ",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['type']; ?></td>
          <td><?php echo $row['his_cat_code']; ?></td>
          <td><?php echo $row['his_cat_name']; ?></td>
          <td><?php echo $row['mainstage_order']; ?></td>
                    <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>leadhistorysetting/leadhistory_main_stage.php?spid=<?php echo $row['his_cat_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['his_cat_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteMemberType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Member Type ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>leadhistorysetting/leadhistory_main_stage.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
