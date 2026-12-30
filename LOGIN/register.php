<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok'=>false],405);
}

verify_csrf();
$data = get_input();

$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
    respond(['ok'=>false,'message'=>'Username tidak valid.'],422);
}

if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
    respond(['ok'=>false,'message'=>'Email tidak valid.'],422);
}

if (strlen($password)<10 || strlen($password)>72) {
    respond(['ok'=>false,'message'=>'Password harus 10–72 karakter.'],422);
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO users(username,email,password_hash,role)
         VALUES(:username,:email,:password,'member')"
    );

    $stmt->execute([
        'username'=>$username,
        'email'=>$email,
        'password'=>password_hash($password,PASSWORD_DEFAULT)
    ]);

    respond(['ok'=>true,'message'=>'Akun berhasil dibuat. Silakan login.']);

} catch (PDOException $e) {
    if ($e->getCode()==='23000') {
        respond(['ok'=>false,'message'=>'Username atau email sudah digunakan.'],409);
    }

    respond(['ok'=>false,'message'=>'Registrasi gagal.'],500);
}