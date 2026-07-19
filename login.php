<?php
session_start();

include("includes/connection.php");

$message = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $message = "Invalid Email or Password!";
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="container">

<h2 align="center">User Login</h2>

<?php
if($message!="")
{
    echo "<p style='color:red;text-align:center;'>$message</p>";
}
?>

<form method="post">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<input type="submit" name="login" value="Login">

</form>

</div>

<?php include("includes/footer.php"); ?>