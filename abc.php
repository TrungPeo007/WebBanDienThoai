<?php 
session_start();
 ob_start();
 include 'header.php';
 $buffer=ob_get_contents();
 ob_end_clean();
 $buffer=str_replace("TITLE","Thêm nhân viên",$buffer);
 echo $buffer;?>
<?php
$MANV="";
$TENNV="";
$PHAI="";
$SDT="";
$DIACHI="";
$EMAIL="";
$MK="";
$err="";
if(isset($_POST['a']))
{
$MANV=$_POST['MANV'];
$TENNV=$_POST['TENNV'];
$PHAI=$_POST['PHAI'];
$SDT=$_POST['SDT'];
$DIACHI=$_POST['DIACHI'];
$EMAIL=$_POST['EMAIL'];
$MK=$_POST['MK'];
$CAPBAC=$_POST['CAPBAC'];
$query= mysqli_query($conn,"SELECT * FROM nhanvien WHERE MANV ='".$MANV."'");
$query2= mysqli_query($conn,"SELECT * FROM nhanvien WHERE EMAIL ='".$EMAIL."'");
    if(empty($MANV) || empty($TENNV) || empty($SDT) || empty($DIACHI) ||empty($EMAIL) || empty($MK))
    {
      $err="Không được bỏ trống bất kì ô nào.";
    }
    elseif(mysqli_num_rows($query)>0)
    {
       $err="Mã này đã tồn tại, vui lòng chọn mã khác.";
    }
    elseif(!preg_match(" /^[0-9]{10,11}$/ ",$SDT))
    {
      $err= "Vui lòng nhập đúng định dạng số điện thoại.";
    }
    elseif(!preg_match("/^([a-zA-Z0-9])+([a-zA-Z0-9\._-])*@([a-zA-Z0-9_-])+\.[A-Za-z]{2,6}$/ " ,$EMAIL))
    {
      $err="Vui lòng định dạng đúng email.";
    }
    elseif(mysqli_num_rows($query2)>0)
    {
       $err="Email này đã tồn tại trong bảng nhân viên, vui lòng chọn cái khác.";
    }
    elseif($CAPBAC=="")
    {
      $err= "Vui lòng chọn cấp bậc.";
    }
    else
    {
      mysqli_query($conn,"INSERT INTO nhanvien values('$MANV','$TENNV','$PHAI','$SDT','$DIACHI','$EMAIL','$MK','$CAPBAC')");
      $_SESSION['success1']="Thêm thành công nhân viên <b>".$TENNV."</b>.";
     echo "<script>window.location='nhanvien.php';</script>";
    }
  } 
?>
    <div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Thêm thông tin nhân viên</h1>
        <div class="card mb-4 shadow border-0 rounded">
              <div class="card-header">
              <i class="fa-solid fa-circle-info"></i>
                    Form điền thông tin
                   </div>
       <form method="POST" >        
      <div class="card-body">
      <div id="erro"></div>
        <div class="row">
      <div class=" col-md-6 mb-3 mt-3">
    <label for="MANV" class="form-label">Mã NV:</label>
    <input maxlength="10" type="text" class="form-control" id="MANV" placeholder="Nhập mã nhân viên" name="MANV" 
    value="<?php echo $MANV;?>">
   
  </div>
  <div class=" col-md-6 mb-3 mt-3">
    <label for="TENNV" class="form-label">Tên NV:</label>
    <input maxlength="50" type="text" class="form-control" id="TENNV" placeholder="Nhập tên nhân viên" name="TENNV"
    value="<?php echo $TENNV;?>">
  </div>

  <div class=" col-md-6 mb-3 mt-5 ">
  <label  class="form-label">Phái:</label>
  <div class="form-check form-check-inline">
      <input type="radio" class="form-check-input" id="radio1" name="PHAI" value="1"  checked>
      <label class="form-check-label" for="radio1">Nam</label>
    </div>

    <div class="form-check form-check-inline">
      <input type="radio" class="form-check-input" id="radio2" name="PHAI" value="0">
      <label class="form-check-label" for="radio2">Nữ</label>
    </div>
  </div>

  <div class=" col-md-6 mb-3 mt-3">
    <label for="SDT" class="form-label">Số điện thoại:</label>
    <input maxlength="11" type="text" min="0" class="form-control" id="SDT" placeholder="Nhập Số điện thoại" name="SDT"
    value="<?php echo $SDT;?>">
  </div>

  <div class=" col-md-6 mb-3 mt-3">
    <label for="DIACHI" class="form-label">Địa chỉ:</label>
    <input  type="text" class="form-control" id="DIACHI" placeholder="Nhập địa chỉ" name="DIACHI"
    value="<?php echo $DIACHI;?>">
  </div>

  <div class=" col-md-6 mb-3 mt-3">
    <label for="EMAIL" class="form-label">Email:</label>
    <input  type="text" class="form-control" id="EMAIL" placeholder="Nhập email" name="EMAIL"
    value="<?php echo $EMAIL;?>">
  </div>

  <div class=" col-md-6 mb-3 mt-3">
    <label for="MK" class="form-label">Mật khẩu:</label>
    <input maxlength="20" type="text" class="form-control" id="MK" placeholder="Nhập mật khẩu" name="MK"
    value="<?php echo $MK;?>">
  </div>

  <div class=" col-md-6 mb-3 mt-3">
  <label for="CAPBAC" class="form-label">Cấp bậc:</label>
    <select class="form-select" id="CAPBAC" name="CAPBAC"> 
      <option value="">Chọn cấp bậc</option>
     <option value="1">Admin</option>
     <option value="0">Nhân viên</option>
    </select>
  </div>
  <div class=" col-md-12 mb-3 mt-3 ">
  <a href="nhanvien.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
 <button type="button" id="sub" name="sub" class="btn btn-dark"><i class="fa-solid fa-floppy-disk"></i> Lưu ngay</button>
  </div>
   </div>
    </div>
    </form> 
    </div>
    </div>
<script>
$('#sub').on('click',function(){
  var MANV=$('#MANV').val();
  var TENNV=$('#TENNV').val();
  var SDT=$('#SDT').val();
  var DIACHI=$('#DIACHI').val();
  var EMAIL=$('#EMAIL').val();
  var MK=$('#MK').val();
  var CAPBAC=$('#CAPBAC').val();
  if(MANV==''||TENNV==''||SDT==''||DIACHI==''||EMAIL==''||MK==''){
    $('#erro').show().html("<div class='alert alert-danger alert-dismissible fade show mt-3'><button type='button' class='btn-close' data-bs-dismiss='alert'></button><strong>Cảnh báo!</strong> Không được bỏ trống.</div>"); 
  }
  else if(CAPBAC==''){
    $('#erro').show().html("<div class='alert alert-danger alert-dismissible fade show mt-3'><button type='button' class='btn-close' data-bs-dismiss='alert'></button><strong>Cảnh báo!</strong> Vui lòng chọn cấp bậc.</div>"); 
  }
  else{
    $.ajax({
      url:"themNV.php",
      method:"POST",
      data:{MANV:MANV,TENNV:TENNV,SDT:SDT,DIACHI:DIACHI,EMAIL:EMAIL,MK:MK,CAPBAC:CAPBAC},
      
    })
  }
 });

</script>
<?php include 'footer.php';?>