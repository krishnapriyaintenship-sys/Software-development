<?php
session_start();
include("includes/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Approve Request
if(isset($_GET['approve']))
{
    $id = $_GET['approve'];

    mysqli_query($conn,"UPDATE borrow_requests
    SET request_status='Approved'
    WHERE id='$id'");
}

// Reject Request
if(isset($_GET['reject']))
{
    $id = $_GET['reject'];

    mysqli_query($conn,"UPDATE borrow_requests
    SET request_status='Rejected'
    WHERE id='$id'");
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">Manage Borrow Requests</h2>

<table>

<tr>

<th>Request ID</th>
<th>Item Name</th>
<th>Borrower ID</th>
<th>Borrow Date</th>
<th>Return Date</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

$sql = "SELECT borrow_requests.*, items.item_name
FROM borrow_requests
JOIN items
ON borrow_requests.item_id = items.id
WHERE borrow_requests.owner_id='$user_id'";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['item_name']; ?></td>

<td><?php echo $row['borrower_id']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td><?php echo $row['request_status']; ?></td>

<td>

<?php

if($row['request_status']=="Pending")
{

?>

<a href="manage_requests.php?approve=<?php echo $row['id']; ?>">

Approve

</a>

|

<a href="manage_requests.php?reject=<?php echo $row['id']; ?>">

Reject

</a>

<?php

}
else
{
    echo "Completed";
}

?>

</td>

</tr>

<?php

}

?>

</table>

</div>

<?php
include("includes/footer.php");
?>