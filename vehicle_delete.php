<?php
include 'db.php';

$id = $_GET['id'] ?? 0;

/* Check active parking */
$check = $conn->query("
    SELECT * FROM ParkingRecords 
    WHERE vehicle_id = $id 
    AND exit_time IS NULL
");

if ($check->num_rows > 0) {
    // Vehicle currently parked — cannot delete
    echo "<script>
        alert('Cannot delete! Vehicle is currently parked.');
        window.location.href='vehicles.php';
    </script>";
    exit;
}

/* Safe to delete */
$conn->query("DELETE FROM Vehicles WHERE vehicle_id = $id");

header("Location: vehicles.php");
