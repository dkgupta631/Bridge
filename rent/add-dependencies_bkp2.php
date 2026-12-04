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
$r_date = '';

$r_month = '';
$r_password = '';
$r_status = '0';
$branch_id = '';
$title = $_data['add_new_renter'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['added_renter_successfully'];
$form_url = WEB_URL . "rent/add-dependencies.php";
$id="";
$hdnid="0";
$image_rnt = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$r_tel = $r_passport_expire = $r_visa_expire = '';

if(isset($_POST['name_d'])){

$d_name = $_POST['name_d'];
$d_contact = $_POST['contact_d'];
$d_email = $_POST['email_d'];
$d_gender = $_POST['gender_d'];
$d_blood = $_POST['blood_d'];
$d_visa = $_POST['visa_d'];
$d_passport = $_POST['passport_d'];
$d_relation = $_POST['relation_d'];
$r_tel = $_POST['txtTel'];

$pass_date = str_replace('/', '-', $_POST['txtRentedPassportExpire']);
$txtRentedPassportExpire = date('Y-m-d', strtotime($pass_date));
		
$visa_date = str_replace('/', '-', $_POST['txtRentedVisaExpire']);
$txtRentedVisaExpire = date('Y-m-d', strtotime($visa_date));



	   $ridd = $_POST['hdn'];
		$image_url = uploadImage();
		if(isset($_POST['chkRStaus'])){
			$r_status = 1;
		}
		$sql = "INSERT INTO tbl_add_rent_dependencies(d_img,rid,d_name,d_contact,d_email,d_gender,d_blood,d_visa,d_pass,d_relation,d_tel,d_passport_expire,d_visa_expire) values('$image_url','$ridd','$d_name','$d_contact','$d_email','$d_gender','$d_blood','$d_visa','$d_passport','$d_relation','$r_tel','$txtRentedPassportExpire','$txtRentedVisaExpire')";

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
// echo 'Data Added Succesfully';

$url = WEB_URL . "rent/viewdependencies.php?id=".$ridd;
header("Location: $url");

} 
		else {
			//print_r($sql);
			die(mysql_error());
		}
  
	
}

//for image upload
function uploadImage(){
	if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
	  $filename = basename($_FILES['uploaded_file']['name']);
	  $ext = substr($filename, strrpos($filename, '.') + 1);
	  if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
	  	$temp = explode(".",$_FILES["uploaded_file"]["name"]);
	  	$newfilename = NewGuid() . '.' .end($temp);
		move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/uploads/' . $newfilename);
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
  <h1><?php echo 'Add Dependence';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
    <li class="active"><?php echo 'Add Dependence';?></li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent/viewdependencies.php?id=<?php echo $_GET['id']; ?>" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['add_new_renter_entry_form'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
        
      
        


<?php if(isset($_GET['id']) && $_GET['id'] != ''){ ?>

 <div class="form-group">
            <label for="name_d"><span class="errorStar">*</span>Name :</label>
            <input type="text" name="name_d" class="form-control" required="required" />
          </div>

<div class="form-group">
            <label for="contact_d"><span class="errorStar">*</span>Contact :</label>
            <input type="text" name="contact_d" class="form-control" required="required" />
          </div>

           <div class="form-group">
            <label for="email_d"><span class="errorStar">*</span>Email :</label>
            <input type="text" name="email_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtTel"><span class="errorStar">*</span>Tel :</label>
            <input type="text" name="txtTel" id="txtTel" class="form-control" required="required" />
          </div>

 <div class="form-group">
            <label for="gender_d"><span class="errorStar">*</span>Gender :</label>
            <select name="gender_d"  class="form-control" required="required">
                <option value="">--Sex--</option>
                <?php 
				  	$result_unit = mysql_query("SELECT * FROM tbl_add_sex order by m_id ASC",$link);
					while($row_unit = mysql_fetch_array($result_unit)){?>
                <option <?php if($r_month == $row_unit['m_id']){echo 'selected';}?> value="<?php echo $row_unit['month_name'];?>"><?php echo $row_unit['month_name'];?></option>
                <?php } ?>
              </select>
     
          </div>
          <div class="form-group">
            <label for="blood_d"><span class="errorStar">*</span>Blood Group :</label>
            <input type="text" name="blood_d" class="form-control" required="required" />
          </div>

          <div class="form-group">
            <label for="passport_d"><span class="errorStar">*</span>Passport :</label>
            <input type="text" name="passport_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedPassportExpire"><span class="errorStar">*</span>Passport Expiry Date :</label>
            <input type="text" name="txtRentedPassportExpire" value="<?php echo $r_passport_expire;?>" id="txtRentedPassportExpire" class="form-control datepicker" required="required" />
          </div>

          <div class="form-group">
            <label for="visa_d"><span class="errorStar">*</span>Visa :</label>
            <input type="text" name="visa_d" class="form-control" required="required" />
          </div>
		  
		  <div class="form-group">
            <label for="txtRentedVisaExpire"><span class="errorStar">*</span>Visa Expiry Date :</label>
            <input type="text" name="txtRentedVisaExpire" value="<?php echo $r_visa_expire;?>" id="txtRentedVisaExpire" class="form-control datepicker" required="required" />
          </div>

          <div class="form-group">
            <label for="relation_d"><span class="errorStar">*</span>Relation :</label>
            <input type="text" name="relation_d" class="form-control" required="required" />
          </div>



 <?php  } ?>

          <div class="form-group">
            <label for="chkRStaus"><?php echo $_data['add_new_form_field_text_14'];?> :</label>
            &nbsp;&nbsp;<br>
            <input type="checkbox" name="chkRStaus" id="chkRStaus" <?php if($r_status == '1'){echo 'checked';}?> value="<?php echo $r_status;?>" class="minimal" />
            &nbsp;&nbsp;
            <?php if($r_status == '1'){echo $_data['add_new_form_field_text_16'];} else{echo 'Click to Inactive';}?>
          </div>

            <div class="form-group clear">
            <label for="Prsnttxtarea"><?php echo $_data['add_new_form_field_text_15'];?> :</label>
            <img class="form-control" required="required" src="<?php echo $image_rnt; ?>" style="height:100px;width:100px;" id="output"/>
            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
        <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
            </span> </div>
          
          <div class="form-group fars pull-right">
          <input type="submit" value="<?php echo $button_text; ?>" name="submit" id="upload" class="upload ouis ppp"/>
          <!--  <input type="submit" name="submit" class="btn btn-primary" value="<?php echo $button_text; ?>"/>  -->
          </div>
        </div>
        <input type="hidden" value="<?php echo $_GET['id']; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div></div>





 
<?php include('../footer.php'); ?>
