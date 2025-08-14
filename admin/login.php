<?php
session_start();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (($_POST['username']??'')==='admin' && ($_POST['password']??'')==='1234') {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php"); exit;
  } else $err="Username / password salah";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-600 to-purple-700 flex items-center justify-center p-4">
  <form method="post" class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 space-y-4">
    <h1 class="text-2xl font-bold text-center">Login Admin</h1>
    <input name="username" placeholder="Username" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
    <input name="password" type="password" placeholder="Password" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
    <button class="w-full bg-slate-900 hover:bg-slate-800 text-white rounded-lg py-2">Masuk</button>
    <?php if(!empty($err)): ?><p class="text-red-600 text-sm text-center"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  </form>
</body>
</html>
