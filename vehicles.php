<?php
include 'db.php';
$title = "Vehicles";
include 'layout_top.php';

$vehicles = $conn->query("SELECT * FROM Vehicles");
?>

<div class="card-ui">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Registered Vehicles</h4>
        <a href="add_vehicle.php" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Vehicle
        </a>
    </div>

    <table class="table table-hover">
        <tr>
            <th>Plate</th>
            <th>Owner</th>
            <th>Phone</th>
            <th>Type</th>
            <th>Action</th>
        </tr>

        <?php while($v = $vehicles->fetch_assoc()): ?>
        <tr>
            <td><?= $v['number_plate'] ?></td>
            <td><?= $v['owner_name'] ?></td>
            <td><?= $v['phone'] ?></td>
            <td><?= $v['vehicle_type'] ?></td>
            <td>
                <a href="delete_vehicle.php?id=<?= $v['vehicle_id'] ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this vehicle?')">
                   <i class="fa fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'layout_bottom.php'; ?>
