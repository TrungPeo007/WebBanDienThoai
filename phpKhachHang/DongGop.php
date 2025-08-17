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
    <title>Đóng góp</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
  <script src="../js/bootstrap.bundle.min.js"></script>
  <link href="../css/all.min.css"  rel="stylesheet">
  <script src="../js/all.min.js"></script>
    <link href="../css/style.css" rel="stylesheet">

  
</head>
<body>
    <!--bắt đầu header-->  

   
    <div class="container-fluid ">
  <div class="row">
    <div class="col-sm-10 p-3  " style="background:#33FFFF">
    <a class="navbar-brand" href="index.php">
            <span style="font-size:40px;"><strong>HT Mobile</strong></span>
          </a>
    </div>
    <div style="font-size:30px;background:#33FFFF;" class="col-sm-2 p-3 text-danger" ><span >Liên hệ</span>
    <br>
              <span style="font-size:40px;"  class="text-dark fs-5 mb-0">012 345 6789</span>
  </div>
</div>
</div>


<div class="container-fluid ">
  <div class="row">
    <div class="col-sm-7 " style="background:#33CCCC">
    <nav class="navbar navbar-expand-sm  ">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
        <li class="nav-item active">
          <a class="nav-link text-dark " href="index.php" style="font-size: 25px;">Trang chủ</a>
        </li>
        <li class="nav-item dropdown ">
          <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" style="font-size: 25px;">Các Hãng</a>
          <ul class="dropdown-menu">
          <?php  
           $hangdt=mysqli_query($conn,"select * from hang_dt");
           while($row=mysqli_fetch_array($hangdt))
          {
             echo "<li><a class='dropdown-item text-dark' href='Hang.php?MaHang=".$row['MaHang']."'>".$row['TenHang']."</a></li>";
           }?>
            
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark " href="tintuc.php" style="font-size: 25px;">Tin tức</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark " href="GioHang.php" style="font-size: 25px;"><span><i class="fa-solid fa-cart-shopping "></i></span> Giỏ hàng</a>
        </li>  
        <li class="nav-item">
          <a class="nav-link text-dark " href="DongGop.php" style="font-size: 25px;">Góp ý</a>
        </li>
        </ul>
      
      
    </div>
    </nav>
    </div>

    <div class="col-sm-5 p-3 text-white" style="background:#33CCCC">
       <form action="TimSanPham.php" class="search" method="get">
           <input  type="text" class="searchTerm"  name="TenDT"  placeholder="Tìm sản phẩm ?" >
           <button  type="submit" class="searchButton">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </form>
      </div>
  </div>
</div>

<!--Kết thúc header--> 
<!-- Bắt đầu đóng góp -->
<?php 
$ten="";
$sdt="";
$email="";
$donggop="";
$errten="";
$errsdt="";
$erremail="";
$errdg="";
if(isset($_POST['Gui']))
{

    $ten=$_POST['ten'];
    $sdt=$_POST['sdt'];
    $email=$_POST['email'];
    $donggop=$_POST['donggop'];
    date_default_timezone_set("Asia/Ho_Chi_Minh");
    if(empty($ten))
        {
          $errten="<style>.t1{border:1px solid red;}</style>
          Vui lòng điền họ tên!!";
        }
        elseif(empty($sdt))
        {
          $errsdt= "<style>.t2{border:1px solid red;}</style>  
          Vui lòng điền số điện thoại!!";
        }
        elseif(!preg_match($a=" /^[0-9]{10,11}$/ ",$sdt))
        {
          $errsdt= "<style>.t2{border:1px solid red;}</style>  
          Quý khách kiểm tra lại số điện thoại!!";
        }
        elseif(empty($email))
        {
          $erremail="<style>.t3{border:1px solid red;}</style>  
          Vui lòng điền email!!";
        }
        elseif(!preg_match("/^([a-zA-Z0-9])+([a-zA-Z0-9\._-])*@([a-zA-Z0-9_-])+\.[A-Za-z]{2,6}$/ " ,$email))
        {
          $erremail= "<style>.t3{border:1px solid red;}</style>  
          Quý khách kiểm tra lại định dạng email!!";
        }
        elseif(empty($donggop))
        {
          $errdg= "<style>.t4{border:1px solid red;}</style>  
          Vui lòng điền đóng góp!!";
        }
         else
        {
        $Them=mysqli_query($conn,"INSERT INTO `donggop`(`ID`, `HoTen`, `SDT`, `Email`, `DongGop`, `NgayDG`) VALUES ( Null,'".$ten."','".$sdt."','".$email."','".$donggop."','".date("d/m/Y H:i:s")."')");
        echo "<script>window.location='index.php';alert('Cám ơn quý khách đã đóng góp ý kiến.');</script>";
         }

} 
?>

<div class="headline">
  <h3 class=" h3 mt-5">Đóng góp ý kiến</h3>
</div>
<form method="POST">
<div class="container text-center p-3">
   <p><input type="text" id=""  class="t1" style="height:40px;width:40%;" name="ten" value="<?php echo $ten;?>" placeholder="Họ tên (bắt buộc)"></p>
   <p class="text-danger"><?php echo $errten;?></p>
  <p> <input maxlength="11" type="text" id="" class="t2" style="height:40px;width:40%;" name="sdt" value="<?php echo $sdt;?>" placeholder="Số điện thoại (bắt buộc)"></p>
  <p class="text-danger"><?php echo $errsdt;?></p>
  <p> <input  type="text" id="" class="t3" style="height:40px;width:40%;" name="email" value="<?php echo $email;?>" placeholder="Email (bắt buộc)"></p>
  <p class="text-danger"><?php echo $erremail;?></p>
  <p> <textarea  rows="5" style="width:40%;" name="donggop" class="t4" value="<?php echo $donggop;?>" id="textarea" placeholder="Đóng góp ý kiến (bắt buộc) "></textarea></p>
  <p class="text-danger"><?php echo $errdg;?></p>
  <p>Đóng góp lúc: <span><?php date_default_timezone_set("Asia/Ho_Chi_Minh");echo date("d/m/Y H:i:s");?><span></p>
  <p > <input type="submit" name="Gui" class='btn btn-light' value="Gửi ngay"></p>
  </div>  

</form>
</br>
<!--Kết thúc đóng góp -->

  <!-- Bắt đầu footer -->
<div class="container-fuild">
  <div class="row">
  <div class="col-sm-3 p-5 " style="background:#33CCCC">
    <h5>Thông tin về cửa hàng</h5>
    <hr >
 <span> <i class="fa fa-map-marker" ></i> 122 Hoàng Văn thụ,Tp.HCM</span> 
<hr >
 <span><i class="fa fa-phone"></i> 012 345 6789</span> 
<hr class="">
 <span> <i class="fa fa-envelope"></i> htmobile@gmail.com</span> 
</div>
<div class="col-sm-6 p-3  " style="background:#33CCCC">
  <h1 class="text-center"><strong>HT Mobile</strong></h1>
  <p class="text-center">Nơi bạn có thể sở hữu được 1 chiếc điện thoại ưng ý với </p>
    <p class="text-center">đa dạng mẫu mã và giá tiền phù hợp.</p>
</div>
<div class="col-sm-3 p-5  " style="background:#33CCCC">
<h4 class="text-center"> Giờ mở cửa</h4>
<p class="text-center"> Mỗi ngày</p>
<p class="text-center"> 10h00 sáng - 10h00 tối</p>
</div>
  </div>
</div>

  <!-- Kết thúc footer -->

</body>
</html>