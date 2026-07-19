<?php
session_start();
include("includes/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['add_item']))
{
    $user_id=$_SESSION['user_id'];
    $category_id=$_POST['category'];
    $item_name=$_POST['item_name'];
    $description=$_POST['description'];
    $location=$_POST['location'];
    $condition=$_POST['condition'];

    $image=$_FILES['image']['name'];
    $temp=$_FILES['image']['tmp_name'];

    move_uploaded_file($temp,"uploads/".$image);

    $sql="INSERT INTO items
    (user_id,category_id,item_name,description,location,image,condition_status)
    VALUES
    ('$user_id','$category_id','$item_name','$description','$location','$image','$condition')";

    if(mysqli_query($conn,$sql))
    {
        $message="Item Added Successfully!";
    }
    else
    {
        $message="Error Adding Item!";
    }
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">Add New Item</h2>

<?php
if($message!="")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<label>Item Name</label>
<input type="text" name="item_name" required>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Category</label>

<select name="category" required>

<option value="">Select Category</option>

<?php

$result=mysqli_query($conn,"SELECT * FROM categories");

while($row=mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['id']; ?>">

<?php echo $row['category_name']; ?>

</option>

<?php
}
?>

</select>

<label>Location</label>
<input type="text" name="location" required>

<label>Condition</label>

<select name="condition">

<option>New</option>

<option>Good</option>

<option>Used</option>

</select>

<label>Item Image</label>

<input type="file" name="image" required>

<input type="submit" name="add_item" value="Add Item">

</form>

</div>

<?php
include("includes/footer.php");
?>