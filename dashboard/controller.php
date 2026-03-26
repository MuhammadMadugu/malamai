<?php 
session_start();

// ── Auth guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // static login for demo
}

// ── Static student data (instead of DB) ─────────────────────
$student = [
    'fullname' => 'Muhammad Ibrahim',
    'hizb_current' => 12,
    'ayah_position' => 5,
    'batch_size' => 3,
    'total_sessions' => 18,
    'avg_score' => 84
];

// ── Static attempts history ─────────────────────────────────
$attempts = [
    ['score'=>78,'created_at'=>'2026-03-10','surah_name'=>'Al-Baqarah','ayah_from'=>1,'ayah_to'=>5],
    ['score'=>82,'created_at'=>'2026-03-12','surah_name'=>'Al-Baqarah','ayah_from'=>6,'ayah_to'=>10],
    ['score'=>88,'created_at'=>'2026-03-14','surah_name'=>'Al-Baqarah','ayah_from'=>11,'ayah_to'=>15],
    ['score'=>91,'created_at'=>'2026-03-16','surah_name'=>'Al-Baqarah','ayah_from'=>16,'ayah_to'=>20],
    ['score'=>85,'created_at'=>'2026-03-18','surah_name'=>'Al-Baqarah','ayah_from'=>21,'ayah_to'=>25],
    ['score'=>89,'created_at'=>'2026-03-20','surah_name'=>'Al-Baqarah','ayah_from'=>26,'ayah_to'=>30],
];

// ── Current hizb progress ───────────────────────────────────
$hizb      = (int)$student['hizb_current'];
$ayahPos   = (int)$student['ayah_position'];
$batchSize = (int)$student['batch_size'];
$hizb_pct  = min(100, round(($hizb / 60) * 100));

// ── Static streak ───────────────────────────────────────────
$streak = 5;

// ── PHP → JS data bridge ────────────────────────────────────
$chartLabels = json_encode(array_map(fn($a) => date('d M', strtotime($a['created_at'])), $attempts));
$chartScores = json_encode(array_map(fn($a) => (int)$a['score'], $attempts));
$greeting    = date('H') < 12 ? 'Sabah al-khayr' : (date('H') < 17 ? 'Good afternoon' : 'Masa al-khayr');
$firstName   = explode(' ', $student['fullname'])[0];

// ── Static today's sessions ─────────────────────────────────
$todaySessions = 1;

 ?>