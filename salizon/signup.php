<?php
include "db.php";

if (isset($_POST['signup'])) {
    // Get user input
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Prepare the SQL query to insert data into the database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        // Redirect to login page after successful sign-up
        header("Location: login.php");
        exit(); // Make sure the script stops after redirection
    } else {
        echo "Error: " . $stmt->error; // Show error if insertion fails
    }

    $stmt->close(); // Close the prepared statement
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sweet Cravings | Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="brand-panel">
        <h1>Dough Re Mi</h1>
        <p>
            Where every pastry is baked with love.<br>
            Join us and enjoy exclusive treats.
        </p>
    </div>

    <div class="form-panel">
        <div class="form-box">
            <h2>Create Account</h2>

            <form method="POST">
                <div class="input-group">
                    <input type="text" name="name" required placeholder=" ">
                    <label>Full Name</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" required placeholder=" ">
                    <label>Email Address</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" required placeholder=" ">
                    <label>Password</label>
                </div>

                <button type="submit" name="signup">Sign Up</button>
            </form>

            <div class="switch">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
