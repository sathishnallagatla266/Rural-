<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Rural Electrification</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 400px; margin: 50px auto;">
            <h2>Login to Your Account</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $password = $_POST['password'];

                $query = "SELECT * FROM users WHERE email='$email'";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) == 1) {
                    $user = mysqli_fetch_assoc($result);
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_email'] = $user['email'];
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-error'>Invalid password!</div>";
                    }
                } else {
                    echo "<div class='alert alert-error'>Email not found!</div>";
                }
            }
            ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>