<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

//echo 'sdsds';
//die(json_encode($_SESSION['objLogin']['name']));

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Asset Report'",$link);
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

$form_url = WEB_URL . "new_reports/asset_report.php";
?>

<section class="content-header">
  <h1>Asset Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/asset_report.php">Report</a></li>
    <li class="active">Asset Report</li>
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
        <h3 class="box-title">Asset Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/asset_report.php">Asset Report</a></li>

            <?php  
              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $buildings_res = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                while($buildrow_se = mysql_fetch_array($buildings_res)){ 
                  if(isset($_GET['srh_complex']) && $_GET['srh_complex']==$buildrow_se['bldid']){
                    echo '<li class="active">'.$buildrow_se['name'].'</li>';
                  }
                }
              }
              
              if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry'] && (isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry'])){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).' - '.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';
              } else if(isset($_GET['hs_sdate_qry']) && $_GET['hs_sdate_qry']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_sdate_qry'])).'</li>';                
              } else if(isset($_GET['hs_edate_qry']) && $_GET['hs_edate_qry']){
                echo '<li class="active">'.date('d-m-Y', strtotime($_GET['hs_edate_qry'])).'</li>';                
              } else {
                echo '<li class="active">'.date('d-m-Y').'</li>';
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
        
        $result = mysql_query("SELECT tbl_unit_asset.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, tbl_asset_type.asset_type as ass_type, tbl_unit_asset.contact_no as con_no, tbl_unit_asset.amount as u_amount, tbl_unit_asset.remarks as u_remarks FROM tbl_unit_asset LEFT JOIN tbl_asset_type ON tbl_asset_type.asset_type_id = tbl_unit_asset.asset_type LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_unit_asset.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_unit_asset.unit_asset_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_unt_pfl_qry);
      ?>

      <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Sl.No</th>
                <th>Complex</th>
                <th>Sub Division</th>
                <th>Unit</th>
                <th>Asset Type</th>
                <th>Asset Name</th>
                <th>Pur.Date</th>
                <th>Pur.Place</th>
                <th>Contact No</th>
                <th>Bill No</th>
                <th align="right">Amount</th>
                <th>Remarks</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; ?>
              <?php while($row = mysql_fetch_array($result)){ ?>
                  <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $row['complex']; ?></td>
                      <td><?php echo $row['flr_no']; ?></td>
                      <td><?php echo $row['unit_no']; ?></td>
                      <td><?php echo $row['ass_type']; ?></td>
                      <td><?php echo $row['asset_name']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['pur_date'])); ?></td>
                      <td><?php echo $row['pur_place']; ?></td>
                      <td><?php echo $row['con_no']; ?></td>
                      <td><?php echo $row['bill_no']; ?></td>
                      <td align="right"><?php echo number_format((float)$row['u_amount'], 2, '.', ''); ?></td>
                      <td><?php echo $row['u_remarks']; ?></td>
                  </tr>

                  <?php $i = $i+1; ?>
              <?php } ?>
          </tbody>
      </table>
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
  var filename = "Bridge_"+n_date+"_asset_report";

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
