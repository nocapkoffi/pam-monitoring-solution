<?php

require_once "includes/session.php";
require_once "includes/auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (loginUser($username, $password)) {

        header("Location: admin/dashboard.php");
        exit();

    } else {

        $message = "Invalid username or password";

    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PAM Monitoring System Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <style>

        body{
            margin:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#0f172a;
            font-family:Segoe UI,sans-serif;
        }

        .login-card{

            width:430px;

            background:#1e293b;

            border-radius:18px;

            padding:40px;

            box-shadow:0 20px 40px rgba(0,0,0,.45);

            color:white;

        }

        .logo{

            text-align:center;

            margin-bottom:30px;

        }

        .logo i{

            font-size:55px;

            color:#3b82f6;

        }
        .logo i{
    f       ont-size:65px;
        }

        .logo h2{

            margin-top:15px;

            font-weight:bold;

        }

        .logo p{

            color:#94a3b8;

        }

        .form-control{

            background:#0f172a;

            border:1px solid #334155;

            color:white;

            height:48px;

        }

        .form-control:focus{

            background:#0f172a;

            color:white;

            border-color:#3b82f6;

            box-shadow:none;

        }


        .form-control::placeholder{
                    color:#94a3b8;
        }

        .input-group-text{

            background:#0f172a;

            border:1px solid #334155;

            color:#94a3b8;

        }

        .btn-login{

            width:100%;

            height:48px;

            background:#2563eb;

            border:none;

            border-radius:10px;

            color:white;

            font-weight:bold;

        }

        .btn-login{
            transition:.3s;
        }

        .btn-login:hover{

        background:#1d4ed8;

        transform:translateY(-2px);

        box-shadow:0 10px 25px rgba(37,99,235,.4);

        }


        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus{

        -webkit-text-fill-color:white;

        -webkit-box-shadow:0 0 0px 1000px #0f172a inset;

        transition:background-color 5000s ease-in-out 0s;

        }

    </style>

</head>

<body>

<div class="login-card">

    <div class="logo">

        <i class="fas fa-shield-alt"></i>

        <h2>PAM Monitor</h2>

        <p>Privileged Access Management Monitoring System</p>

    </div>

    <?php if($message!=""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-circle-exclamation"></i>

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label">

                Username

            </label>

            <div class="input-group">

                <span class="input-group-text">

                    <i class="fas fa-user"></i>

                </span>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter username"
                    required>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label">

                Password

            </label>

            <div class="input-group">

                <span class="input-group-text">

                    <i class="fas fa-lock"></i>

                </span>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required>

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="togglePassword()">

                    <i class="fas fa-eye" id="eyeIcon"></i>

                </button>

            </div>

        </div>

        <button type="submit" class="btn-login">

            <i class="fas fa-right-to-bracket"></i>

            Sign In

        </button>

        <div class="text-center mt-4 text-secondary">

        © 2026 PAM Monitoring System

        <br>

        University of Mines and Technology

        </div>

    </form>

</div>

<script>

function togglePassword(){

    let password=document.getElementById("password");

    let icon=document.getElementById("eyeIcon");

    if(password.type==="password"){

        password.type="text";

        icon.classList.remove("fa-eye");

        icon.classList.add("fa-eye-slash");

    }else{

        password.type="password";

        icon.classList.remove("fa-eye-slash");

        icon.classList.add("fa-eye");

    }

}

</script>

</body>

</html>