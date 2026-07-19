<?php
include("includes/connection.php");

$message="";

if(isset($_POST['register']))
{
    $fullname=$_POST['fullname'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];
    $address=$_POST['address'];

    $check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check)>0)
    {
        $message="<div class='error'>Email already exists!</div>";
    }
    else
    {
        $sql="INSERT INTO users(fullname,email,phone,password,address)
              VALUES('$fullname','$email','$phone','$password','$address')";

        if(mysqli_query($conn,$sql))
        {
            $message="<div class='success'>Registration Successful!</div>";
        }
        else
        {
            $message="<div class='error'>Registration Failed!</div>";
        }
    }
}

include("includes/header.php");
?>

<div class="container">

<h2 align="center">User Registration</h2>

<?php echo $message; ?>

<form method="POST" onsubmit="return validateRegister();">

<label>Full Name</label>
<input type="text" id="fullname" name="fullname" required>

<label>Email</label>
<input type="email" id="email" name="email" required>

<label>Phone Number</label>
<input type="text" id="phone" name="phone" required>

<label>Password</label>
<input type="password" id="password" name="password" required>

<label>Address</label>
<textarea name="address" rows="4" required></textarea>

<input type="submit" name="register" value="Register">

</form>

</div>

<?php
include("includes/footer.php");
?>