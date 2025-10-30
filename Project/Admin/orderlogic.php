<?php
include 'conn.php';
session_start();
$Pid=$_GET['id'];
$Umail=$_SESSION['mail'];

$data=mysqli_query($connection,"select * from allusers where mail='{$Umail}'");

$User=mysqli_fetch_assoc($data);

$uid= $User['id'];


$result=mysqli_query($connection,"insert into orders (product_id,user_id)
values('{$Pid}','{$uid}')");

if($result){
    header('location:order.php');
}
else{
    header('location:web.php');
}


?>