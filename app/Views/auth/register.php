<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - JonGellery</title>
  <link href="/assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <div class="flex items-center justify-center h-screen">
  <div class="w-full max-w-md bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Register</h2>
    <?php if (!empty($error)): ?>
      <div class="text-red-600 mb-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/register">
      <input type="hidden" name="_csrf" value="<?php echo \App\Core\Csrf::token(); ?>">
      <label class="block mb-2">Name
        <input type="text" name="name" required class="w-full border p-2 mt-1" />
      </label>
      <label class="block mb-2">Email
        <input type="email" name="email" required class="w-full border p-2 mt-1" />
      </label>
      <label class="block mb-2">Password
        <input type="password" name="password" required class="w-full border p-2 mt-1" />
      </label>
      <div class="flex justify-between items-center">
        <button class="bg-green-600 text-white px-4 py-2 rounded">Register</button>
        <a href="/login" class="text-sm text-blue-600">Login</a>
      </div>
    </form>
  </div>
  </div>
</body>
</html>
