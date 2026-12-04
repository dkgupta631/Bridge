<?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$r_name = '';
$rm_name = '';
$rl_name = '';
$r_email = '';
$r_contact = '';
$r_address = '';
$r_nid = '';
$r_emp ='';
$r_ecn ='';
$r_ee ='';
$r_visa = '';
$r_notes = '';
$r_dependence = '';
$r_file_name = '';
$r_reference = '';
$r_floor_no = 0;
$r_unit_no = 0;
$r_advance = '';
$r_rent_pm = '';
$r_refernce = '';
$r_date_to = '';
$r_date_from = '';
$r_date = '';
$r_month = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent_contract/rent_cont_add.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['txtRName'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		
	//	$sql = "INSERT INTO tbl_add_contract(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[txtRName]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";

		$sql = "INSERT INTO tbl_add_contract(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_emp,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,branch_id,r_reference) values('$_POST[txtRName]','$_POST[txtunit]','$_POST[template]','$_POST[cfrom]','$_POST[cto]','$_POST[cdes]','$_POST[cbill]','$_POST[crent]','$_POST[celec]','$_POST[cwater]','$_POST[cint]','$_POST[cservice]','$_POST[claundary]','$_POST[cdeposit]','$_POST[cot1]','$_POST[cd1]','$_POST[cot2]','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[cd2]')";
		

	//mysql_query($sql,$link);
		//query($sql);
 // print_r($sql);die;

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_contract/rent_cont_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	}
	else{
		
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
		$sql = "UPDATE `tbl_add_contract` SET `r_name`='".$_POST['txtRName']."',`rm_name`='".$_POST['txtunit']."',`rl_name`='".$_POST['template']."',`r_email`='".$_POST['cfrom']."',`r_contact`='".$_POST['cto']."',`r_address`='".$_POST['cdes']."',`r_emp`='".$_POST['cbill']."',`r_ee`='".$_POST['crent']."',`r_ecn`='".$_POST['celec']."',`r_nid`='".$_POST['cwater']."',`r_visa`='".$_POST['cint']."',`r_notes`='".$_POST['cservice']."',`r_dependence`='".$_POST['claundary']."',`r_file_name`='".$_POST['cdeposit']."',`r_rent_pm`='".$_POST['cot1']."',`r_date`='".$_POST['cd1']."',`r_password`='".$_POST['cot2']."',`r_reference`='".$_POST['cd2']."' WHERE rid='".$_GET['id']."'";


if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'rent_contract/rent_cont_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		$url = WEB_URL . 'rent_contract/rent_cont_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_add_contract where rid = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_name = $row['r_name'];
		$rm_name = $row['rm_name'];
		$rl_name = $row['rl_name'];
		$r_email = $row['r_email'];
		$r_contact = $row['r_contact'];
		$r_address = $row['r_address'];
		$r_emp = $row['r_emp'];
		$r_ecn = $row['r_ecn'];
		$r_ee = $row['r_ee'];
		$r_nid = $row['r_nid'];
		$r_visa = $row['r_visa'];
		$r_notes = $row['r_notes'];
		$r_dependence = $row['r_dependence'];
		$r_file_name = $row['r_file_name'];
		$r_reference = $row['r_reference'];
		$r_floor_no = $row['rl_name'];
		$r_unit_no = $row['r_unit_no'];
		$r_advance = $row['r_advance'];
		$r_rent_pm = $row['r_rent_pm'];
		$r_month = $row['r_month'];
		$r_date_to = $row['r_email'];
  $r_date = $row['r_date'];
  $r_refernce = $row['r_reference'];
  $r_date_from = $row['r_contact'];
		$r_status = $row['r_status'];
		$r_password = $row['r_password'];
		
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "rent_contract/rent_cont_add.php?id=".$_GET['id'];
	}
	
	//mysql_close($link);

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
  <h1><?php echo 'Add New Contract';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo 'Contract Information';?></li>
    <li class="active"><?php echo 'Add Contract';?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Add Contract Information';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="txtRName">Name of Renter :</label>
             <select onchange="getUnit(this.value)" name="txtRName" id="txtRName" class="form-control">
              <option value="">--<?php echo 'Renter';?>--</option>
              <?php 
            $result_floor = mysql_query("SELECT * FROM tbl_add_rent order by rid ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($r_floor_no == $row_floor['rid']){echo 'selected';}?> value="<?php echo $row_floor['r_name'];?>"><?php echo $row_floor['r_name'];?></option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="txtRMName">Unit Assigned :</label>
            <select onchange="getUnit(this.value)" name="txtunit" id="txtunit" class="form-control">
              <option value="">--<?php echo 'Unit';?>--</option>
              <?php 
           $result = mysql_query("Select f.floor_no,u.unit_no,u.uid,gd,sd,at,lt from tbl_add_unit u inner join tbl_add_floor f on f.fid = u.floor_no where u.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . " order by u.uid ASC",$link);
        while($row = mysql_fetch_array($result)){?>
              <option <?php if($r_floor_no == $row_floor['fid']){echo 'selected';}?> value="<?php echo $row['floor_no'];?>"><?php echo $row['floor_no'];?></option>
              <?php } ?>
            </select>
          </div>

        <div class="form-group">
            <label for="ddlFloorNo">Template :</label>
            <select onchange="getUnit(this.value)" name="template" id="ddlFloorNo" class="form-control">
              <option value="">--<?php echo 'Template';?>--</option>
              <?php 
            $result_floor = mysql_query("SELECT * FROM tbl_add_rent_temp order by rid ASC",$link);
          while($row_floor = mysql_fetch_array($result_floor)){?>
              <option <?php if($r_floor_no == $row_floor['rid']){echo 'selected';}?> value="<?php echo $row_floor['rid'];?>"><?php echo $row_floor['rm_name'];?></option>
              <?php } ?>
            </select>
          </div>
         

          <div class="form-group fars">
            <label for="txtREmail">Contract Description :</label>
            <textarea class="ckeditor" name="cdes" value="<?php echo $r_address;?>"><?php echo $r_address;?></textarea> 
          </div>
          
          <div class="rr">
          <div class="form-group">
            <div class="col-sm-6">
          <label for="txtRlName">Contract Period  :</label>
           <input type="text" name="cfrom" value="<?php echo $r_date_to;?>" id="txtRDate" class="form-control datepicker"/>
            </div>
            
            <div class="col-sm-6">
            <label for="txtRlName">To :</label>
            <input type="text" name="cto" value="<?php echo $r_date_from;?>" id="txtRDate" class="form-control datepicker"/>
            </div>
          </div>
</div>


          <div class="form-group">
            <label for="txtPassword">Billing Cycle (Daily /Weekly/ Bi Weekly / Monthly) :</label>
            <input type="text" name="cbill" value="<?php echo $r_emp;?>" id="txtPassword" class="form-control" />
          </div>
          <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Rent ($ per month) :</label>
            <input type="text" name="crent" value="<?php echo $r_ee;?>" id="txtRContact" class="form-control" />
          </div>
       
          <div class="form-group">
            <label for="txtRContact">Electricity ($ per Kilowatt hours/Fixed) :</label>
            <input type="text" name="celec" value="<?php echo $r_ecn;?>" id="txtRContact" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Water ($ per Cubic meter/ Fixed) :</label>
            <input type="text" name="cwater" value="<?php echo $r_nid;?>" id="txtRContact" class="form-control" />
          </div>
     
          </div>

       <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Internet ($ per rental period) :</label>
            <input type="text" name="cint" value="<?php echo $r_visa;?>" id="txtRContact" class="form-control" />
          </div>
      
      
          <div class="form-group">
            <label for="txtRContact">Service Charge ($ per rental period) :</label>
            <input type="text" name="cservice" value="<?php echo $r_notes;?>" id="txtRContact" class="form-control" />
          </div>
      
          <div class="form-group">
            <label for="txtRContact">Laundry ($ per rental period) :</label>
            <input type="text" name="claundary" value="<?php echo $r_dependence;?>" id="txtRContact" class="form-control" />
          </div>
         </div>
      
         

          <div class="form-group">
            <label for="txtRAddress">Deposit ($) :</label>
            <textarea name="cdeposit" id="txtRAddress" class="form-control wws"><?php echo $r_file_name;?></textarea>
          </div>

       <div class="rr">
          <div class="form-group">
            <label for="txtRContact">Other 1 ($ per rental period) :</label>
            <input type="text" name="cot1" value="<?php echo $r_rent_pm;?>" id="txtRContact" class="form-control" />
          </div>
 
          <div class="form-group">
            <label for="txtRContact">Description 1 ($ per rental period) :</label>
            <input type="text" name="cd1" value="<?php echo $r_date;?>" id="txtRContact" class="form-control" />
          </div>
         </div>
     

         <div class="form-group">
            <label for="chkRStaus"><?php echo 'Status';?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo 'Active';} else{echo 'Click to Inactive';}?>
          </div>


       <div class="rr">
          <div class="form-group uop">
            <label for="txtRContact">Other 2 ($ per rental period) :</label>
            <input type="text" name="cot2" value="<?php echo $r_password;?>" id="txtRContact" class="form-control" />
          </div>
       
          <div class="form-group">
            <label for="txtRContact">Description 2 ($ per rental period) :</label>
            <input type="text" name="cd2" value="<?php echo $r_refernce;?>" id="txtRContact" class="form-control" />
          </div>
      
        </div>


          <div class="form-group pull-right">
            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
        <input type="hidden" value="<?php echo $r_floor_no; ?>" name="hdnFloor"/>
        <input type="hidden" value="<?php echo $r_unit_no; ?>" name="hdnUnit"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<!--
<script type="text/javascript">
function validateMe(){
	if($("#txtRName").val() == ''){
		alert("Rented Name Required !!!");
		$("#txtRName").focus();
		return false;
	}
	if($("#txtRMName").val() == ''){
		alert("Rented Middle Required !!!");
		$("#txtRMName").focus();
		return false;
	}
	if($("#txtRLName").val() == ''){
		alert("Rented Last Required !!!");
		$("#txtRLName").focus();
		return false;
	}
	else if($("#txtREmail").val() == ''){
		alert("Email Required !!!");
		$("#txtREmail").focus();
		return false;
	}
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
		return false;
	}
	else if($("#txtRContact").val() == ''){
		alert("Contact Number Required !!!");
		$("#txtRContact").focus();
		return false;
	}
	else if($("#txtRAddress").val() == ''){
		alert("Address Required !!!");
		$("#txtRAddress").focus();
		return false;
	}
	else if($("#txtRentedNID").val() == ''){
		alert("Passport No/ ID Number !!!");
		$("#txtRentedNID").focus();
		return false;
	}
	else if($("#ddlFloorNo").val() == ''){
		alert("Agency Required !!!");
		$("#ddlFloorNo").focus();
		return false;
	}
	else if($("#txtRentPerMonth").val() == ''){
		alert("Rent Per Month Required !!!");
		$("#txtRentPerMonth").focus();
		return false;
	}
	else if($("#txtRDate").val() == ''){
		alert("Birth Date Required !!!");
		$("#txtRDate").focus();
		return false;
	}
	else{
		return true;
	}
}
</script>  -->
<?php include('../footer.php'); ?>
