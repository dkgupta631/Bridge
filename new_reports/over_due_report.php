<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Over Due Report'",$link);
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

$form_url = WEB_URL . "new_reports/over_due_report.php";
?>

<section class="content-header">
  <h1>Over Due Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/over_due_report.php">Report</a></li>
    <li class="active">Over Due Report</li>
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
        <h3 class="box-title">Over Due Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/over_due_report.php">Over Due Report</a></li>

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
                // $_GET['srh_date'] = date('Y-m-d');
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

          <div class="form-group">
            <label for="gj_srh_status">Status :</label>
            <select id="gj_srh_status" name="srh_status" class="gj_srh_status form-control">
              <option value="">Select Status</option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']==1){ echo "selected"; } ?> value="1">Unpaid</option>
              <option <?php if(isset($_GET['srh_status']) && $_GET['srh_status']==3){ echo "selected"; } ?> value="3">Partial</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
          </div> -->

          <div class="form-group">
            <label for="gj_srh_date">Customer Phone Number :</label>
            <input type="text" id="gj_srh_ph_no" name="srh_ph_no" value="<?php if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){ echo $_GET['srh_ph_no']; } ?>" class="gj_srh_ph_no form-control">
          </div>
          
            <div class="form-group">
            <label for="gj_srh_status">Duration :</label>
            <select id="gj_srh_status" name="srh_duration" class="gj_srh_status form-control">
              <option value="">Select Duration</option>
              <option <?php if(isset($_GET['srh_duration']) && $_GET['srh_duration']==30){ echo "selected"; } ?> value="30"> < 30 </option>
              <option <?php if(isset($_GET['srh_duration']) && $_GET['srh_duration']=='30_60'){ echo "selected"; } ?> value="30_60"> 30 to 60</option>
              <option <?php if(isset($_GET['srh_duration']) && $_GET['srh_duration']==60){ echo "selected"; } ?> value="60"> >60</option>
            </select>
          </div>

          <div class="form-group fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
          </div> 
        </div>
        <!-- <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/> -->
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $hs_date_qry='';
        $hs_clx_qry='';
        $hs_flr_qry='';
        $hs_sts_qry='';
        $hs_unt_qry='';
        $hs_phn_qry='';
        $hs_unt_pfl_qry='';
        $srh_duration = '';
        

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }
        
        // if(isset($_GET['srh_duration']) && $_GET['srh_duration']){
        //   $srh_duration=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        // }

        if(isset($_GET['srh_status']) && $_GET['srh_status']){
          $hs_sts_qry=" AND invoice.status='".$_GET['srh_status']."'";
        }else{
            $hs_sts_qry=" AND invoice.status=1";
        }

        if(isset($_GET['srh_date']) && $_GET['srh_date']){
          $hs_date_qry=" AND invoice.invoice_date='".$_GET['srh_date']."'";
        }
        
        // if(!isset($_GET['srh_unit'])){
        //   $hs_date_qry=" AND invoice.invoice_date='".date("Y-m-d")."'";
        // }
         
        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }

        if(isset($_GET['srh_ph_no']) && $_GET['srh_ph_no']){
          $hs_phn_qry=" AND tbl_call_checklist.checklist_contact_no LIKE '%".$_GET['srh_ph_no']."%'";
        }

        $result_qry = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL ".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry);
  
   
       
       
        $tot_val = 0;
        while($row_qry = mysql_fetch_array($result_qry)){ 
          $tot_val = $tot_val + $row_qry['invoice_net_total'];
        }
      ?>


      <h4 class="gj_tot_detal text-right">Net Total : <b>$ <?php echo round($tot_val, 2); ?></b></h4>

      <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Invoice No</th>
                <th>Invoice Date</th>
                <th>Due Date</th>
                <th>Over Due Duration</th>
                <th>Duration Gap</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Customer Name</th>
                <th>Customer No</th>
                <th>Status</th>
                <th align="right">Over Due Amount</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; 
                $tot = 0;

                $result = mysql_query("SELECT invoice.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM invoice LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = invoice.invoice_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_call_checklist ON invoice.lead_id=tbl_call_checklist.call_checklist_id WHERE invoice.invoice_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_sts_qry.$hs_date_qry.$hs_unt_qry.$hs_phn_qry.$hs_unt_pfl_qry);
              ?>
              <?php while($row = mysql_fetch_array($result)){ 
                $tot = $tot + $row['invoice_net_total'];
                if($row['invoice_net_total'] == '0.00'){
                    continue;
                }
                ?>
                
                 <?php  
                          $now = time();
                          $dde = 0;
                          $filterDuration=false;
                          if(isset($row['invoice_due_date']) && $row['invoice_due_date'] ) {
                            $exp = strtotime($row['invoice_due_date']);
                            $datediff = $now - $exp;
                            $dde = round($datediff / (60 * 60 * 24));

                            if(isset($_GET['srh_duration'])&& $_GET['srh_duration']){
                                $filterDuration=true;
                                switch ($_GET['srh_duration']){
                                    case "30":
                                        if($dde>30){
                                            continue 2;
                                        }
                                        break;
                                    case "30_60":
                                        if($dde<30||$dde>60){
                                            continue 2;
                                        }
                                        break;
                                    case "60":
                                        if($dde<60){
                                            continue 2;
                                        }
                                        break;
                                }
                            }
                          }
                         $co = '>';
                        ?>

                  
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['invoice_no']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['invoice_date'])); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['invoice_due_date'])); ?></td>

                      <td>
                        <?php  
                          $now = time();
                          $dde = 0;
                          if(isset($row['invoice_due_date']) && $row['invoice_due_date']) {
                            $exp = strtotime($row['invoice_due_date']);
                            $datediff = $now - $exp;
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

                      <td>
                        <?php  
                          if($dde < 30) {
                            echo "<span class='gj_exp_gap  label label-success'>< 30</span>";
                          } else if($dde>30&&$dde< 60) {
                            echo "<span class='gj_exp_gap  label label-warning'> 30 to 60</span>";
                          } else if($dde >60) {
                            echo "<span class='gj_exp_gap  label label-danger'> > 60 </span>";
                          } else {
                            echo "<span class='gj_exp_gap  label label-primary'> NIL </span>";
                          }
                        ?>
                      </td>

                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['invoice_customer_name']; ?></td>
                      <td><?php echo $row['invoice_customer_contact']; ?></td>

                      <td>
                        <?php 
                          if($row['status'] == "1") {
                            echo '<span class="gj_usr_as_label label label-danger">Unpaid</span>'; 
                          } else if($row['status'] == "2") {
                            echo '<span class="gj_usr_as_label label label-success">Paid</span>';
                          } else if($row['status'] == "3") {
                            echo '<span class="gj_usr_as_label label label-primary">Partial</span>'; 
                          } else if($row['status'] == "4") {
                            echo '<span class="gj_usr_as_label label label-warning">Bad Dept</span>'; 
                          } else if($row['status'] == "5") {
                            echo '<span class="gj_usr_as_label label label-danger">Void</span>'; 
                          }
                        ?>                              
                      </td>

                      <td align="right"><?php echo number_format((float)$row['invoice_net_total'], 2, '.', ''); ?></td>
                  </tr>

                  <?php $i = $i+1; ?>
              <?php } ?>
          </tbody>
      </table>
      <?php if($hs_clx_qry || $hs_flr_qry || $hs_sts_qry || $hs_date_qry || $hs_unt_qry || $hs_phn_qry) { ?>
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

  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo date("l jS \of F Y h:i:s A") ?> \n\n";
  var bot_msg = "";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }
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
  var filename = "Bridge_"+n_date+"_over_due_report";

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
