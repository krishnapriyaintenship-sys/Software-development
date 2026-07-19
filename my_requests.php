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

<h2 align="center">My Borrow Requests</h2>

<table>

<tr>

<th>Request ID</th>
<th>Item Name</th>
<th>Borrow Date</th>
<th>Return Date</th>
<th>Status</th>

</tr>

<?php

$sql="SELECT borrow_requests.*, items.item_name
FROM borrow_requests
JOIN items
ON borrow_requests.item_id = items.id
WHERE borrow_requests.borrower_id='$user_id'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['item_name']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td><?php echo $row['request_status']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

<?php
include("includes/footer.php");
?>