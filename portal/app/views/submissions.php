<?php /** @var array $submissions */ ?>
<section class="page-head">
  <div class="eyebrow">Submissions &amp; Legality · 関節技 · 絞技</div>
  <h1>Submissions, Chokes, Locks &amp; IBJJF Belt Legality</h1>
  <p class="lede">
    Primary upper-body locks, strangles, and leg entanglements with adult IBJJF competition legality notes.
  </p>
</section>

<div class="card">
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Submission</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Category</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">IBJJF Legality</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Mechanics &amp; Safety</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($submissions as $sub): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($sub['name']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($sub['category']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($sub['legality']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($sub['notes']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
