<?php 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "booking/add_deal.php";
$direct_deal='';
$salutationss='';
$names='';
$guest_name='';
$positionss='';
$contactno='';
$altercontact='';
$email='';
$getid='';
$agency ='';
$employee='';
$address='';
$msg='';
$checkstate ='';
$dob='';
$companyname='';
$nationality='';
$idtype='';
$idno='';
$address='';
$city='';
$state='';
$country='';
$pincode='';
$bankname='';
$accountno='';
$leadassignedby ='';
$leadremark='';
$leadhotflag='';
$representid ='';


$leadhisid ='';
$last_chk_list ='';
$new_checklist_lead_id ='';
$txtchecklistname = '';
$txtchecklisthistory_company = '';
$historytypes = '';
$historydate = date('Y-m-d');
$history_to_date = '';
$complex = '';
$ddlFloorNo = '';
$ddlUnitNo = '';
$historystatus = '';
$remarkhistory = '';

$last_resv_no ='';
$last_resv_no_res = mysql_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
  if($last_resv_no_row = mysql_fetch_array($last_resv_no_res)) {
    $last_resv_no = $last_resv_no_row['reservation_no'];
  }

  $year = date('Y');
  $max_id = "000001";
  $max_st = "RES/";
  $max_st = $max_st.$year.'-';
  $reservation_no = $max_st.$max_id;
  if($last_resv_no) {
    $max = $last_resv_no;
    // echo $max;
    if(($max)) {
        $max_no = substr($max, 9);
        $max_y = substr($max, 4);
        $max_yr = explode('-', $max_y);

        if(isset($max_yr[0]) && $year == $max_yr[0]) {
          $increment = (int)$max_no + 1;
          $reservation_no = $max_st.sprintf("%06d", $increment);
        }
    }
  }

  if(isset($_POST['submitchecklist'])){
    if(isset($_POST['txtsalesperson']) && $_POST['txtsalesperson']) {
    } else {
      $_POST['txtsalesperson'] = 0;
    }

    if(isset($_POST['txtagentrep']) && $_POST['txtagentrep']) {
    } else {
      $_POST['txtagentrep'] = 0;
    }

    if(isset($_POST['txtagent']) && $_POST['txtagent']) {
    } else {
      $_POST['txtagent'] = 0;
    }

    if(isset($_POST['txtidtypes']) && $_POST['txtidtypes']) {
    } else {
      $_POST['txtidtypes'] = 0;
    }

    if(isset($_POST['txtBPincode']) && $_POST['txtBPincode']) {
    } else {
      $_POST['txtBPincode'] = 0;
    }

    if(isset($_POST['txtassignedby']) && $_POST['txtassignedby']) {
    } else {
      $_POST['txtassignedby'] = 0;
    }

    if(isset($_POST['direct_deal']) && $_POST['direct_deal']) {
    } else {
      $_POST['direct_deal'] = 1;
    }

    if(isset($_POST['deal_rental']) && $_POST['deal_rental']) {
      $_POST['historytypes'] = $_POST['deal_rental'];
    }

    $dateofbirth = date("Y-m-d", strtotime($_POST[txtdob]) );

    $last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
    if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
      $last_chk_list = $last_chk_list_row['checklist_lead_id'];
    }

    $year = date('Y');
    $max_id = "000001";
    $max_st = "LEAD/";
    $max_st = $max_st.$year.'-';
    $new_checklist_lead_id = $max_st.$max_id;
    if($last_chk_list) {
      $max = $last_chk_list;
      // echo $max;
      if(($max)) {
          $max_no = substr($max, 10);
          $max_y = substr($max, 5);
          $max_yr = explode('-', $max_y);

          if(isset($max_yr[0]) && $year == $max_yr[0]) {
            $increment = (int)$max_no + 1;
            $new_checklist_lead_id = $max_st.sprintf("%06d", $increment);
          }
      }
    }

    if($_POST['checklistid']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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

        $sqlquery= "INSERT INTO tbl_call_checklist(checklist_salutation,checklist_name,guest_name,agency,employee,checklist_contact_no,checklist_alter_mobile,checklist__email,added_date,checklist_status,lead_dob, lead_company_name, lead_nationality, lead_id_type, lead_id_no, lead_address, lead_city, lead_state, lead_country, lead_pincode, lead_bank, lead_account_no,lead_assigned_by,status_remark,checklist_hot_cold_warm,checklist_source,checklist_contact_type,agency_representative_id,direct_deal) values('$_POST[txtsalutation]','$_POST[txtpersonname]','$_POST[guest_name]','$_POST[txtagent]','$_POST[txtsalesperson]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','".date('Y-m-d')."','$_POST[txtcheckstatus]','$dateofbirth','$_POST[txtcompany]','$_POST[txtnationality]','$_POST[txtidtypes]','$_POST[txtidno]','$_POST[txtaddress]','$_POST[txtBCity]','$_POST[txtBState]','$_POST[txtBCountry]','$_POST[txtBPincode]','$_POST[txtbankname]','$_POST[txtaccountno]','$_POST[txtassignedby]','$_POST[checklistnote]','$_POST[hotflag]','$_POST[txtsource]','$_POST[txtleadcontacttype]','$_POST[txtagentrep]','$_POST[direct_deal]')";
        // echo $sqlquery;die();
         
       $query= mysql_query($sqlquery,$link);
        if($query)
        {
           $last_id = mysql_insert_id();
          
            if(isset($_POST['historydate']) && $_POST['historydate']) {
              $_POST['historydate'] = date('Y-m-d', strtotime($_POST['historydate']));
            } else {
              $_POST['historydate'] = date('Y-m-d');
            }

            if(isset($_POST['history_to_date']) && $_POST['history_to_date']) {
              $_POST['history_to_date'] = date('Y-m-d', strtotime($_POST['history_to_date']));
            } else {
              $_POST['history_to_date'] = date('Y-m-d');
            }

            if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
              $_POST['ddlUnitNo'] = 0;
            }

            if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
              $_POST['txtstage'] = 0;
            }

            $sql_callp = "INSERT INTO tbl_checklist_history(checklist_forin_id,history_type,history_date,history_to_date,reservation_no,histor_building,history_floor,history_unit,history_stage,history_remark,history_status,checklisthistory_name,checklisthistory_company) values('$last_id','$_POST[historytypes]','$_POST[historydate]','$_POST[history_to_date]','$_POST[reservation_no]','$_POST[complex]','$_POST[ddlFloorNo]','$_POST[ddlUnitNo]','$_POST[txtstage]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[txtchecklistname]','$_POST[txtchecklisthistory_company]')";
          // echo $sql_callp;die;

           if(mysql_query($sql_callp,$link)){
            //update unit status
            ////////////////////////
            //mysql_close($link);
            $sql_callp_last_id = mysql_insert_id();
            $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = '".$new_checklist_lead_id."' where checlist_his_id= '".$sql_callp_last_id."'";  
            mysql_query($sqllead_cp,$link);

              if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                if($_POST['historystatus'] == "confirmed") {
                  $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                  mysql_query($sqllead_unt_up,$link);
                } else if($_POST['historystatus'] == "reserved") {
                  $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                  mysql_query($sqllead_unt_up,$link);
                }
              }
          } else {
            $msg="Error in Lead plan Adding";
          }
          
          
             $socialcount=count($_POST['txtsocialname']);
             $socialname=$_POST['txtsocialname'];
             $sociallink=$_POST['txtsociallink'];
             $socialstatus = 'active';
                  
            for($i=0;$i<$socialcount;$i++)
            {
              if($socialname[$i]!='')
              {
                
               $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$last_id."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
            
              $result=mysql_query($socialsql,$link); 


              }
              

            }
          $msg="Added Successfully";
            $a_url = WEB_URL . 'booking/checklist.php?srh_show_type=Deal&m=add';
            header("Location: $a_url");
        }
        else
        {
          $msg="Error in Adding";
        }
    }else{
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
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

      $sqlupdate="UPDATE tbl_call_checklist SET checklist_salutation = '$_POST[txtsalutation]', checklist_name = '$_POST[txtpersonname]', guest_name = '$_POST[guest_name]',checklist_contact_no='$_POST[txtmobile]',checklist_alter_mobile='$_POST[txtaltermobile]',checklist__email='$_POST[txtemail]',agency='$_POST[txtagent]',employee='$_POST[txtsalesperson]',checklist_status='$_POST[txtcheckstatus]',lead_dob='$dateofbirth',lead_company_name='$_POST[txtcompany]',lead_nationality='$_POST[txtnationality]',lead_id_type='$_POST[txtidtypes]',lead_id_no='$_POST[txtidno]',lead_address='$_POST[txtaddress]',lead_city='$_POST[txtBCity]',lead_state='$_POST[txtBState]',lead_country='$_POST[txtBCountry]',lead_pincode ='$_POST[txtBPincode]',lead_bank='$_POST[txtbankname]',lead_account_no='$_POST[txtaccountno]',lead_assigned_by='$_POST[txtassignedby]',status_remark='$_POST[checklistnote]',checklist_hot_cold_warm='$_POST[hotflag]',checklist_source='$_POST[txtsource]',checklist_contact_type='$_POST[txtleadcontacttype]',agency_representative_id='$_POST[txtagentrep]',direct_deal='$_POST[direct_deal]' WHERE call_checklist_id='$_POST[checklistid]'";
        // echo $sqlupdate;die();

      if($query= mysql_query($sqlupdate,$link)) {
        if(isset($_GET['edit'])){
        } else {
          if(isset($_POST['historydate']) && $_POST['historydate']) {
            $_POST['historydate'] = date('Y-m-d', strtotime($_POST['historydate']));
          } else {
            $_POST['historydate'] = date('Y-m-d');
          }

          if(isset($_POST['history_to_date']) && $_POST['history_to_date']) {
            $_POST['history_to_date'] = date('Y-m-d', strtotime($_POST['history_to_date']));
          } else {
            $_POST['history_to_date'] = date('Y-m-d');
          }

          if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {} else {
            $_POST['ddlUnitNo'] = 0;
          }

          if(isset($_POST['txtstage']) && $_POST['txtstage']) {} else {
            $_POST['txtstage'] = 0;
          }

          if($_POST['leadhisid']=='') {
            $sql_callp = "INSERT INTO tbl_checklist_history(checklist_forin_id,history_type,history_date,history_to_date,reservation_no,histor_building,history_floor,history_unit,history_stage,history_remark,history_status,checklisthistory_name,checklisthistory_company) values('$_POST[checklistid]','$_POST[historytypes]','$_POST[historydate]','$_POST[history_to_date]','$_POST[reservation_no]','$_POST[complex]','$_POST[ddlFloorNo]','$_POST[ddlUnitNo]','$_POST[txtstage]','$_POST[remarkhistory]','$_POST[historystatus]','$_POST[txtchecklistname]','$_POST[txtchecklisthistory_company]')";
            // echo $sql_callp;die;

            if(mysql_query($sql_callp,$link)){
              //update unit status
              ////////////////////////
              //mysql_close($link);
              $sql_callp_last_id = mysql_insert_id();
              $sqllead_cp="UPDATE `tbl_checklist_history` set checklist_lead_id = '".$new_checklist_lead_id."' where checlist_his_id= '".$sql_callp_last_id."'";  
              mysql_query($sqllead_cp,$link);

                if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                  if($_POST['historystatus'] == "confirmed") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                    mysql_query($sqllead_unt_up,$link);
                  } else if($_POST['historystatus'] == "reserved") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                    mysql_query($sqllead_unt_up,$link);
                  }
                }
            }
          } else {
            if(isset($_GET['renew'])){
              $sql_callp_up="UPDATE tbl_checklist_history SET history_date = '$_POST[historydate]', history_to_date = '$_POST[history_to_date]' WHERE checlist_his_id='$_POST[leadhisid]'";
            } else {
              $sql_callp_up="UPDATE tbl_checklist_history SET history_date = '$_POST[historydate]', history_to_date = '$_POST[history_to_date]', reservation_no = '$_POST[reservation_no]', histor_building = '$_POST[complex]', history_floor = '$_POST[ddlFloorNo]',history_unit='$_POST[ddlUnitNo]',history_type='$_POST[historytypes]',history_remark='$_POST[remarkhistory]',history_status='$_POST[historystatus]',checklisthistory_name='$_POST[txtchecklistname]',checklisthistory_company='$_POST[txtchecklisthistory_company]' WHERE checlist_his_id='$_POST[leadhisid]'";
            }
            // echo $sql_callp_up;die;

            if(mysql_query($sql_callp_up,$link)){
                if(isset($_POST['hdn_unit']) && $_POST['hdn_unit']) {
                  if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                    if($_POST['hdn_unit'] != $_POST['ddlUnitNo']) {
                      $sqllead_unt_up11="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['hdn_unit']."'";  
                      mysql_query($sqllead_unt_up11,$link);
                    }
                  }
                }

                if(isset($_POST['ddlUnitNo']) && $_POST['ddlUnitNo']) {
                  if($_POST['historystatus'] == "confirmed") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['ddlUnitNo']."'";  
                    mysql_query($sqllead_unt_up,$link);
                  } else if($_POST['historystatus'] == "reserved") {
                    $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '4' where uid= '".$_POST['ddlUnitNo']."'";  
                    mysql_query($sqllead_unt_up,$link);
                  }
                }
            }
          }
        }
      
        $socialcount=count($_POST['txtsocialname']);
        $socialname=$_POST['txtsocialname'];
        $sociallink=$_POST['txtsociallink'];
        $socialstatus = 'active';
        $record = $_POST['primaryidsocial'];
            
        for($i=0;$i<$socialcount;$i++) {     
          if($record[$i]==''){
              $socialsql = "INSERT INTO `tbl_lead_social_media`(lead_social_lead_id,lead_social_social_name,lead_social_link,lead_social_status) VALUES ('".$_POST[checklistid]."','$socialname[$i]','$sociallink[$i]','$socialstatus')";
          }else{
              $socialsql="UPDATE tbl_lead_social_media SET lead_social_social_name = '$socialname[$i]', lead_social_link='$sociallink[$i]' WHERE lead_social_id='$record[$i]'";
          }
      
          $result=mysql_query($socialsql,$link);
        }
        $msg="Updated Successfully";
        $a_url = WEB_URL . 'booking/checklist.php?srh_show_type=Deal&m=up';
        header("Location: $a_url");
      } else {
        $msg="Error in Update";
      }
    }
  }

$renew_stss = '';

if(isset($_GET['cc_id'])){
  $form_url = WEB_URL . "booking/add_deal.php?cc_id=".$_GET['cc_id'];
  $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$_GET[cc_id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);
  $direct_deal=$rowcheck['direct_deal'];
  $salutationss=$rowcheck['checklist_salutation'];
  $names=$rowcheck['checklist_name'];
  $guest_name=$rowcheck['guest_name'];
  $positionss=$rowcheck['checklist_position'];
  $contactno=$rowcheck['checklist_contact_no'];
  $altercontact=$rowcheck['checklist_alter_mobile'];
  $email=$rowcheck['checklist__email'];
  $getid=$rowcheck['call_checklist_id'];
  $agency =$rowcheck['agency'];
  $employee=$rowcheck['employee'];
   $address=$rowcheck['address'];
   $checkstate = $rowcheck['checklist_status'];
    $dob=date("d-m-Y", strtotime($rowcheck['lead_dob']));
    $companyname=$rowcheck['lead_company_name'];
    $nationality=$rowcheck['lead_nationality'];
    $idtype=$rowcheck['lead_id_type'];
    $idno=$rowcheck['lead_id_no'];
    $address=$rowcheck['lead_address'];
    $city=$rowcheck['lead_city'];
    $state=$rowcheck['lead_state'];
    $country=$rowcheck['lead_country'];
    $pincode=$rowcheck['lead_pincode'];
    $bankname=$rowcheck['lead_bank'];
    $accountno=$rowcheck['lead_account_no'];
    $leadassignedby = $rowcheck['lead_assigned_by'];
    $leadremark=$rowcheck['status_remark'];
    $leadhotflag=$rowcheck['checklist_hot_cold_warm'];
    $representid=$rowcheck['agency_representative_id'];

    $resulting_his = mysql_query("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id='$_GET[cc_id]'",$link);
    $rowcheck_his = mysql_fetch_array($resulting_his);
    if($rowcheck_his) {
      $leadhisid = $rowcheck_his['checlist_his_id'];
      $txtchecklistname = $rowcheck_his['checklisthistory_name'];
      $txtchecklisthistory_company = $rowcheck_his['checklisthistory_company'];
      $historytypes = $rowcheck_his['history_type'];
      $historydate = $rowcheck_his['history_date'];
      $history_to_date = $rowcheck_his['history_to_date'];
      $complex = $rowcheck_his['histor_building'];
      $ddlFloorNo = $rowcheck_his['history_floor'];
      $ddlUnitNo = $rowcheck_his['history_unit'];
      $historystatus = $rowcheck_his['history_status'];
      $remarkhistory = $rowcheck_his['history_remark'];
      $reservation_no = $rowcheck_his['reservation_no'];

      if(isset($_GET['renew'])){
        $historydate = $rowcheck_his['history_to_date'];
        $history_to_date = '';
        $renew_stss = 'style="display:none;"';
      }
    }
}



 ?>
<section class="content-header">
  <?php if(isset($_GET['cc_id'])){ ?>
    <h1>Edit Deal</h1>
  <?php } else { ?>
    <h1>Add Deal</h1>
  <?php } ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>

    <?php if(isset($_GET['cc_id'])){ ?>
      <li class="active">Edit Deal</li>
    <?php } else { ?>
      <li class="active">Add Deal</li>
    <?php } ?>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
      <div class="box-header">
      </div>
      <form onSubmit="return validateMe();" id="checklistform" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" name="checklistid" value="<?php echo $getid; ?>">
    
        <div class="box-body">
          <span style="color: red;">
            <?php echo $msg; ?>
          </span>
          <div id="errobookingmessage">
          </div>

          <!-- <div class="form-group">
              <label for="customer">Customer :</label>
              
              <select  name="customer" id="customer">
                <option value="">Select Customer</option>
                <?php $cust_qry = mysql_query("SELECT * FROM customer",$link);
                while ($row_cust = mysql_fetch_array($cust_qry)) { ?>
                  <option value="<?php echo $row_cust['cust_id'] ?>"><?php echo $row_cust['cust_name']; ?></option>
                <?php  } ?>
                <option value="add">Enter New Customer</option>
              </select>
          </div> -->              
        
        <input type="hidden" name="direct_deal" value="1">
        <input name="deal_rental_hdn" value="rental" type="hidden" id="deal_rental_hdn">
        
        
        <div class="form-group">
              <label for="txtsalutation">Salutation :</label>
              <?php $salutaion = array('Mr','Ms','Dr') ?>
              <select  name="txtsalutation" id="txtsalutation">
                <?php foreach($salutaion as $salut) { ?>
                <option value="<?php echo $salut ?>" <?php if($salutationss==$salut){echo 'selected';}?> >
                  <?php echo $salut; ?>
                </option>
              <?php } ?>
              </select>

              <input type="hidden" name="direct_deal" value="1">
              
        </div>
         <div class="form-group">
              <label for="txtFBuilding"><span style="color:red;">*</span>Name :</label>
              <input type="text" name="txtpersonname" value="<?php echo $names; ?>" id="txtpersonname" required="" />
        </div>

        <div class="form-group">
              <label for="guest_name"><span style="color:red;"></span>Name of the Guest :</label>
              <input type="text" name="guest_name" value="<?php echo $guest_name; ?>" id="guest_name"/>
        </div>

<!--     <div class="form-group">
          <label for="txtposition">Position :</label>
          <?php //$positions = array('Chairman','Internal Manager','Finance Manager','Accounting Manager','HR & Administration','IT Manager','Marketing Manager','Sales Manager','Sales','Construction Manager','Govt Officer','Sales Agent') ?>
          <select  name="txtposition" id="txtposition">
            <?php //foreach($positions as $position) { ?>
            <option value="<?php //echo $position ?>" <?php //if($positionss==$position){echo 'selected';}?>>
              <?php //echo $position; ?>
            </option>
          <?php //} ?>
          </select>
          
    </div> -->
        
    <div class="form-group">
          <label for="txtagent"> Agent :</label>
          <select name="txtagent" id="txtagent" class="form-control">
            <option value="">--Choose Agent--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_agency order by fid ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option <?php if($agency == $rows['fid']){echo 'selected';}?> value="<?php echo $rows['fid'];?>"><?php echo $rows['floor_no'];?></option>
            <?php } ?>
          </select>
        </div>



        <div class="form-group">
          <label for="txtagent"> Agent Representative :</label>
          <select name="txtagentrep" id="txtagentrep" class="form-control">
            <option value="">--Choose Agent Rep--</option>
            <?php 
            $rsrep = mysql_query("SELECT * FROM tbl_add_agency_reps WHERE rid='".$agency."' order by sno ASC",$link);

          while($rowsreps = mysql_fetch_array($rsrep)){?>
            <option <?php if($representid == $rowsreps['sno']){echo 'selected';}?> value="<?php echo $rowsreps['sno'];?>"><?php echo $rowsreps['d_name'];?></option>
            <?php } ?>
          </select>
        </div>


      <div class="form-group">
          <label for="txtFname"><span style="color:red;">*</span>Contact Number</label>
          <input type="number" name="txtmobile" value="<?php echo $contactno; ?>" id="txtmobile" required="" />
        </div>
        <div class="form-group">
          <label for="txtFname">Alternate Mobile</label>
          <input type="number" name="txtaltermobile" value="<?php echo $altercontact; ?>" id="txtaltermobile"  />
        </div>
    
        <div class="form-group">
          <label for="txtFPrice">Email</label>
          <input type="email" name="txtemail" value="<?php echo $email; ?>" id="txtemail" />
        </div>
        
        
        
        
        <div class="form-group">
          <label for="txtFPrice">Date of Birth</label>
          <input type="text" name="txtdob" value="<?php echo $dob; ?>" id="dobnew" />
        </div>
        
        <div class="form-group">
          <label for="txtFPrice">Company Name</label>
          <input type="text" value="<?php echo $companyname; ?>" name="txtcompany" value="" id="txtcompany" />
        </div>
        
        
          <div class="form-group">
          <label for="txtnationality">Nationality</label>
          <select name="txtnationality">
            <?php 
              $rs_cnty = mysql_query("SELECT * FROM country order by id ASC",$link);

              while($rows_cnty = mysql_fetch_array($rs_cnty)){?>
                <option <?php if($nationality == $rows_cnty['nicename']){echo 'selected';}?> value="<?php echo $rows_cnty['nicename'];?>"><?php echo $rows_cnty['nicename'];?></option>
            <?php } ?>              
          </select>
         
        </div>
        
         <div class="form-group">
          <label for="txtFPrice">Id Type</label>
          <select name="txtidtypes">
              <option value="">
                  Select
              </option>
              <option value="1" <?php if($idtype=='1'){echo 'selected';} ?>>
                  National Id
              </option>
              <option value="2" <?php if($idtype=='2'){echo 'selected';} ?>>
                  Passport
              </option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="txtidno">Id No</label>
          <input type="text" value="<?php echo $idno; ?>" name="txtidno" value="" id="txtidno" />
        </div>
        
        
        <div class="form-group">
          <label for="txtidno">Address</label>
          <textarea id="txtaddress" name="txtaddress">
              <?php echo $address; ?>
          </textarea>
        </div>
        
        <div class="form-group">
          <label for="txtBCity">City :</label>
          <input type="text" name="txtBCity" id="txtBCity" class="form-control" value="<?php echo $city; ?>">
        </div>
        
        <div class="form-group">
          <label for="txtBState">State/province :</label>
          <!-- <select name="txtBState" id="txtBState" class="form-control" required="required">
            <option value="">--Select State--</option>
       <option value="Phnom Penh" <?php if($state=='Phnom Penh'){echo 'selected';} ?>> Phnom Penh</option>
       <option value="Banteay Meanchey" <?php if($state=='Banteay Meanchey'){echo 'selected';} ?>> Banteay Meanchey Province</option>
       <option value="Battambang Province" <?php if($state=='Battambang Province'){echo 'selected';} ?>>Battambang Province</option>
       <option value="Kampong Cham Province" <?php if($state=='Kampong Cham Province'){echo 'selected';} ?>> Kampong Cham Province</option>
           
          </select> -->

          <input type="text" name="txtBState" id="txtBState" class="form-control" value="<?php echo $state; ?>">
        </div>
        
        <div class="form-group">
          <label for="txtBCountry">Country :</label>
          <!-- <select name="txtBCountry">
              
              <option value="Cambodia" <?php if($country=='Cambodia'){echo 'selected';} ?> >
                  Cambodia
              </option>
              
          </select> -->

          <input type="text" name="txtBCountry" id="txtBCountry" class="form-control" value="<?php echo $country; ?>">
             
        </div>
        
        <div class="form-group">
          <label for="txtBPincode">Pincode :</label>
          <input type="text" name="txtBPincode" id="txtBPincode" class="form-control"  value="<?php echo $pincode; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtbankname">Bank Name :</label>
          <input type="text" name="txtbankname" id="txtbankname" class="form-control" value="<?php echo $bankname; ?>">
        </div>
        
        
        <div class="form-group">
          <label for="txtaccountno">Bank Account No :</label>
          <input type="text" name="txtaccountno" id="txtaccountno" class="form-control" value="<?php echo $accountno; ?>">
        </div>
        
        
        
        
        
        
        
 <div class="form-group">
          <label for="txtagent"> Assigned Sales Person :</label>
          <select name="txtsalesperson" id="txtsalesperson" class="form-control">
            <option value="">--Choose Sales Person--</option>
            <?php 
            $rs = mysql_query("SELECT * FROM tbl_add_employee order by e_name ASC",$link);
          while($rows = mysql_fetch_array($rs)){?>
            <option <?php if($employee == $rows['eid']){echo 'selected';}?> value="<?php echo $rows['eid'];?>"><?php echo $rows['e_name'];?></option>
            <?php } ?>
          </select>
        </div>
        
        
         <?php if($_SESSION['login_type']=='3'){ 
              
                    $loggedemployee =  $_SESSION['objLogin']['user_id'];
              }else{
                  $loggedemployee='';
              } ?>
              
                        
                        <div class="form-group">
                      <label for="txtassignedby">Assigned By :</label>
                        <select name="txtassignedby" >
                       <?php 
                       
                       $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC");
                       while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>" <?php if(isset($_GET['id'])){if($emp['eid']==$leadassignedby){echo 'selected';}}else{ if($emp['eid']==$loggedemployee){echo 'selected';}} ?>>
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </div>

                      <div class="form-group textlozrz">
                          <label class="jibnix"> Choose Plan :</label>
                      <div class="bordollz">    
                        <label for="txthotflag"><input <?php if($leadhotflag=='hot'){echo 'checked'; } ?> value="hot" name="hotflag" type="radio"> Hot</label>
                        <label for="txthotflag"><input <?php if($leadhotflag=='warm'){echo 'checked'; } ?>  value="warm" name="hotflag" type="radio"> Warm</label>
                        <label for="txthotflag"><input <?php if($leadhotflag=='cold'){echo 'checked'; } ?>  value="cold" name="hotflag" type="radio"> Cold</label>
                        </div>
                      </div>




        
                     <div class="form-group  anwth">
                      <label for="checklistnote"> Remark :</label>
                      <textarea name="checklistnote">
                        <?php echo $leadremark; ?>
                      </textarea>
                    </div>
         
        <div class="form-group">
          <label for="txtcheckstatus"><span style="color:red;">*</span> Status :</label>
          <select name="txtcheckstatus" id="txtcheckstatus" class="form-control" required='' >
            <option <?php if('active' == $checkstate){echo 'selected';}?> value="active">Active</option>
            <option <?php if('suspended' == $checkstate){echo 'selected';}?> value="suspended">Suspended</option>
            
          </select>
        </div> 


        <div class="form-group">
                        <label for="txtFSqft">Source</label>
                         <select name="txtsource" id="txtsource" >
                             <?php 

                                      $sourcestatus = mysql_query("SELECT tbl_lead_source.* FROM tbl_lead_source ORDER BY tbl_lead_source.lead_source_id ASC"); 

                                     while($source = mysql_fetch_array($sourcestatus)){ ?>
                                        <option value="<?php echo $source['lead_source_id']; ?>">
                                          <?php echo $source['lead_source_name']; ?>
                                        </option>
                                      <?php } ?>
                      </select>
                      </div>


                       <div class="form-group">
                          <label for="txtleadcontacttype">Contact Type</label>
                          <select name="txtleadcontacttype">
                            <?php 

                            $contacttypes = mysql_query("SELECT tbl_lead_contact_type.* FROM tbl_lead_contact_type ORDER BY tbl_lead_contact_type.contact_type_id ASC"); 

                           while($contacttype = mysql_fetch_array($contacttypes)){ ?>
                              <option value="<?php echo $contacttype['contact_type_id']; ?>">
                                <?php echo $contacttype['contact_type_name']; ?>
                              </option>
                            <?php } ?>

                            
                          </select>

                  </div>
        
        
         <div class="col-sm-12 box box-info box-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="text-align: left;">Manage social Links</th>
                        <th style="text-align: right;"><input type="button" class="add-row btn btn-primary" style="width: 27%;" value="Add Row">  
                        <th>
                            <button type="button" class="delete-row btn btn-danger">Delete Row</button></th>
                        </th>
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="slot_details">
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Social Name</th>
                                        <th>Social Link</th> 

                                    </tr> 
                                      
  <?php
//$pslotno=explode(',',$row['parking_slotno']);
 // $pslottype=explode(',',$row['parking_type']); 

                                    

   



   ?>
   
   
                         <?php  
                         
                         if(isset($_GET['id'])){
                         
                         $socialmedia = mysql_query("SELECT * FROM tbl_lead_social_media WHERE tbl_lead_social_media.lead_social_lead_id ='".$_GET['id']."'");


      while($socials = mysql_fetch_array($socialmedia)){  ?>
     <tr>                          
                                        <td>
                                            
                                            
                                            <input class="vipaxx" type='checkbox' name='record[]' value="<?php echo $socials['lead_social_id']; ?>"></td>
                                        <td><input type='hidden' name='primaryidsocial[]' value="<?php echo $socials['lead_social_id']; ?>">
                                            <input type="text" name="txtsocialname[]" value="<?php echo $socials['lead_social_social_name']; ?>"  class='form-control'  />
                                        </td>    
                                        <td>
                                            <input type="text" name="txtsociallink[]" class='form-control' value="<?php echo $socials['lead_social_link']; ?>" />    
                                        </td>
                                     
                     
                     
                                    </tr>

                                    <?php } }else{ ?>   
   
   
   
   
     <tr>                          
                                        <td>
                                            
                                            
                                            <input class="vipaxx" type='checkbox' name='record[]'><input class="vipaxx" type='hidden' name='primaryidsocial[]' value=''></td>
                                        <td>
                                            <input type="text" name="txtsocialname[]" class='form-control' value="" />
                                        </td>    
                                        <td>
                                            <input type="text" name="txtsociallink[]" class='form-control' value="" />    
                                        </td>
                                     
                     
                     
                                    </tr>

                                   <?php } ?>      
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table></div>

            <div class="col-sm-12 box box-info box-body gj_lead_plansec_div">
              <div class="toggleaddleadplandiv">


                         <div class="box-body">  
                          <div class="divforleaddethead">
                            <?php if(isset($_GET['cc_id'])){ ?>
                              Edit Lead Plan
                            <?php } else { ?>
                              Add Lead Plan
                            <?php } ?>
                          </div>
                            <div class="form-group">
                                <label for="reservation_no"><span style="color:red;"></span>Reservation No :</label>
                                  <input class="form-control" readonly type="text" name="reservation_no" value="<?php echo $reservation_no; ?>">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
                                  <input class="form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="txtchecklistname" value="<?php echo $txtchecklistname; ?>">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklisthistory_company"><span style="color:red;"></span>Company :</label>
                                  <input class="form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="txtchecklisthistory_company" value="<?php echo $txtchecklisthistory_company; ?>">
                              
                             </div> 
                          
                            <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Type :</label>
                                  <select class="form-control gj_historytypes" name="historytypes" disabled="">
                                    
                                      <option value="">
                                                 -- Choose Type --
                                                </option>
                                      <option value="rental" <?php if($historytypes=='rental'){echo 'selected';} ?>>
                                          Rental
                                      </option>
                                      <option value="deal" <?php if($historytypes=='deal'){echo 'selected';} ?>>
                                          Deal
                                      </option>
                                  </select>
                              </div>
                               
                              <div class="form-group">
                                <label for="historydate"><span style="color:red;">*</span>From Date :</label>
                                  <input id="historydate" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="historydate" value=<?php echo $historydate;  ?>>
                              
                              </div> 

                              <div class="form-group">
                                <label for="history_to_date"><span style="color:red;">*</span>To Date :</label>
                                  <input id="history_to_date" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="history_to_date" value=<?php echo $history_to_date;  ?>>                              
                              </div> 
                         
                          
                           
                        
                             
                            <div class="form-group">
                                  <input type="hidden" name="hdn_compl" value="<?php echo $complex; ?>" class="gj_hdn_compl">
                                  <label for="ddlbuilding">Complex :</label>
                                  <select name="complex" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> id="complex" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
                                while($row_cpomplex = mysql_fetch_array($result_complex)){?>
                                    <option <?php if($complex == $row_cpomplex['bldid']){echo 'selected';}?> value="<?php echo $row_cpomplex['bldid'];?>"><?php echo $row_cpomplex['name'];?></option>
                                    <?php } ?>
                                  </select>
                                </div>
                             
                             
                             <div class="form-group">
                                  <input type="hidden" name="hdn_sub_div" value="<?php echo $ddlFloorNo; ?>" class="gj_hdn_sub_div">
                                  <label for="ddlFloorNo">Subdivision :</label>
                                  <select class="form-control" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> name="ddlFloorNo" id="ddlFloorNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['histor_building']!=''){
                                  $result_floor = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$row['histor_building']."'  order by tbl_building_floor.building_floor_id ASC",$link);
                                while($row_floor = mysql_fetch_array($result_floor)){?>
                                    <option <?php if($floor_id == $row_floor['building_floor_id']){echo 'selected';}?> value="<?php echo $row_floor['building_floor_id'];?>"><?php echo $row_floor['floor_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                
                                
                                <div class="form-group">
                                  <input type="hidden" name="hdn_unit" value="<?php echo $ddlUnitNo; ?>" class="gj_hdn_unit">
                                  <label for="ddlUnitNo">Unit :</label>
                                  <select name="ddlUnitNo" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> id="ddlUnitNo" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php 
                                    if($row['history_unit']!=''){
                                  $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$unit_id."' order by uid ASC",$link);
                                while($row_unit = mysql_fetch_array($result_unit)){ ?>
                                    <option <?php if($row['history_unit'] == $row_unit['uid']){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>
                                    <?php } } ?>
                                  </select>
                                </div>
                                
                                <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Status :</label>
                                  <select name="historystatus" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control">
                                      <!-- <option <?php if($historystatus=='confirmed'){echo 'selected';} ?> value="confirmed">
                                          Confirmed
                                      </option> -->

                                      <option <?php if($historystatus=='reserved'){echo 'selected';} ?> value="reserved">
                                          Reserved
                                      </option>
                                  </select>
                              </div>
                                
                             
                             

                              <div class="form-group">
                                <label for="txtFBuilding">Remarks :</label>
                                  <input class="leadtrhet form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="remarkhistory" value=<?php echo $remarkhistory;  ?>>
                              </div>

                       
                               <!----Stage starts-->
                      
                               <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $leadhisid;  ?>">

                               <input type="hidden" name="deal_rental" id="deal_rental_adrd" value="<?php echo $historytypes;  ?>">

                    </div>


                        </div>
              </div>

        <div class="form-group buttonrightclass">
          <?php if(isset($_GET['cc_id'])){ ?>
            <input type="submit" name="submitchecklist" class="btn btn-primary ouis ppp" value="Update"/>
          <?php } else { ?>
            <input type="submit" name="submitchecklist" class="btn btn-primary ouis ppp" value="Add"/>
          <?php } ?>
        </div>
    
       </div>
        
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>

<div id="gj_add_customer_model" class="anhlopquiop modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header orange_header">
        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
        <h3 class="modal-title">Add Customer</h3>
      </div>
      <!-- <div class="modal-body model_view" align="center">
         <div class="model_title"></div> 
      </div> -->
      <div class="modal-body">
        <div class="row">
          <div class="col-xs-12">
              <form id="gj_add_cust_form">
                  
             <div class="col-md-6 col-lg-6 col-xl-12">    
                <div class="form-group">
                    <label for="cust_salutation">Salutation :</label>
                    <?php $salutaion = array('Mr','Ms','Dr') ?>
                    <select  name="cust_salutation" id="cust_salutation">
                      <?php foreach($salutaion as $salut) { ?>
                      <option value="<?php echo $salut ?>">
                        <?php echo $salut; ?>
                      </option>
                    <?php } ?>
                    </select>                    
                </div>
             </div> 

             <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_name">Name : <span style="color:red;">*</span> </label>
                      <input type="text" name="cust_name" value="" id="cust_name" required="" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                 
                <div class="form-group">
                      <label for="contact_no">Contact No : <span style="color:red;">*</span></label>
                      <input type="text" name="contact_no" value="" id="contact_no" required="" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 

                <div class="form-group">
                      <label for="alter_contact_no"> Alternate Contact No : <span style="color:red;">*</span></label>
                      <input type="text" name="alter_contact_no" value="" id="alter_contact_no" />
                </div>
                </div>

                  <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="address"> Address : <span style="color:red;">*</span></label>
                      <input type="text" name="address" value="" id="address" required="" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_email"> Email : <span style="color:red;">*</span></label>
                      <input type="text" name="cust_email" value="" id="cust_email" required="" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="cust_dob"> DOB : <span style="color:red;">*</span></label>
                      <input type="date" name="cust_dob" value="" id="cust_dob" />
                </div>
                </div>
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="company_name"> Company Name : <span style="color:red;">*</span></label>
                      <input type="text" name="company_name" value="" id="company_name" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                      <label for="city"> City : <span style="color:red;">*</span> </label>
                      <input type="text" name="city" value="" id="city" />
                </div>
                </div>
                
                
                 <div class="col-md-6 col-lg-6 col-xl-12"> 
                <div class="form-group">
                    <label for="state"> State/province : <span style="color:red;">*</span></label>
                    <input type="text" name="state" value="" id="state" />
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="country">Country :</label>
                    <input type="text" name="country" value="Cambodia" id="country" />
                       
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                  <div class="form-group">
                    <label for="pincode">Pincode :</label>
                    <input type="text" name="pincode" id="pincode" class="form-control"  value="">
                  </div>
                  </div>
                  
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="bank">Bank Name :</label>
                    <input type="text" name="bank" id="bank" class="form-control" value="">
                  </div>
                  </div>
                  
                   <div class="col-md-6 col-lg-6 col-xl-12"> 
                   
                  <div class="form-group">
                    <label for="bank_acc_no">Bank Account No :</label>
                    <input type="text" name="bank_acc_no" id="bank_acc_no" class="form-control" value="">
                  </div>
                  </div>
                  
                 <div class="col-md-6 col-lg-6 col-xl-12">    

                <div class="form-group">
                    <button type="button" class="btn btn-primary gj_add_cust_but anadzbyuwqnz">Save</button>
                </div>
                </div>
                
                
              </form>              
          </div>
        </div>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
</div>

<!-- Modal -->
    <!--<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">-->
    <!--  <div class="modal-dialog   qwgfsgfafbn" role="document">-->
    <!--    <div class="modal-content anhsgrfsfss">-->
          <!-- <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div> -->
          
            <!--<div class="modal-body anhtfewfgxgzsza">-->
            <!--    <form id="gj_chk_deal_rental">-->
            <!--        <div class="form-group gj_chk_dr_div">-->
            <!--            <select name="deal_rental_hdn" class="form-control gj_deal_rental">-->
            <!--              <option value="">Select Deal Type</option>-->

            <!--              <option selected value="rental"  if($historytypes=='rental'){echo 'selected';} ?>> Rental </option>-->
                          <!--<option value="deal" if($historytypes=='deal'){echo 'selected';} ?>>Deal</option>-->
            <!--            </select>-->

            <!--            <span class="gj_chk_deal_rental_error" style="color: red;"></span>-->
            <!--        </div>-->
            <!--    </form>-->
            <!--</div>-->
          <!-- <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div> -->
    <!--    </div>-->
    <!--  </div>-->
    </div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>
<script>
  $(document).ready(function(){
        $('body').on('click', '.gj_add_cust_but', function(){
          var dataform = $('#gj_add_cust_form').serialize();

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/ajax_add_customer.php"; ?>',
            
            data: dataform,
            success: function(data){
              if(data == 1){
                alert('Add Successfully');
                location.reload();
              } else if(data == 3){
                alert('Email Already Exists');
              }else{
                alert('Added Failed');
              }
            },
           
          });
        });
    
        

        $('body').on('change', '#txtsource', function(){
          var sourceid = $(this).val();
          if(sourceid=='9'){
            $('.extemp').show();
            $('.extref').hide();
            //$('#txtreferalemployee').attr('required','');
           // $('#externalreferal').removeAttr('required');
          }else if(sourceid=='10'){
            $('.extemp').hide();
            $('.extref').show();
            //$('#externalreferal').attr('required','');
            //$('#txtreferalemployee').removeAttr('required');
          }
          else{
            $('.extemp').hide();
            $('.extref').hide();
            //$('#externalreferal').removeAttr('required');
            //$('#txtreferalemployee').removeAttr('required');
          }
         
        });
        });
</script>

<script type="text/javascript">
// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  
    $(".add-row").click(function()
    {  
        var html  = "";
        html     += "<tr> <td><input class='vipaxx' type='checkbox' name='record[]' value=''><input type='hidden' name='primaryidsocial[]' value=''></td>";   
    html     += "<td><input type='text' name='txtsocialname[]' class='form-control' value=''/></td>"; 
        html     += "<td><input type='text' name='txtsociallink[]' class='form-control' value=''/></td>";
   
        html     += "</tr>";      
 
        $("table tbody#slot_details").append(html);
    });
 
    // Find and remove selected table rows
    $(".delete-row").click(function()
    {
        var row_count         = $("#slot_details").find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#slot_details").find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#slot_details tr").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); 



     $('body').on('change', '#txtagent', function(event){

              var agentid=$(this).val();
            
            //$(this).find('[name=submitaddhistory]').attr('disabled','');
           
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/getagencyrepresent.php"; ?>',
          
          data: {agentid:agentid},
          success: function(data){
            $('#txtagentrep').html(data);
          },
         
        });




        });
        


}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->

  $(function() {
    $('.historytime').timepicker();
  });
  $('#historydate5').val('<?= date('Y-m-d') ?>');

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
    //   alert(floorid)
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : floorid},
      success: function(data){
        $('#ddlUnitNo').html(data);
       
      },
     
    });
  });

  $('body').on('change', '#customer', function(){
      var cust = $(this).val();
      if(cust == "add") {
        $('#gj_add_customer_model').modal('show');
      } else {
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/ajax_select_customer.php"; ?>',
          
          data: {cust : cust},
          dataType:"json",
          success: function(data){
            if(data) {
              $('#txtsalutation').val(data.salutation);
              $('#txtpersonname').val(data.cust_name);
              $('#txtmobile').val(data.contact_no);
              $('#txtaltermobile').val(data.alter_contact_no);
              $('#txtemail').val(data.cust_email);
              $('#dobnew').val(data.cust_dob);
              $('#txtcompany').val(data.company_name);
              $('#txtaddress').val(data.address);
              $('#txtBCity').val(data.city);
              $('#txtBState').val(data.state);
              $('#txtBCountry').val(data.country);
              $('#txtBPincode').val(data.pincode);
              $('#txtbankname').val(data.bank);
              $('#txtaccountno').val(data.bank_acc_no);
            }
           
          },     
        });
      }
  });
</script>

<script>
  if($('.gj_hdn_compl').val() && $('.gj_hdn_sub_div').val()) {
    var complex = $('.gj_hdn_compl').val();
    var floor = $('.gj_hdn_sub_div').val();

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : complex, floor : floor},
      success: function(data){
        $('#ddlFloorNo').html(data); 

        if($('.gj_hdn_unit').val()) {
          var unit = $('.gj_hdn_unit').val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#ddlUnitNo').html(data);           
            },
           
          });
        }        
      },             
    });
  }
</script>

<?php include('../footer.php'); ?>

<script>

  var rentel = $('#deal_rental_hdn').val();
  if(rentel){
      $('#deal_rental_adrd').val(rentel);
      $('.gj_historytypes').val(rentel);
  }
  $('#exampleModal').modal('show');

  $('body').on('change', '.gj_deal_rental', function(){
    if($(this).val()) {
      $('#deal_rental_adrd').val($(this).val());
      $('.gj_historytypes').val($(this).val());
      $('#exampleModal').modal('hide');
    }
  });

  <?php if(isset($historytypes) && $historytypes) {
    echo "$('#exampleModal').modal('hide');";
  } ?>
</script>
