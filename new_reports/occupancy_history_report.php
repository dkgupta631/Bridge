<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy History Report'",$link);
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

$form_url = WEB_URL . "new_reports/occupancy_history_report.php";
$occp_name="Bridge_".date('dmY')."_occupancy_history_report.doc";
?>

<section class="content-header">
  <h1>Occupancy History Report</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_history_report.php">Report</a></li>
    <li class="active">Occupancy History Report</li>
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
        <h3 class="box-title">Occupancy History Report</h3>

        <div class="gj_filter_brd_crmb">
          <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php">Bridge – Residence</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>new_reports/occupancy_history_report.php">Occupancy History Report</a></li>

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
          </div> -->
          
          <!-- <div class="form-group">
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

          <div class="form-group">
            <label for="gj_srh_date">Date :</label>
            <input type="date" id="gj_srh_date" name="srh_date" value="<?php if(isset($_GET['srh_date']) && $_GET['srh_date']){ echo $_GET['srh_date']; } ?>" class="gj_srh_date form-control">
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

        /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }*/

        if(isset($_GET['srh_date']) && $_GET['srh_date']){
          // $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$_GET['srh_date']."'";
          $hs_date_qry=" AND occupancy_history.his_date='".$_GET['srh_date']."'";
        }
        
        $tot_occs = 0;
        $tot_tent = 0;
        $res_arr = [];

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
          
          $result_qry = mysql_query("SELECT occupancy_history.* FROM occupancy_history WHERE occupancy_history.occ_his_id IS NOT NULL".$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_date_qry); ?>

          <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
            <thead>
                <tr>
                  <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row_qry = mysql_fetch_array($result_qry)){ ?>
                  <tr>
                    <td>
                      <p class="gj_occp_complex">
                      <?php echo $row_qry['complex']; ?>
                      
                      <span class="gj_occp_time pull-right">
                        <?php  
                        if(isset($row_qry['his_date']) && $row_qry['his_date']){
                          echo date('d F Y', strtotime($row_qry['his_date']));
                        } else {
                          echo '------';
                        }
                        ?>
                      </span>
                    </p>

                    <ul class="gj_occp_ul">
                      <li>
                        <p>
                          <span>Total Units (Active)</span>
                          <span><?php if(isset($row_qry['total_units']) && $row_qry['total_units']){ echo $row_qry['total_units']; } else { echo $row_qry['total_units'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Available)</span>
                          <span><?php if(isset($row_qry['unit_avil']) && $row_qry['unit_avil']){ echo $row_qry['unit_avil']; } else { echo $row_qry['unit_avil'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Tenanted)</span>
                          <span><?php if(isset($row_qry['unit_tenan']) && $row_qry['unit_tenan']){ echo $row_qry['unit_tenan']; } else { echo $row_qry['unit_tenan'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Maintenance OOO)</span>
                          <span><?php if(isset($row_qry['unit_ooo']) && $row_qry['unit_ooo']){ echo $row_qry['unit_ooo']; } else { echo $row_qry['unit_ooo'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Reserved)</span>
                          <span><?php if(isset($row_qry['unit_reserve']) && $row_qry['unit_reserve']){ echo $row_qry['unit_reserve']; } else { echo $row_qry['unit_reserve'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Units (Inhouse)</span>
                          <span><?php if(isset($row_qry['unit_inh']) && $row_qry['unit_inh']){ echo $row_qry['unit_inh']; } else { echo $row_qry['unit_inh'] = 0; } ?></span>
                        </p>
                      </li>

                      <li>
                        <p>
                          <span>Total Occupancy </span>
                          <span>
                            <?php 
                              echo number_format((float)$row_qry['total_occupan'], 2, '.', '') .'% Occupancy'; 
                            ?>                        
                          </span>
                        </p>
                      </li>
                    </ul>
                    </td>
                  </tr>
              <?php } ?>
            </tbody>
          </table>          
      </div>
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
    // bot_msg=$('.gj_tot_occpan_div').text();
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
  var filename = "Bridge_"+n_date+"_occupancy_history_report";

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
