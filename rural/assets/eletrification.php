<?php 
include 'includes/db.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $households = mysqli_real_escape_string($conn, $_POST['households']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance']);
    $user_id = $_SESSION['user_id'];
    
    $query = "INSERT INTO electrification_requests (user_id, village_name, household_count, distance_to_grid) 
              VALUES ('$user_id', '$village', '$households', '$distance')";
    
    if(mysqli_query($conn, $query)) {
        $success = "Request submitted successfully!";
    } else {
        $error = "Failed to submit request!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Electrification</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 500px; margin: 50px auto;">
            <h2>Request Village Electrification</h2>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if(isset($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Village Name</label>
                    <input type="text" name="village" required>
                </div>
                <div class="form-group">
                    <label>Number of Households</label>
                    <input type="number" name="households" required>
                </div>
                <div class="form-group">
                    <label>Distance to Nearest Grid (km)</label>
                    <input type="number" step="0.01" name="distance" required>
                </div>
                <button type="submit">Submit Request</button>
            </form>
        </div>
    </div>
</body>
</html>