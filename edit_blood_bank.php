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

    header("Location: manage_blood_banks.php");
    exit;

}

$message = "";

if(isset($_POST['update'])){

    $bank_name = $_POST['bank_name'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $blood_group = $_POST['blood_group'];

    $update = "UPDATE blood_banks SET

    bank_name='$bank_name',
    city='$city',
    phone='$phone',
    email='$email',
    blood_group='$blood_group'

    WHERE id='$id'";

    $result = mysqli_query($conn, $update);

    if($result){

        $message = "Blood Bank Updated Successfully";

    }else{

        $message = "Failed To Update Blood Bank";

    }

}

$query = "SELECT * FROM blood_banks WHERE id='$id'";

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
    <title>Edit Blood Bank</title>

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

        h1{
            text-align:center;
            color:#6A0B30;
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

        
        .message{
            text-align:center;
            color:green;
            margin-bottom:15px;
            font-weight:bold;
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

        <h1>Edit Blood Bank</h1>

        <div class="message">

            <?php echo $message; ?>

        </div>

        <form method="POST">

            <input type="text"
                   name="bank_name"
                   value="<?php echo $row['bank_name']; ?>"
                   required>

            <input type="text"
                   name="city"
                   value="<?php echo $row['city']; ?>"
                   required>

            <input type="text"
                   name="phone"
                   value="<?php echo $row['phone']; ?>"
                   required>

            <input type="email"
                   name="email"
                   value="<?php echo $row['email']; ?>"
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

                Update Blood Bank

            </button>

        </form>

        <a href="manage_blood_banks.php"
           class="back-btn">

            Back

        </a>

    </div>

</div>

</body>
</html>