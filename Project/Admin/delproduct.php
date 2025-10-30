<?php
$id=$_GET['id'];
include 'conn.php';
$result=mysqli_query($connection,"delete from products where id=$id");
if($result){
    header('location:products.php');
}

else{
     header('location:products.php');
}


?>