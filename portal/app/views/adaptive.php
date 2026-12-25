<?php /** @var array $adaptiveDescs */ ?>
<?php $meta = $adaptiveDescs['meta'] ?? []; $pathways = $adaptiveDescs['pathways'] ?? []; ?>
<section class="page-head">
  <div class="eyebrow">Para-BJJ · Inclusive Grappling</div>
  <h1><?= e($meta['title'] ?? 'Adaptive & Inclusive Jiu-Jitsu Guidelines') ?></h1>
  <p class="lede"><?= e($meta['note'] ?? '') ?></p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($pathways as $p): ?>
    <article class="card">
      <h2><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['summary']) ?></p>
      <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px; margin-top:12px;">
        <div>
          <strong>Takedowns &amp; Entries</strong>
          <p class="small"><?= e($p['takedowns_entries']) ?></p>
        </div>
        <div>
          <strong>Guard &amp; Top Control</strong>
          <p class="small"><?= e($p['guard_top']) ?></p>
        </div>
        <div>
          <strong>Submissions &amp; Safety</strong>
          <p class="small"><?= e($p['submissions_safety']) ?></p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
