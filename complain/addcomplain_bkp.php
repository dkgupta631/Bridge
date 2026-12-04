<?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_complain.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$c_title = '';
$c_description = '';
$c_date = '';
$u_no = '';
$u_at = '';
$u_re = '';
$u_dp = '';
$u_gc = '';
$c_aid = '';
$c_month = '';
$c_year = '';
$c_userid = '';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_8'];
$form_url = WEB_URL . "complain/addcomplain.php";
$id="";
$hdnid="0";

if(isset($_POST['txtCTitle'])){

	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
	$sql = "INSERT INTO tbl_add_complain(c_title,c_description,c_date,c_month,c_year,c_un,c_at,c_re,c_dp,c_gc,branch_id,c_aid) values('$_POST[txtCTitle]','$_POST[txtCDescription]','$_POST[txtCDate]','$_POST[month]','$_POST[year]','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[txtdp]','$_POST[txtgc]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlFloorNo]')";
	//echo $sql;
	//die();

  if(mysql_query($sql,$link)){
    //update unit status
  mysql_close($link);
  $url = WEB_URL . 'complain/complainlist.php?m=add';
  header("Location: $url");

}
    else {
      //print_r($sql);
      die(mysql_error());
    }
  
	
	
}
else{
	$sql = "UPDATE `tbl_add_complain` SET `c_title`='".$_POST['txtCTitle']."',`c_description`='".$_POST['txtCDescription']."',`c_date`='".$_POST['txtCDate']."',`c_un`='".$_POST['txtUN']."',`c_at`='".$_POST['txtat']."',`c_re`='".$_POST['txtre']."',`c_dp`='".$_POST['txtdp']."',`c_gc`='".$_POST['txtgc']."',`c_aid`='".$_POST['ddlFloorNo']."' WHERE complain_id='".$_GET['id']."'";

  
	//echo $sql;
	//die();

   if(mysql_query($sql,$link)){
    //update unit status
  $url = WEB_URL . 'complain/complainlist.php?m=up';
  header("Location: $url");

}
    else {
      //print_r($sql);
      die(mysql_error());
    }


}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_complain where complain_id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		
		$c_title = $row['c_title'];
		$c_description = $row['c_description'];
		$c_date = $row['c_date'];
     $c_month = $row['c_month'];
        $c_year = $row['c_year'];
		$u_no = $row['c_un'];
		$u_at = $row['c_at'];
		$u_re = $row['c_re'];

		$u_dp = $row['c_dp'];
		$c_aid = $row['c_aid'];
		$u_gc = $row['c_gc'];
		$hdnid = $_GET['id'];
		$title = $_data['text_1_1'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['text_9'];
		$form_url = WEB_URL . "complain/addcomplain.php?id=".$_GET['id'];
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
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>complain/complainlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtCTitle"><?php echo $_data['text_5'];?> <span style="color:red;">*</span> :</label>
            <input type="text" name="txtCTitle" value="<?php echo $c_title;?>" id="txtCTitle" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtCDescription"><?php echo $_data['text_6'];?> <span style="color:red;">*</span> :</label>
            <textarea name="txtCDescription" id="txtCDescription" class="form-control wws"><?php echo $c_description;?></textarea>
          </div>
          <div class="form-group">
            <label for="txtCDate"><?php echo $_data['text_7'];?> <span style="color:red;">*</span> :</label>
            <input type="text" name="txtCDate" value="<?php echo $c_date;?>" id="txtCDate" class="form-control datepicker"/>
          </div>

          <div class="form-group">
            <label for="txtCDate"><?php echo 'Month';?> <span style="color:red;">*</span> :</label>
            <select onchange="getUnit(this.value)" name="month" id="month" class="form-control">
              <option value="">--<?php echo 'Month';?>--</option>
              <?php 
            $result_floor = mysql_query("SELECT * FROM tbl_add_month_setup order by m_id ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($c_month == $row_floor['m_id']){echo 'selected';}?> value="<?php echo $row_floor['m_id'];?>"><?php echo $row_floor['month_name'];?></option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="txtCDate"><?php echo 'Year';?> <span style="color:red;">*</span> :</label>
            <select onchange="getUnit(this.value)" name="year" id="Year" class="form-control">
              <option value="">--<?php echo 'Year';?>--</option>
              <?php 
            $result_floor = mysql_query("SELECT * FROM tbl_add_year_setup order by y_id ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($c_year == $row_floor['y_id']){echo 'selected';}?> value="<?php echo $row_floor['y_id'];?>"><?php echo $row_floor['xyear'];?></option>
              <?php } ?>
            </select>
          </div>
           
           <div class="form-group">
            <label for="txtUN"><?php echo 'Unit No';?> :</label>
            <input type="text" name="txtUN" value="<?php echo $u_no;?>" id="txtUN" class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txtat"><?php echo 'Action Taken';?>  :</label>
            <input type="text" name="txtat" value="<?php echo $u_at;?>" id="txtat" class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txtre"><?php echo 'Resolved (Yes / No)';?> :</label>
            <input type="text" name="txtre" value="<?php echo $u_re;?>" id="txtre" class="form-control"/>
          </div>

 <div class="form-group">
            <label for="ddlFloorNo">Area :</label>
            <select onchange="getUnit(this.value)" name="ddlFloorNo" id="ddlFloorNo" class="form-control">
              <option value="">--<?php echo 'Area';?>--</option>
              <?php 
				  	$result_floor = mysql_query("SELECT * FROM tbl_add_area order by fid ASC",$link);
					while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($c_aid == $row_floor['fid']){echo 'selected';}?> value="<?php echo $row_floor['fid'];?>"><?php echo $row_floor['floor_no'];?></option>
              <?php } ?>
            </select>
          </div>
         
         <div class="form-group">
            <label for="txtdp"><?php echo 'Department';?>  :</label>
            <input type="text" name="txtdp" value="<?php echo $u_dp;?>" id="txtdp" class="form-control"/>
          </div>

          <div class="form-group">
            <label for="txtgc"><?php echo 'General Comments';?>  :</label>
            <input type="text" name="txtgc" value="<?php echo $u_gc;?>" id="txtgc" class="form-control"/>
          </div>


          <div class="form-group pull-right">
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
<script type="text/javascript">
function validateMe(){
	if($("#txtCTitle").val() == ''){
		alert("Title is Required !!!");
		$("#txtCTitle").focus();
		return false;
	}
	else if($("#txtCDescription").val() == ''){
		alert("Description is Required !!!");
		$("#txtCDescription").focus();
		return false;
	}
	else if($("#txtCDate").val() == ''){
		alert("Date is  Required !!!");
		$("#txtCDate").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>
<?php include('../footer.php'); ?>
