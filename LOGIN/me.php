<?php
require_once '../config/database.php';

respond([
    'ok' => true,
    'csrf' => csrf_token(),
    'loggedIn' => isset($_SESSION['user_id']),
    'user' => isset($_SESSION['user_id']) ? [
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role']
    ] : null
]);