<?php
/** @var array $user @var array $progress @var array $stats @var array $gradeCtx @var array $currentGradeStats @var array $nextGradeStats @var array $readiness @var array $mottos @var array $grades */
$firstName = explode(' ', $user['name'])[0];
$beltRank = $user['belt_rank'];
$curGrade = $gradeCtx['current_grade'];
$nextGrade = $gradeCtx['next_grade'];
$discRanks = user_discipline_ranks($user);
$bday = user_birthday_status($user);
?>

<!-- Core BJJ Pillars in Prominent Display -->
<section class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">Position</div>
    <div class="motto-romaji">Position Before Submission</div>
    <div class="motto-trans">Control First, Finish Second</div>
    <div class="motto-sub">Dominate base &amp; posture before attacking</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">Leverage</div>
    <div class="motto-romaji">Frames Over Strength</div>
    <div class="motto-trans">Angles &amp; Mechanics Beat Raw Force</div>
    <div class="motto-sub">Efficiency scales across size differences</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">Tap Early</div>
    <div class="motto-romaji">Mat Culture</div>
    <div class="motto-trans">Train Safe, Elevate Your Partners</div>
    <div class="motto-sub">Leave the ego off the mat</div>
  </div>
</section>

<!-- Hero Section -->
<?php if ($bday['is_birthday_window']): ?>
  <div class="callout" style="margin-bottom:16px; background:#fef3c7; border-left:4px solid #f59e0b; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <strong>🎂 Happy Birthday, <?= e($firstName) ?>!</strong>
      <?php if ($bday['fulfilled']): ?>
        <span>🎂🥋 Birthday Throws Tradition fulfilled for <?= (int)$bday['year'] ?> (<strong><?= (int)$bday['age'] ?> throws</strong>)!</span>
      <?php else: ?>
        <span>BJJ birthday tradition: roll <strong><?= (int)$bday['age'] ?> minutes</strong> or <strong><?= (int)$bday['age'] ?> positional rounds</strong>!</span>
      <?php endif; ?>
    </div>
    <?php if (!$bday['fulfilled']): ?>
      <form method="post" action="<?= e(url('/birthday-fulfill')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="target_user_id" value="<?= (int)$user['id'] ?>">
        <input type="hidden" name="return_to" value="/">
        <button type="submit" class="btn-sm primary">🎂🥋 Mark <?= (int)$bday['age'] ?> Throws Fulfilled</button>
      </form>
    <?php endif; ?>
  </div>
<?php endif; ?>
<section class="hero">
  <div>
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:10px; flex-wrap:wrap;">
      <?= user_avatar_html($user, 64) ?>
      <div>
        <div class="eyebrow" style="margin-bottom:4px;"><?= e(club_setting('hero_eyebrow')) ?></div>
        <h1 style="margin:0;"><?= e(t('home.welcome', ['name' => $firstName])) ?></h1>
      </div>
    </div>
    <p class="lede">
      Track your technical progression through the Kyu and Dan syllabus.
      Check off each throw, sequential Japanese recitation, pin, turnover, armlock, strangle, and kata set as you master it on the mat.
    </p>

    <div class="user-status-strip">
      <div class="status-item">
        <span class="muted small">Current Grade Held</span>
        <strong>
          <?= e($curGrade['belt'] ?? ucfirst($beltRank)) ?>
          <?= !empty($user['mon_rank']) ? ' · ' . e($user['mon_rank']) : '' ?>
          <?= !empty($user['advanced_track']) ? ' ★ (Advanced)' : '' ?>
        </strong>
      </div>
      <div class="status-item">
        <span class="muted small">Current Grade (<?= e($curGrade['name']) ?>)</span>
        <strong><?= $currentGradeStats['done'] ?> of <?= $currentGradeStats['total'] ?> requirements (<?= $currentGradeStats['pct'] ?>%)</strong>
      </div>
      <?php if ($gradeCtx['next_slug'] !== $gradeCtx['current_slug']): ?>
      <div class="status-item">
        <span class="muted small">Target Next Grade (<?= e($nextGrade['name']) ?>)</span>
        <strong><?= $nextGradeStats['done'] ?> of <?= $nextGradeStats['total'] ?> requirements (<?= $nextGradeStats['pct'] ?>%)</strong>
      </div>
      <?php endif; ?>
      <div class="status-item">
        <span class="muted small">Overall to Shodan (1st Dan)</span>
        <strong><?= $stats['done'] ?> of <?= $stats['total'] ?> requirements (<?= $stats['pct'] ?>%)</strong>
      </div>
      <div class="status-item">
        <span class="muted small">Next Grading Readiness</span>
        <strong>
          <?php if ($readiness['ready']): ?>
            <span class="status done">✓ Eligible for Assessment</span>
          <?php else: ?>
            <span class="status active"><?= $readiness['months_in_grade'] ?>/<?= $readiness['req_months'] ?> mo · <?= $readiness['hours_since_grade'] ?>h mat</span>
          <?php endif; ?>
        </strong>
      </div>
    </div>

    <?php if (!empty($discRanks)): ?>
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
      <?php foreach ($discRanks as $dk => $dr):
        $dName = supported_disciplines()[$dk] ?? strtoupper($dk);
      ?>
        <span class="badge"><?= e($dName) ?>: <strong><?= e($dr) ?></strong></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
      <div>
        <?= progress_bar($currentGradeStats['done'], $currentGradeStats['total'], "Current Grade (" . $curGrade['belt'] . "): " . $currentGradeStats['done'] . " of " . $currentGradeStats['total']) ?>
      </div>
      <?php if ($gradeCtx['next_slug'] !== $gradeCtx['current_slug']): ?>
      <div>
        <?= progress_bar($nextGradeStats['done'], $nextGradeStats['total'], "Next Grade (" . $nextGrade['belt'] . "): " . $nextGradeStats['done'] . " of " . $nextGradeStats['total']) ?>
      </div>
      <?php endif; ?>
      <div>
        <?= progress_bar($stats['done'], $stats['total'], "Overall Shodan Syllabus: " . $stats['done'] . " of " . $stats['total']) ?>
      </div>
    </div>

    <div class="hero-actions">
      <a href="<?= e(url('/grade/' . $gradeCtx['next_slug'])) ?>" class="btn primary">Continue <?= e($nextGrade['name']) ?> &rarr;</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn">🥋 <?= e(t('home.kiosk_btn')) ?></a>
      <a href="<?= e(url('/fights')) ?>" class="btn">Fight Record</a>
      <a href="<?= e(url('/training')) ?>" class="btn">Training Log</a>
      <a href="<?= e(url('/certificate')) ?>" class="btn">Grading Slip</a>
    </div>
  </div>

  <aside class="hero-side">
    <div class="hanko-header">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e(club_setting('club_name')) ?> Kaku-in Seal" width="62" height="62" class="hanko-seal">
      <div>
        <h3><?= e(club_setting('exam_card_title', 'Dojo Examination Standards')) ?></h3>
        <small class="muted"><?= e(club_setting('club_affiliation')) ?></small>
      </div>
    </div>
    <div class="pathway-box">
      <strong>1. Positional Hierarchy</strong>
      <ul>
        <li>Master escapes and survival before chasing low-percentage submissions.</li>
        <li>Connect takedowns, guard passes, top control, and back takes into seamless chains.</li>
      </ul>
    </div>
    <div class="pathway-box">
      <strong>2. Mat Time &amp; Stripes</strong>
      <ul>
        <li>Log Gi and No-Gi mat hours, positional sparring, and open-mat rounds toward each stripe and belt milestone.</li>
      </ul>
    </div>
    <div class="pathway-box" style="margin-bottom:0;">
      <strong>3. IBJJF-Aligned Progression</strong>
      <ul>
        <li><strong>White (0–4 Stripes)</strong>: Survival, escapes &amp; core submissions</li>
        <li><strong>Blue → Purple</strong>: Open guard retention, passing systems &amp; chains</li>
        <li><strong>Brown → Black</strong>: Top pressure, leg-lock fluency &amp; coaching</li>
      </ul>
      <div class="small muted" style="margin-top:8px; padding-top:8px; border-top:1px solid var(--border);">
        <strong>Your Readiness (<?= e($nextGrade['name']) ?>):</strong>
        <?= $readiness['months_in_grade'] ?>/<?= $readiness['req_months'] ?> mo <?= $readiness['time_met'] ? '✓' : '' ?> ·
        <?= $readiness['sessions_since_grade'] ?> sess (<?= $readiness['hours_since_grade'] ?>h)
        <?php if ($readiness['req_points'] > 0): ?>
          · <?= $readiness['points'] ?>/<?= $readiness['req_points'] ?> pts <?= $readiness['points_met'] ? '✓' : '' ?>
        <?php endif; ?>
      </div>
    </div>
  </aside>
</section>

<!-- Syllabus Grades Grid -->
<section>
  <div class="section-head">
    <div>
      <h2>The Grading Syllabus</h2>
      <p class="section-note">
        Club positional &amp; stripe curriculum mapped to domestic (<strong>AFBJJ</strong>) and international (<strong>IBJJF</strong>) belt, points, weight-class, and submission-legality standards (independent &amp; unaffiliated).
        Cards clearly indicate your <strong>Previous</strong>, <strong>Current</strong>, and <strong>Next Target</strong> belts.
      </p>
    </div>
  </div>

  <div class="modules">
    <?php foreach ($grades as $slug => $g):
      $gStats = grade_progress_stats((int)$user['id'], $slug);
      $isComplete = ($gStats['total'] > 0 && $gStats['done'] >= $gStats['total']);
      $isCurrent = ($gradeCtx['current_slug'] === $slug);
      $isNext = ($gradeCtx['next_slug'] === $slug && !$isCurrent);
      $isPrev = ($g['level'] < ($curGrade['level'] ?? 0));
    ?>
    <article class="card <?= $isComplete ? 'done' : '' ?> <?= $isCurrent ? 'current-grade' : '' ?>" style="--belt-color: <?= e($g['belt_color']) ?>; --belt-text: <?= e($g['belt_text']) ?>; <?= $isCurrent ? 'outline: 2px solid var(--accent);' : ($isNext ? 'outline: 2px dashed var(--gold);' : '') ?>">
      <div class="belt-bar">
        <span><?= e($g['belt']) ?></span>
        <span class="kanji"><?= e($g['japanese']) ?></span>
      </div>
      <div class="body">
        <div class="num">
          <span>
            Level <?= $g['level'] ?>
            <?php if ($isCurrent): ?>
              · <strong style="color:var(--accent);">Current Grade</strong>
            <?php elseif ($isNext): ?>
              · <strong style="color:var(--warn);">Next Target Grade</strong>
            <?php elseif ($isPrev): ?>
              · <span>Previous Grade</span>
            <?php endif; ?>
          </span>
          <?php if ($isComplete): ?>
            <span class="status done"><?= tick_svg() ?> <?= $gStats['done'] ?>/<?= $gStats['total'] ?> Done</span>
          <?php elseif ($gStats['done'] > 0 || $gStats['failed'] > 0): ?>
            <span class="status active"><?= $gStats['done'] ?> of <?= $gStats['total'] ?> Done<?= $gStats['failed'] > 0 ? ' (' . $gStats['failed'] . ' review)' : '' ?></span>
          <?php else: ?>
            <span class="status">0 of <?= $gStats['total'] ?> requirements</span>
          <?php endif; ?>
        </div>
        <h3><a href="<?= e(url("/grade/$slug")) ?>"><?= e($g['name']) ?></a></h3>
        <?php if (!empty($g['previous_gokyo_plus'])): ?>
          <div class="small" style="font-size:12.5px; font-weight:600; color:var(--accent-mid); background:var(--gold-bg); padding:4px 8px; border-radius:6px;">
            🥋 <?= e($g['previous_gokyo_plus']) ?>
          </div>
        <?php endif; ?>
        <p><?= e($g['purpose']) ?></p>
        <?php if (!empty($g['equivalency'])): ?>
          <div class="small muted" style="font-size:12px;">✓ <?= e($g['equivalency']) ?></div>
        <?php endif; ?>
        <div class="card-meta">
          <small class="muted">⏳ <?= e($g['min_time']) ?></small>
          <?php if ($g['points_required'] > 0): ?>
            <small class="muted">🏆 <?= $g['points_required'] ?> pts (contest)</small>
          <?php endif; ?>
        </div>
        <div class="card-progress">
          <?= progress_bar($gStats['done'], $gStats['total']) ?>
        </div>
        <div class="links">
          <a href="<?= e(url("/grade/$slug")) ?>" class="btn-sm">Open Checklist (<?= $gStats['done'] ?>/<?= $gStats['total'] ?>) &rarr;</a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- Quick Navigation to Specialized Libraries -->
<section class="libraries-section">
  <h2>Technical Reference Libraries &amp; Logs</h2>
  <div class="lib-grid">
    <a href="<?= e(url('/fundamentals')) ?>" class="lib-card">
      <div class="lib-icon">⛩️</div>
      <div class="lib-content">
        <h3>BJJ Pillars &amp; Mat Culture</h3>
        <p>Position before submission, leverage over strength, hygiene, and tap etiquette.</p>
      </div>
    </a>
    <a href="<?= e(url('/positions')) ?>" class="lib-card">
      <div class="lib-icon">🥋</div>
      <div class="lib-content">
        <h3>Positional Map</h3>
        <p>Closed Guard, Open Guard, Half Guard, Passing, Side Control, Mount, Back Control &amp; Escapes.</p>
      </div>
    </a>
    <a href="<?= e(url('/submissions')) ?>" class="lib-card">
      <div class="lib-icon">🔒</div>
      <div class="lib-content">
        <h3>Submissions &amp; Belt Legality</h3>
        <p>Joint locks, strangles, and leg entanglements with IBJJF adult belt legality notes.</p>
      </div>
    </a>
    <a href="<?= e(url('/officiating')) ?>" class="lib-card">
      <div class="lib-icon">⚖️</div>
      <div class="lib-content">
        <h3>IBJJF Scoring &amp; Rolling</h3>
        <p>Points hierarchy (4 / 3 / 2), advantages, penalties, and positional sparring culture.</p>
      </div>
    </a>
    <a href="<?= e(url('/adaptive')) ?>" class="lib-card">
      <div class="lib-icon" aria-hidden="true">♿</div>
      <div class="lib-content">
        <h3>Adaptive Jiu-Jitsu (Para-BJJ)</h3>
        <p>Seated-start, visual, hearing, neurodivergent, and limb-difference grappling adaptations.</p>
      </div>
    </a>
    <a href="<?= e(url('/terminology')) ?>" class="lib-card">
      <div class="lib-icon">📖</div>
      <div class="lib-content">
        <h3>BJJ Terminology Glossary</h3>
        <p>Positional, submission, and IBJJF refereeing terms.</p>
      </div>
    </a>
    <a href="<?= e(url('/fights')) ?>" class="lib-card">
      <div class="lib-icon">🏆</div>
      <div class="lib-content">
        <h3>Competition Bout Record</h3>
        <p>Track tournament matches, IBJJF weight divisions, points, and submission finishes.</p>
      </div>
    </a>
    <a href="<?= e(url('/training')) ?>" class="lib-card">
      <div class="lib-icon">📓</div>
      <div class="lib-content">
        <h3>Mat-Time &amp; Conditioning Log</h3>
        <p>Log Gi/No-Gi classes, positional sparring, open mats, and strength work.</p>
      </div>
    </a>
    <a href="<?= e(url('/kiosk')) ?>" class="lib-card">
      <div class="lib-icon">📱</div>
      <div class="lib-content">
        <h3>Academy Entrance Kiosk</h3>
        <p>Tablet-friendly 1-tap mat check-in for students arriving for Gi or No-Gi class.</p>
      </div>
    </a>
  </div>
</section>
