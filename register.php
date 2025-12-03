<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(!$username || !$password) {
        echo "Fill all fields"; exit;
    }

    // Hash the password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    try {
        $stmt->execute(['username'=>$username,'password'=>$hash]);
        echo "Registration successful!";
    } catch(PDOException $e) {
        if($e->getCode() == 23000){
            echo "Username already exists";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
