<?php

require_once __DIR__ . "/../includes/session.php";

function requireRole($allowedRoles)
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }

    if (!in_array($_SESSION['role_id'], $allowedRoles)) {
        http_response_code(403);

        die("Access Denied: You do not have permission to access this page.");
    }
}

?>