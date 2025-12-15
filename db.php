<?php
$conn = new mysqli("localhost", "root", "", "vehicle_parking_db");
if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>
