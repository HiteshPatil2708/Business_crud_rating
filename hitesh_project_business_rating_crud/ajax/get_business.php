
<?php
include '../config/db.php';

$q = mysqli_query($conn,"SELECT * FROM businesses");

while($row=mysqli_fetch_assoc($q)){
    $avg = mysqli_query($conn,"SELECT AVG(rating) avg FROM ratings WHERE business_id=".$row['id']);
    $data = mysqli_fetch_assoc($avg);
    $score = round($data['avg'],1);
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <div class="rating-display" data-score="<?php echo $score; ?>"></div>
    </td>
    <td>
        <button class="btn btn-info btn-sm edit" data-id="<?php echo $row['id']; ?>">Edit</button>
        <button class="btn btn-warning btn-sm rate" data-id="<?php echo $row['id']; ?>">Rate</button>
        <button class="btn btn-danger btn-sm delete" data-id="<?php echo $row['id']; ?>">Delete</button>
    </td>
</tr>
<?php } ?>
