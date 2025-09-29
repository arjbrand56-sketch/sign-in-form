<?php
include "connection1.php";
if(isset($_POST['btn'])){
  $name=$_POST['name'];
  $name1=$_POST['name1'];
  $email=$_POST['email'];
  $passkey=$_POST['password'];
  $address=$_POST['address'];

  
  $queries = "INSERT INTO sign(name,name1, email, password, address) VALUES ('$name','$name1', '$email', '$passkey','$address')";
  $fire = mysqli_query($connected,$queries);

  if($fire){
    echo "<script>alert('Connected Successfully');</script>";
  }else{
    echo "<script>alert('Disconnected!')</script>";
  }

}
else{
  echo "Database error";
}

?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Sign-in Form</title>
</head>
<body class="m-3 bg-dark">
 <h1 class="text-center text-black mb-4">Sign-in Form</h1>
<div class="container w-50 ">

<form action="form.php" method="post"  class="row g-3 rounded">
    <div class="col-md-12">
        <label for="name" class="form-label text-white">First Name</label>
        <input type="text" name="name" id="name" class="form-control ">
    </div>
    <div class="col-md-12">
        <label for="name1" class="form-label text-white">Last Name</label>
        <input type="text" name="name1" id="name1" class="form-control">
    </div>
  <div class="col-md-12">
    <label for="inputEmail4" class="form-label text-white">Email</label>
    <input type="email" class="form-control" id="inputEmail4" name="email">
  </div>
  <div class="col-md-12">
    <label for="inputPassword4" class="form-label text-white">Password</label>
    <input type="password" class="form-control" id="inputPassword4" name="password">
  </div>
  <div class="col-md-12">
    <label for="add" class="form-label text-white">Address</label>
    <input type="text" name="address" id="add" class="form-control">
  </div>
  <br><br>
  <div class="col-12">
    <button type="submit" name="btn" class="btn btn-outline-light">Submit</button>
    <br><br>
  </div>
</form>
</div>
<br><br><br>

<!-- <img src="images/download (1).jpg" alt="">

<img src="images/download (2).jpg" alt="">
<img src="images/download (3).jpg" alt="">
<img src="images/download (5).jpg" alt=""> -->


</body>
</html>

