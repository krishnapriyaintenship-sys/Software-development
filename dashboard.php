<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">
Welcome, <?php echo $_SESSION['fullname']; ?>
</h2>

<p align="center">
You have successfully logged in to the Community Item Sharing Portal.
</p>

<div class="card">

<h3>Dashboard Menu</h3>

<p>
Choose an option below:
</p>

<p>
<a href="add_item.php" class="button">Add Item</a>
</p>

<p>
<a href="view_items.php" class="button">View Items</a>
</p>

<p>
<a href="my_items.php" class="button">My Items</a>
</p>

<p>
<a href="my_requests.php" class="button">My Requests</a>
</p>

<p>
<a href="manage_requests.php" class="button">Manage Requests</a>
</p>

<p>
<a href="contact.php" class="button">Contact Us</a>
</p>

<p>
<a href="logout.php" class="button">Logout</a>
</p>

</div>

</div>

<?php
include("includes/footer.php");
?>