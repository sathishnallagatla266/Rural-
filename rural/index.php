<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural Electrification - Powering Rural India</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="electrification.php">Electrification</a>
            <a href="contact.php">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>Welcome to Rural Electrification Program</h1>
            <p style="margin-top: 20px; line-height: 1.6;">Our mission is to provide reliable and affordable electricity to every rural household in India. Join us in illuminating lives and empowering communities through sustainable energy solutions.</p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 40px;">
                <div style="padding: 20px; background: #f9f9f9; border-radius: 8px;">
                    <h3>🎯 Vision</h3>
                    <p>100% electrification of rural areas by 2025</p>
                </div>
                <div style="padding: 20px; background: #f9f9f9; border-radius: 8px;">
                    <h3>💡 Impact</h3>
                    <p>Over 500,000 villages electrified</p>
                </div>
                <div style="padding: 20px; background: #f9f9f9; border-radius: 8px;">
                    <h3>🌱 Green Energy</h3>
                    <p>Promoting solar and renewable energy sources</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>