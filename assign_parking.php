<?php
include 'db.php';
date_default_timezone_set('Asia/Dhaka');
$title = "Assign Slot";

if ($_POST) {
    $conn->query("
        INSERT INTO ParkingRecords (vehicle_id, slot_id, entry_time)
        VALUES ($_POST[vehicle], $_POST[slot], NOW())
    ");
    $conn->query("
        UPDATE ParkingSlots SET status='Occupied'
        WHERE slot_id=$_POST[slot]
    ");
    header("Location: active_parking.php");
}

$vehicles = $conn->query("
    SELECT * FROM Vehicles 
    WHERE vehicle_id NOT IN 
    (SELECT vehicle_id FROM ParkingRecords WHERE exit_time IS NULL)
");

$slots = $conn->query("SELECT * FROM ParkingSlots WHERE status='Available'");

include 'layout_top.php';
?>

<div class="card-ui">
    <a href="index.php" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back
    </a>

    <h4 class="mt-3">Assign Parking Slot</h4>

    <form method="POST" class="mt-4">
        <select name="vehicle" class="form-control mb-3" required>
            <option value="">Select Vehicle</option>
            <?php while($v = $vehicles->fetch_assoc()): ?>
                <option value="<?= $v['vehicle_id'] ?>">
                    <?= $v['number_plate'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <select name="slot" class="form-control mb-3" required>
            <option value="">Select Slot</option>
            <?php while($s = $slots->fetch_assoc()): ?>
                <option value="<?= $s['slot_id'] ?>">
                    <?= $s['slot_number'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-primary w-100">
            <i class="fa fa-check"></i> Assign Slot
        </button>
    </form>
</div>

<?php include 'layout_bottom.php'; ?>
