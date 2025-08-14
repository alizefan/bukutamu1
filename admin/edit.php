<?php
session_start();
require __DIR__.'/../db.php';
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$q = $conn->prepare("SELECT * FROM entries WHERE id=?");
$q->bind_param('i',$id);
$q->execute();
$res = $q->get_result();
$item = $res->fetch_assoc();
if (!$item) { die("Data tidak ditemukan"); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $stmt = $conn->prepare("UPDATE entries SET name=?, message=? WHERE id=?");
  $stmt->bind_param("ssi", $name, $message, $id);
  $stmt->execute();
  header("Location: dashboard.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Entri</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-6">
  <div class="max-w-lg mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit Entri</h1>
    <form method="post" class="space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input name="name" value="<?= htmlspecialchars($item['name']) ?>" class="w-full border rounded-lg px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Pesan</label>
        <textarea name="message" rows="4" class="w-full border rounded-lg px-3 py-2"><?= htmlspecialchars($item['message']) ?></textarea>
      </div>
      <div class="flex items-center gap-3">
        <a href="dashboard.php" class="px-4 py-2 rounded border">Batal</a>
        <button class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white">Simpan</button>
      </div>
    </form>
  </div>
</body>
</html>
