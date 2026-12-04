<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); exit; }
if ($_SESSION['login_type'] != 5) {
  $financeRevenueReadPrivilege = mysql_query("SELECT p.list FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int) $_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History' LIMIT 1", $link);
  $financeRevenueReadRow = $financeRevenueReadPrivilege ? mysql_fetch_assoc($financeRevenueReadPrivilege) : false;
  if (!$financeRevenueReadRow || $financeRevenueReadRow['list'] != 1) { header('Location: ' . WEB_URL . 'dashboard.php?ad=acd'); exit; }
}
function financeRevenueEscape($value) { global $link; return mysql_real_escape_string((string) $value, $link); }
function financeRevenueText($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function financeRevenueAddDailyItem(&$items, $label, $amount) {
  if (!isset($items[$label])) {
    $items[$label] = array('amount' => 0, 'count' => 0);
  }
  $items[$label]['amount'] += $amount;
  $items[$label]['count']++;
}
$financeRevenueToday = date('Y-m-d');
$financeRevenueFromDate = $financeRevenueToday;
$financeRevenueToDate = $financeRevenueToday;
$financeRevenueDateError = '';
$requestedFromDate = isset($_GET['srh_inv_issue_date']) && is_string($_GET['srh_inv_issue_date']) ? trim($_GET['srh_inv_issue_date']) : $financeRevenueToday;
$requestedToDate = isset($_GET['srh_inv_due_date']) && is_string($_GET['srh_inv_due_date']) ? trim($_GET['srh_inv_due_date']) : $requestedFromDate;
$parsedFromDate = DateTime::createFromFormat('!Y-m-d', $requestedFromDate);
$parsedToDate = DateTime::createFromFormat('!Y-m-d', $requestedToDate);
$validFromDate = $parsedFromDate && $parsedFromDate->format('Y-m-d') === $requestedFromDate && $requestedFromDate <= $financeRevenueToday;
$validToDate = $parsedToDate && $parsedToDate->format('Y-m-d') === $requestedToDate && $requestedToDate <= $financeRevenueToday;
if (!$validFromDate || !$validToDate) {
  $financeRevenueDateError = 'Enter valid dates that are not in the future.';
} elseif ($requestedFromDate > $requestedToDate) {
  $financeRevenueDateError = 'From date must be on or before To date.';
} else {
  $financeRevenueFromDate = $requestedFromDate;
  $financeRevenueToDate = $requestedToDate;
}
$_GET['srh_inv_issue_date'] = $financeRevenueFromDate;
$_GET['srh_inv_due_date'] = $financeRevenueToDate;
$v_date = ''; $month_id = ''; $xyear = ''; $button_text = $_data['submit'];
if (isset($_GET['issue_date'])) { $v_date = $_GET['issue_date']; }
if (isset($_GET['mid'])) { $month_id = $_GET['mid']; }
if (isset($_GET['xyear'])) { $xyear = $_GET['xyear']; }
$rep_name = 'Bridge_' . date('dmY') . '_finance_revenue_report.doc';
$form_url = WEB_URL . 'new_reports/finance_revenue_report.php';
?>

<section class="content-header">
  <h1>Finance Revenue Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/finance_revenue_report.php">Report</a></li>
    <li class="active">Finance Revenue Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>report/report.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Finance Revenue Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/finance_revenue_report.php">Finance Revenue Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && $_GET['srh_complex']==$buildrow_se['bldid']){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date'] && (isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date'])){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['srh_inv_issue_date'])).' - '.date('d-m-Y', strtotime($_GET['srh_inv_due_date'])).'</li>';
              } else if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['srh_inv_issue_date'])).'</li>';                
              } else if(isset($_GET['srh_inv_due_date']) && $_GET['srh_inv_due_date']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['srh_inv_due_date'])).'</li>';                
              } else {
                echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['srh_inv_issue_date'] = date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ 
                      if(isset($_GET['srh_complex']) && $_GET['srh_complex']==$buildrow['bldid']){ ?>
                        <option selected value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } else { ?>
                        <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                      <?php } ?>
                  <?php
                    }
                    ?>
            </select>
          </div>
          
          <div class="form-group">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="unitselect">Unit Profile :</label>
            <select id="srh_unit_profile" name="srh_unit_profile" class="gj_srh_unit_profile form-control">
                <option value="">All</option>
                <option value="">Select Unit Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ 
                    if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']==$u_p_row['unit_profile_id']){ ?>
                      <option selected value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } else { ?>
                      <option value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                    <?php } ?>
                  <?php } ?>
            </select>
          </div> -->

          <div class="form-group">
            <label for="srh_inv_issue_date">From Date :</label>
            <input type="date" id="srh_inv_issue_date" name="srh_inv_issue_date" max="<?php echo financeRevenueText($financeRevenueToday); ?>" value="<?php echo financeRevenueText($financeRevenueFromDate); ?>" class="gj_srh_inv_issue_date form-control" required>
          </div>

          <div class="form-group">
            <label for="srh_inv_due_date">To Date :</label>
            <input type="date" id="srh_inv_due_date" name="srh_inv_due_date" min="<?php echo financeRevenueText($financeRevenueFromDate); ?>" max="<?php echo financeRevenueText($financeRevenueToday); ?>" value="<?php echo financeRevenueText($financeRevenueToDate); ?>" class="gj_srh_inv_due_date form-control" required>
          </div>

          <div class="form-group fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <?php if ($financeRevenueDateError !== '') { ?>
        <p class="alert alert-danger" role="alert"><?php echo financeRevenueText($financeRevenueDateError); ?></p>
      <?php } ?>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php if ($financeRevenueDateError === '') { ?>
    <div class="row">
      <div class="col-md-12">
        <div class="gj_rev_rep_dwn_btns">
          <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

          <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

          <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a> 
        </div>
      </div>
    </div>

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_iss_dte_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $hs_oridate_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && (int) $_GET['srh_complex'] > 0){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".(int) $_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && (int) $_GET['srh_floor'] > 0){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".(int) $_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && (int) $_GET['srh_unit'] > 0){
          $hs_unt_qry=" AND tbl_add_unit.uid='".(int) $_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".(int) $_GET['srh_unit_profile']."'";
        }

        $dateRangeSql = " BETWEEN '" . $financeRevenueFromDate . "' AND '" . $financeRevenueToDate . "'";
        $dayAfterTo = clone $parsedToDate;
        $dayAfterTo->modify('+1 day');
        $dateStartSql = " >= '" . $financeRevenueFromDate . "'";
        $dateEndSql = " < '" . $dayAfterTo->format('Y-m-d') . "'";
        $hs_oridate_qry = " AND other_revenues.revenue_date" . $dateStartSql . " AND other_revenues.revenue_date" . $dateEndSql;
        $hs_iss_dte_qry = " AND invoice_details.invoice_item_date" . $dateStartSql . " AND invoice_details.invoice_item_date" . $dateEndSql;
        $dailyRevenue = array();
        for ($day = clone $parsedFromDate; $day <= $parsedToDate; $day->modify('+1 day')) {
          $dailyRevenue[$day->format('Y-m-d')] = array(
            'snapshot' => false, 'contracts' => array(), 'base' => 0,
            'adjustments' => 0, 'invoice' => 0, 'bills' => 0,
            'invoice_items' => array(), 'bill_items' => array()
          );
        }
        $coverage = mysql_query("SELECT DISTINCT rcrh_date FROM revenue_contact_report_history WHERE rcrh_date" . $dateRangeSql, $link);
        while ($coverage && $snapshot = mysql_fetch_assoc($coverage)) {
          $dailyRevenue[$snapshot['rcrh_date']]['snapshot'] = true;
        }

        $res_arr = [];
        $res_array = [];
        $complex_array = [];
        $unit_array = [];
        $rental = 0;
        $rental_inv_no = 0;
        $sec_dep = 0;
        $sec_dep_inv_no = 0;
        $tot_dep = 0;
        $tot_dep_inv_no = 0;
        $tot = 0;
        $tot_inv_no = 0;
        $net_tot = 0;
        $net_tot_inv_no = 0;
        $tot_crev = 0;
        $tot_irev = 0;
        $tot_con_rev = 0;

        $inv_stas = [1,2,3];

        $net_tot_rev = 0;
        $tot_inv_rev = 0;
        $tot_rev = 0;
        $tot_base_rev = 0;
        $tot_adjustment = 0;
        $tot_rev_rec = 0;

        
        $historyFilters = " AND h.rcrh_date BETWEEN '" . financeRevenueEscape($financeRevenueFromDate) . "' AND '" . financeRevenueEscape($financeRevenueToDate) . "' AND h.rcrh_date <= '" . $financeRevenueToday . "'";
        if (isset($_GET['srh_complex']) && (int) $_GET['srh_complex'] > 0) {
          $historyFilters .= " AND h.complex_id = '" . (int) $_GET['srh_complex'] . "'";
        }
        if (isset($_GET['srh_floor']) && (int) $_GET['srh_floor'] > 0) {
          $historyFilters .= " AND h.sub_division_id = '" . (int) $_GET['srh_floor'] . "'";
        }
        if (isset($_GET['srh_unit']) && (int) $_GET['srh_unit'] > 0) {
          $historyFilters .= " AND h.unit_id = '" . (int) $_GET['srh_unit'] . "'";
        }
        $c_result_qry = mysql_query("SELECT h.rcrh_date, h.complex, h.unit, h.revenue
          FROM revenue_contact_report_history h
          JOIN (SELECT MAX(h.rcrh_id) AS latest_id FROM revenue_contact_report_history h
                WHERE 1 = 1" . $historyFilters . " GROUP BY h.rcrh_date, h.contract_id) daily_contract
            ON daily_contract.latest_id = h.rcrh_id
          ORDER BY h.complex, h.unit", $link);
        while ($c_result_qry && $contract = mysql_fetch_assoc($c_result_qry)) {
          $amount = (float) $contract['revenue'];
          $date = $contract['rcrh_date'];
          $complex = $contract['complex'];
          $unit = $contract['unit'];
          $tot_base_rev += $amount;
          $tot_rev_rec++;
          $dailyRevenue[$date]['base'] += $amount;
          if (!isset($dailyRevenue[$date]['contracts'][$complex])) {
            $dailyRevenue[$date]['contracts'][$complex] = array('amount' => 0, 'count' => 0);
          }
          $dailyRevenue[$date]['contracts'][$complex]['amount'] += $amount;
          $dailyRevenue[$date]['contracts'][$complex]['count']++;
          if (!isset($complex_array[$complex])) {
            $complex_array[$complex] = array('c_amt' => 0, 'c_rec' => 0, 'amt' => 0, 'no_inv' => 0);
          }
          $complex_array[$complex]['c_amt'] += $amount;
          $complex_array[$complex]['c_rec']++;
          if (!isset($unit_array[$unit])) {
            $unit_array[$unit] = array('c_amt' => 0, 'c_rec' => 0, 'amt' => 0, 'no_inv' => 0);
          }
          $unit_array[$unit]['c_amt'] += $amount;
          $unit_array[$unit]['c_rec']++;
        }

        // Adjustments belong to their own saved date, even when that date has no contract snapshot.
        $adjustmentFilters = '';
        if (!empty($_GET['srh_complex'])) {
          $adjustmentFilters .= " AND a.complex = (SELECT name FROM tbl_add_building_info WHERE bldid = " . (int) $_GET['srh_complex'] . ")";
        }
        if (!empty($_GET['srh_floor'])) {
          $adjustmentFilters .= " AND a.subdivision = (SELECT f.floor_no FROM tbl_building_floor bf JOIN tbl_add_floor f ON f.fid = bf.floor_id WHERE bf.building_floor_id = " . (int) $_GET['srh_floor'] . ")";
        }
        if (!empty($_GET['srh_unit'])) {
          $adjustmentFilters .= " AND a.unit = (SELECT unit_no FROM tbl_add_unit WHERE uid = " . (int) $_GET['srh_unit'] . ")";
        }
        $adjustments = mysql_query("SELECT a.adjustment_date, SUM(a.revenue) AS amount
          FROM finance_revenue_entries a WHERE a.status = 'Active' AND a.adjustment_date" . $dateRangeSql
          . $adjustmentFilters . " GROUP BY a.adjustment_date", $link);
        while ($adjustments && $adjustment = mysql_fetch_assoc($adjustments)) {
          $dailyRevenue[$adjustment['adjustment_date']]['adjustments'] = (float) $adjustment['amount'];
          $tot_adjustment += (float) $adjustment['amount'];
        }
        $tot_rev = $tot_base_rev + $tot_adjustment;

        $result_qry = mysql_query("SELECT invoice_details.invoice_item_date AS finance_report_date, invoice.*, invoice_details.*, tbl_contract.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice.invoice_id = invoice_details.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = invoice.deal_id LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . implode(',', $inv_stas) . ")".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_iss_dte_qry.$hs_unt_pfl_qry);
        while($result_qry && $row_res = mysql_fetch_array($result_qry)) { 
          /*$leep = 0;
          $my_year = date('Y');
          if ($my_year % 400 == 0) {
            $leep = 1;
          } else {
            if ($my_year % 4 == 0) {
              $leep = 1;
            } else if ($my_year % 100 == 0) {
              $leep = 0;
            } else {
              $leep = 0;
            }
          }

          $month_d = 30;
          $month = 6;

          if(isset($_GET['srh_inv_issue_date']) && $_GET['srh_inv_issue_date']) {
            $month = date('m', strtotime($_GET['srh_inv_issue_date']));
          } else if(isset($row_res['invoice_due_date']) && $row_res['invoice_due_date']) {
            $month = date('m', strtotime($row_res['invoice_due_date']));
          }

          if($row_res['contract_billing_cycle']==3) {
            $tot_crev = $tot_crev + $row_res['monthly_contract_rent'];
          } else {
            if($month == 2) {
              if($leep == 1) {
                $month_d = 29;
                $tot_crev = $tot_crev + $row_res['rent_value_29'];
              } else {
                $month_d = 28;
                $tot_crev = $tot_crev + $row_res['rent_value_28'];
              }
            } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
              $month_d = 31;
              $tot_crev = $tot_crev + $row_res['rent_value_31'];
            } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
              $month_d = 30;
              $tot_crev = $tot_crev + $row_res['rent_value_30'];
            }
          }*/

          $tot_irev = $tot_irev + $row_res['invoice_item_total'];

          $Item_get = 1;
          $Item_name='';
          if($row_res['invoice_item_type'] == "Utility") {
              if($row_res['invoice_unit']) {
                  $unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row_res['invoice_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.unit_utility_id='".$row_res['invoice_item']."'",$link);
                  if($ut_rows = mysql_fetch_array($unitutilityv)){
                      $Item_name = $ut_rows['utility_master_name'];
                  }
              }
          } else if($row_res['invoice_item_type'] == "Payment") {
              $paymentTypeId = (int) $row_res['invoice_item'];
              $payment = mysql_query(
                  "SELECT type_name, show_report FROM tbl_payment_types WHERE payment_type_id = " . $paymentTypeId,
                  $link
              );
              if ($payment && $rows_pay = mysql_fetch_array($payment)) {
                  $Item_name = $rows_pay['type_name'];
                  $Item_get = $rows_pay['show_report'];
              }
              if ($paymentTypeId === 10 && trim((string) $Item_name) === '') {
                  $Item_name = 'Service Fee';
              }
          }

          /*if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
            $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
            $res_arr[$Item_name]['amt'] = $res_arr[$Item_name]['amt'] + $row_res['invoice_item_total'];
            $res_arr[$Item_name]['no_inv'] = $res_arr[$Item_name]['no_inv'] + 1;
          } else {
            $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
            $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
            $res_arr[$Item_name]['no_inv'] = 1;
          }*/

          if(isset($complex_array[$row_res['complex']]) && $complex_array[$row_res['complex']]) {
            $complex_array[$row_res['complex']]['amt'] = $complex_array[$row_res['complex']]['amt'] + $row_res['invoice_item_total'];
            $complex_array[$row_res['complex']]['no_inv'] = $complex_array[$row_res['complex']]['no_inv'] + 1;
            /*if($row_res['contract_billing_cycle']==3) {
              $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $complex_array[$row_res['complex']]['c_amt'] = $complex_array[$row_res['complex']]['c_amt'] + $row_res['rent_value_30'];
              }
            }*/
          } else {
            $complex_array[$row_res['complex']]['amt'] = $row_res['invoice_item_total'];
            $complex_array[$row_res['complex']]['no_inv'] = 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $complex_array[$row_res['complex']]['c_amt'] = $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $complex_array[$row_res['complex']]['c_amt'] = $row_res['rent_value_30'];
              }
            }*/
          }

          if(isset($unit_array[$row_res['unit_no']]) && $unit_array[$row_res['unit_no']]) {
            $unit_array[$row_res['unit_no']]['amt'] = $unit_array[$row_res['unit_no']]['amt'] + $row_res['invoice_item_total'];
            $unit_array[$row_res['unit_no']]['no_inv'] = $unit_array[$row_res['unit_no']]['no_inv'] + 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $unit_array[$row_res['unit_no']]['c_amt'] = $unit_array[$row_res['unit_no']]['c_amt'] + $row_res['rent_value_30'];
              }
            }*/
          } else {
            $unit_array[$row_res['unit_no']]['amt'] = $row_res['invoice_item_total'];
            $unit_array[$row_res['unit_no']]['no_inv'] = 1;

            /*if($row_res['contract_billing_cycle']==3) {
              $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['monthly_contract_rent'];
            } else {
              if($month == 2) {
                if($leep == 1) {
                  $month_d = 29;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_29'];
                } else {
                  $month_d = 28;
                  $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_28'];
                }
              } else if($month == 1 || $month == 3 || $month == 5 || $month == 7 || $month == 8 || $month == 10 || $month == 12) {
                $month_d = 31;
                $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_31'];
              } else if($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                $month_d = 30;
                $unit_array[$row_res['unit_no']]['c_amt'] = $row_res['rent_value_30'];
              }
            }*/
          }

          /*if(isset($res_array[$row_res['contreact_ref_no']])) {
            $res_array[$row_res['contreact_ref_no']]['deposit'] = $res_array[$row_res['contreact_ref_no']]['deposit'] + $row_res['contract_deposit'];
            $res_array[$row_res['contreact_ref_no']]['rent'] = $res_array[$row_res['contreact_ref_no']]['rent'] + $row_res['monthly_contract_rent'];
          } else {
            $res_array[$row_res['contreact_ref_no']]['deposit'] = $row_res['contract_deposit'];
            $res_array[$row_res['contreact_ref_no']]['rent'] = $row_res['monthly_contract_rent'];
          }*/

          /*if($Item_name == "Rental Fee") {
            $rental = $rental + $row_res['invoice_item_total'];
            $rental_inv_no = $rental_inv_no + 1;
          } else if($Item_name == "Deposit") {
            $tot_dep = $tot_dep + $row_res['invoice_item_total'];
            $tot_dep_inv_no = $tot_dep_inv_no + 1;
          } else if($Item_name == "Security deposit") {
            $sec_dep = $sec_dep + $row_res['invoice_item_total'];
            $sec_dep_inv_no = $sec_dep_inv_no + 1;
          } else {
            if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $res_arr[$Item_name]['amt'] + $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = $res_arr[$Item_name]['no_inv'] + 1;
            } else {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = 1;
            }
            
            $tot = $tot + $row_res['invoice_item_total'];
            $tot_inv_rev = $tot_inv_rev + $row_res['invoice_item_total'];
            $tot_inv_no = $tot_inv_no + 1;
          }*/

          if($Item_get == 1) {
            $dailyRevenue[$row_res['finance_report_date']]['invoice'] += (float) $row_res['invoice_item_total'];
            financeRevenueAddDailyItem($dailyRevenue[$row_res['finance_report_date']]['invoice_items'], $Item_name, (float) $row_res['invoice_item_total']);
            if(isset($res_arr[$Item_name]) && $res_arr[$Item_name]) {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $res_arr[$Item_name]['amt'] + $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = $res_arr[$Item_name]['no_inv'] + 1;
            } else {
              $res_arr[$Item_name]['i_type'] = $row_res['invoice_item_type'];
              $res_arr[$Item_name]['amt'] = $row_res['invoice_item_total'];
              $res_arr[$Item_name]['no_inv'] = 1;
            }
            
            $tot = $tot + $row_res['invoice_item_total'];
            $tot_inv_rev = $tot_inv_rev + $row_res['invoice_item_total'];
            $tot_inv_no = $tot_inv_no + 1;
          }

          $net_tot = $net_tot + $row_res['invoice_item_total'];
          $net_tot_inv_no = $net_tot_inv_no + 1;
        }

        $tot_orevi = 0;
        $tot_orevi_no = 0;
        $ori_arr = [];
        $ori_result_qry = mysql_query("SELECT DATE(other_revenues.revenue_date) AS finance_report_date, other_revenues.*, other_revenues_details.* FROM other_revenues_details LEFT JOIN other_revenues ON other_revenues.revenue_id = other_revenues_details.revenue_id WHERE other_revenues.revenue_id IS NOT NULL AND other_revenues.status IN (" . implode(',', $inv_stas) . ")".$hs_oridate_qry);
        while($ori_result_qry && $ori_row = mysql_fetch_array($ori_result_qry)) {
          $dailyRevenue[$ori_row['finance_report_date']]['bills'] += (float) $ori_row['revenue_item_total']; 
          $tot_orevi = $tot_orevi + $ori_row['revenue_item_total'];
          $tot_orevi_no = $tot_orevi_no + 1;

          $or_Item_name=$ori_row['revenue_item'];
          financeRevenueAddDailyItem($dailyRevenue[$ori_row['finance_report_date']]['bill_items'], $or_Item_name, (float) $ori_row['revenue_item_total']);          

          if(isset($ori_arr[$or_Item_name]) && $ori_arr[$or_Item_name]) {
            $ori_arr[$or_Item_name]['amt'] = $ori_arr[$or_Item_name]['amt'] + $ori_row['revenue_item_total'];
            $ori_arr[$or_Item_name]['no_inv'] = $ori_arr[$or_Item_name]['no_inv'] + 1;
          } else {
            $ori_arr[$or_Item_name]['amt'] = $ori_row['revenue_item_total'];
            $ori_arr[$or_Item_name]['no_inv'] = 1;
          }
        }

        $net_tot_rev = $tot_inv_rev + $tot_rev + $tot_orevi;
        // $net_tot_rev = $tot_irev + $tot_rev;
        $tot_con_rev = ($net_tot + $net_tot_inv_no) - $tot_dep - $sec_dep - $rental;

        // print_r($res_arr);die();
        
        // echo "SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry;die();

      ?>

      <div class="row">
        <div class="col-md-12">
          <div class="gj_rev_rep_dwn_btns">
            <!-- <a class="btn btn-primary gj_recrep_print" title="Print" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Print">Print</a>  -->

            <!-- <a class="btn btn-primary gj_recrep_pdf" title="PDF" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="PDF">PDF</a> -->

            <!-- <a class="btn btn-primary gj_recrep_doc pull-right" title="Download Word" data-toggle="tooltip" href="javascript:viod(0);" data-original-title="Download Word">Download</a>  -->
          </div>
        </div>
      </div>

      <div class="gj_recrep_sec" id="gj_recrep_sec">
        <p class="gj_main_title"></p>

        <div class="row gj_recrep_addit_sec">
          <div class="col-md-12">
            <div class="gj_recrep_sec_compl">
              <h4 class="gj_recrep_title">Contract Revenue</h4>
              <div class="gj_rep_inv_data_div">
                <ul class="gj_rev_repc_ul">
                  <?php foreach ($complex_array as $complex => $subtotal) {
                    if (isset($subtotal['c_rec'])) { ?>
                      <li><?php echo financeRevenueText($complex); ?> &mdash; <?php echo $subtotal['c_rec']; ?> contract-days &mdash; <b>$ <?php echo number_format($subtotal['c_amt'], 2); ?></b></li>
                  <?php } } ?>
                  <li>Contract Revenue before adjustments (<?php echo $tot_rev_rec; ?> contract-days) &mdash; <b>$ <?php echo number_format($tot_base_rev, 2); ?></b></li>
                  <li>Adjustments &mdash; <b><?php echo $tot_adjustment < 0 ? '-$ ' : '+$ '; ?><?php echo number_format(abs($tot_adjustment), 2); ?></b></li>
                  <li>Contract Revenue after adjustments &mdash; <b>$ <?php echo number_format($tot_rev, 2); ?></b></li>
                </ul>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title">Other Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($res_arr) && sizeof($res_arr) != 0) {
                    foreach ($res_arr as $tdkey => $tdvalue) { ?>
                      <li><?php echo financeRevenueText($tdkey); ?> - <b>$ <?php echo number_format((float)$tdvalue['amt'], 2, '.', ','); ?></b></li>
                    <?php } ?>

                    <li>Total - <?php echo $tot_inv_no; ?> Records : <b>$ <?php echo number_format((float)$tot_inv_rev, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>

              <div class="gj_rev_oth_div">
                <h4 class="gj_recrep_title">Other Bills Revenue</h4>
                <div class="gj_rep_inv_data_div">
                  <ul class="gj_rev_repc_ul">
                  <?php if(isset($ori_arr) && sizeof($ori_arr) != 0) {
                    foreach ($ori_arr as $orkey => $orvalue) { ?>
                      <li><?php echo financeRevenueText($orkey); ?> - <b>$ <?php echo number_format((float)$orvalue['amt'], 2, '.', ','); ?></b></li>
                    <?php } ?>

                    <li>Total - <?php echo $tot_orevi_no; ?> Records : <b>$ <?php echo number_format((float)$tot_orevi, 2, '.', ','); ?></b></li>
                  <?php } ?>
                  </ul>
                </div>
              </div>
            </div>

            <?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ ?>
              <div class="gj_recrep_sec_unit">
                <div class="gj_rep_inv_data_div">
                  <h4 class="gj_recrep_title">Contract Revenue</h4>
                  <ul class="gj_rev_repc_ul">
                    <?php if(isset($unit_array) && sizeof($unit_array) != 0) {
                      foreach ($unit_array as $ukey => $uvalue) { if (isset($uvalue['c_rec'])) { ?>
                      <li><?php echo financeRevenueText($ukey); ?> - <?php echo $uvalue['c_rec']; ?> Contract-days : <b>$ <?php echo number_format((float)$uvalue['c_amt'], 2, '.', ','); ?></b></li>
                      <?php } } ?>

                      <?php if ($tot_rev_rec > 0) { ?>
                      <li>Base total - <?php echo $tot_rev_rec; ?> Contract-days : <b>$ <?php echo number_format((float)$tot_base_rev, 2, '.', ','); ?></b></li>
                      <?php } ?>
                    <?php } ?>
                  </ul>
                </div>
              </div>
            <?php } ?>

            <!-- <p class="gj_rep_rev_ctot">Total Invoice Records : <b><?php echo $net_tot_inv_no; ?></b></p> -->

            <!-- <p class="gj_rep_rev_ctot">Total Contract Revenue : <b>$ <?php echo number_format((float)$tot_crev, 2, '.', ''); ?></b></p> -->

            <p class="gj_rep_rev_ctot" id="finance-revenue-range-total">Total Revenue : <b>$ <?php echo number_format((float)$net_tot_rev, 2, '.', ','); ?></b></p>

            <h4 class="gj_recrep_title">Daily Revenue</h4>
            <?php foreach ($dailyRevenue as $date => $daily) {
              $dailyTotal = $daily['base'] + $daily['adjustments'] + $daily['invoice'] + $daily['bills'];
              $contractCount = array_sum(array_column($daily['contracts'], 'count'));
              ?>
              <div style="margin-top: 20px;">
                <div class="gj_recrep_sec_compl">
                  <div class="pull-right" style="margin-left: 12px;">
                    <strong><?php echo date('d F Y', strtotime($date)); ?></strong>
                  </div>
                  <h4 class="gj_recrep_title">Contract Revenue</h4>
                  <div class="gj_rep_inv_data_div">
                    <ul class="gj_rev_repc_ul">
                      <?php foreach ($daily['contracts'] as $complex => $subtotal) { ?>
                        <li><?php echo financeRevenueText($complex); ?> &mdash; <?php echo $subtotal['count']; ?> contracts &mdash; <b>$ <?php echo number_format($subtotal['amount'], 2); ?></b></li>
                      <?php } ?>
                      <?php if ($daily['snapshot']) { ?>
                        <li>Contract Revenue before adjustments (<?php echo $contractCount; ?> contracts) &mdash; <b>$ <?php echo number_format($daily['base'], 2); ?></b></li>
                      <?php } else { ?>
                        <li>No contract snapshot</li>
                      <?php } ?>
                      <li>Adjustments &mdash; <b><?php echo $daily['adjustments'] < 0 ? '-$ ' : '+$ '; ?><?php echo number_format(abs($daily['adjustments']), 2); ?></b></li>
                      <?php if ($daily['snapshot']) { ?>
                        <li>Contract Revenue after adjustments &mdash; <b>$ <?php echo number_format($daily['base'] + $daily['adjustments'], 2); ?></b></li>
                      <?php } ?>
                    </ul>
                  </div>

                  <?php foreach (array(
                    'Other Revenue' => array('items' => $daily['invoice_items'], 'total' => $daily['invoice']),
                    'Other Bills Revenue' => array('items' => $daily['bill_items'], 'total' => $daily['bills'])
                  ) as $title => $section) { ?>
                    <div class="gj_rev_oth_div">
                      <h4 class="gj_recrep_title"><?php echo $title; ?></h4>
                      <div class="gj_rep_inv_data_div">
                        <ul class="gj_rev_repc_ul">
                          <?php foreach ($section['items'] as $label => $item) { ?>
                            <li><?php echo financeRevenueText($label === '' ? 'Uncategorized' : $label); ?> &mdash; <b>$ <?php echo number_format($item['amount'], 2); ?></b></li>
                          <?php } ?>
                          <li>Total &mdash; <?php echo array_sum(array_column($section['items'], 'count')); ?> records &mdash; <b>$ <?php echo number_format($section['total'], 2); ?></b></li>
                        </ul>
                      </div>
                    </div>
                  <?php } ?>
                </div>
                <p class="gj_rep_rev_ctot"><?php echo $daily['snapshot'] ? 'Total Revenue' : 'Recorded Revenue'; ?> : <b>$ <?php echo number_format($dailyTotal, 2); ?></b></p>
              </div>
            <?php } ?>

            <!-- <p class="gj_rep_rev_ctot">Net Total of Contract Revenue : <b>$ <?php echo number_format((float)$tot_con_rev, 2, '.', ''); ?></b></p> -->
          </div>
        </div>

        <!-- <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Item Type</th>
                <th>Item</th>
                <th>Total Invoice Record</th>
                <th align="right">Amount</th>
                
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              // $result = mysql_query("SELECT invoice_details.*, invoice.invoice_date, invoice.invoice_unit, invoice.invoice_no, invoice.status as inv_sts, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice_details LEFT JOIN invoice ON invoice_details.invoice_id = invoice.invoice_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_edate_qry.$hs_sdate_qry);
              ?>
              <?php if(isset($res_arr) && sizeof($res_arr) != 0) {
                foreach ($res_arr as $tdkey => $tdvalue) { ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $tdvalue['i_type']; ?></td>
                      <td><?php echo financeRevenueText($tdkey); ?></td>
                      <td><?php echo $tdvalue['no_inv']; ?></td>

                      <td align="right"><?php echo number_format((float)$tdvalue['amt'], 2, '.', ''); ?></td>
                  </tr>

                  <?php $i = $i+1; ?>
                <?php } 
              } ?>
          </tbody>
        </table> -->
      </div>
    <?php } ?>
  </div>
</div>  
<!-- /.row -->

<script type="text/javascript">
  $(document).ready(function(){
    var fromDate = document.getElementById('srh_inv_issue_date');
    var toDate = document.getElementById('srh_inv_due_date');
    function updateToDateMin() {
      toDate.min = fromDate.value;
      if (fromDate.value && toDate.value && toDate.value < fromDate.value) {
        toDate.value = fromDate.value;
      }
    }
    fromDate.addEventListener('input', updateToDateMin);
    fromDate.addEventListener('change', updateToDateMin);
    updateToDateMin();
    $('body').on('change', '#srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#floorselect').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });

    if($('#srh_complex').val()) {
      var buildid = $('#srh_complex').val();
      var floor = $('.gj_srh_floor_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#floorselect').html(data);
          
          if($('.gj_srh_floor_hdn').val()) {
            var floorid = $('.gj_srh_floor_hdn').val();
            var unit = $('.gj_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#unitselect').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  /*$(".gj_rev_repc_ul li").each(function(){
    ttttt+='</br>'+$(this).text();
  });*/
  // alert(ttttt);

  if($('#finance-revenue-range-total').text()) {
    // ttttt+='</br>'+$('#finance-revenue-range-total').text();
    bot_msg=$('#finance-revenue-range-total').text();
  }

  var d = new Date(),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

  if (month.length < 2) {
      month = '0' + month;
  }

  if (day.length < 2) { 
      day = '0' + day;
  }

  var n_date = day+month+year;
  var filename = "Bridge_"+n_date+"_finance_revenue_report";

  $('.sakotable_x_gj').DataTable( {
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'csv',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        },
        {
          extend: 'pdf',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          filename: filename,
          messageTop: ttttt,
          messageBottom: bot_msg
        }
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<script>
    $('body').on('click', '.gj_recrep_print', function(event){
      $('.gj_main_title').text(ttttt);
      var printContents = document.getElementById('gj_recrep_sec').innerHTML;
      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;

      $('.gj_main_title').text('');
      /*w=window.open();
      w.document.write($('.gj_vwinv_sec').html());
      w.print();
      w.close();*/
  });

  $('body').on('click', '.gj_recrep_pdf', function(event){
    pdfgenerates();
  });

  $('body').on('click', '.gj_recrep_doc', function(event){
    exportHTML();
  });

  function pdfgenerates() {     
    $('.gj_main_title').text(ttttt);

    const doc = new jsPDF('p', 'mm', [297, 210]);

    doc.addHTML( document.getElementById("gj_recrep_sec"),function() {
        doc.save('finance_revenue_report.pdf');
    });  

    $('.gj_main_title').text('');
  }

  function exportHTML(){
    $('.gj_main_title').text(ttttt);
     var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
          "xmlns:w='urn:schemas-microsoft-com:office:word' "+
          "xmlns='http://www.w3.org/TR/REC-html40'>"+
          "<head><meta charset='utf-8'><title>Contract</title></head><body>";
     var footer = "</body></html>";
     var sourceHTML = header + document.getElementById('gj_recrep_sec').innerHTML + footer;
     var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
     var fileDownload = document.createElement("a");
     document.body.appendChild(fileDownload);
     fileDownload.href = source;
     fileDownload.download = '<?php echo $rep_name; ?>';
     fileDownload.click();
     document.body.removeChild(fileDownload);
     $('.gj_main_title').text('');
  }
</script>



<?php include('../footer.php'); ?>
