<?php

session_start();
include "db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['donor_id'];

$message = "";

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $blood_group = $_POST['blood_group'];

    $update = "UPDATE donors SET

    name='$name',
    email='$email',
    phone='$phone',
    city='$city',
    blood_group='$blood_group'

    WHERE id='$id'";

    $result = mysqli_query($conn, $update);

    if($result){

        $message = "Profile Updated Successfully";

    }else{

        $message = "Failed To Update Profile";

    }

}

$query = "SELECT * FROM donors WHERE id='$id'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Edit Profile</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }


        .form-box{
            background:white;
            width:500px;
            margin:auto;
            padding:35px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

       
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

<div class="sidebar">

    <h2 class="loginHead">Blood on Click</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="profile.php">My Profile</a>

    <a href="search.php">Search Blood</a>

    <a href="edit_profile.php">Edit Profile</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="form-box">

        <h1>Edit Profile</h1>

        <div class="message">
            <?php echo $message; ?>
        </div>

        <form method="POST">

            <input type="text"
                   name="name"
                   value="<?php echo $row['name']; ?>"
                   required>

            <input type="email"
                   name="email"
                   value="<?php echo $row['email']; ?>"
                   required>

            <input type="text"
                   name="phone"
                   value="<?php echo $row['phone']; ?>"
                   required>

            <input type="text"
                   name="city"
                   value="<?php echo $row['city']; ?>"
                   required>

            <select name="blood_group" required>

                <option>
                    <?php echo $row['blood_group']; ?>
                </option>

                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>

            </select>

            <button type="submit"
                    name="update"
                    class="btn">

                Update Profile

            </button>

        </form>

    </div>

</div>

</body>
</html>