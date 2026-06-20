<?php
include 'dbconnect.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="INSERT INTO users(email,password)
VALUES('$email','$password')";

mysqli_query($conn,$sql);

header("location:login.php");
}
?>

<form method="POST">

<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">

<button type="submit">Sign Up</button>

</form>