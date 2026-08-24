<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Media</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Media Management</h1>
  <table class="w-full bg-white">
    <thead><tr><th>Title</th><th>Uploader</th><th>Visibility</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($media as $m): ?>
      <tr>
        <td><?= htmlspecialchars($m['title']) ?></td>
        <td><?= htmlspecialchars($m['uploader']) ?></td>
        <td><?= htmlspecialchars($m['visibility']) ?></td>
        <td><?= htmlspecialchars($m['status']) ?></td>
        <td>
          <form method="post" action="/admin/media/moderate" style="display:inline">
            <input type="hidden" name="media_id" value="<?= $m['id'] ?>">
            <button name="action" value="approve">Approve</button>
            <button name="action" value="reject">Reject</button>
            <button name="action" value="hide">Hide</button>
            <button name="action" value="delete">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
