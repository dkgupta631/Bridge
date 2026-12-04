<?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_owner.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$o_name = '';
$o_email = '';
$o_contact = '';
$o_pre_address = '';
$o_per_address = '';
$o_nid = '';
$o_nid_expire_date = $o_passport = $o_passport_expire = $o_visa = $o_visa_expire = $o_note = $o_remark = '';
$o_password = '';
$owner_unit = '';
$branch_id = '';
$o_cmp = '';
$o_unit = '';
$r_status = '0';
$title = $_data['add_new_owner'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_owner_successfully'];
$form_url = WEB_URL . "owner/addowner.php";
$id="";
$hdnid="0";
$image_own = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();

if(isset($_POST['txtOwnerName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
	$o_password = $_POST['txtPassword'];
	$image_url = uploadImage();
	
	$nid_date = str_replace('/', '-', $_POST['txtOwnerNIDExpireDate']);
	$txtOwnerNIDExpireDate = date('Y-m-d', strtotime($nid_date));
	
	$pass_date = str_replace('/', '-', $_POST['txtOwnerPassportExpire']);
	$txtOwnerPassportExpire = date('Y-m-d', strtotime($pass_date));
	
	$visa_date = str_replace('/', '-', $_POST['txtOwnerVisaExpire']);
	$txtOwnerVisaExpire = date('Y-m-d', strtotime($visa_date));

	$sql = "INSERT INTO tbl_add_owner(o_name,o_email, o_contact, o_cmp, o_unit, o_pre_address,o_per_address,o_nid,o_password,image,branch_id,o_nid_expire_date,o_passport,o_passport_expire,o_visa,o_visa_expire,o_note,o_remark) values('$_POST[txtOwnerName]','$_POST[txtOwnerEmail]','$_POST[txtOwnerContact]','$_POST[o_cmp]','$_POST[o_unit]','$_POST[txtOwnerPreAddress]','$_POST[txtOwnerPerAddress]','$_POST[txtOwnerNID]','$o_password','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$txtOwnerNIDExpireDate','$_POST[txtOwnerPassport]','$txtOwnerPassportExpire','$_POST[txtOwnerVisa]','$txtOwnerVisaExpire','$_POST[txtOwnerNote]','$_POST[txtOwnerRemark]')";
	mysql_query($sql,$link);
	 $last_id = mysql_insert_id();
	  if(isset($_POST['ChkOwnerUnit'])){   /*if open */
		foreach ($_POST['ChkOwnerUnit'] as $value) {   /*foreach open */
			$sql_unit="INSERT INTO `tbl_add_owner_unit_relation`(owner_id,unit_id) VALUES($last_id,$value)";
			mysql_query($sql_unit,$link);	 
		}  /* foreach close */
	  }  /* if close */
	  else {
			echo "No results";  
	  }

	mysql_close($link);
	$url = WEB_URL . 'owner/ownerlist.php?m=add';
	header("Location: $url");
	
}
else{
	$image_url = uploadImage();
	if($image_url == ''){
		$image_url = $_POST['img_exist'];
	}
	
	$nid_date = str_replace('/', '-', $_POST['txtOwnerNIDExpireDate']);
	$txtOwnerNIDExpireDate = date('Y-m-d', strtotime($nid_date));
	
	$pass_date = str_replace('/', '-', $_POST['txtOwnerPassportExpire']);
	$txtOwnerPassportExpire = date('Y-m-d', strtotime($pass_date));
	
	$visa_date = str_replace('/', '-', $_POST['txtOwnerVisaExpire']);
	$txtOwnerVisaExpire = date('Y-m-d', strtotime($visa_date));

	$sql = "UPDATE `tbl_add_owner` SET `o_name`='".$_POST['txtOwnerName']."',`o_email`='".$_POST['txtOwnerEmail']."',`o_password`='".$_POST['txtPassword']."',`o_contact`='".$_POST['txtOwnerContact']."',`o_cmp`='".$_POST['o_cmp']."',`o_unit`='".$_POST['o_unit']."',`o_pre_address`='".$_POST['txtOwnerPreAddress']."',`o_per_address`='".$_POST['txtOwnerPerAddress']."',`o_nid`='".$_POST['txtOwnerNID']."',`image`='".$image_url."',`o_nid_expire_date`='".$txtOwnerNIDExpireDate."',`o_passport`='".$_POST['txtOwnerPassport']."',`o_passport_expire`='".$txtOwnerPassportExpire."',`o_visa`='".$_POST['txtOwnerVisa']."',`o_visa_expire`='".$txtOwnerVisaExpire."',`o_note`='".$_POST['txtOwnerNote']."',`o_remark`='".$_POST['txtOwnerRemark']."' WHERE ownid='".$_GET['id']."'";
	mysql_query($sql,$link);
	if(isset($_POST['ChkOwnerUnit'])){  /* if open */
		$sql_unit= "DELETE FROM `tbl_add_owner_unit_relation` WHERE owner_id = ".$_GET['id'];
		mysql_query($sql_unit,$link);
		foreach ($_POST['ChkOwnerUnit'] as $value) {  /* foreach open */
			$sql_unit="INSERT INTO `tbl_add_owner_unit_relation`(owner_id,unit_id) VALUES('$_GET[id]',$value)";
			mysql_query($sql_unit,$link);
		}  /* foreach close */
	  } /* if close */
	  else {
			$sql_unit= "DELETE FROM `tbl_add_owner_unit_relation` WHERE owner_id = ".$_GET['id'];
			mysql_query($sql_unit,$link); 
	  }
	$url = WEB_URL . 'owner/ownerlist.php?m=up';
	header("Location: $url");
}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_owner where ownid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		
		$o_name = $row['o_name'];
		$o_email = $row['o_email'];
		$o_contact = $row['o_contact'];
		$o_cmp = $row['o_cmp'];
		$o_unit = $row['o_unit'];
		$o_pre_address = $row['o_pre_address'];
		$o_per_address = $row['o_per_address'];
		$o_password = $row['o_password'];
		$o_nid = $row['o_nid'];
		$o_nid_expire_date = date('d/m/Y',strtotime($row['o_nid_expire_date']));
		$o_passport = $row['o_passport'];
		$o_passport_expire = date('d/m/Y',strtotime($row['o_passport_expire']));
		$o_visa = $row['o_visa'];
		$o_visa_expire = date('d/m/Y',strtotime($row['o_visa_expire']));
		$o_note = $row['o_note'];
		$o_remark = $row['o_remark'];
		

		if($row['image'] != ''){
			$image_own = WEB_URL . 'img/upload/' . $row['image'];
			$img_track = $row['image'];
		}
		$hdnid = $_GET['id'];
		$title = 'Update Owner';
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_owner_successfully'];
		$form_url = WEB_URL . "owner/addowner.php?id=".$_GET['id'];
	}
	$result_unit = mysql_query("SELECT unit_id FROM tbl_add_owner_unit_relation where owner_id = '" . $_GET['id'] . "'",$link);
	while($row_unit = mysql_fetch_array($result_unit)){
		array_push($rowx_unit,$row_unit['unit_id']);
	}
	//mysql_close($link);

}
//for image upload
function uploadImage(){
	if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
	  $filename = basename($_FILES['uploaded_file']['name']);
	  $ext = substr($filename, strrpos($filename, '.') + 1);
	  if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
	  	$temp = explode(".",$_FILES["uploaded_file"]["name"]);
	  	$newfilename = NewGuid() . '.' .end($temp);
		move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
		return $newfilename;
	  }
	  else{
	  	return '';
	  }
	}
	return '';
}
function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        substr($s,0,8) . '-' . 
        substr($s,8,4) . '-' . 
        substr($s,12,4). '-' . 
        substr($s,16,4). '-' . 
        substr($s,20); 
    return $guidText;
}	
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $_data['add_new_owner'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>/dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_owner_information_breadcam'];?></li>
    <li class="active"><?php echo $_data['add_new_owner_breadcam'];?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>owner/ownerlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <!--<h3 class="box-title"><!--?php echo $_data['add_new_owner_entry_form'];?></h3>-->
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtOwnerName"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_1'];?> :</label>
            <input type="text" name="txtOwnerName" value="<?php echo $o_name;?>" id="txtOwnerName" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtOwnerEmail"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_2'];?> :</label>
            <input type="text" name="txtOwnerEmail" value="<?php echo $o_email;?>" id="txtOwnerEmail" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtPassword"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_3'];?> :</label>
            <input type="text" name="txtPassword" value="<?php echo $o_password;?>" id="txtPassword" class="form-control" />
          </div>
          <div class="form-group">
            <label for="txtOwnerContact"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_4'];?> :</label>
            <input type="text" name="txtOwnerContact" value="<?php echo $o_contact;?>" id="txtOwnerContact" class="form-control" />
          </div>

 <div class="form-group">
            <label for="txtOwnerContact"><?php echo 'Owner Company';?> :</label>
            <input type="text" name="o_cmp" value="<?php echo $o_cmp;?>" id="o_cmp" class="form-control" />
          </div>
          

          <div class="form-group">
            <label for="txtOwnerPreAddress"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_5'];?> :</label>
            <textarea name="txtOwnerPreAddress" id="txtOwnerPreAddress" class="form-control"><?php echo $o_pre_address;?></textarea>
          </div>
          <div class="form-group">
            <label for="txtOwnerPerAddress"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_6'];?> :</label>
            <textarea name="txtOwnerPerAddress" id="txtOwnerPerAddress" class="form-control"><?php echo $o_per_address;?></textarea>
          </div>
          <div class="form-group">
            <label for="txtOwnerNID"><span class="errorStar">*</span><?php echo $_data['add_new_form_field_text_7'];?> :</label>
            <input type="text" name="txtOwnerNID" value="<?php echo $o_nid;?>" id="txtOwnerNID" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerNIDExpireDate"><?php echo $_data['add_new_form_field_text_10'];?> :</label>
            <input type="text" name="txtOwnerNIDExpireDate" value="<?php echo $o_nid_expire_date;?>" id="txtOwnerNIDExpireDate" class="form-control datepicker" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerPassport"><?php echo $_data['add_new_form_field_text_11'];?> :</label>
            <input type="text" name="txtOwnerPassport" value="<?php echo $o_passport;?>" id="txtOwnerPassport" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerPassportExpire"><?php echo $_data['add_new_form_field_text_12'];?> :</label>
            <input type="text" name="txtOwnerPassportExpire" value="<?php echo $o_passport_expire;?>" id="txtOwnerPassportExpire" class="form-control datepicker" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerVisa"><?php echo $_data['add_new_form_field_text_13'];?> :</label>
            <input type="text" name="txtOwnerVisa" value="<?php echo $o_visa;?>" id="txtOwnerVisa" class="form-control" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerVisaExpire"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            <input type="text" name="txtOwnerVisaExpire" value="<?php echo $o_visa_expire;?>" id="txtOwnerVisaExpire" class="form-control datepicker" />
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerNote"><?php echo $_data['add_new_form_field_text_15'];?> :</label>
			<textarea name="txtOwnerNote" id="txtOwnerNote" class="form-control"><?php echo $o_note;?></textarea>
          </div>
		  
		  <div class="form-group">
            <label for="txtOwnerRemark"><?php echo $_data['add_new_form_field_text_16'];?> :</label>
			<textarea name="txtOwnerRemark" id="txtOwnerRemark" class="form-control"><?php echo $o_remark;?></textarea>
          </div>
		  
          <div class="form-group hars ">
            <label for="ChkOwnerUnit"><?php echo 'Owner Unit';?> :</label>
            <div style="height:34px;border:solid 1px #ccc;overflow:auto;display: flex;background: -webkit-gradient(linear, left top, left 25, from(#a8a4a454), color-stop(4%, #b0acaca6), to(#ffffff));">
              <?php 
				  	$result_unit = mysql_query("SELECT *,f.floor_no as fl_floor FROM tbl_add_unit u inner join tbl_add_floor f on u.floor_no = f.fid order by u.unit_no ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
              <div class="ops" style="margin-left:.7%;">
                <label>
                <input class="" type="checkbox" <?php if(!empty($rowx_unit)){if(in_array($row_unit['uid'],$rowx_unit)){echo 'checked';} }?> value="<?php echo $row_unit['uid'];?>" name="ChkOwnerUnit[]" id="ChkOwnerUnit[]" />
                <?php echo $row_unit['unit_no']; ?>&nbsp;<?php echo '('.$row_unit['fl_floor'].')'; ?> </label>
              </div>
              <?php } ?>
            </div>
          </div>

<!--<div class="form-group">&nbsp;</div>-->
          <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp; <br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>


          <div class="form-group clear">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_9'];?> :</label>
            <img class="form-control" src="<?php echo $image_own; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
          <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
          <div class="form-group fars pull-right">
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
	if($("#txtOwnerName").val() == ''){
		alert("Owner Name Required !!!");
		$("#txtOwnerName").focus();
		return false;
	}
	else if($("#txtOwnerEmail").val() == ''){
		alert("Email Required !!!");
		$("#txtOwnerEmail").focus();
		return false;
	}
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
		return false;
	}
	else if($("#txtOwnerContact").val() == ''){
		alert("Contact Number Required !!!");
		$("#txtOwnerContact").focus();
		return false;
	}
	else if($("#txtOwnerPreAddress").val() == ''){
		alert("Present Address Required !!!");
		$("#txtOwnerPreAddress").focus();
		return false;
	}
	else if($("#txtOwnerPerAddress").val() == ''){
		alert("Permanent Address Required !!!");
		$("#txtOwnerPerAddress").focus();
		return false;
	}
	else if($("#txtOwnerNID").val() == ''){
		alert("NID Required !!!");
		$("#txtOwnerNID").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>
<?php include('../footer.php'); ?>
