<?php
include 'mainsidebar.php';
include 'conn.php';

$cat=mysqli_query($connection,"select * from category");
mysqli_close($connection);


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
                <h1>Insert Product</h1>
                <form action="Pinsertlogic.php" method="post" enctype="multipart/form-data">
                <div class="row">

                    <div class="col-md-6">
                        <input type="text" placeholder="Product Name" class="form-control" name="pname">
                    </div>
                       <div class="col-md-6">
                        <input type="text" placeholder="Product price" class="form-control" name="pprice">
                    </div>

                     <div class="col-md-6 mt-4">
                        <input type="text" placeholder="Product Sixe" class="form-control" name="psize">
                    </div>
                      <div class="col-md-6 mt-4">
                        <input type="file" name="pic" class="form-control">
                      </div>
                      <div class="col-md-3"></div>
                      <div class="col-md-6 mt-4">
                        <textarea name="desc" class="form-control" placeholder="Description"></textarea>
                      </div>
                      <div class="col-md-3"></div>

                      <div class="col-md-4"></div>
                      <div class="col-md-4 mt-4">
                      <select name="catid" class="form-select text-center">
                        <option value="" disabled selected>------Select Category-----</option>
                      <?php
                      foreach($cat as $allcat){
                      echo "<option value={$allcat['id']}>{$allcat['name']}</option>";
                      }
                      ?>
                      </select>
                      </div>
                      <div class="col-md-4"></div>
                </div>
                <button class="btn btn-info mt-5" name="insert">Insert</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>


