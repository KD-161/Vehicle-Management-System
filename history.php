<?php
include 'db.php';
$title = "Parking History";

$data = $conn->query("
    SELECT pr.*, v.number_plate, ps.slot_number
    FROM ParkingRecords pr
    JOIN Vehicles v ON pr.vehicle_id=v.vehicle_id
    JOIN ParkingSlots ps ON pr.slot_id=ps.slot_id
    WHERE pr.exit_time IS NOT NULL
");

include 'layout_top.php';
?>

<div class="card-ui">
    <a href="index.php" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back
    </a>

    <h4 class="mt-3">Parking History</h4>

    <table class="table mt-3">
        <tr>
            <th>Vehicle</th>
            <th>Slot</th>
            <th>Entry</th>
            <th>Exit</th>
            <th>Fee</th>
        </tr>

        <?php while($h = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $h['number_plate'] ?></td>
            <td><?= $h['slot_number'] ?></td>
            <td><?= $h['entry_time'] ?></td>
            <td><?= $h['exit_time'] ?></td>
            <td>৳<?= $h['fee'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'layout_bottom.php'; ?>
