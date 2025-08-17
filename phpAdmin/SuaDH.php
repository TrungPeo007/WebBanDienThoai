<?php 
session_start();
ob_start();
require_once 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa đơn hàng</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
  <script src="../js/bootstrap.bundle.min.js"></script>
  <link href="../css/all.min.css"  rel="stylesheet">
  <script src="../js/all.min.js"></script>
    <link href="../css/style2.css" rel="stylesheet">
</head>
<body>
    <!--bắt đầu header-->  

   
<div class="container-fluid ">
  <div class="row">
    <div class="col-sm-8 p-3 bg-secondary" >
    <a class="navbar-brand" href="index.php">
    <h1 style="font-size:30px;" class="text-white">QUẢN LÝ CỬA HÀNG ĐIỆN THOẠI</h1>
    <h1 style="font-size:30px;" class="text-white ">HT Mobile</h1>
          </a>
    </div>
    <div class="col-sm-4 p-3  bg-secondary" >
    <?php if(!empty($_SESSION["admin"]))
    {
      echo "<h1 style='font-size:30px;' class='text-dark'> Xin Chào <span class='text-danger'><b>"  ; ?><?php echo  $_SESSION["admin"]?> <?php echo "</b></span></h1>";
    }?>
   
    </div>
</div>
</div>

<?php if(!empty($_SESSION["admin"]))
{?>
 

<div class="container-fluid">
<div class="row ">
  <div class="bg-dark">
  <nav class="navbar navbar-expand-sm ">
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link  text-white" href="index.php" style="font-size: 20px;">Trang chủ</a>
      </li>
    <li class="nav-item">
        <a class="nav-link  text-white" href="SanPham.php" style="font-size: 20px;">Sản phẩm</a>
      </li>
      <li class="nav-item">
        <a class="nav-link  text-white" href="Hang.php" style="font-size: 20px;">Hãng</a>
      </li>  
 
      <li class="nav-item">
        <a class="nav-link  text-white" href="TinTuc.php" style="font-size: 20px;">Tin tức</a>
      </li>  
      <li class="nav-item">
        <a class="nav-link  text-white" href="DonHang.php" style="font-size: 20px;">Đơn hàng</a>
      </li> 
      <li class="nav-item">
        <a class="nav-link  text-white" href="DongGop.php" style="font-size: 20px;">Góp ý từ khách hàng</a>
      </li>  
      <?php   if(!empty($_SESSION["admin"]))
     {
      echo "<li class='nav-item'>";?>
        <script> function Logout(){
       return confirm("Bạn có muốn đăng xuất không ?");
     }</script>
        <a class="nav-link  text-white" onclick="return Logout()"  href="dangxuat.php" style="font-size: 20px;"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
     <?php ;}?>
      </li> 
     
    </ul>
  </div>
  </div>
</nav>
</div>
</div>
<!-- Kết thúc header -->
<!-- Bắt đầu thêm hãng -->
<?php 
$errEmail="";
$errSDT="";
if(isset($_POST['Sua']))
{
    $Email=$_POST['Email'];
    $SDT=$_POST['SDT'];
    $HoTen=$_POST['HoTen'];
    $DChi=$_POST['DiaChi'];
    $GhiChu=$_POST['GhiChu'];
  if(!preg_match("/^([a-zA-Z0-9])+([a-zA-Z0-9\._-])*@([a-zA-Z0-9_-])+\.[A-Za-z]{2,6}$/ " ,$Email))
    {
      $errEmail=" Không nhập đúng định dạng email!!";
    }
    elseif(!preg_match(" /^[0-9]{10,11}$/ ",$SDT))
    {
      $errSDT= "Vui lòng kiểm tra lại số điện thoại!!";
    }

    else
    {
        $Sua=mysqli_query($conn,"UPDATE `donhang` SET `HoTen`='$HoTen',`SDT`='$SDT',`Email`='$Email',`DiaChi`='$DChi',`GhiChu`='$GhiChu' WHERE `MaDH`=".$_GET['MaDH']);
        echo "<script>window.location='DonHang.php';alert('Sửa thành công.');</script>";
    }

  }
?>
<form action="" method="POST" enctype="multipart/form-data">
<div class="container border mt-3 ">
  <h1 >Sửa thông tin đơn hàng</h1>
  <hr>

  <div class="container">
  <?php
  $hang=mysqli_query($conn,"select * from donhang where MaDH=".$_GET['MaDH']);
  $row=mysqli_fetch_array($hang);?>
  <div class="form-group my-3">
    <label class="form-label">Họ Tên khách hàng: </label>
    <input type="text"  style="width:50%;" class="form-control"  name="HoTen"  value="<?php echo $row['HoTen']?>">
  </div>

  <div class="form-group my-3">
    <label class="form-label">Số điện thoại: </label>
    <input maxlength="11" type="text"  style="width:50%;" class="form-control"  name="SDT"  value="<?php echo $row['SDT']?>">
    <span class="text-danger"><?php echo $errSDT;?>
  </div>
  <div class="form-group my-3">
    <label class="form-label">Email: </label>
    <input type="text"  style="width:50%;" class="form-control"  name="Email"   value="<?php echo $row['Email']?>">
    <span class="text-danger"><?php echo $errEmail;?>
  </div>
  <div class="form-group my-3">
    <label class="form-label">Địa chỉ: </label>
    <input type="text"  style="width:50%;" class="form-control"  name="DiaChi"  value="<?php echo $row['DiaChi']?>">
  </div>
  <div class="form-group my-3">
    <label class="form-label">Ghi chú: </label>
    <textarea class="form-control"  rows="5"  style="width:50%;" name="GhiChu" ><?php echo $row['GhiChu'];?></textarea>
  </div>
     <p ><input class="btn btn-dark"  type="submit" name="Sua" value="Sửa ngay"></p>
</div>

</div>

</div>
</form>
<br>
<!-- Kêt thúc thêm sản phẩm -->
<!-- Khi Không đăng nhập -->
<?php ;}
else
{
  echo "<div class='container border mt-3 text-center p-5'>
  <h1>Bạn phải đăng nhập.Vui lòng đăng nhập <a href='dangnhap.php' class='text-primary' style='text-decoration:none'><strong>tại đây</strong></a>.</h1>
  </div>
  <br><br><br>";
}
?>
<!-- Kết thúc Khi Không đăng nhập -->
<!-- Bắt đầu footer -->

  <div class="container-fuild">
  <div class="row">
  <div class="col-sm-3 p-5 bg-dark text-white">
    <h5>Thông tin về cửa hàng</h5>
    <hr >
 <span> <i class="fa fa-map-marker " ></i> 122 Hoàng Văn thụ,Tp.HCM</span> 
<hr >
 <span><i class="fa fa-phone "></i> 012 345 6789</span> 
<hr class="">
 <span> <i class="fa fa-envelope "></i> htmobile@gmail.com</span> 
</div>
<div class="col-sm-6 p-3 bg-dark text-white" >
  <h1 class="text-center">HT mobile</h1>
  <p class="text-center">Nơi bạn có thể sở hữu được 1 chiếc điện thoại ưng ý với </p>
    <p class="text-center">đa dạng mẫu mã và giá tiền phù hợp.</p>
</div>
<div class="col-sm-3 p-5 text-white bg-dark" >
<h4 class="text-center"> Giờ mở cửa</h4>
<p class="text-center"> Mỗi ngày</p>
<p class="text-center"> 10h00 sáng - 10h00 tối</p>
</div>
  </div>
</div>

<!-- Kết thúc footer -->
</body>
</html>