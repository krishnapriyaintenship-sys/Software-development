<?php
session_start();
include("includes/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: view_items.php");
    exit();
}

$item_id = $_GET['id'];
$borrower_id = $_SESSION['user_id'];

$item = mysqli_query($conn,"SELECT * FROM items WHERE id='$item_id'");
$itemData = mysqli_fetch_assoc($item);

$owner_id = $itemData['user_id'];

$message="";

if(isset($_POST['borrow']))
{
    $borrow_date = $_POST['borrow_date'];
    $return_date = $_POST['return_date'];

    $sql="INSERT INTO borrow_requests
    (item_id,borrower_id,owner_id,borrow_date,return_date)
    VALUES
    ('$item_id','$borrower_id','$owner_id','$borrow_date','$return_date')";

    if(mysqli_query($conn,$sql))
    {
        mysqli_query($conn,"UPDATE items
        SET availability_status='Borrowed'
        WHERE id='$item_id'");

        $message="Borrow Request Sent Successfully!";
    }
    else
    {
        $message="Failed to Send Request!";
    }
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">Borrow Item</h2>

<?php

if($message!="")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}

?>

<form method="POST">

<label>Item Name</label>

<input type="text"
value="<?php echo $itemData['item_name']; ?>"
readonly>

<label>Borrow Date</label>

<input type="date"
name="borrow_date"
required>

<label>Return Date</label>

<input type="date"
name="return_date"
required>

<input type="submit"
name="borrow"
value="Send Borrow Request">

</form>

</div>

<?php
include("includes/footer.php");
?>