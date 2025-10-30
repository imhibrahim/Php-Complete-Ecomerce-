<?php
include 'mainsidebar.php';
include 'conn.php';
$result=mysqli_query($connection,"SELECT p.id,p.name,p.description,p.price,p.Size,p.pic,c.name as 'Category_Name' FROM `products` p INNER join category c on p.catid=c.id");
mysqli_close($connection);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-8">
            <h1>All product</h1>
            <a href="insertproduct.php">Insert Product</a>

            
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Price</th>
      <th scope="col">Size</th>
      <th scope="col">Desc</th>
      <th scope="col">Picture</th>
      <th scope="col">Category</th>
      <th scope="col">Action</th>

    </tr>
  </thead>
  <tbody>
   <?php
   foreach($result as $product){
echo "
 <tr>
      <th scope='row'>{$product['id']}</th>
      <th scope='row'>{$product['name']}</th>
      <th scope='row'>{$product['price']}</th>
      <th scope='row'>{$product['Size']}</th>
      <th scope='row'>{$product['description']}</th>
      <th scope='row'><img src='upload/{$product['pic']}' width='100px' height='100px'></th>
      <th scope='row'>{$product['Category_Name']}</th>
      <th scope='row'><a href='delproduct.php?id={$product['id']}'><i class='fa-notdog fa-solid fa-trash text-danger'></i></a>
      <a href='Pupdateform.php?id={$product['id']}'><i class='fa-solid fa-pen-to-square text-success'></i></a>
      </th>
    </tr>
";
   }
   
   ?>
  
  </tbody>
</table>
        </div>
    </div>
</div>
</body>
</html>