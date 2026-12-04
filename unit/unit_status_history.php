<?php include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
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
?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_unit_list.php');
$delinfo = 'none';
$addinfo = 'none';
$srh_complex = '';
$srh_section = '';
$msg = "";

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['add_unit_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_unit_successfully'];
}

if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
  $srh_complex = $_GET['srh_complex'];
}

if(isset($_GET['srh_section']) && $_GET['srh_section']){
  $srh_section = $_GET['srh_section'];
}

$form_url = WEB_URL . "unit/unit_status_history.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Unit Status History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_unit_information_breadcam'];?></li>
    <li class="active">Unit Status History</li>
  </ol>
  <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip" href="

        javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> <!-- <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>unit/addunit.php" data-original-title="<?php echo $_data['add_unit'];?>"><i class="fa fa-plus"></i></a> --> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> 
      </div>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">
      <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?>!</h4>
          <?php echo $_data['delete_unit_information'];?>
      </div>
      <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i><?php echo $_data['success'];?> !</h4>
        <?php echo $msg; ?> 
      </div>
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Unit Status History</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <!-- <div class="gj_filt_unit">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <select id="buildingselect" name="srh_complex" class="gj_srh_complex" required="required">
                  <option value="">Select Complex</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){ ?>
                      <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                    <?php
                      }
                      ?>
              </select>

              <select id="floorselect" name="srh_section" class="srh_section">
                <option value="">Select Section</option>
              </select>

              <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
            </form>
          </div> -->

          <table class="table sakotable table-bordered table-striped dt-responsive">
            <thead>
              <tr>
                <th>From Date</th>
                <th>To Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $branchids=$_SESSION['objLogin']['branch_id'];
              $usercondition ='';
              if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){

                $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
              } 
              
               $srh_qry = '';
               if($srh_complex) {
                $srh_qry = " AND u.building_id='".$srh_complex."'";
               } 

               if($srh_section) {
                $idgetcondition = " AND u.building_floor_id=".$srh_section."";
               } else {
                if(isset($_GET['id'])) {
                  $idgetcondition = " AND u.building_floor_id=".$_GET['id']."";
                 }else{
                    $idgetcondition = "";

                 }
               }

              
                $result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.ush_id IS NOT NULL AND unit_status_history.unit_id=".$_GET['id'],$link);
                // echo "Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry. " order by u.uid ASC";die();

              while($row = mysql_fetch_array($result)){?>
                <tr>
                  <td><?php echo date('d-m-Y', strtotime($row['from_date'])); ?></td>
                  <td><?php echo date('d-m-Y', strtotime($row['to_date'])); ?></td>
                  <td><?php if($row['unit_status']=="1"){echo "Active";} else if($row['unit_status']=="2"){echo "OOO";}else{echo "Deactive";} ?></td>
                </tr>
              <?php } mysql_close($link); ?>
            </tbody>
          </table>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
<script type="text/javascript">
  
  $( document ).ready(function() {
    setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
    }, 7000);
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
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
  });
</script>
<?php include('../footer.php'); ?>