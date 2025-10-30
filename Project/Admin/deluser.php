<?php
$id=$_GET['userid'];
include 'conn.php';
$result=mysqli_query($connection,"delete from allusers where id= '{$id}'");
mysqli_close($connection);

if($result){
    header('location:allusers.php');
}
else{
     header('location:allusers.php');
}
?>