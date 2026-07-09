<?php

include "db.php";

$city = $_GET['city'];
$blood_group = $_GET['blood_group'];

$query = "SELECT * FROM blood_banks

WHERE city='$city'
AND blood_group='$blood_group'";

$result = mysqli_query($conn, $query);

?>