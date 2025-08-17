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
    <title>Đơn hàng</title>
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
<!-- Bắt đấu đóng góp -->
<div class="container border mt-3">
  <h1>Danh sách các đóng góp ý kiến từ khách hàng</h1>
  <hr>


<div class=" mt-2 text-center ">
<table width="1100">
    <tr>
      <th width="60">Họ tên</th>
      <th width="130" >SĐT</th>
  
      <th width="150" >Email</th>
      <th width="133" >Lời đóng góp ý kiến</th>
      <th width="116" >Vào lúc</th>
      <th width="60">Xóa</th>
    </tr>
    <?php
     $search2=isset($_GET['HoTen'])?$_GET['HoTen']:"";
     $search=isset($_GET['NgayMua'])?$_GET['NgayMua']:"";
   
     $item_per_page=!empty($_GET["per_page"])?$_GET["per_page"]:10;
     $currrent_page=!empty($_GET["page"])? $_GET["page"]:1;
     $offset=($currrent_page-1)*$item_per_page;
  
        $DongGop=mysqli_query($conn,"select * from donggop order by ID  desc limit ".$item_per_page." offset ".$offset);
        $totalRecord=mysqli_query($conn,"select * from donggop ");
     $totalRecord=$totalRecord->num_rows;
     $totalPages=ceil($totalRecord/$item_per_page);
      while($row=mysqli_fetch_array($DongGop))
      {
        echo "<tr>
          <td  >".$row['HoTen']."</td>
          <td >".$row['SDT']."</td>
          <td >".$row['Email']."</td>
          <td >".$row['DongGop']."</td>
          <td >".$row['NgayDG']."</td>";?>
          <td ><a onclick="return Del('<?php echo $row['HoTen']?>')" href="Xoa.php?id=<?php echo $row['ID']?>" class='text-dark' style='text-decoration:none'><strong>Xóa</strong></a></td>
        </tr>
      <?php ;}?>
        
    </table>
<!-- Thông báo khi xóa -->
<script>
      function Del(name){
        return confirm("Bạn có chắc chắn xóa đóng góp ý kiến từ "+name+" không ?");
      }
    </script>
    <!-- Kết thúc thông báo khi xóa -->
    <!-- Kết thúc thông báo khi xóa -->
<br>
</div>
</div>
<br>
<!-- kết thúc đóng góp -->
<!-- Bắt đầu phân trang -->
<div class="container mt-3 ">
  
  <ul class="pagination pagination-lg  "  style=" justify-content: center;">
   <?php
  //Trang đầu  
   if($currrent_page>1)
   {
    $dau=1;
    echo "<li class='page-item '><a class='page-link text-dark' href='?&per_page=$item_per_page&page=$dau'><i class='fa-solid fa-backward'></i></a></li>";
   }
   //Trang lùi
   if($currrent_page>1)
   {
    $lui=$currrent_page-1;
    echo "<li class='page-item'><a class='page-link text-dark' href='?&per_page=$item_per_page&page=$lui'><i class='fa-solid fa-arrow-left'></i></a></li>";
   }
   //Phân trang
   for($num=1;$num<=$totalPages;$num++)
   {
    if($num!=$currrent_page){
    if($num>$currrent_page-4 &&$num< $currrent_page+4)
    echo "<li class='page-item'><a class='page-link text-dark' href='?&per_page=10&page=$num'>$num</a></li>";
    }
    else
    echo "<li class='page-item  active'><a class='page-link text-dark' href='?&per_page=10&page=$num'>$num</a></li>";
   }
   //Trang tới
   if($currrent_page<$totalPages-1)
   {
    $toi=$currrent_page+1;
    echo "<li class='page-item'><a class='page-link text-dark' href='?&per_page=$item_per_page&page=$toi'><i class='fa-solid fa-arrow-right'></i></a></li>";
   }
   //Trang cuối
   if($currrent_page<$totalPages-2)
   {
    $cuoi=$totalPages;
    echo "<li class='page-item'><a class='page-link text-dark' href='?&per_page=$item_per_page&page=$cuoi'><i class='fa-solid fa-forward'></i></a></li>";
   }
    ?>
  </ul>
</div>
<!-- Kết thức phân trang -->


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