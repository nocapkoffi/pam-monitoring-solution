<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";
require_once "../includes/logger.php";

requireRole([1]);


// Validate user ID

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invalid user ID.");

}

$user_id = (int) $_GET['id'];


// Get current user status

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


// Toggle status

$new_status = ($user['status'] === 'Active')
    ? 'Inactive'
    : 'Active';


// Update database

$sql = "UPDATE users
        SET status = :status
        WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":status" => $new_status,
    ":id" => $user_id
]);


// Log activity

logActivity(
    $_SESSION['user_id'],
    "Changed User Status",
    "User Management",
    "Changed user " . $user['username'] .
    " status from " . $user['status'] .
    " to " . $new_status
);


// Redirect back

header("Location: users.php");

exit();

?>