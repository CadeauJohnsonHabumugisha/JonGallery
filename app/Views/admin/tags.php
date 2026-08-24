<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tags - Admin</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Tags</h1>
  <form method="post" action="/admin/tags/create" class="mb-4">
    <input type="text" name="name" placeholder="Tag name" required />
    <button>Create</button>
  </form>
  <table class="w-full bg-white">
    <thead><tr><th>Name</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($tags as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['name']) ?></td>
          <td><form method="post" action="/admin/tags/delete"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button>Delete</button></form></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
