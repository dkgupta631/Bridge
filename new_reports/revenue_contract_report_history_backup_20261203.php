<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History'",$link);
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

$form_url = WEB_URL . "new_reports/revenue_contract_report_history.php";
?>

<section class="content-header">
  <h1>Revenue Contract Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_contract_report_history.php">Report</a></li>
    <li class="active">Revenue Contract Report</li>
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
        <h3 class="box-title">Revenue Contract Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/revenue_contract_report_history.php">Revenue Contract Report</a></li>

            <?php  
              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).' - '.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.date('d-m-Y').'</li>';
                $_GET['hs_sdate_qry'] = date('Y-m-d');
              }
            ?>
          </ol>
        </div>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <!-- <div class="form-group">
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
          </div> -->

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
            <label for="hs_sdate_qry">Period From Date :</label>
            <input type="date" name="hs_sdate_qry" id="hs_sdate_qry" value="<?php if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){ echo $_GET['hs_sdate_qry']; } ?>" class="gj_srh_sdate form-control">
          </div>

          <!-- <div class="form-group">
            <label for="hs_edate_qry">Period To Date :</label>
            <input type="date" name="hs_edate_qry" id="hs_edate_qry" value="<?php if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){ echo $_GET['hs_edate_qry']; } ?>" class="gj_srh_edate form-control">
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

    <?php  
        $hs_sdate_qry = '';
        if (!empty($_GET['hs_sdate_qry']) && is_string($_GET['hs_sdate_qry'])) {
          $s_date = date('Y-m-d', strtotime($_GET['hs_sdate_qry']));
          $hs_sdate_qry = " WHERE rcrh_date = '" . $s_date . "'";
        }

        // Keep the saved contract list and location, but use the billing cycle covering each report day.
        $result = mysql_query("SELECT h.*,
          COALESCE(b.billing_monthly_contract_rent, h.rent) AS report_rent,
          CASE
            WHEN b.billing_monthly_contract_rent IS NULL THEN h.revenue
            WHEN b.billing_daily_rate = 2 THEN ROUND(b.billing_monthly_contract_rent / DAY(LAST_DAY(h.rcrh_date)), 2)
            ELSE b.billing_monthly_contract_rent
          END AS report_revenue,
          (SELECT SUM(d.depodit_amount) FROM deposit_history d WHERE d.contract_id = c.contract_id) AS contract_deposit_sum
          FROM revenue_contact_report_history h
          JOIN (
            SELECT MAX(rcrh_id) AS snapshot_id
            FROM revenue_contact_report_history" . $hs_sdate_qry . "
            GROUP BY contract_id
          ) snapshots ON snapshots.snapshot_id = h.rcrh_id
          JOIN tbl_contract c ON c.contreact_ref_no = h.contract_id
          LEFT JOIN contract_billing b ON b.billing_id = (
            SELECT cycle.billing_id FROM contract_billing cycle
            WHERE cycle.contract_id = c.contract_id
              AND h.rcrh_date BETWEEN cycle.billing_from AND cycle.billing_to
            ORDER BY cycle.billing_from DESC, cycle.billing_id DESC
            LIMIT 1
          )
          ORDER BY h.rcrh_id", $link);

        $reportRows = array();
        $tot_rev = 0;
        while ($result && $row = mysql_fetch_assoc($result)) {
          $reportRows[] = $row;
          $tot_rev += (float) $row['report_revenue'];
        }
      ?>

      <h4 class="gj_tot_detal text-right">Total Rental Revenue : <b>$ <?php echo number_format((float)$tot_rev, 2, '.', ','); ?></b></h4>

      <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Period From Date</th>
                <th>Period To Date</th>
                <th>Customer Name</th>
                <th>Customer Contact No</th>
                <th>Contract ID</th>
                <th>Status</th>
                <th align="right">Deposit</th>
                <th align="right">Rent</th>
                <th align="right">Revenue</th>
                <!-- <th>Utility</th> -->
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; foreach ($reportRows as $row) { ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['sub_division']; ?></td>
                      <td><?php echo $row['unit']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['period_from_date'])); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['period_to_date'])); ?></td>
                      <td><?php echo $row['cus_name']; ?></td>
                      <td><?php echo $row['cus_no']; ?></td>
                      <td><?php echo $row['contract_id']; ?></td>
                      <td><?php echo $row['status']; ?></td>

                      <td align="right"><?php echo number_format((float)$row['contract_deposit_sum'], 2, '.', ','); ?></td>
                      <td align="right"><?php echo number_format((float)$row['report_rent'], 2, '.', ','); ?></td>
                      <td align="right"><?php echo number_format((float)$row['report_revenue'], 2, '.', ','); ?></td>
                      <!-- <td>$ <?php echo $util_tot; ?></td> -->
                  </tr>

                  <?php $i = $i+1; ?>
              <?php } ?>
          </tbody>
      </table>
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

  var ttttt = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo date("l jS \of F Y h:i:s A") ?> \n";
  var bot_msg = "\n Report Printed By : <?php echo $_SESSION['objLogin']['name'] ?>   \n Report Print Date : <?php echo date("l jS \of F Y h:i:s A") ?> ";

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
  var filename = "Bridge_"+n_date+"_revenue_contract_report_history";

  $(".gj_filter_brd_crmb li").each(function(){
    ttttt+=$(this).text()+' / ';
  });
  // alert(ttttt);

  if($('.gj_tot_detal').text()) {
    // ttttt+='</br>'+$('.gj_tot_detal').text();
    bot_msg=$('.gj_tot_detal').text();
  }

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