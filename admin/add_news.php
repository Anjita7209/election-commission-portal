<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../db.php");
$message = "";
$error = "";

if($_POST){
    $title = trim($_POST['title'] ?? "");
    $desc = trim($_POST['description'] ?? "");

    if (!$conn) {
        $error = "Database connection is not available.";
    } elseif ($title === "" || $desc === "") {
        $error = "Title and description are required.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO news(title,description) VALUES(?,?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $title, $desc);
            if (mysqli_stmt_execute($stmt)) {
                $message = "News added successfully.";
            } else {
                $error = "Failed to add news.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Unable to prepare request.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News</title>
    <link rel="stylesheet" href="/election_portal/style.css?v=<?php echo filemtime(__DIR__ . '/../style.css'); ?>">
</head>
<body>
    <div class="admin-wrap">
        <div class="admin-card">
            <form method="post">
                <h2>Add News</h2>
                <?php if ($message !== "") { echo "<p class='admin-message-success'>".$message."</p>"; } ?>
                <?php if ($error !== "") { echo "<p class='admin-message-error'>".$error."</p>"; } ?>
                <input type="text" name="title" placeholder="Title"><br><br>
                <textarea name="description" placeholder="Description"></textarea><br><br>
                <button type="submit">Add</button>
            </form>
            <div class="admin-links">
                <a href="dashboard.php">Back to Dashboard</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
