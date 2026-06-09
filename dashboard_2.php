<?php
session_start();

if(!isset($_SESSION['reg'])) {
    header("Location: login_2.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/d.css">
</head>
<body>

<div class="dashboard-container">

    <h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>

    <div class="info-box">
        <p><strong>Registration No:</strong> <?php echo $_SESSION['reg']; ?></p>
    </div>

    <div class="actions">
        <a href="l_out.php" class="logout-btn">Logout</a>
        <a href="reveiew.html" class="Go_to-btn">Give Your Review</a>
    </div>

</div>

</body>
</html>