<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";

requireRole([1]);

$sql = "SELECT users.*, roles.role_name
        FROM users
        JOIN roles ON users.role_id = roles.id
        WHERE users.status != 'Deleted'
        ORDER BY users.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="container-fluid py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold text-white">

<i class="fas fa-users"></i>

User Management

</h2>

<p class="text-secondary">

Manage privileged users and system accounts

</p>

</div>

<a href="add_user.php" class="btn btn-primary">

<i class="fas fa-user-plus"></i>

Add User

</a>

</div>

<?php

$totalUsers = count($users);

$activeUsers = 0;

$inactiveUsers = 0;

$adminUsers = 0;

foreach($users as $user){

    if($user['status']=="Active"){

        $activeUsers++;

    }

    if($user['status']=="Inactive"){

        $inactiveUsers++;

    }

    if(strtolower($user['role_name'])=="administrator" ||
       strtolower($user['role_name'])=="admin"){

        $adminUsers++;

    }

}

?>

<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Total Users</small>

<h2><?php echo $totalUsers; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Active Users</small>

<h2 class="text-success">

<?php echo $activeUsers; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Inactive Users</small>

<h2 class="text-warning">

<?php echo $inactiveUsers; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<small>Administrators</small>

<h2 class="text-info">

<?php echo $adminUsers; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="card mb-4">

<div class="card-body">

<input
type="text"
id="searchUsers"
class="form-control"
placeholder="Search users...">

</div>

</div>

<div class="card">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<i class="fas fa-table"></i>

Registered Users

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-dark table-hover align-middle" id="usersTable">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Username</th>

<th>Email</th>

<th>Role</th>

<th>Status</th>

<th>Created</th>

<th width="180">

Actions

</th>

</tr>

</thead>

<tbody>

<?php foreach($users as $user): ?>

<tr>

<td>

<?php echo $user['id']; ?>

</td>

<td>

<?php echo htmlspecialchars($user['full_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($user['username']); ?>

</td>

<td>

<?php echo htmlspecialchars($user['email']); ?>

</td>

<td>

<?php

if(strtolower($user['role_name'])=="administrator" ||
strtolower($user['role_name'])=="admin"){

echo '<span class="badge bg-danger">Admin</span>';

}else{

echo '<span class="badge bg-info">'.$user['role_name'].'</span>';

}

?>

</td>

<td>

<?php

if($user['status']=="Active"){

echo '<span class="badge bg-success">Active</span>';

}else{

echo '<span class="badge bg-warning text-dark">'.$user['status'].'</span>';

}

?>

</td>

<td>

<?php echo $user['created_at']; ?>

</td>

<td>

<a
href="edit_user.php?id=<?php echo $user['id']; ?>"
class="btn btn-sm btn-primary">

<i class="fas fa-pen"></i>

</a>

<a
href="toggle_user.php?id=<?php echo $user['id']; ?>"
class="btn btn-sm btn-warning">

<i class="fas fa-sync"></i>

</a>

<a
href="delete_user.php?id=<?php echo $user['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this user?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="../assets/js/users.js"></script>

<?php require_once "../layouts/footer.php"; ?>