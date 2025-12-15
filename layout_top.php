<!DOCTYPE html>
<html>
<head>
<title><?= $title ?? 'Parking System' ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background:#f4f7fb;
    font-family:'Inter', sans-serif;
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
.sidebar a:hover { background:rgba(255,255,255,.2); }

.content {
    margin-left:250px;
    padding:30px;
}
.card-ui {
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
}
.back-btn {
    text-decoration:none;
    color:#0d6efd;
    font-weight:600;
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
