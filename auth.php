<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $valid_users = [
        'Admin' => 'pass@admiN1',
        'Anita' => 'pass@anitA2',
        'Sapta' => 'pass@saptA3',
        'Setya' => 'haloCantik' 
    ];

    if (isset($valid_users[$username])) {
        if ($valid_users[$username] === $password) {
            $_SESSION['username'] = $username;
            $_SESSION['status'] = 'login';
            header("Location: dashboard.php"); 
            exit;
        } else {
            header("Location: login.php?error=password");
            exit;
        }
    } else {
        header("Location: login.php?error=username");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>