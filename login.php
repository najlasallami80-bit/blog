<?php
require_once __DIR__ . '/php/config.php';
require_guest();
$pageTitle = 'Log in | M Motors';
require __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="auth-card reveal">
    <p class="eyebrow">Welcome back</p>
    <h1>Log in to M Motors</h1>
    <p class="auth-sub">See your bookings.</p>
    <?php if ($msg = flash('error')): ?>
      <p class="alert alert-error"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <?php if ($msg = flash('success')): ?>
      <p class="alert alert-success"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <form action="php/auth.php" method="post" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="login">
      <label>
        <span>Email</span>
        <input type="email" name="email" required autocomplete="email">
      </label>
      <label>
        <span>Password</span>
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>
    <p class="auth-switch">New to M Motors? <a href="signup.php">Sign up</a></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
