<?php 
include('config.php');
session_start();

if($_POST['unitcode']=="0")
{
    if($_POST['floorid']=="0")
      {
  $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$_POST['build']."' and a.unit_booking_type='".$_POST['unittype']."'");
      }
      else
      {
        $unitfields = mysql_query("SELECT a.*,b.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where a.building_floor_id='".$_POST['floorid']."' and a.unit_booking_type='".$_POST['unittype']."'");
      }

}
else if($_POST['unittype']=="0")
{ 
    if($_POST['floorid']=="0")
      {
        $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$_POST['build']."' and a.unitcode='".$_POST['unitcode']."'");
      }
      else
      {
        $unitfields = mysql_query("SELECT a.*,b.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where a.building_floor_id='".$_POST['floorid']."' and a.unitcode='".$_POST['unitcode']."'");
      }
   
}

//$empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . $_POST['build'] . "'",$link);
  //$emprow = mysql_fetch_array($empresult);
?>

 <table class="checknowunitpopup">
             <thead>
             
                <tr>
             <!--    <th>Sub Division</th> -->
                <th id="sort_unit">Units</th>
                
                <th>Unit Type</th>
               <!--  <th>Unit Code</th> -->
                
                <th> Unit Price for Sale</th>
                <th> Unit Price for Rent</th>
              <!--   <th> Sold Price</th>
                <th> Rented Price</th> -->
                <th> Checkout Date</th>
                
                <th> Description</th>
                <th> Owner</th>
                <th> Renter</th>
                 <th> Status Availability</th>
                <th> Unit Status</th>
               <!-- <th>Sale Status</th>
                <th>Rent Status</th>
                <th>Owner</th>-->
                <th>Check CRM</th>
                <th>Unit History</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){  ?>
 <tr>
          <!--  <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td> -->
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php echo $rowsfds['unit_no']; ?></a></td>
                <td><?php echo $rowsfds['unit_booking_type']; ?></td>
               <!--  <td><?php //echo $rowsfds['unitcode']; ?></td> -->
                
                <td><?php echo $rowsfds['price']; ?></td>
                <td><?php  echo $rowsfds['unit_sale_price']; ?></td>
                <?php
                    if($rowsfds['net_amount_for_sale']>=$rowsfds['unit_sale_price']){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if($rowsfds['net_amount_for_rent']>=$rowsfds['price']){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }


                 ?>
               <!--  <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td> -->
                <td><?php echo $rowsfds['r_contract_to']; ?></td>
                <td><?php echo $rowsfds['gd']; ?></td>
                 <td><?php  ?></td>
                <td><?php //echo $rowsfds['price']; ?></td>
               
                <td>
                  <?php 
                    if($rowsfds['unit_availability']=='available_for_sale'){
                      echo 'Available for Sale';
                  }elseif($rowsfds['unit_availability']=='available_for_rent'){
                    echo 'Available for Rent';
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo 'Available for Sale Sale or Rent';
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo 'Unavilable';
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo 'Under Maintanance';
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo 'Under Construction';
                  }elseif($rowsfds['unit_availability']=='booked'){
                    echo 'Tenanted';
                  }  ?>
                
              </td>
               <td><?php if($rowsfds['status']=="0"){echo "DeActive";}else{echo "Active";} ?></td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>
              </tr>
             <!--  <tr>
           <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td>
                <td><a target="_blank" href="<?php //echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php// echo $rowsfds['unit_no']; ?></a></td>
                <td><?php //echo $rowsfds['unit_booking_type']; ?></td>
                <td><?php //echo $rowsfds['unitcode']; ?></td>
                
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php // echo $rowsfds['unit_sale_price']; ?></td>
                <?php
                  /*  if($rowsfds['net_amount_for_sale']>=$rowsfds['unit_sale_price']){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if($rowsfds['net_amount_for_rent']>=$rowsfds['price']){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }*/


                 ?>
                <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td>
                <td><?php //echo $rowsfds['unit_availability']; ?></td>
                <td><?php  ?></td>
                
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php //echo $rowsfds['unit_sale_price']; ?></td>
                <td>
                  <?php 
                  /*  if($rowsfds['unit_availability']=='available_for_sale'){
                      echo 'Available for Sale';
                  }elseif($rowsfds['unit_availability']=='available_for_rent'){
                    echo 'Available for Rent';
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo 'Available for Sale Sale or Rent';
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo 'Unavilable';
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo 'Under Maintanance';
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo 'Under Construction';
                  }elseif($rowsfds['unit_availability']=='booked'){
                    echo 'Tenanted';
                  } */ ?>
                
              </td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php //echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>
              </tr> -->

            <?php $i++; } ?>
            </tbody>
          </table>
        <script type="text/javascript">
              var tablelead=$('.checknowunitpopup').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
        </script>
        