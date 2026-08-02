<?php

require_once "includes/session.php";
require_once "config/database.php";


if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

    $sql = "UPDATE login_logs 
            SET logout_time = NOW()
            WHERE user_id = :user_id
            AND logout_time IS NULL
            ORDER BY id DESC
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $user_id
    ]);

}


session_destroy();


header("Location: login.php");

exit();

?>