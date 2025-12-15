<?php
include 'db.php';

$vehicles = $conn->query("SELECT COUNT(*) c FROM Vehicles")->fetch_assoc()['c'];
$active   = $conn->query("SELECT COUNT(*) c FROM ParkingRecords WHERE exit_time IS NULL")->fetch_assoc()['c'];
$slots    = $conn->query("SELECT COUNT(*) c FROM ParkingSlots")->fetch_assoc()['c'];
$free     = $conn->query("SELECT COUNT(*) c FROM ParkingSlots WHERE status='Available'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard | Parking System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background:#f4f7fb;
    font-family: 'Inter', sans-serif;
}

.sidebar {
    width:230px;
    height:100vh;
    position:fixed;
    background:#0d6efd;
    padding:20px;
    color:white;
}

.sidebar a {
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    border-radius:8px;
    margin-bottom:5px;
}
.sidebar a:hover {
    background:rgba(255,255,255,.2);
}

.content {
    margin-left:250px;
    padding:30px;
}

.hero {
    background:white;
    border-radius:20px;
    padding:30px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.hero-text h2 {
    font-weight:700;
}
.hero-text p {
    color:#6c757d;
}

.hero img {
    max-width:220px;
}

.stat-card {
    border-radius:18px;
    padding:25px;
    background:white;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
    transition:.3s;
}
.stat-card:hover {
    transform:translateY(-5px);
}

.stat-icon {
    font-size:30px;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h4 class="mb-4">🚗 Parking</h4>
    <a href="index.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="vehicles.php"><i class="fa fa-car"></i> Vehicles</a>
    <a href="assign_parking.php"><i class="fa fa-square-parking"></i> Assign Slot</a>
    <a href="active_parking.php"><i class="fa fa-clock"></i> Active</a>
    <a href="history.php"><i class="fa fa-list"></i> History</a>
</div>

<div class="content">

<!-- HERO SECTION -->
<div class="hero mb-4">
    <div class="hero-text">
        <h2>Vehicle Parking Dashboard</h2>
        <p>Monitor vehicles, slots, and parking activity in real time.</p>
        <div class="mt-3">
            <a href="assign_parking.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Park New Vehicle
            </a>
        </div>
    </div>

    <!-- 2D Illustration -->
    <img src="https://cdn-icons-png.flaticon.com/512/744/744465.png" alt="Parking Illustration">
</div>

<!-- STATS -->
<div class="row g-4">

<div class="col-md-3">
<div class="stat-card">
    <div class="stat-icon text-primary">
        <i class="fa fa-car"></i>
    </div>
    <h4><?= $vehicles ?></h4>
    <p class="text-muted mb-0">Total Vehicles</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
    <div class="stat-icon text-warning">
        <i class="fa fa-clock"></i>
    </div>
    <h4><?= $active ?></h4>
    <p class="text-muted mb-0">Active Parking</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
    <div class="stat-icon text-success">
        <i class="fa fa-square-parking"></i>
    </div>
    <h4><?= $free ?>/<?= $slots ?></h4>
    <p class="text-muted mb-0">Available Slots</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
    <div class="stat-icon text-danger">
        <i class="fa fa-ban"></i>
    </div>
    <h4><?= $slots - $free ?></h4>
    <p class="text-muted mb-0">Occupied Slots</p>
</div>
</div>

</div>

</div>

</body>
</html>
