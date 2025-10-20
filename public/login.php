<?php
session_start();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../modules/users.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $user = getUserByEmail($pdo, $email);
    if ($user && password_verify($password, $user['PASSWORD'])) {
        $_SESSION['user'] = $user;
        header('Location: welcome.php');
        exit;
    } else {
        $msg = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        form {
            width: 300px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        input {
            padding: 8px;
        }

        button {
            padding: 10px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Login</h2>
    <form action="" method="POST">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Login</button>
    </form>
    <p><?= $msg ?></p>
</body>

</html>