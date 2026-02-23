<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/election_portal/style.css?v=<?php echo filemtime(__DIR__ . '/../style.css'); ?>">
</head>
<body>
    <div class="admin-wrap">
        <div class="admin-card">
            <h2>Admin Dashboard</h2>
            <p>Manage website updates from this panel.</p>
            <div class="admin-links">
                <a href="add_news.php">Add News</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
