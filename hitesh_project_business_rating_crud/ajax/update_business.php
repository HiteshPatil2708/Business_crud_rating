
<?php
include '../config/db.php';

$id=$_POST['id'];
$name=$_POST['name'];
$address=$_POST['address'];
$phone=$_POST['phone'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE businesses SET name='$name',address='$address',phone='$phone',email='$email' WHERE id=$id");

echo "updated";
?>
