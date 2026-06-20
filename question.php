<?php

session_start();
include 'dbconnect.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$title=$_POST['title'];
$description=$_POST['description'];

$sql="INSERT INTO questions
(title,description)
VALUES('$title','$description')";

mysqli_query($conn,$sql);
}
?>

<form method="POST">

<input type="text" name="title"
placeholder="Question Title">

<textarea name="description"></textarea>

<button type="submit">
Post Question
</button>

</form>