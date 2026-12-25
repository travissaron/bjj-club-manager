<?php
/** @var array $user @var array $terms */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Terminology &amp; Scoring
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(term('venue')) ?> Vocabulary &amp; Competition Rules</div>
  <h1>Terminology &amp; Scoring</h1>
  <p class="lede">
    Essential Brazilian Jiu-Jitsu positions, commands, and competition scoring terms.
  </p>
</div>

<div class="panel">
  <div class="search-wrap">
    <input type="text" id="term-search" placeholder="Search terminology (Term, Portuguese/Context, Meaning)..." class="term-search-box">
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table" id="terms-table">
      <thead>
        <tr>
          <th>Term</th>
          <th>Portuguese / Context</th>
          <th>Meaning</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($terms as $t): ?>
        <tr class="term-row">
          <td class="kanji-col bold"><?= e($t['jp']) ?></td>
          <td class="bold"><?= e($t['rom']) ?></td>
          <td><?= e($t['en']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
