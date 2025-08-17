<?php
session_start(); 
require_once 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hãng</title>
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

<!--Bắt đầu slide-->  
<div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>
  
  <!-- The slideshow/carousel -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../images/hinh1.png"  class="d-block" style="width:100vw;height:60vh">
    </div>
    <div class="carousel-item">
      <img src="../images/hinh2.png"  class="d-block" style="width:100vw;height:60vh">
    </div>
    <div class="carousel-item">
      <img src="../images/hinh3.png"  class="d-block" style="width:100vw;height:60vh">
    </div>
  </div>
  
  <!-- Left and right controls/icons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
  <!--Kết thúc slide-->  
  <!-- Bắt đầu sản phẩm -->
  <div  class="hang" >
  <a href="index.php" class="mt-3 btn btn-light text-dark btn-lg" style="height:60px;width:100px;padding-top:14px;">Tất cả</a>
  <?php
$hangdt=mysqli_query($conn,"select * from hang_dt");
     while($row=mysqli_fetch_array($hangdt))
          {?>
          <a href="Hang.php?MaHang=<?php echo $row['MaHang']?>" class="mt-3 btn btn-light text-dark btn-lg"><img style="max-width:100%;height:40px;width:100px;" src="../imagesHang/<?php echo $row['image']?>"></a>
  <?php ;}
          ?>
  </div>
  </div>

  
 <div class="headline">
  <?php
  $tenhang=mysqli_query($conn,"select * from hang_dt where MaHang='".$_GET['MaHang']."'");
 while($row=mysqli_fetch_array($tenhang))
          {
      echo "  <h3 class='h3 mt-5'>".$row['TenHang']."</h3>";
          }
          ?>
</div>

</div>
<div class="container ">

<ul class="product p-5 "> 
<?php
  $item_per_page=!empty($_GET["per_page"])?$_GET["per_page"]:12;
  $currrent_page=!empty($_GET["page"])? $_GET["page"]:1;
  $offset=($currrent_page-1)*$item_per_page;
  $dienthoai=mysqli_query($conn,"select * from dienthoai  where MaHang='".$_GET['MaHang']."' order by MaDT desc limit ".$item_per_page." offset ".$offset);
  $totalRecord=mysqli_query($conn,"select * from dienthoai where MaHang='".$_GET['MaHang']."'");
  $totalRecord=$totalRecord ->num_rows;
  $totalPages=ceil($totalRecord/$item_per_page);

  while($row=mysqli_fetch_array($dienthoai))
  {
  $Gia=number_format($row['Gia'],0, ',','.');
  echo "<li>
    <div class='product-item card ' style='background:#33CCCC'>
      <div class='product-top ' >
        <a href='ChiTietDienThoai.php?MaDT=".$row['MaDT']."' 'class='product-thumb'>
          <img style='height:40%;width:100%' src='../imagesDT/".$row['Image']."'>
      </a>
      <a href='ChiTietDienThoai.php?MaDT=".$row['MaDT']."' class='buy-now'><i class='fa-solid fa-eye'></i></a>
      <!-- Mua ngay -->
      </div>
      <div class='product-info'>
      <div  class='product-name text-center'>".$row['TenDT']."</div>
      <div class='product-price text-center text-danger'><strong>".$Gia."<u>đ</u></strong></div>
    </div>
  </div>
</li>";
  }
?>
</ul>
</div>
  <!-- Kết thúc sản phẩm-->
<!-- Bắt đầu phân trang -->
<div class="container mt-3 ">
  
  <ul class="pagination pagination-lg"  style=" justify-content: center;">
   <?php
  //Trang đầu  
   if($currrent_page>1)
   {
    $dau=1;
    echo "<li class='page-item'><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=$item_per_page&page=$dau'><i class='fa-solid fa-backward'></i></a></li>";
   }
   //Trang lùi
   if($currrent_page>1)
   {
    $lui=$currrent_page-1;
    echo "<li class='page-item'><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=$item_per_page&page=$lui'><i class='fa-solid fa-arrow-left'></i></a></li>";
   }
   //Phân trang
   for($num=1;$num<=$totalPages;$num++)
   {
    if($num!=$currrent_page){
    if($num>$currrent_page-4 &&$num< $currrent_page+4)
    echo "<li class='page-item '><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=12&page=$num'>$num</a></li>";
    }
    else
    echo "<li class='page-item  active'><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=12&page=$num'>$num</a></li>";
    
   }
   //Trang tới
   if($currrent_page<$totalPages-1)
   {
    $toi=$currrent_page+1;
    echo "<li class='page-item'><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=$item_per_page&page=$toi'><i class='fa-solid fa-arrow-right'></i></a></li>";
   }
   //Trang cuối
   if($currrent_page<$totalPages-2)
   {
    $cuoi=$totalPages;
    echo "<li class='page-item'><a class='page-link' href='?MaHang=".$_GET['MaHang']."&per_page=$item_per_page&page=$cuoi'><i class='fa-solid fa-forward'></i></a></li>";
 }
    ?>
  </ul>
</div>
<!-- Kết thức phân trang -->
<!-- Bắt đầu tin tức -->
<hr>
<div class="headline">
  <h3 class=" h3 ">Tin tức công nghệ mới nhất</h3>
  </div>
  <div class="container mt-2">
    <div class="row">
    <?php  
  $tintuc=mysqli_query($conn,"select * from tintuc order by id desc limit 4");
  
  while($row=mysqli_fetch_array($tintuc))
  {
    
    echo "<div  class='col-sm-3 '>
    <p><a class='text-dark' href='NoiDungVeTinTuc.php?ID=".$row['ID']."'><img class='tt border border-dark' src='../imagesTT/".$row['Image']."'></a></p>
    <a style='text-decoration: none;' class='text-dark' href='NoiDungVeTinTuc.php?ID=".$row['ID']."'><h6>".$row['TieuDe']."</h6></a>
    </div>";
  }
  ?>
      
    </div>
</div>
<br>
 

<!-- Kết thúc tin tức -->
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