<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn = !empty($_SESSION['user_id']);
?>
<nav class="site-nav" aria-label="Main navigation">
  <div class="site-nav-inner">
    <a href="/" class="brand" aria-label="JonGellery home"><span>J</span> JonGellery</a>
    <div class="nav-links">
      <a href="/gallery">Gallery</a>
      <?php if ($isLoggedIn): ?>
        <a href="/user/dashboard">Dashboard</a>
        <a href="/user/gallery">My Gallery</a>
        <a href="/user/favorites">Favorites</a>
        <a href="/user/upload" class="nav-register">Upload media</a>
        <a href="/logout">Logout</a>
      <?php else: ?>
        <a href="/login">Login</a>
        <a href="/register" class="nav-register">Register</a>
      <?php endif; ?>
      <button id="theme-toggle" class="theme-toggle" type="button" aria-label="Toggle color theme">Dark</button>
    </div>
  </div>
</nav>