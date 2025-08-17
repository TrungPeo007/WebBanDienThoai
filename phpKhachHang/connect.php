<?php
$conn= new mysqli("localhost","root","","ql_cuahangdienthoai");
if($conn->connect_errno)
{
	echo " Kết nối thất bại !!!".$conn->connect_error;
	exit();
}
?>