<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 600px; margin: 50px auto;">
            <h2>Contact Us</h2>
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $message = mysqli_real_escape_string($conn, $_POST['message']);
                
                $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
                if(mysqli_query($conn, $query)) {
                    echo "<div class='alert alert-success'>Message sent successfully! We'll get back to you soon.</div>";
                }
            }
            ?>
            <form method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" required></textarea>
                </div>
                <button type="submit">Send Message</button>
            </form>
            
            <div style="margin-top: 30px;">
                <h3>Contact Information</h3>
                <p>📞 Helpline: 1800-XXX-XXXX</p>
                <p>📧 Email: support@ruralelectric.gov.in</p>
                <p>📍 Address: Ministry of Power, New Delhi</p>
            </div>
        </div>
    </div>
</body>
</html>