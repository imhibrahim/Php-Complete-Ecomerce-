<?php
include 'conn.php';
$uid=$_GET['id'];
$data=mysqli_query($connection,"select * from allusers where id = {$uid}");
$result=mysqli_fetch_assoc($data);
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
      <h1>Update User</h1>
      <form action="#" method="post">
        <input type="hidden" value= <?php echo $result['id']?> name="id">
        <div class="col-md-2"></div>
        <div class="col-md-4 mt-4"> <input type="text" placeholder="Enter Name" name="username" value=<?php echo $result['name']?> class="form-control"> </div>
        <div class="col-md-4 mt-4"> <input type="text" placeholder="Enter mail" name="usermail"  value=<?php echo $result['mail']?> class="form-control"> </div>
        <div class="col-md-2"></div> <!-- second row -->
        <div class="col-md-2"></div>
        <div class="col-md-4 mt-4"> <input type="text" value=<?php echo $result['PASSWORD']?> placeholder="Enter password" name="userpassword" class="form-control"> </div>
        <div class="col-md-4 mt-4"> <input type="text" placeholder="Enter number" value=<?php echo $result['number']?> name="usernumber" class="form-control"> </div>
        <div class="col-md-2"></div> <!-- third row -->
        <div class="col-md-4"></div>
        <div class="col-md-4 mt-4"> <textarea name="address"  class="form-control" placeholder="Address :">
<?php echo $result['address']?>
        </textarea> <button class="btn btn-info mt-4" name="update">Update</button> </div>
        <div class="col-md-4"></div>
      </form>
    </div>
  </div>
</body>
</html>


<?php

if(isset($_POST['update'])){
    $name=$_POST['username'];
$password=$_POST['userpassword'];
$numbar=$_POST['usernumber'];
$address=$_POST['address'];
$mail=$_POST['usermail'];
$id=$_POST['id'];



$query="update allusers set name='{$name}', mail='{$mail}', PASSWORD='{$password}', number='{$numbar}', address='{$address}' where id ='{$id}'";
$final=mysqli_query($connection,$query);
mysqli_close($connection);

if($final){
    header('location:allusers.php');
}
else{
     header('location:allusers.php');
}
}

?>
