<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Change Password - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <main class="p-6">
  <h1 class="text-2xl font-bold mb-4">Change Password</h1>
  <?php if (!empty($error)): ?><div class="text-red-600"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" action="/user/change-password">
    <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
    <label>Current password
      <input type="password" name="current_password" class="w-full border p-2" required />
    </label>
    <label>New password
      <input type="password" name="new_password" class="w-full border p-2" required />
    </label>
    <div class="mt-2"><button class="bg-blue-600 text-white px-3 py-2 rounded">Change Password</button></div>
  </form>
  </main>
</body>
<script src="/assets/js/theme.js"></script>
</html>
