<?php

include 'dbconnect.php';

$id=$_GET['id'];

$sql="SELECT * FROM questions
WHERE id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<h2><?php echo $row['title']; ?></h2>

<p><?php echo $row['description']; ?></p><?php

include 'dbconnect.php';

$id=$_GET['id'];

$sql="SELECT * FROM questions
WHERE id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<h2><?php echo $row['title']; ?></h2>

<p><?php echo $row['description']; ?></p>