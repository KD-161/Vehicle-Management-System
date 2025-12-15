<?php
include 'db.php';
date_default_timezone_set('Asia/Dhaka');

$id = $_GET['id'];

$rec = $conn->query("
    SELECT *, TIMESTAMPDIFF(HOUR, entry_time, NOW()) hrs
    FROM ParkingRecords WHERE record_id=$id
")->fetch_assoc();

$hours = max(1, $rec['hrs']);
$fee = $hours * 50;

$conn->query("
    UPDATE ParkingRecords 
    SET exit_time=NOW(), fee=$fee, paid=1
    WHERE record_id=$id
");

$conn->query("
    UPDATE ParkingSlots SET status='Available'
    WHERE slot_id={$rec['slot_id']}
");

header("Location: history.php");
