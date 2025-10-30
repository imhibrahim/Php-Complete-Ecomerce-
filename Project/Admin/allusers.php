<?php
include 'conn.php';
$result=mysqli_query($connection,"select * from allusers");
mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <?php
    include 'mainsidebar.php';
    
    ?>
 <div class="container">
    
    <div class="row text-center mt-5">
<div class="col-md-6 offset-2 mt-5">
    <h1>all users</h1>

    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">mail</th>
      <th scope="col">password</th>
      <th scope="col">Role</th>
      <th scope="col">Action</th>

    </tr>
  </thead>
  <tbody>
   <?php
   foreach($result as $user){
    $role=($user['role']=="admin")?"<button class='btn btn-success'>Admin</button>":"<button class='btn btn-warning'>User</button>";
echo "
 <tr>
      <th scope='row'>{$user['id']}</th>
      <th scope='row'>{$user['name']}</th>
      <th scope='row'>{$user['mail']}</th>
      <th scope='row'>{$user['PASSWORD']}</th>

      <th scope='row'>$role</th>
      <th scope='row'>
      <a href='Euser.php?id={$user['id']}'><i class='fa-solid fa-pen-to-square text-success'></i></a>
        <a href='deluser.php?userid={$user['id']}'><i class='fa-solid fa-trash text-danger'></i></a>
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