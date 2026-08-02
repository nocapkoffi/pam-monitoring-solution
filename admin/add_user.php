<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";
require_once "../includes/logger.php";

requireRole([1]);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';

    if (
        empty($full_name) ||
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($role_id)
    ) {

        $message = "All fields are required.";

    } else {

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            $sql = "INSERT INTO users
                    (full_name, username, email, password, role_id)
                    VALUES
                    (:full_name, :username, :email, :password, :role_id)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":full_name" => $full_name,
                ":username" => $username,
                ":email" => $email,
                ":password" => $hashed_password,
                ":role_id" => $role_id
            ]);

            logActivity(
                $_SESSION['user_id'],
                "Created User",
                "User Management",
                "Created user: " . $username
            );

            $message = "User created successfully!";

        } catch (PDOException $e) {

            $message = "Error: " . $e->getMessage();

        }

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add User - PAM</title>

</head>

<body>

<h1>Add New User</h1>

<p>
    <?php echo htmlspecialchars($message); ?>
</p>

<form method="POST">

    <label>Full Name:</label>
    <br>
    <input type="text" name="full_name" required>

    <br><br>

    <label>Username:</label>
    <br>
    <input type="text" name="username" required>

    <br><br>

    <label>Email:</label>
    <br>
    <input type="email" name="email" required>

    <br><br>

    <label>Password:</label>
    <br>
    <input type="password" name="password" required>

    <br><br>

    <label>Role:</label>
    <br>

    <select name="role_id" required>

        <option value="1">Administrator</option>
        <option value="2">Security Analyst</option>
        <option value="3">Auditor</option>
        <option value="4">User</option>

    </select>

    <br><br>

    <button type="submit">
        Create User
    </button>

</form>

<br>

<a href="users.php">
    ← Back to User Management
</a>

</body>

</html>