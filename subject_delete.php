<?php
require "db.php";
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $st = $pdo->prepare("DELETE FROM subjects WHERE id=?");
    $st->execute([$id]);
}
header("Location: subjects.php");
exit;
