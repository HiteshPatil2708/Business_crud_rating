
<?php
include '../config/db.php';

$business_id=$_POST['business_id'];
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$rating=$_POST['rating'];

$check=mysqli_query($conn,"SELECT * FROM ratings WHERE business_id='$business_id' AND (email='$email' OR phone='$phone')");

if(mysqli_num_rows($check)>0){
    mysqli_query($conn,"UPDATE ratings SET rating='$rating' WHERE business_id='$business_id' AND (email='$email' OR phone='$phone')");
}else{
    mysqli_query($conn,"INSERT INTO ratings(business_id,name,email,phone,rating) VALUES('$business_id','$name','$email','$phone','$rating')");
}

echo "success";
?>
