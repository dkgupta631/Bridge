<?php 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "invoice/add_receipt.php";
$inv_idsf = $_GET['inv_id'];

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = implode("','", $his_ststs);

$created_user_type = 0;
$created_user = 0;
$created_user_name = '';
$created_user_name = $_SESSION['objLogin']['name'];
$user_name_js = addslashes($created_user_name);

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}
//echo $created_user_type; die;

$lead_id = 0;
$invoice_id = 0;
$receipt_ref_no = 0;
$deal_id = 0;

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && $_GET['lead_id'] > 0){
    $lead_id = $_GET['lead_id'];
}

if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && $_GET['inv_id'] > 0){
    $invoice_id = $_GET['inv_id'];
}

if($lead_id <= 0 && $invoice_id > 0) {
    $lead_qry = mysql_query("SELECT lead_id FROM invoice WHERE invoice_id='" . (int)$invoice_id . "' LIMIT 1", $link);
    if($lead_qry && $lead_row = mysql_fetch_array($lead_qry)) {
        $lead_id = (int)$lead_row['lead_id'];
    }
}

$receipt_id='';
$receipt_date=date('Y-m-d');
$receipt_due_date='';
$receipt_customer_name='';
$receipt_customer_address='';
$receipt_customer_contact='';
$receipt_complex='';
$receipt_sub_division='';
$receipt_unit='';
$receipt_net_amount_paid=0;
$receipt_payment_method='Cash';
$receipt_remarks='';
$status=2;
$addinfo = 'none';
$msg = '';

if(isset($_POST['lead_id'])){
    // print_r($_POST);
    // die();

    if((!isset($_POST['lead_id']) || (int)$_POST['lead_id'] <= 0) && isset($_POST['inv_idss']) && (int)$_POST['inv_idss'] > 0) {
      $lead_qry = mysql_query("SELECT lead_id FROM invoice WHERE invoice_id='" . (int)$_POST['inv_idss'] . "' LIMIT 1", $link);
      if($lead_qry && $lead_row = mysql_fetch_array($lead_qry)) {
        $_POST['lead_id'] = (int)$lead_row['lead_id'];
      }
    }

    if(isset($_POST['receipt_date']) && $_POST['receipt_date']) {
      $_POST['receipt_date'] = date('Y-m-d', strtotime($_POST['receipt_date']));
    } else {
      $_POST['receipt_date'] = date('Y-m-d');
    }
    
    $_POST['receipt_due_date'] = date('Y-m-d', strtotime($_POST['receipt_date']));

    /*if(isset($_POST['receipt_due_date']) && $_POST['receipt_due_date']) {
      $_POST['receipt_due_date'] = date('Y-m-d', strtotime($_POST['receipt_due_date']));
    } else {
      $_POST['receipt_due_date'] = date('Y-m-d');
    }*/

    if(isset($_POST['status']) && $_POST['status']) { } else {
        $_POST['status'] = 2;
    }

    if($_POST['receipt_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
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
         //print_r($_SESSION);die;
         $c_user_id = $_SESSION['objLogin']['user_id'];
          //  echo $c_user_id; die;
        //echo $created_user_type; die;
        if($created_user_type == 3){
            $check_for_block_qry = "SELECT * FROM tbl_add_employee WHERE e_status='1' and eid = '".$c_user_id."'";
        }elseif($created_user_type == 6){
            $check_for_block_qry = "SELECT * FROM staff WHERE s_status='1' and staff_id = '".$c_user_id."'";
        }
        //echo $check_for_block_qry; die;
        $bl_sql = mysql_query($check_for_block_qry);
        //print_r($bl_sql); die;
        if(1==1){
            // if(($bl_sql  && mysql_num_rows($bl_sql) > 0) || $created_user_type != 3 || $created_user_type != 6){

          $sqlquery= "INSERT INTO receipt(receipt_no,lead_id,deal_id,receipt_ref_no,receipt_date,receipt_due_date, receipt_customer_name, receipt_customer_address, receipt_customer_contact, receipt_complex, receipt_sub_division, receipt_unit,receipt_payment_method,receipt_remarks,status,receipt_net_amount_paid,created_user_type,created_user) values('$_POST[receipt_no]','$_POST[lead_id]','$_POST[deal_id]','$_POST[receipt_ref_no]','$_POST[receipt_date]','$_POST[receipt_due_date]','$_POST[receipt_customer_name]','$_POST[receipt_customer_address]','$_POST[receipt_customer_contact]','$_POST[receipt_complex]','$_POST[receipt_sub_division]','$_POST[receipt_unit]','$_POST[receipt_payment_method]','$_POST[receipt_remarks]','$_POST[status]','$_POST[receipt_net_amount_paid]','$created_user_type','$created_user')";

        }
        else{
            die('This user is blocked');
        }
         //echo $sqlquery;die();
        
         $inv_idss = $_POST['inv_idss'];
            // die($inv_idss);
         
        $query= mysql_query($sqlquery,$link);
        // die($query);
        if($query) {
            $last_id = mysql_insert_id();  
           
            
            $inv_ids = array_keys($_POST['invoice_dets_id'] ); 
            // print_r($inv_ids);
            // die();
            
            if(!$inv_ids){
                $item_sql = "INSERT INTO `receipt_details`(receipt_id,invoice_id,amount_paid) VALUES ('".$last_id."','$inv_idss','0')";
                $result_itm_qry=mysql_query($item_sql,$link);
                // die('sd');
            }

            $inv_tt_amt = 0;
            $rec_tt_amt = 0;
            for($i=0; $i<count($_POST['invoice_dets_id']); $i++){
                $iii = $_POST['invoice_dets_id'][$inv_ids[$i]];
                $iia = $_POST['amount_paid'][$inv_ids[$i]];
                $iiaiv = $_POST['inv_amount'][$inv_ids[$i]];
                
               

                if($iii && $iia) {                
                    $item_sql = "INSERT INTO `receipt_details`(receipt_id,invoice_id,amount_paid) VALUES ('".$last_id."','$iii','$iia')";
                    // echo $item_sql; 
                    // die();

                    $result_itm_qry=mysql_query($item_sql,$link);

                    // $inv_tt_amt = $inv_tt_amt + $iiaiv;

                    $tinv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.invoice_id='$iii'");
                    while ($tinv_all_row = mysql_fetch_array($tinv_all_qry)) {
                        $inv_tt_amt = $inv_tt_amt + $tinv_all_row['invoice_net_total'];
                    }

                    $trec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$iii'");
                    while ($trec_all_row = mysql_fetch_array($trec_all_qry)) {
                        $rec_tt_amt = $rec_tt_amt + $trec_all_row['amount_paid'];
                    }

                    $status_inv = 1;
                    $cpmp_inv = 2;
                    if($inv_tt_amt <= $rec_tt_amt) {
                        $cpmp_inv = 1;
                        $status_inv = 2;
                    } else if($inv_tt_amt > $rec_tt_amt) {
                        $status_inv = 3;
                        $cpmp_inv = 2;
                    }


                    /*if($iiaiv == $iia) {
                    } else if($iia == 0) {
                        $status_inv = 2;
                    } else if(0 < $iia) {
                        $status_inv = 3;
                    }*/

                    $rec = $rec_tt_amt;
                    $bal = $iiaiv - $iia;

                    $sqlupdate_inv="UPDATE invoice SET status='$status_inv',invoice_complete='$cpmp_inv',receipt_amount='$rec',balance_amount='$bal' WHERE invoice_id='$iii'";
                    // echo $sqlupdate_inv;die();
                    $query_inv= mysql_query($sqlupdate_inv,$link);

                    $trec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$iii'");
                    while ($trec_all_row = mysql_fetch_array($trec_all_qry)) {
                        $rsts = 1;
                        if($inv_tt_amt == $rec_tt_amt) {
                            $rsts = 2;
                        }
                        
                        $sqlupdate_reccp="UPDATE receipt SET status='$rsts' WHERE receipt_id='$trec_all_row[receipt_id]'";
                        // echo $sqlupdate_reccp;die();
                        $query_rccp= mysql_query($sqlupdate_reccp,$link);
                    }
                } 
            }
            

            $msg="Added Successfully";
            $a_url = WEB_URL . 'invoice/receipt_list.php?m=add&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
            exit();
        } else {
            $msg = "Error in Adding";
            if(function_exists('mysql_error')) {
              $sql_error = mysql_error($link);
              if($sql_error) {
                $msg .= ': ' . $sql_error;
              }
            }
            $addinfo = 'block';
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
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

        if(isset($_POST['receipt_net_amount_paid']) && $_POST['receipt_net_amount_paid'] == 0) { 
            $sqlupdate="UPDATE receipt SET lead_id = '$_POST[lead_id]', deal_id = '$_POST[deal_id]',receipt_ref_no='$_POST[receipt_ref_no]',receipt_date='$_POST[receipt_date]',receipt_due_date='$_POST[receipt_due_date]',receipt_customer_name='$_POST[receipt_customer_name]',receipt_customer_address='$_POST[receipt_customer_address]',receipt_customer_contact='$_POST[receipt_customer_contact]',receipt_complex='$_POST[receipt_complex]',receipt_sub_division='$_POST[receipt_sub_division]',receipt_unit='$_POST[receipt_unit]',receipt_payment_method='$_POST[receipt_payment_method]',receipt_remarks='$_POST[receipt_remarks]',status='$_POST[status]' WHERE receipt_id='$_POST[receipt_id]'";            
        } else {
            $sqlupdate="UPDATE receipt SET lead_id = '$_POST[lead_id]', deal_id = '$_POST[deal_id]',receipt_ref_no='$_POST[receipt_ref_no]',receipt_date='$_POST[receipt_date]',receipt_due_date='$_POST[receipt_due_date]',receipt_customer_name='$_POST[receipt_customer_name]',receipt_customer_address='$_POST[receipt_customer_address]',receipt_customer_contact='$_POST[receipt_customer_contact]',receipt_complex='$_POST[receipt_complex]',receipt_sub_division='$_POST[receipt_sub_division]',receipt_unit='$_POST[receipt_unit]',receipt_payment_method='$_POST[receipt_payment_method]',receipt_remarks='$_POST[receipt_remarks]',status='$_POST[status]',receipt_net_amount_paid='$_POST[receipt_net_amount_paid]' WHERE receipt_id='$_POST[receipt_id]'";
        }
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $inv_ids = array_keys($_POST['invoice_dets_id'] ); 
            // print_r($inv_ids);
            $inv_tt_amt = 0;
            $rec_tt_amt = 0;

            if($inv_ids) {
                $sqlx= "DELETE FROM `receipt_details` WHERE receipt_id = ".$_POST['receipt_id'];
                mysql_query($sqlx,$link); 

                for($i=0; $i<count($_POST['invoice_dets_id']); $i++){
                    $iii = $_POST['invoice_dets_id'][$inv_ids[$i]];
                    $iia = $_POST['amount_paid'][$inv_ids[$i]];
                    $iiaiv = $_POST['inv_amount'][$inv_ids[$i]];

                    if($iii && $iia) {                
                        $item_sql = "INSERT INTO `receipt_details`(receipt_id,invoice_id,amount_paid) VALUES ('".$_POST['receipt_id']."','$iii','$iia')";
                        // echo $item_sql; 
                        // die();

                        $result_itm_qry=mysql_query($item_sql,$link);

                        // $inv_tt_amt = $inv_tt_amt + $iiaiv;

                        $tinv_all_qry = mysql_query("SELECT a.* FROM invoice as a WHERE a.invoice_id='$iii'");
                        while ($tinv_all_row = mysql_fetch_array($tinv_all_qry)) {
                            $inv_tt_amt = $inv_tt_amt + $tinv_all_row['invoice_net_total'];
                        }

                        $trec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$iii'");
                        while ($trec_all_row = mysql_fetch_array($trec_all_qry)) {
                            $rec_tt_amt = $rec_tt_amt + $trec_all_row['amount_paid'];
                        }

                        $status_inv = 1;
                        $cpmp_inv = 2;
                        if($inv_tt_amt <= $rec_tt_amt) {
                            $cpmp_inv = 1;
                            $status_inv = 2;
                        } else if($inv_tt_amt > $rec_tt_amt) {
                            $status_inv = 3;
                            $cpmp_inv = 2;
                        }


                        /*if($iiaiv == $iia) {
                        } else if($iia == 0) {
                            $status_inv = 2;
                        } else if(0 < $iia) {
                            $status_inv = 3;
                        }*/

                        $rec = $rec_tt_amt;
                        $bal = $iiaiv - $iia;

                        $sqlupdate_inv="UPDATE invoice SET status='$status_inv',invoice_complete='$cpmp_inv',receipt_amount='$rec',balance_amount='$bal' WHERE invoice_id='$iii'";
                        // echo $sqlupdate_inv;die();
                        $query_inv= mysql_query($sqlupdate_inv,$link);

                        $trec_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$iii'");
                        while ($trec_all_row = mysql_fetch_array($trec_all_qry)) {
                            $rsts = 1;
                            if($inv_tt_amt == $rec_tt_amt) {
                                $rsts = 2;
                            }
                            
                            $sqlupdate_reccp="UPDATE receipt SET status='$rsts' WHERE receipt_id='$trec_all_row[receipt_id]'";
                            // echo $sqlupdate_reccp;die();
                            $query_rccp= mysql_query($sqlupdate_reccp,$link);
                        }
                    } 
                }    
            }
        
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/receipt_list.php?m=up&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
            exit();
        } else {
            $msg="Error in Adding";
        }
    }
}


$complex = '';
$sub_division = '';
$unit_name = '';
$history_type = '';
$row_ids = array();
$original_created_user_name = '';

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM receipt WHERE receipt_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $receipt_id=$rowcheck['receipt_id'];
  $receipt_no=$rowcheck['receipt_no'];
  $lead_id=$rowcheck['lead_id'];
  $deal_id=$rowcheck['deal_id'];
  $receipt_ref_no=$rowcheck['receipt_ref_no'];
  $receipt_date=$rowcheck['receipt_date'];
  $receipt_due_date=$rowcheck['receipt_due_date'];
  $receipt_customer_name=$rowcheck['receipt_customer_name'];
  $receipt_customer_address=$rowcheck['receipt_customer_address'];
  $receipt_customer_contact=$rowcheck['receipt_customer_contact'];
  $receipt_complex=$rowcheck['receipt_complex'];
  $receipt_sub_division=$rowcheck['receipt_sub_division'];
  $receipt_unit=$rowcheck['receipt_unit'];
  $receipt_payment_method=$rowcheck['receipt_payment_method'];
  $receipt_remarks=$rowcheck['receipt_remarks'];
  $status=$rowcheck['status'];
  $receipt_net_amount_paid=$rowcheck['receipt_net_amount_paid'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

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

    $form_url = WEB_URL . "invoice/add_receipt.php?id=".$_GET['id'];

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $receipt_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $receipt_ref_no = $row_deal['checklist_lead_id'];
        $receipt_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $receipt_customer_address = $row_deal['lead_address'];
        $receipt_customer_contact = $row_deal['checklist_contact_no'];
        $receipt_complex = $row_deal['histor_building'];
        $receipt_sub_division = $row_deal['history_floor'];
        $receipt_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
    }

    $result_ids = mysql_query("SELECT a.* FROM invoice_details as a WHERE a.receipt_id=".$receipt_id);
        
    $row_ids = mysql_fetch_assoc($result_ids);
    // print_r($row_ids);
} else {
    $res_n_code = mysql_query("SELECT * FROM receipt ORDER BY receipt_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $year = date('Y');
    $max_id = "000001";
    $max_st = "PAY/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['receipt_no'];
        // echo $max;
        if(($max)) {
            $max_no = substr($max, 9);
            $max_y = substr($max, 4);
            $max_yr = explode('-', $max_y);

            if(isset($max_yr[0]) && $year == $max_yr[0]) {
              $increment = (int)$max_no + 1;
              $receipt_no = $max_st.sprintf("%06d", $increment);
            } else {
                $receipt_no = $max_st.$max_id;
            }
        } else {
            $receipt_no = $max_st.$max_id;
        }
    } else {
        $receipt_no = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM receipt WHERE receipt_no ='".$receipt_no."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['receipt_id'];
            $max = $n_code['receipt_no'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = substr($max, 9);
                $max_y = substr($max, 4);
                $max_yr = explode('-', $max_y);

                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                  $increment = (int)$max_rid + 1;
                  $receipt_no = $max_st.sprintf("%06d", $increment);
                } else {
                    $receipt_no = $max_st.$max_id;
                }
            } else {
                $receipt_no = $max_st.$max_id;
            }
        }
    }

    $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);

    // echo "SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername WHERE tbl_checklist_history.checklist_forin_id='$lead_id' AND tbl_checklist_history.history_status IN ('".$his_ststs."') ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1";die();
    $row_deal = mysql_fetch_array($result_deal);

    // print_r($row_deal);die();

    $deal_id = 0;
    $receipt_ref_no = '';

    if($row_deal) {
        $deal_id = $row_deal['checlist_his_id'];
        $receipt_ref_no = $row_deal['checklist_lead_id'];
        $receipt_customer_name = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
        $receipt_customer_address = $row_deal['lead_address'];
        $receipt_customer_contact = $row_deal['checklist_contact_no'];
        $receipt_complex = $row_deal['histor_building'];
        $receipt_sub_division = $row_deal['history_floor'];
        $receipt_unit = $row_deal['history_unit'];
        $invoice_owner = $row_deal['dev_name'];

        $complex = $row_deal['complex'];
        $sub_division = $row_deal['sub_division'];
        $unit_name = $row_deal['unit_no'];
        $history_type = $row_deal['history_type'];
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

<?php 
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

?>
<section class="content-header">
  <h1>Receipt</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Receipt</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_recp_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
      
      <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="recp_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="receipt_id" value="<?php echo $receipt_id; ?>">
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="deal_id" value="<?php echo $deal_id; ?>">
            <input type="hidden" name="inv_idss" value="<?php echo $inv_idsf; ?>">
        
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
                                    <label for="receipt_no">Receipt No :</label>

                                    <input type="text" name="receipt_no" id="receipt_no" value="<?php echo $receipt_no; ?>" readonly>                      
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_date">Receipt Date :</label>

                                    <input type="date" name="receipt_date" id="receipt_date" value="<?php echo $receipt_date; ?>">                      
                                </div>
                            </div>

                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_due_date">Due Date :</label>

                                    <input type="date" name="receipt_due_date" id="receipt_due_date" value="<?php echo $receipt_due_date; ?>">
                                </div>
                            </div> -->

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="receipt_ref_no">Reference Code :</label>

                                    <input type="text" name="receipt_ref_no" id="receipt_ref_no" value="<?php echo $receipt_ref_no; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status :</label>

                                    <select name="status" id="status">
                                        <option value=""> Select Status</option>
                                        <option <?php if($status==1){echo 'selected';}?> value="1"> Open</option>
                                        <option <?php if($status==2){echo 'selected';}?> value="2"> Close</option>
                                    </select> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="gj_recp_cus_dets">
                            <input type="hidden" value="<?php echo $receipt_customer_name; ?>" name="receipt_customer_name">
                            <input type="hidden" value="<?php echo $receipt_customer_address; ?>" name="receipt_customer_address">
                            <input type="hidden" value="<?php echo $receipt_customer_contact; ?>" name="receipt_customer_contact">

                            <p class="gj_recp_cus_data">Customer Name : <span><?php echo $receipt_customer_name; ?></span></p>
                            <p class="gj_recp_cus_data">Address : <span><?php echo $receipt_customer_address; ?></span></p>
                            <p class="gj_recp_cus_data">Contact No : <span><?php echo $receipt_customer_contact; ?></span></p>

                            <input type="hidden" name="receipt_complex" value="<?php echo $receipt_complex; ?>">
                            <input type="hidden" name="receipt_sub_division" value="<?php echo $receipt_sub_division; ?>">
                            <input type="hidden" name="receipt_unit" value="<?php echo $receipt_unit; ?>" class="gj_recp_unit">

                            <p class="gj_recp_cmlx_data">Complex : <span><?php echo $complex; ?></span></p>
                            <p class="gj_recp_cmlx_data">Sub Division : <span><?php echo $sub_division; ?></span></p>
                            <p class="gj_recp_cmlx_data">Unit : <span></span><?php echo $unit_name; ?></p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_recp_itm_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice No</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Amount to Pay</th>
                                    </tr>
                                </thead>

                                <tbody class="gj_recp_tbdy">
                                    <?php 
                                    $sts_arr = [1,3];
                                    // print_r($sts_arr);
                                    if(isset($_GET['id']) && $_GET['id']){
                                        $result_ids = mysql_query("SELECT a.*,r.receipt_detail_id,r.amount_paid,r.receipt_id FROM invoice as a LEFT JOIN receipt_details as r ON r.invoice_id=a.invoice_id WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ") AND r.receipt_id=".$receipt_id);
                                    } else {
                                        if(isset($_GET['inv_id']) && $_GET['inv_id'] != '' && $_GET['inv_id'] > 0){
                                            $result_ids = mysql_query("SELECT a.* FROM invoice as a WHERE a.invoice_id='$_GET[inv_id]' AND a.status IN (" . implode(',', $sts_arr) . ")");
                                        } else {
                                            $result_ids = mysql_query("SELECT a.* FROM invoice as a WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ")");
                                        }
                                    }
                                    
                                    // echo "SELECT a.*,r.receipt_detail_id,r.amount_paid,r.receipt_id FROM invoice as a LEFT JOIN receipt_details as r ON r.invoice_id=a.invoice_id WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ") AND r.receipt_id=".$receipt_id;
                                    
                                    // echo "SELECT a.* FROM invoice as a WHERE a.lead_id='$lead_id' AND a.status IN (" . implode(',', $sts_arr) . ")";
                                    // die();

                                    while($value = mysql_fetch_array($result_ids)) {
                                        $inv_net_total  = 0;
                                        $inv_all_qry = mysql_query("SELECT a.* FROM receipt_details as a WHERE a.invoice_id='$value[invoice_id]'");
                                        while ($inv_all_row = mysql_fetch_array($inv_all_qry)) {
                                            $inv_net_total = $inv_net_total + $inv_all_row['amount_paid'];
                                        }

                                        if($value['amount_paid']) { ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" checked name="invoice_dets_id[<?php echo $value['invoice_id'] ?>]" value="<?php echo $value['invoice_id'] ?>" class="gj_recp_itm_id">
                                                </td>

                                                <td>
                                                    <?php echo $value['invoice_no']; ?>
                                                </td>

                                                <td>
                                                    <?php echo date('d F Y', strtotime($value['invoice_due_date'])); ?>
                                                </td>

                                                <td>
                                                    <?php if($value['status']==1){
                                                        echo 'Unpaid';
                                                    } else if($value['status']==2){ 
                                                        echo "Paid";
                                                    } else if($value['status']==3){ 
                                                        echo "Partial";
                                                    } ?>
                                                </td>

                                                <?php if(isset($_GET['id']) && $_GET['id']){ ?>
                                                    <td>
                                                        $ <span class="gj_recp_amt"><?php echo round($value['invoice_net_total'], 2); ?></span>

                                                        <input type="hidden" value="<?php echo round($value['invoice_net_total'], 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['invoice_id'] ?>]">
                                                    </td>
                                                <?php } else { ?>
                                                    <td>
                                                        $ <span class="gj_recp_amt"><?php echo round($value['invoice_net_total'] - $inv_net_total, 2); ?></span>

                                                        <input type="hidden" value="<?php echo round($value['invoice_net_total'] - $inv_net_total, 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['invoice_id'] ?>]">
                                                    </td>
                                                <?php } ?>

                                                <td>
                                                    <input type="text" value="<?php echo $value['amount_paid']; ?>" class="gj_recp_itm_rate" name="amount_paid[<?php echo $value['invoice_id'] ?>]">
                                                </td>
                                            </tr>
                                        <?php } else { ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" checked name="invoice_dets_id[<?php echo $value['invoice_id'] ?>]" value="<?php echo $value['invoice_id'] ?>" class="gj_recp_itm_id">
                                                </td>

                                                <td>
                                                    <?php echo $value['invoice_no']; ?>
                                                </td>

                                                <td>
                                                    <?php echo date('d F Y', strtotime($value['invoice_due_date'])); ?>
                                                </td>

                                                <td>
                                                    <?php if($value['status']==1){
                                                        echo 'Unpaid';
                                                    } else if($value['status']==2){ 
                                                        echo "Paid";
                                                    } else if($value['status']==3){ 
                                                        echo "Partial";
                                                    } ?>
                                                </td>

                                                <td>$ <span class="gj_recp_amt"><?php echo round($value['invoice_net_total'] - $inv_net_total, 2); ?></span></td>

                                                <td>
                                                    <input type="text" value="<?php echo round($value['invoice_net_total'] - $inv_net_total, 2); ?>" class="gj_recp_itm_rate" name="amount_paid[<?php echo $value['invoice_id'] ?>]">

                                                    <input type="hidden" value="<?php echo round($value['invoice_net_total'] - $inv_net_total, 2); ?>" class="gj_recp_itm_amtrate" name="inv_amount[<?php echo $value['invoice_id'] ?>]">
                                                </td>
                                            </tr>
                                        <?php }
                                    } ?>

                                    <tr>
                                        <th colspan="5">Net Amount Paid : </th>
                                        <th>
                                            <p>$ <span class="gj_net_amt_paid"><?php echo $receipt_net_amount_paid; ?></span></p>
                                            <input value="<?php echo $receipt_net_amount_paid; ?>" type="hidden" name="receipt_net_amount_paid" class="gj_net_amt_paid_val">
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="gj_note_inf">Note : Select the Invoices to get added on the Receipt</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_payment_method">Payment Method :</label>

                            <?php // $inv_pm = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund'); ?>
                            <select  name="receipt_payment_method" id="receipt_payment_method">
                                <option value=""> Select Payment Method</option>
                                <?php $inv_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
                                while($inv_pm_row = mysql_fetch_array($inv_pm_result)){ ?>
                                  <option value="<?php echo $inv_pm_row['mode_name'] ?>" <?php if($receipt_payment_method==$inv_pm_row['mode_name']){echo 'selected';}?> > <?php echo $inv_pm_row['mode_name']; ?> </option>
                                <?php } ?>
                            </select>                    
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="receipt_remarks">Remarks :</label>

                            <textarea name="receipt_remarks" id="receipt_remarks" rows="5"><?php echo $receipt_remarks; ?></textarea>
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
                            <button type="button" class="gj_recp_submit_but btn btn-success">Save</button>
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
        tot_amt = 0;
        $(".gj_recp_itm_rate").each(function () {
            if($(this).val() && $(this).closest('tr').find('.gj_recp_itm_id').is(":checked")) {
                tot_amt = tot_amt + parseFloat($(this).val());
            }
        });

        tot_amt = tot_amt.toFixed(2);        
        $('.gj_net_amt_paid').text(tot_amt);
        $('.gj_net_amt_paid_val').val(tot_amt);
    }

    calculate();

    $('body').on('keyup', '.gj_recp_itm_rate', function(event){
        if($(this).closest('tr').find('.gj_recp_amt').text()) {
            if($(this).val() <= parseFloat($(this).closest('tr').find('.gj_recp_amt').text())) {
                calculate();
            } else {
                $(this).val(parseFloat($(this).closest('tr').find('.gj_recp_amt').text()));
                calculate();
                alert('Amount to Pay must be less than or equal to the Invoice Amount');
            }
        }
    });

    $('body').on('change', '.gj_recp_itm_id', function(event){
        calculate();
    });

    $('body').on('click', '.gj_recp_submit_but', function(event){
        var current_user = "<?php echo $user_name_js; ?>";
        var original_user = "<?php echo isset($original_created_user_name) ? $original_created_user_name : ''; ?>";
        var receipt_id = $('#receipt_id').val();
        
        // For UPDATE operations, show original creator; for ADD, show current user
        var display_user = (receipt_id && receipt_id != '') ? original_user : current_user;
        var operation_text = (receipt_id && receipt_id != '') ? 'This receipt was created by' : 'This operation was done by';
        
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
                    $('#recp_form').submit();
                },
                Cancel: function(){
                    // User cancelled, stay on form
                }
            }
        });
    });

    $('body').on('change', '#receipt_due_date', function(event){
        if($(this).val() && $(this).val() < $('#receipt_date').val()) {
            alert('Due Date Greater than of Issue Date');
            $(this).val($('#receipt_date').val());
        }
    });
</script>


<?php include('../footer.php'); ?>
