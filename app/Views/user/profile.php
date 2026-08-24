<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profile - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="p-6">
  <h1 class="text-2xl font-bold mb-4">Profile</h1>
  <?php if (!empty($error)): ?><div class="text-red-600"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" action="/user/profile">
    <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
    <label>Name
      <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" class="w-full border p-2" />
    </label>
    <div class="mt-2">
      <button class="bg-blue-600 text-white px-3 py-2 rounded">Save</button>
      <a href="/user/change-password" class="ml-4">Change Password</a>
    </div>
  </form>
  </main>
</body>
<script src="/assets/js/theme.js"></script>
</html>
