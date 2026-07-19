<?php
session_start();
include("includes/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

include("includes/header.php");
?>

<div class="container">

<h2 align="center">My Items</h2>

<table border="1" width="100%">

<tr>

<th>Image</th>
<th>Item Name</th>
<th>Category</th>
<th>Description</th>
<th>Location</th>
<th>Condition</th>
<th>Status</th>

</tr>

<?php

$sql = "SELECT items.*, categories.category_name
        FROM items
        JOIN categories
        ON items.category_id = categories.id
        WHERE items.user_id='$user_id'";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td>

<img src="uploads/<?php echo $row['image']; ?>" width="100">

</td>

<td><?php echo $row['item_name']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['condition_status']; ?></td>

<td><?php echo $row['availability_status']; ?></td>

</tr>

<?php

}

?>

</table>

</div>

<?php
include("includes/footer.php");
?>