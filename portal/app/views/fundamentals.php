<?php /** @var array $principles */ ?>
<section class="page-head">
  <div class="eyebrow">BJJ Pillars &amp; Mat Culture · 柔術</div>
  <h1>BJJ Pillars, Mat Culture &amp; Safety</h1>
  <p class="lede">
    Core principles of Brazilian Jiu-Jitsu: positional hierarchy, leverage over strength, and safe training culture.
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>Core Pillars</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['pillars'] as $p): ?>
        <li style="margin-bottom:8px;">
          <strong><?= e($p['title']) ?>:</strong> <?= e($p['desc']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Mat Etiquette &amp; Hygiene</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['etiquette'] as $rule): ?>
        <li style="margin-bottom:8px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
