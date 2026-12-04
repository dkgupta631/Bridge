<?php 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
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

  $msg = '';
  $email ='';

  $message='';
  $collection_report='';
  $collection_summary_report='';
  $invoice_report='';
  $invoice_detail_report='';
  $revenue_contract_report='';
  $occupancy_report='';
  $revenue_report='';
  $setting_id=0;

  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/cron_job_settings.php";
  $form_url_cron = WEB_URL . "setting/cron_job_settings.php?sett=1";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['email'])){
    if($_POST['hdnSpid'] == '0'){   
      if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['add'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      // $image_url = uploadImage();

    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      if(isset($_POST['email']) && $_POST['email']){ 
        $result_email = mysql_query("SELECT * from cron_job_settings a where a.email= '" . $_POST['email'] . "'",$link);
    
        if($row = mysql_fetch_array($result_email)){
          $msg="Email Already Exists";
        } else {
          $sql="INSERT INTO `cron_report_mails`(`email`) VALUES ('$_POST[email]')"; 
          mysql_query($sql, $link);
          mysql_close($link);
          $url = WEB_URL . 'setting/cron_job_settings.php?m=add';
          header("Location: $url");
        }
      }
    } else{  
      if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } 
      
      /*$image_url = '';
      if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
        $image_url = uploadImage();
      } else {
        if(isset($_POST['img_exist']) && $_POST['img_exist']) {
          $image_url = $_POST['img_exist'];
        }
      }*/
  //  $branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'
      $sql_update="UPDATE `cron_report_mails` set email = '".$_POST['email']."' where report_mail_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/cron_job_settings.php?m=up';
        header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }

  if(isset($_GET['sett'])) {
    if(isset($_GET['setting_id']) && $_GET['setting_id']) {
      if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } 

      $sql_update="UPDATE `cron_job_settings` set message = '".$_POST['message']."',collection_report = '".$_POST['collection_report']."',collection_summary_report = '".$_POST['collection_summary_report']."',invoice_report = '".$_POST['invoice_report']."',invoice_detail_report = '".$_POST['invoice_detail_report']."',revenue_contract_report = '".$_POST['revenue_contract_report']."',occupancy_report = '".$_POST['occupancy_report']."',revenue_report = '".$_POST['revenue_report']."' where setting_id= '" . (int)$_GET['setting_id'] . "'"; 
      // echo $sql_update;die();
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/cron_job_settings.php?m=up';
        header("Location: $url");
    } else {
      if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['add'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql="INSERT INTO `cron_job_settings`(`message`,`collection_report`,`collection_summary_report`,`invoice_report`,`invoice_detail_report`,`revenue_contract_report`) VALUES ('$_POST[message]','$_POST[collection_report]','$_POST[collection_summary_report]','$_POST[invoice_report]','$_POST[invoice_detail_report]','$_POST[revenue_contract_report]')"; 
      // echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
      $url = WEB_URL . 'setting/cron_job_settings.php?m=add';
      header("Location: $url");
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from cron_report_mails a where a.report_mail_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $email=$row['email'];
      $select_email=$row['select_email'];
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/cron_job_settings.php?id=".$_GET['spid'];
      $hval = $row['report_mail_id'];
    }
      
  }

  $result_cron = mysql_query("SELECT * from cron_job_settings a Order By setting_id ASC LIMIT 1",$link);
  
  if($row_cron = mysql_fetch_array($result_cron)){
    $message=$row_cron['message'];
    $collection_report=$row_cron['collection_report'];
    $collection_summary_report=$row_cron['collection_summary_report'];
    $invoice_report=$row_cron['invoice_report'];
    $invoice_detail_report=$row_cron['invoice_detail_report'];
    $revenue_contract_report=$row_cron['revenue_contract_report'];
    $occupancy_report=$row_cron['occupancy_report'];
    $revenue_report=$row_cron['revenue_report'];
    $setting_id=$row_cron['setting_id'];
    $form_url_cron = WEB_URL . "setting/cron_job_settings.php?sett=1&setting_id=".$setting_id;
  }

  function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        substr($s,0,8) . '-' . 
        substr($s,8,4) . '-' . 
        substr($s,12,4). '-' . 
        substr($s,16,4). '-' . 
        substr($s,20); 
    return $guidText;
}
//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = substr($filename, strrpos($filename, '.') + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Cron Job Settings </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Cron Job Settings</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Cron Job Settings</h3>
      </div>

      <span style="color: red;">
        <?php echo $msg; ?>
      </span>

      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="email"><span style="color: red;">*</span>Add Email :</label>
            <input type="email" name="email" value="<?php echo $email; ?>" id="email" class="form-control" placeholder="Enter Email" required/>           
          </div>

          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="Submit"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
      
      <!-- /.box-body -->
      <?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && $_GET['delid'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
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
      //  $sqlx= "DELETE FROM `tbl_add_admin` WHERE biller_id = ".$_GET['delid'];
      //  mysql_query($sqlx,$link); 
      //  $delinfo = 'block';

    //   $sqlx= "DELETE t1,t2,t3,t4
    // FROM tbl_add_admin t1
    // INNER JOIN tbl_add_building_info t2 ON t1.biller_id = t2.ownername
    // INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
    // INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
    // WHERE t1.biller_id=".$_GET['delid'];

    // $sqlx= "DELETE FROM biller WHERE biller_id=".$_GET['delid'];

    // mysql_query($sqlx,$link); 
    $delinfo = 'block';

  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Cron Job Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Cron Job Information Successfully";
}
?>
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Report Mails Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Mailer List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="gj_cron_set_lst_sec">
                <?php
                $result = mysql_query("SELECT * from cron_report_mails a  order by a.report_mail_id ASC",$link);
                while($row = mysql_fetch_array($result)){ ?>
                  <span class="gj_sel_email_span">
                    <input type="checkbox" <?php if($row['select_email'] == 1) { echo "checked"; } ?> name="select_email" class="gj_select_email" value="<?php echo $row['report_mail_id']; ?>"> <?php echo $row['email']; ?>
                  </span>
                <?php } ?>
              </div>
            </div>

            <div class="box box-info">
              <form onSubmit="return validateMe();" action="<?php echo $form_url_cron; ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-xs-12 form-group">
                      <label>Message :</label>

                      <textarea name="message" class="gj_summer"><?php echo $message; ?></textarea>
                  </div>

                  <div class="col-xs-12 form-group abhulpz">
                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($collection_report == 1) { echo "checked"; } ?> name="repp1" class="gj_collection_report_hdn" value="<?php echo $collection_report; ?>"> Collection Report
                    </span>
                    <input type="hidden" name="collection_report" value="<?php echo $collection_report; ?>" class="gj_collection_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($collection_summary_report == 1) { echo "checked"; } ?> name="repp2" class="gj_collection_summary_report_hdn" value="<?php echo $collection_summary_report; ?>"> Collection Summary Report
                    </span>
                    <input type="hidden" name="collection_summary_report" value="<?php echo $collection_summary_report; ?>" class="gj_collection_summary_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($invoice_report == 1) { echo "checked"; } ?> name="repp3" class="gj_invoice_report_hdn" value="<?php echo $invoice_report; ?>"> Invoice Report
                    </span>
                    <input type="hidden" name="invoice_report" value="<?php echo $invoice_report; ?>" class="gj_invoice_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($invoice_detail_report == 1) { echo "checked"; } ?> name="repp4" class="gj_invoice_detail_report_hdn" value="<?php echo $invoice_detail_report; ?>"> Invoice Detail Report
                    </span>
                    <input type="hidden" name="invoice_detail_report" value="<?php echo $invoice_detail_report; ?>" class="gj_invoice_detail_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($revenue_contract_report == 1) { echo "checked"; } ?> name="repp5" class="gj_revenue_contract_report_hdn" value="<?php echo $revenue_contract_report; ?>"> Revenue Contract Report
                    </span>
                    <input type="hidden" name="revenue_contract_report" value="<?php echo $revenue_contract_report; ?>" class="gj_revenue_contract_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($occupancy_report == 1) { echo "checked"; } ?> name="repp6" class="gj_occupancy_report_hdn" value="<?php echo $occupancy_report; ?>"> Occupancy Report
                    </span>
                    <input type="hidden" name="occupancy_report" value="<?php echo $occupancy_report; ?>" class="gj_occupancy_report">

                    <span class="gj_cron_chk_span">
                      <input type="checkbox" <?php if($revenue_report == 1) { echo "checked"; } ?> name="repp7" class="gj_revenue_report_hdn" value="<?php echo $revenue_report; ?>"> Revenue Report
                    </span>
                    <input type="hidden" name="revenue_report" value="<?php echo $revenue_report; ?>" class="gj_revenue_report">
                  </div>

                  <div class="form-group buttonrightclass">
                    <input type="submit" name="save" class="btn btn-primary  ouis ppp" value="Save"/>
                  </div>
                </div>                
              </form>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteAdmin(Id){
    var iAnswer = confirm("Are you sure you want to delete this Biller it will affect all related entities ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/biller.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
  $(document).ready(function(){
    /*if($('#developer_id').val() && $('.gj_hdn_complex').val()) {
      var developer_id = $('#developer_id').val();
      var complex = $('.gj_hdn_complex').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_select_dev_details.php"; ?>',
        
        data: {developer_id : developer_id, complex : complex},
        dataType:"json",  
        success: function(data){
          $('#complex').html(data['complex']);

          if($('.gj_hdn_complex').val() && $('.gj_hdn_sub_division').val()) {
            var complex = $('.gj_hdn_complex').val();
            var floor = $('.gj_hdn_sub_division').val();

            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
              
              data: {buildid : complex, floor : floor},
              success: function(data){
                $('#sub_division').html(data); 

                if($('.gj_hdn_unit').val()) {
                  var unit = $('.gj_hdn_unit').val();
                  $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
                    
                    data: {floorid : floor, unit : unit},
                    success: function(data){
                      $('#unit').html(data);           
                    },
                   
                  });
                }        
              },             
            });
          }       
        },       
      });
    }

    $('body').on('change', '#developer_id', function(){
      var developer_id = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_select_dev_details.php"; ?>',
        
        data: {developer_id : developer_id},
        dataType:"json",  
        success: function(data){
          $('#company_name').val(data['name']);       
          $('#address').val(data['address']);       
          $('#email').val(data['email']);       
          $('#contact_no').val(data['contactno']);
          $('#complex').html(data['complex']);       
        },       
      });
    });

    $('body').on('change', '#complex', function(){
      var buildid = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid},
        success: function(data){
          $('#sub_division').html(data);         
        },
       
      });
    });

    $('body').on('change', '#sub_division', function(){
          var floorid = $(this).val();
          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            
            data: {floorid : floorid},
            success: function(data){
              $('#unit').html(data);           
            },
           
          });
    });*/

    $('body').on('change', '.gj_select_email', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      var rep_id = $(this).val();

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."setting/ajax_set_rep_mails.php"; ?>',
        
        data: {rep_id : rep_id, sel : sel},
        success: function(data){
          // $('#unit').html(data); 
          console.log(data);          
        },
       
      });
    });

    $('body').on('change', '.gj_collection_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_collection_report').val(sel);
    });

    $('body').on('change', '.gj_collection_summary_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_collection_summary_report').val(sel);
    });

    $('body').on('change', '.gj_invoice_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_invoice_report').val(sel);
    });

    $('body').on('change', '.gj_invoice_detail_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_invoice_detail_report').val(sel);
    });

    $('body').on('change', '.gj_revenue_contract_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_revenue_contract_report').val(sel);
    });

    $('body').on('change', '.gj_occupancy_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_occupancy_report').val(sel);
    });

    $('body').on('change', '.gj_revenue_report_hdn', function(){
      var sel = 2;
      if($(this).is(":checked")) {
        var sel = 1;
      }

      $('.gj_revenue_report').val(sel);
    });
  });
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Message',
          tabsize: 2,
          height: 200
        });
    });
</script>