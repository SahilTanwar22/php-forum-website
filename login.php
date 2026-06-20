<?php
session_start();
include 'dbconnect.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users
WHERE email='$email'
AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$_SESSION['loggedin']=true;
$_SESSION['email']=$email;

header("location:index.php");
}
}
?>

<form method="POST">

<input type="email" name="email">
<input type="password" name="password">

<button type="submit">Login</button>

</form>