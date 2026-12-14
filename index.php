<?php
$pageTitle = 'M Motors | 24/7 Luxury Car Rental in Tunis';
require __DIR__ . '/includes/header.php';
$fleet = [
  'BMW' => ['m2-front' => 'BMW M2', 'm2-rear' => 'BMW M2'],
  'Mercedes' => ['mercedes' => 'Mercedes-AMG E-Class'],
  'Range Rover' => ['range' => 'Range Rover', 'sport' => 'Range Rover Sport', 'sport-side' => 'Range Rover Sport', 'velar' => 'Range Rover Velar'],
];
?>
<div class="lock" id="lock" role="dialog" aria-modal="true" aria-label="Unlock M Motors" hidden>
  <button type="button" class="dial" id="dial">
    <i></i><i></i><i></i>
    <span class="core"><img src="assets/img/logo.png" alt="M logo"></span>
  </button>
  <p>Turn to unlock</p>
  <button type="button" class="skip" id="skip">Skip</button>
</div>
<script>if (!sessionStorage.getItem('open')) document.getElementById('lock').hidden = false;</script>

<section class="drive" id="service">
  <div class="shot a"></div><div class="shot b"></div>
  <h1>Your car comes to you.</h1>
  <p>Luxury BMW, Mercedes and Range Rover rental, 24 hours a day, 7 days a week.</p>
  <a href="#contact" class="btn btn-primary">Book a car</a>
  <div class="road" aria-hidden="true"></div>
</section>

<div class="strip" aria-hidden="true"><div>
  <?php for ($i = 0; $i < 2; $i++) foreach ($fleet as $cars) foreach ($cars as $img => $name): ?>
    <img src="assets/img/<?= $img ?>.jpg" alt="">
  <?php endforeach; ?>
</div></div>

<section class="fleet container" id="fleet">
  <?php foreach ($fleet as $brand => $cars): ?>
    <article class="car">
      <h2><?= $brand ?></h2>
      <div class="stage">
        <?php $i = 0; foreach ($cars as $img => $name): ?>
          <figure class="<?= $i++ ? '' : 'on' ?>" data-name="<?= $name ?>" style="--img:url('../img/<?= $img ?>.jpg')">
            <img src="assets/img/<?= $img ?>.jpg" alt="<?= $name ?>">
          </figure>
        <?php endforeach; ?>
      </div>
      <div class="bar">
        <strong class="name"><?= reset($cars) ?></strong>
        <?php if (count($cars) > 1): ?><button type="button" class="btn btn-ghost next">Next photo</button><?php endif; ?>
        <a href="#contact" class="btn btn-primary book">Book this car</a>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<section class="steps container" id="delivery">
  <h2>Three steps to the key</h2>
  <ol>
    <li><b>Book</b>Pick the car, date and address.</li>
    <li><b>We deliver</b>The car you rented comes to you.</li>
    <li><b>Take the key</b>Our agent hands it to you in person.</li>
  </ol>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
