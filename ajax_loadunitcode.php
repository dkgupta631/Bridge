<?php 
include('config.php');
session_start();


  $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$_POST['build']."' and a.unit_booking_type='".$_POST['unittype']."' and a.building_floor_id='".$_POST['subdivision']."'");

//$empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . $_POST['build'] . "'",$link);
  //$emprow = mysql_fetch_array($empresult);
?>

 <select id="txtunitcode" name="txtunitcode">
          <option value="0">--Select Unit Code--</option>
          <?php while($rowunitcode= mysql_fetch_array($unitfields)){  ?>
   <option value="<?php echo $rowunitcode['unitcode']; ?>">
                            <?php echo $rowunitcode['unitcode']; ?>
                          </option>
        <?php } ?>
        </select>