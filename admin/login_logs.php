<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);

$sql = "SELECT login_logs.*, users.username
        FROM login_logs
        LEFT JOIN users
        ON login_logs.user_id = users.id
        ORDER BY login_logs.login_time DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalLogins = count($logs);
$successful = 0;
$failed = 0;
$loggedIn = 0;

foreach($logs as $log){

    if($log['status']=="Success"){
        $successful++;
    }

    if($log['status']=="Failed"){
        $failed++;
    }

    if(empty($log['logout_time']) && $log['status']=="Success"){
        $loggedIn++;
    }

}

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>


<div class="container-fluid py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold text-white">

<i class="fas fa-right-to-bracket"></i>

Login Logs

</h2>

<p class="text-secondary">

Monitor all authentication attempts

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

<small>Total Logins</small>

<h2><?php echo $totalLogins; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Successful</small>

<h2 class="text-success">

<?php echo $successful; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Failed</small>

<h2 class="text-danger">

<?php echo $failed; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Currently Logged In</small>

<h2 class="text-info">

<?php echo $loggedIn; ?>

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
                id="searchLogs"
                class="form-control"
                placeholder="Search login logs...">

        </div>

    </div>

</div>

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="fas fa-list"></i>

            Authentication History

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle" id="logsTable">

                <thead>

                    <tr>

                        <th>User</th>

                        <th>Status</th>

                        <th>IP Address</th>

                        <th>Login Time</th>

                        <th>Logout Time</th>

                        <th>Session</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach($logs as $log): ?>

                <tr>

                    <td>

                        <?php echo htmlspecialchars($log['username'] ?? 'Unknown'); ?>

                    </td>

                    <td>

                        <?php

                        if($log['status']=="Success"){

                            echo '<span class="badge bg-success">Success</span>';

                        }else{

                            echo '<span class="badge bg-danger">Failed</span>';

                        }

                        ?>

                    </td>

                    <td>

                        <?php echo htmlspecialchars($log['ip_address']); ?>

                    </td>

                    <td>

                        <?php echo htmlspecialchars($log['login_time']); ?>

                    </td>

                    <td>

                        <?php

                        echo $log['logout_time']

                            ? htmlspecialchars($log['logout_time'])

                            : '<span class="badge bg-warning text-dark">Still Logged In</span>';

                        ?>

                    </td>

                    <td>

                        <?php

                        if(!empty($log['logout_time'])){

                            $login = strtotime($log['login_time']);

                            $logout = strtotime($log['logout_time']);

                            $minutes = round(($logout - $login)/60);

                            echo $minutes . " min";

                        }else{

                            echo "-";

                        }

                        ?>

                    </td>

                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once "../layouts/footer.php"; ?>