<?php
session_start();
include('../config/db.php');

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../index.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Thesis Archive System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { 
            height: 100%;
            margin: 0; 
            font-family: "Segoe UI", sans-serif; 
            background: #f7f9fc; 
        }
        .auth-wrapper { 
            display: flex; 
            min-height: 100vh; 
        }
        .auth-left {
            flex: 1;
            background: #1f2937;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }
        .auth-left h1 { 
            font-weight: 600; 
        }
        .auth-left p { 
            color: #d1d5db; 
            max-width: 420px; 
        }

        .auth-right {
            flex: 1.2;
            background: #f9fafb;
            padding: 60px 40px;
            overflow-y: auto;
        }
        .auth-card { 
            max-width: 420px; 
            margin: auto; 
        }

        .form-control { 
            padding: 12px; 
        }
        .btn-primary { 
            padding: 12px; 
            border-radius: 8px; 
            font-weight: 500; 
        }
        .link { 
             color: #2563eb;
             font-weight: 500; 
             text-decoration: none; }

    </style>
</head>
<body>

<div class="auth-wrapper">

    <!-- LEFT INFO PANEL -->
    <div class="auth-left">
        <div>
            <h1>Welcome Back</h1>
            <p>
                Login to access your thesis archive dashboard
                to submit, review, or manage academic theses.
            </p>
        </div>
    </div>

    <!-- RIGHT LOGIN FORM -->
    <div class="auth-right">
        <div class="auth-card">

            <h3 class="mb-4 text-center">Login</h3>

            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

            </form>

            <div class="text-center mt-4">
                <span class="text-muted">Don't have an account?</span>
                <a href="register.php" class="link">Sign up</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
