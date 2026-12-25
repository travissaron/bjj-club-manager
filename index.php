<?php
/**
 * Public Landing Page & Syllabus Overview — BJJ Academy Manager (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your BJJ Academy');
$clubKanji = club_setting('club_kanji', '柔術 · BJJ');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — BJJ Positional Syllabus &amp; Training Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Brazilian Jiu-Jitsu positional curriculum, belt &amp; stripe progression, competition bout logs, mat-time tracking, and QR-verified certificates.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero {
      display: grid;
      grid-template-columns: 1.25fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 30px 0 50px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 40px;
    }
    .landing-poster { border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; border: 1px solid var(--border); }
    .landing-poster img { width: 100%; height: auto; display: block; }
    .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin: 30px 0 48px; }
    .feature-box { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); }
    .feature-box h3 { display: flex; align-items: center; gap: 10px; font-size: 19px; margin-bottom: 10px; }
    .prose-section { max-width: 820px; margin: 0 auto 48px; }
    .prose-section h2 { font-size: 26px; margin-top: 36px; margin-bottom: 14px; color: var(--accent); }
    .prose-section ul { padding-left: 24px; color: var(--text-2); }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) { .landing-hero { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'BJJ')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Academy')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#pillars">Pillars</a>
    <a href="#curriculum">Belt Progression</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Grappler Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="pillars" class="motto-showcase">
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
    <div class="motto-sub">Technique that scales across size differences</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">Tap Early</div>
    <div class="motto-romaji">Mat Culture</div>
    <div class="motto-trans">Train Safe, Elevate Your Partners</div>
    <div class="motto-sub">Leave the ego off the mat</div>
  </div>
</section>

<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Brazilian Jiu-Jitsu · Positional Curriculum & Mat Log')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Positional Mastery, Mat Time & Clean Progression.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'An independent, English-first positional curriculum, stripe/belt tracker, competition bout log, and kiosk portal for BJJ academies.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Academy Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Pro Shop</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Mat Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 Positional Hierarchy Map</h3>
    <p>Structured around Closed Guard, Open Guard (DLR, Spider, Butterfly, SLX, X-Guard), Half Guard, Passing, Side Control, Mount, Back Control, and Escapes.</p>
  </div>
  <div class="feature-box">
    <h3>⏱️ Mat-Time &amp; Stripe Tracking</h3>
    <p>Track Gi and No-Gi mat hours, positional sparring, and coach sign-offs across White, Blue, Purple, Brown, and Black Belt milestones.</p>
  </div>
  <div class="feature-box">
    <h3>🏆 Competition &amp; IBJJF Scoring</h3>
    <p>Log tournament matches with IBJJF points (4/3/2), advantages, penalties, submission finishes, and weight divisions.</p>
  </div>
  <div class="feature-box">
    <h3>♿ Para-BJJ &amp; Coach Seals</h3>
    <p>Includes Adaptive Jiu-Jitsu guidelines plus coach-uploaded seals for QR-verified belt and stripe certificates.</p>
  </div>
</section>

<section id="curriculum" class="prose-section">
  <h2>IBJJF-Aligned Belt &amp; Stripe Progression</h2>
  <ul>
    <li><strong>White Belt — Foundations &amp; Stripes 2–4</strong>: Breakfalls, shrimping, bridging, positional escapes, closed guard sweeps, basic passes, and core submissions.</li>
    <li><strong>Blue Belt</strong>: Open guard retention (DLR/Butterfly/Half), chained passing, submission defence, and 2-to-3 step attack combinations.</li>
    <li><strong>Purple Belt</strong>: Personal A-game guard/passing systems, back-take chains, transitions, and assistant coaching.</li>
    <li><strong>Brown Belt</strong>: High-pressure top game, leg-lock offence/defence (Ashi Garami), and teaching class blocks.</li>
    <li><strong>Black Belt</strong>: Complete positional mastery, competition or coaching leadership, and academy stewardship.</li>
  </ul>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Academy Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Academy Seal · 柔術')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">BJJ Academy Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
