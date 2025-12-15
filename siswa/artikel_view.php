<?php
session_start();
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0 && empty($_SESSION['viewed_artikel'][$id])) {
    $stmt = $pdo->prepare("UPDATE artikel SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['viewed_artikel'][$id] = true;
}
