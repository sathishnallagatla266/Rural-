<?php 
require_once __DIR__ . '/includes/db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Rural Electrification</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 500px; margin: 50px auto;">
            <h2>Create an Account</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $village = mysqli_real_escape_string($conn, $_POST['village']);
                $contact = mysqli_real_escape_string($conn, $_POST['contact']);

                $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
                if (mysqli_num_rows($check) > 0) {
                    echo "<div class='alert alert-error'>Email already registered!</div>";
                } else {
                    $query = "INSERT INTO users (name, email, password, village, contact_no) 
                              VALUES ('$name', '$email', '$password', '$village', '$contact')";
                    if (mysqli_query($conn, $query)) {
                        echo "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
                    } else {
                        echo "<div class='alert alert-error'>Registration failed!</div>";
                    }
                }
            }
            ?>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Village Name</label>
                    <input type="text" name="village">
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact">
                </div>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>