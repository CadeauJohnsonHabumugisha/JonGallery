<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Gallery - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="gallery-page">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="max-w-6xl mx-auto p-6">
    <div class="gallery-heading my-gallery-heading">
      <p class="gallery-kicker">Your visual archive</p>
      <h1>My Gallery</h1>
      <p class="gallery-subtitle">Your collection, kept together in one clear and beautiful space.</p>
      <a href="/user/upload" class="my-gallery-upload">Upload media</a>
    </div>
    <?php if (empty($items)): ?>
      <p class="text-gray-600">Your uploaded media will appear here.</p>
    <?php else: ?>
      <div class="photo-wall">
        <?php foreach ($items as $item): ?>
          <article class="wall-item">
            <?php if (strpos($item['mime_type'], 'image/') === 0): ?>
              <a href="/media/serve?id=<?= (int)$item['id'] ?>" class="lightbox-trigger" data-title="<?= htmlspecialchars($item['title']) ?>">
                <img class="gallery-hd-image" src="/media/serve?id=<?= (int)$item['id'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" loading="lazy" decoding="async">
              </a>
            <?php else: ?>
              <a href="/media?show=<?= (int)$item['id'] ?>">
                <div class="wall-video">Video</div>
              </a>
            <?php endif; ?>
            <div class="wall-overlay">
              <span><?= htmlspecialchars($item['title']) ?></span>
              <span class="wall-visibility"><?= htmlspecialchars($item['visibility']) ?></span>
            </div>
            <div class="wall-actions">
              <a href="/media?show=<?= (int)$item['id'] ?>">View</a>
              <a href="/media/download?id=<?= (int)$item['id'] ?>">Download</a>
              <form method="post" action="/user/media/delete" onsubmit="return confirm('Delete this media?');">
                <input type="hidden" name="media_id" value="<?= (int)$item['id'] ?>">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
                <button type="submit">Delete</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
  <?php include __DIR__ . '/../partials/lightbox.php'; ?>
</body>
<script src="/assets/js/theme.js"></script>
<script src="/assets/js/lightbox.js"></script>
</html>
