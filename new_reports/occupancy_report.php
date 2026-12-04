<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy Report'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['list'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text=$_data['submit'];

if(isset($_GET['issue_date'])){
  $v_date = $_GET['issue_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}

$form_url = WEB_URL . "new_reports/occupancy_report.php";
$occp_name="Bridge_".date('dmY')."_occupancy_report.doc";
?>

<section class="content-header">
  <h1>Occupancy Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_report.php">Report</a></li>
    <li class="active">Occupancy Report</li>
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
        <h3 class="box-title">Occupancy Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_report.php">Occupancy Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && $_GET['srh_complex']==$buildrow_se['bldid']){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['srh_date']) && $_GET['srh_date']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['srh_date'])).'</li>';                
              } else {
                echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['srh_date'] = date('Y-m-d');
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

          <div class="form-group">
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
          </div>

          <!-- <div class="form-group">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
          </div> -->


          <div class="form-group fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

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
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        /*if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$_GET['srh_date']."'";
          // $hs_date_qry=" AND tbl_contract.contract_check_out<='".$_GET['srh_date']."'";
        }*/
        
        $tot_occs = 0;
        $tot_tent = 0;
        $res_arr = [];

        // $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_checkin, tbl_contract.contract_check_out, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id = tbl_call_checklist.call_checklist_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry);
        $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.status <> 0".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry.$hs_unt_pfl_qry);
        while($row_qry = mysql_fetch_array($result_qry)){
          $keyy = $row_qry['complex'];
          if(isset($res_arr[$keyy]['tots'])) {
            $res_arr[$keyy]['tots'] = $res_arr[$keyy]['tots'] + 1;
          } else {
            $res_arr[$keyy]['tots'] = 1;
          }

          if($row_qry['availability_status'] == "1") {
            if(isset($res_arr[$keyy]['avl'])) {
              $res_arr[$keyy]['avl'] = $res_arr[$keyy]['avl'] + 1;
            } else {
              $res_arr[$keyy]['avl'] = 1;
            }
          } else if($row_qry['availability_status'] == "2") {
            $tot_tent = $tot_tent + 1;

            if(isset($res_arr[$keyy]['ten'])) {
              $res_arr[$keyy]['ten'] = $res_arr[$keyy]['ten'] + 1;
            } else {
              $res_arr[$keyy]['ten'] = 1;
            }
          } else if($row_qry['availability_status'] == "3") {
            if(isset($res_arr[$keyy]['ooo'])) {
              $res_arr[$keyy]['ooo'] = $res_arr[$keyy]['ooo'] + 1;
            } else {
              $res_arr[$keyy]['ooo'] = 1;
            }
          } else if($row_qry['availability_status'] == "4") {
            if(isset($res_arr[$keyy]['rerv'])) {
              $res_arr[$keyy]['rerv'] = $res_arr[$keyy]['rerv'] + 1;
            } else {
              $res_arr[$keyy]['rerv'] = 1;
            }
          } else if($row_qry['availability_status'] == "5") {
            if(isset($res_arr[$keyy]['inh'])) {
              $res_arr[$keyy]['inh'] = $res_arr[$keyy]['inh'] + 1;
            } else {
              $res_arr[$keyy]['inh'] = 1;
            }
          }

        }

        // print_r($res_arr);die();
      ?>

      <div class="gj_tot_occpan_div" id="gj_tot_occpan_div">
        <p class="gj_recrep_title"></p>

        <?php  
          $avl = 0; 
          $ten = 0; 
          $ooo = 0; 
          $rerv = 0; 
          $inh = 0; 
          if(isset($res_arr) && sizeof($res_arr) != 0) {
            foreach ($res_arr as $okey => $ovalue) { ?>
              <p class="gj_occp_complex"><?php echo $okey; ?></p>

              <ul class="gj_occp_ul">
                <li>
                  <span class="gj_occp_time">
                    <?php  
                    if(isset($_GET['srh_date']) && $_GET['srh_date']){
                      echo date('d F Y', strtotime($_GET['srh_date']));
                    } else {
                      echo date('d F Y');
                      // echo date('d F Y - h:i A');
                    }
                    ?>
                  </span>
                </li>

                <li>
                  <p>
                    <span>Total Units (Active)</span>
                    <span><?php if(isset($ovalue['tots']) && $ovalue['tots']){ echo $ovalue['tots']; } else { echo $ovalue['tots'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Available)</span>
                    <span><?php if(isset($ovalue['avl']) && $ovalue['avl']){ echo $ovalue['avl']; } else { echo $ovalue['avl'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Tenanted)</span>
                    <span><?php if(isset($ovalue['ten']) && $ovalue['ten']){ echo $ovalue['ten']; } else { echo $ovalue['ten'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Maintenance OOO)</span>
                    <span><?php if(isset($ovalue['ooo']) && $ovalue['ooo']){ echo $ovalue['ooo']; } else { echo $ovalue['ooo'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Reserved)</span>
                    <span><?php if(isset($ovalue['rerv']) && $ovalue['rerv']){ echo $ovalue['rerv']; } else { echo $ovalue['rerv'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Units (Inhouse)</span>
                    <span><?php if(isset($ovalue['inh']) && $ovalue['inh']){ echo $ovalue['inh']; } else { echo $ovalue['inh'] = 0; } ?></span>
                  </p>
                </li>

                <li>
                  <p>
                    <span>Total Occupancy </span>
                    <span>
                      <?php 
                        $tot_occ = (($ovalue['ten'] + $ovalue['inh']) / ($ovalue['tots'] - $ovalue['ooo'])) * 100;
                        echo number_format((float)$tot_occ, 2, '.', '') .'% Occupancy'; 
                      ?>                        
                    </span>
                  </p>
                </li>
              </ul>
            <?php }
          }
        ?>
      </div>

      <!-- <h4 class="gj_tot_tent text-right">Total Units Tenanted : <b> <?php echo round($tot_tent, 2); ?></b></h4> -->

      <!-- <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Type</th>
                <th>Renter</th>
                <th>Status</th>
                <th>Expiry Date</th>
                <th>Expiry Duration Left</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
              $result = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_checkin, tbl_contract.contract_check_out, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id = tbl_call_checklist.call_checklist_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry);

              ?>
              <?php while($row = mysql_fetch_array($result)){ ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['unit_booking_type']; ?></td>
                      <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>

                      <td>
                        <?php 
                          if($row['availability_status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-success">Available</span>';
                          } else if($row['availability_status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-primary">Tenanted</span>';
                            if((isset($row['contract_checkin']) && $row['contract_checkin']) && isset($row['contract_check_out']) && $row['contract_check_out']) {
                              echo "<p>Contract Date: ". date('d-m-Y', strtotime($row['contract_checkin']))." - ". date('d-m-Y', strtotime($row['contract_check_out']))."</p>";
                            }
                          } else if($row['availability_status'] == "3") {
                            echo '<span class="gj_usr_as_label label label-danger">OOO-</span>'; 
                          } else if($row['availability_status'] == "4") {
                            echo '<span class="gj_usr_as_label label label-danger">Reserved</span>';
                          } else if($row['availability_status'] == "5") {
                            echo '<span class="gj_usr_as_label label label-danger">In House</span>';
                          }
                        ?>                              
                      </td>

                      <td>
                        <?php
                          if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                            echo date('d F Y', strtotime($row['contract_check_out']));
                          }  else {
                            echo "-----";
                          } 
                        ?>
                      </td>

                      <td>
                        <?php  
                          $now = time();
                          if(isset($row['contract_check_out']) && $row['contract_check_out']) {
                            $exp = strtotime($row['contract_check_out']);
                            $datediff = $exp - $now;
                            $dde = round($datediff / (60 * 60 * 24));
                            if($dde > 0) {
                              echo $dde."Day(s)";
                            } else {
                              echo "-----";
                            }
                          }  else {
                            echo "-----";
                          } 
                        ?>
                      </td>
                  </tr>

                  <?php $i = $i+1; ?>
              <?php } ?>
          </tbody>
      </table> -->
      <?php if($hs_date_qry || $hs_clx_qry || $hs_flr_qry || $hs_unt_qry) { ?>
      <?php } ?>
  </div>
</div>  
<!-- /.row -->

<script type="text/javascript">
  $(document).ready(function(){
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

  var ttttt = "";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo date("l jS \of F Y h:i:s A") ?> ";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_occpan_div').text()) {
    // ttttt+='</br>'+$('.gj_tot_occpan_div').text();
    bot_msg=$('.gj_tot_occpan_div').text();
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
  var filename = "Bridge_"+n_date+"_occupancy_report";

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

  $('body').on('click', '.gj_recrep_doc', function(event){
    exportHTML();
  });

  function exportHTML(){
    $('.gj_recrep_title').text(ttttt);
     var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
          "xmlns:w='urn:schemas-microsoft-com:office:word' "+
          "xmlns='http://www.w3.org/TR/REC-html40'>"+
          "<head><meta charset='utf-8'><title>Contract</title></head><body>";
     var footer = "</body></html>";
     var sourceHTML = header+document.getElementById("gj_tot_occpan_div").innerHTML+footer;
     
     var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
     var fileDownload = document.createElement("a");
     document.body.appendChild(fileDownload);
     fileDownload.href = source;
     fileDownload.download = '<?php echo $occp_name; ?>';
     fileDownload.click();
     document.body.removeChild(fileDownload);
     $('.gj_recrep_title').text('');
  }
</script>

<?php include('../footer.php'); ?>
