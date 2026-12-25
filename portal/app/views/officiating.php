<?php /** @var array $scoring */ ?>
<section class="page-head">
  <div class="eyebrow">IBJJF Scoring &amp; Rolling · 柔術</div>
  <h1>IBJJF Scoring, Positional Sparring &amp; Rolling</h1>
  <p class="lede">
    Standard IBJJF points hierarchy, stabilization rules, and academy sparring culture.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>IBJJF Points Summary</h2>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Action / Position</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Score</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Criteria</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($scoring['points'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($row['action']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($row['pts']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['notes']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Academy Rolling Culture</h2>
  <p><?= e($scoring['rolling_culture']) ?></p>
</div>
