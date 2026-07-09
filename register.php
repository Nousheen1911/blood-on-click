<?php

include "db.php";

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $blood_group = $_POST['blood_group'];
    $password = $_POST['password'];

    $query = "INSERT INTO donors(name,email,phone,city,blood_group,password)
              VALUES('$name','$email','$phone','$city','$blood_group','$password')";

    $result = mysqli_query($conn,$query);

    if($result){
        $message = "Registration Successful";
    }else{
        $message = "Registration Failed";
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
    <title>Register</title>

    <style>

      
       
    
        input, select{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:16px;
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

    <h1 class=" regHeading">Donor Registration</h1>

    <div class="message">
        <?php echo $message; ?>
    </div>

    <form method="POST">

        <input type="text" name="name" placeholder="Enter Name" required>

        <input type="email" name="email" placeholder="Enter Email" required>

        <input type="text" name="phone" placeholder="Enter Phone" required>

        <input type="text" name="city" placeholder="Enter City" required>

        <select name="blood_group" required>

            <option value="">Select Blood Group</option>

            <option>A+</option>
            <option>A-</option>
            <option>B+</option>
            <option>B-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>O+</option>
            <option>O-</option>

        </select>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register" class="btn-register">
            Register
        </button>

    </form>

</div>

</body>
</html>