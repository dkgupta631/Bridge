<?php 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// print_r($_SESSION);die();

$form_url = WEB_URL . "invoice/add_invoice.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = implode("','", $his_ststs);

$created_user_type = 0;
$created_user = 0;
$receipt_amount = 0.00;
$balance_amount = 0.00;
$created_user_name = '';
$created_user_name = $_SESSION['objLogin']['name'];
// die($created_user_name);
// die(json_encode($created_user_name));
$user_name_js = addslashes($created_user_name);


if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$lead_id = 0;
$invoice_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){
    $lead_id = $_GET['lead_id'];
}

$invoice_id='';
$invoice_contact_no='';
$invoice_date=date("Y-m-d");
$invoice_due_date=date("Y-m-d");
$invoice_vat='No';
$invoice_developer='';
$invoice_customer_name='';
$invoice_customer_address='';
$invoice_customer_contact='';
$invoice_complex='';
$invoice_sub_division='';
$invoice_unit='';
$invoice_owner='';
$invoice_sale_type='';
$invoice_billing_period_start='';
$invoice_billing_period_end='';
$invoice_sub_total='';
$invoice_tax='';
$invoice_net_total=0.00;
$invoice_tax_percentage='';
$invoice_payment_method='Cash';
$invoice_notes='';
$invoice_complete=2;
$status=1;

if(isset($_POST['lead_id'])){
    // print_r($_POST);
    // die();
    if(isset($_POST['invoice_date']) && $_POST['invoice_date']) {
      $_POST['invoice_date'] = date('Y-m-d', strtotime($_POST['invoice_date']));
    } else {
      $_POST['invoice_date'] = date('Y-m-d');
    }

    if(isset($_POST['invoice_due_date']) && $_POST['invoice_due_date']) {
      $_POST['invoice_due_date'] = date('Y-m-d', strtotime($_POST['invoice_due_date']));
    } else {
      $_POST['invoice_due_date'] = date('Y-m-d');
    }

    if(isset($_POST['invoice_billing_period_start']) && $_POST['invoice_billing_period_start']) {
      $_POST['invoice_billing_period_start'] = date('Y-m-d', strtotime($_POST['invoice_billing_period_start']));
    } else {
      $_POST['invoice_billing_period_start'] = date('Y-m-d');
    }

    if(isset($_POST['invoice_billing_period_end']) && $_POST['invoice_billing_period_end']) {
      $_POST['invoice_billing_period_end'] = date('Y-m-d', strtotime($_POST['invoice_billing_period_end']));
    } else {
      $_POST['invoice_billing_period_end'] = date('Y-m-d');
    }

    if(isset($_POST['invoice_sale_type']) && $_POST['invoice_sale_type']) { } else {
      $_POST['invoice_sale_type'] = "Rent";
    }

    if(isset($_POST['status']) && $_POST['status']) {
    } else {
      if(isset($_POST['hdn_status']) && $_POST['hdn_status']) {
        $_POST['status'] = $_POST['hdn_status'];
      } else {
        $_POST['status'] = $status;
      }
    }

    if($_POST['invoice_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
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
        //echo $created_user_type; die;
            //print_r($_SESSION);die;
            $c_user_id = $_SESSION['objLogin']['user_id'];
            //echo $c_user_id; die;
        if($created_user_type == 3){
            $check_for_block_qry = "SELECT * FROM tbl_add_employee WHERE e_status='1' and eid = '".$created_user."'";
        }elseif($created_user_type == 6){
            $check_for_block_qry = "SELECT * FROM staff WHERE s_status='1' and staff_id = '".$created_user."'";
        }
        
        $bl_sql = mysql_query($check_for_block_qry);
        //$bl_sql= true;
        //if(($bl_sql  && mysql_num_rows($bl_sql) > 0) || $created_user_type != 3 || $created_user_type != 6){
            if(1==1){

                  $sqlquery= "INSERT INTO invoice(invoice_no,lead_id,deal_id,tax_id,invoice_date,invoice_due_date,invoice_ref_no,invoice_contact_no,invoice_vat,invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_sale_type, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total,invoice_tax,invoice_tax_percentage,invoice_net_total,invoice_payment_method,invoice_notes,status,invoice_complete,created_user_type,created_user,receipt_amount,balance_amount) values('$_POST[invoice_no]','$_POST[lead_id]','$_POST[deal_id]','$_POST[tax_id]','$_POST[invoice_date]','$_POST[invoice_due_date]','$_POST[invoice_ref_no]','$_POST[invoice_contact_no]','$_POST[invoice_vat]','$_POST[invoice_developer]','$_POST[invoice_customer_name]','$_POST[invoice_customer_address]','$_POST[invoice_customer_contact]','$_POST[invoice_complex]','$_POST[invoice_sub_division]','$_POST[invoice_unit]','$_POST[invoice_owner]','$_POST[invoice_sale_type]','$_POST[invoice_billing_period_start]','$_POST[invoice_billing_period_end]','$_POST[invoice_sub_total]','$_POST[invoice_tax]','$_POST[invoice_tax_percentage]','$_POST[invoice_net_total]','$_POST[invoice_payment_method]','$_POST[invoice_notes]','$_POST[status]','$_POST[invoice_complete]','$created_user_type','$created_user','$_POST[receipt_amount]','$_POST[balance_amount]')";
                  //echo $sqlquery; die;
  
        }else{
            die('This user is blocked');
        }
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();    
          
            $inv_all_item=count($_POST['invoice_item_type']);
            $ii_date=$_POST['invoice_item_date'];
            $ii_type=$_POST['invoice_item_type'];
            $ii_item=$_POST['invoice_item'];
            $ii_desc=$_POST['invoice_item_desc'];
            $ii_unit=$_POST['invoice_item_unit'];
            $ii_rate=$_POST['invoice_item_rate'];
            $ii_total=$_POST['invoice_item_total'];
            // print_r($_POST);
            // print_r($_POST['invoice_item_type'][0]);
            // die();
                  
            for($i=0;$i<$inv_all_item;$i++) {
                if($_POST['invoice_item_type'][$i]!='') {  
                    if(isset($ii_date[$i]) && $ii_date[$i]) {
                      $ii_date[$i] = date('Y-m-d', strtotime($ii_date[$i]));
                    } else {
                      $ii_date[$i] = date('Y-m-d');
                    }

                    $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date[$i]','$ii_type[$i]','$ii_item[$i]','$ii_desc[$i]','$ii_unit[$i]','$ii_rate[$i]','$ii_total[$i]')";
                    // echo $item_sql;die();
            
                    $result_itm_qry=mysql_query($item_sql,$link); 

                    $last_det_id = mysql_insert_id();

                    $us_item_sql = "INSERT INTO `invoice_user_stamp`(invoice_id,invoice_detail_id,created_user_type,created_user,module) VALUES ('".$last_id."','".$last_det_id."','$created_user_type','$created_user','Add')";
                    // echo $us_item_sql;die();
            
                    $result_usitm_qry=mysql_query($us_item_sql,$link);
                }  
            }
            $msg="Added Successfully";
            $a_url = WEB_URL . 'invoice/invoice_list.php?m=add&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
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

        $sqlupdate="UPDATE invoice SET lead_id = '$_POST[lead_id]', deal_id = '$_POST[deal_id]',tax_id='$_POST[tax_id]',invoice_date='$_POST[invoice_date]',invoice_due_date='$_POST[invoice_due_date]',invoice_ref_no='$_POST[invoice_ref_no]',invoice_contact_no='$_POST[invoice_contact_no]',invoice_vat='$_POST[invoice_vat]',invoice_developer='$_POST[invoice_developer]',invoice_customer_name='$_POST[invoice_customer_name]',invoice_customer_address='$_POST[invoice_customer_address]',invoice_customer_contact='$_POST[invoice_customer_contact]',invoice_complex='$_POST[invoice_complex]',invoice_sub_division='$_POST[invoice_sub_division]',invoice_unit='$_POST[invoice_unit]',invoice_owner='$_POST[invoice_owner]',invoice_sale_type='$_POST[invoice_sale_type]',invoice_billing_period_start ='$_POST[invoice_billing_period_start]',invoice_billing_period_end='$_POST[invoice_billing_period_end]',invoice_sub_total='$_POST[invoice_sub_total]',invoice_tax='$_POST[invoice_tax]',invoice_tax_percentage='$_POST[invoice_tax_percentage]',invoice_net_total='$_POST[invoice_net_total]',invoice_payment_method='$_POST[invoice_payment_method]',invoice_notes='$_POST[invoice_notes]',status='$_POST[status]',invoice_complete='$_POST[invoice_complete]',receipt_amount='$_POST[receipt_amount]',balance_amount='$_POST[balance_amount]' WHERE invoice_id='$_POST[invoice_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $inv_all_item=count($_POST['invoice_item_type']);
            // print_r($_POST);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            if($inv_all_item) {
              $sqlx= "DELETE FROM `invoice_details` WHERE invoice_id = ".$_POST['invoice_id'];
              mysql_query($sqlx,$link); 
              
              $ii_date=$_POST['invoice_item_date'];
              $ii_type=$_POST['invoice_item_type'];
              $ii_item=$_POST['invoice_item'];
              $ii_desc=$_POST['invoice_item_desc'];
              $ii_unit=$_POST['invoice_item_unit'];
              $ii_rate=$_POST['invoice_item_rate'];
              $ii_total=$_POST['invoice_item_total'];
                    
              for($i=0;$i<$inv_all_item;$i++) {
                  if($_POST['invoice_item_type'][$i]!='') {     
                      if(isset($ii_date[$i]) && $ii_date[$i]) {
                        $ii_date[$i] = date('Y-m-d', strtotime($ii_date[$i]));
                      } else {
                        $ii_date[$i] = date('Y-m-d');
                      }

                      $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$_POST['invoice_id']."','$ii_date[$i]','$ii_type[$i]','$ii_item[$i]','$ii_desc[$i]','$ii_unit[$i]','$ii_rate[$i]','$ii_total[$i]')";
                      // echo $item_sql;die();
              
                      $result_itm_qry=mysql_query($item_sql,$link); 

                      $last_det_id = mysql_insert_id();

                      $us_item_sql = "INSERT INTO `invoice_user_stamp`(invoice_id,invoice_detail_id,created_user_type,created_user,module) VALUES ('".$_POST['invoice_id']."','".$last_det_id."','$created_user_type','$created_user','Add')";
                      // echo $us_item_sql;die();
              
                      $result_usitm_qry=mysql_query($us_item_sql,$link);
                  }  
              }       
            }

            // $bal_amt = 0;
            $rec_tt_amt = 0;
            $in_rec = 0;
            $rec_id = [];
            $trec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$_POST[invoice_id]'");
            while ($trec_all_row = mysql_fetch_array($trec_all_qry)) {
                $rec_tt_amt = $rec_tt_amt + $trec_all_row['amount_paid'];
                $in_rec = 1;
                array_push($rec_id, $trec_all_row['receipt_id']);
            }

            if($in_rec == 1) {
              $close = 2;
              $bal_amt = $_POST['invoice_net_total'] - $rec_tt_amt;
              if($bal_amt == 0) {
                $close = 1;
              }

              $iv_sqlupdate="UPDATE invoice SET invoice_complete='$close' WHERE invoice_id='$_POST[invoice_id]'";
              // echo $iv_sqlupdate;die();
              $iv_query= mysql_query($iv_sqlupdate,$link);

              if(sizeof($rec_id) != 0 && $close == 1) {
                $rec_id = array_unique($rec_id);
                foreach ($rec_id as $rckey => $rcvalue) {
                  $rc_sqlupdate="UPDATE receipt SET status=2 WHERE receipt_id='$rcvalue'"; 
                  $rc_query= mysql_query($rc_sqlupdate,$link);  
                }
              }
            }

        
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/invoice_list.php?m=up&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
        } else {
            $msg="Error in Update";
        }
    }
}


$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM invoice WHERE invoice_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $invoice_id=$rowcheck['invoice_id'];
  $invoice_no=$rowcheck['invoice_no'];
  $lead_id=$rowcheck['lead_id'];
  $deal_id=$rowcheck['deal_id'];
  $invoice_ref_no=$rowcheck['invoice_ref_no'];
  $invoice_date=$rowcheck['invoice_date'];
  $invoice_due_date=$rowcheck['invoice_due_date'];
  $invoice_contact_no=$rowcheck['invoice_contact_no'];
  $invoice_vat=$rowcheck['invoice_vat'];
  $invoice_developer=$rowcheck['invoice_developer'];
  $invoice_customer_name=$rowcheck['invoice_customer_name'];
  $invoice_customer_address=$rowcheck['invoice_customer_address'];
  $invoice_customer_contact=$rowcheck['invoice_customer_contact'];
  $invoice_complex=$rowcheck['invoice_complex'];
  $invoice_sub_division=$rowcheck['invoice_sub_division'];
  $invoice_unit=$rowcheck['invoice_unit'];
  $invoice_owner=$rowcheck['invoice_owner'];
  $invoice_sale_type=$rowcheck['invoice_sale_type'];
  $invoice_billing_period_start=$rowcheck['invoice_billing_period_start'];
  $invoice_billing_period_end=$rowcheck['invoice_billing_period_end'];
  $invoice_sub_total=$rowcheck['invoice_sub_total'];
  $invoice_tax=$rowcheck['invoice_tax'];
  $invoice_net_total=$rowcheck['invoice_net_total'];
  $invoice_tax_percentage=$rowcheck['invoice_tax_percentage'];
  $invoice_payment_method=$rowcheck['invoice_payment_method'];
  $invoice_notes=$rowcheck['invoice_notes'];
  $invoice_complete=$rowcheck['invoice_complete'];
  $status=$rowcheck['status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];
  $receipt_amount=$rowcheck['receipt_amount'];
  $balance_amount=$rowcheck['balance_amount'];

    // Get original creator's name for UPDATE operation
    $original_created_user_name = '';
    if($created_user_type == 3) {
        $sql_usr= mysql_query("SELECT * FROM tbl_add_employee WHERE eid = ".$created_user,$link);
        if($row_usr = mysql_fetch_array($sql_usr)){
            $original_created_user_name = addslashes($row_usr['e_full_name']);
        }
    } else if($created_user_type == 4) {
        $sql_usr= mysql_query("SELECT * FROM tbl_add_rent WHERE rid = ".$created_user,$link);
        if($row_usr = mysql_fetch_array($sql_usr)){
            $original_created_user_name = addslashes($row_usr['r_full_name']);
        }
    } else if($created_user_type == 5) {
        $sql_usr= mysql_query("SELECT * FROM tblsuper_admin WHERE user_id = ".$created_user,$link);
        if($row_usr = mysql_fetch_array($sql_usr)){
            $original_created_user_name = addslashes($row_usr['name']);
        }
    } else if($created_user_type == 6) {
        $sql_usr= mysql_query("SELECT * FROM staff WHERE staff_id = ".$created_user,$link);
        if($row_usr = mysql_fetch_array($sql_usr)){
            $original_created_user_name = addslashes($row_usr['name']);
        }
    } else if($created_user_type == 2) {
        $sql_usr= mysql_query("SELECT * FROM tbl_add_owner WHERE owner_id = ".$created_user,$link);
        if($row_usr = mysql_fetch_array($sql_usr)){
            $original_created_user_name = addslashes($row_usr['o_full_name']);
        }
    }

    $form_url = WEB_URL . "invoice/add_invoice.php?id=".$_GET['id'];

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);
    
    
     $contract =  mysql_query("SELECT * FROM tbl_contract where contract_booking_id=".$row_deal['checlist_his_id']);
     $rowconr =  mysql_fetch_array($contract);
     
     $contract_ref = $rowconr['contreact_ref_no'];
    //  die(json_encode($rowconr)); 

    // print_r($row_deal);die();

    $deal_id = 0;
    $invoice_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $invoice_ref_no = $row_deal['checklist_lead_id'];
        $invoice_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $invoice_customer_address = $row_deal['lead_address'];
        $invoice_customer_contact = $row_deal['checklist_contact_no'];
        $invoice_complex = $row_deal['histor_building'];
        $invoice_sub_division = $row_deal['history_floor'];
        $invoice_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
    }

    $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.invoice_id=".$invoice_id);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);

    $receipt_amount = 0.00;
    $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$rowcheck[invoice_id]'");
    while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
        $receipt_amount = $receipt_amount + $inv_all_row['amount_paid'];
    }

    $balance_amount  = $invoice_net_total - $receipt_amount;
} else {
    $res_n_code = mysql_query("SELECT * FROM invoice ORDER BY invoice_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);
    
    $year = date('Y');
    $max_id = "000001";
    $max_st = "INV/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['invoice_no'];
        // echo $max;
        if(($max)) {
            $max_no = substr($max, 9);
            $max_y = substr($max, 4);
            $max_yr = explode('-', $max_y);

            if(isset($max_yr[0]) && $year == $max_yr[0]) {
              $increment = (int)$max_no + 1;
              $invoice_no = $max_st.sprintf("%06d", $increment);
            } else {
                $invoice_no = $max_st.$max_id;
            }
        } else {
            $invoice_no = $max_st.$max_id;
        }
    } else {
        $invoice_no = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['invoice_id'];
            $max = $n_code['invoice_no'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = substr($max, 9);
                $max_y = substr($max, 4);
                $max_yr = explode('-', $max_y);

                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                  $increment = (int)$max_rid + 1;
                  $invoice_no = $max_st.sprintf("%06d", $increment);
                } else {
                    $invoice_no = $max_st.$max_id;
                }
            } else {
                $invoice_no = $max_st.$max_id;
            }
        }
    }

    // echo $invoice_no;die();

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,biller_profiles.biller_profile_id as dev_id,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN biller_profiles ON biller_profiles.developer_id=tbl_add_admin.aid LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    // echo "SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1";die();
    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $invoice_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $invoice_ref_no = $row_deal['checklist_lead_id'];
        $invoice_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $invoice_customer_address = $row_deal['lead_address'];
        $invoice_customer_contact = $row_deal['checklist_contact_no'];
        $invoice_complex = $row_deal['histor_building'];
        $invoice_sub_division = $row_deal['history_floor'];
        $invoice_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];

        $invoice_developer = $row_deal['dev_id'];
    }
}

    $inv_itm_types = array('Utility','Payment'); 
    $iit_data='<option value="">Select Type</option>';
    foreach($inv_itm_types as $iit) {
        $iit_data.= '<option value="'.$iit.'"> '.$iit.' </option>';
    }

    $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
    // echo "SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1";die();
    $vat_dets = mysql_fetch_array($res_vat_dets);
    $tax_id = 0;
    $tax_rate = 0;

    if($vat_dets) {
        $tax_id = $vat_dets['tax_id'];
        $tax_rate = $vat_dets['vat'];
    }
?>
<section class="content-header">
  <h1>Invoice</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Invoice</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_inv_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="inv_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="deal_id" value="<?php echo $deal_id; ?>">
            <input type="hidden" name="tax_id" value="<?php echo $tax_id; ?>">
            <input type="hidden" name="tax_rate" value="<?php echo $tax_rate; ?>" class="gj_tax_rate">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="invoice_no">Invoice No :</label>

                                    <input type="text" name="invoice_no" id="invoice_no" value="<?php echo $invoice_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_date">Invoice Date :</label>

                                    <input type="date" name="invoice_date" id="invoice_date" value="<?php echo $invoice_date; ?>" min="<?php echo date('Y-m-d'); ?>">                      
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_due_date">Due Date :</label>

                                    <input type="date" name="invoice_due_date" id="invoice_due_date" value="<?php echo $invoice_due_date; ?>" min="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_ref_no">Reference Code :</label>

                                    <input type="text" name="invoice_ref_no" id="invoice_ref_no" value="<?php echo $invoice_ref_no; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="invoice_contact_no">Contact No :</label>

                                    <input type="text" name="invoice_contact_no" id="invoice_contact_no" value="<?php echo $invoice_contact_no; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="invoice_vat">VAT :</label>

                                    <?php $inv_vat = array('Yes','No'); ?>
                                    <select name="invoice_vat" id="invoice_vat">
                                        <option value=""> Select VAT</option>
                                        <?php foreach($inv_vat as $i_vat) { ?>
                                            <option value="<?php echo $i_vat ?>" <?php if($invoice_vat==$i_vat){echo 'selected';}?> > <?php echo $i_vat; ?> </option>
                                        <?php } ?>
                                    </select> 

                                    <p <?php if($invoice_vat=='Yes'){echo 'style="display: block;"';} else { echo 'style="display: none;"'; }?> class="gj_inv_itm_tax">Tax % : <span class="gj_ii_tax"><?php echo $invoice_tax_percentage; ?></span></p>                   
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="invoice_developer">Choose Developer :</label>

                                    <select name="invoice_developer" id="invoice_developer">
                                        <option value=""> Select Developer</option>
                                        <?php $res_devs = mysql_query("SELECT * FROM biller_profiles ORDER BY biller_profile_id DESC",$link);
                                        while($devs = mysql_fetch_array($res_devs)) { ?>
                                            <option value="<?php echo $devs['biller_profile_id'] ?>" <?php if($invoice_developer == $devs['biller_profile_id']){echo 'selected';}?> > <?php echo $devs['company_name']; ?> </option>
                                        <?php } ?>
                                    </select>                    
                                </div>
                            </div>
                        </div>

                        <div class="row gj_inv_dev_dets" style="display: none;">
                            <div class="col-md-6">
                                <div class="gj_inv_dev_infs">
                                    <p class="gj_inv_dev_data"></p>
                                    <p class="gj_inv_dev_data"></p>
                                    <p class="gj_inv_dev_data"></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="gj_inv_dev_infs gj_inv_dev_logo">
                                    <img src="" class="gj_inv_dev_logo_img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="gj_inv_cus_dets">
                            <input type="hidden" value="<?php echo $invoice_customer_name; ?>" name="invoice_customer_name">
                            <input type="hidden" value="<?php echo $invoice_customer_address; ?>" name="invoice_customer_address">
                            <input type="hidden" value="<?php echo $invoice_customer_contact; ?>" name="invoice_customer_contact">

                            <p class="gj_inv_cus_data">Customer Name : <span><?php echo $invoice_customer_name; ?></span></p>
                            <p class="gj_inv_cus_data">Address : <span><?php echo $invoice_customer_address; ?></span></p>
                            <p class="gj_inv_cus_data">Contact No : <span><?php echo $invoice_customer_contact; ?></span></p>
                            <p class="gj_inv_cus_data">Contract Ref : <span><a target="__blank" href="<?php echo WEB_URL. "contract/edit_contract.php?id=".$row_deal['checlist_his_id']."&contractid=" ?>" ><?php echo $contract_ref; ?></a></span></p>
                            
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="gj_inv_cplx_dets">
                            <input type="hidden" name="invoice_complex" value="<?php echo $invoice_complex; ?>">
                            <input type="hidden" name="invoice_sub_division" value="<?php echo $invoice_sub_division; ?>">
                            <input type="hidden" name="invoice_unit" value="<?php echo $invoice_unit; ?>" class="gj_inv_unit">
                            <input type="hidden" name="invoice_owner" value="<?php echo $invoice_owner; ?>">

                            <p class="gj_inv_cmlx_data">Complex : <span><?php echo $complex; ?></span></p>
                            <p class="gj_inv_cmlx_data">Sub Division : <span><?php echo $sub_division; ?></span></p>
                            <p class="gj_inv_cmlx_data">Unit : <span></span><?php echo $unit_name; ?></p>
                            <!-- <p class="gj_inv_cmlx_data">Type : <span><?php echo $history_type; ?></span></p> -->
                            <p class="gj_inv_cmlx_data">Owner Name : <span><?php echo $invoice_owner; ?></span></p>

                            <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="invoice_sale_type">Type :</label>

                                        <?php $inv_sale_type = array('Rent','Sale'); ?>
                                        <select name="invoice_sale_type" id="invoice_sale_type">
                                            <option value=""> Select Type</option>
                                            <?php foreach($inv_sale_type as $i_sale_tpe) { ?>
                                                <option value="<?php echo $i_sale_tpe ?>" <?php if($invoice_sale_type==$i_sale_tpe){echo 'selected';}?> > <?php echo $i_sale_tpe; ?> </option>
                                            <?php } ?>
                                        </select> 
                                    </div>
                                </div>
                            </div> -->

                            <!-- <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_billing_period_start">Billing Period Start :</label>

                                        <input type="date" name="invoice_billing_period_start" id="invoice_billing_period_start" value="<?php echo $invoice_billing_period_start; ?>">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_billing_period_end">Billing Period End :</label>

                                        <input type="date" name="invoice_billing_period_end" id="invoice_billing_period_end" value="<?php echo $invoice_billing_period_end; ?>">
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_inv_itm_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><button type="button" class="btn btn-primary gj_inv_itm_add_but">Add</button></th>
                                        <!-- <th>No</th> -->
                                        <th>Item Type</th>
                                        <th>Item</th>
                                        <th>Description</th>
                                        <th>Units</th>
                                        <th>Rate</th>
                                        <th>Total</th>
                                        <!--<th>Assign By</th>-->
                                    </tr>
                                </thead>

                                <tbody class="gj_inv_tbdy">
                                    <?php if(isset($row_ids) && sizeof($row_ids) != 0) { 
                                        $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.invoice_id=".$invoice_id);
                                        while($value = mysql_fetch_array($result_ids)) { ?>
                                            <tr>
                                                <td>
                                                  <input type="text" readonly class="gj_inv_itm_date" value="<?php if($value['invoice_item_date']) { echo date('d-m-Y', strtotime($value['invoice_item_date'])); } ?>" name="invoice_item_date[]">
                                                </td>

                                                <td>
                                                  <input type="text" readonly class="gj_inv_itm_type" value="<?php echo $value['invoice_item_type']; ?>" name="invoice_item_type[]">
                                                </td>

                                                <td>
                                                    <?php 
                                                        $data_it = '<option value="">Select Item</option>'; 
                                                        $itm_id = '';
                                                        $itm_ne = '';
                                                        if($value['invoice_item_type'] == "Utility") {
                                                            if($invoice_unit) {
                                                                $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$invoice_unit."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
                                                                while($ut_rows = mysql_fetch_array($unitutilityv)){
                                                                    if($value['invoice_item'] == $ut_rows['unit_utility_id']) {
                                                                        $data_it.= '<option selected value="'.$ut_rows['unit_utility_id'].'">'.$ut_rows['utility_master_name'].'</option>';

                                                                        $itm_id = $ut_rows['unit_utility_id'];
                                                                        $itm_ne = $ut_rows['utility_master_name'];
                                                                    } else {
                                                                        $data_it.= '<option value="'.$ut_rows['unit_utility_id'].'">'.$ut_rows['utility_master_name'].'</option>';

                                                                    }
                                                                }
                                                            }

                                                        } else if($value['invoice_item_type'] == "Payment") {
                                                            $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types",$link);
                                                            while($rows_pay = mysql_fetch_array($payment)){
                                                                if($value['invoice_item'] == $rows_pay['payment_type_id']) {
                                                                    $data_it.= '<option selected value="'.$rows_pay['payment_type_id'].'">'.$rows_pay['type_name'].'</option>';

                                                                    $itm_id = $rows_pay['payment_type_id'];
                                                                    $itm_ne = $rows_pay['type_name'];
                                                                } else {
                                                                    $data_it.= '<option value="'.$rows_pay['payment_type_id'].'">'.$rows_pay['type_name'].'</option>';
                                                                }
                                                            }
                                                        }
                                                    ?>

                                                    <input type="hidden" readonly class="gj_inv_itm" value="<?php echo $itm_id; ?>" name="invoice_item[]">

                                                    <input type="text" readonly class="gj_inv_itm_hdn" value="<?php echo $itm_ne; ?>" name="invoice_item_hdn[]">
                                                </td>

                                                <td><textarea readonly class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"><?php echo $value['invoice_item_desc']; ?></textarea></td>

                                                <td><input readonly type="number" class="gj_inv_itm_unit" value="<?php echo $value['invoice_item_unit']; ?>" name="invoice_item_unit[]"></td>

                                                <td><input readonly type="text" value="<?php echo $value['invoice_item_rate']; ?>" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td>

                                                <td><input readonly type="text" value="<?php echo $value['invoice_item_total']; ?>" class="gj_inv_itm_total" name="invoice_item_total[]" readonly></td></tr>
                                                
                                                <?php
                                                 $result = mysql_query("SELECT a.* FROM invoice_user_stamp as a WHERE a.invoice_id=".$invoice_id);
                                                 $row_name = mysql_fetch_array($result_deal);
                                                 
                                                
                                                ?>
                                                <!--<td><input readonly type="text" value="" class="gj_inv_itm_total" readonly></td></tr>-->
                                        <?php }
                                    } ?>
                                </tbody>
                            </table>

                            <table class="table table-striped table-bordered">
                                <tbody class="gj_inv_ntbdy">
                                    <tr>
                                        <td colspan="7" class="gj_inv_itm_td_tots">
                                            <p class="gj_inv_itm_stot">Total : <span class="gj_ii_subtot"><?php echo $invoice_sub_total; ?></span></p>
                                            <p class="gj_inv_itm_tax_val">Tax % : <span class="gj_ii_tax_val"><?php echo $invoice_tax; ?></span></p>
                                            <p class="gj_inv_itm_ntot">Net Total : <span class="gj_ii_net_tot"><?php echo number_format((float)$invoice_net_total, 2, '.', ''); ?></span></p>

                                            <p class="gj_inv_itm_ramt">Receipt Amount : <span class="gj_ii_rec_amt"><?php echo number_format((float)$receipt_amount, 2, '.', ''); ?></span></p>

                                            <p class="gj_inv_itm_bamt">Balance to Pay : <span class="gj_ii_bal_amt"><?php echo number_format((float)$balance_amount, 2, '.', ''); ?></span></p>

                                            <input type="hidden" name="invoice_sub_total" value="<?php echo $invoice_sub_total; ?>" class="gj_inv_sub_tot">
                                            <input type="hidden" name="invoice_tax" value="<?php echo $invoice_tax; ?>" class="gj_inv_tax">
                                            <input type="hidden" name="invoice_tax_percentage" value="<?php echo $invoice_tax_percentage; ?>" class="gj_inv_tax_perc">
                                            <input type="hidden" name="invoice_net_total" value="<?php echo $invoice_net_total; ?>" class="gj_inv_net_tot">

                                            <input type="hidden" name="receipt_amount" value="<?php echo $receipt_amount; ?>" class="gj_inv_ramt">
                                            <input type="hidden" name="balance_amount" value="<?php echo $balance_amount; ?>" class="gj_inv_bamt">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <p class="gj_inv_tnx">Thanks for the payment...</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_payment_method">Payment Method :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select  name="invoice_payment_method" id="invoice_payment_method">
                                <option value=""> Select Payment Method</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if($invoice_payment_method==$inv_pm_row['mode_name']){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_notes">Notes :</label>

                            <textarea name="invoice_notes" id="invoice_notes" rows="5"><?php echo $invoice_notes; ?></textarea>

                            <input type="hidden" name="hdn_status" value="<?php echo $status; ?>" class="gj_hdn_status">
                        </div>
                    </div>

                    <!-- <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status :</label>

                            <select name="status" id="status">
                                <option value=""> Select Status</option>
                                <option <?php if($status==1){echo 'selected';}?> value="1"> Unpaid</option>
                                <option <?php if($status==2){echo 'selected';}?> value="2"> Paid</option>
                                <option <?php if($status==3){echo 'selected';}?> value="3"> Partial</option>
                                
                                <?php if(isset($invoice_id) && $invoice_id) { 
                                  $rec_chk = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id=".$invoice_id);
                                  if($row_recchk = mysql_fetch_array($rec_chk)) { ?>
                                    <option disabled <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                    <option disabled <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } else { ?>
                                    <option <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                    <option <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                  <?php } 
                                } else { ?>
                                  <option <?php if($status==4){echo 'selected';}?> value="4"> Bad Dept</option>
                                  <option <?php if($status==5){echo 'selected';}?> value="5"> Void</option>
                                <?php } ?>
                                    
                            </select> 
                        </div>
                    </div> -->

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="invoice_complete">Is Invoice Editing Complete :</label>

                            <div class="gj_inv_compt_div">
                              <span><input type="radio" <?php if($invoice_complete == 1) { echo "checked"; } ?> name="invoice_complete" class="gj_invoice_complete" value="1">Yes</span>

                              <span><input type="radio" <?php if($invoice_complete == 2) { echo "checked"; } ?> name="invoice_complete" class="gj_invoice_complete" value="2">No</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="created_user_type">User stamp :</label>

                            <?php  
                              if($created_user && $created_user_type) {
                                if($created_user_type == 1) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_admin WHERE aid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['name'].' (Developer)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 2) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_owner WHERE ownid =".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['o_name'].' (Owner)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 3) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_employee WHERE eid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['e_name'].' (Employee)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 4) {
                                  $sql_usr= mysql_query("SELECT * FROM tbl_add_rent WHERE rid = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['r_full_name'].' (Renter)" name="crte_user">';
                                  } 
                                } else if($created_user_type == 5) {
                                  $sql_usr=mysql_query("SELECT * FROM tblsuper_admin WHERE user_id = ".$created_user,$link);
                                  if($row_usr = mysql_fetch_array($sql_usr)){
                                    echo '<input type="text" readonly value="'.$row_usr['name'].' (Super Admin)" name="crte_user">';
                                  } 
                                } else {
                                  echo '<input type="text" readonly value="" name="crte_user">';
                                }
                              }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="button" class="gj_inv_submit_but btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    function calculate() {
        var sub_total = 0.00;
        var tax = 0.00;
        var tax_perc = 0.00;
        var total = 0.00;
        var ramt = 0.00;
        var bamt = 0.00;

        $(".gj_inv_itm_total").each(function () {
            sub_total = sub_total + parseFloat($(this).val());
        });

        if($('.gj_inv_tax_perc').val()) {
            tax_perc = parseFloat($('.gj_inv_tax_perc').val());
        }

        if($('.gj_inv_ramt').val()) {
            ramt = parseFloat($('.gj_inv_ramt').val());
        }

        tax = sub_total * (tax_perc / 100);

        total = sub_total + tax;

        bamt = total - ramt; 

        sub_total = sub_total.toFixed(2);        
        $('.gj_ii_subtot').text(sub_total);
        $('.gj_inv_sub_tot').val(sub_total);

        $('.gj_ii_tax').text(tax_perc);

        tax = tax.toFixed(2);        
        $('.gj_ii_tax_val').text(tax);
        $('.gj_inv_tax').val(tax);

        total = total.toFixed(2);        
        $('.gj_ii_net_tot').text(total);
        $('.gj_inv_net_tot').val(total);

        bamt = bamt.toFixed(2);        
        $('.gj_ii_bal_amt').text(bamt);
        $('.gj_inv_bamt').val(bamt);
    }

    var s_no = 0;
    <?php if(isset($row_ids) && sizeof($row_ids) != 0) {
        echo 's_no='.count($row_ids).';';
    } ?>
    $('body').on('click', '.gj_inv_itm_add_but', function(event){
        s_no = s_no + 1;
        const user_id = "<?php echo $created_user_name; ?>"
        // $(".gj_inv_tbdy").prepend('<tr><td>'+s_no+'</td><td><select class="gj_inv_itm_type" name="invoice_item_type[]"><?php echo $iit_data; ?></select></td><td><select class="gj_inv_itm" name="invoice_item[]"><option value="">Select Item</option></select></td><td><textarea class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="invoice_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" name="invoice_item_total[]" readonly></td></tr>');

        $(".gj_inv_tbdy").append('<tr class="gj_inv_itm_tr"><td class="gj_inv_itm_date_td"><i class="fa fa-trash-o gj_inv_itm_del"></i> <input type="date" class="gj_inv_itm_date" value="<?php echo date('Y-m-d'); ?>" name="invoice_item_date[]" min="<?php echo date('Y-m-d'); ?>"></td><td><select class="gj_inv_itm_type" name="invoice_item_type[]"><?php echo $iit_data; ?></select></td><td><select class="gj_inv_itm" name="invoice_item[]"><option value="">Select Item</option></select></td><td><textarea class="gj_inv_itm_desc" name="invoice_item_desc[]" rows="2"></textarea></td><td><input type="number" class="gj_inv_itm_unit" name="invoice_item_unit[]"></td><td><input type="text" class="gj_inv_itm_rate" name="invoice_item_rate[]"></td><td><input type="text" class="gj_inv_itm_total" id="amount_total_c" name="invoice_item_total[]" readonly></td></tr>');
    });

    $('body').on('click', '.gj_inv_itm_del', function(event){
        s_no = s_no - 1;
        // alert($(this))
        // alert($('.gj_inv_itm_total').val())
        // alert()
        // $(".gj_ii_net_tot").empty();
     
        var total = $('.gj_ii_subtot').text() - $(this).closest('tr').find('.gj_inv_itm_total').val();
        var netotal = $('.gj_ii_net_tot').text() - $(this).closest('tr').find('.gj_inv_itm_total').val();
        // alert(minus);
        $('.gj_ii_bal_amt').text(0);
        $('.gj_ii_net_tot').text(netotal);
        $('.gj_ii_subtot').text(total);
        $(this).closest('tr').remove();
    });

    $('body').on('keyup', '.gj_inv_itm_rate', function(event){
        var rate = parseFloat($(this).val());
        var i_unit = 0;

        if($(this).closest('tr').find('.gj_inv_itm_unit').val()) {
            i_unit = parseInt($(this).closest('tr').find('.gj_inv_itm_unit').val());
        }

        sub_tot = rate * i_unit;
        sub_tot = sub_tot.toFixed(2);  

        $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
        calculate();
    });

    $('body').on('keyup', '.gj_inv_itm_unit', function(event){
        var i_unit = parseInt($(this).val());
        var rate = 0;

        if($(this).closest('tr').find('.gj_inv_itm_rate').val()) {
            rate = parseFloat($(this).closest('tr').find('.gj_inv_itm_rate').val());
            
            sub_tot = rate * i_unit;
            sub_tot = sub_tot.toFixed(2);

            $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
            calculate();
        }
    });

    $('body').on('change', '.gj_inv_itm_unit', function(event){
        var i_unit = parseInt($(this).val());
        var rate = 0;

        if($(this).closest('tr').find('.gj_inv_itm_rate').val()) {
            rate = parseFloat($(this).closest('tr').find('.gj_inv_itm_rate').val());
            
            sub_tot = rate * i_unit;
            sub_tot = sub_tot.toFixed(2);

            $(this).closest('tr').find('.gj_inv_itm_total').val(sub_tot);
            calculate();
        }
    });

    $('body').on('change', '.gj_inv_itm_type', function(event){
        var type = $(this).val();
        var unit = '';
        var ths = $(this);
       
        if($('.gj_inv_unit').val()) {
            unit = $('.gj_inv_unit').val();

            $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."invoice/ajax_select_item.php"; ?>',
              
                data: {type:type, unit:unit},
                success: function(data){
                    ths.closest('tr').find('.gj_inv_itm').html(data);
                }        
            });
        }
    });

    $('body').on('change', '#invoice_vat', function(event){
        if($(this).val() == "No") {
            $('.gj_inv_tax_perc').val('0'); 
            $('.gj_inv_itm_tax').slideUp();
            $('.gj_ii_tax').text('0');
        } else {
            var gj_tax_rate = $('.gj_tax_rate').val();
            $('.gj_inv_tax_perc').val(gj_tax_rate); 
            $('.gj_ii_tax').text(gj_tax_rate);
            $('.gj_inv_itm_tax').slideDown();
        }
        
        calculate();
    });

    if($('#invoice_vat').val() == "No") {
        $('.gj_inv_tax_perc').val('0'); 
        $('.gj_inv_itm_tax').slideUp();
        $('.gj_ii_tax').text('0');
    } else {
        var gj_tax_rate = $('.gj_tax_rate').val();
        $('.gj_inv_tax_perc').val(gj_tax_rate); 
        $('.gj_ii_tax').text(gj_tax_rate);
        $('.gj_inv_itm_tax').slideDown();
    }

    $('body').on('change', '#invoice_developer', function(event){
        var biller = $(this).val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."invoice/ajax_biller_details.php"; ?>',
          
            data: {biller:biller},
            success: function(data){
                $('.gj_inv_dev_dets').html(data);
                $('.gj_inv_dev_dets').slideDown();
            }        
        });
    });

    if($('#invoice_developer').val()) {
       var biller = $('#invoice_developer').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."invoice/ajax_biller_details.php"; ?>',
          
            data: {biller:biller},
            success: function(data){
                $('.gj_inv_dev_dets').html(data);
                $('.gj_inv_dev_dets').slideDown();
            }        
        }); 
    }

    $('body').on('click', '.gj_inv_submit_but', function(event){
        var current_user = "<?php echo $user_name_js; ?>";
        var original_user = "<?php echo isset($original_created_user_name) ? $original_created_user_name : ''; ?>";
        var invoice_id = $('#invoice_id').val();
        
        // For UPDATE operations, show original creator; for ADD, show current user
        var display_user = (invoice_id && invoice_id != '') ? original_user : current_user;
        var operation_text = (invoice_id && invoice_id != '') ? 'This invoice was created by' : 'This operation was done by';
        
        $.confirm({
            title: 'Confirm Operation',
            content: operation_text + ' <strong>' + display_user + '</strong>.<br><br>Please confirm and verify all the data before submission!',
            icon: 'fa fa-exclamation',
            theme: 'modern',
            closeIcon: true,
            animation: 'scale',
            type: 'blue',
            buttons: {
                Confirm: function(){
                    $('#inv_form').submit();
                },
                Cancel: function(){
                    // User cancelled, stay on form
                }
            }
        });
    });

    $('body').on('change', '#invoice_due_date', function(event){
        if($(this).val() && $(this).val() < $('#invoice_date').val()) {
            alert('Due Date Greater than of Issue Date');
            $(this).val($('#invoice_date').val());
        }
    });
</script>


<?php include('../footer.php'); ?>