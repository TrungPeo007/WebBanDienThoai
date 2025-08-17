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
    <title>Giỏ hàng</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
  <script src="../js/bootstrap.bundle.min.js"></script>
  <link href="../css/all.min.css"  rel="stylesheet">
  <script src="../js/all.min.js"></script>
    <link href="../css/style.css" rel="stylesheet">

 <style>
  img{
   max-width: 100%;
    height:80%;
    border:1px solid Silver;
    padding:5px;
  }
 
 </style>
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
<!-- Bắt đầu giỏ hàng -->
<div class="headline">
  <h3 class=" h3 mt-5">Giỏ hàng</h3>
</div>
<?php 
$errten="";
$errsdt="";
$errdchi="";
$erremail="";
$ten="";
$sdt="";
$email="";
$dchi="";
$ghichu="";
$DatThanhCong="";
if(!isset($_SESSION['cart']))
{
  $_SESSION['cart']=array();
}
if(isset($_GET['action']))
{
  switch($_GET['action']){
    //Thêm SP
    case"add":
      foreach($_POST['SL'] as $MaDT=>$SL)
      {
        $_SESSION['cart'][$MaDT]=$SL;
      }
      header('Location:GioHang.php');
      break;
      //Xóa SP
    case"delete";
    if(isset($_GET['MaDT']))
    {
    unset($_SESSION['cart'][$_GET['MaDT']]);
    }
    header('Location:GioHang.php');
    break;
    case "submit";
    {
      // Sửa só lượng
      if(isset($_POST['update']))
      {
        foreach($_POST['SL'] as $MaDT=>$SL)
      {
        $_SESSION['cart'][$MaDT]=$SL;
      }
      }
   
      // Đặt hàng
      elseif(isset($_POST['order']))
      {
        $ten=$_POST['ten'];
        $sdt=$_POST['sdt'];
        $dchi=$_POST['dchi'];
        $email=$_POST['email'];
        $ghichu=$_POST['ghichu'];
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
        elseif(!preg_match(" /^[0-9]{10,11}$/ ",$sdt))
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
        elseif(empty($dchi))
        {
          $errdchi="<style>.t4{border:1px solid red;}</style>  
          Vui lòng điền địa chỉ!!";
        }
        
        else
        {
        
          $total=0;
          $DatDienThoai=array();
          $dienthoai=mysqli_query($conn,"select * from dienthoai where MaDT in (".implode(",",array_keys( $_POST['SL'])).")");
          while($row=mysqli_fetch_array($dienthoai))
          {
            $DatDienThoai[]=$row;
            $total=$total+  $row['Gia'] * $_POST['SL'][$row['MaDT']];

          }
          $ThemDon=mysqli_query($conn,"INSERT INTO `donhang`(`MaDH`, `HoTen`, `SDT`,`Email`, `DiaChi`,  `GhiChu`, `NgayMua`, `TongTien`) VALUES (Null,'".$ten."','".$sdt."','".$email."','".$dchi."','".$ghichu."','".date("d/m/Y H:i:s")."','".$total."')");
          $SoHd=$conn->insert_id;
          $insertString="";
          foreach($DatDienThoai as $key =>$dt)
          {
            $insertString=$insertString."(Null,'".$SoHd."','".$dt['MaDT']."','".$_POST['SL'][$dt['MaDT']]."',".$dt['Gia'].")";
            if($key !=count($DatDienThoai)-1)
            {
              $insertString= $insertString.",";
            }
          }
          
          $ThemCthd=mysqli_query($conn,"INSERT INTO `ctdh`(`ID`, `MaDH`, `MaDT`, `SL`, `ThanhTien`) VALUES ".$insertString);
          unset($_SESSION['cart']);
          header('Location:DatThanhCong.php');
        }
      }
    }
  }
  }

if(!empty($_SESSION['cart']))
{

  $dienthoai=mysqli_query($conn,"select * from dienthoai where MaDT in (".implode(",",array_keys( $_SESSION['cart'])).")");

}

?>

<form method="POST" action="GioHang.php?action=submit" >
<div class='container mt-5 border '>

        <?php
        if(!empty($dienthoai))
        {
          $total=0;
          while($row=mysqli_fetch_array($dienthoai))
         {
        
            $Gia=number_format($row['Gia'],0, ',','.');
         
           echo "<div class='row'>
          <div class='container col-2 mt-3 ' >
          <img  src='../imagesDT/".$row['Image']."'>
         
        </div>
         <div class='container col-8 mt-3' >
           <h3>".$row['TenDT']."</h3>
         <h4 class='text-danger'><b>Giá:</b> ".$Gia."<u>đ</u></h4>
         <br>
         <p class='text-center mt-3' style='font-size:20px'><b><i>Thành tiền:</i></b> <span class='text-danger'>".number_format($row['Gia'] * $_SESSION['cart'][$row['MaDT']],0, ',','.')."<u>đ</u></span></p>
         </div>
         <div class='container col-2 mt-3 ' >
         <p ><a href='GioHang.php?action=delete&MaDT=".$row['MaDT']."' class='text-dark'><i class='fa-solid fa-trash'></i></a></p>
       <input  type='number' value='".$_SESSION['cart'][$row['MaDT']]."' name='SL[".$row['MaDT']."]'>
       
         <br><br>
       </div>
         </div>
         <hr>";
         $total=$total+  $row['Gia'] * $_SESSION['cart'][$row['MaDT']];
        }?>
       

  <div class="container-fuild text-center" >
  <button type="submit" name="update" class="btn btn-light">Cập nhật số lượng</button>
  </div>
<br>
<hr>

<div class="container" >
  <h3>Thông tin người mua:</h3>
  </div>
<div class="container">
   <p><input type="text" id=""  class="t1" style="height:40px;width:40%;" name="ten" value="<?php echo $ten;?>" placeholder="Họ tên (bắt buộc)"><span class="text-danger"><?php echo $errten;?></span></p>
  <p> <input maxlength="11" type="text" id="" class="t2" style="height:40px;width:40%;" name="sdt" value="<?php echo $sdt;?>" placeholder="Số điện thoại (bắt buộc)"><span class="text-danger"><?php echo $errsdt;?></span></p>
  <p> <input  type="text" id="" class="t3" style="height:40px;width:40%;" name="email" value="<?php echo $email;?>" placeholder="Email (bắt buộc)"><span class="text-danger"><?php echo $erremail;?></span></p>
  <p><input type="text" id="" class="t4"style="height:40px;width:40%;" name="dchi" value="<?php echo $dchi;?>" placeholder="Địa chỉ (bắt buộc)"><span class="text-danger"><?php echo $errdchi;?></span></p>
  <p> <textarea  style="height:70px;width:40%;" name="ghichu"value="<?php echo $ghichu;?>" id="textarea" placeholder="Ghi chú (nếu có)"></textarea></p>
  <p>Đặt vào ngày: <span><?php date_default_timezone_set("Asia/Ho_Chi_Minh");echo date("d/m/Y H:i:s");?><span></p>
  </div>
  <div class="container">
  <h3 style="">Tổng tiền: <span class="text-danger"><?php echo number_format($total,0,',','.');?><u>đ</u></span><h3><button type="submit" name="order" class="btn btn-light">Đặt hàng</button>
  </div>


<?php ;}
else
    echo "</br><h3 class='text-center '>Không có sản phẩm nào trong giỏ hàng, vui lòng quay lại.</h3>
    <br>
         <div class='text-center'> <a href='index.php' class='btn btn-danger'>Quay lại rang chủ</a></div>
         </br>";?>
</div>        
</form>
</br>
<!--Kết thúc giỏ hàng -->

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