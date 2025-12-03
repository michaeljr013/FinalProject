<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!$username || !$password){
        echo "Please fill all fields";
        exit;
    }

    // Hash the password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    $stmt->execute([
        ':username' => $username,
        ':password' => $hashed
    ]);

    // ✅ Backup to JSON
    $stmt2 = $pdo->query("SELECT * FROM users");
    $users = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    file_put_contents('users_backup.json', json_encode($users, JSON_PRETTY_PRINT));

    echo "Registration successful!";
}
