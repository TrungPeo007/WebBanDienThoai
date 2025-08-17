
<?php require_once 'connect.php';?>
<!-- Điện thoại -->
<?php if(isset($_GET['MaDT']))
{
$sql=mysqli_query($conn,"Delete from DienThoai where MaDT=".$_GET['MaDT']);
header("Location:SanPham.php") ;
}?>


<!-- Hãng -->
<?php if(isset($_GET['MaHang']))
{
    $sql=mysqli_query($conn,"Delete from hang_dt where Mahang='".$_GET['MaHang']."'");
header("Location:Hang.php") ;
}?>

<!-- Tin Tức -->
<?php if(isset($_GET['ID']))
{
    $sql=mysqli_query($conn,"Delete from tintuc where ID=".$_GET['ID']);
header("Location:TinTuc.php") ;
}?>

<!-- Đơn hàng -->
<?php if(isset($_GET['MaDH']))
{
    $sql=mysqli_query($conn,"Delete from donhang where MaDH=".$_GET['MaDH']);
header("Location:DonHang.php") ;
}?>

<!-- Đong góp -->
<?php if(isset($_GET['id']))
{
    $sql=mysqli_query($conn,"Delete from donggop where ID=".$_GET['id']);
header("Location:DongGop.php") ;
}?>


