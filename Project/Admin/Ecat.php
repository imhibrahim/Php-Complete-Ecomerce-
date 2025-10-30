<?php
include 'conn.php';
$cid=$_GET['id'];
$data=mysqli_query($connection,"select * from category where id=$cid");
$category=mysqli_fetch_assoc($data);

?>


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
    <div class="row mt-5 text-center">
      <h1>Edit Category</h1>
      <form action="#" method="post">
        <input type="hidden" value=<?php echo $category['id']?> name="editid">
        <div class="col-md-2"></div>
        <div class="col-md-4 mt-4"> <input type="text" value=<?php echo $category['name']?> placeholder="Enter Name" name="Cname" class="form-control"> </div>

        <div class="col-md-4 mt-4"> <textarea name="desc" class="form-control" placeholder="Desription :">
            <?php echo $category['description']?>
        </textarea> <button class="btn btn-info mt-4" name="update">Update</button> </div>
        <div class="col-md-4"></div>
      </form>
    </div>
  </div>
</body>


<?php
if(isset($_POST['update'])){
    $name=$_POST['Cname'];
$desc=$_POST['desc'];
$id=$_POST['editid'];

$result=mysqli_query($connection,"update category set name='{$name}',description='{$desc}' where id =$id ");

if($result){
    header('location:allcat.php');
}
else{
    header('location:allcat.php');
}

}
?>