<?php 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_complain_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && $_GET['id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);

    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `tbl_add_complain` WHERE complain_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_8'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_9'];
}

$form_url = WEB_URL . "complain/complainlist.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $_data['text_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_1'];?></li>
  </ol>
  
   <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>complain/addcomplain.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
   
   
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['text_10'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_1'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="gj_filt_unit gj_comp_filt">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <!-- <label>Complex</label> -->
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

              <!-- <label>Subdivision</label> -->
              <select id="floorselectnew" name="srh_sub_divis" class="gj_srh_sub_divis">
                <option value="">Select Subdivision</option>
              </select>

              <!-- <label>Unit</label> -->
              <select id="unitselectnew" name="srh_unit" class="gj_srh_unit">
                <option value="">Select Unit</option>
              </select>

              <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
            </form>
          </div>

        <table class="table complaintlist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
        <th>Entity</th>
              <th><?php echo $_data['text_7'];?></th>
              <th><?php echo $_data['text_5'];?></th>
              <th><?php echo $_data['text_6'];?></th>
        <th>Status</th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php
              $comp_qry='';
              $sd_qry='';
              $unit_qry='';

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $comp_qry = " AND complex_id='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_sub_divis']) && $_GET['srh_sub_divis']){
                $sd_qry = " AND c_floor_id='".$_GET['srh_sub_divis']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $unit_qry = " AND c_un='".$_GET['srh_unit']."'";
              }

        $result = mysql_query("SELECT * FROM tbl_add_complain  where complain_id IS NOT NULL".$comp_qry.$sd_qry.$unit_qry." order by complain_id",$link);
        while($row = mysql_fetch_array($result)){?>
            <tr>
        <td>

          <?php

              if($row['c_un']!='' && $row['c_un']!='0'){
                $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$row['c_un']."'",$link);
                   $row_ut = mysql_fetch_array($result_ut);
                   echo $row_ut['unit_no'];
              }elseif($row['c_floor_id']!='' && $row['c_floor_id']!='0'){

                $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id='".$row['c_floor_id']."'",$link);
                    $row_sub = mysql_fetch_array($result_sub);
                    echo $row_sub['floor_no'];
              }elseif($row['complex_id']!='' && $row['complex_id']!='0'){
                     $result_unit = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid='".$row['complex_id']."'",$link);
                      $row_unit = mysql_fetch_array($result_unit);
                      echo $row_unit['name'];
              }
           ?>

          
            


          </td>
              <td><?php echo $row['c_date']; ?></td>
              <td><?php echo $row['c_title']; ?></td>
              <td><?php echo $row['c_description']; ?></td>
        <td><?php echo ucwords($row['status']); ?></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onClick="$('#nurse_view_<?php echo $row['complain_id']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>complain/addcomplain.php?id=<?php echo $row['complain_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteComplain(<?php echo $row['complain_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                <div id="nurse_view_<?php echo $row['complain_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title"><?php echo $_data['text_1_1'];?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;  ?>" />--></div>
                        <div class="model_title"><?php echo $row['c_title']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz">
                              
                              <table class="table tablcss">
    <tbody>
        
                             <tr><td>  <b><?php echo $_data['text_7'];?> :</b> </td>
                            <td> <?php echo $row['c_date']; ?></td></tr>
                           <tr><td> <b><?php echo $_data['text_5'];?> :</b> </td>
                          <td> <?php echo $row['c_title']; ?> </td></tr>
                           <tr><td> <b><?php echo $_data['text_6'];?> :</b> </td>
                          <td> <?php echo $row['c_description']; ?> </td></tr>
                          <tr><td>  <b><?php echo 'Resolved';?> :</b> </td>
                         <td> <?php echo $row['c_re']; ?> </td></tr>
                          <tr><td>  <b><?php echo 'Department';?> :</b> </td>
                         <td> <?php echo $row['c_dp']; ?> </td></tr>
                            
                             </tbody>
  </table> 
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div></td>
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
function deleteComplain(Id){
    var iAnswer = confirm("Are you sure you want to delete this Complain ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>complain/complainlist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);


var tablecomplain=$('.complaintlist').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   /*$('#buildingselect').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );
   $('#floorselectnew').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );
     $('#unitselectnew').on( 'change', function () {
    tablecomplain
        .columns( 0 )
        .search( this.value )
        .draw();
} );*/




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
        $('#floorselectnew').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#floorselectnew', function(){
      var subdiv = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
      
      data: {floorid : subdiv},
      success: function(data){
        $('#unitselectnew').html(data);
       
      },
     
    });
    });
  });
</script>
<?php include('../footer.php'); ?>
