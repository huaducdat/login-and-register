<?php
function registerUser($pdo, $username, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, PASSWORD) VALUES(?,?,?)");
    return $stmt->execute([$username, $email, $hash]);
}
function getUserByEmail($pdo, $email)
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
