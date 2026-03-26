<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span class="arabic">بسم الله</span>
        <div class="brand">MalamAI</div>
        <div class="tagline">Quranic Excellence</div>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">Main</div>
        <a href="dashboard.php" class="nav-link active">
            <span class="nav-icon">⊞</span> Dashboard
        </a>
        <a href="pages/learn.php" class="nav-link">
            <span class="nav-icon">📖</span> Learn
        </a>
        <a href="pages/submit.php" class="nav-link">
            <span class="nav-icon">🎙️</span> Submit Recitation
        </a>
        <a href="pages/results.php" class="nav-link">
            <span class="nav-icon">📊</span> My Scores
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">Journey</div>
        <a href="pages/setup.php" class="nav-link">
            <span class="nav-icon">⚙</span> Session Setup
        </a>
        <a href="pages/hizb.php" class="nav-link">
            <span class="nav-icon">🕌</span> Hizb Map
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="student-chip">
            <div class="avatar"><?= strtoupper(substr($firstName, 0, 2)) ?></div>
            <div class="student-info">
                <div class="name"><?= htmlspecialchars($student['fullname']) ?></div>
                <div class="role">Student</div>
            </div>
        </div>
        <a href="auth.php?action=logout" class="logout-btn">Sign out</a>
    </div>
</aside>