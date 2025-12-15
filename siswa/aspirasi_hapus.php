<?php
session_start();
require_once '../config/database.php';
check_role(['siswa']);
$user = get_user_data($pdo);

$pdo->prepare("DELETE FROM aspirasi WHERE id=? AND user_id=?")
    ->execute([$_GET['id'], $user['id']]);

header("Location: aspirasi.php");
