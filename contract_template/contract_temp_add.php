<?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$success = "none";
$tempname='';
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
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "contract_template/contract_temp_add.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if(isset($_POST['submit'])){
	if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Templates'",$link);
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

		$image_url = uploadImage();
	//	$sql = "INSERT INTO tbl_add_rent_temp(r_name,rm_name,rl_name,r_email,r_contact,r_address,r_ee,r_ecn,r_nid,r_visa,r_notes,r_dependence,r_file_name,r_rent_pm,r_date,r_password,r_status,image,branch_id,r_month) values('$_POST[uploaded_file]','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','$_POST[txtRContact]','$_POST[txtRAddress]','$_POST[txtEMP]','$_POST[txtECN]','$_POST[txtEE]','$_POST[txtRentedNID]','$_POST[txtRentedVISA]','$_POST[txtRentedNOTES]','$_POST[dependence]','$_POST[file_name]','$_POST[ddlFloorNo]','$_POST[txtRDate]','$r_password','$r_status','$image_url','" . $_SESSION['objLogin']['branch_id'] . "','$_POST[ddlMonth]')";

		$sql = "INSERT INTO tbl_contract_template(template_logo,template_header,template_body,template_footer,template_type,template_status,template_name) values('$image_url','$_POST[txtRMName]','$_POST[txtRLName]','$_POST[txtREmail]','sale','1','$_POST[txttemplatename]')";
		

	//mysql_query($sql,$link);
		//query($sql);

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'contract_template/contract_temp_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	} else{
		$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Templates'",$link);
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

		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
		$image_url = uploadImage();
	if($image_url == ''){
	//	$image_url = $_POST['img_exist'];
		$sql = "UPDATE `tbl_contract_template` SET `template_header`='".$_POST['txtRMName']."',`template_body`='".$_POST['txtRLName']."',`template_footer`='".$_POST['txtREmail']."',`template_name`='".$_POST['txttemplatename']."'";
		
	}
	else {
		$sql = "UPDATE `tbl_contract_template` SET `template_logo`='".$image_url."',`template_header`='".$_POST['txtRMName']."',`template_body`='".$_POST['txtRLName']."',`template_footer`='".$_POST['txtREmail']."',`template_name`='".$_POST['txttemplatename']."'";
		
	}

		
if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		mysql_close($link);
		$url = WEB_URL . 'contract_template/contract_temp_list.php?m=add';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}

		
		///////////////////////////////////////////
		$url = WEB_URL . 'contract_template/contract_temp_list.php?m=up';
		header("Location: $url");
	}

	$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
	$result = mysql_query("SELECT * FROM tbl_contract_template where template_id = '" . $_GET['id'] . "'",$link);
	while($row = mysql_fetch_array($result)){
		$r_name = $row['template_logo'];
		$rm_name = $row['template_header'];
		$rl_name = $row['template_body'];
		$r_email = $row['template_footer'];
		$tempname = $row['template_name'];
		$hdnid = $_GET['id'];
		$title = $_data['update_rent'];
		$button_text = $_data['update_button_text'];
		$successful_msg = $_data['update_renter_successfully'];
		$form_url = WEB_URL . "contract_template/contract_temp_add.php?id=".$_GET['id'];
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
  <h1><?php echo 'Add New Template';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Templates</li>
    <li class="active">ADD</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_temp/rent_temp_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_temp/rent_temp_list.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo 'Template Entry Form';?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
            
            <div class="col-md-6">
            
        	 <div class="form-group fullw">
            <label for="txttemplatename"><span class="errorStar">*</span>Template Name :</label>
            <input type="text" name="txttemplatename" value="<?php echo $tempname; ?>" id="txttemplatename" >
          </div>
          </div>
          
          
           <div class="col-md-6">
               
          <div class="form-group fullw">
            
          <?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?> 
          <label for="uploaded_file"><span class="errorStar">*</span>Header and Logo :</label>
             <input class="risp" type="file" name="uploaded_file" id="uploaded_file" />
            <input class="risp" type="hidden" name="filetest" id="filetest" value="<?php echo $r_name;?>" />
             <div><img  style="max-width:250px;" src="<?php echo WEB_URL; ?>img/upload/<?php echo $r_name;?>"></div>
           <?php  } else {?>
           <label for="uploaded_file"><span class="errorStar">*</span>Header and Logo :</label>
             <input type="file" name="uploaded_file" id="uploaded_file" />
			 <input class="risp" type="hidden" name="filetest" id="filetest" value="<?php echo $r_name;?>" />
           <?php }?>
          </div>
          
          </div>
          
            <div class="col-md-12 ">
          
          <div class="form-group fullw">
            <label for="txtRMName"><span class="errorStar">*</span>Header :</label>
            <textarea class="ckeditor" name="txtRMName" id="txtRMName"><?php echo $rm_name;?></textarea> 
          </div>
          
          </div>
          
            <div class="col-md-12 ">

           <div class="form-group fullw">
           		<h3>Note:</h3>
           		<div>Please enter the names given below with curly brackets to show the values dynamic</div>

           		<table class="notefordynamictemp">
           			<tbody>
           				<tr>
           					<td>
           						Logo image : {logo}
           					</td> 
           					<td>
           						Owner Name : {ownername}
           					</td> 
           					<td>
           						Owner Address : {owneraddress}
           					</td> 
           					        					
           				</tr>
           				<tr>
           					<td>
           						Room No : {roomno}
           					</td>   
           					<td>
           						Check In Date : {checkin}
           					</td> 
           					<td>
           						Check Out Date : {checkout}
           					</td> 
           					       					
           				</tr>
           				<tr>
           					<td>
           						Monthly Rent/Sale Price (In Numbers) : {monthlyrentinnumber}
           					</td> 
           					<td>
           						Monthly Rent/Sale Price (In Words) : {monthlyrentinwords}
           					</td>    
           				</tr>
           				<tr>
           					<td>
           						To display all Utilities : {allutility}
           					</td>   
           					<td>
           						Lessee Block content : {lessee}
           					</td> 
           					<td>
           						Contract Place : {place}
           					</td> 
           					       					
           				</tr>
           				<tr>
           					<td>
           						Contract Date : {date}
           					</td>   
           				
           					       					
           				</tr>
           			</tbody>
           		</table>

           </div>
           
           </div>
           
             <div class="col-md-12 ">

            <div class="form-group fullw">
                
            <label for="txtRlName"><span class="errorStar">*</span>Body :</label>
             <textarea class="ckeditor"  name="txtRLName" id="txtRLName" ><?php echo $rl_name;?></textarea> 
          </div>
          
          </div>
          

          <div class="col-md-12 ">

            <div class="form-group fullw">
                
            <label for="txtREmail"><span class="errorStar">*</span>Footer :</label>
            <textarea class="ckeditor" name="txtREmail" id="txtREmail" ><?php echo $r_email;?></textarea> 
          </div>
          
           </div> 

          
          
          <div class="form-group pull-right">
            <input type="submit" name="submit" class="btn btn-primary ouis vvc" value="<?php echo $button_text; ?>"/>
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

<script type="text/javascript">
function validateMe(){

if($("#filetest").val() == ''){
		if($("#uploaded_file").val() == ''){
		alert("Header and Logo Required !!!");
		$("#uploaded_file").focus();
		return false;
		}
	}

 if($("#txtRMName").val() == ''){
		alert("Header Required !!!");
		$("#txtRMName").focus();
		return false;
	}
	else if($("#txtRLName").val() == ''){
		alert("Body Required !!!");
		$("#txtRLName").focus();
		return false;
	}
	else if($("#txtREmail").val() == ''){
		alert("Footer Required !!!");
		$("#txtREmail").focus();
		return false;
	}
	else if($("#txttemplatename").val() == ''){
		alert("Name Required !!!");
		$("#txttemplatename").focus();
		return false;
	}
	
	
	
	/*
	else if($("#txtPassword").val() == ''){
		alert("Password Required !!!");
		$("#txtPassword").focus();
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
	}*/
	else{
		return true;
	}
}
</script> 
<?php include('../footer.php'); ?>
