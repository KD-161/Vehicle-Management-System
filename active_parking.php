<?php
include 'db.php';
date_default_timezone_set('Asia/Dhaka');
$title = "Active Parking";

$data = $conn->query("
    SELECT pr.*, v.number_plate, ps.slot_number,
    TIMESTAMPDIFF(MINUTE, pr.entry_time, NOW()) mins
    FROM ParkingRecords pr
    JOIN Vehicles v ON pr.vehicle_id=v.vehicle_id
    JOIN ParkingSlots ps ON pr.slot_id=ps.slot_id
    WHERE pr.exit_time IS NULL
");

include 'layout_top.php';
?>

<div class="card-ui">
    <a href="index.php" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back
    </a>

    <h4 class="mt-3">Active Parking</h4>

    <table class="table mt-3">
        <tr>
            <th>Vehicle</th>
            <th>Slot</th>
            <th>Duration</th>
            <th>Cost</th>
            <th>Exit</th>
        </tr>

        <?php while($r = $data->fetch_assoc()):
            $hours = max(1, ceil($r['mins'] / 60));
            $cost = $hours * 50;
        ?>
        <tr>
            <td><?= $r['number_plate'] ?></td>
            <td><?= $r['slot_number'] ?></td>
            <td><?= $hours ?> hour(s)</td>
            <td>৳<?= $cost ?></td>
            <td>
                <a href="exit_parking.php?id=<?= $r['record_id'] ?>"
                   class="btn btn-danger btn-sm">
                   Exit
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'layout_bottom.php'; ?>
