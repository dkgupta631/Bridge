<?php 
/*session_start();
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}
else
{
  
}*/

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info");

$allBuildings=array();
while($build=mysql_fetch_object($getallBuilding))
{
  
  $allBuildings[]=$build;
}
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
.mySlides {display:none;}

</style>
<div id="content">
<br>
<div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>



<div class="col-md-12" style="background: white;">

 <h4 style="font-weight:600;">Employee Details:</h4></br>
 
 
 
  <?php
        $empid=$_GET['id'];
        $result = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt where mt.member_id = e.e_designation and e.eid=$empid",$link);
        while($row = mysql_fetch_array($result)){
         
        
   
   echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="152"><b>Employee Name : </b></td>
        <td width="141">'.$row['e_name'].'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Email : </b></td>
        <td width="148">'.$row['e_email'].'</td>
      </tr>
      <tr>
        <td><b>Designation : </b></td>
        <td>'.$row['member_type'].'</td>
        <td>&nbsp;</td>
        <td><b>Contact : </b></td>
        <td>'.$row['e_contact'].'</td>
      </tr>
      
    </thead></table>';




    } ?>

 <h4 style="font-weight:600;">Add Entity</h4></br>

  <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
    <br>
 <div class="row" align="center">
        <div class="col-lg-1 col-xs-7" >
        </div>
         <div class="col-lg-3 col-xs-7" >
          
          <label>
            Complex
          </label>

          <select name="buildingid" id="buildingselect" class="customclassforinput" >
            <option value="">
              All Complex
            </option>
            <?php foreach($allBuildings as $buildinga){ ?>
              <option value="<?php echo $buildinga->bldid ?>" >
                <?php echo $buildinga->name ?>
              </option>
          <?php } ?>
          </select>
         </div>
         <div class="col-lg-3 col-xs-7">
          <label>
            Subdivision
          </label >
          <span id="">
          <select id="floorselect" name="floorid" class="customclassforinput"  >
            <option value="">
              All Subdivision
            </option>
            <?php echo $html; ?>
          </select>
        </span>
         </div>
         <div class="col-lg-3 col-xs-7">
          <label>
            Unit
          </label >
          <span id="">
          <select id="unitselect" name="unitid" class="customclassforinput" onchange="searchresults();">
            <option value="">
              All Unit
            </option>
            <?php echo $html; ?>
          </select>
        </span>
         </div>
         </div>
         <br>
         <br>
         <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Complex</th>
                    <th>Sub Division</th>
                     <th>Unit</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * FROM tbl_add_member_type order by member_id ASC ",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['member_type']; ?></td>
           <td><?php echo $row['member_type']; ?></td>
            <td><?php echo $row['member_type']; ?></td>
                    <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onclick="$('#employee_view_<?php echo $row['member_id']; ?>').modal('show');" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/member_type_setup.php?spid=<?php echo $row['member_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['member_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                      <div id="employee_view_<?php echo $row['member_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header orange_header">
                              <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                              <h3 class="modal-title"><?php echo $_data['text_8'];?></h3>
                            </div>
                            <div class="modal-body model_view" align="center">&nbsp;
                              <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $station_logo;  ?>" />--></div>
                              <div class="model_title"><?php //echo $row['station_name']; ?></div>
                            </div>
                            <div class="modal-body">
                              <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                              <div class="row">
                                <div class="col-xs-12 jaz">
                                    
                                    <table class="table tablcss">
    <tbody>
       
     <tr><td>
         
                                     <b><?php echo $_data['text_3'];?> :</b></td>
                                     <td><?php echo $row['member_type']; ?> </td> </tr>
                                     
                              
    </tbody>
  </table>       
                                     
                                     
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
  </div>

  </div> 
  

        
</div>
         
                   <div class="col-sm-12 " style="background: white;">
   
 </div>
<div class="clearfix"></div>
<script>
function myFunction() {
    window.print();
}
</script>
   


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
    <script type="text/javascript">
     var doc = new jsPDF();
var specialElementHandlers = {
    '#editor': function (element, renderer) {
        return true;
    }
};

$('#cmd').click(function () {   
    doc.fromHTML($('#content').html(), 15, 15, {
        'width': 170,
            'elementHandlers': specialElementHandlers
    });
    doc.save('sample-file.pdf');
});

$(document).ready(function(){
        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
       // alert(buildid);
        // var buildid=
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

  $(function(){
    var x = document.getElementById("imgdiv");
     x.style.display = "none";
  })
  function showimages() {
  var x = document.getElementById("imgdiv");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}
// This code is collected but useful, click below to jsfiddle link.

    </script>
<script>
var slideIndex = 1;
showDivs(slideIndex);

function plusDivs(n) {
  showDivs(slideIndex += n);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  if (n > x.length) {slideIndex = 1}
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";  
  }
  x[slideIndex-1].style.display = "block";  
}
</script>


<?php include('../footer.php'); ?>
