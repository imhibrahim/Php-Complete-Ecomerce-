<?php
include 'mainsidebar.php';
include 'conn.php';

$cat=mysqli_query($connection,"select * from category");
$Pid=$_GET['id'];

$data=mysqli_query($connection,"select * from products where id = $Pid");
$product=mysqli_fetch_assoc($data);




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
    </style>
</head>
<body>
    <div class="conatiner mt-5">
        <div class="row text-center">
            <div class="col-md-3"></div>
            <div class="col-md-8">
                <h1>Update Product</h1>
                <form action="#" method="post" enctype="multipart/form-data">
                <div class="row">
<input type="hidden" name="id" value=<?php echo $product['id'] ?>>
                    <div class="col-md-6">
                        <input type="text" placeholder="Product Name" class="form-control" name="pname" value=<?php echo $product['name']?>>
                    </div>
                       <div class="col-md-6">
                        <input type="text" placeholder="Product price" class="form-control" name="pprice" value=<?php echo $product['price']?>>
                    </div>

                     <div class="col-md-6 mt-4">
                        <input type="text" placeholder="Product Sixe" class="form-control" name="psize" value=<?php echo $product['Size']?>>
                    </div>
                      <div class="col-md-6 mt-4">
                       <div class="row">
                        <div class="col-md-10">
                             <input type="file" name="pic" class="form-control">
                      
                        </div>
                        <div class="col-md-2">  <img src=<?php echo 'upload/'.$product['pic']?> alt="" width="60px" height="60px"></div>
                       </div>
                      </div>
                      <div class="col-md-3"></div>
                      <div class="col-md-6 mt-4">
                        <textarea name="desc" class="form-control" placeholder="Description"><?php echo $product['name']?></textarea>
                      </div>
                      <div class="col-md-3"></div>

                      <div class="col-md-4"></div>
                      <div class="col-md-4 mt-4">
                      <select name="catid" class="form-select text-center">
                        <option value="" disabled selected>------Select Category-----</option>
                      <?php
                      foreach($cat as $allcat){
                        $selected=($allcat['id']==$product['catid']?"selected":"");
                      echo "<option value={$allcat['id']} $selected>{$allcat['name']}</option>";
                      }
                      ?>
                      </select>
                      </div>
                      <div class="col-md-4"></div>
                </div>
                <button class="btn btn-info mt-5" name="update">Update</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>





<?php
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['pname'];
    $size=$_POST['psize'];
    $price=$_POST['pprice'];
    $catid=$_POST['catid'];
    $pic=$_FILES['pic'];
    $desc=$_POST['desc'];


    //Check image update
    if(!empty($pic['name'])){
        $picname=$pic['name'];
        $tmpname=$pic['tmp_name'];
        $newName=uniqid()."_".round(microtime(true)*50).$picname;
        $folder="upload/".$newName;

        if(move_uploaded_file($tmpname,$folder)){
            $query="update products set name='{$name}',Size='{$size}',price='{$price}',catid='{$catid}',pic='{$newName}',description='{$desc}' where id='{$id}'";
        }
    }

   else{
//without update image
            $query="update products set name='{$name}',Size='{$size}',price='{$price}',catid='{$catid}',description='{$desc}' where id='{$id}'";
   }

if(isset($query)){
$result=mysqli_query($connection,$query);
mysqli_close($connection);
if($result){
  echo "<script> window.location.href='products.php'</script>";
}
else{
   echo "<script> window.location.href='products.php'</script>";
}

}

}


?>