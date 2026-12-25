<?php
/**
 * Local Development & Demo Sample Data Seeder (CLI Only)
 * Usage: php seed-dev.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: CLI only.\n");
}

require __DIR__ . '/portal/app/bootstrap.php';

$adminEmail = 'coach@bjj.local';
$admin = user_find_by_email($adminEmail);
if (!$admin) {
    $admin = user_create('Head Instructor', $adminEmail, 'admin', 'black', 1);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymAdmin2026!', PASSWORD_DEFAULT), $admin['id']]);
}

$memberEmail = 'member@bjj.local';
$member = user_find_by_email($memberEmail);
if (!$member) {
    $member = user_create('Alex Taylor', $memberEmail, 'member', 'blue', 0);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymMember2026!', PASSWORD_DEFAULT), $member['id']]);
}

$uid = (int)$member['id'];
$aid = (int)$admin['id'];

foreach (['b01', 'b02', 'b03', 'b04', 'b05', 'b06', 'bw_01', 'bw_02'] as $itemKey) {
    progress_toggle($uid, $itemKey, true, 'sensei', $aid, 'Verified in sample seed');
}

if (count(user_training_list($uid, 5)) === 0) {
    foreach ([['Gi Class', 'Knee-Cut Passing & Closed Guard Escapes', 90, 'Moderate', '3x6 min positional rounds from half guard.'], ['No-Gi Open Mat', 'Body-Lock Passing & Back Control', 60, 'High', 'Focused on seatbelt hand-fighting.']] as $idx => $log) {
        training_log_add($uid, [
            'discipline' => 'bjj',
            'log_date' => date('Y-m-d', strtotime('-' . (($idx + 1) * 2) . ' days')),
            'activity_type' => $log[0],
            'title' => $log[1],
            'duration_mins' => $log[2],
            'intensity' => $log[3],
            'notes' => $log[4],
        ]);
    }
}

if ((int)db()->query("SELECT COUNT(*) FROM fight_records WHERE user_id = $uid")->fetchColumn() === 0) {
    $f = ['State BJJ Championship', 'State', 'Adult (18+) — Gi', 'IBJJF', 'M. Silva', 'win', 'Points (7–2)', 'Scored guard pass + mount.'];
    fight_record_add($uid, [
        'bout_date' => date('Y-m-d', strtotime('-14 days')),
        'competition' => $f[0],
        'event_level' => $f[1],
        'division' => $f[2],
        'ruleset' => $f[3],
        'opponent_name' => $f[4],
        'outcome' => $f[5],
        'method' => $f[6],
        'notes' => $f[7],
    ], $aid);
}

if (count(journal_entries_list($uid, true)) === 0) {
    $j = ['Knee-Shield Retention', 'Remember to keep top knee active and frame on the bicep before underhooking.'];
    journal_entry_add($uid, [
        'entry_date' => date('Y-m-d', strtotime('-1 days')),
        'title' => $j[0],
        'body' => $j[1],
        'visibility' => 'sensei',
    ]);
}

echo "Seeded bjj dev data OK (admin=$adminEmail, member=$memberEmail)\n";
