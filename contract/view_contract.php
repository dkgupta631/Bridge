<?php //include('../header.php');
include( "../config.php");
session_start();
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>

<link href="<?php echo WEB_URL; ?>contract/contract.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>

<script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>
<?php
  $contractid = 0;
  if(isset($_GET['eid']) && $_GET['eid']!=''){
    $contractid = $_GET['eid'];
  }

  $period_month = 1;

  $image_emp = WEB_URL . 'img/no_image.jpg';

  $result = mysql_query("SELECT tbl_contract.*,tbl_contract_template.*, tbl_checklist_history.*, tbl_call_checklist.*, tbl_add_owner.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM tbl_contract LEFT JOIN tbl_contract_template ON tbl_contract_template.template_id=tbl_contract.contract_template_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_contract.contract_entity_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id WHERE tbl_contract.contract_id='".$contractid."'");

  $row = mysql_fetch_array($result);

  if($row['contract_checkin'] && $row['contract_check_out']) {
    $date1 = $row['contract_checkin'];
    $date2 = $row['contract_check_out'];
    
    // $date1 = '2021-07-10';
    // $date2 = '2021-07-15';

    $ts1 = strtotime($date1);
    $ts2 = strtotime($date2);

    $year1 = date('Y', $ts1);
    $year2 = date('Y', $ts2);

    $month1 = date('m', $ts1);
    $month2 = date('m', $ts2);

    $period_month = (($year2 - $year1) * 12) + ($month2 - $month1);
    // echo $period_month;
    // die();
    
    if($period_month == 0) {
        $period_month = 1;
    }
  }

function dateconvert($dateval){
  return date("d F Y", strtotime($dateval));
}

function number_to_words($num) { 
  $ones = array( 
  1 => "one", 
  2 => "two", 
  3 => "three", 
  4 => "four", 
  5 => "five", 
  6 => "six", 
  7 => "seven", 
  8 => "eight", 
  9 => "nine", 
  10 => "ten", 
  11 => "eleven", 
  12 => "twelve", 
  13 => "thirteen", 
  14 => "fourteen", 
  15 => "fifteen", 
  16 => "sixteen", 
  17 => "seventeen", 
  18 => "eighteen", 
  19 => "nineteen" 
  ); 
  $tens = array( 
  1 => "ten",
  2 => "twenty", 
  3 => "thirty", 
  4 => "forty", 
  5 => "fifty", 
  6 => "sixty", 
  7 => "seventy", 
  8 => "eighty", 
  9 => "ninety" 
  ); 
  $hundreds = array( 
  "hundred", 
  "thousand", 
  "million", 
  "billion", 
  "trillion", 
  "quadrillion" 
  ); //limit t quadrillion 
  $num = number_format($num,2,".",","); 
  $num_arr = explode(".",$num); 
  $wholenum = $num_arr[0]; 
  $decnum = $num_arr[1]; 
  $whole_arr = array_reverse(explode(",",$wholenum)); 
  krsort($whole_arr); 
  $rettxt = ""; 
  foreach($whole_arr as $key => $i){ 
  if($i < 20){ 
  $rettxt .= $ones[$i]; 
  }elseif($i < 100){ 
  $rettxt .= $tens[substr($i,0,1)]; 
  $rettxt .= " ".$ones[substr($i,1,1)]; 
  }else{ 
  $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0]; 
  $rettxt .= " ".$tens[substr($i,1,1)]; 
  $rettxt .= " ".$ones[substr($i,2,1)]; 
  } 
  if($key > 0){ 
  $rettxt .= " ".$hundreds[$key]." "; 
  } 
  } 
  if($decnum > 0){ 
  $rettxt .= " and "; 
  if($decnum < 20){ 
  $rettxt .= $ones[$decnum]; 
  }elseif($decnum < 100){ 
  $rettxt .= $tens[substr($decnum,0,1)]; 
  $rettxt .= " ".$ones[substr($decnum,1,1)]; 
  } 
  } 
  return $rettxt; 
} 

?>

<?php if($row) {  ?>
  <section class="gj_vw_contract_sec">
    <button type="button" onclick="window.print();">Print</button>

    <section class="gj_vw_contract" id="gj_vw_contract">
      <?php  
        if($row['contract_img'] != ''){
          $image_emp = WEB_URL . 'img/upload/' . $row['contract_img'];
        }
      ?>

      <div class="gj_vw_contract_img">
        <img src="<?php echo $image_emp; ?>" />
      </div>

      <!-- <div class="logoimg">
        <img src="https://pay143.com/Bridge/img/upload/319AA0D7-065D-36BC-FDA6-4980F3DE82F2.jpg" />
      </div> -->

      <?php  
        $header = $row['template_header'];
        $body = $row['template_body'];
        $footer = $row['template_footer'];

        $now_date = date('d F Y');

        $lessor_name='';
        if($row['o_name']) {
          $lessor_name = $row['o_name'];
        }
        $customer_name = $row['checklist_salutation'].' '.$row['checklist_name']; 
        $customer_company = ''; 
        $id_pp_no = ''; 
        $period_month = $period_month;
        $contract_checkin = date('d F Y', strtotime($row['contract_checkin']));
        $contract_check_out = date('d F Y', strtotime($row['contract_check_out']));
        $monthly_contract_rent = $row['monthly_contract_rent']; 

        $contract_deposit = $row['contract_deposit'];
        $deposit_history = '';

        $selectdep=mysql_query("SELECT * FROM deposit_history where contract_id='".$contractid."'",$link); 

        $dh_i = 0;
        $dh_tr = '';
        while($dep_his = mysql_fetch_array($selectdep)){ 
            $dh_i = $dh_i + 1;

            $dh_act = '';
            if($dep_his['deposit_action']=='1'){ 
                $dh_act = 'Add'; 
            } else { 
                $dh_act = 'Subtract'; 
            }

            $dh_tr.='<tr>
                <td>'.$dh_i.'</td>

                <td>'.date('d-m-Y', strtotime($dep_his['deposit_date'])).'</td>

                <td>'.$dep_his['deposit_desc'].'</td>
                
                <td>'.$dep_his['deposit_pay_method'].'</td>

                <td>'.$dh_act.'</td>

                <td>$ '.$dep_his['depodit_amount'].'</span></td>
            </tr>';
        }

        $deposit_history = '<div class="gj_vwdep_his_itm_tbl table-responsive">
          <table class="table aninvtablze table-bordered">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>Date</th>
                      <th>Description</th>
                      <th>Payment Method</th>
                      <th>Action</th>
                      <th>Amount</th>
                  </tr>
              </thead>

              <tbody>
                  '.$dh_tr.'
              </tbody>
          </table>
      </div>';


        $all_utilitys = '';
        $utiliticontract = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.*,tbl_billing_cycle.tbl_billing_name FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_contract.utility_contract_master_id=tbl_utility_master.utility_master_id LEFT JOIN tbl_billing_cycle ON tbl_utility_contract.utility_contract_pay_period=tbl_billing_cycle.tbl_billing_id WHERE tbl_utility_contract.utility_contract_ids='".$contractid."'");
        
              while($utilityss = mysql_fetch_array($utiliticontract)){ 
                if($utilityss['utility_contract_amount_per_unit']==0 || $utilityss['utility_contract_amount_per_unit']==null){
                }else{
                  $amountutil = $utilityss['utility_contract_amount_per_unit'];
                  $unitutil = $utilityss['utility_unit'];
                  $indexreadutil = $utilityss['utility_contract_index_meter_reading'];
                  $secondtr =  'USD '.$amountutil.'/'.$unitutil;
                  $third = $indexreadutil;

                  $all_utilitys.= '<p class="gj_terms_para gj_terms_bot_space"> '.$utilityss['utility_master_name'].' shall be charge at a fixed rate of <b> '.$amountutil.'/'.$utilityss['tbl_billing_name'].'</b></p>';
                }
              }

        $contract_clause = $row['contract_clause'];

        $html=  $header.$body.$footer;
        $beforeStr= $html;

        preg_match_all('/{(\w+)}/', $beforeStr, $matches);
        $afterStr = $beforeStr;
        foreach ($matches[0] as $index => $var_name) {
          if (isset(${$matches[1][$index]})) {
            $afterStr = str_replace($var_name, ${$matches[1][$index]}, $afterStr);
          }
        }

        echo $afterStr;
      ?>
    </section>
  </section>
<?php } ?>



<?php if(isset($_GET['pdf'])){ ?>
<script>
  $( document ).ready(function() {
    pdfgenerates();
  });
</script>
<?php } ?>

<?php if(isset($_GET['doc'])){ ?>
<script>
  $( document ).ready(function() {
    exportHTML();
  });
</script>
<?php } ?>


<script>
  
   function pdfgenerates() {




          
const doc = new jsPDF('p', 'mm', [297, 210]);

doc.addHTML( document.body,function() {
    doc.save('contract.pdf');
});

            
                


}

function exportHTML(){
   var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
        "xmlns:w='urn:schemas-microsoft-com:office:word' "+
        "xmlns='http://www.w3.org/TR/REC-html40'>"+
        "<head><meta charset='utf-8'><title>Contract</title></head><body>";
   var footer = "</body></html>";
   var sourceHTML = header+document.getElementById("gj_vw_contract").innerHTML+footer;
   
   var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
   var fileDownload = document.createElement("a");
   document.body.appendChild(fileDownload);
   fileDownload.href = source;
   fileDownload.download = 'contract.doc';
   fileDownload.click();
   document.body.removeChild(fileDownload);
}
</script>

<?php //include('../footer.php'); ?>
