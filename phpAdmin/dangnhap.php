<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link href="../css/bootstrap.min.css" rel="stylesheet">
  <script src="../js/bootstrap.bundle.min.js"></script>
  <link href="../css/all.min.css"  rel="stylesheet">
  <script src="../js/all.min.js"></script>
    <link href="../css/dangnhap.css" rel="stylesheet">
  <title>Đăng nhập</title>
</head>
<body>
   <div id="wrapper">
   <?php 
   $nameErr="";
   $passErr="";
   $all="";
    $name="";
    $pass="";
   include ('connect.php');
if (isset($_POST["submit"]))
{
    $name=$_POST["name"];
    $pass=$_POST["pass"];
    $SQL="SELECT * FROM tkadmin WHERE TenTK='".$name."' AND MatKhau='".$pass."'";
    $query= mysqli_query($conn,$SQL);
    if(empty($name))
    {
        $nameErr="Vui lòng nhập ô tài khoản!!";
    }
    if(empty($pass))
    {
        $passErr="Vui lòng nhập ô mật khẩu!!";
    }
    else
    {
    if(mysqli_num_rows($query)==1)
    {
    $_SESSION["admin"]=$name;
    echo "<script>alert('Đăng nhập thành công');window.location='index.php'</script>";
   
    }
    else
    {
       $all="Có thể bạn đã nhập sai tên tài khoản hoặc mật khẩu!!";
    }
   
}
}
?>
    

 
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" id="form-login">
            <h1 class="form-heading" >ĐĂNG NHẬP</h1>
           
            <strong class="text-danger">* Không được bỏ trống</strong>
            <div class="form-group">
          <input type="text" name="name" class="form-input" value="<?php echo $name;?>"  placeholder="Tên tài khoản">
            </div>
            <span class="text-danger">*<?php echo $nameErr;?></span>
            <div class="form-group ">
              <input type="password" name="pass" class="form-input" value="<?php echo $pass;?>"  placeholder="Mật khẩu">
            </div>
               <span class="text-danger">*<?php echo $passErr;?><span>
            <input  type="submit" name="submit" id="submit" value="Tiếp tục" class="form-submit" style="color:silver">
        </form>

        <p class="text-danger text-center"><?php echo $all;?></p>
</div>
 
</body>

</html>