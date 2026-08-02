<?php

require_once "../middleware/role_check.php";
require_once "../config/database.php";
require_once "../includes/logger.php";

requireRole([1]);

$message = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}

$user_id = (int) $_GET['id'];


// Fetch existing user
$sql = "SELECT * FROM users WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $user_id
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user) {
    die("User not found.");
}


// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role_id = $_POST['role_id'] ?? '';

    if (
        empty($full_name) ||
        empty($username) ||
        empty($email) ||
        empty($role_id)
    ) {

        $message = "All fields are required.";

    } else {

        try {

            $sql = "UPDATE users
                    SET full_name = :full_name,
                        username = :username,
                        email = :email,
                        role_id = :role_id
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":full_name" => $full_name,
                ":username" => $username,
                ":email" => $email,
                ":role_id" => $role_id,
                ":id" => $user_id
            ]);


            logActivity(
                $_SESSION['user_id'],
                "Updated User",
                "User Management",
                "Updated user: " . $username
            );


            $message = "User updated successfully!";


            // Refresh user data
            $sql = "SELECT * FROM users WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":id" => $user_id
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);


        } catch (PDOException $e) {

            $message = "Error: " . $e->getMessage();

        }

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit User - PAM</title>

</head>

<body>

<h1>Edit User</h1>

<p>
    <?php echo htmlspecialchars($message); ?>
</p>


<form method="POST">


<label>
Full Name:
</label>

<br>

<input
    type="text"
    name="full_name"
    value="<?php echo htmlspecialchars($user['full_name']); ?>"
    required
>

<br><br>


<label>
Username:
</label>

<br>

<input
    type="text"
    name="username"
    value="<?php echo htmlspecialchars($user['username']); ?>"
    required
>

<br><br>


<label>
Email:
</label>

<br>

<input
    type="email"
    name="email"
    value="<?php echo htmlspecialchars($user['email']); ?>"
    required
>

<br><br>


<label>
Role:
</label>

<br>

<select name="role_id" required>

    <option
        value="1"
        <?php if ($user['role_id'] == 1) echo "selected"; ?>
    >
        Administrator
    </option>

    <option
        value="2"
        <?php if ($user['role_id'] == 2) echo "selected"; ?>
    >
        Security Analyst
    </option>

    <option
        value="3"
        <?php if ($user['role_id'] == 3) echo "selected"; ?>
    >
        Auditor
    </option>

    <option
        value="4"
        <?php if ($user['role_id'] == 4) echo "selected"; ?>
    >
        User
    </option>

</select>


<br><br>


<button type="submit">
    Update User
</button>


</form>


<br>


<a href="users.php">
    ← Back to User Management
</a>

</body>

</html>