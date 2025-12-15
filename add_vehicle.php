<?php
include 'db.php';
date_default_timezone_set('Asia/Dhaka');

$title = "Add Vehicle";

/* ---------- HANDLE FORM SUBMISSION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $plate = $_POST['plate'];
    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $type  = $_POST['type'];

    $sql = "
        INSERT INTO Vehicles (number_plate, owner_name, phone, vehicle_type)
        VALUES ('$plate', '$name', '$phone', '$type')
    ";

    if ($conn->query($sql)) {
        header("Location: vehicles.php");
        exit;
    } else {
        $error = "Database error: " . $conn->error;
    }
}

/* ---------- UI ---------- */
include 'layout_top.php';
?>

<div class="card-ui">
    <a href="vehicles.php" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back to Vehicles
    </a>

    <h4 class="mt-3 mb-3">Add New Vehicle</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Number Plate</label>
            <input type="text" name="plate" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Owner Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Vehicle Type</label>
            <select name="type" class="form-control" required>
                <option value="">Select Type</option>
                <option value="Car">Car</option>
                <option value="Bike">Bike</option>
            </select>
        </div>

        <button class="btn btn-primary w-100">
            <i class="fa fa-save"></i> Save Vehicle
        </button>
    </form>
</div>

<?php include 'layout_bottom.php'; ?>
