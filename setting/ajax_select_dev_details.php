<?php
include('../config.php');

$result_devs = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin  WHERE tbl_add_admin.aid = '".$_POST['developer_id']."'",$link);
$dev_dets=array();
$row=mysql_fetch_object($result_devs);

$all_complex='<option value=""> Select Complex </option>';
$result = mysql_query("SELECT b.*,b.name as complexname FROM tbl_add_building_info AS b WHERE b.ownername = '".$_POST['developer_id']."'");

while($res = mysql_fetch_array($result)){
	if(isset($_POST['complex']) && $_POST['complex'] == $res['bldid']) {
		$all_complex.= '<option selected value="'.$res['bldid'].'"> '.$res['complexname'].' </option>';
	} else {
		$all_complex.= '<option value="'.$res['bldid'].'"> '.$res['complexname'].' </option>';
	}
}

$row->{'complex'} = $all_complex;

echo json_encode($row);
?>
