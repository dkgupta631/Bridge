<?php
include('header.php');
//include('customfunctions.php');
/*echo "<pre>";
print_r($_SESSION);
die();*/
if($_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '2' ){
	header("Location: " . WEB_URL . "o_dashboard.php");
	die();
}elseif($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '5'){
/*if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}*/
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
/*count all sector for dashboard*/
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
if(isset($_POST['searchunit'])){
  $buildingval = $_POST['buildingid'];
  $floorval = $_POST['floorid'];
  $priceval = $_POST['priceid'];
  $condition ='';
  $branchids=$_SESSION['objLogin']['branch_id'];
  if($buildingval==null && $floorval==null){
    $html='';
    if($_POST['priceid']!=null){
       $pricearray = explode(',',$_POST['priceid']);     
       $condition .= " AND tbl_add_building_info.building_price BETWEEN ".$pricearray[0]." and ".$pricearray[1];
      }
      if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_add_building_info.branch_id IN ( ".$branchids." )";
      }
     $getBuildings = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info WHERE tbl_add_building_info.bldid IS NOT NULL".$condition.$usercondition);
      $getBuildingnew=array();
      while($buildin=mysql_fetch_object($getBuildings))
      {
        $pricenewarray []= $buildin->building_price;
        $getBuildingnew[]=$buildin;
      }
   }elseif($buildingval!=null && $floorval==''){
      $html='';
      if($_POST['priceid']!=null){
       $pricearray = explode(',',$_POST['priceid']);     
       $condition .= " AND tbl_building_floor.price BETWEEN ".$pricearray[0]." and ".$pricearray[1];
      }

      if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
      }

      $floorarray = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$buildingval."'".$condition.$usercondition,$link);
      $allfloors=array();
      $html='';
      while($floornew=mysql_fetch_object($floorarray))
      {
        $pricenewarray []= $floornew->price;
        $floorfull[] = $floornew;
        $html.='<option value="'.$floornew->building_floor_id.'">'.$floornew->floor_no.'</option>';
        
      }

        

  }elseif($buildingval!=null && $floorval!=null){
      $html='';
    if($_POST['priceid']!=null){
       $pricearray = explode(',',$_POST['priceid']);     
       $condition .= " AND tbl_add_unit.rra BETWEEN ".$pricearray[0]." and ".$pricearray[1];
      }
      if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_add_unit.branch_id IN ( ".$branchids." )";
      }
    $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.building_floor_id = '".$floorval."'".$usercondition,$link);
      $allunits=array();
      while($row=mysql_fetch_object($result_all_unit_array))
      {
         $pricenewarray []= $row->rra;
        $allunits[]=$row;
        if($row->building_floor_id==$floorval){
          $selctedvar = 'selected';
        }
        else{
          $selctedvar = '';
        }
        $html.='<option value="'.$row->building_floor_id.'" '.$selctedvar.'>'.$row->floor_no.'</option>';
      }





  }

}else{
  $html='';
  $buildingval = '';
  $floorval ='';
  $priceval = '';
  $condition ='';
  if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
    $branchids=$_SESSION['objLogin']['branch_id'];
    $usercondition = " WHERE tbl_add_building_info.branch_id IN ( ".$branchids." )";
  }
  $getBuildings = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info".$usercondition);
    
  $getBuildingnew=array();
  while($buildin=mysql_fetch_object($getBuildings))
  {
    $getBuildingnew[]=$buildin;
    $pricenewarray []= $buildin->building_price;

  }
}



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
?>
<!-- Content Header (Page header) -->

    <section class="content witoutheight">
      <form  method="post" accept-charset="utf-8">
        
        
     
      <div class="row">
         <div class="col-lg-2 col-xs-7">
          <label>
            Complex
          </label>

          <select name="buildingid" id="buildingselect" class="customclassforinput">
            <option value="">
              All Complex
            </option>
            <?php foreach($allBuildings as $buildinga){ ?>
              <option value="<?php echo $buildinga->bldid ?>" <?php if($buildinga->bldid==$buildingval){echo 'selected'; } ?>  >
                <?php echo $buildinga->name ?>
              </option>
          <?php } ?>
          </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Subdivision
          </label >
          <span id="floorselect">
          <select name="floorid" class="customclassforinput">
            <option value="">
              All Subdivision
            </option>
            <?php echo $html; ?>
          </select>
        </span>
         </div>
         
         <div class="col-lg-2 col-xs-7">
          <label>
            Price
          </label>
          <select name="priceid" class="customclassforinput">
            <option value="">
              All Price
            </option>
            <?php
              $calculator = ($maxprice-$minprice)/5;
              $initialamnt = $minprice;
              for($a=1;$a<=5;$a++){ 
                $finalamount = $initialamnt+$calculator;
                $display = '$'.$initialamnt.' - $'.$finalamount;
                $valdisp = $initialamnt.','.$finalamount;
                ?>
                    <option value="<?php echo  $valdisp; ?>" <?php if($valdisp == $priceval ){ echo 'selected'; } ?>>
                      <?php 
                        
                      echo  $display?>
                    </option>
            <?php 
                $initialamnt = $initialamnt+$calculator;
             }
             ?>
          </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Checkin
          </label>
          <input class="customclassforinput" type="date" name="floor">
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Checkout
          </label>
          <input class="customclassforinput" type="date" name="floor">
         </div>
         <div class="col-lg-2 col-xs-7 searchbtncontainer">
          <button name="searchunit" value="searchunit" class="detailbuttonin" type="submit">Search</button>
         </div>

      </div>
       </form>
    </section>


    <section class="content">
    <!-- /.row start -->
    <div class="row home_dash_box">



    <?php if(isset($_POST['searchunit'])){   ?>

       <?php if($_POST['buildingid']==null && $_POST['floorid']==null){ ?>

              <div class="col-lg-12 col-xs-6">
                <h3>Buildings</h3>
              </div>
              <?php //Normal view dashboard; 

    if(!empty($getBuildingnew)){
      foreach($getBuildingnew as $allBuilding){  ?>
            <!-- col start -->
            <div class="col-lg-3 col-xs-6 bottomset">
              <div class="small-box bg-green removemargin">
                <div class="inner inside-pselector">
                  <h3><?php echo $allBuilding->name; ?></h3>
                  <p><?php echo $allBuilding->city; ?></p>
                  <p>$<?php echo $allBuilding->building_price; ?></p>
                  <p><?php echo $allBuilding->country; ?></p>
                  <p class="availabilitycalss <?php if($allBuilding->building_availability=='available'){echo 'greenbac';}elseif($allBuilding->building_availability=='unavailable'){ echo 'redbac'; }elseif($allBuilding->building_availability=='under_maintanance'){ echo 'orangebac'; } ?>"><?php echo $allBuilding->building_availability; ?></p>
                </div>
                <div class="icon"> 
                  <i class="fa fa-windows" aria-hidden="true"></i>
                </div>
              </div>
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">
				 <a href="<?php echo WEB_URL.'booking/booking.php?id='.$allBuilding->bldid.'&status=building'; ?>" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-success" data-target="#detform<?php echo $allBuilding->bldid;?> " >Book</a>
				
				
                  <!--<button class="bg-green bookbuttonin" type="button" data-toggle="modal" data-target="#myModal">Book</button>-->
                </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$allBuilding->bldid; ?>" >Detail</a>
                </div>
              </div>
            </div>
      
        <!-- ./col end -->
    <?php } ?>
<!-- unit div end -->
     <?php }else{
        echo 'No Complex found.';
      }

  ?>
      <?php  }elseif($_POST['buildingid']!=null && $_POST['floorid']==null){ ?>
              <div class="col-lg-12 col-xs-6">
                <h3>Sub divisions</h3>
              </div>
                 <?php //Normal view dashboard; 
                 
    if(!empty($floorfull)){
      foreach($floorfull as $allfloor){  ?>
            <!-- col start -->
            <div class="col-lg-3 col-xs-6 bottomset">
              <div class="small-box bg-green removemargin">
                <div class="inner inside-pselector">
                  <h3><?php echo $allfloor->floor_no; ?></h3>
                  <p><?php echo $allfloor->name; ?></p>
                  <p>$<?php echo $allfloor->price; ?></p>
                  <p><?php echo $allfloor->sqft; ?> SqF</p>
                  <p class="availabilitycalss <?php if($allfloor->floor_availability=='available'){echo 'greenbac';}elseif($allfloor->floor_availability=='unavailable'){ echo 'redbac'; }elseif($allfloor->floor_availability=='under_maintanance'){ echo 'orangebac'; } ?>"><?php echo $allfloor->floor_availability; ?></p>
                </div>
                <div class="icon"> 
                  <i class="fa fa-windows" aria-hidden="true"></i>
                </div>
              </div>
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">
				<a class="bg-green bookbuttonin" href="<?php echo WEB_URL.'booking/booking.php?id='.$allfloor->building_floor_id.'&status=floor'; ?>" > Book</a>
                
               
                  <!--<button class="bg-green bookbuttonin" type="button">Book</button>-->
                </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="<?php echo WEB_URL.'building/viewbuilding_floor.php?id='.$allfloor->building_floor_id; ?>" >Detail</a>
                </div>
              </div>
            </div>
              
        <!-- ./col end -->
    <?php } ?>
<!-- unit div end -->
     <?php }else{
        echo 'No Sbudivision found.';
      }

  ?>


      <?php }elseif($_POST['buildingid']!=null && $_POST['floorid']!=null){  ?>
              <div class="col-lg-12 col-xs-6">
                <h3>Units</h3>
              </div>
                <?php //echo '<pre>';print_r($allunits); 

    if(!empty($allunits)){
      foreach($allunits as $allUnit){  ?>
            <!-- col start -->
            <div class="col-lg-3 col-xs-6">
              <div class="small-box bg-green removemargin">
                <div class="inner inside-pselector">
                  <h3><?php echo $allUnit->unit_no; ?></h3>
                  <p><?php echo $allUnit->name; ?></p>
                  <p>$<?php echo $allUnit->rra; ?></p>
                  <p><?php echo $allUnit->floor_no; ?></p>
                </div>
                <div class="icon"> 
                  <i class="fa fa-windows" aria-hidden="true"></i>
                </div>
              </div>
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">
				<a class="bg-green bookbuttonin" href="<?php echo WEB_URL.'booking/booking.php?id='.$allUnit->uid.'&status=unit'; ?>" > Book</a>
                
                 <!-- <button class="bg-green bookbuttonin" type="button">Book</button>-->
                </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$allUnit->uid; ?>" >Detail</a>
                </div>
              </div>
            </div>
              
        <!-- ./col end -->
    <?php } ?>
<!-- unit div end -->
     <?php }else{
        echo 'No Units found.';
      }

  ?>

      <?php } ?>
       <!-- unit div start -->
    











<?php }else{  ?>
  <div class="col-lg-12 col-xs-6">
    <h3>Complex</h3>
  </div>
<?php //Normal view dashboard; 

    if(!empty($getBuildingnew)){
      foreach($getBuildingnew as $allBuilding){  ?>
            <!-- col start -->
            <div class="col-lg-3 col-xs-6 bottomset">
              <div class="small-box bg-green removemargin">
                <div class="inner inside-pselector">
                  <h3><?php echo $allBuilding->name; ?></h3>
                  <p><?php echo $allBuilding->city; ?></p>
                  <p>$<?php echo $allBuilding->building_price; ?></p>
                  <p><?php echo $allBuilding->country; ?></p>
                  <p class="availabilitycalss <?php if($allBuilding->building_availability=='available'){echo 'greenbac';}elseif($allBuilding->building_availability=='unavailable'){ echo 'redbac'; }elseif($allBuilding->building_availability=='under_maintanance'){ echo 'orangebac'; } ?>"><?php echo $allBuilding->building_availability; ?></p>
                </div>
                <div class="icon"> 
                  <i class="fa fa-windows" aria-hidden="true"></i>
                </div>
              </div>
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">
				<!-- <a href="<?php //echo WEB_URL.'booking/booking.php?id='.$allBuilding->bldid.'&status=building'; ?>" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-success" data-target="#detform<?php //echo $allBuilding->bldid;?> " >Bookgfd</a>-->
				<button id='butinfo_<?php echo $allBuilding->bldid; ?>' class='userinfo'>Info</button>
				<?php //echo "<button id='butinfo_".$allBuilding->bldid."' class='userinfo'>Info</button>";?>
				 <a href="#" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-success" data-target="#detform" >Book</a>
				
				
			
                 <!-- <button class="bg-green bookbuttonin" type="button">Book</button>-->
                </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$allBuilding->bldid; ?>" >Detail</a>
                </div>
              </div>
            </div>
              
        <!-- ./col end -->
    <?php } ?>
<!-- unit div end -->
     <?php }else{
        echo 'No Complex found.';
      }

  ?>


<?php } ?>










      </div>
    </section>


  <?php } ?>
<div class="modal fade" id="empModal" role="dialog">
    <div class="modal-dialog">
 
     <!-- Modal content-->
     <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Booking</h4>
      </div>
      <div class="modal-body">
 
      </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
     </div>
    </div>
   </div>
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
		
		$('.userinfo').click(function(){
   var id = this.id;
  /// alert(id);
   var splitid = id.split('_');
   var userid = splitid[1];

   // AJAX request
   $.ajax({
     url: '<?php echo WEB_URL."booking/book.php"; ?>',
    type: 'post',
    data: {userid: userid},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#empModal').modal('show'); 
    }
  });
 });
      });
    </script>

<!-- /.content -->
<?php include('footer.php'); ?>

