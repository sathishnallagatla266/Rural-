<?php 
include 'includes/db.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Rural Electrification</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">
        <div class="logo">⚡ Rural Electrification</div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="electrification.php">Request</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
            
            <h3 style="margin-top: 30px;">Your Electrification Requests</h3>
            <table>
                <thead>
                    <tr><th>Village</th><th>Households</th><th>Distance (km)</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php
                    $user_id = $_SESSION['user_id'];
                    $query = "SELECT * FROM electrification_requests WHERE user_id='$user_id' ORDER BY request_date DESC";
                    $result = mysqli_query($conn, $query);
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['village_name']}</td>";
                        echo "<td>{$row['household_count']}</td>";
                        echo "<td>{$row['distance_to_grid']}</td>";
                        echo "<td><strong>{$row['status']}</strong></td>";
                        echo "</tr>";
                    }
                    if(mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='4'>No requests yet. <a href='electrification.php'>Submit a request</a></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>