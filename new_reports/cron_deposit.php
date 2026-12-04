<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config.php');

$hs_date_qry='';
$hs_clx_qry='';
$hs_flr_qry='';
$hs_unt_qry='';
$hs_iss_dte_qry='';
$hs_unt_pfl_qry='';


$s_date = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d")-1, date("Y")));
// die($s_date);
// $s_date = '2022-08-29';
$dep_res_arr = [];
$dep_tots = 0;
// $hs_iss_dte_qry=" AND tbl_contract.contract_checkin >='".$s_date."'";
$result_qry = mysql_query("SELECT a.*, tbl_contract.*, tbl_checklist_history.checlist_his_id, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, tbl_contract.contract_deposit, tbl_contract.deposit_return, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email FROM deposit_history as a LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.contract_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_contract.contract_deposit <> 0 AND tbl_contract.contract_status = 1".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_iss_dte_qry.$hs_unt_pfl_qry);

                          while($row = mysql_fetch_array($result_qry)){ 
                              
                              
                              if($row['deposit_action'] == 1) {
                                $dep_tots = $dep_tots + $row['depodit_amount'];
                              } else {
                                $dep_tots = $dep_tots - $row['depodit_amount'];
                              }
                              
                              
                              
                              
                              
                          $keyy = $row['deposit_pay_method'];
                          $dep_res_arr[$keyy][] = $row; 
                          if(isset($dep_res_arr[$keyy]['amount_val'])) {
                              if($row['deposit_action'] == 1) {
                                $dep_res_arr[$keyy]['amount_val'] = $dep_res_arr[$keyy]['amount_val'] + $row['depodit_amount'];
                              } else {
                                $dep_res_arr[$keyy]['amount_val'] = $dep_res_arr[$keyy]['amount_val'] - $row['depodit_amount'];
                              }
                          } else {
                              if($row['deposit_action'] == 1) {
                                $dep_res_arr[$keyy]['amount_val'] = $row['depodit_amount'];
                              } else {
                                $dep_res_arr[$keyy]['amount_val'] = -$row['depodit_amount'];
                              }
                          }
                          $amountc = 0;
                          foreach($dep_res_arr as $rsk => $rsv){ 
                              $amountc =  json_encode((float)$rsv['amount_val']);
                              $rsv = json_encode($rsv);
                          }
                          
                          
                          
                          
                          $sqlquery= "INSERT INTO deposit_cron(data,deposit_date,total_deposit,total_cash,type) values('$rsv','".$row['contract_checkin']."','$dep_tots','$amountc','deposit')";
                          $query= mysql_query($sqlquery,$link);
                          
                          
  
                        //   echo $sqlquery;
          }
          
          
?>