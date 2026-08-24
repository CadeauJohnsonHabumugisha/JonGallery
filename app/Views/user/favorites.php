<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Favorites - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="p-6">
  <h1 class="text-2xl font-bold mb-4">Favorites</h1>
  <?php if (empty($items)): ?>
    <p class="text-gray-600">You have no favorites yet.</p>
  <?php else: ?>
    <div class="grid grid-cols-4 gap-4">
      <?php foreach ($items as $it): ?>
        <div class="p-2 bg-white rounded shadow">
          <?php if (strpos($it['mime_type'],'image/')===0): ?>
            <a href="/media?show=<?= $it['id'] ?>"><img src="/media/thumb?id=<?= $it['id'] ?>" style="max-width:100%"></a>
          <?php else: ?>
            <a href="/media?show=<?= $it['id'] ?>"><div class="bg-gray-200 p-8 text-center">Video: <?= htmlspecialchars($it['title']) ?></div></a>
          <?php endif; ?>
          <div class="mt-2 text-sm"><?= htmlspecialchars($it['title']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  </main>
</body>
<script src="/assets/js/theme.js"></script>
</html>
