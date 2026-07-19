<?php
session_start();
include("includes/connection.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['send']))
{
    $user_id=$_SESSION['user_id'];
    $subject=$_POST['subject'];
    $msg=$_POST['message'];

    $sql="INSERT INTO contact_messages(user_id,subject,message)
          VALUES('$user_id','$subject','$msg')";

    if(mysqli_query($conn,$sql))
    {
        $message="<div class='success'>Message Sent Successfully!</div>";
    }
    else
    {
        $message="<div class='error'>Failed to Send Message!</div>";
    }
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">Contact Us</h2>

<?php echo $message; ?>

<form method="POST" onsubmit="return validateContact();">

<label>Subject</label>

<input
type="text"
id="subject"
name="subject"
required>

<label>Message</label>

<textarea
id="message"
name="message"
rows="6"
required></textarea>

<input
type="submit"
name="send"
value="Send Message">

</form>

</div>

<?php
include("includes/footer.php");
?>