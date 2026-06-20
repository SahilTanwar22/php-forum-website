<?php
include 'dbconnect.php';
?>

<h1>PHP Forum Website</h1>

<a href="question.php">
Ask Question
</a>

<hr>

<?php

$sql="SELECT * FROM questions";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

echo "<h3>".$row['title']."</h3>";

echo "<p>".$row['description']."</p>";

echo "<a href='viewquestion.php?id=".$row['id']."'>View</a>";

echo "<hr>";
}
?>