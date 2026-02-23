<?php
session_start();
$error = "";
if($_POST){
    if($_POST['username']=="admin" && $_POST['password']=="1234"){
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="/election_portal/style.css?v=<?php echo filemtime(__DIR__ . '/../style.css'); ?>">
</head>
<body>
    <div class="admin-wrap">
        <div class="admin-card">
            <form method="post">
                <h2>Admin Login</h2>
                <?php if ($error !== "") { echo "<p class='admin-message-error'>".$error."</p>"; } ?>
                <input type="text" name="username" placeholder="Username"><br><br>
                <input type="password" name="password" placeholder="Password"><br><br>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
