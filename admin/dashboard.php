<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);


// ==========================================
// USER STATISTICS
// ==========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM users WHERE status != 'Deleted'"
);

$stmt->execute();

$total_users = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM users WHERE status = 'Active'"
);

$stmt->execute();

$active_users = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM users WHERE status = 'Inactive'"
);

$stmt->execute();

$inactive_users = $stmt->fetchColumn();


// ==========================================
// LOGIN STATISTICS
// ==========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM login_logs"
);

$stmt->execute();

$total_logins = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM login_logs WHERE status = 'Failed'"
);

$stmt->execute();

$failed_logins = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM login_logs WHERE status = 'Success'"
);

$stmt->execute();

$successful_logins = $stmt->fetchColumn();


// ==========================================
// ACTIVITY STATISTICS
// ==========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM activity_logs"
);

$stmt->execute();

$total_activities = $stmt->fetchColumn();


// ==========================================
// SECURITY ALERT STATISTICS
// ==========================================

$stmt = $conn->prepare(
    "SELECT COUNT(*)
     FROM alerts
     WHERE status = 'Unread'"
);

$stmt->execute();

$open_alerts = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*)
     FROM alerts
     WHERE severity = 'High'
     AND status = 'Unread'"
);

$stmt->execute();

$high_alerts = $stmt->fetchColumn();


$stmt = $conn->prepare(
    "SELECT COUNT(*)
     FROM alerts
     WHERE severity = 'Critical'
     AND status = 'Unread'"
);

$stmt->execute();

$critical_alerts = $stmt->fetchColumn();


// ==========================================
// RECENT LOGIN ACTIVITY
// ==========================================

$stmt = $conn->prepare(
    "SELECT login_logs.*, users.username
     FROM login_logs
     JOIN users
     ON login_logs.user_id = users.id
     ORDER BY login_logs.id DESC
     LIMIT 10"
);

$stmt->execute();

$recent_logins = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ==========================================
// RECENT PRIVILEGED ACTIVITIES
// ==========================================

$stmt = $conn->prepare(
    "SELECT activity_logs.*, users.username
     FROM activity_logs
     JOIN users
     ON activity_logs.user_id = users.id
     ORDER BY activity_logs.id DESC
     LIMIT 10"
);

$stmt->execute();

$recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ==========================================
// RECENT SECURITY ALERTS
// ==========================================

$stmt = $conn->prepare(
    "SELECT alerts.*, users.username
     FROM alerts
     LEFT JOIN users
     ON alerts.user_id = users.id
     ORDER BY alerts.created_at DESC
     LIMIT 5"
);

$stmt->execute();

$recent_alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>


<div class="container-fluid py-4">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white">
                Dashboard
            </h2>

            <p class="text-secondary mb-0">
                Welcome back,
                <strong>
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </strong>
            </p>

        </div>

        <div>

            <a href="alerts.php" class="btn btn-danger">

                <i class="fas fa-bell"></i>

                Alerts

                <span class="badge bg-light text-dark">

                    <?php echo $open_alerts; ?>

                </span>

            </a>

        </div>

    </div>


    <!-- Statistic Cards -->

    <div class="row g-4">


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-secondary">

                                Total Users

                            </small>

                            <h2 class="fw-bold">

                                <?php echo $total_users; ?>

                            </h2>

                        </div>

                        <i class="fas fa-users fa-3x text-primary"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-secondary">

                                Active Users

                            </small>

                            <h2 class="fw-bold text-success">

                                <?php echo $active_users; ?>

                            </h2>

                        </div>

                        <i class="fas fa-user-check fa-3x text-success"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-secondary">

                                Failed Logins

                            </small>

                            <h2 id="failedLogins" class="fw-bold text-warning">

                                <?php echo $failed_logins; ?>

                            </h2>

                        </div>

                        <i class="fas fa-user-lock fa-3x text-warning"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-secondary">

                                Open Alerts

                            </small>

                            <<h2 id="openAlerts" class="fw-bold text-danger">

                                <?php echo $open_alerts; ?>

                            </h2>

                        </div>

                        <i class="fas fa-triangle-exclamation fa-3x text-danger"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4 mt-1">


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <small class="text-secondary">

                        Successful Logins

                    </small>

                    <h2 id="successfulLogins" class="fw-bold text-info">

                        <?php echo $successful_logins; ?>

                    </h2>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <small class="text-secondary">

                        Activities

                    </small>

                    <<h2 id="activities" class="fw-bold">

                        <?php echo $total_activities; ?>

                    </h2>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <small class="text-secondary">

                        High Alerts

                    </small>

                    <h2 class="fw-bold text-warning">

                        <?php echo $high_alerts; ?>

                    </h2>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card shadow">

                <div class="card-body">

                    <small class="text-secondary">

                        Critical Alerts

                    </small>

                    <h2 class="fw-bold text-danger">

                        <?php echo $critical_alerts; ?>

                    </h2>

                </div>

            </div>

        </div>

    </div>

    <hr class="my-5">



    <div class="row mt-4">

    <div class="col-lg-8">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                Login Statistics

            </div>

            <div class="card-body">

                <canvas
                    id="loginChart"
                    data-success="<?php echo $successful_logins; ?>"
                    data-failed="<?php echo $failed_logins; ?>">
                </canvas>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">

                System Status

            </div>

            <div class="card-body">

                <p>🟢 Database Connected</p>

                <p>🟢 Authentication Online</p>

                <p>🟢 Activity Logger Running</p>

                <p>🟡 Open Alerts:
                    <strong><?php echo $open_alerts; ?></strong>
                </p>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
     RECENT SECURITY ALERTS
========================================== -->

<div class="card shadow mb-4">

    <div class="card-header bg-danger text-white">

        <h5 class="mb-0">

            <i class="fas fa-triangle-exclamation"></i>

            Recent Security Alerts

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>User</th>

                        <th>Alert Type</th>

                        <th>Severity</th>

                        <th>Message</th>

                        <th>Status</th>

                        <th>Time</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($recent_alerts)): ?>

                    <?php foreach ($recent_alerts as $alert): ?>

                        <tr>

                            <td>

                                <?php echo htmlspecialchars($alert['username'] ?? 'Unknown'); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($alert['alert_type']); ?>

                            </td>

                            <td>

                                <?php

                                if ($alert['severity'] == "Critical") {

                                    echo '<span class="badge bg-danger">Critical</span>';

                                }

                                elseif ($alert['severity'] == "High") {

                                    echo '<span class="badge bg-warning text-dark">High</span>';

                                }

                                elseif ($alert['severity'] == "Medium") {

                                    echo '<span class="badge bg-info">Medium</span>';

                                }

                                else {

                                    echo '<span class="badge bg-success">Low</span>';

                                }

                                ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($alert['message']); ?>

                            </td>

                            <td>

                                <?php

                                if ($alert['status'] == "Unread") {

                                    echo '<span class="badge bg-danger">Unread</span>';

                                }

                                else {

                                    echo '<span class="badge bg-success">Read</span>';

                                }

                                ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($alert['created_at']); ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6" class="text-center">

                            No security alerts found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ==========================================
     RECENT LOGIN ACTIVITY
========================================== -->

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="fas fa-right-to-bracket"></i>

            Recent Login Activity

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>Username</th>

                        <th>Status</th>

                        <th>IP Address</th>

                        <th>Login Time</th>

                        <th>Logout Time</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($recent_logins)): ?>

                    <?php foreach ($recent_logins as $login): ?>

                        <tr>

                            <td>

                                <?php echo htmlspecialchars($login['username']); ?>

                            </td>

                            <td>

                                <?php

                                if ($login['status'] == "Success") {

                                    echo '<span class="badge bg-success">Success</span>';

                                } else {

                                    echo '<span class="badge bg-danger">Failed</span>';

                                }

                                ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($login['ip_address']); ?>

                            </td>

                            <td>

                                <?php echo htmlspecialchars($login['login_time']); ?>

                            </td>

                            <td>

                                <?php

                                echo $login['logout_time']

                                    ? htmlspecialchars($login['logout_time'])

                                    : '<span class="badge bg-warning text-dark">Still Logged In</span>';

                                ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5" class="text-center">

                            No login activity found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ==========================================
     RECENT PRIVILEGED ACTIVITIES
========================================== -->

<div class="card shadow mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-list-check"></i>

            Recent Privileged Activities

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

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

                <?php if (!empty($recent_activities)): ?>

                    <?php foreach ($recent_activities as $activity): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($activity['username']); ?></td>

                            <td><?php echo htmlspecialchars($activity['action']); ?></td>

                            <td><?php echo htmlspecialchars($activity['module']); ?></td>

                            <td><?php echo htmlspecialchars($activity['description']); ?></td>

                            <td><?php echo htmlspecialchars($activity['ip_address']); ?></td>

                            <td><?php echo htmlspecialchars($activity['created_at']); ?></td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6" class="text-center">

                            No privileged activity found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once "../layouts/footer.php"; ?>