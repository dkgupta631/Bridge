<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Expiry Report'",$link);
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

$form_url = WEB_URL . "new_reports/contract_expiry_report.php";

$sr = 0;
$addinfo = 'none';
$msg = '';

if(isset($_POST['call_chk_id']) && sizeof($_POST['call_chk_id']) != 0) {
  foreach ($_POST['call_chk_id'] as $key => $value) {
    $resulting = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id='$value'",$link);
    $rowcheck = mysql_fetch_array($resulting);
    if($rowcheck) {
      $subject="Reminder";
      $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
      $headers.= "MIME-Version: 1.0\r\n";
      $logo = WEB_URL."img/286-x-98.png";

      $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
          <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
          <div style="padding: 20px;background-color: #000;color: white;">
              <h2 style="color: white;margin-top: 0px;">Remind for Contract Period End</h2>

              <p>Your Contract Period End soon. Please Check your Contract or Contact Owner. </p>
              <p></p>
              <p>Thanks & Regards,</p>
              <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
          </div>
      </div>';

      if(isset($rowcheck['checklist__email']) && $rowcheck['checklist__email']) {
        if(mail($rowcheck['checklist__email'],$subject,$txt,$headers)) { 
          $sr = 1;
        }
      }
    }
  }
  
  if($sr == 0) {
    $addinfo = 'block';
    $msg = 'Remind successfully';
  }
}

?>

<section class="content-header">
  <h1>Contract Expiry Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/contract_expiry_report.php">Report</a></li>
    <li class="active">Contract Expiry Report</li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>report/report.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $msg; ?></h4>
       </div>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Contract Expiry Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/contract_expiry_report.php">Contract Expiry Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && $_GET['srh_complex']==$buildrow_se['bldid']){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }

              if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['hs_edate_qry'] = date('Y-m-d');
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

          <!-- <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <div class="form-group">
            <label for="hs_sdate_qry">Period From Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" class="gj_srh_sdate form-control">
          </div> -->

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

          <div class="form-group">
            <label for="hs_edate_qry">Period To Date :</label>
            <input type="date" name="hs_edate_qry" id="hs_edate_qry" value="<?php if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){ echo $_GET['hs_edate_qry']; } ?>" class="gj_srh_edate form-control">
          </div>


          <div class="form-group fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
          </div> 
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->
    <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
      
    <?php  
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_unt_pfl_qry='';
        $hs_sdate_qry='';
        $hs_edate_qry='';
        $contract_end_expr = "IFNULL(contract_unit_history.date_to, tbl_contract.contract_check_out)";

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        /*if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
          $s_date = date("Y-m-d", strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry=" AND tbl_contract.contract_checkin='".$s_date."'";
        } */

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
          $e_date = date("Y-m-d", strtotime($_GET['hs_edate_qry']));
          $hs_sdate_qry=" AND ".$contract_end_expr." <='".$e_date."'";
        } 

        /*if((isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']) && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){          
        } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){

        } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){

        }*/
        
        $result = mysql_query("SELECT tbl_contract.*, tbl_add_owner.o_name, tbl_call_checklist.checklist_salutation, tbl_call_checklist.checklist_name, tbl_call_checklist.lead_address, tbl_call_checklist.checklist_contact_no, tbl_call_checklist.checklist__email, tbl_call_checklist.call_checklist_id as call_chk_id, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, ".$contract_end_expr." as contract_expiry_date FROM tbl_contract LEFT JOIN contract_unit_history ON contract_unit_history.contract_id = tbl_contract.contract_id LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = IFNULL(contract_unit_history.unit, tbl_contract.contract_entity_id) LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = tbl_add_unit.unit_owner_id LEFT JOIN tbl_checklist_history ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sdate_qry.$hs_edate_qry.$hs_unt_pfl_qry." Order By ".$contract_end_expr." ASC");
      ?>

        <button type="submit" class="gj_remind_but btn btn-success">Send Reminder</button>
        <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
            <thead>
                <tr>
                  <th>#</th>
                  <th>Sl.No</th>
                  <th>Contract No</th>
                  <th>Complex</th>
                  <th>Sub Division</th>
                  <th>Unit</th>
                  <!-- <th>Developer Name</th> -->
                  <th>Customer Name</th>
                  <th>Customer Contact No</th>
                  <th>Customer Email</th>
                  <th>Period To Date</th>
                  <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php while($row = mysql_fetch_array($result)){ 
                  $now = date('Y-m-d');
                  $report_check_out = $row['contract_expiry_date'];
                  $now_7 = date('Y-m-d',strtotime('-7 days',strtotime($report_check_out)));
                  $con_exp_date = date('Y-m-d',strtotime($report_check_out));
                  ?>
                    <tr>
                        <td><input type="checkbox" name="call_chk_id" value="<?php echo $row['call_chk_id']; ?>" class="gj_call_chk_id"></td>
                        <td><?php echo $i; ?></td>
                        <td>
                          <?php  
                            if($now >= $report_check_out) {
                              echo '<span class="gj_exp_date" style="color:red;">'.$row['contreact_ref_no'].'</span>';

                              echo '<span class="badge badge-pill badge-warning label-warning">Expired</span>';
                            } else {
                              echo '<span class="gj_nexp_date">'.$row['contreact_ref_no'].'</span>';
                            }
                          ?>

                          <?php if($row['contract_extension'] == 2){echo '<span class="badge badge-pill badge-danger label-danger gj_terminate_badge">Contract Terminated</span>';} ?>
                        </td>

                        <td><?php echo $row['complex']; ?></td>
                        <td><?php echo $row['flr_no']; ?></td>
                        <td><?php echo $row['unit_no']; ?></td>
                        <!-- <td><?php echo $row['o_name']; ?></td> -->
                        <td><?php echo $row['checklist_name']; ?></td>
                        <td><?php echo $row['checklist_contact_no']; ?></td>
                        <td><?php echo $row['checklist__email']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($report_check_out)); ?></td>
                        <td>
                          <?php  
                            if($row['c_status']=='1'){
                               echo '<span class="label label-success">Open</span>';
                            }elseif($row['c_status']=='2'){ 
                               echo '<span class="label label-warning">Ended</span>';
                            }elseif($row['c_status']=='3'){ 
                              echo '<span class="label label-danger">Closed</span>';
                            }
                          ?>
                        </td>
                    </tr>

                    <?php $i = $i+1; ?>
                <?php } ?>
            </tbody>
        </table>
      <?php if($hs_sdate_qry || $hs_edate_qry || $hs_clx_qry || $hs_flr_qry || $hs_unt_qry) { ?>
      <?php } ?>
    </form>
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
  var filename = "Bridge_"+n_date+"_contract_expiry_report";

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

<?php include('../footer.php'); ?>
