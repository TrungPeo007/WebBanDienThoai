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
    <title>Trang chủ</title>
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
<!-- Bắt đấu thống kê -->
<div class="container border mt-3 text-center">
  <h1>Trang chủ</h1>
  <hr>
<div class="container">
<div class="row">
    <div class="col-4 ">
        <div class="card mt-3 bg-primary" >
        <h3 >Tổng sản phẩm</h3>
    
    <?php $SP=mysqli_query($conn,"select count(*) as SL from dienthoai"); 
   $row=mysqli_fetch_array($SP);
   echo "<h1 class='mt-3'>".$row['SL']."</h1>";?>
  </div>
</div>
    <div class="col-4">
    <div class="card mt-3 bg-info" >
        <h3 >Tổng hãng điện thoại</h3>
    
    <?php $Hang=mysqli_query($conn,"select count(*) as SL from hang_dt"); 
   $row=mysqli_fetch_array($Hang);
   echo "<h1 class='mt-3'>".$row['SL']."</h1>";?>
  </div>
    </div>
    <div class="col-4">
    <div class="card mt-3 bg-success" >
        <h3 >Tổng bài tin tức</h3>
    
    <?php $tintuc=mysqli_query($conn,"select count(*) as SL from tintuc"); 
   $row=mysqli_fetch_array($tintuc);
   echo "<h1 class='mt-3'>".$row['SL']."</h1>";?>
  </div>
</div>
<div class="col-4">
    <div class="card mt-3 bg-warning" >
        <h3 >Tổng đơn hàng</h3>
    
    <?php $DH=mysqli_query($conn,"select count(*) as SL from donhang"); 
   $row=mysqli_fetch_array($DH);
   echo "<h1 class='mt-3'>".$row['SL']."</h1>";?>
  </div>
</div>
<div class="col-4">
    <div class="card mt-3 bg-danger" >
        <h3 >Tổng doanh thu</h3>
    
    <?php $Tong=mysqli_query($conn,"select sum(TongTien) as TongTien from donhang"); 
   $row=mysqli_fetch_array($Tong);
   echo "<h1 class='mt-3'>".number_format($row['TongTien'],0,',','.')."<u>đ</u></h1>";?>
  </div>
</div>
<div class="col-4">
    <div class="card mt-3 bg-secondary" >
        <h3 >Tổng góp ý từ khách hàng</h3>
    
    <?php $SP=mysqli_query($conn,"select count(*) as SL from donggop"); 
   $row=mysqli_fetch_array($SP);
   echo "<h1 class='mt-3'>".$row['SL']."</h1>";?>
  </div>
</div>
</div>
</div>
<br>
</div>
<br>


<!-- kết thúc thống kê -->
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