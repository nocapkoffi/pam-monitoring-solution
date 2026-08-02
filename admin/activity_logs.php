<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);

$sql = "SELECT activity_logs.*, users.username
        FROM activity_logs
        LEFT JOIN users
        ON activity_logs.user_id = users.id
        ORDER BY activity_logs.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalActivities = count($activities);

$todayActivities = 0;
$adminActions = 0;
$modules = [];

foreach($activities as $activity){

    if(date("Y-m-d", strtotime($activity['created_at'])) == date("Y-m-d")){
        $todayActivities++;
    }

    if(($activity['username'] ?? '') == "admin"){
        $adminActions++;
    }

    if(!empty($activity['module'])){
        $modules[$activity['module']] = true;
    }
}

$totalModules = count($modules);

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="container-fluid py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold text-white">

<i class="fas fa-list-check"></i>

Activity Logs

</h2>

<p class="text-secondary">

Monitor privileged user activities across the system

</p>

</div>

<a href="dashboard.php" class="btn btn-primary">

<i class="fas fa-chart-line"></i>

Dashboard

</a>

</div>

<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Total Activities</small>

<h2><?php echo $totalActivities; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Today's Activities</small>

<h2 class="text-success">

<?php echo $todayActivities; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Admin Actions</small>

<h2 class="text-warning">

<?php echo $adminActions; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Modules Used</small>

<h2 class="text-info">

<?php echo $totalModules; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="card mb-4">

<div class="card-body">

<div class="input-group">

<span class="input-group-text">

<i class="fas fa-search"></i>

</span>

<input
type="text"
id="searchActivities"
class="form-control"
placeholder="Search activity logs...">

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

<i class="fas fa-history"></i>

Activity History

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-dark table-hover align-middle" id="activityTable">

<thead>

<tr>

<th>User</th>

<th>Action</th>

<th>Module</th>

<th>Description</th>

<th>IP Address</th>

<th>Time</th>

</tr>

</thead>

<tbody>

<?php foreach($activities as $activity): ?>

<tr>

<td><?php echo htmlspecialchars($activity['username'] ?? 'Unknown'); ?></td>

<td>

<span class="badge bg-primary">

<?php echo htmlspecialchars($activity['action']); ?>

</span>

</td>

<td><?php echo htmlspecialchars($activity['module']); ?></td>

<td><?php echo htmlspecialchars($activity['description']); ?></td>

<td><?php echo htmlspecialchars($activity['ip_address']); ?></td>

<td><?php echo htmlspecialchars($activity['created_at']); ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="../assets/js/activity_logs.js"></script>

<?php require_once "../layouts/footer.php"; ?>