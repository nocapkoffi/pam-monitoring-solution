<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";
require_once "../includes/logger.php";

requireRole([1]);


// Check if user ID exists

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invalid user ID.");

}

$user_id = (int) $_GET['id'];


// Prevent administrator from deleting their own account

if ($user_id == $_SESSION['user_id']) {

    die("You cannot delete your own administrator account.");

}


// Get user information

$sql = "SELECT username, status
        FROM users
        WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $user_id
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user) {

    die("User not found.");

}


// Check if already deleted

if ($user['status'] === 'Deleted') {

    die("This user has already been deleted.");

}


// Soft delete the user

$sql = "UPDATE users
        SET status = 'Deleted'
        WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $user_id
]);


// Record activity

logActivity(
    $_SESSION['user_id'],
    "Deleted User",
    "User Management",
    "Soft deleted user: " . $user['username']
);


// Redirect back to users page

header("Location: users.php");

exit();

?>