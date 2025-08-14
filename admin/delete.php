<?php
session_start();
require __DIR__.'/../db.php';
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$q = $conn->prepare("SELECT media_data FROM entries WHERE id=?");
$q->bind_param('i',$id);
$q->execute();
$res = $q->get_result();
if ($row = $res->fetch_assoc()) {
  if (!empty($row['media_data'])) {
    $path = __DIR__ . '/../' . $row['media_data'];
    if (file_exists($path)) @unlink($path);
  }
}
$stmt = $conn->prepare("DELETE FROM entries WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
header("Location: dashboard.php");
