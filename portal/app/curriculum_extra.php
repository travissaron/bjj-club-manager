<?php
/**
 * BJJ Academy Manager — Native Positional & Submission Libraries (MIT)
 *
 * Covers BJJ Principles & Mat Culture, Positional Hierarchy (Guards, Top Control,
 * Back, Escapes), Submissions & IBJJF Belt Legality, and IBJJF Scoring & Coaching.
 */
declare(strict_types=1);

function bjj_principles_and_etiquette(): array {
    return [
        'pillars' => [
            ['title' => 'Position Before Submission', 'desc' => 'Establish dominant positional control and break your opponent\'s posture/base before attacking a submission.'],
            ['title' => 'Leverage & Frames Over Strength', 'desc' => 'Use skeletal frames, wedges, and hip angles so technique scales across size and strength differences.'],
            ['title' => 'Tap Early, Respect the Tap', 'desc' => 'Tapping is how you learn and stay on the mat. Release every submission immediately upon a physical or verbal tap.'],
            ['title' => 'Hygiene & Mat Safety', 'desc' => 'Clean gi/rashguard every session, short nails, cover cuts, wear footwear off the mat, and never jump guard without coach approval.'],
        ],
        'etiquette' => [
            'Wash your gi, belt/rashguard, and gear after every class; never step onto the mat barefoot from the bathroom.',
            'Tap early—never test your ego against a locked-in joint lock or strangle.',
            'Match rolling intensity to your partner\'s size, age, and belt level.',
            'Check the IBJJF belt-legality rules before attempting neck cranks, wristlocks, or leg locks in live rolling.',
        ],
    ];
}

function bjj_positional_curriculum(): array {
    return [
        'closed_guard' => [
            'title' => 'Closed Guard (Bottom & Passing)',
            'items' => [
                ['name' => 'Posture Control & Grip Breaking', 'en' => '2-on-1 sleeve breaks, collar-drag posture breaks, knee-pull disruption', 'grade' => 'White Belt'],
                ['name' => 'Hip Bump, Scissor & Pendulum Sweeps', 'en' => 'Core sweeps triggered by opponent posture or cross-body reach', 'grade' => 'White Belt'],
                ['name' => 'Standing & Kneeling Guard Breaks', 'en' => 'Posture, hip-pinning, standing stagger, and knee-in-tailbone passes', 'grade' => 'White – Blue'],
            ],
        ],
        'open_half_guard' => [
            'title' => 'Open Guard & Half Guard',
            'items' => [
                ['name' => 'Butterfly, De La Riva (DLR) & Spider/Lasso', 'en' => 'Hook sweeps, off-balancing angles, and collar-sleeve retention', 'grade' => 'Blue – Purple'],
                ['name' => 'Knee-Shield & Underhook Half Guard', 'en' => 'Coyote/dogfight sweep, deep half, and lockdown recovery', 'grade' => 'Blue – Brown'],
                ['name' => 'Single-Leg X (Ashi Garami) & X-Guard', 'en' => 'Technical stand-up sweeps and off-balance transitions', 'grade' => 'Purple – Black'],
            ],
        ],
        'top_passing' => [
            'title' => 'Guard Passing & Top Control',
            'items' => [
                ['name' => 'Toreando, Knee-Cut & Leg-Drag Passes', 'en' => 'Outside speed passing vs inside pressure passing', 'grade' => 'White – Blue'],
                ['name' => 'Over-Under & Smash Passing', 'en' => 'Heavy hip pressure, pinning the far hip, and clearing hooks', 'grade' => 'Blue – Brown'],
                ['name' => 'Side Control, North-South & Knee-on-Belly', 'en' => 'Crossface/underhook control, transitions, and mount entries', 'grade' => 'White – Blue'],
            ],
        ],
        'mount_back_escapes' => [
            'title' => 'Mount, Back Control & Escapes',
            'items' => [
                ['name' => 'Mount Maintenance & High Mount', 'en' => 'Grapevines, hip-switch base, and isolating the elbow', 'grade' => 'White – Blue'],
                ['name' => 'Back Control (Seatbelt, Hooks & Body Triangle)', 'en' => 'Chasing the back from turtle/mount and hand-fighting sequences', 'grade' => 'White – Purple'],
                ['name' => 'Upa, Elbow-Knee & Side-Control Frame Escapes', 'en' => 'Surviving, framing, bridging, and recovering guard', 'grade' => 'White Belt'],
            ],
        ],
    ];
}

function bjj_submissions_and_escapes(): array {
    return [
        ['name' => 'Armbar (Juji-Gatame), Kimura & Americana', 'category' => 'Upper-Body Joint Locks', 'legality' => 'White Belt+ (Adult)', 'notes' => 'Isolate shoulder/elbow line; control hips before extending.'],
        ['name' => 'Triangle Choke, Arm-Triangle & Guillotine', 'category' => 'Strangles / Chokes', 'legality' => 'White Belt+ (Adult)', 'notes' => 'Cut the angle and close off carotid arteries cleanly—never crank the neck.'],
        ['name' => 'Rear Naked Choke (RNC), Bow & Arrow, Cross-Collar', 'category' => 'Back & Collar Chokes', 'legality' => 'White Belt+ (Adult)', 'notes' => 'Establish seatbelt/collar depth before finishing.'],
        ['name' => 'Omoplata & Ezekiel / Loop Choke', 'category' => 'Guard & Collar Attacks', 'legality' => 'White Belt+ (Adult)', 'notes' => 'Flatten the hips on Omoplata; protect posture on Loop/Ezekiel.'],
        ['name' => 'Straight Ankle Lock (Ashi Garami)', 'category' => 'Leg Locks', 'legality' => 'White Belt+ (Adult)', 'notes' => 'Keep toes pointed away from centreline; no inward reaping at White–Brown (Gi).'],
        ['name' => 'Wristlocks & Bicep/Calf Slicers', 'category' => 'Intermediate Locks', 'legality' => 'Blue (Wristlock) / Brown+ (Slicers)', 'notes' => 'Controlled application in training; know IBJJF rules before competing.'],
        ['name' => 'Kneebar, Toe Hold & Heel Hook (No-Gi)', 'category' => 'Advanced Leg Entanglements', 'legality' => 'Brown+ (Gi) / Black (IBJJF No-Gi Heel Hooks)', 'notes' => 'Strict catch-and-release etiquette in the gym; tap immediately on bite.'],
    ];
}

function bjj_sparring_and_ibjjf_scoring(): array {
    return [
        'points' => [
            ['action' => 'Mount / Back Control / Back Mount', 'pts' => '4 pts', 'notes' => 'Must stabilize control for 3 seconds.'],
            ['action' => 'Guard Pass', 'pts' => '3 pts', 'notes' => 'Clear legs and establish side control, north-south, or mount for 3 seconds.'],
            ['action' => 'Takedown / Sweep / Knee on Belly', 'pts' => '2 pts', 'notes' => 'Stabilize top position for 3 seconds.'],
            ['action' => 'Advantage / Penalty', 'pts' => 'Adv / Pen', 'notes' => 'Near-submissions/sweeps earn Advantages; stalling or illegal grips earn Penalties.'],
        ],
        'rolling_culture' => 'Classes typically combine positional sparring (specific starting positions with clear win conditions) and 5–6 minute free-rolling rounds. Communicate injuries before slapping and bumping.',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) {
        return $cache = ['meta' => [], 'pathways' => []];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) {
                $names[] = $item['label'];
            }
        }
    }
    foreach (bjj_positional_curriculum() as $cat) {
        foreach ($cat['items'] as $item) {
            $names[] = $item['name'] . ' — ' . $item['en'];
        }
    }
    foreach (bjj_submissions_and_escapes() as $sub) {
        $names[] = $sub['name'];
    }
    return array_values(array_unique($names));
}
