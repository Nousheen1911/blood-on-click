<?php

session_start();
include "db.php";

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM donors 
              WHERE email='$email' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['donor_id'] = $row['id'];
        $_SESSION['donor_name'] = $row['name'];

        header("Location: dashboard.php");

    }else{

        $message = "Invalid Email or Password";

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
    <title>Login</title>

    <style>

       

        .container{
            width:400px;
            background:white;
            margin:60px auto;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

     
        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:16px;
        }

      
       
        .message{
            text-align:center;
            color:red;
            margin-bottom:15px;
            font-weight:bold;
        }

      

    </style>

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

    <h1 class="loginHead">Donor Login</h1>

    <div class="message">
        <?php echo $message; ?>
    </div>

    <form method="POST">

        <input type="email" 
               name="email" 
               placeholder="Enter Email" 
               required>

        <input type="password" 
               name="password" 
               placeholder="Enter Password" 
               required>

        <button  type="submit" 
                name="login" 
                class="btn-login">

            Login

        </button>

    </form>

    <div class="register-link">

        Don't have an account?

        <a href="register.php">
            Register Here
        </a>

    </div>

</div>

</body>
</html>