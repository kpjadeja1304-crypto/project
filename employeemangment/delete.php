<?php

$conn = mysqli_connect("localhost","root","","company");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM employees WHERE id='$id'");

header("Location:index.php");

?>