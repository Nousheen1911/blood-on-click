<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

}else{

    header("Location: manage_donors.php");
    exit;

}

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

        $message = "Donor Updated Successfully";

    }else{

        $message = "Failed To Update Donor";

    }

}

$query = "SELECT * FROM donors WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
   d>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Edit Donor</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

      
       
        .main{
            margin-left:250px;
            padding:40px;
        }

        .form-box{
            background:white;
            width:500px;
            margin:auto;
            padding:35px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#6A0B36;
            margin-bottom:25px;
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

        .back-btn{
            display:inline-block;
            margin-top:15px;
            text-decoration:none;
            background:#333;
            color:white;
            padding:10px 15px;
            border-radius:5px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Admin Panel</h2>

    <a href="admin_dashboard.php">Dashboard</a>

    <a href="manage_donors.php">Manage Donors</a>

    <a href="manage_blood_banks.php">Blood Banks</a>

    <a href="blood_stocks.php">Blood Stocks</a>

    <a href="assessment.php">Assessments</a>

    <a href="logout_admin.php">Logout</a>

</div>

<div class="main">

    <div class="form-box">

        <h1>Edit Donor</h1>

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
                    class="btn" style="width: 100%;">

                Update Donor

            </button>

        </form>

        <a href="manage_donors.php" class="back-btn">

            Back

        </a>

    </div>

</div>

</body>
</html>