<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reports - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <h1 class="text-2xl font-bold mb-4">Reports</h1>
  <table class="w-full bg-white">
    <thead><tr><th>Media</th><th>Reason</th><th>Reporter</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    <?php foreach ($reports as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['media_title']) ?></td>
        <td><?= htmlspecialchars($r['reason']) ?></td>
        <td><?= htmlspecialchars($r['reporter']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
        <td><?= htmlspecialchars($r['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
