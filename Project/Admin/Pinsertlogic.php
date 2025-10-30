<?php
include 'conn.php';
if(isset($_POST['insert'])){
    $Name=$_POST['pname'];
$price=$_POST['pprice'];
$size=$_POST['psize'];
$desc=$_POST['desc'];
$catid=$_POST['catid'];

$pic=$_FILES['pic'];

$picname= $pic['name'];
$tmpname= $pic['tmp_name'];

//change picname
$imgname=uniqid()."_".round(microtime(true)*1000).$picname;
$folder="upload/".$imgname;

if(move_uploaded_file($tmpname,$folder)){
    $result=mysqli_query($connection,"insert into products (name,price,description,Size,catid,pic)values
    ('{$Name}','{$price}','{$desc}','{$size}','{$catid}','{$imgname}')");

    if($result){
        header('location:products.php');
    }
    else{
        header('location:insertproduct.php');
    }
}
}


?>