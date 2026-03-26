
<nav class="bottom-nav">
    <a href="dashboard.php" class="nav-item active">
        <span class="nav-icon">⊞</span>
        <span class="nav-label">Home</span>
    </a>
    <a href="pages/learn.php" class="nav-item">
        <span class="nav-icon">📖</span>
        <span class="nav-label">Learn</span>
    </a>
    <a href="pages/submit.php" class="nav-item">
        <span class="nav-icon">🎙️</span>
        <span class="nav-label">Recite</span>
    </a>
    <a href="pages/results.php" class="nav-item">
        <span class="nav-icon">📊</span>
        <span class="nav-label">Scores</span>
    </a>
    <a href="pages/hizb.php" class="nav-item">
        <span class="nav-icon">🕌</span>
        <span class="nav-label">Map</span>
    </a>
</nav>


<!-- ── Scripts ──────────────────────────────────────────────── -->
<script>
// ── Animate progress bar ─────────────────────────────────────
setTimeout(() => {
    document.getElementById('pbar').style.width = '<?= $hizb_pct ?>%';
}, 200);

// ── Score chart ──────────────────────────────────────────────
const labels = <?= $chartLabels ?>;
const scores = <?= $chartScores ?>;

if (labels.length > 0) {
    const ctx = document.getElementById('scoreChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Score %',
                data: scores,
                borderColor: '#D4AF37',
                backgroundColor: 'rgba(212,175,55,0.08)',
                borderWidth: 2,
                pointBackgroundColor: scores.map(s => s >= 80 ? '#5EDB8A' : '#E87070'),
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#001D10',
                    borderColor: 'rgba(212,175,55,0.3)',
                    borderWidth: 1,
                    titleColor: '#D4AF37',
                    bodyColor: '#FDFBF5',
                    callbacks: {
                        label: ctx => ` Score: ${ctx.raw}%`
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: 'rgba(253,251,245,0.4)', font: { size: 11 } }
                },
                y: {
                    min: 0, max: 100,
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: {
                        color: 'rgba(253,251,245,0.4)',
                        font: { size: 11 },
                        callback: v => v + '%'
                    }
                }
            }
        }
    });
} else {
    document.querySelector('.chart-wrap').innerHTML =
        '<div style="height:100%;display:flex;align-items:center;justify-content:center;color:rgba(253,251,245,0.3);font-size:0.85rem;">Complete your first session to see your score history</div>';
}

// ── Hizb dot tooltip ─────────────────────────────────────────
function showHizb(n) {
    console.log('Hizb', n, 'clicked');
    // TODO: fetch hizb detail and show in a modal
}

// ── Load today's verse via Quran.com API ─────────────────────
async function loadVerse() {
    try {
        const hizb = <?= $hizb ?>;
        const res = await fetch(`api/quran.php?action=first_verse&hizb=${hizb}`);
        const data = await res.json();
        if (data.arabic) {
            document.getElementById('verseDisplay').textContent = data.arabic;
            document.getElementById('verseRef').textContent = data.ref ?? '';
        }
    } catch(e) {
        document.getElementById('verseDisplay').textContent = 'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ';
        document.getElementById('verseRef').textContent = 'Al-Fatiha 1:1';
    }
}
loadVerse();




function toggleUserMenu(e) {
    e.stopPropagation();
    document.getElementById('userDropdown').classList.toggle('show');
}

document.addEventListener('click', function() {
    document.getElementById('userDropdown').classList.remove('show');
});
</script>