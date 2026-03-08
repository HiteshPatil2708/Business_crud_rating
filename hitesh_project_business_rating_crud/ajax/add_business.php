
<?php
include '../config/db.php';

$name=$_POST['name'];
$address=$_POST['address'];
$phone=$_POST['phone'];
$email=$_POST['email'];

$check=mysqli_query($conn,"SELECT * FROM businesses WHERE email='$email' OR phone='$phone'");

if(mysqli_num_rows($check)>0){
    echo "exists";
    exit;
}

mysqli_query($conn,"INSERT INTO businesses(name,address,phone,email)
VALUES('$name','$address','$phone','$email')");

echo "success";
?>
