<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Users - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Users</h1>
  <form method="get" action="/admin/users"><input type="text" name="q" placeholder="Search" /> <button>Search</button></form>
  <table class="w-full bg-white mt-4">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= htmlspecialchars($u['status']) ?></td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
          <td>
            <form method="post" action="/admin/users/action" style="display:inline">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <button name="action" value="suspend">Suspend</button>
              <button name="action" value="activate">Activate</button>
              <button name="action" value="delete">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
