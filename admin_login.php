<?php

session_start();
include "db.php";

$message = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){

        $_SESSION['admin'] = $username;

        header("Location: admin_dashboard.php");

    }else{

        $message = "Invalid Username or Password";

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
    <title>Admin Login</title>

    
    

</head>
<body>

  <div class="navbar justify-content-center">

        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="search.php">Search Blood</a>
        <a href="request_blood.php">Request Blood</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="admin_login.php">Admin Login</a>
        <a href="bloodbank_login.php">BloodBank Login</a>
        <a href="contact.php">Contact</a>

    </div>

<div class="container">

    <h1 class="loginHead">Admin Login</h1>

    <div class="message">

        <?php echo $message; ?>

    </div>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Enter Username"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <button type="submit"
                name="login"
                class="btn-admin">
    
            Login

        </button>

    </form>

</div>

</body>
</html>