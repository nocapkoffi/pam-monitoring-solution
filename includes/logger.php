<?php

function logLogin($user_id, $status)
{
    global $conn;

    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql = "INSERT INTO login_logs 
            (user_id, login_time, ip_address, status)
            VALUES 
            (:user_id, NOW(), :ip_address, :status)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $user_id,
        ":ip_address" => $ip_address,
        ":status" => $status
    ]);
}


function logActivity($user_id, $action, $module, $description)
{
    global $conn;

    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql = "INSERT INTO activity_logs
            (user_id, action, module, description, ip_address)
            VALUES
            (:user_id, :action, :module, :description, :ip_address)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $user_id,
        ":action" => $action,
        ":module" => $module,
        ":description" => $description,
        ":ip_address" => $ip_address
    ]);
}

?>