<?php include 'controller.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MalamAI — Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
 <link rel="stylesheet" type="text/css" href="../styles/style.css">
</head>
<body>

<!-- ── Sidebar ─────────────────────────────────────────────── -->

<?php include '../includes/side_nav.php'; ?>


<!-- ── Main ────────────────────────────────────────────────── -->
<main class="main">

    
    <div class="topbar">
    <div class="greeting-text">
        <div class="salaam"><?= $greeting ?></div>
        <h1><?= htmlspecialchars($firstName) ?> 👋</h1>
    </div>

    <div class="topbar-right">
        <a href="pages/learn.php" class="continue-btn desktop-only">▶ Continue Learning</a>
        <div class="mobile-profile-trigger" onclick="toggleUserMenu(event)">
            <div class="avatar-sm"><?= strtoupper(substr($firstName, 0, 2)) ?></div>
        </div>

        <div class="user-dropdown" id="userDropdown">
            <div class="dropdown-header">
                <strong><?= htmlspecialchars($student['fullname']) ?></strong>
                <span>Student</span>
            </div>
            <a href="pages/profile.php" class="dropdown-item">My Profile</a>
            <a href="pages/setup.php" class="dropdown-item">Settings</a>
            <a href="auth.php?action=logout" class="dropdown-item logout">Sign out</a>
        </div>
    </div>
</div>

    <!-- Stat cards -->
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-icon">🔥</span>
            <div class="stat-val"><?= $streak ?><span> days</span></div>
            <div class="stat-label">Current streak</div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">📖</span>
            <div class="stat-val"><?= $hizb ?><span> / 60</span></div>
            <div class="stat-label">Hizb reached</div>
            <?php if ($hizb > 1): ?>
            <div class="stat-delta">+<?= $hizb - 1 ?> done</div>
            <?php endif; ?>
        </div>
        <div class="stat-card">
            <span class="stat-icon">✅</span>
            <div class="stat-val"><?= (int)$student['total_sessions'] ?><span> sessions</span></div>
            <div class="stat-label">Total sessions completed</div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">🏅</span>
            <div class="stat-val"><?= round($student['avg_score']) ?><span>%</span></div>
            <div class="stat-label">Average score</div>
        </div>
    </div>

    <!-- Middle grid: hizb progress + actions -->
    <div class="mid-grid">

        <!-- Hizb progress -->
        <div class="card hizb-card">
            <div class="card-title">
                Hizb Progress
                <a href="pages/hizb.php">View full map →</a>
            </div>
            <div class="hizb-arabic">الحزب <?= $hizb ?></div>
            <div class="hizb-label">Hizb <?= $hizb ?> of 60</div>
            <div class="hizb-sub">
                Current position: Ayah <?= $ayahPos ?> · Batch size: <?= $batchSize ?> verses per session
            </div>
            <div class="progress-track">
                <div class="progress-fill" id="pbar" style="width:0%"></div>
            </div>
            <div class="progress-label">
                <span><?= $hizb_pct ?>% of Quran memorized</span>
                <span><?= 60 - $hizb ?> Hizbs remaining</span>
            </div>
            <!-- 60 dot grid -->
            <div class="hizb-dots" id="hizbDots">
                <?php for ($i = 1; $i <= 60; $i++): 
                    $cls = $i < $hizb ? 'done' : ($i === $hizb ? 'active' : '');
                ?>
                <div class="hdot <?= $cls ?>" title="Hizb <?= $i ?>" onclick="showHizb(<?= $i ?>)"></div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="card actions-card">
            <div class="card-title">Quick Actions</div>

            <a href="pages/learn.php" class="action-btn primary-action">
                <div class="action-icon ai">📖</div>
                <div class="action-text">
                    <strong>Continue Learning</strong>
                    <span>Hizb <?= $hizb ?>, Ayah <?= $ayahPos ?></span>
                </div>
                <span class="action-arrow">›</span>
            </a>

            <a href="pages/submit.php" class="action-btn">
                <div class="action-icon ag">🎙️</div>
                <div class="action-text">
                    <strong>Submit Recitation</strong>
                    <span>Record and get scored</span>
                </div>
                <span class="action-arrow">›</span>
            </a>

            <a href="pages/setup.php" class="action-btn">
                <div class="action-icon ab">⚙</div>
                <div class="action-text">
                    <strong>Change Batch Size</strong>
                    <span>Currently <?= $batchSize ?> verses/session</span>
                </div>
                <span class="action-arrow">›</span>
            </a>

            <!-- Today's verse preview -->
            <div style="margin-top: 18px; padding: 14px; background: rgba(212,175,55,0.06); border: 1px solid rgba(212,175,55,0.15); border-radius: 12px;">
                <div style="font-size:0.68rem; letter-spacing:1.5px; text-transform:uppercase; color: var(--gold); margin-bottom: 8px;">Today's verse</div>
                <div style="font-family:'Amiri',serif; font-size:1.15rem; color:var(--text1); text-align:right; direction:rtl; line-height:1.8;" id="verseDisplay">
                    جارٍ التحميل...
                </div>
                <div style="font-size:0.72rem; color:var(--text2); margin-top:6px;" id="verseRef"></div>
            </div>
        </div>
    </div>

    <!-- Bottom grid: chart + recent attempts -->
    <div class="bottom-grid">

        <!-- Score chart -->
        <div class="card chart-card" style="animation-delay:0.4s">
            <div class="card-title">Score History</div>
            <div class="chart-wrap">
                <canvas id="scoreChart"></canvas>
            </div>
        </div>

        <!-- Recent attempts -->
        <div class="card attempts-card" style="animation-delay:0.45s">
            <div class="card-title">
                Recent Sessions
                <a href="pages/results.php">All →</a>
            </div>
            <?php if (empty($attempts)): ?>
                <div style="text-align:center; padding: 30px 0; color: var(--text3); font-size:0.85rem;">
                    No sessions yet.<br>Start your first session above!
                </div>
            <?php else: ?>
                <?php foreach (array_reverse($attempts) as $a): ?>
                <div class="attempt-row">
                    <div class="attempt-score <?= $a['score'] >= 80 ? 'score-pass' : 'score-fail' ?>">
                        <?= $a['score'] ?>%
                    </div>
                    <div class="attempt-info">
                        <strong><?= htmlspecialchars($a['surah_name'] ?? 'Session') ?></strong>
                        <span>Ayah <?= $a['ayah_from'] ?> – <?= $a['ayah_to'] ?></span>
                    </div>
                    <div class="attempt-date"><?= date('d M', strtotime($a['created_at'])) ?></div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

</main>


 <?php include '../includes/footer.php' ?>

</body>
</html>
