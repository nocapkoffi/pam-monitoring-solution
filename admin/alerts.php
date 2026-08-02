<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);


// ==========================================
// RESOLVE ALERT
// ==========================================

if (isset($_GET['resolve'])) {

    $alert_id = (int) $_GET['resolve'];

    $sql = "UPDATE alerts
            SET status = 'Read'
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":id" => $alert_id
    ]);

    header("Location: alerts.php");
    exit;
}


// ==========================================
// GET ALL ALERTS
// ==========================================

$sql = "SELECT
            alerts.*,
            users.username
        FROM alerts
        LEFT JOIN users
        ON alerts.user_id = users.id
        ORDER BY alerts.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute();

$alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ==========================================
// COUNT OPEN ALERTS
// ==========================================

$sql = "SELECT COUNT(*)
        FROM alerts
        WHERE status = 'Unread'";

$stmt = $conn->prepare($sql);

$stmt->execute();

$open_alerts = $stmt->fetchColumn();

?>

<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";

$highAlerts = 0;
$criticalAlerts = 0;
$resolvedAlerts = 0;

foreach($alerts as $alert){

    if($alert['severity']=="High"){
        $highAlerts++;
    }

    if($alert['severity']=="Critical"){
        $criticalAlerts++;
    }

    if($alert['status']=="Read"){
        $resolvedAlerts++;
    }

}
?>

<div class="container-fluid py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold text-white">

<i class="fas fa-triangle-exclamation"></i>

Security Alerts

</h2>

<p class="text-secondary">

Monitor and manage privileged access security events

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

<small>Total Alerts</small>

<h2>

<?php echo count($alerts); ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Open Alerts</small>

<h2 class="text-danger">

<?php echo $open_alerts; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>High Severity</small>

<h2 class="text-warning">

<?php echo $highAlerts; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Resolved</small>

<h2 class="text-success">

<?php echo $resolvedAlerts; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="card mb-4">

<div class="card-body">

<input
type="text"
id="searchAlerts"
class="form-control"
placeholder="Search security alerts...">

</div>

</div>

<div class="card">

<div class="card-header bg-danger text-white">

<h5 class="mb-0">

<i class="fas fa-bell"></i>

Alert History

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-dark table-hover align-middle" id="alertsTable">

<thead>

<tr class="<?php

switch($alert['severity']){

    case 'Critical':
        echo 'table-danger';
        break;

    case 'High':
        echo 'table-warning';
        break;

    default:
        echo '';

}

?>">

<th>ID</th>

<th>User</th>

<th>Alert Type</th>

<th>Severity</th>

<th>Message</th>

<th>Status</th>

<th>Time</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php foreach($alerts as $alert): ?>

<tr>

<td><?php echo $alert['id']; ?></td>

<td><?php echo htmlspecialchars($alert['username'] ?? 'Unknown User'); ?></td>

<td><?php echo htmlspecialchars($alert['alert_type']); ?></td>

<td>

<?php

switch($alert['severity']){

case "Critical":

echo '<span class="badge bg-danger">Critical</span>';

break;

case "High":

echo '<span class="badge bg-warning text-dark">High</span>';

break;

case "Medium":

echo '<span class="badge bg-info">Medium</span>';

break;

default:

echo '<span class="badge bg-success">Low</span>';

}

?>

</td>

<td><?php echo htmlspecialchars($alert['message']); ?></td>

<td>

<?php

if($alert['status']=="Read"){

echo '<span class="badge bg-success">Read</span>';

}else{

echo '<span class="badge bg-danger">Unread</span>';

}

?>

</td>

<td><?php echo htmlspecialchars($alert['created_at']); ?></td>

<td>

<?php if($alert['status']=="Unread"): ?>

<a
href="alerts.php?resolve=<?php echo $alert['id']; ?>"
class="btn btn-sm btn-success"
onclick="return confirm('Mark this alert as resolved?');">

<i class="fas fa-check"></i>

</a>

<?php else: ?>

<span class="badge bg-secondary">

Resolved

</span>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="../assets/js/alerts.js"></script>

<?php require_once "../layouts/footer.php"; ?>