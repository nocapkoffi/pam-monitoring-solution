<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/logger.php";

function loginUser($username, $password)
{
    global $conn;

    // Get user
    $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":username" => $username
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // User not found
    if (!$user) {
        return false;
    }

    // Check account status
    if ($user['status'] != "Active") {

        logLogin($user['id'], "Failed");

        return false;
    }

    // Wrong password
    // Wrong password
if (!password_verify($password, $user['password'])) {

    // Record failed login
    logLogin($user['id'], "Failed");

    // Count failed logins in the last 10 minutes
    $stmt = $conn->prepare("
        SELECT COUNT(*)
        FROM login_logs
        WHERE user_id = :user_id
        AND status = 'Failed'
        AND login_time >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)
    ");

    $stmt->execute([
        ":user_id" => $user['id']
    ]);

    $failed_attempts = (int)$stmt->fetchColumn();

    // Create alert after 5 failed attempts
    if ($failed_attempts >= 5) {

        // Check if an unread alert already exists
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM alerts
            WHERE user_id = :user_id
            AND alert_type = :alert_type
            AND status = 'Unread'
        ");

        $stmt->execute([
            ":user_id" => $user['id'],
            ":alert_type" => "Multiple Failed Login Attempts"
        ]);

        if ((int)$stmt->fetchColumn() == 0) {

            $message = "User {$user['username']} has made {$failed_attempts} failed login attempts within 10 minutes.";

            $stmt = $conn->prepare("
                INSERT INTO alerts
                (user_id, alert_type, severity, message, status)
                VALUES
                (:user_id, :alert_type, :severity, :message, :status)
            ");

            $stmt->execute([
                ":user_id" => $user['id'],
                ":alert_type" => "Multiple Failed Login Attempts",
                ":severity" => "High",
                ":message" => $message,
                ":status" => "Unread"
            ]);
        }
    }

    return false;
}
    
    // Successful login
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = $user['role_id'];

    logLogin($user['id'], "Success");

    return true;
}

?>