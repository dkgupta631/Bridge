<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

include('../config.php');

$s_date = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d")-1, date("Y")));
// die($s_date);

$hs_date_qry='';
$hs_clx_qry='';
$hs_flr_qry='';
$hs_sts_qry='';
$hs_unt_qry='';
$hs_phn_qry='';
$hs_unt_pfl_qry='';
$tot = 0;
// $hs_date_qry=" AND invoice.invoice_date ='".$s_date."'";

// $result_qry = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL ".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry);

//  die(json_encode(mysql_fetch_array($result_qry)));
// echo "SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL AND invoice.status IN (" . implode(',', [1,3]) . ")".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry;die();
         $stp = 0;
         $queryx = mysql_query("SELECT SUM(invoice_net_total) as amount, DATE(`invoice_date`) as date , COUNT(invoice_date) as total  FROM invoice GROUP BY DATE(invoice.invoice_date)");
         
         while($row = mysql_fetch_array($queryx)){ 
                
                if($row['date']){
                    $s_date = $row['date']; 
                }
                
                $stp++;
                $result = mysql_query("SELECT id FROM over_due_report WHERE date = '$s_date'");
                if(mysql_num_rows($result) == 0) {
                    
                     $sqlquery= "INSERT INTO over_due_report(date,count,amount) values('$s_date','".$row['total']."','".$row['amount']."')";
                     $query= mysql_query($sqlquery,$link);
                     $stp = 0;
                } else {
                   $query = false; 
                }
                        
        }
        
        // echo $stp;
        
       
        
        
        
        
        echo json_encode(['success' => true, 'qury' => $query]);
        // print_r(json_encode(count(mysql_fetch_array($result_qry))));