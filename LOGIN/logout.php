<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok'=>false],405);
}

verify_csrf();

$_SESSION = [];
session_destroy();

respond(['ok'=>true,'message'=>'Logout berhasil.']);