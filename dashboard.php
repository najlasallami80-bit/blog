<?php
require_once __DIR__ . '/php/config.php';
require_auth();
$pageTitle = 'My Garage | M Motors';
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$inquiries = json_read(MESSAGES_FILE);
$myInquiries = array_values(array_filter($inquiries, fn($q) => ($q['user_id'] ?? '') === $_SESSION['user_id']));
require __DIR__ . '/includes/header.php';
?>

<section class="section dashboard">
  <div class="container">
    <div class="section-head">
      <h2>Hello, <?= htmlspecialchars($userName) ?></h2>
    </div>
    <div class="dashboard-grid">
      <article class="dash-card">
        <h3>Your bookings</h3>
        <?php if ($myInquiries === []): ?>
          <p class="muted">No bookings yet. <a href="index.php#fleet">Choose a car</a>.</p>
        <?php else: ?>
          <ul class="inquiry-list">
            <?php foreach (array_slice(array_reverse($myInquiries), 0, 5) as $item): ?>
              <li>
                <strong><?= htmlspecialchars($item['model'] ?? '') ?></strong>
                <span><?= htmlspecialchars($item['address'] ?? '') ?></span>
                <time><?= htmlspecialchars(substr($item['date'] ?? '', 0, 10)) ?></time>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
