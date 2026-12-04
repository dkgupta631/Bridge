<?php 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Property Privileges'",$link);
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

  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/property_privileges.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>User Level Privileges - Property Specific</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Privileges - Property Specific</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      <?php
        $delinfo = 'none';
        $addinfo = 'none';
        $msg = "";
         if(isset($_GET['delid']) && $_GET['delid'] != '' && $_GET['delid'] > 0){
            if($_SESSION['login_type'] != 5) {
              $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Property Privileges'",$link);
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
            $sqlx= "DELETE FROM `user_property_privileges` WHERE privil_id = ".$_GET['delid'];
            mysql_query($sqlx,$link); 
            $delinfo = 'block';
          }
        if(isset($_GET['m']) && $_GET['m'] == 'add'){
          $addinfo = 'block';
          $msg = "Added Successfully";
        }
        if(isset($_GET['m']) && $_GET['m'] == 'up'){
          $addinfo = 'block';
          $msg = "Updated Successfully";
        }
        ?>

      <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
          <?php echo "Deleted information Sucessfully"?> 
      </div>

      <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
          <?php echo $msg; ?> 
      </div>
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
        </div>

        <div class="form-group fars pull-right">
          <a href="<?php echo WEB_URL . 'setting/add_edit_property_privileges.php'?>" class="btn btn-primary ouis ppp">Set Property Privileges</a>
        </div>       
        <!-- /.box-body -->
        
        <div class="box-body">
          <div class="gj_filt_unit">
            <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
              <!-- <select id="gj_srh_user_type" name="srh_user_type" class="gj_srh_user_type">
                <option value="">Select User</option>

                <?php 
                  $ust = mysql_query("SELECT * FROM roles Where role_id != '5' order by role_id ASC ",$link);
                  if($ust) {
                    while($roles = mysql_fetch_array($ust)) {
                      if($_GET['srh_user_type'] == $roles['role_id']) {
                        echo '<option selected value="'.$roles['role_id'].'">'.$roles['role_name'].'</option>';
                      } else {
                        echo '<option value="'.$roles['role_id'].'">'.$roles['role_name'].'</option>';
                      }
                    } 
                  } 
                ?>
              </select> -->

              <!-- <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button> -->
            </form>
          </div>

          <table class="table sakotable table-bordered table-striped dt-responsive">
            <thead>
              <tr>
                <th>Image</th>
                <th>Complex Name</th>
                <th>Role</th>
                <th>User</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $n_sql = "";
              if(isset($_GET['srh_user_type']) && $_GET['srh_user_type']) {
                $n_sql = " Where user_type='".$_GET['srh_user_type']."'";
              }
              $result = mysql_query("SELECT * FROM user_property_privileges ".$n_sql." order by privil_id ASC",$link);
              while($row = mysql_fetch_array($result)){
                $result_copl = mysql_query("SELECT * FROM tbl_add_building_info where bldid= '" . (int)$row['complex_id'] . "'",$link);
                $image = WEB_URL . 'img/no_image.jpg';  
                $complex = "-----";
                if($row_copl = mysql_fetch_array($result_copl)){ 
                  if(file_exists(ROOT_PATH . '/img/upload/' . $row_copl['building_image']) && $row_copl['building_image'] != ''){
                    $image = WEB_URL . 'img/upload/' . $row_copl['building_image'];
                  }

                  $complex = $row_copl['name'];
                }

                $result_role = mysql_query("SELECT * FROM roles where role_id= '" . (int)$row['role'] . "'",$link);
                $role_name = "-----";
                if($row_role = mysql_fetch_array($result_role)){
                  $role_name = $row_role['role_name'];
                }

                $user_name = "-----";
                if($row['role'] == 1) {
                  $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name FROM tbl_add_admin Where tbl_add_admin.aid=".$row['user_id'],$link);
                } else if($row['role'] == 2) {
                  $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name FROM tbl_add_owner Where tbl_add_owner.ownid=".$row['user_id'],$link);
                } else if($row['role'] == 3) {
                  $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name FROM tbl_add_employee Where tbl_add_employee.eid=".$row['user_id'],$link);
                } else if($row['role'] == 4) {
                  $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name FROM tbl_add_rent Where tbl_add_rent.rid=".$row['user_id'],$link);
                }

                if($row_susr = mysql_fetch_array($qry)){
                  $user_name = $row_susr['u_name'];
                }
                  
                
                ?>
                <tr>
                   <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
                   
                   <td><?php echo $complex; ?></td>
                   <td><?php echo $role_name; ?></td>
                   <td><?php echo $user_name; ?></td>

                  <td> 
                    <!-- <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL . 'setting/add_edit_property_privileges.php?complex_id='.$row_copl['bldid']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a> -->
                    <a class="btn btn-danger" data-toggle="tooltip" onclick="deletePropertyPrevil(<?php echo $row['privil_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                  </td>
                </tr>
              <?php } mysql_close($link); ?>
            </tbody>
          </table>
          <!-- /.row -->
        </div>
        <!-- /.box -->
      </div>
    </div>
  </div>
</section>
<!-- /.row -->
<script type="text/javascript">
  function deletePropertyPrevil(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/property_privileges.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
    /*$(".gj_srh_user_type").change(function () {
      $(this).closest('form').submit();
    });*/
  </script>

<?php include('../footer.php'); ?>
