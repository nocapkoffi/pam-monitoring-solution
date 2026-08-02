<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);

// Open Alerts
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM alerts
    WHERE status='Unread'
");
$stmt->execute();
$openAlerts = $stmt->fetchColumn();

// Failed Logins
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM login_logs
    WHERE status='Failed'
");
$stmt->execute();
$failedLogins = $stmt->fetchColumn();

// Successful Logins
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM login_logs
    WHERE status='Success'
");
$stmt->execute();
$successfulLogins = $stmt->fetchColumn();

// Activities
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM activity_logs
");
$stmt->execute();
$totalActivities = $stmt->fetchColumn();

echo json_encode([
    "alerts"=>$openAlerts,
    "failed"=>$failedLogins,
    "success"=>$successfulLogins,
    "activities"=>$totalActivities
]);