<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="p-6">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Your Dashboard</h1>
  </div>
  <p class="text-gray-600">Welcome to your dashboard. Links:</p>
  <ul>
    <li><a href="/user/upload">Upload Media</a></li>
    <li><a href="/user/gallery">My Gallery</a></li>
  </ul>
  </main>
</body>
<script src="/assets/js/theme.js"></script>
</html>
