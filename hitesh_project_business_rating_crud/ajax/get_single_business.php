
<?php
include '../config/db.php';
$id=$_POST['id'];
$q=mysqli_query($conn,"SELECT * FROM businesses WHERE id=$id");
echo json_encode(mysqli_fetch_assoc($q));
?>
