<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Categories - Admin</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Categories</h1>
  <form method="post" action="/admin/categories/create" class="mb-4">
    <input type="text" name="name" placeholder="Name" required />
    <input type="text" name="slug" placeholder="Slug (optional)" />
    <input type="text" name="description" placeholder="Description" />
    <button>Create</button>
  </form>
  <table class="w-full bg-white">
    <thead><tr><th>Name</th><th>Slug</th><th>Active</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td><?= htmlspecialchars($c['slug']) ?></td>
          <td><?= $c['active']? 'Yes':'No' ?></td>
          <td>
            <form method="post" action="/admin/categories/delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button>Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
