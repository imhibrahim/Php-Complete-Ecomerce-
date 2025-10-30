<?php
session_start();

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
<h1>Login Form</h1>
<form action="#" method="post">

    <div class="col-md-2"></div>
       
         <div class="col-md-4 mt-4">
            <input type="text" placeholder="Enter mail" name="usermail" class="form-control">
        </div>
        <div class="col-md-2"></div>

        <!-- second row -->
         <div class="col-md-2"></div>
        <div class="col-md-4 mt-4">
            <input type="text" placeholder="Enter password" name="userpassword" class="form-control">
        </div>
     
        <div class="col-md-2"></div>
           <!-- third row -->
        <div class="col-md-4"></div>
        <div class="col-md-4 mt-4">
            <button class="btn btn-info mt-4" name="login">Login</button>
        </div>
        <div class="col-md-4"></div>
        </form>

    </div>
</div> 

</body>
</html>


<?php
include 'conn.php';

if(isset($_POST['login'])){
    $mail=$_POST['usermail'];
    $password=$_POST['userpassword'];
    $query="select * from allusers where mail='{$mail}' and password='{$password}'";

    $result=mysqli_query($connection,$query);

if($result && mysqli_num_rows($result)==1){

$row=mysqli_fetch_assoc($result);

$_SESSION['role']=$row['role'];
$_SESSION['mail']=$mail;

if($row['role']==="admin"){
    header("location:admin.php");

}
  else{
     header("location:web.php");
  }
}

else{
 header("location:register.php");
}
}

?>