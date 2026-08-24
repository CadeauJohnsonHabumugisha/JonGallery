<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Upload - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="p-6">
  <h1 class="text-2xl font-bold mb-4">Upload Media</h1>
  <?php if (!empty($error)): ?>
    <div class="text-red-600 mb-2"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post" action="/user/upload" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
    <label class="block mb-2">File
      <input type="file" name="media" required class="w-full" />
    </label>
    <label class="block mb-2">Title
      <input type="text" name="title" class="w-full border p-2" />
    </label>
    <label class="block mb-2">Visibility
      <select name="visibility" class="w-full border p-2">
        <option value="public">Public</option>
        <option value="private">Private</option>
      </select>
    </label>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Upload</button>
  </form>
  </main>
</body>
<script src="/assets/js/theme.js"></script>
</html>
