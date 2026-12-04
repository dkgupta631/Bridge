<?php 
include('../header.php');

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_visitor.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$success = "none";
$floor_no = '';
$title = $_data['text_1'];
$button_text=$_data['save_button_text'];
$successful_msg=$_data['text_15'];
$form_url = WEB_URL . "visitor/addvisitor.php";
$id="";
$hdnid="0";
$floor_id = 0;
$unit_id = 0;
$name = '';
$mobile = '';
$address = '';
$intime = date('d-m-y h:i:s');
$outtime =  date('d-m-y h:i:s');
$xdate = '';
$branch_id = '';
$issue_date = date("Y-m-d");
$to_date = date("Y-m-d");
$complexid ='';
$visitor_description = $visitor_type = $visitor_remarks = $visitor_request = $pass_no = $closed = '';

if(isset($_POST['txtName'])){
  if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
    if($_SESSION['login_type'] != 5) {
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

  $month = date('m');
  $year = date('Y');
  
  $sql = "INSERT INTO `tbl_visitor`(issue_date,to_date,name,mobile,address,floor_id,unit_id,intime,outtime,xmonth,xyear,branch_id,visitor_description,visitor_type,visitor_remarks,visitor_request,pass_no,closed,complex_id) values('$_POST[txtIssueDate]','$_POST[txtToDate]','$_POST[txtName]','$_POST[txtMobile]','$_POST[txtAddress]','$_POST[ddlFloorNo]','$_POST[ddlUnitNo]','$_POST[txtInTime]','$_POST[txtOutTime]',$month,$year,'" . $_SESSION['objLogin']['branch_id'] . "','$_POST[visitor_description]','$_POST[visitor_type]','$_POST[visitor_remarks]','$_POST[visitor_request]','$_POST[pass_no]','$_POST[closed]','$_POST[complex]')";
  // echo $sql;die();
  mysql_query($sql,$link);
  mysql_close($link);
  $url = WEB_URL . 'visitor/visitorlist.php?m=add';
  header("Location: $url");
  
}else{
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
  if($_SESSION['login_type'] != 5) {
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

  $sql = "UPDATE `tbl_visitor` SET `issue_date`='".$_POST['txtIssueDate']."',`to_date`='".$_POST['txtToDate']."',`name`='".$_POST['txtName']."',`mobile`='".$_POST['txtMobile']."',`address`='".$_POST['txtAddress']."',`floor_id`='".$_POST['ddlFloorNo']."',`unit_id`='".$_POST['ddlUnitNo']."',`intime`='".$_POST['txtInTime']."',`outtime`='".$_POST['txtOutTime']."',`visitor_description`='".$_POST['visitor_description']."',`visitor_type`='".$_POST['visitor_type']."',`visitor_remarks`='".$_POST['visitor_remarks']."',`visitor_request`='".$_POST['visitor_request']."',`pass_no`='".$_POST['pass_no']."',`closed`='".$_POST['closed']."',`complex_id`='".$_POST['complex']."'  WHERE vid='".$_GET['id']."'";
  mysql_query($sql,$link);
  $url = WEB_URL . 'visitor/visitorlist.php?m=up';
  header("Location: $url");
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
  $result = mysql_query("SELECT * FROM tbl_visitor where vid = '" . $_GET['id'] . "'",$link);
  while($row = mysql_fetch_array($result)){
    
    $issue_date = $row['issue_date'];
    $to_date = $row['to_date'];
    $name = $row['name'];
    $mobile = $row['mobile'];
    $complexid = $row['complex_id'];
    $floor_id = $row['floor_id'];
    $unit_id = $row['unit_id'];
    $intime = $row['intime'];
    $outtime = $row['outtime'];
    $address = $row['address'];
    $hdnid = $_GET['id'];
    $title = $_data['text_16'];
    $button_text=$_data['update_button_text'];
    $successful_msg=$_data['text_17'];
    $visitor_description=$row['visitor_description'];
    $visitor_type=$row['visitor_type'];
    $visitor_remarks=$row['visitor_remarks'];
    $visitor_request=$row['visitor_request'];
    $pass_no=$row['pass_no'];
    $closed=$row['closed'];
    $form_url = WEB_URL . "visitor/addvisitor.php?id=".$_GET['id'];

  }
  
  //mysql_close($link);

} 
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>visitor/visitorlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtFloor"><?php echo 'From Date';?> : <span style="color: red">*</span></label>
            <input type="date" name="txtIssueDate" value="<?php echo $issue_date;?>" id="txtIssueDate" class="form-control " />
          </div>
          
           <div class="form-group">
            <label for="txtFloor"><?php echo 'To Date';?> : <span style="color: red">*</span></label>
            <input type="date" name="txtToDate" value="<?php echo $to_date;?>" id="txtIssueDatec" class="form-control " />
          </div>
          
      <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_6'];?> : <span style="color: red">*</span></label>
            <input type="text" name="txtName" value="<?php echo $name;?>" id="txtFloor" class="form-control" />
          </div>
      <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_7'];?> : <span style="color: red">*</span></label>
            <input type="text" name="txtMobile" value="<?php echo $mobile;?>" id="txtFloor" class="form-control" />
          </div>
      <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_8'];?> :</label>
            <textarea name="txtAddress" class="form-control wws" id="txtAddress"><?php echo $address; ?></textarea>
          </div>


          <div class="form-group">
            <label for="ddlbuilding">Complex : <span style="color: red">*</span></label>
            <!-- <select onchange="getUnitReport(this.value)" name="complex" id="complex" class="form-control"> -->
            <select name="complex" id="complex" class="form-control">
              <option value="">--Select--</option>
              <?php 
            $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
          while($row_cpomplex = mysql_fetch_array($result_complex)){?>
              <option <?php if($complexid == $row_cpomplex['bldid']){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
              <?php } ?>
            </select>
          </div>


      <div class="form-group">
            <label for="ddlFloorNo">Subdivision : <span style="color: red">*</span></label>
            <!-- <select onchange="getUnitReport(this.value)" name="ddlFloorNo" id="ddlFloorNo" class="form-control"> -->
            <select name="ddlFloorNo" id="ddlFloorNo" class="form-control">
              <option value="">--<?php echo $_data['text_10'];?>--</option>
              <?php 
              if($complexid!=''){
            $result_floor = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$complexid."'  order by tbl_building_floor.building_floor_id ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($floor_id == $row_floor['building_floor_id']){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id'];?>"><?php echo $row_floor['floor_no'];?></option>
              <?php } } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="ddlUnitNo"><?php echo $_data['text_11'];?> : <span style="color: red">*</span></label>
            <select name="ddlUnitNo" id="ddlUnitNo" onchange="getOwnerInfo(this.value);" class="form-control">
              <option value="">--<?php echo $_data['text_12'];?>--</option>
              <?php 
              if($floor_id!=''){
            $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$unit_id."' order by uid ASC",$link);
          while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if($unit_id == $row_unit['uid']){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>
              <?php } } ?>
            </select>
          </div>
      <div class="form-group vip">
            <label for="txtFloor"><?php echo $_data['text_13'];?> : <span style="color: red">*</span></label>
            <input class="time" type="text" name="txtInTime" value="<?php  echo $intime;?>" id="txtInTime" class="form-control datetime" />
          </div>
      <div class="form-group vip">
            <label for="txtFloor"><?php echo $_data['text_14'];?> : <span style="color: red">*</span></label>
            <input class="time" type="text" name="txtOutTime" value="<?php echo $outtime;?>" id="txtOutTime" class="form-control datetime" />
          </div>
      
      <div class="form-group vip">
            <label for="visitor_description">Visitor Description :</label>
            <textarea class="form-control" name="visitor_description"><?php echo $visitor_description;?></textarea>
          </div>
      
      <div class="form-group vip">
        <?php $visitor_types = array('guest','maintenance','service provider','rental'); ?>
            <label for="visitor_type">Visitor Type :</label>
            <select name="visitor_type" class="form-control">
        <?php if(count($visitor_types) > 0): ?>
          <?php foreach($visitor_types as $type): ?>
            <option value="<?= $type ?>" <?php if($visitor_type == $type) echo 'selected'; ?>><?= ucwords($type) ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
          </div>
      
      <div class="form-group vip">
            <label for="visitor_remarks">Visitor Remarks :</label>
            <textarea class="form-control" name="visitor_remarks"><?php echo $visitor_remarks;?></textarea>
          </div>
      
      <div class="form-group vip">
            <label for="visitor_request">Visitor Request :</label>
            <textarea class="form-control" name="visitor_request"><?php echo $visitor_request;?></textarea>
          </div>
      
      <div class="form-group vip">
            <label for="pass_no">Pass No :</label>
            <input type="text" name="pass_no" value="<?php echo $pass_no;?>" id="pass_no" class="form-control" />
          </div>
      
      <div class="form-group vip">
        <?php $closed_array = array('no','yes'); ?>
            <label for="pass_no">Closed :</label>
            <select name="closed" class="form-control">
        <?php if(count($closed_array) > 0): ?>
          <?php foreach($closed_array as $close): ?>
            <option value="<?= $close ?>" <?php if($closed == $close) echo 'selected'; ?>><?= ucwords($close) ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
          </div>
          
          
          <!--<div class="form-group vip">-->
          <!--  <label for="visitor_remarks">Vehicle Type :</label>-->
          <!--  <select id="vehicle_type" name="vehicle_type" class="form-control">-->
          <!--      <option value="">Select Vehicle</option>-->
          <!--      <option value="two_wheeler">Two Wheeler</option>-->
          <!--      <option value="four_wheeler">Four Wheeler</option>-->
          <!--      <option value="carriage_vehicle">Carriage Vehicle </option>-->
          <!--  </select>-->
          <!--</div>-->
          
          
          <!--<div class="form-group vip">-->
          <!--  <label for="visitor_remarks">Vehicle No :</label>-->
          <!--  <textarea class="form-control" name="visitor_remarks"></textarea>-->
          <!--</div>-->
          
          <!--<div class="form-group vip">-->
          <!--  <label for="visitor_remarks">Parking Slot :</label>-->
          <!--   <select id="vehicle_type" name="vehicle_type" class="form-control">-->
          <!--      <option value="">Select Slot</option>-->
                
          <!--  </select>-->
          <!--</div>-->
      
          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->


<script>

  $(document).ready(function(){
        $('body').on('change', '#complex', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#ddlFloorNo').html(data);
           
          },
         
        });
        });


         $('body').on('change', '#ddlFloorNo', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data){
            $('#ddlUnitNo').html(data);
           
          },
         
        });
        });




      });

</script>

<?php include('../footer.php'); ?>
