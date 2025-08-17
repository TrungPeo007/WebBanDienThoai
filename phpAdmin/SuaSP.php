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
    <title>Sửa sản phẩm</title>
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
<!-- Bắt đầu sửa sản phẩm -->
<?php 
$img="";
 $TenDT="";
 $Chip="";
 $Ram="";
 $Hang="";
 $Rom="";
 $Pin="";
 $Gia="";
 $errHinh="";
$errGia="";

if(isset($_POST['Sua']))
{
  $image=($_FILES['image']['name']);

    $TenDT=$_POST['TenDT'];
    $Hang=$_POST['MaHang'];
    $Chip=$_POST['Chip'];
    $Ram=$_POST['Ram'];
    $Rom=$_POST['Rom'];
    $Pin=$_POST['Pin'];
    $Gia=$_POST['Gia'];
    $target_dir="imagesDT/";
    $target_file=$target_dir.$image;

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check == false) {
        $errHinh=  "File này không phải hình!!.";
        
        }
       
      
        elseif(!preg_match($a=" /^[0-9]{0,}$/ ",$Gia))
        {
          $errGia= "<style>.t2{border:1px solid red;}</style>  
          Quý khách kiểm tra lại số điện thoại!!";
        }
    else
    {
        $Sua=mysqli_query($conn,"UPDATE dienthoai SET Image='$image',TenDT='$TenDT',Chip='$Chip',MaHang='$Hang',Ram='$Ram',Rom='$Rom',Pin='$Pin',Gia=$Gia WHERE MaDT=".$_GET['MaDT']);
        move_uploaded_file($_SERVER['DOCUMENT_ROOT'].$_FILES['image']['tmp_name'],$target_file);
        echo "<script>window.location='SanPham.php';alert('Sửa thành công.');</script>";
    }

} 
?>
<form action="" method="POST" enctype="multipart/form-data">
<div class="container border mt-3 ">
  <h1 >Sửa sản phẩm</h1>
  <hr>

<div class="container">
<?php $sanpham=mysqli_query($conn,"select * from dienthoai as a inner join hang_dt as b on a.MaHang=b.MaHang where a.MaDT=".$_GET['MaDT']);
$row=mysqli_fetch_array($sanpham);
 ?>
<div class="form-group ">
    <label class="form-label">Ảnh sản phẩm: <span class="text-danger">Phải lấy hình ảnh từ folder 'imagesDT'.</span></label>
    <input type="file" style="width:50%;" class="form-control" name="image"  required > <span class="text-danger"><?php echo $errHinh;?></span>
  </div>

  <div class="form-group my-3">
    <label class="form-label">Tên điện thoại:</label>
    <input type="text" class="form-control" style="width:50%;" name="TenDT" placeholder="Bắt buộc" required  value="<?php echo $row['TenDT'];?>"> 
  </div>

  <div class="form-group my-3">
    <label class="form-label">Hãng:</label>
    <select class="form-select" style="width:30%;" name="MaHang" >
    <option class='text-center' name='MaHang' value="<?php echo $row['MaHang'];?>"><?php echo $row['TenHang'];?></option>
    <?php  $a=mysqli_query($conn,"select * from hang_dt ");
     while($row=mysqli_fetch_array($a))
     {?>
     <option class='text-center' name='MaHang' value="<?php echo $row['MaHang'];?>"><?php echo $row['TenHang'];?></option>
    <?php ;}
    ?>
     </select>
  </div>

  <?php $sanpham=mysqli_query($conn,"select * from dienthoai as a inner join hang_dt as b on a.MaHang=b.MaHang where a.MaDT=".$_GET['MaDT']);
$row=mysqli_fetch_array($sanpham);?>
  <div class="form-group my-3 ">
    <label class="form-label">Chipset:</label>
    <input type="text" class="form-control" style="width:50%;" name="Chip" required   placeholder="Bắt buộc" value="<?php echo $row['Chip'];?>">
  </div>
   
   
  <div class="form-group my-3 ">
    <label class="form-label">Ram:</label>
    <input type="text" class="form-control" style="width:50%;" name="Ram" required   placeholder="Bắt buộc" value="<?php echo $row['Ram'];?>"></span>
  </div>
   
  <div class="form-group my-3 ">
    <label class="form-label">Rom:</label>
    <input type="text" class="form-control" style="width:50%;" name="Rom" required  placeholder="Bắt buộc" value="<?php echo $row['Rom'];?>">
  </div>

  <div class="form-group my-3 ">
    <label class="form-label">Dung lượng pin:</label>
    <input type="text" class="form-control" style="width:50%;" name="Pin" required  placeholder="Bắt buộc" value="<?php echo $row['Pin'];?>">
  </div>
  
  <div class="form-group my-3 ">
    <label class="form-label">Giá:</label>
    <input type="text"class="form-control" style="width:50%;"name="Gia"required  placeholder="Bắt buộc" value="<?php echo $row['Gia'];?>"> <span class="text-danger"><?php echo $errGia;?>
  </div>
     <p ><input class="btn btn-dark"  type="submit" name="Sua" value="Sửa ngay"></p>
</div>

</div>

</form>
<br>
<!-- Kêt thúc sửa sản phẩm -->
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