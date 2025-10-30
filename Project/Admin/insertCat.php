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
      <h1>Insert Category</h1>
      <form action="#" method="post">
        <div class="col-md-2"></div>
        <div class="col-md-4 mt-4"> <input type="text" placeholder="Enter Name" name="Cname" class="form-control"> </div>

        <div class="col-md-4 mt-4"> <textarea name="desc" class="form-control" placeholder="Desription :"></textarea> <button class="btn btn-info mt-4" name="insert">insert</button> </div>
        <div class="col-md-4"></div>
      </form>
    </div>
  </div>
</body>

</html> <?php include 'conn.php';
        if (isset($_POST['insert'])) {
          $name = $_POST['Cname'];
          $desc = $_POST['desc'];

          $result = mysqli_query($connection, "insert into category(name,description)values ('{$name}','{$desc}')");

          mysqli_close($connection);
if($result){
  header("location:allcat.php");
}
else{
  header("location:allcat.php");
}
        

        } ?>