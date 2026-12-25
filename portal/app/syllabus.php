<?php
/**
 * BJJ Academy Manager — English-First Grading Syllabus
 * Sovereign standalone curriculum covering IBJJF-aligned belt & stripe progression:
 * Standing/Takedowns, Guard Passing & Top Control, Guard Retention & Sweeps, Escapes & Submissions.
 */
declare(strict_types=1);

/** Core BJJ Pillars */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => 'Position',
            'romaji' => 'Position Before Submission',
            'english' => 'Control First, Finish Second',
            'meaning' => 'Establish dominant positional control and balance before attacking submissions.',
            'author' => 'BJJ Fundamental Principle',
        ],
        'jita' => [
            'kanji' => 'Leverage',
            'romaji' => 'Efficiency Over Strength',
            'english' => 'Frames, Angles & Mechanics Beat Raw Force',
            'meaning' => 'Use skeletal frames, wedges, and hip movement so technique scales across size differences.',
            'author' => 'BJJ Fundamental Principle',
        ],
        'fukuda' => [
            'kanji' => 'Mat Culture',
            'romaji' => 'Leave the Ego at the Door',
            'english' => 'Tap Early, Train Safe, Elevate Your Partners',
            'meaning' => 'Consistent mat time and mutual trust with training partners drive long-term mastery.',
            'author' => 'BJJ Academy Standard',
        ],
    ];
}

/** Complete BJJ Belt Progression */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'White Belt — Foundations',
            'japanese' => 'White Belt · 0–1 Stripes',
            'belt' => 'White Belt',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory (0–3 months)',
            'points_required' => 0,
            'equivalency' => 'Entry level — Mat safety, breakfalls, shrimping, and positional survival',
            'purpose' => 'Safe falling, hip movement, positional hierarchy, and fundamental escapes.',
            'intro' => 'Focus on surviving bad positions calmly, protecting your neck and arms, and moving your hips.',
            'sections' => [
                'movement' => [
                    'title' => 'Mat Safety & Solo Movement',
                    'intro' => 'Essential solo mechanics used in every roll.',
                    'items' => [
                        'b01' => ['label' => 'Back & Side Breakfalls + Technical Stand-Up', 'sub' => 'Protecting the head and standing safely in base.'],
                        'b02' => ['label' => 'Hip Escape (Shrimping) & Bridging (Upa)', 'sub' => 'Creating space underneath heavy top pressure.'],
                        'b03' => ['label' => 'Mat Etiquette, Hygiene & Tapping Safely', 'sub' => 'Clean gi/rashguard, tapping early, and respecting the tap.'],
                    ],
                ],
                'positions' => [
                    'title' => 'Positional Hierarchy & Core Escapes',
                    'intro' => 'Understanding the major positions and how to get out of trouble.',
                    'items' => [
                        'b04' => ['label' => 'Closed Guard — Posture, Grip Breaking & Hip Bump Sweep', 'sub' => 'Keeping opponent broken down and attacking when they posture.'],
                        'b05' => ['label' => 'Mount Escape — Trap & Roll (Upa) and Elbow-Knee Escape', 'sub' => 'Recovering closed or half guard from bottom mount.'],
                        'b06' => ['label' => 'Side Control Escape — Frame & Hip Escape to Guard', 'sub' => 'Forearm frames on neck/hip before bridging and shrimping.'],
                    ],
                ],
            ],
        ],

        'white-stripes' => [
            'slug' => 'white-stripes',
            'level' => 1,
            'name' => 'White Belt — Stripes 2–4',
            'japanese' => 'White Belt · Advanced',
            'belt' => 'White Belt (Striped)',
            'belt_color' => '#D6DFDD',
            'belt_text' => '#0D1E1C',
            'min_time' => '6–12 months',
            'points_required' => 0,
            'equivalency' => 'Pre-Blue Belt Standard — Core passes, sweeps, and high-percentage submissions',
            'purpose' => 'Connecting basic takedowns, guard passes, sweeps, and primary submissions into chains.',
            'intro' => 'Build reliable fundamentals from both top and bottom without relying on athleticism.',
            'sections' => [
                'top' => [
                    'title' => 'Takedowns, Guard Passing & Top Control',
                    'intro' => 'Getting to the ground safely and passing the guard.',
                    'items' => [
                        'bw_01' => ['label' => 'Double Leg / Single Leg Takedown & Collar Drag', 'sub' => 'Level change, head position, and safe finish.'],
                        'bw_02' => ['label' => 'Closed Guard Break & Knee-Cut / Toreando Pass', 'sub' => 'Standing or kneeling guard break into controlled side control.'],
                        'bw_03' => ['label' => 'Side Control to Mount & Back Take Transitions', 'sub' => 'Maintaining chest-to-chest pressure while advancing.'],
                    ],
                ],
                'submissions' => [
                    'title' => 'Core Submissions & Bottom Attacks',
                    'intro' => 'High-percentage fundamentals from guard and mount.',
                    'items' => [
                        'bw_04' => ['label' => 'Scissor Sweep & Pendulum Sweep from Closed Guard', 'sub' => 'Off-balancing angles and smooth follow-up to mount.'],
                        'bw_05' => ['label' => 'Armbar from Guard & Mount', 'sub' => 'Angle cut, knee pinch, and controlled hip extension.'],
                        'bw_06' => ['label' => 'Triangle Choke & Rear Naked Choke (RNC)', 'sub' => 'Cutting the angle for triangle; seatbelt control for RNC.'],
                    ],
                ],
            ],
        ],

        'blue-belt' => [
            'slug' => 'blue-belt',
            'level' => 2,
            'name' => 'Blue Belt',
            'japanese' => 'Blue Belt · Intermediate',
            'belt' => 'Blue Belt',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12–24 months at White',
            'points_required' => 0,
            'equivalency' => 'IBJJF Blue Belt Standard — Complete fundamental game & open guard',
            'purpose' => 'Open guard retention, chaining passes/sweeps, and defending common submissions.',
            'intro' => 'Blue belt represents a solid command of all fundamental positions and the start of personal game development.',
            'sections' => [
                'guard' => [
                    'title' => 'Open Guard & Half Guard Systems',
                    'intro' => 'Controlling distance and sweeping active passers.',
                    'items' => [
                        'bb_01' => ['label' => 'Half Guard — Underhook Dogfight & Old School Sweep', 'sub' => 'Knee shield framing and winning the underhook battle.'],
                        'bb_02' => ['label' => 'De La Riva / Collar-Sleeve Open Guard Retention', 'sub' => '4 points of contact, hip mobility, and tripod/sickle sweeps.'],
                        'bb_03' => ['label' => 'Kimura & Guillotine Threats from Bottom & Top', 'sub' => 'Using submission threats to create sweeps or passes.'],
                    ],
                ],
                'passing' => [
                    'title' => 'Passing Chains & Back Control',
                    'intro' => 'Combining inside and outside passing.',
                    'items' => [
                        'bb_04' => ['label' => 'Knee Cut ↔ Smash Pass ↔ Leg Drag Combination', 'sub' => 'Reacting to opponent\'s hip frames and switching sides.'],
                        'bb_05' => ['label' => 'Back Control — Hand Fighting & Bow-and-Arrow / RNC', 'sub' => 'Trapping the defending arm and finishing cleanly.'],
                    ],
                ],
            ],
        ],

        'purple-belt' => [
            'slug' => 'purple-belt',
            'level' => 3,
            'name' => 'Purple Belt',
            'japanese' => 'Purple Belt · Advanced',
            'belt' => 'Purple Belt',
            'belt_color' => '#7C3AED',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 18–24 months at Blue',
            'points_required' => 0,
            'equivalency' => 'IBJJF Purple Belt Standard — Connected A-game, transitions & leg-lock defense',
            'purpose' => 'Seamless chaining across all ranges, timing-based counters, and teaching fundamentals.',
            'intro' => 'Purple belts connect positions fluidly, anticipate reactions two steps ahead, and mentor newer students.',
            'sections' => [
                'systems' => [
                    'title' => 'Chained Systems & Leg Entanglements',
                    'intro' => 'Modern Gi and No-Gi positional awareness.',
                    'items' => [
                        'bp_01' => ['label' => 'Single-Leg X / Ashi Garami Entries & Sweeps', 'sub' => 'Off-balancing standing passers and transitioning to passes.'],
                        'bp_02' => ['label' => 'Leg-Lock Defense & Boot/Heel-Slip Escapes', 'sub' => 'Clearing the knee line and countering straight ankle/heel hooks.'],
                        'bp_03' => ['label' => 'D\'Arce, Anaconda & Arm-Triangle Chains', 'sub' => 'Punishing turtle and side-control underhook escapes.'],
                    ],
                ],
            ],
        ],

        'brown-belt' => [
            'slug' => 'brown-belt',
            'level' => 4,
            'name' => 'Brown Belt',
            'japanese' => 'Brown Belt · Senior',
            'belt' => 'Brown Belt',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 18 months at Purple',
            'points_required' => 0,
            'equivalency' => 'IBJJF Brown Belt Standard — Refinement, pressure & teaching mastery',
            'purpose' => 'Micro-adjustments in pressure, timing, and high-level positional troubleshooting.',
            'intro' => 'Brown belt refines details—making every movement tighter, heavier, and more energy-efficient.',
            'sections' => [
                'refinement' => [
                    'title' => 'Pressure Passing, Counters & Teaching',
                    'intro' => 'High-efficiency jiu-jitsu and class leadership.',
                    'items' => [
                        'bbr_01' => ['label' => 'Over-Under & Body-Lock Pressure Passing', 'sub' => 'Shutting down dynamic open guards with hip and shoulder pressure.'],
                        'bbr_02' => ['label' => 'Late-Stage Submission Escapes & Counter-Attacks', 'sub' => 'Hitchhiker armbar escape, triangle posture counters, back-mount exits.'],
                        'bbr_03' => ['label' => 'Structured Class Coaching & Sparring Troubleshooting', 'sub' => 'Diagnosing student errors and running safe sparring rounds.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 5,
            'name' => 'Black Belt',
            'japanese' => 'Black Belt · Professor',
            'belt' => 'Black Belt',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12+ months at Brown',
            'points_required' => 0,
            'equivalency' => 'IBJJF Black Belt Standard — Complete technical & coaching stewardship',
            'purpose' => 'Mastery of personal system, full-spectrum defense, and stewardship of the academy.',
            'intro' => 'Black belt represents years of dedication on the mats, technical fluency across all positions, and leadership.',
            'sections' => [
                'mastery' => [
                    'title' => 'Black Belt Stewardship & Curriculum Mastery',
                    'intro' => 'Complete academy leadership.',
                    'items' => [
                        'bd_01' => ['label' => 'Complete Positional System Demonstration (Gi & No-Gi)', 'sub' => 'Takedown → Pass → Control → Submission chains.'],
                        'bd_02' => ['label' => 'Academy Coaching, Competition Cornering & Grading Assessment', 'sub' => 'Guiding students safely from white belt upward.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'White Belt (Foundations)',
        'white-stripes' => 'White Belt (2–4 Stripes)',
        'blue-belt' => 'Blue Belt',
        'purple-belt' => 'Purple Belt',
        'brown-belt' => 'Brown Belt',
        '1st-dan' => 'Black Belt',
        '2nd-dan' => 'Black Belt (1st–2nd Degree)',
        '3rd-dan' => 'Black Belt (3rd Degree+)',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array {
    return [];
}

function katame_waza_library(): array {
    return [];
}

function documents(): array {
    return [
        [
            'slug' => 'bjj-curriculum',
            'title' => 'BJJ Academy Curriculum & Belt Progression Guide',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Grading-Syllabus.pdf',
            'description' => 'Positional requirements, stripe criteria, and belt promotion standards.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Mat Etiquette, Hygiene & Safety Policy',
            'category' => 'Academy Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Skin hygiene, gi/no-gi gear rules, and safe sparring guidelines.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['jp' => 'Guard', 'rom' => 'Closed / Open Guard', 'en' => 'Bottom position controlling opponent with the legs'],
        ['jp' => 'Sweep', 'rom' => 'Raspagem', 'en' => 'Reversing from bottom guard to a dominant top position (2 pts)'],
        ['jp' => 'Pass', 'rom' => 'Passagem', 'en' => 'Clearing the opponent\'s legs to establish side control or mount (3 pts)'],
        ['jp' => 'Mount', 'rom' => 'Montada', 'en' => 'Sitting astride the opponent\'s torso (4 pts)'],
        ['jp' => 'Back', 'rom' => 'Pegada das Costas', 'en' => 'Controlling behind the opponent with hooks or body triangle (4 pts)'],
        ['jp' => 'KOB', 'rom' => 'Knee on Belly', 'en' => 'Pinning opponent\'s torso with knee pressure (2 pts)'],
        ['jp' => 'Tap', 'rom' => 'Tap Out', 'en' => 'Signal of submission to stop a lock or choke immediately'],
        ['jp' => 'Roll', 'rom' => 'Sparring / Rolling', 'en' => 'Live positional or free grappling rounds'],
        ['jp' => 'Flow', 'rom' => 'Flow Rolling', 'en' => 'Light, continuous technical movement without forcing submissions'],
        ['jp' => 'Shrimp', 'rom' => 'Hip Escape', 'en' => 'Fundamental hip movement to create space and recover guard'],
        ['jp' => 'Bridge', 'rom' => 'Upa', 'en' => 'Explosive hip elevation to off-balance a top opponent'],
        ['jp' => 'RNC', 'rom' => 'Mata Leão', 'en' => 'Rear Naked Choke from back control'],
        ['jp' => 'Armbar', 'rom' => 'Juji-gatame', 'en' => 'Straight elbow hyperextension lock'],
        ['jp' => 'Kimura', 'rom' => 'Double Wristlock', 'en' => 'Shoulder lock rotating the arm behind the back'],
        ['jp' => 'Triangle', 'rom' => 'Sankaku-jime', 'en' => 'Strangle using the legs around opponent\'s neck and one arm'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                    $failed++;
                } else {
                    $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                        $failed++;
                    } else {
                        $done++;
                    }
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
