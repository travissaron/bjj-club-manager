<?php /** @var array $positions */ ?>
<section class="page-head">
  <div class="eyebrow">Positional Hierarchy · 柔術</div>
  <h1>Positional Map — Guards, Passing, Top Control &amp; Escapes</h1>
  <p class="lede">
    Core BJJ positional systems organized from foundational escapes and closed guard through open/half guard and high-percentage passing.
  </p>
</section>

<?php foreach ($positions as $section): ?>
  <div class="card" style="margin-bottom:20px;">
    <h2><?= e($section['title']) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Position / System</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Key Concepts</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Typical Belt</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($section['items'] as $item): ?>
            <tr>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($item['name']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($item['en']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($item['grade']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
