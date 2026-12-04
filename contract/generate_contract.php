<?php 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$image_emp = WEB_URL . 'img/no_image.jpg';


$contract_created_by = 0;
$contract_created_user_type = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $contract_created_by = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $contract_created_user_type = $_SESSION['login_type'];
}

// $pay_med = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund');

$pay_med='<option value=""> Select Payment Method</option>';
$con_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
while($con_pm_row = mysql_fetch_array($con_pm_result)){
	$pay_med.='<option value="'.$con_pm_row['mode_name'].'"> '.$con_pm_row['mode_name'].' </option>';
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

$reserved = 2;
if(isset($_GET['reserved'])) {
	$reserved = 1;
}

if(isset($_POST['submitcontract'])){
	if(isset($_POST['booking_id']) && $_POST['booking_id'] != null){
		
		$userid = 0;

		if(isset($_POST['owner_id_new']) && $_POST['owner_id_new']) { } else {
			$_POST['owner_id_new'] = 0;
		}
			
		//upload attachments
		if(isset($_FILES['witness_document'])){
			$file	=	$_FILES['witness_document'];
			$witness_document	=	upload_file($file, '../uploads/contract/');
			
		}
		
		if(isset($_FILES['contract_document'])){
			$file2	=	$_FILES['contract_document'];
			$contract_document	=	upload_file($file2, '../uploads/contract/');
		}

		$last_con_id ='';

		$last_con_id_res = mysql_query("SELECT * FROM tbl_contract Order By contract_id DESC LIMIT 1",$link);
	    if($last_con_id_row = mysql_fetch_array($last_con_id_res)) {
	      $last_con_id = $last_con_id_row['contreact_ref_no'];
	    }

	    $year = date('Y');
	    $max_id = "001";
	    $max_st = "CON/";
	    $max_st = $max_st.$year.'-';
	    $new_con_id = $max_st.$max_id;
	    if($last_con_id) {
	      $max = $last_con_id;
	      // echo $max;
	      if(($max)) {
	          $max_no = substr($max, 9);
	          $max_y = substr($max, 4);
	          $max_yr = explode('-', $max_y);

	          if(isset($max_yr[0]) && $year == $max_yr[0]) {
	            $increment = (int)$max_no + 1;
	            $new_con_id = $max_st.sprintf("%03d", $increment);
	          }
	      }
	    }

	    $chk_con_id_res = mysql_query("SELECT * FROM tbl_contract WHERE contreact_ref_no='$new_con_id'",$link);
	    if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
	      	$max = $new_con_id;
	      	$clast_con_id = 0;

    		$clast_con_id_res = mysql_query("SELECT * FROM tbl_contract Order By contract_id DESC LIMIT 1",$link);
		    if($clast_con_id_row = mysql_fetch_array($clast_con_id_res)) {
		      $clast_con_id = $clast_con_id_row['contract_id'];
		      $max = $clast_con_id_row['contreact_ref_no'];
		    }
	      // echo $max;
	      if(($max)) {
	          $max_no = substr($max, 9);
	          $max_y = substr($max, 4);
	          $max_yr = explode('-', $max_y);

	          if(isset($max_yr[0]) && $year == $max_yr[0]) {
	            $n_increment = (int)$clast_con_id + 1;
	            $new_con_id = $max_st.sprintf("%03d", $n_increment);
	          }
	      }
	    }

		$selectalldetail=mysql_query("SELECT a.*,b.* FROM tbl_checklist_history a left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id where a.checlist_his_id='".$_POST['booking_id']."'",$link);

		$userlist = mysql_fetch_array($selectalldetail);
		$o_password = mt_rand(100000, 999999);
		if($_POST['contract_type']=='deal'){
			if($userlist['owner_tbl_id'] && $userlist['owner_tbl_id'] > 0){
				$usertype='2';
				$userid=$userlist['owner_tbl_id'];				
			}else{
				$usertype='2';

				$insertownerquery="INSERT INTO tbl_add_owner(o_name,o_email, o_contact, o_pre_address,o_per_address,o_password) values('$userlist[checklist_name]','$userlist[checklist__email]','$userlist[checklist_contact_no]','$userlist[address]','$userlist[address]','$o_password')";
				mysql_query($insertownerquery,$link);
				$ownerid = mysql_insert_id();

				$userid=$ownerid;


				$updatecallchecklistwithownerid = "UPDATE `tbl_call_checklist` SET `owner_tbl_id`='".$userid."' WHERE call_checklist_id='".$userlist['call_checklist_id']."'";
				mysql_query($updatecallchecklistwithownerid,$link);
			}
			

		}else if($_POST['contract_type']=='rental'){
			if($userlist['renter_tbl_id'] && $userlist['renter_tbl_id'] > 0){
				$usertype='4';
				$userid=$userlist['renter_tbl_id'];				
			}else{
				$insertrenter = "INSERT INTO tbl_add_rent(r_full_name,r_email,r_contact,r_address,r_password) values('$userlist[checklist_name]','$userlist[checklist__email]','$userlist[checklist_contact_no]','$userlist[address]','$o_password' )";

				
				mysql_query($insertrenter,$link);
				$renterid = mysql_insert_id();


				$usertype='4';
				$userid=$renterid;
				$updatecallchecklistwithownerid = "UPDATE `tbl_call_checklist` SET `renter_tbl_id`='".$userid."' WHERE call_checklist_id='".$userlist['call_checklist_id']."'";
				mysql_query($updatecallchecklistwithownerid,$link);
			}		

		}

		/*if(isset($_POST['daily_rate']) && $_POST['daily_rate'] == 1) {
			$_POST['rent_value_28'] = 0;
			$_POST['rent_value_29'] = 0;
			$_POST['rent_value_30'] = 0;
			$_POST['rent_value_31'] = 0;
		}*/

		if(isset($_POST['con_unit']) && $_POST['con_unit']) {
			$_POST['entity_id'] = $_POST['con_unit'];
		}

		if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
			if($_POST['deposit_amount'] == 0) { } else {
				$_POST['c_status'] = 1;
			}
		}

		$image_url = uploadImage();

		     
		$sql = "INSERT INTO tbl_contract(contract_booking_id,guest_name,contract_employee,contract_agency,contract_type,contract_previous_owner,contract_previous_owner_type,contract_entity_type,contract_entity_id,contract_current_renter_or_owner,contract_current_o_or_r_type,contract_checkin,contract_check_out,contract_billing_cycle,contract_sale_amount_or_rent_per,deposit_avilable,contract_deposit,contract_date,contract_place,contract_template_id,contract_template_lang,witnes_doc,contract_doc,contract_created_date,contract_status,witnes_name,witnes_tel,witnes_doc_detail,contract_memo,c_status,contract_created_by,contract_created_user_type,contract_clause,daily_rate,contract_unit_no,monthly_contract_rent,rent_value_28,rent_value_29,rent_value_30,rent_value_31,deposit_return,remarks,reserved,inhouse_status, available_credit_limit, contract_img, contract_notification, contract_notification_week, contract_notification_month, house_keep_status) values
		('$_POST[booking_id]','$_POST[guest_name]','$_POST[employee_id]','$_POST[agent_id]','$_POST[contract_type]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$_POST[entity_type]','$_POST[entity_id]','$userid','$usertype','$_POST[checkin]','$_POST[checkout]','$_POST[billing_cycle]','$_POST[sale_or_rent_amount]','$_POST[deposit_avilable]','$_POST[deposit_amount]','$_POST[contract_date]','$_POST[contract_place]','$_POST[template]','$_POST[contract_template_lang]','$witness_document','$contract_document','".date('Y-m-d')."','1','$_POST[witnes_name]','$_POST[witnes_tel]','$_POST[witness_doc_detail]','$_POST[witness_memo]','$_POST[c_status]','$contract_created_by','$contract_created_user_type','$_POST[contract_clause]','$_POST[daily_rate]','$_POST[contract_unit_no]','$_POST[monthly_contract_rent]','$_POST[rent_value_28]','$_POST[rent_value_29]','$_POST[rent_value_30]','$_POST[rent_value_31]','$_POST[deposit_return]','$_POST[remarks]','$reserved','$_POST[inhouse_status]','$_POST[available_credit_limit]','$image_url','$_POST[contract_notification]','$_POST[contract_notification_week]','$_POST[contract_notification_month]','$_POST[house_keep_status]')";


		

	//mysql_query($sql,$link);
		//query($sql);
 // print_r($sql);die;

if(mysql_query($sql,$link)){
		//update unit status
		////////////////////////
		$last_id = mysql_insert_id();

		$us_item_sql = "INSERT INTO `contract_user_stamp`(contract_id,created_user_type,created_user,module) VALUES ('".$last_id."','$contract_created_user_type','$contract_created_by','Add')";
        // echo $us_item_sql;die();
            
        $result_usitm_qry=mysql_query($us_item_sql,$link);

		//$updatecontref="UPDATE `tbl_contract` SET `contreact_ref_no` ='CT00".$last_id."' WHERE  `contract_id`='".$last_id."'"; 

		// $updatecontref = "UPDATE `tbl_contract` SET `contreact_ref_no`='CT0000".$last_id."' WHERE contract_id='".$last_id."'";

		$updatecontref = "UPDATE `tbl_contract` SET `contreact_ref_no`='".$new_con_id."' WHERE contract_id='".$last_id."'";
		mysql_query($updatecontref,$link);

		$updatebookingstatus = "UPDATE `tbl_checklist_history` SET `contract_generated_status`='1' WHERE checlist_his_id='".$_POST['booking_id']."'";

		mysql_query($updatebookingstatus,$link);

		/*if(isset($_POST['entity_id']) && $_POST['entity_id']) {
	        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['entity_id']."'";  
	        mysql_query($sqllead_unt_up,$link);	        
      	}*/

      	$sql_cuh = "INSERT INTO contract_unit_history(contract_id,complex,sub_division,unit,date_from,date_to,active_unit) values ('$last_id','$_POST[con_complex]','$_POST[con_sub_division]','$_POST[con_unit]','$_POST[checkin]','$_POST[checkout]',1)";
			// echo $sql_cuh;die();
		mysql_query($sql_cuh,$link);

		if(isset($_POST['con_unit']) && isset($_POST['con_unit_hdn']) && $_POST['con_unit'] != $_POST['con_unit_hdn']) {
			if(isset($_POST['con_unit']) && $_POST['con_unit']) {
				$update_tch = "UPDATE `tbl_checklist_history` SET `histor_building` = ".$_POST['con_complex'].", `history_floor` = ".$_POST['con_sub_division'].", `history_unit` = ".$_POST['con_unit']." WHERE `checlist_his_id`='".$_POST['booking_id']."'"; 
				$res_up_tch = mysql_query($update_tch,$link);

				$update_ut = "UPDATE `tbl_add_unit` SET `availability_status` = 2 WHERE `uid`='".$_POST['con_unit']."'"; 
				$res_up_ut = mysql_query($update_ut,$link);
			}

			if(isset($_POST['con_unit_hdn']) && $_POST['con_unit_hdn']) {
				$update_ut = "UPDATE `tbl_add_unit` SET `availability_status` = 1 WHERE `uid`='".$_POST['con_unit_hdn']."'"; 
				$res_up_ut = mysql_query($update_ut,$link);
			}
		}

      	if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
      		if($_POST['deposit_amount'] == 0) {
				if(isset($_POST['entity_id']) && $_POST['entity_id']) {
			        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['entity_id']."'";  
			        mysql_query($sqllead_unt_up,$link);	        
		      	}
			}
      	}

      	$count_billing_cyc = count($_POST['billing_from']);
		if(sizeof($count_billing_cyc) != 0) {
			for($i=0;$i<$count_billing_cyc;$i++){	
				$billing_unit_no = $_POST['billing_unit_no'][$i];
				$billing_daily_rate = $_POST['billing_daily_rate'][$i];		
				$billing_from = $_POST['billing_from'][$i];
				$billing_to = $_POST['billing_to'][$i];
				$billing_monthly_contract_rent = $_POST['billing_monthly_contract_rent'][$i];
				$billing_remark = $_POST['billing_remark'][$i];
				$is_active = $_POST['is_active'][$i];
				$billing_id = $_POST['billing_id'][$i];
				
				$sqlnew_bcyc = "INSERT INTO contract_billing(contract_id,billing_unit_no,billing_from,billing_to,billing_daily_rate,billing_monthly_contract_rent,billing_remark,is_active) values ('$last_id','$billing_unit_no','$billing_from','$billing_to','$billing_daily_rate','$billing_monthly_contract_rent','$billing_remark','$is_active')";
				// echo $sqlnewbill;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}

		$count_dep_his = count($_POST['deposit_date']);
		if(sizeof($count_dep_his) != 0) {
			for($i=0;$i<$count_dep_his;$i++){			
				$deposit_date = $_POST['deposit_date'][$i];
				$deposit_desc = $_POST['deposit_desc'][$i];
				$deposit_pay_method = $_POST['deposit_pay_method'][$i];
				$depodit_amount = $_POST['depodit_amount'][$i];
				$deposit_action = $_POST['deposit_action'][$i];
				$depeditid = $_POST['depeditid'][$i];
				
				$sqlnew_bcyc = "INSERT INTO deposit_history(contract_id,deposit_date,deposit_desc,deposit_pay_method,depodit_amount,deposit_action) values ('$last_id','$deposit_date','$deposit_desc','$deposit_pay_method','$depodit_amount','$deposit_action')";
				// echo $sqlnewbill;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}


		$countpayment = count($_POST['installmenttype']);

		
		for($i=0;$i<$countpayment;$i++){

			// $payment_issue_date = $_POST['payment_issue_date'][$i];
			// $paymentname = $_POST['payment_name'][$i];
			$paymenttype = $_POST['installmenttype'][$i];
			$amount = $_POST['payment_amount'][$i];
			// $duedate = $_POST['payment_duedate'][$i];
			$paymentstatus =  $_POST['paymentstatus'][$i];
			$paymentnotes =  $_POST['notesforpayment'][$i];

			// $resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."' AND a.bill_date='".date('Y-m-d',strtotime($paymentname))."'",$link);
			$resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."'",$link);

			if(mysql_num_rows($resultbillswithdate)>0){

				$billswithdate = mysql_fetch_array($resultbillswithdate);
				$billid = $billswithdate['bill_id'];
			}else{
				// $sqlnewbill = "INSERT INTO tbl_bills(bill_date,bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id,due_date) values ('$paymentname','contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id','$duedate')";
				$sqlnewbill = "INSERT INTO tbl_bills(bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id) values ('contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id')";
				mysql_query($sqlnewbill,$link);
				$billid = mysql_insert_id();
				$updatebilling = "UPDATE `tbl_bills` SET `bill_reference_no`='#IN000".$billid."' WHERE bill_id='".$billid."'";


				mysql_query($updatebilling,$link);


			}
  			

			
			// $sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,issue_date,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount,bill_date,bill_due_date) values ('$billid','$payment_issue_date','$paymenttype','payments','$amount','0','$paymentname','$duedate')";
			$sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount) values ('$billid','$paymenttype','payments','$amount','0')";
			// echo $sqlnewupayment;die();
			mysql_query($sqlnewupayment,$link);

			// $paymentid = mysql_insert_id();
			// $updatecontrefpay = "UPDATE `tbl_payment_installment` SET `invoice_no`='CP00".$paymentid."' WHERE intallment_id='".$paymentid."'";


			//mysql_query($updatecontrefpay,$link);


		}

		$count_depends = count($_POST['depen_name']);
		
		for($i=0;$i<$count_depends;$i++){			
			$depen_name = $_POST['depen_name'][$i];
			$depen_relation = $_POST['depen_relation'][$i];
			$depen_gender = $_POST['depen_gender'][$i];
			$depen_ph_no = $_POST['depen_ph_no'][$i];
			$depen_dob = $_POST['depen_dob'][$i];
			$depen_passport_no =  $_POST['depen_passport_no'][$i];
			// $depeneditid = $_POST['depeneditid'][$i];
			
			$sqlnew_depends = "INSERT INTO contract_dependencies(contract_id,depen_name,depen_relation,depen_gender,depen_ph_no,depen_dob,depen_passport_no) values ('$last_id','$depen_name','$depen_relation','$depen_gender','$depen_ph_no','$depen_dob','$depen_passport_no')";
			// echo $sqlnew_depends;die();
			mysql_query($sqlnew_depends,$link);
			/*if($depeneditid==""){
			}else{
				$sqlnewup_depends = "UPDATE `contract_dependencies` SET `depen_name`='".$depen_name."',`depen_relation`='".$depen_relation."',depen_gender='".$depen_gender."',depen_ph_no='".$depen_ph_no."',depen_dob='".$depen_dob."',depen_passport_no='".$depen_passport_no."' WHERE depen_id='".$depeneditid."'";
				mysql_query($sqlnewup_depends,$link);
			}*/
		}

		$count_con_itmz = count($_POST['issued_item']);

		if($count_con_itmz != 0) {
			for($i=0;$i<$count_con_itmz;$i++){			
				$issued_item = $_POST['issued_item'][$i];
				$issued_item_desc = $_POST['issued_item_desc'][$i];
				$item_issued_date = $_POST['item_issued_date'][$i];
				$item_return_date = $_POST['item_return_date'][$i];
				$item_remarks = $_POST['item_remarks'][$i];
				$close_status =  $_POST['close_status'][$i];
				$itemzeditid = $_POST['itemzeditid'][$i];
				
				$sqlnew_itmz = "INSERT INTO contract_items(contract_id,issued_item,issued_item_desc,issued_date,return_date,item_remarks,close_status) values ('$last_id','$issued_item','$issued_item_desc','$item_issued_date','$item_return_date','$item_remarks','$close_status')";
				// echo $sqlnew_itmz;die();
				mysql_query($sqlnew_itmz,$link);
			}
		}


		$countutility = count($_POST['utility_contract_master_id']);

		
		for($i=0;$i<$countutility;$i++){
			$utilitymasterid = $_POST['utility_contract_master_id'][$i];
			$indexmeterreading = $_POST['utility_contract_index_meter_reading'][$i];
			$amountperunit = $_POST['utility_contract_amount_per_unit'][$i];
			$payperiodid = $_POST['utility_contract_pay_period'][$i];
			$sqlnewutil = "INSERT INTO tbl_utility_contract(utility_contract_master_id,utility_contract_index_meter_reading,utility_contract_amount_per_unit,utility_contract_pay_period,utility_contract_ids) values
		('$utilitymasterid','$indexmeterreading','$amountperunit','$payperiodid','$last_id')";
		mysql_query($sqlnewutil,$link);
		}
		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'add_fund', $last_id, '../uploads/add_fund/', $link, 1);
		}
		mysql_close($link);
		$url = WEB_URL . 'booking/booking_list_final.php';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	}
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

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
	
	$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

	mysql_query($sql_d,$link);
    
	$errors= array();
	foreach($files['tmp_name'] as $key => $tmp_name ){
		$file_name 	= 	$key.$files['name'][$key];
		$file_size 	=	$files['size'][$key];
		$file_tmp 	=	$files['tmp_name'][$key];
		$file_type	=	$files['type'][$key];

		if($file_size > 2097152){
			$errors[]='File size must be less than 2 MB';
		}   
				
		$sql = "INSERT INTO tbl_attachments(attachment_name,related_type,related_id,status) values('$file_name','$related_type', '$related_id', '$status')";

		mysql_query($sql,$link);

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				 rename($file_tmp,$new_dir) ;       
			}
			mysql_query($query);      
		}else{
			print_r($errors);
		}  
	}
}


function upload_file($files = null, $desired_dir = null) {
	
		$file_name 	= 	time().$files['name'];
		$file_size 	=	$files['size'];
		$file_tmp 	=	$files['tmp_name'];
		$file_type	=	$files['type'];

		if($file_size > 5097152){
			$errors[]='File size must be less than 5 MB';
		}

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				rename($file_tmp,$new_dir);       
			}
			return $file_name;
		}else{
			return '';
		}
}



 if(isset($_GET['id']) && $_GET['id'] != '')
{
	$result = mysql_query("SELECT a.*,b.*,c.*,d.* FROM tbl_checklist_history a left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".$_GET["id"]."'",$link);


  while($row = mysql_fetch_array($result)){



?>
<!-- Content Header (Page header) -->

			<section class="content-header" style="margin-bottom: 22px;">
			  <h1><?php echo 'Add New Contract';?></h1>
			  <ol class="breadcrumb">
			    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
			    <li class="active"><?php echo 'Contract Information';?></li>
			    <li class="active"><?php echo 'Add Contract';?></li>
			  </ol>
			  <div class="topbackplusadd"> 
			    	<a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php" data-original-title="<?php echo $_data['back_text'];?>">
			    				<i class="fa fa-reply"></i>
			    			</a> 
			  </div>
			</section>
			<!-- Main content -->

			 
			    		
			
			<div class="fullbodycontainer">
				<form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
				<input type="hidden" name="booking_id" value="<?php echo $row['checlist_his_id'];?>">
				<input type="hidden" name="employee_id" value="<?php echo $row['employee'];?>">
				<input type="hidden" name="agent_id" value="<?php echo $row['agency'];?>">
				<input type="hidden" name="pre_owner_id" value="<?php echo $row['ownid'];?>">
				<input type="hidden" name="entity_type" value="<?php echo 'unit' ?>">
				<input type="hidden" name="entity_id" value="<?php echo $row['history_unit'];?>">
				<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Lead Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info leadbox">
								<div class="insiderows">
									
					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $row['checklist_salutation'].' '.$row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		<input type="hidden" name="contract_type" value="<?php echo $row['history_type'];?>">

					            		<?php echo $row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content">
					<div class="row">

						<?php 
							$row['entity_type'] = 'unit';
							if($row['entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($row['entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($row['entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
						?>



				  		<div class="col-md-12 alignmentinside2">
				    		<div class="contractnewclass">
				    			<h4 class="box-title">
				    				<?php echo 'Unit Details';?>
				    				
				    				<button type="button" class="pull-right gj_edit_ud" id="gj_edit_ud">Edit</button>
				    			</h4>
								<div class="box box-info leadbox">
									<div class="insiderows">
									<?php
										
										if($row['entity_type']=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
												
										<?php	}else if($row['entity_type']=="floor")
											{ 

												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>



										<?php	}else if($row['entity_type']=="unit")
											{ $orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-12 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$orows['bldid'] ?>"><?php echo $orows['name']; ?></a>

							           				<input type="hidden" name="con_complex_hdn" value="<?php echo $orows['bldid']; ?>" class="gj_con_complex_hdn">

							           				<div class="gj_con_complex_div" style="display:none;">
					                                  <select name="con_complex" id="con_complex" class="form-control">
					                                    <option value="">--Select--</option>
					                                    <?php 
					                                  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
					                                	while($row_cpomplex = mysql_fetch_array($result_complex)){?>
					                                    <option <?php if($orows['bldid'] == $row_cpomplex['bldid']){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
					                                    <?php } ?>
					                                  </select>
					                            	</div>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Sub division :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding_floor.php?id='.$orows['building_floor_id'] ?>"><?php echo $orows['floor_no']; ?></a>

							           				<input type="hidden" name="con_sub_division_hdn" value="<?php echo $orows['building_floor_id']; ?>" class="gj_con_sub_division_hdn">

						           					<div class="gj_con_sub_division_div" style="display:none;">
					                                  <select class="form-control" name="con_sub_division" id="con_sub_division" class="form-control">
					                                    <option value="">--Select--</option>
					                                  </select>
					                              	</div>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Unit :</label>
								           				<a href="<?php echo WEB_URL.'unit/viewunit.php?id='.$orows['uid'] ?>"><?php echo $orows['unit_no']; ?></a>

							           				<input type="hidden" name="con_unit_hdn" value="<?php echo $orows['uid']; ?>" class="gj_con_unit_hdn">

							           				<div class="gj_con_unit_div" style="display: none;">
					                                  <select name="con_unit" id="con_unit" class="form-control">
					                                    <option value="">--Select--</option>
					                                  </select>
					                                </div>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								            		
								            		<?php if($orows['unit_owner_type']=='0'){
								            		
								            		$resultdeveloper = mysql_query("SELECT * FROM tbl_add_owner WHERE ownid='".$orows['unit_owner_id']."'");
  
                                                    $rowdev = mysql_fetch_array($resultdeveloper);
                                                    echo $rowdev['o_name']; ?>
                                            <input type="hidden" name="owner_typesnew" value="1">
                                            <input type="hidden" name="owner_id_new" value="<?php echo $rowdev['ownid']; ?>">
                                            
								            		
								            <?php		}else{
								                
								                ?>
                                            <input type="hidden" name="owner_typesnew" value="2">
                                            <input type="hidden" name="owner_id_new" value="<?php echo $orows['unit_owner_id']; ?>">
                                            
								            		
								            <?php
								            		   echo  $orows['o_name'];
								            		}
								            		
								            		
								            		
								            		
								            		?>
								           		
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name :</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secrataty Mobile :</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name :</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile :</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-12 form-group">
								            		<label>Address :</label>
								           				<?php echo $orows['address']; ?>
								        		</div>
								        		
								        		<div class="col-xs-6 form-group">
								            		<label>In House :</label>
							           				
							           				<select name="inhouse_status">
								           				<option value="1"> Yes </option>
								           				<option selected value="2"> No </option>
								           			</select>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>House Keeping  :</label>
							           				
							           				<select name="house_keep_status">
								           				<option value="1"> Yes </option>
								           				<option selected value="2"> No </option>
								           			</select>
								        		</div>

										<?php	}


									 ?>
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-12 gj_billcyc_main_sec alignmentinside2 anhhjdjddz">
				    		<div class="contractnewclass minhightright fitheightzzz">
				    			<h4 class="box-title insidecolstyle">
				    				Billing Cycle
				    				
				    				<button type="button" class="pull-right createrowutil" id="gj_createrow_billingcyc">ADD</button>
				    				<button type="button" class="pull-right delete-row" id="gj_deleterow_billingcyc">Delete</button>
				    			</h4>
								<div class="box box-info">
									<div class="row">
										<div class="col-md-12">
											<div class="gj_mul_bill_cyc_sec">
												<div class="gj_mul_bill_cyc_div row">
			        								<div class="gj_mul_bill_del_chk col-md-1">
			        									<label>#</label>
						        						<input type="checkbox" name="billcyclecheck[]" class="gj_billcyclecheck">
						        						<input type="hidden" name="billing_id[]" value="" >
					        						</div>

					        						<div class="gj_mul_bill_daily_rate_chk col-md-1">
			        									<label>Daily Rate</label>
						        						<input type="checkbox" name="hdn_daily_rate[]" <?php if($row['daily_rate'] == 1) { echo "checked"; } ?> class="gj_hdn_daily_rate">
						        						<input type="hidden" name="billing_daily_rate[]" value="2" class="gj_billing_daily_rate">
					        						</div>

					        						<div class="gj_mul_billing_unit_no_div col-md-2">
					        							<label>Unit No</label>
								           				<input class="gj_billing_unit_no"  type="text" name="billing_unit_no[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_from_div col-md-2">
					        							<label>From</label>
								           				<input class="gj_billing_from"  type="date" name="billing_from[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_to_div col-md-2">
					        							<label>To</label>
								           				<input class="gj_billing_to"  type="date" name="billing_to[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_mcr_div col-md-2">
					        							<label class="gj_rent_dm_label">Rent Per Month</label>
								           				<input class="gj_billing_mcr"  type="text" name="billing_monthly_contract_rent[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_remark_div col-md-2">
					        							<label>Remarks</label>
								           				<input class="gj_billing_remark"  type="text" name="billing_remark[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_active_div col-md-2">
					        							<label>Set as Active</label>
					        							<input type="checkbox" name="billing_active[]" class="gj_billing_active">

								           				<input type="hidden" name="is_active[]" class="gj_b_active" value="2">
					        						</div>
			        							</div>
											</div>
										</div>
									</div>
										
									<div class="insiderows">
										<!--<div id="existingcontactnewcontainer">
										
								            <?php if($row['history_type']=='rental'){ ?>		
												<input name="customer_type" type="hidden" value="4">
											<?php }else if($row['history_type']=='deal'){ ?>
												<input name="customer_type" type="hidden" value="2">
											<?php } ?>
								           			
								        <div class="col-xs-6 form-group">
								            		<label>
								            			<?php if($row['history_type']=='rental'){ ?>Renter : 
								            		<?php }else if($row['history_type']=='deal'){ ?>
								            		
								            			Owner :

								            		<?php } ?>	
								            		</label>
								           			<select name="owner_or_renter" required="">
								           				<option value="">
								           					Select
								           				</option>

								           			<?php if($row['history_type']=='rental'){ 

								           				$renter = mysql_query("SELECT tbl_add_rent.rid AS customerid,tbl_add_rent.r_full_name AS customername FROM tbl_add_rent",$link); ?>

								           				<?php while($row12=mysql_fetch_object($renter))
																	{ ?>
																	  <option value="<?php echo $row12->customerid;?>"><?php echo $row12->customername;?></option>
																	<?php }	?>



								            		<?php }else if($row['history_type']=='deal'){ 
								            		

								            			$ownerss = mysql_query("SELECT tbl_add_owner.ownid AS customerid,tbl_add_owner.o_name AS customername FROM tbl_add_owner",$link);

								            			 while($row13=mysql_fetch_object($ownerss))
																{ ?>
																  <option value="<?php echo $row13->customerid;?>"><?php echo $row13->customername;?></option>
																<?php }

								            			
								            			?>
								            		<?php } ?>	
								           				
								           			</select>
								        </div>

								    </div>-->
								    	<div class="gj_billcycle_div_sec">
									        <div class="col-xs-6 form-group sale" >
							            		<label>28 days Rent Value</label>
							           			<input type="number" name="rent_value_28"  class="gj_rent_value_28" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>29 days Rent Value</label>
							           			<input type="number" name="rent_value_29"  class="gj_rent_value_29" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>30 days Rent Value</label>
							           			<input type="number" name="rent_value_30"  class="gj_rent_value_30" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>31 days Rent Value</label>
							           			<input type="number" name="rent_value_31"  class="gj_rent_value_31" readonly>
									        </div>
								        </div>

								        <div class="col-xs-6 form-group sale" >
						            		<label>Billing Cycle</label>
						           			<select class="inputrequired gj_billing_cycle_select"  name="billing_cycle">
						           				<option value="">
						           					Select
						           				</option>
						           				<?php 
						           					$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
						           				 						           				
						           				while($billingcrow=mysql_fetch_object($billingcycle))
													{ ?>
														<option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>
												<?php }  ?>
						           				
						           			</select>

						           			<input class="inputrequired gj_contract_unit_no"  type="hidden" name="contract_unit_no">

						           			<input class="inputrequired gj_contract_checkin"  type="hidden" name="checkin">
											<input class="inputrequired gj_contract_check_out" type="hidden" name="checkout">

											<input class="gj_monthly_contract_rent" type="hidden" value="" name="monthly_contract_rent">

						           			<input class="gj_con_remark" type="hidden" value="" name="remarks">

											<input type="hidden" name="sale_or_rent_amount" required="" value="0">

											<input type="hidden" name="daily_rate" value="2" class="gj_daily_rate">
								        </div>

								        <div class="col-xs-6 form-group" >
						            		<label>Available Credit Limit</label>

						           			<input type="text" value="0.00" name="available_credit_limit"  class="gj_available_credit_limit">
						        		</div>

								        <!-- <div class="col-xs-6 form-group">
						            		<label>

						            			<?php if($row['history_type']=='rental'){ ?>Rent Per Period : 
						            		<?php }else if($row['history_type']=='deal'){ ?>
						            		
						            			Sale Amount :

						            		<?php } ?>	

						            		</label>
								        </div> -->

									</div>
								</div>
							</div>
						</div>

					</div>
				</section>

				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-4 form-group">
					            		<label>Deposit :</label>
					           			<select name="deposit_avilable">
					           				<option value="2">
					           					No
					           				</option>

					           				<option value="1">
					           					Yes
					           				</option>
					           			</select>
							        </div>

										 <div class="col-xs-4 form-group">
								            		<label>Deposit Amount :</label>
								           			<input type="text" class="gj_contract_deposit" readonly="" value="0" name="deposit_amount" >
								        </div>

					        			<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<input type="date" name="contract_date" value="<?php echo date('Y-m-d'); ?>">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<input type="text" name="contract_place">
								        </div>

								        <div class="col-xs-4 form-group">
								            		<label>Template :</label>
								           			<select name="template">
								           				<option value="">
								           					Select
								           				</option>

								           		<?php 
								           					$templateids = mysql_query("SELECT tbl_contract_template.* FROM tbl_contract_template",$link);
								           				 						           				
								           				while($templates=mysql_fetch_object($templateids))
															{ ?>
		  													<option value="<?php echo $templates->template_id;?>"><?php echo $templates->template_name;?></option>
														<?php }  ?>




								           				
								           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Contract Template Language :</label>
						           			<select name="contract_template_lang">
						           				<option value="1">
						           					English
						           				</option>
						           				<option value="2">
						           					Chinese 
						           				</option>
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Status :</label>
						           			<select name="c_status">
						           				<option value="1">
						           					Open
						           				</option>
						           				<option value="2">
						           					Ended
						           				</option>
						           				<option value="3">
						           					Closed
						           				</option>
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Deposit Return :</label>
						           			<select name="deposit_return">
						           				<option value="2">
						           					No
						           				</option>
						           				<option value="1">
						           					Yes
						           				</option>
						           			</select>
								        </div>
								        
								        <div class="col-xs-4 form-group sale" >
						            		<label>Name of the Guest</label>
						           			<input class="gj_guest_name" type="text" name="guest_name">
								        </div>

								        <div class="col-xs-4  form-group">
								            <label for="Prsnttxtarea">Upload Image :</label>
								            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
								            <input type="hidden" name="img_exist" value="<?php //echo $img_track; ?>" />
								            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
								            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
								            </span> 

								            <p class="gj_note_data">Image must be 200 * 120 dimension</p>
							          	</div>
				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_dep_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Deposit History';?>
				    			<button type="button" class="pull-right" id="gj_createrow_dep_his">ADD</button>
				    			<!-- <button type="button" class="pull-right" id="delete-rowpayment">Delete</button> -->
				    			<!-- <a href="<?php echo $down_url; ?>" target="_blank" class="gj_dwn_recp_ahref"><button type="button" class="pull-right" id="gj_dwn_recp">Download Receipt</button></a> -->
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_dep_his_main_div">
					        		<?php $dh_i = 1; ?>

					        		<div class="gj_rowsfordep_his">
										<!---<input type="checkbox" name="record[]">-->
										<!-- <div class="col-xs-1 form-group">
											<label>#</label>
											<span class="floatinputcheck">
												<input type="checkbox" name="depcheck[]">
											</span>
						        		</div> -->

						        		<div class="col-xs-2 form-group">
											<label>Sl.No</label>
											<p class="gj_dh_sl_no"><?php echo $dh_i; ?></p>
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Date</label>
						            		<input type="date" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo date('Y-m-d'); ?>">
											
											<input type="hidden" name="depeditid[]" value="" >
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Description</label>
						            		<input type="text" placeholder="Description" name="deposit_desc[]" class="deposit_desc" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Payment Method</label>
						        			
						        			<select  name="deposit_pay_method[]" class="deposit_pay_method">
				                                <option value=""> Select Payment Method</option>
				                                <?php echo $pay_med; ?>
				                            </select>
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Amount</label>
						            		<input type="text" name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Action</label>
						            		
						            		<select name="deposit_action[]" class="deposit_action">
						            			<option value="1"> Add </option>
						            			<option value="2"> Subtract </option>
						            		</select>
						        		</div>
					        		</div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_pay_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Auto Invoice';?>
				    			<button type="button" class="pull-right" id="createrowpayment">ADD</button>
				    			<button type="button" class="pull-right" id="delete-rowpayment">Delete</button>
				    			<!-- <button type="button" class="pull-right" id="gj_clone_rowpayment">Clone</button> -->
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="insiderowspaymentinsertdiv">

									<div class="gj_payment_tits">

										<div class="gj_col_div form-group">
						            		Payment type
						        		</div>

						        		<!-- <div class="gj_col_div form-group">
						            		Issue Date
						        		</div> -->

						        		<!-- <div class="gj_col_div form-group">
						            		Payment Date
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Due Date
						        		</div> -->

						        		<div class="gj_col_div form-group">
						            		Amount
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Status
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Description
						        		</div>

					        		</div>
									

									<div class="rowsforpaymentmanagement">
										<!---<input type="checkbox" name="record[]">-->
										<div class="col-xs-2 gj_col_div form-group">
											<span class="floatinputcheck">
												<input type="checkbox" name="paymentcheck[]">
											</span>
						            		


											<select class="floatinputselectmargin gj_installmenttype" name="installmenttype[]" >
								           		<option value="">
								           			Select
								           		</option>
								           		

								           		<?php 
								           					$payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
								           				 						           				
								           				while($paymenttypes=mysql_fetch_object($payment))
															{ ?>
		  													<option value="<?php echo $paymenttypes->payment_type_id;?>"><?php echo $paymenttypes->type_name;?></option>
														<?php }  ?>


								           	</select>




						        		</div>


						        		<!-- <div class="gj_col_div form-group">

						            		<input type="date" placeholder="Issue Date" name="payment_issue_date[]" class="payment_issue_date">
						        		</div> -->

						        		<!-- <div class="gj_col_div form-group">

						            		<input type="date" placeholder="Payment Date" name="payment_name[]" class="payment_name">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="date" name="payment_duedate[]" placeholder="Due Date" class="payment_duedate">
						        		</div> -->

						        		<div class="gj_col_div form-group">
						            		<input type="text" name="payment_amount[]" placeholder="Amount" class="payment_amount">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<select name="paymentstatus[]" class="paymentstatus">
						            			<option value="">Payment Status</option>
						            			<option value="paid">Paid</option>
						            			<option value="unpaid">Unpaid</option>
						            			<option value="partial">Partial</option>
						            		</select>

						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="text" name="notesforpayment[]" placeholder="Notes" class="notesforpayment">
						        		</div>
					        		</div>
					        		


				        		</div>



							</div>
						</div>
					</div>
				</section>


				

				<section class="content contractnewclass gj_main_uty_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Other Charges';?>
				    			<!--<button type="button" class="pull-right createrowutil" data-adder="insiderowsinsertdiv" data-typesnew="fixed">ADD</button>-->
				    			<button type="button" class="pull-right gj_del_fix_uty delete-row"  data-deleter="insiderowsinsertdiv">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="insiderowsinsertdiv">


									<div class="">
                                        <div class="col-xs-1 form-group">
						            		#
						        		</div>
										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<!-- <div class="col-xs-3 form-group">
						            		Meter No
						        		</div> -->

						        		<div class="col-xs-3 form-group">
						            		Amount
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period
						        		</div>


					        		</div>
					        		
					        		<?php 
								      $unitutility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								        				 						           				
								           				while($utilitycrow=mysql_fetch_object($unitutility))
															{ ?>

									<div class="rowsforutilitymanagement">
										<!---<input type="checkbox" name="record[]">-->
										<div class="col-xs-1 form-group anjutyujkuzqt">
										    <input type="checkbox" name="record[]">
										</div>
										<div class="col-xs-3 form-group">
											
											
										
											
											<input type="text" name="utility_contract_mastername[]" class="gj_utility_contract_mastername" value="<?= $utilitycrow->utility_master_name ?>" readonly>

										<input type="hidden" name="utility_contract_master_id[]" class="indexmeterreadings" value="<?php echo $utilitycrow->utility_master_id;?>">
											
						            		
						        		</div>

						        		<!-- <div class="col-xs-3 form-group"> -->

						            		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings gj_meter_read" value="0">
						        		<!-- </div> -->

						        		<div class="col-xs-3 form-group">
						            		<input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?php echo $utilitycrow->unit_u_amount_per_unit;?>">
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		<select class="utilityperiod" name="utility_contract_pay_period[]"   readonly>
								           		<option value="">
								           			Select
								           		</option>

								           		<?php 
								           					$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
								           				while($billingcrow=mysql_fetch_object($billingcycle))
															{ ?>
		  													<option value="<?php echo $billingcrow->tbl_billing_id;?>"  <?php if($utilitycrow->unit_u_cycle==$billingcrow->tbl_billing_id){ echo 'selected'; } ?>><?php echo $billingcrow->tbl_billing_name;?></option>
														<?php }  ?>
								           				
								           	</select>
						        		</div>

					        		</div>
					        		
					        		<?php } ?>


					        		


				        		</div>


				        		<div class="gj_not_fix_uty_sec">
					        		<h4 class="box-title newclassforutilheadr">
					    			<?php echo 'Variable Utility Service';?>
					    			<!-- <button type="button" class="pull-right createrowutil"  data-adder="insiderowsinsertdivnotfixed" data-typesnew="notfixed">ADD</button> -->
					    			<button type="button" class="pull-right gj_del_notfix_uty delete-row" data-deleter="insiderowsinsertdivnotfixed">Delete</button>
					    			</h4>
				    				
				    				<div class="">
                                        <div class="col-xs-1 form-group">
						            		#
						        		</div>
										<div class="col-xs-2 form-group">
						            		Utility
						        		</div>

						        		 <div class="col-xs-2 form-group">
						            		Meter No
						        		</div> 

						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- Consumed -->
						        		<!--</div> -->

						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- From Date -->
						        		<!--</div>-->
						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- To Date -->
						        		<!--</div>-->

						        		<div class="col-xs-2 form-group">
						            		Amount/unit
						        		</div>  
					        		</div>
					        		
			        				<?php 
							      	$unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
							        $i=1;				 						           				
			           				while($utilitycrowv=mysql_fetch_object($unitutilityv)) { ?>
				    					<div class="insiderowsnotfixed" id="insiderowsinsertdivnotfixed">
				                            <div class="col-xs-1 form-group">
				                            	<input type="checkbox" name="record_nf[]">
				                                <!--<input type="checkbox" name="record[]">-->
				                                <?php //echo $i; ?>
				                            </div>

				    				

											<div class="col-xs-2 form-group gj_vu_name">
							            		<?= $utilitycrowv->utility_master_name ?>
							        		</div>

							        		 <div class="col-xs-2 form-group gj_vu_meter">
							            		<?= $utilitycrowv->unit_u_meter_no ?>
							        		</div> 

							        		<div class="col-xs-2 form-group gj_vu_amnt">
							            		<?= $utilitycrowv->unit_u_amount_per_unit ?>
							        		</div>
						        		

							        		<!-- <input type="hidden" name="utility_contract_master_id[]" value="<?= $rownews['v_unit_utility_id'] ?>" >
							        		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0">
							        		<input type="hidden" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?= $rownews['v_amount'] ?>" >
							        		<input type="hidden" name="utility_contract_pay_period[]" value="1"> -->


						    			</div>
				    				<?php $i++; } ?>

                                	<div class="noteclassf"> Note : Variable utility service management is under Accounts module/Variable utility Service</div>
                            	</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_depen_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Dependants';?>
				    			<button type="button" class="pull-right" id="gj_createrow_depends">ADD</button>
				    			<button type="button" class="pull-right" id="gj_dele_row_depends">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_depen_insertdiv">
									<div class="">
										<div class="col-xs-2 form-group">
						            		Name
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Relation
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Gender
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Telephone.No
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		DOB
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Passport.No
						        		</div>

					        		</div>
									
					        		<div class="rowsfor_depend_management gj_depen_cont_row">
										<!---<input type="checkbox" name="record[]">-->
										<div class="col-xs-2 form-group anflinpztz">
											<span class="floatinputcheck">
												<input type="checkbox" name="depencheck[]">
											</span>
						            		
											<input class="ahjmkcljckxjc depen_name" type="text" name="depen_name[]" placeholder="Name" class="depen_name" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Relation" name="depen_relation[]" class="depen_relation" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Gender" name="depen_gender[]" class="depen_gender" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Telephone No" name="depen_ph_no[]" class="depen_ph_no" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<input type="text" name="depen_passport_no[]" placeholder="Passport No" class="depen_passport_no" value="">
						        		</div>
					        		</div>	
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_items_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Items';?>
				    			<button type="button" class="pull-right createrowutil" id="gj_createrow_items">ADD</button>
				    			<button type="button" class="pull-right delete-row" id="gj_dele_row_items">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_itmz_insertdiv">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Issued Item
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Item Description
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Issue Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Return Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Remark
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Close
						        		</div>

					        		</div>		        		

					        		<div class="rowsfor_itemz_management gj_itemz_cont_row">
										<div class="col-xs-2 form-group anflinpztz">
											<span class="floatinputcheck">
												<input type="checkbox" name="itemzcheck[]">
												<input type="hidden" name="itemzeditid[]">
											</span>
						            		
											<input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<select class="close_status" name="close_status[]">
						            			<option value="2"> No</option>
						            			<option value="1"> Yes</option>
						            		</select>
						        		</div>
					        		</div>
				        		</div>



							</div>
						</div>
					</div>
				</section>


				<section class="content contractnewclass gj_cont_clause_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Clause';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_clause_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<label>Contract Clause :</label>

					            		<textarea name="contract_clause" class="gj_summer"><?php echo $row['contract_clause']; ?></textarea>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
				




				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Witness';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">


					        			<div class="col-xs-4 form-group">
								            		<label>Witness Name :</label>
								           			<input type="text" name="witnes_name">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Witness Tel No :</label>
								           			<input type="text" name="witnes_tel">
								        </div>
								        

								        <div class="col-xs-4 form-group">
								            		<label>Witness Document Details :</label>
								           			<textarea class="textonz" name="witness_doc_detail">
								           				
								           			</textarea>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Memo :</label>
								           			<input type="text" name="witness_memo">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Witness Document :</label>
								           			<input name="witness_document" type="file" name="">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Contract Document :</label>
								           			<input name="contract_document" type="file" name="">
								        </div>






				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_notif_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Notification';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_notifs_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<div class="gj_notf_cont_div gj_exten_cont_div">
					            			<div class="gj_con_exten_div">
					            				<span class="gj_con_exten_span">
					            					<input type="radio" checked name="contract_notification" value="1" class="gj_contract_notification"> Daily
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_notification" value="2" class="gj_contract_notification"> Weekly
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_notification" value="3" class="gj_contract_notification"> Monthly
					            				</span>
					            			</div>

					            			<div class="row">
					            				<div class="col-xs-6 gj_con_notf_week_div " style="display:none;">
					            					<label>Weeks </label>
							           				<select class="gj_contract_notification_week" name="contract_notification_week">
							           					<option value="">Select Week</option>
							           					<option value="Sunday">Sunday</option>
							           					<option value="Monday">Monday</option>
							           					<option value="Tuesday">Tuesday</option>
							           					<option value="Wednesday">Wednesday</option>
							           					<option value="Thursday">Thursday</option>
							           					<option value="Friday">Friday</option>
							           					<option value="Saturday">Saturday</option>
							           				</select>
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_month_div " style="display:none;">
					            					<label>Days </label>
							           				<select class="gj_contract_notification_month" name="contract_notification_month">
							           					<option value="0">Select Day</option>

							           					<?php  
							           						for ($m_d=1; $m_d < 29; $m_d++) {
						           								echo '<option value="'.$m_d.'">'.$m_d.'</option>';
							           						}
							           					?>
							           				</select>
					            				</div>
					            			</div>
					            		</div>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section style="float:none;min-height: 48px;">
					<input style="display:none" type="submit" value="submit"  name="submitcontract" id="generatecntrct" class="pull-right">
					<button type="button" id="contractgenview" class="pull-right">Generate</button>
				</section>

				</form>

			</div>









			<div id="contractviewmodal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Contract Details</h4>
      </div>
      <div class="modal-body">
        







      		<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Lead Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									
					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $row['checklist_salutation'].' '.$row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		

					            		<?php echo $row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>



				<section class="content">
					<div class="row">

						<?php 
							$row['entity_type'] = 'unit';
							if($row['entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
									  	WHERE b.bldid='".$row['history_unit']."'",$link);
								}
								else if($row['entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($row['entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
						?>



				  		<div class="col-md-6 alignmentinside2">
				    		<div class="contractnewclass">
				    			<h4 class="box-title"><?php echo 'Unit Details';?></h4>
								<div class="box box-info">
									<div class="insiderows">
									<?php
										
										if($row['entity_type']=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
												
										<?php	}else if($row['entity_type']=="floor")
											{ 

												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								           			<?php echo $orows['o_name'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>



										<?php	}else if($row['entity_type']=="unit")
											{ $orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Owner :</label>
								            		
								            		<?php if($orows['unit_owner_type']=='0'){
								            		
								            		$resultdeveloper = mysql_query("SELECT * FROM tbl_add_owner WHERE ownid='".$orows['unit_owner_id']."'");
  
                                                    $rowdev = mysql_fetch_array($resultdeveloper);
                                                    echo $rowdev['o_name']; ?>
                                           
                                            
								            		
								            <?php		}else{
								                
								                ?>
                                           
                                            
								            		
								            <?php
								            		   echo  $orows['o_name'];
								            		}
								            		
								            		
								            		
								            		
								            		?>
								           		
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Secretary Name :</label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secrataty Mobile :</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name :</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile :</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Address :</label>
								           				<?php echo $orows['address']; ?>
								        		</div>
								        		
								        		

										<?php	}


									 ?>
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-6 alignmentinside2">
				    		<div class="contractnewclass minhightright">
				    			<h4 class="box-title">
				    				
				    				

				    			</h4>
								<div class="box box-info">
									<div class="insiderows">

										
										

								        <div class="col-xs-6 form-group sale" >
								            		<label>From</label>
								           			<span id="fromdateid"></span>
								        </div>
								        <div class="col-xs-6 form-group sale">
								            		<label>To</label>
								           			<span id="todateid"></span>
								        </div>

								        <div class="col-xs-6 form-group sale" >
								            		<label>Billing Cycle</label>
								           			<span id="bilingcycleid"></span>
								        </div>
								        <div class="col-xs-6 form-group">
								            		<label>

								            			<?php if($row['history_type']=='rental'){ ?>Rent Per Period : 
								            		<?php }else if($row['history_type']=='deal'){ ?>
								            		
								            			Sale Amount :

								            		<?php } ?>	

								            		</label>
								           			<span id="salorrentamountid"></span>
								        </div>

									</div>
								</div>
							</div>
						</div>

					</div>
				</section>







				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Utilities';?>
				    		</h4>
				    	</div>

				    	<div class="box box-info">
								<div class="" id="">


									<div class="">

										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Meter Number
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Amount per Unit
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period
						        		</div>

					        		</div>


					        		<div class="classforviewutility">


					        		</div>


					        	</div>
					        </div>



				    </div>
				</section>




				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Auto Invoice';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="">

										<div class="gj_col_div form-group">
						            		Payment type
						        		</div>

						        		<!-- <div class="gj_col_div form-group">
						            		Issue Date
						        		</div> -->

						        		<!-- <div class="gj_col_div form-group">
						            		Payment Date
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Due Date
						        		</div> -->

						        		<div class="gj_col_div form-group">
						            		Amount
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Status
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Description
						        		</div>

					        		</div>


					        		<div class="classforviewpayments">
					        		</div>


					        	</div>
					        </div>
					    </div>
					</div>
				</section>

				<section class="content contractnewclass gj_depen_cont_vw" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Dependants';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Name
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Relation
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Gender
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Telephone No
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		DOB
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Passport No
						        		</div>

					        		</div>


					        		<div class="gj_classforview_depends">
					        		</div>


					        	</div>
					        </div>
					    </div>
					</div>
				</section>



				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">

										 <div class="col-xs-4 form-group">
								            		<label>Deposit :</label>
								           			<span id="depositamountid"></span>
								        </div>

					        			<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<span id="contractdateid"></span>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<span id="contractplaceid"></span>
								        </div>

								        <div class="col-xs-4 form-group">
								            		<label>Template :</label>
								           			<span id="Templatenameid"></span>
								        </div>
								        

				        		</div>



							</div>
						</div>
					</div>
				</section>





      </div>
      <div class="modal-footer">
      	<button type="button" class="btn btn-success" id="submitcontractform" >Create</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>













<style type="text/css">

.floatinputselectmargin {
    float: left;
    margin-left: -23px;
    width: 80% !important;
}
	
	.textforsameline label{
	
	position: relative;
	top: 9px;
}
.textforsameline input{
	width: 18px;
	text-align: center;
	float: left;
	padding-right: 10px;
	margin: -6px 5px 10px 0px;
}
.rowsforpaymentmanagement{
	float:left;
}
.box-title.newclassforutilheadr {
     clear:both;
}
.insiderowsnotfixed {

    width: 100%;
    float: left;

}
.noteclassf{
    width: 100%;
    float: left;
    text-align: right;
    padding: 3px 15px;
    color: #8e8e8e;
}
</style>







<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


<script>


	// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  

	$('#submitcontractform').click(function(event){
			$('#generatecntrct').trigger('click');
	});


	$('#contractgenview').click(function(event){
		event.preventDefault();
		
		if($('[name=checkin]').val()==""){
			$('[name=checkin]').css('border','1px solid red');
			$('[name=checkin]').focus();
		}else if($('[name=checkout]').val()==""){
			$('[name=checkout]').css('border','1px solid red');
			$('[name=checkout]').focus();
		}else if($('[name=billing_cycle]').val()==""){
			$('[name=billing_cycle]').css('border','1px solid red');
			$('[name=billing_cycle]').focus();
		}else if($('[name=sale_or_rent_amount]').val()==""){
			$('[name=sale_or_rent_amount]').css('border','1px solid red');
			$('[name=sale_or_rent_amount]').focus();
		}/*else if($('[name=witnes_name]').val()==""){
			$('[name=witnes_name]').css('border','1px solid red');
			$('[name=witnes_name]').focus();
		}else if($('[name=witnes_tel]').val()==""){
			$('[name=witnes_tel]').css('border','1px solid red');
			$('[name=witnes_tel]').focus();
		}else if($('[name=witness_doc_detail]').val()==""){
			$('[name=witness_doc_detail]').css('border','1px solid red');
			$('[name=witness_doc_detail]').focus();
		}else if($('[name=witness_memo]').val()==""){
			$('[name=witness_memo]').css('border','1px solid red');
			$('[name=witness_memo]').focus();
		}*/else if($('[name=deposit_amount]').val()==""){
			$('[name=deposit_amount]').css('border','1px solid red');
			$('[name=deposit_amount]').focus();
		}/*else if($('[name=witness_document]').val()==""){
			$('[name=witness_document]').css('border','1px solid red');
			$('[name=witness_document]').focus();
		}else if($('[name=contract_document]').val()==""){
			$('[name=contract_document]').css('border','1px solid red');
			$('[name=contract_document]').focus();
		}*/else if($('[name=contract_date]').val()==""){
			$('[name=contract_date]').css('border','1px solid red');
			$('[name=contract_date]').focus();
		}else if($('[name=contract_place]').val()==""){
			$('[name=contract_place]').css('border','1px solid red');
			$('[name=contract_place]').focus();
		}else if($('[name=template]').val()==""){
			$('[name=template]').css('border','1px solid red');
			$('[name=template]').focus();
		}else{


			$("#fromdateid").html($('[name=checkin]').val());
			$("#todateid").html($('[name=checkout]').val());
			$("#bilingcycleid").html($('[name=billing_cycle] option:selected').text());
			$("#salorrentamountid").html($('[name=sale_or_rent_amount]').val());
			$("#depositamountid").html($('[name=deposit_amount]').val());
			$("#contractdateid").html($('[name=contract_date]').val());
			$("#contractplaceid").html($('[name=contract_place]').val());
			
			$("#Templatenameid").html($('[name=template] option:selected').text());
			

			var utilitytype='';
			var indexmeterr='';
			var amountperunit='';
			var payperiod='';
			var utilitycontent = '';

			// $( ".insiderowsnotfixed" ).each(function( index ) {
			$( ".rowsforutilitymanagement" ).each(function( index ) {
			  utilitytype=$(this).find('.gj_utility_contract_mastername').val();
			  // utilitytype=$(this).find('.floatinputselect option:selected').text();
			  // utilitytype=$(this).find('.gj_vu_name').text();

			  indexmeterr =$(this).find('.gj_meter_read').val();
			  // indexmeterr =$(this).find('.indexmeterreadings').val();
			  // indexmeterr =$(this).find('.gj_vu_meter').val();

			  amountperunit =$(this).find('.utilityamntperunit').val();
			  // amountperunit =$(this).find('.gj_vu_amnt').val();

			  payperiod =$(this).find('.utilityperiod option:selected').text();
			  utilitycontent+='<div><div class="col-xs-3 form-group">'+utilitytype+'</div>';
			   utilitycontent+='<div class="col-xs-3 form-group">'+indexmeterr+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+amountperunit+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+payperiod+'</div></div>';
			});

			$('.classforviewutility').html(utilitycontent);

			var installmenttype='';
			var payment_issue_date='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var paymentcontent = '';
			$( ".rowsforpaymentmanagement" ).each(function( index ) {
			  installmenttype=$(this).find('.gj_installmenttype option:selected').text();
			  payment_issue_date=$(this).find('.payment_issue_date').val();
			  // payname=$(this).find('.payment_name').val();
			  payamount =$(this).find('.payment_amount').val();
			  // payduedate =$(this).find('.payment_duedate').val();
			  paystatus =$(this).find('.paymentstatus option:selected').text();
			  paynote = $(this).find('.notesforpayment').val();
			  paymentcontent+='<div class=""><div class="gj_col_div form-group">'+installmenttype+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payment_issue_date+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payname+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payduedate+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+payamount+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paystatus+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paynote+'</div></div>';
			});
			$('.classforviewpayments').html(paymentcontent);

			var depen_name='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var depend_content = '';
			$( ".gj_depen_cont_row" ).each(function( index ) {

			  depen_name=$(this).find('.depen_name').val();
			  depen_relation=$(this).find('.depen_relation').val();
			  depen_gender=$(this).find('.depen_gender').val();
			  depen_ph_no =$(this).find('.depen_ph_no').val();
			  depen_dob =$(this).find('.depen_dob').val();
			  depen_passport_no =$(this).find('.depen_passport_no').val();

			  depend_content+='<div class=""><div class="col-xs-2 form-group">'+depen_name+'</div><div class="col-xs-2 form-group">'+depen_relation+'</div><div class="col-xs-2 form-group">'+depen_gender+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_ph_no+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_dob+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_passport_no+'</div>';
			});
			$('.gj_classforview_depends').html(depend_content);



			$('#contractviewmodal').modal('show');
		}



	});

    $(".createrowutil").click(function()
    {  
    	var classforadd=$(this).attr('data-adder');
    	var utiltype= $(this).attr('data-typesnew');
        var html  = "";
       html+='<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><span class="floatinputcheck"><input type="checkbox" name="record[]"></span><select class="floatinputselect masterchange" name="utility_contract_master_id[]" required=""><option value="">     			Select</option>';	

       if(utiltype=='fixed'){					           		
       		var disablevalue='';
		<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>
	}else{
		var disablevalue='disabled';
			<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>
	}


		html+='</select>	</div>';
		html+='<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0" >';
		html+='<div class="col-xs-3 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" '+disablevalue+'></div>';
		html+='<div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

		<?php 
			$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
		while($billingcrow=mysql_fetch_object($billingcycle))
		{ ?>
		html+='	<option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
	<?php }  ?>
		html+='</select></div></div>';
       
        $("#"+classforadd).append(html);
    });
 
    // Find and remove selected table rows
    /*$(".delete-row").click(function()
    {
    	var classfordelete = $(this).attr('data-deleter');
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#"+classfordelete).find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); */

    $(".gj_del_fix_uty").click(function() {	
    	$("#insiderowsinsertdiv").find('input[name="record[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    }); 

    $(".gj_del_notfix_uty").click(function() {	
    	$(".gj_not_fix_uty_sec").find('input[name="record_nf[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents(".gj_not_fix_uty_sec .insiderowsnotfixed").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    });
}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->
var sl_no_dh = <?php echo $dh_i; ?>;
$("#gj_createrow_dep_his").click(function() {  
	sl_no_dh = parseInt(sl_no_dh) + 1;
	var html  = "";
   html+='<div class="gj_rowsfordep_his"><div class="col-xs-2 form-group"><label>Sl.No</label><p class="gj_dh_sl_no">'+sl_no_dh+'</p></div><div class="col-xs-2 form-group"><label>Date</label><input type="date" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo date('Y-m-d'); ?>"><input type="hidden" name="depeditid[]" value="" ></div><div class="col-xs-2 form-group"><label>Description</label><input type="text" placeholder="Description" name="deposit_desc[]" class="deposit_desc" value=""></div><div class="col-xs-2 form-group"><label>Payment Method</label><select  name="deposit_pay_method[]" class="deposit_pay_method"><?php echo $pay_med; ?></select></div><div class="col-xs-2 form-group"><label>Amount</label><input type="text" name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value=""></div><div class="col-xs-2 form-group"><label>Action</label><select name="deposit_action[]" class="deposit_action"><option value="1"> Add </option><option value="2"> Subtract </option></select></div></div>';
       
    $("#gj_dep_his_main_div").append(html);
});

$('body').on('change', '.deposit_action', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
        	sub_total = sub_total + parseFloat($(this).val());
		} else {
        	sub_total = sub_total - parseFloat($(this).val());
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});

$('body').on('change', '.depodit_amount', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
        	sub_total = sub_total + parseFloat($(this).val());
		} else {
        	sub_total = sub_total - parseFloat($(this).val());
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});

$('body').on('keyup', '.depodit_amount', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
        	sub_total = sub_total + parseFloat($(this).val());
		} else {
        	sub_total = sub_total - parseFloat($(this).val());
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});





$("#createrowpayment").click(function()
    {  
        var html  = "";
       html+='<div class="rowsforpaymentmanagement"><div class="col-xs-2  gj_col_div form-group"><span class="floatinputcheck"><input type="checkbox" name="paymentcheck[]"></span>';


       html+='<select class="floatinputselectmargin gj_installmenttype" name="installmenttype[]" required=""><option value="">Select</option>';
								           		

								           		<?php 
								           					$payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
								           				 						           				
								           				while($paymenttypes=mysql_fetch_object($payment))
															{ ?>
		  												html+='<option value="<?php echo $paymenttypes->payment_type_id;?>"><?php echo $paymenttypes->type_name;?></option>';
														<?php }  ?>


								           	 html+='</select>';


        // html+='</div><div class="gj_col_div form-group"><input type="date" placeholder="Name" name="payment_issue_date[]" class="payment_issue_date" ></div><div class="gj_col_div form-group"><input type="date" placeholder="Name" name="payment_name[]" class="payment_name" ></div><div class="gj_col_div form-group"><input type="date" name="payment_duedate[]" placeholder="Due Date" class="payment_duedate"></div><div class="gj_col_div form-group"><input type="text" name="payment_amount[]" class="payment_amount" placeholder="Amount"></div><div class="gj_col_div form-group"><select name="paymentstatus[]" class="paymentstatus"><option value="">Payment Status</option><option value="paid">Paid</option><option value="unpaid">Unpaid</option><option value="partial">Partial</option></select></div><div class="gj_col_div form-group"><input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Notes"></div></div>';
        html+='</div><div class="gj_col_div form-group"><input type="text" name="payment_amount[]" class="payment_amount" placeholder="Amount"></div><div class="gj_col_div form-group"><select name="paymentstatus[]" class="paymentstatus"><option value="">Payment Status</option><option value="paid">Paid</option><option value="unpaid">Unpaid</option><option value="partial">Partial</option></select></div><div class="gj_col_div form-group"><input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Notes"></div></div>';
       
        $("#insiderowspaymentinsertdiv").append(html);
    });

 	$("#delete-rowpayment").click(function()
    {
    	$("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").remove();
            }
        });
        /*var row_count         = $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').length;
        var checked_row_count = $('[name="paymentcheck[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

 	$("#gj_clone_rowpayment").click(function() {
    	$("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").each(function () {
    		var clone = $(this).clone();
    	    $("#insiderowspaymentinsertdiv").append(clone);
        });
    });




	$('body').on('change', '[name=customer_type]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=owner_or_renter]').html(data);
           
          },
         
        });
        });

	$('body').on('change', '[name=contract_type]', function(){
          var contracttype = $(this).val();
          if(contracttype==''){

          }else if(contracttype=='rent'){
          	$('.sale').show();
          	$('.inputrequired').attr('required','');
          }else if(contracttype=='sale'){
          	$('.sale').hide();
          	$('.inputrequired').removeAttr('required');
          }
        });

	$('body').on('change', '.masterchange', function(){
			var utiltyid = $(this).val();
			var units = '<?= $row['history_unit'] ?>';
			var selectors= $(this);
           $.ajax({
          type: 'POST',
          dataType: "json",
          url: '<?php echo WEB_URL."ajax/getallunitutilityvalues.php"; ?>',
          
          data: {utiltyid : utiltyid,units:units},
          success: function(data){
            selectors.parent().parent().find('.indexmeterreadings').val(data.unit_u_meter_no);
            selectors.parent().parent().find('.utilityamntperunit').val(data.unit_u_amount_per_unit);
            selectors.parent().parent().find('.utilityperiod').val(data.unit_u_cycle);
            console.log(data.unit_u_meter_no);
            // if(data.unit_u_fixed_flag=='1'){
            // 	selectors.parent().append('<span class="fixedornot">(Fixed)</span>');
            // }else if(data.unit_u_fixed_flag=='0'){
            // 	selectors.parent().append('<span class="fixedornot">(Variable)</span>');
            // }else{
            // 	selectors.parent().find('.fixedornot').remove();
            // }

           
          },
         
        });
	});

</script>




<script type="text/javascript">
$(document).ready(function(){
    $('#txtbuilding').on('change',function(){
        var buildID = $(this).val();
        if(buildID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'buildingid='+buildID,
                success:function(html){
                    $('#txtfloor').html(html);
                    $('#txtunit').html('<option value="">Select Floor first</option>'); 
                }
            }); 
        }else{
            $('#txtfloor').html('<option value="">Select Building first</option>');
            $('#txtunit').html('<option value="">Select Floor first</option>'); 
        }
    });
    
    $('#txtfloor').on('change',function(){
        var floorID = $(this).val();
        if(floorID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'floor_id='+floorID,
                success:function(html){
                    $('#txtunit').html(html);
                }
            }); 
        }else{
            $('#txtunit').html('<option value="">Select state Floor</option>'); 
        }
    });
});
</script>
<script>
 
function getbuilding(owner)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                      url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetbuilding.php?ownerid='+owner,
                    success: function(data){
                        //alert(data);
                        $('#txtbuilding').html(data);

                },
});
            }	
			function getfloor(building)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
					 url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetfloor.php?buildid='+building,
                   //  url: 'ajaxgetfloor.php?buildid='+building,
                    success: function(data){
                        //alert(data);
                        $('#txtfloor').html(data);

                },
});
            }	
			function getunits(floorno)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                     url: 'ajaxgetunits.php?floorid='+floorno,
                    success: function(data){
                        //alert(data);
                        $('#txtunit').html(data);

                },
});
            }	
			
$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
   $(this).closest('tr').after(row);
   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
}
else {
  alert('maximum limit is 10');
}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});

  </script>

<?php } } ?>


<script>
	// Check if a row is new (not from database)
	function isNewBillingRow(row) {
		var billingId = row.find('[name="billing_id[]"]').val();
		return billingId === '' || billingId == null;
	}

	// Function to update min date for NEW billing cycle rows only
	function updateMinDateForNewBillingCycles() {
		var billingCycles = $('.gj_mul_bill_cyc_div');
		billingCycles.each(function(index) {
			var currentRow = $(this);
			var currentFromInput = currentRow.find('.gj_billing_from');
			
			// Only validate NEW rows
			if(!isNewBillingRow(currentRow)) {
				// Existing row - remove any validation constraints
				currentFromInput.removeAttr('min');
				return;
			}
			
			if(index === 0) {
				// First cycle - no minimum
				currentFromInput.removeAttr('min');
			} else {
				// Get previous row's To date
				var prevRow = billingCycles.eq(index - 1);
				var prevToDate = prevRow.find('.gj_billing_to').val();
				
				if(prevToDate) {
					currentFromInput.attr('min', prevToDate);
				} else {
					currentFromInput.removeAttr('min');
				}
			}
		});
	}

	// Function to validate NEW billing rows only
	function validateBillingFromDate(fromInput) {
		var currentDiv = fromInput.closest('.gj_mul_bill_cyc_div');
		
		// Only validate NEW rows
		if(!isNewBillingRow(currentDiv)) {
			var errorMsg = currentDiv.find('.gj_billing_error_msg');
			if(errorMsg.length > 0) {
				errorMsg.remove();
			}
			fromInput.css('border-color', '');
			return true;
		}
		
		var fromDate = fromInput.val();
		var errorMsg = currentDiv.find('.gj_billing_error_msg');
		
		// Find the index of this row
		var currentIndex = $('.gj_mul_bill_cyc_div').index(currentDiv);
		
		if(currentIndex > 0 && fromDate) {
			var prevDiv = $('.gj_mul_bill_cyc_div').eq(currentIndex - 1);
			var prevToDate = prevDiv.find('.gj_billing_to').val();
			
			if(prevToDate && new Date(fromDate) <= new Date(prevToDate)) {
				if(errorMsg.length === 0) {
					fromInput.after('<span class="gj_billing_error_msg" style="color:red;font-size:12px;display:block;">From date must be after ' + prevToDate + '</span>');
				} else {
					errorMsg.html('From date must be after ' + prevToDate).show();
				}
				fromInput.css('border-color', 'red');
				return false;
			} else {
				if(errorMsg.length > 0) {
					errorMsg.remove();
				}
				fromInput.css('border-color', '');
				return true;
			}
		} else {
			if(errorMsg.length > 0) {
				errorMsg.remove();
			}
			fromInput.css('border-color', '');
			return true;
		}
	}

	$("#gj_createrow_billingcyc").click(function() {  
    	var html  = "";
       html+='<div class="gj_mul_bill_cyc_div row"><div class="gj_mul_bill_del_chk col-md-1"><label>#</label><input type="checkbox" name="billcyclecheck[]" class="gj_billcyclecheck"><input type="hidden" name="billing_id[]" value="" ></div><div class="gj_mul_bill_daily_rate_chk col-md-1"><label>Daily Rate</label><input type="checkbox" name="hdn_daily_rate[]" class="gj_hdn_daily_rate"><input type="hidden" name="billing_daily_rate[]" value="2" class="gj_billing_daily_rate"></div><div class="gj_mul_billing_unit_no_div col-md-2"><label>Unit No</label><input class="gj_billing_unit_no"  type="text" name="billing_unit_no[]" value=""></div><div class="gj_mul_billing_from_div col-md-2"><label>From</label><input class="gj_billing_from"  type="date" name="billing_from[]" value=""></div><div class="gj_mul_billing_to_div col-md-2"><label>To</label><input class="gj_billing_to"  type="date" name="billing_to[]" value=""></div><div class="gj_mul_billing_mcr_div col-md-2"><label class="gj_rent_dm_label">Rent Per Month</label><input class="gj_billing_mcr"  type="text" name="billing_monthly_contract_rent[]" value=""></div><div class="gj_mul_billing_remark_div col-md-2"><label>Remarks</label><input class="gj_billing_remark"  type="text" name="billing_remark[]" value=""></div><div class="gj_mul_billing_active_div col-md-2"><label>Set as Active</label><input type="checkbox" name="billing_active[]" class="gj_billing_active"><input type="hidden" name="is_active[]" class="gj_b_active" value="2"></div></div>';
       
        $(".gj_mul_bill_cyc_sec").append(html);
        updateMinDateForNewBillingCycles();
    });


	$("#gj_deleterow_billingcyc").click(function() {
		var bl_row_count         = $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').length;
        var checked_bl_row_count = $('[name="billcyclecheck[]"]:checked').length;
 
        if(bl_row_count != checked_bl_row_count) {
            $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').each(function() {
                if($(this).is(":checked")) {
                	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val() == 2) {
                    	$(this).closest(".gj_mul_bill_cyc_div").remove();
                	} 
                }
            });
        } else {
            alert("All rows can't be deleted");
        }
    });

    $('body').on('change', '.gj_billing_active', function(){
    	$('.gj_b_active').val(2);
    	$(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val(1);

    	$('.gj_billing_active').prop('checked', false);
    	$(this).prop('checked', true);

    	$('.gj_contract_unit_no').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val());
    	$('.gj_contract_checkin').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val());
    	$('.gj_contract_check_out').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').val());
    	$('.gj_monthly_contract_rent').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').val());
    	$('.gj_con_remark').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_remark').val());

    	$('.gj_monthly_contract_rent').trigger('change');

    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_hdn_daily_rate').is(":checked")) {
    		$('.gj_billing_cycle_select').val(3);
    		$('.gj_billcycle_div_sec').slideUp();
			$('.gj_billcycle_div_sec input').val(0);	
			$('.gj_daily_rate').val(1);
    	} else {
    		$('.gj_daily_rate').val(2);
    		$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');
    	}
    });

    $('body').on('change', '.gj_hdn_daily_rate', function(){
    	if($(this).is(":checked")) {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(1);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Days');
					
			$('.gj_daily_rate').val(1);

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
				$('.gj_billing_cycle_select').val(3);	
				$('.gj_billcycle_div_sec input').val(0);
	    		$('.gj_billcycle_div_sec').slideUp();
	    	} else {
				$('.gj_billing_cycle_select').val(1);	
				$('.gj_monthly_contract_rent').trigger('change');			
	    		$('.gj_billcycle_div_sec').slideDown();
	    	}			
    	} else {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(2);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Month');
			
			$('.gj_daily_rate').val(2);
			$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');			
    	}
    });

    $('body').on('keyup', '.gj_billing_unit_no', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_unit_no').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_from', function(){
    	var fromInput = $(this);
    	validateBillingFromDate(fromInput);
    	if(fromInput.closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_checkin').val(fromInput.val());
    	}
    });

    $('body').on('change', '.gj_billing_to', function(){
    	updateMinDateForNewBillingCycles();
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_check_out').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_mcr', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_monthly_contract_rent').val($(this).val());
    		$('.gj_monthly_contract_rent').trigger('change');
    	}
    });

    $('body').on('change', '.gj_billing_remark', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_con_remark').val($(this).val());
    	}
    });

	$("#gj_createrow_depends").click(function() {  
        var html  = "";
       html+='<div class="rowsfor_depend_management gj_depen_cont_row"><div class="col-xs-2 form-group anflinpztz"><span class="floatinputcheck"><input type="checkbox" name="depencheck[]"></span>';


       	html+='<input type="text" name="depen_name[]" placeholder="Name" class="depen_name ahjmkcljckxjc" value="" required>';

	 	html+='</div><div class="col-xs-2 form-group"><input type="text" placeholder="Relation" name="depen_relation[]" class="depen_relation" value="" required></div><div class="col-xs-2 form-group"><input type="text" placeholder="Gender" name="depen_gender[]" class="depen_gender" value="" required></div><div class="col-xs-2 form-group"><input type="text" placeholder="Telephone No" name="depen_ph_no[]" class="depen_ph_no" value="" required></div><div class="col-xs-2 form-group"><input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob" value="" required></div><div class="col-xs-2 form-group"><input type="text" name="depen_passport_no[]" placeholder="Passport No" class="depen_passport_no" value=""></div></div>';
       
        $("#gj_insiderows_depen_insertdiv").append(html);
    });


	$("#gj_dele_row_depends").click(function() {
		$("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_depen_insertdiv .gj_depen_cont_row").remove();
            }
        });

        /*var row_count         = $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').length;
        var checked_row_count = $('[name="depencheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
            $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').each(function() {
                if($(this).is(":checked"))
                {
                    $(this).parents("#gj_insiderows_depen_insertdiv .gj_depen_cont_row").remove();
                }
            });
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

    $("#gj_createrow_items").click(function() {  
        var html  = "";
       html+='<div class="rowsfor_itemz_management gj_itemz_cont_row"><div class="col-xs-2 form-group anflinpztz"><span class="floatinputcheck"><input type="checkbox" name="itemzcheck[]"><input type="hidden" name="itemzeditid[]"></span><input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks"></div><div class="col-xs-2 form-group"><select class="close_status" name="close_status[]"><option value="2"> No</option><option value="1"> Yes</option></select></div></div>';
       
        $("#gj_insiderows_itmz_insertdiv").append(html);
    });


	$("#gj_dele_row_items").click(function() {
        $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_itmz_insertdiv .gj_itemz_cont_row").remove();
            }
        });

        /*var row_count         = $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').length;
        var checked_row_count = $('[name="itemzcheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

    $('body').on('keyup', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});

	$('body').on('change', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});
</script>

<script>
	$('body').on('click', '.gj_edit_ud', function(){
      	$('.gj_con_complex_div').slideDown();
      	$('.gj_con_sub_division_div').slideDown();
      	$('.gj_con_unit_div').slideDown();
  	});

  	$('body').on('change', '#con_complex', function(){
      	var buildid = $(this).val();
       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid},
      		success: function(data){
        		$('#con_sub_division').html(data);	       
  			},	     
    	});
  	});

  	$('body').on('change', '#con_sub_division', function(){
      	var floorid = $(this).val();
       	$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
	      
	      	data: {floorid : floorid},
	      	success: function(data){
	        	$('#con_unit').html(data);	       
	      	},	     
	    });
  	});

  	if($('.gj_con_complex_hdn').val()) {
  		var buildid = $('.gj_con_complex_hdn').val();
  		var floor = '';
  		var unit = '';

  		if($('.gj_con_sub_division_hdn').val()) {
  			floor = $('.gj_con_sub_division_hdn').val();
  		}

  		if($('.gj_con_unit_hdn').val()) {
  			unit = $('.gj_con_unit_hdn').val();
  		}

       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid, floor : floor},
      		success: function(data){
        		$('#con_sub_division').html(data);	    

        		$.ajax({
			      	type: 'POST',
			      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
			      
			      	data: {floorid : floor, unit : unit},
			      	success: function(data){
			        	$('#con_unit').html(data);	       
			      	},	     
			    });   
  			},	     
    	});
  	}
</script>

<script>
	$('body').on('change', '.gj_contract_notification', function(){
	  	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideDown();
	  	}
	});

	if($('input[name="contract_notification"]:checked').val() == 1) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_week_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideDown();
  	}
</script>

<script>
	$('body').on('change', '.gj_billing_to', function(event){
        if($(this).val() && $(this).val() < $(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val()) {
            alert('Billing To Date Greater than of From Date');
            $(this).val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val());
        }
    });
</script>
  
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
    	$('.gj_summer').summernote({
	        placeholder: 'Enter Contract Clause',
	        tabsize: 2,
	        height: 200
      	});
    });
</script>
