<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$message = "";

if(isset($_POST['add_notification'])){

    $title = $_POST['title'];
    $notification = $_POST['notification'];
    $user_type = $_POST['user_type'];

    $insert = "INSERT INTO notifications

    (title, notification, user_type)

    VALUES

    ('$title', '$notification', '$user_type')";

    $result = mysqli_query($conn, $insert);

    if($result){

        $message = "Notification Added Successfully";

    }else{

        $message = "Failed To Add Notification";

    }

}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM notifications WHERE id='$id'");

    header("Location: notifications.php");

}

$query = "SELECT * FROM notifications
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Notifications</title>

    <style>

        
      
        

        input, textarea, select{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:16px;
        }

        textarea{
            height:100px;
            resize:none;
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

    <a href="manage_requests.php">Blood Requests</a>

    <a href="notifications.php">Notifications</a>

    <a href="logout_admin.php">Logout</a>

</div>

<div class="main">

    <div class="form-box">

        <h1>Add Notification</h1>

        <div class="message">

            <?php echo $message; ?>

        </div>

        <form method="POST">

            <input type="text"
                   name="title"
                   placeholder="Enter Notification Title"
                   required>

            <textarea
                name="notification"
                placeholder="Enter Notification"
                required></textarea>

            <select name="user_type" required>

                <option value="">
                    Select User Type
                </option>

                <option>Donor</option>

                <option>Blood Bank</option>

                <option>All Users</option>

            </select>

            <button type="submit"
                    name="add_notification"
                    class="btn" style="width: 100%;">

                Add Notification

            </button>

        </form>

    </div>

    <div class="table-box">

        <h1>All Notifications</h1>

        <table>

            <tr>

                <th>ID</th>
                <th>Title</th>
                <th>Notification</th>
                <th>User Type</th>
                <th>Action</th>

            </tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['title']; ?>
                </td>

                <td>
                    <?php echo $row['notification']; ?>
                </td>

                <td>
                    <?php echo $row['user_type']; ?>
                </td>

                <td>

                    <a class="delete-btn"
                       href="notifications.php?delete=<?php echo $row['id']; ?>">

                        Delete

                    </a>

                </td>

            </tr>

<?php

}

?>

        </table>

    </div>

</div>

</body>
</html>