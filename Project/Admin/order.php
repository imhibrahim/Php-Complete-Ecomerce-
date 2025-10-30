<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-2">
            <h1 class="mt-5">My Orders </h1>
<?php
include 'conn.php';
session_start();
$Umail=$_SESSION['mail'];

$data=mysqli_query($connection,"select * from allusers where mail='{$Umail}'");
$User=mysqli_fetch_assoc($data);
$uid= $User['id'];

$order=mysqli_query($connection,"SELECT o.id,u.name as 'User_Name',p.name as 'Product_Name',p.price,p.pic FROM orders o INNER JOIN allusers u on o.user_id=u.id INNER join products p on o.product_id=p.id where user_id= '{$uid}'");
echo '<table class="table mt-5 text-center" >
    <tr>
    <th>ID</th>
    <th>User Name</th>
    <th>Product name</th>
    <th>Product Image</th>
    <th>Product Price</th>
    </tr>
    
    ';
foreach($order as $myorder){
    echo "<tr>
    <td>{$myorder['id']}</td>
    <td>{$myorder['User_Name']}</td>
    <td>{$myorder['Product_Name']}</td>
    <td><img src='upload/{$myorder['pic']}' width='80px'/></td>
        <td>{$myorder['price']}</td>
    </tr>";
}


echo '</table>';
?>


<a href="web.php">Back to Shopping</a>
        </div>
    </div>
</div>    

</body>
</html>