<?php include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && $_GET['id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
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

  $sqlx= "DELETE FROM `tbl_visitor` WHERE vid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_15'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_17'];
}
?>
<!-- Content Header (Page header) -->

<style>

.qr-code{
    border-top: 0.5rem solid #8F8073;
    border-right: 0.5rem solid #8F8073;
    border-bottom: 1rem solid #8F8073;
    border-radius: 0.5rem;
    border-bottom-left-radius: 0.5rem;
    border-bottom-right-radius: 0.5rem;
    border-left: 0.5rem solid #8F8073;
    /*background-color: #8F8073;*/
}
.qr-code button{
    display: flex;
    justify-content: center;
    background-color: #8F8073;
    font-family: 'Poppins', sans-serif;
    /*color: #EAE6E5;*/
    border: none;
    outline: none;
    width: 100%; 
    height: 100%; 
    margin-top: 1rem;
}
.qr-code button a{
    width: 100%;
    height: 100%;
    text-decoration: none;
    /*color: #EAE6E5;*/
}


</style>
<section class="content-header">
  <h1><?php echo $_data['text_1_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
  <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_1_1'];?></li>
  </ol>
  
     <div class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>visitor/addvisitor.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['text_18'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_1_1'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="visitorlist classforfilterserach">
          <div class="form-group">
            <input placeholder="Unit" type="text" id="unitsearchvisitor" name="unitsearchvisitor">
          </div>
        </div>
        <table class="table visitortablielist table-bordered table-striped dt-responsive">
          <thead>
            <tr>
        <th><?php echo $_data['text_11'];?></th>
              <th><?php echo $_data['text_5'];?></th>
              <th><?php echo $_data['text_6'];?></th>
              <th><?php echo $_data['text_7'];?></th>
              <th><?php echo $_data['text_8'];?></th>
              <th><?php echo $_data['text_9'];?></th>
              <th><?php echo $_data['text_13'];?></th>
              <th><?php echo $_data['text_14'];?></th>
        <th>Closed</th>
        <th>&nbsp;</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $result = mysql_query("Select *,fr.floor_no,u.unit_no from tbl_visitor v left join tbl_add_floor fr on fr.fid = v.floor_id left join tbl_add_unit u on u.uid = v.unit_id where v.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . " order by fr.fid desc",$link);

        // echo "Select *,fr.floor_no,u.unit_no from tbl_visitor v left join tbl_add_floor fr on fr.fid = v.floor_id left join tbl_add_unit u on u.uid = v.unit_id where v.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . " order by fr.fid desc";die();
        while($row = mysql_fetch_array($result)){
        
        $data_qr = 'Guest Name: '. $row['name'] .'\n'. 'Unit No: ' .$row['unit_id'] / '\n' . 'Complex: '. $row['complex_id']. '\n' . 'Check In Date: '. $row['issue_date'].
        '\n' . 'Checkout Date'. $row['to_date'];
        // echo $data_qr; die();
        ?>
            <tr>
        <td><?php echo $row['unit_no']; ?></td>
              <td><?php echo $row['issue_date']; ?></td>
              <td><?php echo $row['name']; ?></td>
              <td><?php echo $row['mobile']; ?></td>
              <td><?php echo $row['address']; ?></td>
              <td><?php echo $row['floor_no']; ?></td>
              <td><?php echo $row['intime']; ?></td>
              <td><?php echo $row['outtime']; ?></td>
        <td><?php echo ucwords($row['closed']); ?></td>
              <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>visitor/addvisitor.php?id=<?php echo $row['vid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteFloor(<?php echo $row['vid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a> 
              <a href="#qrCode" onclick="generate('<?php echo $data_qr; ?>')" class="btn btn-info"><i class="fa fa-eye" data-toggle="modal" data-target="#exampleModalCenter"></i></a>
              </td>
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


<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Qr Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="qr-code" style="display: none;"></div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="clearQr()">Close</button>
        <!--<button type="button" class="btn btn-primary" >Save changes</button>-->
      </div>
    </div>
  </div>
</div>


<!-- /.row -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script type="text/javascript">
let qr_code_element = document.querySelector(".qr-code");

function clearQr(){
    // alert(document.querySelector(".qr-code").innerHTML)
    document.querySelector(".qr-code").innerHTML = '';
    // 
}
function generate(user_input) {
    // alert(user_input)
  qr_code_element.style = "";
  clearQr();
  var qrcode = new QRCode(qr_code_element, {
    text: user_input,
    width: 180, //128
    height: 180,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
  });

  let download = document.createElement("button");
  qr_code_element.appendChild(download);

  let download_link = document.createElement("a");
  download_link.setAttribute("download", "qr_code.png");
  download_link.innerHTML = `Download <i class="fa fa-download"></i>`;

  download.appendChild(download_link);

  let qr_code_img = document.querySelector(".qr-code img");
  let qr_code_canvas = document.querySelector("canvas");

  if (qr_code_img.getAttribute("src") == null) {
    setTimeout(() => {
      download_link.setAttribute("href", `${qr_code_canvas.toDataURL()}`);
    }, 300);
  } else {
    setTimeout(() => {
      download_link.setAttribute("href", `${qr_code_img.getAttribute("src")}`);
    }, 300);
  }
}

function deleteFloor(Id){
    var iAnswer = confirm("Are you sure you want to delete this Visitor ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>visitor/visitorlist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);


var tablevisitorlist=$('.visitortablielist').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#unitsearchvisitor').on( 'keyup', function () {
    tablevisitorlist
        .columns( 0 )
        .search( this.value )
        .draw();
} );




});
</script>
<?php include('../footer.php'); ?>