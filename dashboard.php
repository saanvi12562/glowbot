<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="nav">
        <h2>GlowBot Dashboard</h2>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Start Your Skin Analysis</h2>
        <a class="btn" href="analysis.php">Start Analysis</a>
    </div>
</body>
</html>
