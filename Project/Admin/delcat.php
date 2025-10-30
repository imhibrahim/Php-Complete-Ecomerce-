<?php

$id=$_GET['id'];

include 'conn.php';
$result=mysqli_query($connection,"delete from category where id = $id");
mysqli_close($connection);

if($result){
    header('location:allcat.php');
}
else{
     header('location:allcat.php');
}


?>