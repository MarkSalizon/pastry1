<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        header("Location: dashboard.php");
    } else {
        $error = "Invalid email or password";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dough Re Mi | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-wrapper vintage-bg">
    <div class="brand-panel">
        <h1>Welcome yah!</h1>
        <p>
            Fresh pastries are waiting for you.<br>
            Login to continue.
        </p>
    </div>

    <div class="form-panel">
        <div class="form-box">
            <h2>Login</h2>

            <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

            <form method="POST">
                <div class="input-group">
                    <input type="email" name="email" required placeholder=" ">
                    <label>Email Address</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" required placeholder=" ">
                    <label>Password</label>
                </div>

                <button type="submit" name="login">Login</button>
            </form>

            <div class="switch">
                Don’t have an account? <a href="signup.php">Sign Up</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
