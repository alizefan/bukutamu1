<?php
session_start();
require __DIR__.'/../db.php';
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

$where = "1";
$search = trim($_GET['search'] ?? '');
$date   = trim($_GET['date'] ?? '');

if ($search !== '') {
  $s = $conn->real_escape_string($search);
  $where .= " AND (name LIKE '%$s%' OR message LIKE '%$s%')";
}
if ($date !== '') {
  $d = $conn->real_escape_string($date);
  $where .= " AND DATE(created_at) = '$d'";
}

$res = $conn->query("SELECT * FROM entries WHERE $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <header class="sticky top-0 bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <h1 class="text-xl font-bold">Admin Buku Tamu</h1>
      <div class="flex items-center gap-3">
        <a href="../index.php" class="px-3 py-1 rounded border">Halaman Publik</a>
        <a href="logout.php" class="px-3 py-1 rounded bg-red-500 text-white">Keluar</a>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto p-4 md:p-6">
    <form class="grid sm:grid-cols-3 gap-3 mb-5">
      <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama / pesan" class="border rounded-lg px-3 py-2">
      <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" class="border rounded-lg px-3 py-2">
      <button class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4">Search</button>
    </form>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
      <table class="min-w-full">
        <thead class="bg-gray-100 text-left">
          <tr>
            <th class="px-4 py-2">ID</th>
            <th class="px-4 py-2">Nama</th>
            <th class="px-4 py-2">Pesan</th>
            <th class="px-4 py-2">Media</th>
            <th class="px-4 py-2">Tanggal</th>
            <th class="px-4 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
          <tr class="border-t hover:bg-gray-50">
            <td class="px-4 py-2"><?= $r['id'] ?></td>
            <td class="px-4 py-2"><?= htmlspecialchars($r['name']) ?></td>
            <td class="px-4 py-2 max-w-xl truncate" title="<?= htmlspecialchars($r['message']) ?>"><?= htmlspecialchars($r['message']) ?></td>
            <td class="px-4 py-2">
              <?php if (!empty($r['media_data'])):
                $base64 = base64_encode($r['media_data']);
                if ($r['media_type'] === 'image'): ?>
                  <img src="data:image/*;base64,<?= $base64 ?>" class="w-14 h-14 object-cover rounded">
                <?php elseif ($r['media_type'] === 'video'): ?>
                  <video src="data:video/*;base64,<?= $base64 ?>" class="w-20 rounded" controls></video>
                <?php elseif ($r['media_type'] === 'audio'): ?>
                  <audio src="data:audio/*;base64,<?= $base64 ?>" controls></audio>
                <?php endif; ?>
              <?php endif; ?>
            </td>
            <td class="px-4 py-2 text-sm text-slate-600"><?= $r['created_at'] ?></td>
            <td class="px-4 py-2">
              <div class="flex gap-2">
                <a href="edit.php?id=<?= $r['id'] ?>" class="px-3 py-1 rounded bg-yellow-400 hover:bg-yellow-500 text-white">Edit</a>
                <a href="delete.php?id=<?= $r['id'] ?>" class="px-3 py-1 rounded bg-red-500 hover:bg-red-600 text-white" onclick="return confirm('Hapus entri ini?')">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
