<?php 
ob_start();
session_start();
include(__DIR__ . "/config.php");
include(__DIR__ . "/Paginator.php");

$page_name = '';
$lang_code_global = "English";
$global_currency = "$";
$currency_position = "left";
$currency_sep = ".";

 $page_name = pathinfo(curPageURL(),PATHINFO_FILENAME);
 
function curPageURL() {
 $pageURL = 'http';
 if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
 $pageURL .= "://";
 if ($_SERVER["SERVER_PORT"] != "80") {
  $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 } else {
  $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 }
 return $pageURL;
}
?>
<?php
if(!isset($_SESSION['objLogin'])){
  header("Location: ".WEB_URL."logout.php");
  die();
}
$query_ams_settings = mysql_query("SELECT * FROM tbl_settings",$link);
if($row_query_ams_core = mysql_fetch_array($query_ams_settings)){
  $lang_code_global = $row_query_ams_core['lang_code'];
  $global_currency = $row_query_ams_core['currency'];
  $currency_position = $row_query_ams_core['currency_position'];
  $currency_sep = $row_query_ams_core['currency_seperator'];
}
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_left_menu.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_common.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title> The BRIDGE </title>
<meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
<!-- Bootstrap 3.3.4 -->
<link href="<?php echo WEB_URL; ?>bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>dist/css/jquery.datetimepicker.min.css"/>
<!-- Font Awesome Icons -->
<link href="<?php echo WEB_URL; ?>dist/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<!-- Ionicons -->
<link href="<?php echo WEB_URL; ?>dist/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />


<link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.datatables.net/buttons/1.5.4/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">


<!-- Theme style -->
<link href="<?php echo WEB_URL; ?>dist/css/AdminLTE.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<!-- AdminLTE Skins. Choose a skin from the css/skins 
 folder instead of downloading all of them to reduce the load. -->
<link href="<?php echo WEB_URL; ?>dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
<!-- iCheck for checkboxes and radio inputs -->
<link href="<?php echo WEB_URL; ?>plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.responsive.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.tableTools.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />

<link href="<?php echo WEB_URL; ?>dist/css/table-sorter.css" rel="stylesheet" type="text/css" />


<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!--<script src="<?php echo WEB_URL; ?>plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>


    <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/table-sorter.js?v=134" >
        </script>
        <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/script.js?v=134" >
        </script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script src="<?php echo WEB_URL; ?>ckeditor/ckeditor.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/printThis.js"></script>
<script src="<?php echo WEB_URL; ?>script.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jqueryui121.js"></script>

<script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>
<!-- jQuery 2.1.4 -->


        <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>style.css">
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
 <link rel="shortcut icon" type="image/png" href="<?php echo WEB_URL; ?>img/favicon.png"/>   
</head>
<body class="skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
<header class="main-header">
  <!-- Logo -->
  <a href="#" class="logo">
  <!-- mini logo for sidebar mini 50x50 pixels -->
  <span class="logo-mini">AMS</span>
  <!-- logo for regular state and mobile devices -->
  <span class="logo-lg"><img src="<?php echo WEB_URL; ?>img/286-x-98.png" style="max-width: 150px;"></span> </a>
  <!-- Header Navbar: style can be found in header.less -->
  <nav class="navbar navbar-static-top" role="navigation">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </a>

    <?php 

      $total_floor = 0;
$total_unit = 0;
$total_owner = 0;
$total_rented = 0;
$total_employee = 0;
$total_fair = 0;
$total_mc = 0;
$total_c = 0;
$total_owner_utility = 0;
$total_fund = 0;
$usercondition = '';

//for select drop down

$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info");

$allBuildings=array();
while($build=mysql_fetch_object($getallBuilding))
{
  
  $allBuildings[]=$build;
}
$pricenewarray =array();




$maxprice = 0;
$minprice = 0;
$i=1;
foreach($pricenewarray as $au){
  if($i==1){
    $minprice = $au;
  }
  if($au<$minprice){
    $minprice = $au;
  }
  if($au>$maxprice){
    $maxprice = $au;
  }
  $i++;
}

//print_r($allunits);
//floor count
$addinfo = 'none';



?>

    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <!-- Messages: style can be found in dropdown.less-->
        <ul class="dropdown-menu">
          <li>
            <!-- inner menu: contains the actual data -->
            <ul class="menu">
              <li>
                <!-- start message -->
                <a href="#">
                <div class="pull-left"> <img src="<?php echo WEB_URL; ?>dist/img/user2-160x160.jpg" class="img-circle" alt="User Image"/> </div>
                </a> </li>

              <!-- end message -->
            </ul>
          </li>
          <li class="footer"><a href="#"></a></li>
        </ul>
        

          <li class="dropdown user user-menu dateconainerhead gj_deal_hdr_but">
              <a href="<?php echo WEB_URL; ?>booking/checklist.php">
                Deals
              </a>
          </li>

          <li class="dropdown user user-menu dateconainerhead">
              <a href="#">
                <?php echo(date("F j, Y, g:i a")); ?>
              </a>
          </li>


        <li class="dropdown user user-menu widthadjeserfornotif">
          <br>
         <a href="<?php echo WEB_URL; ?>booking/notification.php" target="_blank" style="padding-top: 2px;margin-top: -15px;margin-left: 100px;"> <img src="<?php echo WEB_URL."img/notification.png"?>"width="35" height="35" title="Notification" style="" alt="Notification" ><span style="color: red">(0)</span></a>
        </li>
        <!-- User Account: style can be found in dropdown.less -->
        <li class="dropdown user user-menu"> <a href="#" class="dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-user fa-lg"></i> <span class="hidden-xs"> <?php echo $_SESSION['objLogin']['name']; ?> </span> </a>
          <ul class="dropdown-menu">
            <!-- User image -->
            <li class="user-header"> <img src="<?php echo WEB_URL; ?>assets/img/user.png" class="img-circle" alt="User Image" />
              <p> <?php echo $_SESSION['objLogin']['name']; ?> 
        <small>
                <?php if($_SESSION['login_type'] == '1'){echo 'Developer';} else if($_SESSION['login_type'] == '2'){echo 'Owner';} else if($_SESSION['login_type'] == '3'){
                  

                      if($_SESSION['employeetype'] == '6'){echo 'Property Manager';}else if($_SESSION['employeetype'] == '7'){echo 'Sales';}else if($_SESSION['employeetype'] == '8'){echo 'Marketing';}else if($_SESSION['employeetype'] == '9'){echo 'Accounting';}else if($_SESSION['employeetype'] == '10'){echo 'Security';}else{echo 'employee';}


                } else if($_SESSION['login_type'] == '4'){echo 'Renter';}else if($_SESSION['login_type'] == '5'){echo 'Super Admin';} else {echo 'Developer';}?>
                <br/><?php //echo $_SESSION['objLogin']['branch_name']; ?></p></small>
            </li>
            <!-- Menu Body -->
            <!-- Menu Footer-->
            <li class="user-footer">
              <div class="pull-left"><a data-target="#user_profile" data-toggle="modal" class="btn btn-success btn-flat">Profile</a></div>
              <div class="pull-right"> <a href="<?php echo WEB_URL; ?>logout.php" class="btn btn-danger btn-flat">Sign out</a> </div>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>

<!-- =============================================== -->
<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" style="margin-top:10px;">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
            <!---dashbord starts--->
            <li class="<?php if($page_name != '' && $page_name == 'dashboard'){echo 'active';}?>">
                <a href="<?php echo WEB_URL; ?>booking/checklist.php?srh_show_type=Deal"><i class="fa fa-dashboard"></i> <span><?php echo $_data['menu_dashboard']; ?></span></a> 
            </li>
            <!---dashbord Ends--->

            <?php  
                $pm_cat = 0;
                $pm_s_cat = 0;
                $pm_ps = 0;
                $pm_am = 0;

                $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Category'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($accs_row = mysql_fetch_array($accs_qry)){
                        // print_r($accs_row);die();
                        if($accs_row['list'] == 1) {  
                            $pm_cat = 1;    
                        }
                    }
                } else {
                    $pm_cat = 1;
                }

                $sc_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Sub Category'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($sc_accs_row = mysql_fetch_array($sc_accs_qry)){
                        // print_r($sc_accs_row);die();
                        if($sc_accs_row['list'] == 1) {  
                            $pm_s_cat = 1;    
                        }
                    }
                } else {
                    $pm_s_cat = 1;
                }

                $ps_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Parking Slot'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ps_accs_row = mysql_fetch_array($ps_accs_qry)){
                        // print_r($ps_accs_row);die();
                        if($ps_accs_row['list'] == 1) {  
                            $pm_ps = 1;    
                        }
                    }
                } else {
                    $pm_ps = 1;
                }

                $pm_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'PM-Asset Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($pm_accs_row = mysql_fetch_array($pm_accs_qry)){
                        // print_r($pm_accs_row);die();
                        if($pm_accs_row['list'] == 1) {  
                            $pm_am = 1;    
                        }
                    }
                } else {
                    $pm_am = 1;
                }

                $ups = 0;
                $ups_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Profiles'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ups_accs_row = mysql_fetch_array($ups_accs_qry)){
                        // print_r($ups_accs_row);die();
                        if($ups_accs_row['list'] == 1) {  
                            $ups = 1;    
                        }
                    }
                } else {
                    $ups = 1;
                }

                $bps = 0;
                $bps_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller Profiles'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($bps_accs_row = mysql_fetch_array($bps_accs_qry)){
                        // print_r($bps_accs_row);die();
                        if($bps_accs_row['list'] == 1) {  
                            $bps = 1;    
                        }
                    }
                } else {
                    $bps = 1;
                }

                $udir = 0;
                $udir_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Directions'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($udir_accs_row = mysql_fetch_array($udir_accs_qry)){
                        // print_r($udir_accs_row);die();
                        if($udir_accs_row['list'] == 1) {  
                            $udir = 1;    
                        }
                    }
                } else {
                    $udir = 1;
                }

                $utpe = 0;
                $utpe_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($utpe_accs_row = mysql_fetch_array($utpe_accs_qry)){
                        // print_r($utpe_accs_row);die();
                        if($utpe_accs_row['list'] == 1) {  
                            $utpe = 1;    
                        }
                    }
                } else {
                    $utpe = 1;
                }

                $cx = 0;
                $sd = 0;
                $sds = 0;
                $sdsa = 0;
                $ut = 0;
                $cx_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complex'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($cx_accs_row = mysql_fetch_array($cx_accs_qry)){
                        // print_r($cx_accs_row);die();
                        if($cx_accs_row['list'] == 1) {  
                            $cx = 1;    
                        }
                    }
                } else {
                    $cx = 1;
                }

                $sd_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($sd_accs_row = mysql_fetch_array($sd_accs_qry)){
                        // print_r($sd_accs_row);die();
                        if($sd_accs_row['list'] == 1) {  
                            $sd = 1;    
                        }
                    }
                } else {
                    $sd = 1;
                }

                $sdsl_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division Settings'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($sdsl = mysql_fetch_array($sdsl_accs_qry)){
                        // print_r($sdsl);die();
                        if($sdsl['list'] == 1) {  
                            $sds = 1;    
                        }
                    }
                } else {
                    $sds = 1;
                }

                $sdsa_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division Settings'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($sdsa = mysql_fetch_array($sdsa_accs_qry)){
                        // print_r($sdsa);die();
                        if($sdsa['add'] == 1) {  
                            $sdsa = 1;    
                        }
                    }
                } else {
                    $sdsa = 1;
                }

                $ut_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ut_accs_row = mysql_fetch_array($ut_accs_qry)){
                        // print_r($ut_accs_row);die();
                        if($ut_accs_row['list'] == 1) {  
                            $ut = 1;    
                        }
                    }
                } else {
                    $ut = 1;
                }

            ?>  
            <!--- proprty management starts--->
            <?php if($pm_cat == 1 || $pm_s_cat == 1 || $pm_ps == 1 || $pm_am == 1 || $cx == 1 || $sd == 1 || $sds == 1 || $sdsa == 1 || $ut == 1 || $ups == 1 || $bps == 1 || $udir == 1 || $utpe == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name == 'addbuildinglist' || $page_name == 'addbuildingcatlist' || $page_name == 'landtype' || $page_name == 'managefloorlist' || $page_name == 'unitlist' || $page_name == 'parkingslot' || $page_name == 'asset_setting' || $page_name == 'floorlist' || $page_name == 'addfloor' || $page_name == 'unit_profiles' || $page_name == 'biller_profiles' || $page_name == 'unit_directions' || $page_name == 'unit_types'){echo 'active';}?>"> <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'PM(Property Management)'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                    <ul class="treeview-menu">
                        <?php if($pm_cat == 1 || $pm_s_cat == 1 || $pm_ps == 1 || $pm_am == 1 || $ups == 1 || $bps == 1 || $udir == 1 || $utpe == 1) { ?>
                            <li class="treeview <?php if($page_name != '' && $page_name == 'addbuildingcatlist' || $page_name == 'landtype' || $page_name == 'parkingslot' || $page_name == 'asset_setting' || $page_name == 'unit_profiles' || $page_name == 'biller_profiles' || $page_name == 'unit_directions' || $page_name == 'unit_types'){echo 'active';}?>"> 
                            <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Settings';?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                            <ul class="treeview-menu">
                                <?php if($pm_cat == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'addbuildingcatlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>building/addbuildingcatlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Category'; ?></a></li>
                                <?php } ?>

                                <?php if($pm_s_cat == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'landtype'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>building/landtype.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Sub Category'; ?></a></li>
                                <?php } ?>
                                
                                <?php if($pm_ps == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'parkingslot'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/parkingslot.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Parking Slot'; ?></a></li>
                                <?php } ?>

                                <?php if($pm_am == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'asset_setting'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/asset_setting.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Asset Management'; ?></a></li>
                                <?php } ?>

                                <?php if($ups == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'unit_profiles'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>unit/unit_profiles.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Unit Profiles'; ?></a></li>
                                <?php } ?>

                                <?php if($bps == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'biller_profiles'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>unit/biller_profiles.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Biller Profiles'; ?></a></li>
                                <?php } ?>

                                <?php if($udir == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'unit_directions'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/unit_directions.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Unit Directions'; ?></a></li>
                                <?php } ?>

                                <?php if($utpe == 1) { ?>
                                    <li class="<?php if($page_name != '' && $page_name == 'unit_types'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/unit_types.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Unit Types'; ?></a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <?php } ?>


                        <?php if($cx == 1 || $sd == 1 || $sds == 1 || $sdsa == 1 || $ut == 1) { ?>
                            <li class="treeview <?php if($page_name != '' && $page_name == 'addbuildinglist' || $page_name == 'addbuilding' || $page_name == 'managefloorlist' || $page_name == 'unitlist' || $page_name == 'floorlist' || $page_name == 'addfloor'){echo 'active';}?>"> 
                                <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Complex';?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                                
                                <ul class="treeview-menu">
                                    <?php if($cx == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'addbuildinglist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>building/addbuildinglist.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_building_list']; ?></a></li>
                                    <?php } ?>
                        
                                    <?php if($sd == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'managefloorlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>building/managefloorlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Sub Division'; ?></a></li>
                                    <?php } ?>

                                    <?php if($sds == 1 || $sdsa == 1) { ?>
                                        <li class="treeview <?php if($page_name != '' && $page_name == 'addfloor' || $page_name == 'floorlist'){echo 'active';}?>"> <a href="#"> <i class="fa fa-drupal"></i> <span>Sub Division Settings</span> <i class="fa fa-angle-left pull-right"></i> </a>
                                            <ul class="treeview-menu">
                                                <?php if($sds == 1) { ?>
                                                    <li class="<?php if($page_name != '' && $page_name == 'floorlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>floor/floorlist.php"><i class="fa fa-arrow-circle-right"></i>List</a></li>
                                                <?php } ?>
                                                
                                                <?php if($sdsa == 1) { ?>
                                                    <li class="<?php if($page_name != '' && $page_name == 'addfloor'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>floor/addfloor.php"><i class="fa fa-arrow-circle-right"></i>Add</a></li>
                                                <?php } ?>
                                            </ul>
                                        </li>
                                    <?php } ?>

                                    <?php if($ut == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'unitlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>unit/unitlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Unit'; ?></a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>
            <!---property management ends ---->

            <?php  
                $ld = 0;
                $ctx = 0;
                $inv_lst = 0;
                $rec_lst = 0;
                $ctx_tep = 0;
                $eto = 0;

                $ld_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ld_accs_row = mysql_fetch_array($ld_accs_qry)){
                        // print_r($ld_accs_row);die();
                        if($ld_accs_row['list'] == 1) {  
                            $ld = 1;    
                        }
                    }
                } else {
                    $ld = 1;
                }

                $inv_lst_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($inv_lst_accs_row = mysql_fetch_array($inv_lst_accs_qry)){
                        // print_r($inv_lst_accs_row);die();
                        if($inv_lst_accs_row['list'] == 1) {  
                            $inv_lst = 1;    
                        }
                    }
                } else {
                    $inv_lst = 1;
                }

                $v_inv_lst = 0;
                $v_inv_lst_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($v_inv_lst_accs_row = mysql_fetch_array($v_inv_lst_accs_qry)){
                        // print_r($v_inv_lst_accs_row);die();
                        if($v_inv_lst_accs_row['list'] == 1) {  
                            $v_inv_lst = 1;    
                        }
                    }
                } else {
                    $v_inv_lst = 1;
                }

                $rec_lst_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Receipt'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($rec_lst_accs_row = mysql_fetch_array($rec_lst_accs_qry)){
                        // print_r($rec_lst_accs_row);die();
                        if($rec_lst_accs_row['list'] == 1) {  
                            $rec_lst = 1;    
                        }
                    }
                } else {
                    $rec_lst = 1;
                }

                $adj_rp = 0;
                $adj_rp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Adjustment Receipt'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($adj_rp_accs_row = mysql_fetch_array($adj_rp_accs_qry)){
                        // print_r($adj_rp_accs_row);die();
                        if($adj_rp_accs_row['list'] == 1) {  
                            $adj_rp = 1;    
                        }
                    }
                } else {
                    $adj_rp = 1;
                }

                $finance_adj_crud = 0;
                $finance_adj_crud_qry = mysql_query("SELECT p.list FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int) $_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History' LIMIT 1", $link);
                if ($_SESSION['login_type'] != 5) {
                    if ($finance_adj_crud_row = mysql_fetch_array($finance_adj_crud_qry)) {
                        $finance_adj_crud = $finance_adj_crud_row['list'] == 1 ? 1 : 0;
                    }
                } else {
                    $finance_adj_crud = 1;
                }

                $dep_his_lst = 0;
                $dep_his_lst_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit History'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($dep_his_lst_accs_row = mysql_fetch_array($dep_his_lst_accs_qry)){
                        // print_r($dep_his_lst_accs_row);die();
                        if($dep_his_lst_accs_row['list'] == 1) {  
                            $dep_his_lst = 1;    
                        }
                    }
                } else {
                    $dep_his_lst = 1;
                }

                $dip_rec_lst = 0;
                $dip_rec_lst_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Discperancy  Records'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($dip_rec_lst_accs_row = mysql_fetch_array($dip_rec_lst_accs_qry)){
                        // print_r($dip_rec_lst_accs_row);die();
                        if($dip_rec_lst_accs_row['list'] == 1) {  
                            $dip_rec_lst = 1;    
                        }
                    }
                } else {
                    $dip_rec_lst = 1;
                }

                $ctx_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ctx_accs_row = mysql_fetch_array($ctx_accs_qry)){
                        // print_r($ctx_accs_row);die();
                        if($ctx_accs_row['list'] == 1) {  
                            $ctx = 1;    
                        }
                    }
                } else {
                    $ctx = 1;
                }

                $ctx_tep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Templates'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ctx_tep_accs_row = mysql_fetch_array($ctx_tep_accs_qry)){
                        // print_r($ctx_tep_accs_row);die();
                        if($ctx_tep_accs_row['list'] == 1) {  
                            $ctx_tep = 1;    
                        }
                    }
                } else {
                    $ctx_tep = 1;
                }

                $eto_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Target Overview'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($eto_accs_row = mysql_fetch_array($eto_accs_qry)){
                        // print_r($eto_accs_row);die();
                        if($eto_accs_row['list'] == 1) {  
                            $eto = 1;    
                        }
                    }
                } else {
                    $eto = 1;
                }

                $lds = 0;
                $ldss = 0;
                $ldt = 0;
                $uty = 0;

                $lds_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lds_accs_row = mysql_fetch_array($lds_accs_qry)){
                        // print_r($lds_accs_row);die();
                        if($lds_accs_row['list'] == 1) {  
                            $lds = 1;    
                        }
                    }
                } else {
                    $lds = 1;
                }

                $ldss_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Status'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ldss_accs_row = mysql_fetch_array($ldss_accs_qry)){
                        // print_r($ldss_accs_row);die();
                        if($ldss_accs_row['list'] == 1) {  
                            $ldss = 1;    
                        }
                    }
                } else {
                    $ldss = 1;
                }

                $ldt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Type'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ldt_accs_row = mysql_fetch_array($ldt_accs_qry)){
                        // print_r($ldt_accs_row);die();
                        if($ldt_accs_row['list'] == 1) {  
                            $ldt = 1;    
                        }
                    }
                } else {
                    $ldt = 1;
                }

                $uty_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Utility'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($uty_accs_row = mysql_fetch_array($uty_accs_qry)){
                        // print_r($uty_accs_row);die();
                        if($uty_accs_row['list'] == 1) {  
                            $uty = 1;    
                        }
                    }
                } else {
                    $uty = 1;
                }

                $lsgt = 0;
                $lsut = 0;
                $lot = 0;
                $lrqt = 0;
                $lcpt = 0;
                $llot = 0;

                $lsgt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Stage Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lsgt_accs_row = mysql_fetch_array($lsgt_accs_qry)){
                        // print_r($lsgt_accs_row);die();
                        if($lsgt_accs_row['list'] == 1) {  
                            $lsgt = 1;    
                        }
                    }
                } else {
                    $lsgt = 1;
                }

                $lsut_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Sub Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lsut_accs_row = mysql_fetch_array($lsut_accs_qry)){
                        // print_r($lsut_accs_row);die();
                        if($lsut_accs_row['list'] == 1) {  
                            $lsut = 1;    
                        }
                    }
                } else {
                    $lsut = 1;
                }

                $lot_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Objection Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lot_accs_row = mysql_fetch_array($lot_accs_qry)){
                        // print_r($lot_accs_row);die();
                        if($lot_accs_row['list'] == 1) {  
                            $lot = 1;    
                        }
                    }
                } else {
                    $lot = 1;
                }

                $lrqt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Requirement Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lrqt_accs_row = mysql_fetch_array($lrqt_accs_qry)){
                        // print_r($lrqt_accs_row);die();
                        if($lrqt_accs_row['list'] == 1) {  
                            $lrqt = 1;    
                        }
                    }
                } else {
                    $lrqt = 1;
                }

                $lcpt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Customer Purpose Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($lcpt_accs_row = mysql_fetch_array($lcpt_accs_qry)){
                        // print_r($lcpt_accs_row);die();
                        if($lcpt_accs_row['list'] == 1) {  
                            $lcpt = 1;    
                        }
                    }
                } else {
                    $lcpt = 1;
                }

                $llot_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Location Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($llot_accs_row = mysql_fetch_array($llot_accs_qry)){
                        // print_r($llot_accs_row);die();
                        if($llot_accs_row['list'] == 1) {  
                            $llot = 1;    
                        }
                    }
                } else {
                    $llot = 1;
                }
            ?>

            <!---CRM management starts ---->
            <?php if($lsgt == 1 || $lsut == 1 || $lot == 1 || $lrqt == 1 || $lcpt == 1 || $llot == 1 || $lds == 1 || $ldss == 1 || $ldt == 1 || $uty == 1 || $ld == 1 || $ctx == 1 || $inv_lst == 1  || $v_inv_lst == 1  || $rec_lst == 1 || $ctx_tep == 1 || $eto == 1 || $adj_rp == 1 || $dep_his_lst == 1 || $dip_rec_lst == 1 || $finance_adj_crud == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name == 'Bookings' || $page_name == 'booking_list' || $page_name == 'employee_target' || $page_name == 'booking_list_final'|| $page_name == 'lead_type_setup'|| $page_name == 'leadstatus'|| $page_name == 'leadsource' || $page_name == 'contract_temp_list' || $page_name == 'contract_list' || $page_name == 'all_invoice' || $page_name == 'void_invoice' || $page_name == 'all_receipt' || $page_name == 'receipt_adjustment' ||  $page_name == 'utility' || $page_name == 'leadhistory_customerpurpose_types' || $page_name == 'leadhistory_location_types' || $page_name == 'leadhistory_main_stage' || $page_name == 'leadhistory_objection_types' || $page_name == 'leadhistory_rquirement_types' || $page_name == 'leadhistory_sub_stage' || $page_name=='checklist' || $page_name=='add_checklist' || $page_name=='deposit_history' || $page_name=='discperancy_records' || $page_name == 'finance_revenue_report' || $page_name == 'finance_revenue_adjustments'){echo 'active';}?>"> <a href="#"> <i class="fa fa-male"></i> <span><?php echo 'CRM'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                    <ul class="treeview-menu">    
                        <?php if($ld == 1) { ?>
                            <li class="<?php if($page_name == 'checklist' || $page_name=='add_checklist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/checklist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Leads/Enquiries'; ?></a></li>
                        <?php } ?> 

                        <?php if($ld == 1) { ?>
                            <li class="<?php if($page_name == 'checklist' || $page_name=='add_checklist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/checklist.php?srh_show_type=Deal"><i class="fa fa-arrow-circle-right"></i><?php echo 'Deals'; ?></a></li>
                        <?php } ?>                      
                       
                       
                          <?php if($ld == 1) { ?>
                            <li class="<?php if($page_name == 'checklist' || $page_name=='add_checklist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/checklist.php?srh_history_type=&srh_status=&srh_show_type=Deal&srh_guest=&srh_cont_no=&srh_complex=&srh_floor=&srh_unit=&con_sts=Terminated"><i class="fa fa-arrow-circle-right"></i><?php echo 'Cancelled Deals'; ?></a></li>
                        <?php } ?> 
                    
                    
                        <?php if($ctx == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'booking_list_final'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/booking_list_final.php?his_type=rental"><i class="fa fa-arrow-circle-right"></i><?php echo 'Rental Contracts'; ?></a></li>
                        <?php } ?>

                        <?php if($ctx == 1) { ?>
                            <!--<li class="<?php if($page_name != '' && $page_name == 'booking_list_final'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/booking_list_final.php?his_type=deal"><i class="fa fa-arrow-circle-right"></i><?php echo 'Sale Contracts'; ?></a></li>-->
                        <?php } ?>   

                        <?php if($ctx == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'booking_list_final'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>booking/booking_list_final.php?con_sts=Closed"><i class="fa fa-arrow-circle-right"></i><?php echo 'Close Contracts'; ?></a></li>
                        <?php } ?>                      
                        
                        <?php if($inv_lst == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'all_invoice'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/all_invoice.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Invoices'; ?></a></li>
                        <?php } ?>

                        <?php if($v_inv_lst == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'void_invoice'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/void_invoice.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Void Invoices'; ?></a></li>
                        <?php } ?>

                        <?php if($rec_lst == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'all_receipt'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/all_receipt.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Receipts'; ?></a></li>
                        <?php } ?>

                <?php if($adj_rp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'receipt_adjustment'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/receipt_adjustment.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Adjustment Receipts'; ?></a></li>
                        <?php } ?>

                        <?php if($finance_adj_crud == 1) { ?>
                            <li class="<?php if($page_name === 'finance_revenue_adjustments'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/finance_revenue_adjustments.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Finance Revenue Adjustments'; ?></a></li>
                        <?php } ?>

                        <?php if($dep_his_lst == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'deposit_history'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/deposit_history.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Deposit History'; ?></a></li>
                        <?php } ?>

                        <?php if($dip_rec_lst == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'discperancy_records'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>invoice/discperancy_records.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Discrepancy  Records'; ?></a></li>
                        <?php } ?>

                        <?php if($ctx_tep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'contract_temp_list'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>contract_template/contract_temp_list.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Contract Templates'; ?></a></li>
                        <?php } ?>                      
                        
                        <?php if($eto == 1) { ?>
                            <!--<li class="<?php if($page_name != '' && $page_name == 'employee_target'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>employee/employee_target.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Employee Target Overview'; ?></a></li>-->
                        <?php } ?>                      
                        
                        <?php if($lds == 1 || $ldss == 1 || $ldt == 1 || $uty == 1) { ?>
                            <li class="treeview <?php if($page_name == 'leadsource' || $page_name == 'leadstatus' || $page_name == 'lead_type_setup' || $page_name == 'utility'){echo 'active';}?>"> <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Setting';?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                                <ul class="treeview-menu">
                                    <?php if($lds == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadsource'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/leadsource.php"><i class="fa fa-arrow-circle-right"></i><?php echo "Lead Source"; ?></a></li>
                                    <?php } ?>                   
                                    
                                    <?php if($ldss == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadstatus'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/leadstatus.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Lead Status'; ?></a></li>
                                    <?php } ?>                   

                                    <?php if($ldt == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'lead_type_setup'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/lead_type_setup.php"><i class="fa fa-arrow-circle-right"></i>Lead Type </a></li>
                                    <?php } ?>                   

                                    <?php if($uty == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'utility'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/utility.php"><i class="fa fa-arrow-circle-right"></i> Utility </a></li>
                                    <?php } ?>                   
                                </ul>
                            </li>   
                        <?php } ?>                   

                        <?php if($lsgt == 1 || $lsut == 1 || $lot == 1 || $lrqt == 1 || $lcpt == 1 || $llot == 1) { ?>
                            <li class="treeview <?php if($page_name == 'leadhistory_customerpurpose_types' || $page_name == 'leadhistory_location_types' || $page_name == 'leadhistory_main_stage' || $page_name == 'leadhistory_objection_types' || $page_name == 'leadhistory_rquirement_types' || $page_name == 'leadhistory_sub_stage'){echo 'active';}?>"> <a href="#"> <i class="fa fa-building"></i> <span>Lead History settings</span> <i class="fa fa-angle-left pull-right"></i> </a>
                                <ul class="treeview-menu">
                                    <?php if($lsgt == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_main_stage'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_main_stage.php"><i class="fa fa-arrow-circle-right"></i><?php echo "Stage Types"; ?></a></li>
                                    <?php } ?>
                                    
                                    <?php if($lsut == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_sub_stage'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_sub_stage.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Sub Types'; ?></a></li>
                                    <?php } ?>

                                    <?php if($lot == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_objection_types'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_objection_types.php"><i class="fa fa-arrow-circle-right"></i>Objection Types </a></li>
                                    <?php } ?>

                                    <?php if($lrqt == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_rquirement_types'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_rquirement_types.php"><i class="fa fa-arrow-circle-right"></i> Requirement Types </a></li>
                                    <?php } ?>

                                    <?php if($lcpt == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_customerpurpose_types'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_customerpurpose_types.php"><i class="fa fa-arrow-circle-right"></i> Customer Purpose Types </a></li>
                                    <?php } ?>

                                    <?php if($llot == 1) { ?>
                                        <li class="<?php if($page_name != '' && $page_name == 'leadhistory_location_types'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_location_types.php"><i class="fa fa-arrow-circle-right"></i> Location Types </a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>
            <!---CRM ends ---->

            <?php  
                $cx_pay = 0;
                $pay_tpe = 0;
                $vus = 0;

                $cx_pay_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($cx_pay_accs_row = mysql_fetch_array($cx_pay_accs_qry)){
                        // print_r($cx_pay_accs_row);die();
                        if($cx_pay_accs_row['list'] == 1) {  
                            $cx_pay = 1;    
                        }
                    }
                } else {
                    $cx_pay = 1;
                }

                $vus_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Variable Utility Service'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($vus_accs_row = mysql_fetch_array($vus_accs_qry)){
                        // print_r($vus_accs_row);die();
                        if($vus_accs_row['list'] == 1) {  
                            $vus = 1;    
                        }
                    }
                } else {
                    $vus = 1;
                }

                $pay_tpe_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Types'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($pay_tpe_accs_row = mysql_fetch_array($pay_tpe_accs_qry)){
                        // print_r($pay_tpe_accs_row);die();
                        if($pay_tpe_accs_row['list'] == 1) {  
                            $pay_tpe = 1;    
                        }
                    }
                } else {
                    $pay_tpe = 1;
                }

                $pay_mod = 0;
                $pay_mod_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Modes'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($pay_mod_accs_row = mysql_fetch_array($pay_mod_accs_qry)){
                        // print_r($pay_mod_accs_row);die();
                        if($pay_mod_accs_row['list'] == 1) {  
                            $pay_mod = 1;    
                        }
                    }
                } else {
                    $pay_mod = 1;
                }

                $tax_s = 0;
                  $tax_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tax Settings'",$link);
                    if($_SESSION['login_type'] != 5) {
                        if($tax_accs_row = mysql_fetch_array($tax_qry)){
                            // print_r($tax_accs_row);die();
                            if($tax_accs_row['list'] == 1) {  
                                $tax_s = 1;    
                            }
                        }
                    } else {
                        $tax_s = 1;
                    }
            ?>

            <!---Account Module Starts ---->
            <?php if($cx_pay == 1 || $vus == 1 || $pay_tpe == 1 || $tax_s == 1 || $pay_mod == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name=='bill_list' || $page_name=='bill_payment_list' || $page_name=='maintanance_bill_list' || $page_name=='ownerfee_bill_list' || $page_name=='ownerfeebillgeneration' || $page_name=='deposit_payment' ||  $page_name=='contract_payment_list' || $page_name=='paymenttypes' || $page_name=='tax_setting' || $page_name=='payment_modes'){ echo 'active'; } ?>"> 
                    <a href="#"> <i class="fa fa fa-money"></i> <span><?php echo 'Accounts Module'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                    <ul class="treeview-menu">
                        <?php if($cx_pay == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='contract_payment_list'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>contractpayments/contract_payment_list.php"> <i class="fa fa-money"></i> <span><?php echo "Contract Payments"; ?></span>  </a>
                            </li>
                        <?php } ?>

                        <?php if($vus == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='variable_utility_payment'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>contractpayments/variable_utility_payment.php"> <i class="fa fa-money"></i> <span><?php echo "Variable Utility Service"; ?></span>  </a>
                            </li>
                        <?php } ?>

                        <?php if($pay_tpe == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='paymenttypes'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>contractpayments/paymenttypes.php"> <i class="fa fa-money"></i> <span><?php echo "Payment types"; ?></span>  </a>
                            </li>
                        <?php } ?>

                        <?php if($pay_mod == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='payment_modes'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>contractpayments/payment_modes.php"> <i class="fa fa-money"></i> <span><?php echo "Payment Modes"; ?></span>  </a>
                            </li>
                        <?php } ?>

                        <?php if($tax_s == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='tax_setting'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>setting/tax_setting.php"> <i class="fa fa-user"></i> <span>Tax Settings</span>  </a>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>
            <!---Account Module ends ---->

            <?php  
              $blr = 0;
              $biller_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Biller'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($biller_accs_row = mysql_fetch_array($biller_qry)){
                        // print_r($biller_accs_row);die();
                        if($biller_accs_row['list'] == 1) {  
                            $blr = 1;    
                        }
                    }
                } else {
                    $blr = 1;
                }
            ?>

            <!---Biller Module Starts ---->
            <?php if($blr == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name=='biller'){ echo 'active'; } ?>"> 
                    <a href="#"> <i class="fa fa fa-money"></i> <span><?php echo 'Biller Module'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                    <ul class="treeview-menu">
                        <?php if($blr == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name=='biller'){echo 'active';}?>"> 
                                <a href="<?php echo WEB_URL; ?>setting/biller.php"> <i class="fa fa-user"></i> <span>Biller</span>  </a>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>
            <!---Biller Module ends ---->

            <?php  
                $role = 0;
                $mods = 0;
                $prvs = 0;
                $pro_prvz = 0;

                $role_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Roles'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($role_accs_row = mysql_fetch_array($role_accs_qry)){
                        // print_r($role_accs_row);die();
                        if($role_accs_row['list'] == 1) {  
                            $role = 1;    
                        }
                    }
                } else {
                    $role = 1;
                }

                $mods_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Modules'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($mods_accs_row = mysql_fetch_array($mods_accs_qry)){
                        // print_r($mods_accs_row);die();
                        if($mods_accs_row['list'] == 1) {  
                            $mods = 1;    
                        }
                    }
                } else {
                    $mods = 1;
                }

                $prvs_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Privileges'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($prvs_accs_row = mysql_fetch_array($prvs_accs_qry)){
                        // print_r($prvs_accs_row);die();
                        if($prvs_accs_row['list'] == 1) {  
                            $prvs = 1;    
                        }
                    }
                } else {
                    $prvs = 1;
                }

                $pro_prvz_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Property Privileges'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($pro_prvz_accs_row = mysql_fetch_array($pro_prvz_accs_qry)){
                        // print_r($pro_prvz_accs_row);die();
                        if($pro_prvz_accs_row['list'] == 1) {  
                            $pro_prvz = 1;    
                        }
                    }
                } else {
                    $pro_prvz = 1;
                }
            ?>

            <!---User Access Starts ---->
            <?php if($role == 1 || $mods == 1 || $prvs == 1 || $pro_prvz == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name == 'roles' || $page_name == 'modules' || $page_name == 'privileges' || $page_name == 'add_edit_privileges' || $page_name == 'property_privileges' || $page_name == 'add_edit_property_privileges'){echo 'active';}?>"> 
                    <a href="#"> <i class="fa fa-cog"></i> <span><?php echo 'User Access Settings'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>        

                    <ul class="treeview-menu">
                        <?php if($role == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'roles'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/roles.php"><i class="fa fa-arrow-circle-right"></i>Roles</a></li>
                        <?php  } ?>
                        
                        <?php if($mods == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'modules'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/modules.php"><i class="fa fa-arrow-circle-right"></i>Modules</a></li>
                        <?php  } ?>

                        <?php if($prvs == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'privileges' || $page_name == 'add_edit_privileges'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/privileges.php"><i class="fa fa-arrow-circle-right"></i>Privileges</a></li>
                        <?php  } ?>

                        <?php if($pro_prvz == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'property_privileges' || $page_name == 'add_edit_property_privileges'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/property_privileges.php"><i class="fa fa-arrow-circle-right"></i>Property Privileges</a></li>
                        <?php  } ?>
                    </ul>            
                </li>
            <?php } ?>
            <!---User Access ends ---->

            <?php  
                $dev_m = 0; 
                $emp_ml = 0; 
                $emp_ma = 0; 
                $own_ml = 0; 
                $own_ma = 0; 
                $ren_ml = 0; 
                $ren_ma = 0; 
                $stf_ma = 0; 

                $dev_m_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($dev_m_accs_row = mysql_fetch_array($dev_m_accs_qry)){
                        // print_r($dev_m_accs_row);die();
                        if($dev_m_accs_row['list'] == 1) {  
                            $dev_m = 1;    
                        }
                    }
                } else {
                    $dev_m = 1;
                }

                $emp_ml_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($emp_ml_accs_row = mysql_fetch_array($emp_ml_accs_qry)){
                        // print_r($emp_ml_accs_row);die();
                        if($emp_ml_accs_row['list'] == 1) {  
                            $emp_ml = 1;    
                        }
                    }
                } else {
                    $emp_ml = 1;
                }

                $emp_ma_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($emp_ma_accs_row = mysql_fetch_array($emp_ma_accs_qry)){
                        // print_r($emp_ma_accs_row);die();
                        if($emp_ma_accs_row['add'] == 1) {  
                            $emp_ma = 1;    
                        }
                    }
                } else {
                    $emp_ma = 1;
                }                

                $own_ml_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Owner Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($own_ml_accs_row = mysql_fetch_array($own_ml_accs_qry)){
                        // print_r($own_ml_accs_row);die();
                        if($own_ml_accs_row['list'] == 1) {  
                            $own_ml = 1;    
                        }
                    }
                } else {
                    $own_ml = 1;
                }

                $own_ma_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Owner Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($own_ma_accs_row = mysql_fetch_array($own_ma_accs_qry)){
                        // print_r($own_ma_accs_row);die();
                        if($own_ma_accs_row['add'] == 1) {  
                            $own_ma = 1;    
                        }
                    }
                } else {
                    $own_ma = 1;
                }

                $ren_ml_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ren_ml_accs_row = mysql_fetch_array($ren_ml_accs_qry)){
                        // print_r($ren_ml_accs_row);die();
                        if($ren_ml_accs_row['list'] == 1) {  
                            $ren_ml = 1;    
                        }
                    }
                } else {
                    $ren_ml = 1;
                }

                $ren_ma_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ren_ma_accs_row = mysql_fetch_array($ren_ma_accs_qry)){
                        // print_r($ren_ma_accs_row);die();
                        if($ren_ma_accs_row['add'] == 1) {  
                            $ren_ma = 1;    
                        }
                    }
                } else {
                    $ren_ma = 1;
                }

                $stf_ma_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($stf_ma_accs_row = mysql_fetch_array($stf_ma_accs_qry)){
                        if($stf_ma_accs_row['list'] == 1) {  
                            $stf_ma = 1;    
                        }
                    }
                } else {
                    $stf_ma = 1;
                }
            ?>

            <!---User Account management Starts ---->
            <?php if($dev_m == 1 || $emp_ml == 1 || $emp_ma == 1 || $own_ml == 1 || $own_ma == 1 || $ren_ml == 1 || $ren_ma == 1 || $stf_ma == 1) { ?>  
               <li class="treeview <?php if($page_name != '' && $page_name == 'admin' || $page_name == 'employeelist' || $page_name == 'addemployee' || $page_name == 'addowner' || $page_name == 'ownerlist' || $page_name == 'addrent' || $page_name == 'rentlist' || $page_name == 'users' || $page_name == 'staff_users'){echo 'active';}?>"> 
                    <a href="#"> <i class="fa fa-drupal"></i> <span><?php echo 'User Account Management'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>                

                    <ul class="treeview-menu">
                        <?php if($dev_m == 1){?>
                            <li class="<?php if($page_name != '' && $page_name == 'admin'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/admin.php"><i class="fa fa-arrow-circle-right"></i>Developer</a></li>
                        <?php  } ?>

                        <?php if($emp_ml == 1 || $emp_ma == 1){?>
                            <li class="treeview <?php if($page_name != '' && $page_name == 'addemployee' || $page_name == 'employeelist'){echo 'active';}?>"> <a href="#"> <i class="fa fa-user"></i> <span><?php echo 'Employee'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                                <ul class="treeview-menu">
                                    <?php if($emp_ml == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'employeelist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>employee/employeelist.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_employee_list']; ?></a></li>
                                    <?php  } ?>
                                    
                                    <?php if($emp_ma == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'addemployee'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>employee/addemployee.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_add_employee']; ?></a></li>
                                    <?php  } ?>
                                </ul>
                            </li>
                        <?php  } ?>

                        <?php if($own_ml == 1 || $own_ma == 1){?>
                            <li class="treeview <?php if($page_name != '' && $page_name == 'addowner' || $page_name == 'ownerlist'){echo 'active';}?>"> 
                                <a href="#"> <i class="fa fa-user"></i> <span><?php echo 'Owner'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                                <ul class="treeview-menu">
                                    <?php if($own_ml == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'ownerlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>owner/ownerlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Owner List'; ?></a></li>
                                    <?php  } ?>
                                    
                                    <?php if($own_ma == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'addowner'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>owner/addowner.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Add Owner'; ?></a></li>
                                    <?php  } ?>
                                </ul>
                            </li>
                        <?php  } ?>

                        <?php if($ren_ml == 1 || $ren_ma == 1){?>
                            <li class="treeview <?php if($page_name != '' && $page_name == 'addrent' || $page_name == 'rentlist'){echo 'active';}?>"> 
                                <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Renter'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                                
                                <ul class="treeview-menu">
                                    <?php if($ren_ml == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'rentlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>rent/rentlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_renter_list']; ?></a></li>
                                    <?php  } ?>

                                    <?php if($ren_ma == 1){?>
                                        <li class="<?php if($page_name != '' && $page_name == 'addrent'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>rent/addrent.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_add_renter']; ?></a></li>
                                    <?php  } ?>
                                </ul>
                            </li>
                        <?php  } ?>

                        <?php if($stf_ma == 1){?>
                            <li class="<?php if($page_name != '' && $page_name == 'staff_users'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/staff_users.php"><i class="fa fa-arrow-circle-right"></i>Staff Users</a></li>
                        <?php  } ?>
                    </ul>            
                </li>
            <?php } ?>
            <!---User Account management ends ---->

            <?php  
                $vstl = 0;
                $vsta = 0;

                $vstl_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($vstl_accs_row = mysql_fetch_array($vstl_accs_qry)){
                        // print_r($vstl_accs_row);die();
                        if($vstl_accs_row['list'] == 1) {  
                            $vstl = 1;    
                        }

                        if($vstl_accs_row['add'] == 1) {  
                            $vsta = 1;    
                        }
                    }
                } else {
                    $vstl = 1;
                    $vsta = 1;
                }
            ?>

            <!---visitor amanagement starts ---->
            <?php if($vstl == 1 || $vsta == 1) { ?>
                <!--<li class="treeview <?php if($page_name != '' && $page_name == 'addvisitor' || $page_name == 'visitorlist'){echo 'active';}?>"> -->
                <!--    <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Visitors Management';?></span> <i class="fa fa-angle-left pull-right"></i> </a>-->

                <!--    <ul class="treeview-menu">-->
                <!--        <?php if($vstl == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'visitorlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>visitor/visitorlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_visitor_list'];?></a></li>-->
                <!--        <?php } ?>-->
                        
                <!--        <?php if($vsta == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'addvisitor'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>visitor/addvisitor.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_add_visitor'];?></a></li>-->
                <!--        <?php } ?>-->
                <!--      </ul>-->
                <!--</li>-->
            <?php } ?>
            <!---visitor amanagement ends ---->

            <?php  
                $mem_ml = 0;
                $mem_ma = 0;

                $mem_ml_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Member Management'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($mem_ml_accs_row = mysql_fetch_array($mem_ml_accs_qry)){
                        // print_r($mem_ml_accs_row);die();
                        if($mem_ml_accs_row['list'] == 1) {  
                            $mem_ml = 1;    
                        }

                        if($mem_ml_accs_row['add'] == 1) {  
                            $mem_ma = 1;    
                        }
                    }
                } else {
                    $mem_ml = 1;
                    $mem_ma = 1;
                }
            ?>

            <!---member management or management committy starts ---->
            <?php if($mem_ml == 1 || $mem_ma == 1) { ?>
                <!--<li class="treeview <?php if($page_name != '' && $page_name == 'add_m_committee' || $page_name == 'm_committee_list'){echo 'active';}?>"> -->
                <!--    <a href="#"> <i class="fa fa-user"></i> <span><?php echo $_data['menu_management_committee']; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>-->

                <!--    <ul class="treeview-menu">-->
                <!--        <?php if($mem_ml == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'm_committee_list'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>management/m_committee_list.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_member_list']; ?></a></li>-->
                <!--        <?php } ?>-->
                        
                <!--        <?php if($mem_ma == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'add_m_committee'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>management/add_m_committee.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_add_member']; ?></a></li>-->
                <!--        <?php } ?>-->
                <!--    </ul>-->
                <!--</li>-->
            <?php } ?>
            <!---member management or management committy ends ---->

            <?php  
                $compt_l = 0;
                $compt_a = 0;

                $compt_l_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($compt_l_accs_row = mysql_fetch_array($compt_l_accs_qry)){
                        // print_r($compt_l_accs_row);die();
                        if($compt_l_accs_row['list'] == 1) {  
                            $compt_l = 1;    
                        }

                        if($compt_l_accs_row['add'] == 1) {  
                            $compt_a = 1;    
                        }
                    }
                } else {
                    $compt_l = 1;
                    $compt_a = 1;
                }
            ?>

            <!---complain management starts ---->
            <?php if($compt_l == 1 || $compt_a == 1) { ?>
                <!--<li class="treeview <?php if($page_name != '' && $page_name == 'addcomplain' || $page_name == 'complainlist'){echo 'active';}?>"> -->
                <!--    <a href="#"> <i class="fa fa-warning"></i> <span><?php echo "Complaints";?></span> <i class="fa fa-angle-left pull-right"></i> </a>-->

                <!--    <ul class="treeview-menu">-->
                <!--        <?php if($compt_l == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'complainlist'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>complain/complainlist.php"><i class="fa fa-arrow-circle-right"></i><?php echo "Complaint List";?></a></li>-->
                <!--        <?php } ?>-->
                        
                <!--        <?php if($compt_a == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'addcomplain'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>complain/addcomplain.php"><i class="fa fa-arrow-circle-right"></i><?php echo "Add Complaint";?></a></li>-->
                <!--        <?php } ?>-->
                <!--    </ul>-->
                <!--</li>-->
            <?php } ?>
            <!---complain management ends ---->

            <?php  
                $agy_l = 0;
                $agy_a = 0;

                $agy_l_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($agy_l_accs_row = mysql_fetch_array($agy_l_accs_qry)){
                        // print_r($agy_l_accs_row);die();
                        if($agy_l_accs_row['list'] == 1) {  
                            $agy_l = 1;    
                        }

                        if($agy_l_accs_row['add'] == 1) {  
                            $agy_a = 1;    
                        }
                    }
                } else {
                    $agy_l = 1;
                    $agy_a = 1;
                }
            ?>

            <!---Agency management starts ---->
            <?php if($agy_l == 1 || $agy_a == 1) { ?>
                <!--<li class="treeview <?php if($page_name != '' && $page_name == 'agency' || $page_name == 'aglist'){echo 'active';}?>"> -->
                <!--    <a href="#"> <i class="fa fa-drupal"></i> <span><?php echo 'Agency'; ?></span> <i class="fa fa-angle-left pull-right"></i> </a>-->

                <!--    <ul class="treeview-menu">-->
                <!--        <?php if($agy_l == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'aglist'){echo 'active';}?>">-->
                <!--                <a href="<?php echo WEB_URL; ?>agency/aglist.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Agency List'; ?> </a>-->
                <!--            </li>-->
                <!--        <?php } ?>-->

                <!--        <?php if($agy_a == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'agency'){echo 'active';}?>">-->
                <!--                <a href="<?php echo WEB_URL; ?>agency/agency.php"><i class="fa fa-arrow-circle-right"></i><?php echo 'Add Agency'; ?> </a>-->
                <!--            </li>-->
                <!--        <?php } ?>-->
                <!--    </ul>-->
                <!--</li>-->
            <?php } ?>
            <!---Agency management ends ---->

            <?php  
                $emp_pos = 0;

                $emp_pos_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Position'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($emp_pos_accs_row = mysql_fetch_array($emp_pos_accs_qry)){
                        // print_r($emp_pos_accs_row);die();
                        if($emp_pos_accs_row['list'] == 1) {  
                            $emp_pos = 1;    
                        }
                    }
                } else {
                    $emp_pos = 1;
                }

                $cron_jb_set = 0;

                $cron_jb_set_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($cron_jb_set_accs_row = mysql_fetch_array($cron_jb_set_accs_qry)){
                        // print_r($cron_jb_set_accs_row);die();
                        if($cron_jb_set_accs_row['list'] == 1) {  
                            $cron_jb_set = 1;    
                        }
                    }
                } else {
                    $cron_jb_set = 1;
                }

                $ind_cron_jb_set = 0;

                $ind_cron_jb_set_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Cron Job Settings'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ind_cron_jb_set_accs_row = mysql_fetch_array($ind_cron_jb_set_accs_qry)){
                        // print_r($ind_cron_jb_set_accs_row);die();
                        if($ind_cron_jb_set_accs_row['list'] == 1) {  
                            $ind_cron_jb_set = 1;    
                        }
                    }
                } else {
                    $ind_cron_jb_set = 1;
                }
            ?>

            <!---Menu Settings starts ---->
            <?php if($emp_pos == 1 || $cron_jb_set == 1 || $ind_cron_jb_set == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name == 'bill_setup' || $page_name != '' && $page_name == 'utility_bill_setup' || $page_name == 'employee_salary_setup' || $page_name == 'member_type_setup' || $page_name == 'year_setup' || $page_name == 'language' || $page_name == 'cron_job_settings' || $page_name == 'individual_cron_job_settings'){echo 'active';}?>">   
                    <a href="#"> <i class="fa fa-gear"></i> <span><?php echo $_data['menu_settings'];?></span> <i class="fa fa-angle-left pull-right"></i> </a>
                    
                    <ul class="treeview-menu">
                        <?php if($emp_pos == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'member_type_setup'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/member_type_setup.php"><i class="fa fa-arrow-circle-right"></i>Employee Position</a></li>
                        <?php } ?>

                        <?php if($cron_jb_set == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'cron_job_settings'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/cron_job_settings.php"><i class="fa fa-arrow-circle-right"></i>Cron Job Settings</a></li>
                        <?php } ?>

                        <?php if($ind_cron_jb_set == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'individual_cron_job_settings'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>setting/individual_cron_job_settings.php"><i class="fa fa-arrow-circle-right"></i>Individual Cron Job Settings</a></li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>
            <!---Menu Settings ends ---->

            <?php  
                $frt = 0;
                $rrt = 0;
                $vrt = 0;
                $crt = 0;
                $usrt = 0;
                $fsrt = 0;
                $brt = 0;

                $frt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Fare Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($frt_accs_row = mysql_fetch_array($frt_accs_qry)){
                        // print_r($frt_accs_row);die();
                        if($frt_accs_row['list'] == 1) {  
                            $frt = 1;    
                        }
                    }
                } else {
                    $frt = 1;
                }

                $rrt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rented Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($rrt_accs_row = mysql_fetch_array($rrt_accs_qry)){
                        // print_r($rrt_accs_row);die();
                        if($rrt_accs_row['list'] == 1) {  
                            $rrt = 1;    
                        }
                    }
                } else {
                    $rrt = 1;
                }

                $vrt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($vrt_accs_row = mysql_fetch_array($vrt_accs_qry)){
                        // print_r($vrt_accs_row);die();
                        if($vrt_accs_row['list'] == 1) {  
                            $vrt = 1;    
                        }
                    }
                } else {
                    $vrt = 1;
                }

                $crt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($crt_accs_row = mysql_fetch_array($crt_accs_qry)){
                        // print_r($crt_accs_row);die();
                        if($crt_accs_row['list'] == 1) {  
                            $crt = 1;    
                        }
                    }
                } else {
                    $crt = 1;
                }

                $usrt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Status Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($usrt_accs_row = mysql_fetch_array($usrt_accs_qry)){
                        // print_r($usrt_accs_row);die();
                        if($usrt_accs_row['list'] == 1) {  
                            $usrt = 1;    
                        }
                    }
                } else {
                    $usrt = 1;
                }

                $fsrt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Fund Status Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($fsrt_accs_row = mysql_fetch_array($fsrt_accs_qry)){
                        // print_r($fsrt_accs_row);die();
                        if($fsrt_accs_row['list'] == 1) {  
                            $fsrt = 1;    
                        }
                    }
                } else {
                    $fsrt = 1;
                }

                $brt_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Bill Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($brt_accs_row = mysql_fetch_array($brt_accs_qry)){
                        // print_r($brt_accs_row);die();
                        if($brt_accs_row['list'] == 1) {  
                            $brt = 1;    
                        }
                    }
                } else {
                    $brt = 1;
                }

                $cerp = 0;
                $cerp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Expiry Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($cerp_accs_row = mysql_fetch_array($cerp_accs_qry)){
                        // print_r($cerp_accs_row);die();
                        if($cerp_accs_row['list'] == 1) {  
                            $cerp = 1;    
                        }
                    }
                } else {
                    $cerp = 1;
                }

                $asrp = 0;
                $asrp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Asset Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($asrp_accs_row = mysql_fetch_array($asrp_accs_qry)){
                        // print_r($asrp_accs_row);die();
                        if($asrp_accs_row['list'] == 1) {  
                            $asrp = 1;    
                        }
                    }
                } else {
                    $asrp = 1;
                }

                $unhrp = 0;
                $unhrp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit History Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($unhrp_accs_row = mysql_fetch_array($unhrp_accs_qry)){
                        // print_r($unhrp_accs_row);die();
                        if($unhrp_accs_row['list'] == 1) {  
                            $unhrp = 1;    
                        }
                    }
                } else {
                    $unhrp = 1;
                }

                $unnrp = 0;
                $unnrp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Maintenance Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($unnrp_accs_row = mysql_fetch_array($unnrp_accs_qry)){
                        // print_r($unnrp_accs_row);die();
                        if($unnrp_accs_row['list'] == 1) {  
                            $unnrp = 1;    
                        }
                    }
                } else {
                    $unnrp = 1;
                }

                $ocpr = 0;
                $ocpr_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ocpr_accs_row = mysql_fetch_array($ocpr_accs_qry)){
                        // print_r($ocpr_accs_row);die();
                        if($ocpr_accs_row['list'] == 1) {  
                            $ocpr = 1;    
                        }
                    }
                } else {
                    $ocpr = 1;
                }

                $ocpr_his = 0;
                $ocpr_his_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Occupancy Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($ocpr_his_accs_row = mysql_fetch_array($ocpr_his_accs_qry)){
                        // print_r($ocpr_his_accs_row);die();
                        if($ocpr_his_accs_row['list'] == 1) {  
                            $ocpr_his = 1;    
                        }
                    }
                } else {
                    $ocpr_his = 1;
                }

                $colrp = 0;
                $colrp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Collection Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($colrp_accs_row = mysql_fetch_array($colrp_accs_qry)){
                        // print_r($colrp_accs_row);die();
                        if($colrp_accs_row['list'] == 1) {  
                            $colrp = 1;    
                        }
                    }
                } else {
                    $colrp = 1;
                }

                $duerp = 0;
                $duerp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Over Due Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($duerp_accs_row = mysql_fetch_array($duerp_accs_qry)){
                        // print_r($duerp_accs_row);die();
                        if($duerp_accs_row['list'] == 1) {  
                            $duerp = 1;    
                        }
                    }
                } else {
                    $duerp = 1;
                }

                $renurp = 0;
                $renurp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($renurp_accs_row = mysql_fetch_array($renurp_accs_qry)){
                        // print_r($renurp_accs_row);die();
                        if($renurp_accs_row['list'] == 1) {  
                            $renurp = 1;    
                        }
                    }
                } else {
                    $renurp = 1;
                }

                $m_renurp = 0;
                $m_renurp_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Monthly Revenue Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($m_renurp_accs_row = mysql_fetch_array($m_renurp_accs_qry)){
                        // print_r($m_renurp_accs_row);die();
                        if($m_renurp_accs_row['list'] == 1) {  
                            $m_renurp = 1;    
                        }
                    }
                } else {
                    $m_renurp = 1;
                }

                $inv_sum_rep = 0;
                $inv_sum_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice Summary Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($inv_sum_rep_accs_row = mysql_fetch_array($inv_sum_rep_accs_qry)){
                        // print_r($inv_sum_rep_accs_row);die();
                        if($inv_sum_rep_accs_row['list'] == 1) {  
                            $inv_sum_rep = 1;    
                        }
                    }
                } else {
                    $inv_sum_rep = 1;
                }

                $dep_sum_rep = 0;
                $dep_sum_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit Summary Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($dep_sum_rep_accs_row = mysql_fetch_array($dep_sum_rep_accs_qry)){
                        // print_r($dep_sum_rep_accs_row);die();
                        if($dep_sum_rep_accs_row['list'] == 1) {  
                            $dep_sum_rep = 1;    
                        }
                    }
                } else {
                    $dep_sum_rep = 1;
                }

                $emptar_rep = 0;
                $emptar_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Target Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($emptar_rep_accs_row = mysql_fetch_array($emptar_rep_accs_qry)){
                        // print_r($emptar_rep_accs_row);die();
                        if($emptar_rep_accs_row['list'] == 1) {  
                            $emptar_rep = 1;    
                        }
                    }
                } else {
                    $emptar_rep = 1;
                }

                $fin_rep = 0;
                $fin_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Financial Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($fin_rep_accs_row = mysql_fetch_array($fin_rep_accs_qry)){
                        // print_r($fin_rep_accs_row);die();
                        if($fin_rep_accs_row['list'] == 1) {  
                            $fin_rep = 1;    
                        }
                    }
                } else {
                    $fin_rep = 1;
                }

                $acs_rep = 0;
                $acs_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Access Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($acs_rep_accs_row = mysql_fetch_array($acs_rep_accs_qry)){
                        // print_r($acs_rep_accs_row);die();
                        if($acs_rep_accs_row['list'] == 1) {  
                            $acs_rep = 1;    
                        }
                    }
                } else {
                    $acs_rep = 1;
                }

                $notf_rep = 0;
                $notf_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Notification Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($notf_rep_accs_row = mysql_fetch_array($notf_rep_accs_qry)){
                        // print_r($notf_rep_accs_row);die();
                        if($notf_rep_accs_row['list'] == 1) {  
                            $notf_rep = 1;    
                        }
                    }
                } else {
                    $notf_rep = 1;
                }

                $agy_com_rep = 0;
                $agy_com_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Agency Commission Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($agy_com_rep_accs_row = mysql_fetch_array($agy_com_rep_accs_qry)){
                        // print_r($agy_com_rep_accs_row);die();
                        if($agy_com_rep_accs_row['list'] == 1) {  
                            $agy_com_rep = 1;    
                        }
                    }
                } else {
                    $agy_com_rep = 1;
                }

                $depos_rep = 0;
                $depos_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Deposit Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($depos_rep_accs_row = mysql_fetch_array($depos_rep_accs_qry)){
                        // print_r($depos_rep_accs_row);die();
                        if($depos_rep_accs_row['list'] == 1) {  
                            $depos_rep = 1;    
                        }
                    }
                } else {
                    $depos_rep = 1;
                }

                $contrct_rep = 0;
                $contrct_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($contrct_rep_accs_row = mysql_fetch_array($contrct_rep_accs_qry)){
                        // print_r($contrct_rep_accs_row);die();
                        if($contrct_rep_accs_row['list'] == 1) {  
                            $contrct_rep = 1;    
                        }
                    }
                } else {
                    $contrct_rep = 1;
                }

                $rev_cont_rep = 0;
                $rev_cont_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($rev_cont_rep_accs_row = mysql_fetch_array($rev_cont_rep_accs_qry)){
                        // print_r($rev_cont_rep_accs_row);die();
                        if($rev_cont_rep_accs_row['list'] == 1) {  
                            $rev_cont_rep = 1;    
                        }
                    }
                } else {
                    $rev_cont_rep = 1;
                }
                
                $rev_his_cont_rep = 0;
                $rev_his_cont_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($rev_his_cont_rep_accs_row = mysql_fetch_array($rev_his_cont_rep_accs_qry)){
                        // print_r($rev_his_cont_rep_accs_row);die();
                        if($rev_his_cont_rep_accs_row['list'] == 1) {  
                            $rev_his_cont_rep = 1;    
                        }
                    }
                } else {
                    $rev_his_cont_rep = 1;
                }

                $inv_det_rep = 0;
                $inv_det_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice Detail Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($inv_det_rep_accs_row = mysql_fetch_array($inv_det_rep_accs_qry)){
                        // print_r($inv_det_rep_accs_row);die();
                        if($inv_det_rep_accs_row['list'] == 1) {  
                            $inv_det_rep = 1;    
                        }
                    }
                } else {
                    $inv_det_rep = 1;
                }

                $col_summ_rep = 0;
                $col_summ_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Collection Summary Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($col_summ_rep_accs_row = mysql_fetch_array($col_summ_rep_accs_qry)){
                        // print_r($col_summ_rep_accs_row);die();
                        if($col_summ_rep_accs_row['list'] == 1) {  
                            $col_summ_rep = 1;    
                        }
                    }
                } else {
                    $col_summ_rep = 1;
                }

                $invo_rep = 0;
                $invo_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($invo_rep_accs_row = mysql_fetch_array($invo_rep_accs_qry)){
                        // print_r($invo_rep_accs_row);die();
                        if($invo_rep_accs_row['list'] == 1) {  
                            $invo_rep = 1;    
                        }
                    }
                } else {
                    $invo_rep = 1;
                }

                $dep_col_rep = 0;
                $dep_col_rep_accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Invoice Report'",$link);
                if($_SESSION['login_type'] != 5) {
                    if($dep_col_rep_accs_row = mysql_fetch_array($dep_col_rep_accs_qry)){
                        // print_r($dep_col_rep_accs_row);die();
                        if($dep_col_rep_accs_row['list'] == 1) {  
                            $dep_col_rep = 1;    
                        }
                    }
                } else {
                    $dep_col_rep = 1;
                }
            ?>

            <!---report starts ---->
            <?php if($frt == 1 || $rrt == 1 || $vrt == 1 || $crt == 1 || $usrt == 1 || $fsrt == 1 || $brt == 1 || $cerp == 1 || $asrp == 1 || $unhrp == 1 || $unnrp == 1 || $ocpr == 1 || $colrp == 1 || $duerp == 1 || $renurp == 1 || $emptar_rep == 1 || $fin_rep == 1 || $acs_rep == 1 || $notf_rep == 1 || $agy_com_rep == 1 || $depos_rep == 1 || $contrct_rep == 1 || $rev_cont_rep == 1 || $inv_det_rep == 1 || $col_summ_rep == 1 || $invo_rep == 1 || $dep_col_rep == 1 || $ocpr_his == 1 || $m_renurp == 1 || $inv_sum_rep == 1 || $dep_sum_rep == 1 || $rev_his_cont_rep == 1) { ?>
                <li class="treeview <?php if($page_name != '' && $page_name == 'fair_report' || $page_name == 'rented_report' || $page_name == 'visitors_report' || $page_name == 'complain_report' || $page_name == 'unit_status_report' || $page_name == 'fund_status' || $page_name == 'bill_report' || $page_name == 'contract_expiry_report' || $page_name == 'asset_report' || $page_name == 'unit_history_report' || $page_name == 'unit_maintenance_report' || $page_name == 'occupancy_report' || $page_name == 'collection_report' || $page_name == 'over_due_report' || $page_name == 'overdue_report' || $page_name == 'revenue_report' || $page_name == 'deposit_report' || $page_name == 'employee_target_report' || $page_name == 'contract_report' || $page_name == 'revenue_contract_report' || $page_name == 'invoice_detail_report' || $page_name == 'collection_summary_report' || $page_name == 'invoice_report' || $page_name == 'deposit_collection_report' || $page_name == 'occupancy_history_report' || $page_name == 'monthly_revenue_report' || $page_name == 'invoice_summary_report' || $page_name == 'deposit_summary_report' || in_array($page_name, array('revenue_contract_report_history', 'finance_revenue_report', 'finance_adjustment_report', 'adjustment_report'), true)){echo 'active';}?>"> 
                    <a href="#"> <i class="fa fa-bar-chart-o"></i> <span><?php echo $_data['menu_report'];?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                    <ul class="treeview-menu">
                        <?php if($asrp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'asset_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/asset_report.php"><i class="fa fa-arrow-circle-right"></i>Asset Report</a></li>
                        <?php } ?>

                        <?php if($colrp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'collection_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/collection_report.php"><i class="fa fa-arrow-circle-right"></i>Collection Report</a></li>
                        <?php } ?>

                        <?php if($col_summ_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'collection_summary_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/collection_summary_report.php"><i class="fa fa-arrow-circle-right"></i>Collection Summary Report</a></li>
                        <?php } ?>

                        <?php if($contrct_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'contract_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/contract_report.php"><i class="fa fa-arrow-circle-right"></i>Contract Report</a></li>
                        <?php } ?>

                        <?php if($cerp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'contract_expiry_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/contract_expiry_report.php"><i class="fa fa-arrow-circle-right"></i>Contract Expiry Report</a></li>
                        <?php } ?>

                        <?php if($emptar_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'employee_target_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/employee_target_report.php"><i class="fa fa-arrow-circle-right"></i>Employee Target Report</a></li>
                        <?php } ?>

                        <?php if($depos_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'deposit_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_report.php"><i class="fa fa-arrow-circle-right"></i>Active Deposit Report </a></li>
                              <!--<li class="<?php if($page_name != '' && $page_name == 'deposit_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_report_2.php"><i class="fa fa-arrow-circle-right"></i>Deposit Report </a></li>-->
                        <?php } ?>

                        <?php if($depos_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'deposit_history_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_history_report.php"><i class="fa fa-arrow-circle-right"></i>Deposit History Report </a></li>
                        <?php } ?>
                         <?php if($depos_rep == 1) { ?>
                            <!--<li class="<?php if($page_name != '' && $page_name == 'deposit_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_historical_report.php"><i class="fa fa-arrow-circle-right"></i>Deposit Historical Report</a></li>-->
                        <?php } ?>

                        <?php if($dep_col_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'deposit_collection_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_collection_report.php"><i class="fa fa-arrow-circle-right"></i>Deposit Collection Report</a></li>
                        <?php } ?>
                        
                        <?php if($dep_col_rep == 1) { ?>
                            <!--<li class="<?php if($page_name != '' && $page_name == 'deposit_collection_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_collection_historical_report.php"><i class="fa fa-arrow-circle-right"></i>Deposit Coll Historical</a></li>-->
                        <?php } ?>

                        <?php if($dep_sum_rep == 1) { ?>
                            <!--<li class="<?php if($page_name != '' && $page_name == 'deposit_summary_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/deposit_summary_report.php"><i class="fa fa-arrow-circle-right"></i>Deposit Summary Report</a></li>-->
                        <?php } ?>

                        <?php if($invo_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'invoice_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/invoice_report.php"><i class="fa fa-arrow-circle-right"></i>Invoice Report</a></li>
                        <?php } ?>

                        <?php if($inv_det_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'invoice_detail_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/invoice_detail_report.php"><i class="fa fa-arrow-circle-right"></i>Invoice Detail Report</a></li>
                        <?php } ?>

                        <?php if($inv_sum_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'invoice_summary_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/invoice_summary_report.php"><i class="fa fa-arrow-circle-right"></i>Invoice Summary Report</a></li>
                        <?php } ?>

                        <?php if($ocpr == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'occupancy_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/occupancy_report.php"><i class="fa fa-arrow-circle-right"></i>Occupancy Report</a></li>
                        <?php } ?>

                        <?php if($ocpr_his == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'occupancy_history_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/occupancy_history_report.php"><i class="fa fa-arrow-circle-right"></i>Occupancy History Report</a></li>
                        <?php } ?>

                        <?php if($duerp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'over_due_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/over_due_report.php"><i class="fa fa-arrow-circle-right"></i>Over Due Report</a></li>
                              <li class="<?php if($page_name === 'overdue_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/overdue_report.php"><i class="fa fa-arrow-circle-right"></i>Over Due History Report</a></li>
                        <?php } ?>

                        <?php if($m_renurp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'monthly_revenue_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/monthly_revenue_report.php"><i class="fa fa-arrow-circle-right"></i>Monthly Revenue Report</a></li>
                        <?php } ?>
                        
                        <?php if($rev_cont_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'revenue_contract_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/revenue_contract_report.php"><i class="fa fa-arrow-circle-right"></i>Live Contract Report</a></li>
                        <?php } ?>

                        <?php if($renurp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'revenue_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/revenue_report.php"><i class="fa fa-arrow-circle-right"></i>Revenue Report</a></li>
                        <?php } ?>
                        
                        <?php if($rev_his_cont_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'revenue_contract_report_history'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/revenue_contract_report_history.php"><i class="fa fa-arrow-circle-right"></i>Revenue Contract Report</a></li>
                            <li class="<?php if($page_name === 'finance_revenue_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php"><i class="fa fa-arrow-circle-right"></i>Finance Revenue Report</a></li>
                            <li class="<?php if($page_name === 'finance_adjustment_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/finance_adjustment_report.php"><i class="fa fa-arrow-circle-right"></i>Finance Adjustment Report</a></li>
                        <?php } ?>

                        <?php if($unhrp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'unit_history_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/unit_history_report.php"><i class="fa fa-arrow-circle-right"></i>Unit History Report</a></li>
                        <?php } ?>

                        <?php if($unnrp == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'unit_maintenance_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/unit_maintenance_report.php"><i class="fa fa-arrow-circle-right"></i>Unit Maintenance Report</a></li>
                        <?php } ?>   

                        <?php if($usrt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'unit_status_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/unit_status_report.php"><i class="fa fa-arrow-circle-right"></i>Unit Status Report</a></li>
                        <?php } ?>

                        <?php if($vrt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'visitors_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>new_reports/visitors_report.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_visitors_report'];?></a></li>
                        <?php } ?>

                        <?php if($fin_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'collection_report'){echo 'active';}?>"><a href="#" style="color: red;"><i class="fa fa-arrow-circle-right"></i>Financial Report</a></li>
                        <?php } ?>

                        <?php if($acs_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'over_due_report'){echo 'active';}?>"><a href="#" style="color: red;"><i class="fa fa-arrow-circle-right"></i>Access Report</a></li>
                        <?php } ?>

                        <?php if($notf_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'revenue_report'){echo 'active';}?>"><a href="#" style="color: red;"><i class="fa fa-arrow-circle-right"></i>Notification Report</a></li>
                        <?php } ?>

                        <?php if($agy_com_rep == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'employee_target_report'){echo 'active';}?>"><a href="#" style="color: red;"><i class="fa fa-arrow-circle-right"></i>Agency Commission Report</a></li>
                        <?php } ?>
                    </ul>
                </li>
            <?php } ?>

            <?php if($frt == 1 || $rrt == 1 || $vrt == 1 || $crt == 1 || $usrt == 1 || $fsrt == 1 || $brt == 1 || $cerp == 1 || $asrp == 1) { ?>
                <!-- <li class="treeview <?php if($page_name != '' && $page_name == 'fair_report' || $page_name == 'rented_report' || $page_name == 'visitors_report' || $page_name == 'complain_report' || $page_name == 'unit_status_report' || $page_name == 'fund_status' || $page_name == 'bill_report' || $page_name == 'contract_expiry_report' || $page_name == 'asset_report'){echo 'active';}?>"> 
                    <a href="#"> <i class="fa fa-bar-chart-o"></i> <span><?php echo $_data['menu_report'];?></span> <i class="fa fa-angle-left pull-right"></i> </a>

                    <ul class="treeview-menu">
                        <?php if($frt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'fair_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>report/fair_report.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_fair_report'];?></a></li>
                        <?php } ?>
                        
                        <?php if($rrt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'rented_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>report/rented_report.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_rented_report'];?></a></li>
                        <?php } ?>
                            
                        <?php if($crt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'complain_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>report/complain_report.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_complain_report'];?></a></li>
                        <?php } ?>
                        
                        <?php if($fsrt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'fund_status'){echo 'active';}?>"><a target="_blank" href="<?php echo WEB_URL; ?>report/fund_status.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_fund_status'];?></a></li>
                        <?php } ?>
                        
                        <?php if($brt == 1) { ?>
                            <li class="<?php if($page_name != '' && $page_name == 'bill_report'){echo 'active';}?>"><a href="<?php echo WEB_URL; ?>report/bill_report.php"><i class="fa fa-arrow-circle-right"></i><?php echo $_data['menu_bill_report'];?></a></li>
                        <?php } ?>
                    </ul>
                </li> -->
            <?php } ?>
            <!---report ends ---->

            <?php  
              $acmodl = 1;
              $wcmodl = 1;
            ?>
            <!---Module management starts ---->
            <?php if($acmodl == 1 || $wcmodl == 1) { ?>
                <!--<li class="treeview <?php if($page_name != '' && $page_name == 'addvisitor' || $page_name == 'visitorlist'){echo 'active';}?>"> -->
                <!--    <a href="#"> <i class="fa fa-building"></i> <span><?php echo 'Control Module';?></span> <i class="fa fa-angle-left pull-right"></i> </a>-->

                <!--    <ul class="treeview-menu">-->
                <!--        <?php if($acmodl == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'visitorlist'){echo 'active';}?>"><a href="#"><i class="fa fa-arrow-circle-right"></i>Access Control Module</a></li>-->
                <!--        <?php } ?>-->
                        
                <!--        <?php if($wcmodl == 1) { ?>-->
                <!--            <li class="<?php if($page_name != '' && $page_name == 'addvisitor'){echo 'active';}?>"><a href="#"><i class="fa fa-arrow-circle-right"></i>Web Control Module</a></li>-->
                <!--        <?php } ?>-->
                <!--      </ul>-->
                <!--</li>-->
            <?php } ?>
            <!---Module management ends ---->
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Add the sidebar's background. This div must be placed
 immediately after the control sidebar -->
<form id="updateprofile" action="<?php echo WEB_URL; ?>ajax/updateProfile.php" method="post">
  <div class="modal fade" role="dialog" id="user_profile" aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="gridSystemModalLabel">Update Your Profile</h4>
        </div>
        <div class="modal-body">
          <?php 
      $image = WEB_URL . 'img/no_image.jpg';  
      if(isset($_SESSION['objLogin']['image'])){
        if(file_exists(ROOT_PATH . '/img/upload/' . $_SESSION['objLogin']['image']) && $_SESSION['objLogin']['image'] != ''){
          $image = WEB_URL . 'img/upload/' . $_SESSION['objLogin']['image'];
        }
      }
      ?>
          <div align="center"><img class="photo_img_round" style="width:100px;height:100px;" src="<?php echo $image;  ?>" /></div>
          <h4 align="center"><?php echo $_SESSION['objLogin']['name']; ?></h4>
          <h4 align="center">
            <?php if($_SESSION['login_type'] == '1'){echo 'Admin';} else if($_SESSION['login_type'] == '2'){echo 'Owner';} else if($_SESSION['login_type'] == '3'){echo 'Employee';} else if($_SESSION['login_type'] == '4'){echo 'Employee';} else {echo 'Super Admin';}?>
          </h4>
          <div class="form-group">
            <label class="control-label">Name:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfileName" name="txtProfileName" value="<?php echo $_SESSION['objLogin']['name']; ?>">
          </div>
          <div class="form-group">
            <label class="control-label">Email:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfileEmail" name="txtProfileEmail" value="<?php echo $_SESSION['objLogin']['email']; ?>">
          </div>
          <div class="form-group">
            <label class="control-label">Password:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfilePassword" name="txtProfilePassword" value="<?php echo $_SESSION['objLogin']['password']; ?>">
          </div>
          <div style="color:orange;font-weight:bold;text-align:left;font-size:15px;">After update application will be logout automatically.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onClick="javascript:$('#updateprofile').submit();">Update</button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
  <?php if($_SESSION['login_type'] == '1'){ ?>
  <input type="hidden" name="user_id" value="<?php echo $_SESSION['objLogin']['aid']; ?>" >
  <?php } else { ?>
  <input type="hidden" name="user_id" value="<?php echo $_SESSION['objLogin']['user_id']; ?>" >
  <?php } ?>
</form>
