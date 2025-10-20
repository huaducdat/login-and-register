<?php
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../modules/users.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username && $email && $password) {
        if (registerUser($pdo, $username, $email, $password)) {
            $msg = "Registering successed. <a href='login.php'>Login</a>";
        } else {
            $msg = "Error. Perhaps email is exists.";
        }
    } else {
        $msg = "you need to fill all the information.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
    <h2>Register Account</h2>
    <form action="" method="post">
        <input type="text" name="username" placeholder="User's name">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Register</button>
    </form>
    <p><?= $msg ?></p>
</body>

</html>