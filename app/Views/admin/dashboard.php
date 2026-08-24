<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>
  <div class="grid grid-cols-3 gap-4">
    <div class="p-4 bg-white rounded shadow">Users: <?= htmlspecialchars($totals['users']) ?></div>
    <div class="p-4 bg-white rounded shadow">Media: <?= htmlspecialchars($totals['media']) ?></div>
  </div>
  <p class="mt-4"><a href="/admin/users">Manage Users</a></p>
</body>
</html>
