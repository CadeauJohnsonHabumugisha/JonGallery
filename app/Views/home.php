<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="home-page bg-gray-100 text-gray-900">
  <?php include __DIR__ . '/partials/navigation.php'; ?>

  <main>
    <section class="home-hero">
      <div class="hero-copy">
        <p class="eyebrow">A considered place for visual work</p>
        <h1>Make space for<br><em>what you see.</em></h1>
        <p class="hero-intro">Discover striking images and moving stories from an open community of creators.</p>
        <div class="hero-actions">
          <a href="/gallery" class="button button-dark">Explore the gallery <span aria-hidden="true">&#8594;</span></a>
          <a href="/register" class="text-link">Join the community</a>
        </div>
      </div>
      <div class="visual-mosaic" aria-label="Featured photography" role="img">
        <div class="mosaic-image image-large"></div>
        <div class="mosaic-image image-top"></div>
        <div class="mosaic-image image-bottom"></div>
        <div class="mosaic-label"><span>01</span><span>Featured work</span></div>
      </div>
    </section>

    <section class="feature-strip" aria-label="JonGellery highlights">
      <div><strong>01</strong><span>Find your next point of view</span></div>
      <div><strong>02</strong><span>Share work that stays with people</span></div>
      <div><strong>03</strong><span>Images, video, and everything between</span></div>
    </section>
  </main>

  <footer class="site-footer"><span>&copy; JonGellery</span><span>Built for visual thinkers</span></footer>
  <script src="/assets/js/theme.js"></script>
</body>
</html>
