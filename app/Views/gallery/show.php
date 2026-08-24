<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Media - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body>
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4"><?= htmlspecialchars($media['title']) ?></h1>
    <div class="bg-white p-4 rounded shadow">
      <?php if (strpos($media['mime_type'], 'image/') === 0): ?>
        <img src="/media/serve?id=<?= $media['id'] ?>" alt="<?= htmlspecialchars($media['title']) ?>" style="max-width:100%">
      <?php else: ?>
        <video controls width="100%" poster="">
          <source src="/media/serve?id=<?= $media['id'] ?>" type="<?= htmlspecialchars($media['mime_type']) ?>">
          Your browser does not support the video tag.
        </video>
      <?php endif; ?>
      <p class="mt-4 text-gray-700"><?= nl2br(htmlspecialchars($media['description'])) ?></p>
      <p class="text-sm text-gray-600 mt-2">Uploaded by <?= htmlspecialchars($media['uploader']) ?> on <?= htmlspecialchars($media['created_at']) ?></p>
      <div class="mt-4">
        <?php if ($media['downloads_allowed']): ?>
          <a href="/media/download?id=<?= $media['id'] ?>" class="bg-blue-600 text-white px-3 py-2 rounded">Download</a>
        <?php endif; ?>
        <form method="post" action="/favorite/add" style="display:inline">
          <input type="hidden" name="media_id" value="<?= $media['id'] ?>">
          <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
          <button class="ml-2 bg-green-600 text-white px-3 py-2 rounded">Favorite</button>
        </form>
        <form method="post" action="/favorite/remove" style="display:inline">
          <input type="hidden" name="media_id" value="<?= $media['id'] ?>">
          <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
          <button class="ml-2 bg-red-600 text-white px-3 py-2 rounded">Remove Favorite</button>
        </form>
        <form method="post" action="/report" style="display:inline;margin-left:8px">
          <input type="hidden" name="media_id" value="<?= $media['id'] ?>">
          <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
          <button class="ml-2 bg-yellow-600 text-white px-3 py-2 rounded">Report</button>
        </form>
      </div>
    </div>
  </main>
</body>
</html>
