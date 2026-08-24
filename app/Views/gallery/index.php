<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gallery - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="gallery-page">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="max-w-6xl mx-auto p-6">
    <div class="gallery-heading">
      <p class="gallery-kicker">JonGellery collection</p>
      <h1>Gallery</h1>
      <p class="gallery-subtitle">A curated view of images and moving stories from our community.</p>
    </div>
    <?php if (empty($items)): ?>
      <p class="text-gray-600">No public media yet.</p>
    <?php else: ?>
      <div class="photo-wall" role="list" aria-label="Gallery">
      <?php foreach ($items as $it): ?>
        <?php $thumbUrl = '/media/thumb?id=' . $it['id']; $fullUrl = '/media/serve?id=' . $it['id']; ?>
        <article role="listitem" class="wall-item">
          <?php if (strpos($it['mime_type'], 'image/') === 0): ?>
            <a href="<?= $fullUrl ?>" class="lightbox-trigger" data-title="<?= htmlspecialchars($it['title']) ?>" aria-label="View <?= htmlspecialchars($it['title']) ?>">
              <img class="gallery-hd-image" src="<?= $fullUrl ?>" alt="<?= htmlspecialchars($it['title']) ?>" loading="lazy" decoding="async">
            </a>
          <?php else: ?>
            <a href="/media?show=<?= $it['id'] ?>" aria-label="View <?= htmlspecialchars($it['title']) ?>">
              <div class="wall-video">Video: <?= htmlspecialchars($it['title']) ?></div>
            </a>
          <?php endif; ?>
          <div class="wall-overlay"><span><?= htmlspecialchars($it['title']) ?></span></div>
          <div class="wall-actions"><a href="/media?show=<?= (int)$it['id'] ?>">View</a><a href="/media/download?id=<?= (int)$it['id'] ?>">Download</a></div>
        </article>
      <?php endforeach; ?>
      </div>

      <nav aria-label="Pagination" class="gallery-pagination">
        <ul>
        <?php if ($page > 1): ?>
          <li><a href="?page=<?= $page-1 ?>" rel="prev">&#8592; Previous</a></li>
        <?php endif; ?>
        <li class="page-status">Page <?= $page ?> of <?= $totalPages ?></li>
        <?php if ($page < $totalPages): ?>
          <li><a href="?page=<?= $page+1 ?>" rel="next">Next &#8594;</a></li>
        <?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </main>
  <?php include __DIR__ . '/../partials/lightbox.php'; ?>
  <script src="/assets/js/theme.js"></script>
  <script src="/assets/js/lightbox.js"></script>
</body>
</html>
