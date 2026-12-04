<?php 
include('config.php');
session_start();
$availdate = $_POST['availdate'];
$booktype =  $_POST['booktype'];
$buildingid = $_POST['buildingid'];
$floorid = $_POST['floorid'];
$price = $_POST['priceid'];
$buildingval = $_POST['buildingid'];
$branchids=$_SESSION['objLogin']['branch_id'];
$availnewdate='';
$usertype = $_SESSION['login_type'];
$usercondition ='';
$htmltosend='';
 if($availdate!=null){
  $datearray=explode('/',$availdate);
  $availnewdate = $datearray[2].'/'.$datearray[1].'/'.$datearray[0];
 }

$conditionleftdate ='';
$wheredate ='';
//Complex starts
$loogedid = $_SESSION['objLogin']['user_id'];
if($buildingid==null){

 if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_add_building_info.branch_id IN ( ".$branchids." )";
      } elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }
  $conditionbook='';
   if($booktype!=null){
    $conditionbook = " AND tbl_add_building_info.building_booking_type='".$booktype."'";
   } 

   if($availdate!=null){
    $conditionleftdate = " LEFT JOIN tbl_booking ON tbl_booking.booking_block_id = tbl_add_building_info.bldid";
    $wheredate =" AND (tbl_add_building_info.building_availability='available' OR (tbl_booking.block_status='complex' AND tbl_booking.status='approved' AND ('".$availnewdate."' NOT BETWEEN tbl_booking.check_in AND tbl_booking.check_out))) GROUP BY tbl_add_building_info.bldid";
   }

    $getcomplex = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info".$conditionleftdate." WHERE tbl_add_building_info.bldid IS NOT NULL".$usercondition.$conditionbook.$wheredate);



    $htmlhead = '<div class="col-lg-12 col-xs-6">
                   <h3 class="newclassforblockheadgreen">Complex</h3>
                  </div>';
    
    while($buildin=mysql_fetch_object($getcomplex))
  { 
      if($buildin->building_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($buildin->building_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($buildin->building_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }


      if($buildin->building_image!=null){
        $imgbak=$buildin->building_image;
        
      }else{
        $imgbak='defaultbak.jpg';
        
      } 


      if($buildin->building_availability=='available_for_sale' || $buildin->building_availability=='available_for_rent' || $buildin->building_availability=='available_for_both'){
        $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($buildin->building_availability=='unavailable'){
        $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($buildin->building_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($buildin->building_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">Construction</span>';
      }elseif($buildin->building_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">Booked</span>';
      }


      if($buildin->building_booking_type=='sale'){
        $propertype='<span class="submenusalerent pull-right">sale</span>';
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->building_sale_price.'(S)</p>';
      }elseif($buildin->building_booking_type=='rent'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->building_price.'(R)</p>';
      $propertype='<span class="submenusalerent pull-right">rent</span>';
      }elseif($buildin->building_booking_type=='both'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->building_sale_price.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->building_price.'(R)</p>';
      //  $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
      }

      $subdivisioncount = mysql_query("SELECT COUNT(tbl_building_floor.building_floor_id) AS countsub, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_rent' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_sale' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'unavailable' OR tbl_building_floor.floor_availability = 'under_maintanance' OR tbl_building_floor.floor_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailsub  FROM tbl_building_floor WHERE tbl_building_floor.building_id ='".$buildin->bldid."'");
      $subdivcount=mysql_fetch_object($subdivisioncount);
       
          $buildunitcount = mysql_query("SELECT COUNT(a.uid) AS countsub, COUNT(CASE WHEN a.unit_availability = 'available_for_rent' OR a.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount, COUNT(CASE WHEN a.unit_availability = 'available_for_sale' OR a.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN a.unit_availability = 'unavailable' OR a.unit_availability = 'under_maintanance' OR a.unit_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailunit  FROM tbl_add_unit as a INNER JOIN tbl_building_floor AS b ON b.building_floor_id = a.building_floor_id WHERE b.building_id ='".$buildin->bldid."'");
      $unitcount=mysql_fetch_object($buildunitcount);


      if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
        $bookbtn = '<a href="#" id="butinfo_'.$buildin->bldid.'_complex" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-warning userinfo " data-target="#detform" >Check Now</a>';
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
      }
      $htmltosend .= ' <div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">'.
                $avail
                .'<div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$buildin->name.' </h3>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL."img/upload/".$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-7 col-xs-6 bottomset">

                    <p><i class="fa fa-map-marker" aria-hidden="true"></i> 
'.$buildin->city.'</p><p>'.$buildin->country.'</p>
        <p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>
T.U : '.$unitcount->countsub 

                    .'</p>
                     <p ><i class="fa fa-home" aria-hidden="true"></i>
U.Avl.Sl : '.$unitcount->availsalecount 

                    .'</p>
                     <p class="colorredclass"><i class="fa fa-home" aria-hidden="true"></i>
U.Avl.Rt : '.$unitcount->availrentcount 

                    .'</p>
                     <p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>
UnAvl.U : '.$unitcount->unavailunit 

                    .'</p>

                  </div>
                  <div class="col-lg-4 col-xs-5 bottomset" style="padding-right: 0px;">

                    
                    <p>'.$pricedivs 

                    .'</p>

                    <p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>
T.S : '.$subdivcount->countsub 

                    .'</p>
                    <p ><i class="fa fa-home" aria-hidden="true"></i>
A.S(R) : '.$subdivcount->availrentcount 

                    .'</p>
                    <p class="colorredclass"><i class="fa fa-home" aria-hidden="true"></i>
A.S(S) : '.$subdivcount->availsalecount  

                    .'</p>
                    <p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>
U.S : '.$subdivcount->unavailsub  

                    .'</p>
                  </div>
                  
                </div>

                <div class="col-lg-12 col-xs-12 bakwhitewithsalerent"></div>
                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">'.$bookbtn.'                                    
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="'.WEB_URL.'building/viewbuilding.php?id='.$buildin->bldid.'" >Detail</a>
                </div>
              </div>
            </div>';

  }


}

//Complex Ends

//Unit Start

elseif($buildingid!=null && $floorid==null){

 
  $conditionbook='';
   if($booktype!=null){
    $conditionbook = " AND tbl_building_floor.floor_book_type='".$booktype."'";
   }

   if($availdate!=null){
    $conditionleftdate = " LEFT JOIN tbl_booking ON tbl_booking.booking_block_id = tbl_building_floor.building_floor_id";
    $wheredate =" AND (tbl_building_floor.floor_availability='available' OR (tbl_booking.block_status='unit' AND tbl_booking.status='approved' AND ('".$availnewdate."' NOT BETWEEN tbl_booking.check_in AND tbl_booking.check_out))) GROUP BY tbl_add_building_info.building_floor_id";
   }

   if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
      } 
      elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }


    $floorarray = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$buildingid."'".$conditionbook.$usercondition);
    $htmlhead = '<div class="col-lg-12 col-xs-6">
                   <h3 class="newclassforblockheadgreen"> Sub divisions </h3>
                  </div>';
    $htmltosend ='';

    while($allfloor=mysql_fetch_object($floorarray))
      {

        if($allfloor->floor_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($allfloor->floor_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($allfloor->floor_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }

      if($allfloor->floor_image!=null){
        $imgbak=$allfloor->floor_image;
        
      }else{
        $imgbak="defaultbakfloor.jpg";
        
      } 

        if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
        $bookbtn = '<a href="#" id="butinfo_'.$allfloor->building_floor_id.'_floor" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-warning userinfo " data-target="#detform" >Check Now</a>';
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
      }
       if($allfloor->floor_book_type=='sale'){
        $propertype='<span class="submenusalerent pull-right">sale</span>';
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->floor_sale_price.'(S)</p>';
      }elseif($allfloor->floor_book_type=='rent'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->price.'(R)</p>';
      $propertype='<span class="submenusalerent pull-right">rent</span>';
      }elseif($allfloor->floor_book_type=='both'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->floor_sale_price.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->price.'(R)</p>';
        $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
      } 


      $unitdivisioncount = mysql_query("SELECT COUNT(tbl_add_unit.uid) AS countunit, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availunitrentcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_sale' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsaleunitcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailunit  FROM tbl_add_unit WHERE tbl_add_unit.building_floor_id ='".$allfloor->building_floor_id."'");
      $unitdivcount=mysql_fetch_object($unitdivisioncount);


        if($allfloor->floor_availability=='available_for_sale' || $allfloor->floor_availability=='available_for_rent' || $allfloor->floor_availability=='available_for_both'){
        $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($allfloor->floor_availability=='unavailable'){
         $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($allfloor->floor_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($allfloor->floor_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">under construction</span>';
      }elseif($allfloor->floor_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">booked</span>';
      }


        $htmltosend .= ' <div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">'.
                $avail
                .'<div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$allfloor->floor_no.' </h3>
                    <div class="buildingdownname">'.$allfloor->name.'</div>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL."img/upload/".$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-6 col-xs-6 bottomset">

                    <p><i class="fa fa-map-marker" aria-hidden="true"></i> 
'.$allfloor->city.'</p><p>'.$allfloor->country.'</p>'. $pricedivs              
                    
                  .'</div>
                  <div class="col-lg-6 col-xs-12 bottomset">
                    <p><i class="fa fa-rss" aria-hidden="true"></i>
T.U : '.$unitdivcount->countunit

                    .'</p>

                    <p class="colorgreenclass"><i class="fa fa-rss" aria-hidden="true"></i>
A.U(R) : '.$unitdivcount->availunitrentcount 

                    .'</p>
                    <p class="colorgreenclass"><i class="fa fa-rss" aria-hidden="true"></i>
A.U(S) : '.$unitdivcount->availsaleunitcount  

                    .'</p>
                    <p class="colorredclass"><i class="fa fa-rss" aria-hidden="true"></i>
U.U : '.$unitdivcount->unavailunit  

                    .'</p>
                  </div>
                  
                </div>
                <div class="col-lg-12 col-xs-12 bakwhitewithsalerent">'.
                  $propertype
                .'</div>
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">'.$bookbtn.'                                    
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                    <a class="detailbuttonin pull-right" href="'.WEB_URL.'building/viewbuilding_floor.php?id='.$allfloor->building_floor_id.'" >Detail</a>
                </div>
              </div>
            </div>';
        
        
      }
    }elseif($buildingid!=null && $floorid!=null){


        $conditionbook='';
       if($booktype!=null){
        $conditionbook = " AND tbl_add_unit.unit_booking_type='".$booktype."'";
       } 

        if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_add_unit.branch_id IN ( ".$branchids." )";
      }
      elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }

        $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.*, tbl_add_unit.price as rentprice, tbl_add_floor.floor_no as floornonew FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.building_floor_id = '".$floorid."'".$conditionbook.$usercondition);

        
      $htmltosend='';
      $htmlhead = '<div class="col-lg-12 col-xs-6">
                       <h3 class="newclassforblockheadgreen"> Units </h3>
                      </div>';
      while($allUnit=mysql_fetch_object($result_all_unit_array))
      {
        

          if($allUnit->unit_image!=null){
             $imgbak=$allUnit->unit_image;
        
      }else{
        $imgbak="defaultbakunit.jpg";
        
      } 



        if($allUnit->unit_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($allUnit->unit_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($allUnit->unit_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }

          if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
        $bookbtn = '<a href="#" id="butinfo_'.$allUnit->uid.'_unit" data-toggle="modal" role="button" class="btn btn-small btn-warning hidden-tablet hidden-phone btn btn-success userinfo " data-target="#detform" >Check Now</a>';
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
      }
      if($allUnit->unit_booking_type=='sale'){
        $propertype='<span class="submenusalerent pull-right">sale</span>';
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->unit_sale_price.'(S)</p>';
      }elseif($allUnit->unit_booking_type=='rent'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->rentprice.'(R)</p>';
      $propertype='<span class="submenusalerent pull-right">rent</span>';
      }elseif($allUnit->unit_booking_type=='both'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->unit_sale_price.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->price.'(R)</p>';
        $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
      } 

       if($allUnit->unit_availability=='available_for_sale' || $allUnit->unit_availability=='available_for_rent' || $allUnit->unit_availability=='available_for_both'){
         $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($allUnit->unit_availability=='unavailable'){
        $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($allUnit->unit_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($allUnit->unit_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">Construction</span>';
      }elseif($allUnit->unit_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">Booked</span>';
      }

        $htmltosend .= ' <div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">'.
                $avail
                .'<div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$allUnit->unit_no.' </h3>
                    <div class="buildingdownname">'.$allUnit->floornonew.'</div>
                    <div class="buildingdownname">'.$allUnit->name.'</div>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL."img/upload/".$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-12 col-xs-6 bottomset">

                    <p><i class="fa fa-map-marker" aria-hidden="true"></i> 
'.$allUnit->city.'</p><p>'.$allUnit->country.'</p>'. $pricedivs              
                    
                  .'</div>
                  
                  
                </div>
                <div class="col-lg-12 col-xs-12 bakwhitewithsalerent">'.
                  $propertype
                .'</div>
                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">'.$bookbtn.'                                    
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                    <a class="detailbuttonin pull-right" href="'.WEB_URL.'unit/viewunit.php?id='.$allUnit->uid.'"'.'>Detail</a>
                </div>
              </div>
            </div>';

      }


      }


      $sendhtml= $htmlhead.$htmltosend;
      
      echo $sendhtml;

  


//Unit Ends


?>