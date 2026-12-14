<?php
require_once __DIR__ . '/php/config.php';
require_guest();
$pageTitle = 'Sign up | M Motors';
require __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="auth-card reveal">
    <p class="eyebrow">Join the garage</p>
    <h1>Create your account</h1>
    <p class="auth-sub">Keep track of your car bookings.</p>
    <?php if ($msg = flash('error')): ?>
      <p class="alert alert-error"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <form action="php/auth.php" method="post" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="signup">
      <label>
        <span>Full name</span>
        <input type="text" name="name" required autocomplete="name">
      </label>
      <label>
        <span>Email</span>
        <input type="email" name="email" required autocomplete="email">
      </label>
      <label>
        <span>Password</span>
        <input type="password" name="password" required minlength="8" autocomplete="new-password">
      </label>
      <label>
        <span>Confirm password</span>
        <input type="password" name="confirm" required minlength="8" autocomplete="new-password">
      </label>
      <button type="submit" class="btn btn-primary btn-block">Sign up</button>
    </form>
    <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
