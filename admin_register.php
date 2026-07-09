<?php

include "db.php";

$message = "";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn,
    "SELECT * FROM admins WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $message = "Admin Already Exists";

    }else{

        $insert = mysqli_query($conn,

        "INSERT INTO admins
        (username,email,password)

        VALUES

        ('$username','$email','$password')");

        if($insert){

            $message = "Admin Registered Successfully";

        }else{

            $message = "Registration Failed";

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>
 <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Admin Register</title>


</head>
<body>

<div class="container">

    <h2 style="text-align: center;">Admin Registration</h2>

    <div class="message">

        <?php echo $message; ?>

    </div>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Enter Username"
               required>

        <input type="email"
               name="email"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <button type="submit"
                name="register"
                class="btn" style="width: 100%;">

            Register

        </button>

    </form>

    <div class="login-link">

        Already Registered?

        <a href="admin_login.php">

            Login Here

        </a>

    </div>

</div>

</body>
</html>