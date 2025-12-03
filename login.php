<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(!$username || !$password) {
        echo "Fill all fields"; exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute(['username'=>$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        echo "Login successful!";
        // Here you can start a session and store user info
        session_start();
        $_SESSION['user'] = $user['username'];
    } else {
        echo "Invalid username or password";
    }
}
?>
