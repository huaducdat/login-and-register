<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UFT-8">
    <title>Welcome</title>
</head>

<body>
    <h2>Welcome, <?= htmlspecialchars($user['username']) ?>!</h2>
    <p>Email: <?= htmlspecialchars($user['email']) ?></p>
    <a href="logout.php">Logout</a>
</body>

</html>