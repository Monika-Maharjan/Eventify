<?php
require 'config.php';

$email = trim($_POST['email'] ?? '');
$pwd = $_POST['password'] ?? '';

if (!$email || !$pwd) {
    flash_set('error','Please fill all fields.');
    header('Location: index.php');
    exit;
}

$stmt = $mysqli->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$stmt->bind_param('s',$email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user || !password_verify($pwd, $user['password'])) {
    flash_set('error','Invalid email or password.');
    header('Location: index.php');
    exit;
}

// set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];
flash_set('success','Welcome back, '.$user['name']);
header('Location: index.php');
exit;
