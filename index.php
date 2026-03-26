<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MalamAI — Guided Quranic Excellence</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Amiri:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-900: #001F0E;
            --green-800: #003318;
            --green-700: #004B23;
            --green-600: #005C2B;
            --gold-500: #D4AF37;
            --gold-400: #E8C84A;
            --gold-300: #F1E5AC;
            --gold-200: #FAF4DC;
            --cream: #FDFBF5;
            --text-dark: #1A2E1A;
            --text-mid: #4A6741;
            --text-muted: #8AA683;
            --border: rgba(212,175,55,0.25);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: var(--green-900);
            overflow-x: hidden;
        }

        /* ── LEFT PANEL ─────────────────────────────── */
        .panel-left {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
            background: linear-gradient(160deg, #002B14 0%, #001208 100%);
            overflow: hidden;
        }

        /* SVG Geometric Mandala Background */
        .geo-bg {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            pointer-events: none;
        }

        /* Glowing orb */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .orb-1 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(212,175,55,0.18) 0%, transparent 70%);
            top: -80px; left: -80px;
            animation: floatOrb 9s ease-in-out infinite;
        }
        .orb-2 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(0,92,43,0.4) 0%, transparent 70%);
            bottom: 0; right: -60px;
            animation: floatOrb 12s ease-in-out infinite reverse;
        }

        @keyframes floatOrb {
            0%,100% { transform: translate(0,0); }
            50%      { transform: translate(20px, 30px); }
        }

        .brand-area {
            position: relative;
            text-align: center;
            z-index: 2;
        }

        .arabic-header {
            font-family: 'Amiri Quran', serif;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            color: var(--gold-500);
            line-height: 1.3;
            text-shadow: 0 0 40px rgba(212,175,55,0.3);
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .brand-name {
            font-family: 'Amiri', serif;
            font-size: clamp(3rem, 6vw, 5rem);
            font-weight: 700;
            color: var(--cream);
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 10px;
        }

        .brand-tag {
            font-size: 0.72rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold-500);
            font-weight: 500;
            margin-bottom: 50px;
        }

        /* Divider */
        .ornate-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 0 auto 50px;
            width: 75%;
        }
        .ornate-divider::before,
        .ornate-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold-500), transparent);
            opacity: 0.4;
        }
        .ornate-divider span {
            color: var(--gold-500);
            font-size: 1.1rem;
            opacity: 0.7;
        }

        /* Feature list */
        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 18px;
            text-align: left;
            width: 85%;
            max-width: 340px;
        }
        .feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            animation: fadeSlide 0.6s ease-out both;
        }
        .feature-list li:nth-child(1) { animation-delay: 0.1s; }
        .feature-list li:nth-child(2) { animation-delay: 0.25s; }
        .feature-list li:nth-child(3) { animation-delay: 0.4s; }

        .feat-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(212,175,55,0.1);
            border: 1px solid rgba(212,175,55,0.25);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }
        .feat-text strong {
            display: block;
            color: var(--cream);
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .feat-text span {
            color: var(--text-muted);
            font-size: 0.78rem;
            line-height: 1.4;
        }

        /* Verse footer */
        .verse-footer {
            position: absolute;
            bottom: 28px;
            left: 0; right: 0;
            text-align: center;
            font-family: 'Amiri', serif;
            font-style: italic;
            font-size: 0.78rem;
            color: rgba(212,175,55,0.45);
            letter-spacing: 0.5px;
            padding: 0 40px;
        }

        /* ── RIGHT PANEL ─────────────────────────────── */
        .panel-right {
            width: 480px;
            flex-shrink: 0;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 45px;
            position: relative;
            box-shadow: -20px 0 60px rgba(0,0,0,0.35);
        }

        /* Subtle corner pattern */
        .panel-right::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 120px; height: 120px;
            background: 
                radial-gradient(circle at 100% 0%, rgba(212,175,55,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .panel-right::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 120px; height: 120px;
            background: 
                radial-gradient(circle at 0% 100%, rgba(0,75,35,0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        .form-wrapper {
            width: 100%;
            max-width: 360px;
            position: relative;
            z-index: 1;
        }

        /* Top ornament row */
        .form-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .ornament-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .ornament-row .line {
            width: 40px; height: 1px;
            background: linear-gradient(to right, transparent, var(--gold-500));
        }
        .ornament-row .line.right {
            background: linear-gradient(to left, transparent, var(--gold-500));
        }
        .ornament-row .gem {
            width: 8px; height: 8px;
            background: var(--gold-500);
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(212,175,55,0.6);
        }
        .ornament-row .dot {
            width: 4px; height: 4px;
            background: rgba(212,175,55,0.4);
            border-radius: 50%;
        }

        .form-header h3 {
            font-family: 'Amiri', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
        }
        .form-header p {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        /* Input */
        .input-group {
            margin-bottom: 18px;
        }
        .input-group label {
            display: block;
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: var(--text-dark);
            margin-bottom: 7px;
            text-transform: uppercase;
        }
        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
            pointer-events: none;
        }
        .input-group input {
            width: 100%;
            padding: 13px 15px 13px 42px;
            background: #fff;
            border: 1.5px solid #E8E4D9;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--text-dark);
            outline: none;
            transition: all 0.25s ease;
        }
        .input-group input::placeholder { color: #C2BDB0; }
        .input-group input:focus {
            border-color: var(--gold-500);
            background: #FFFDF5;
            box-shadow: 0 0 0 4px rgba(212,175,55,0.1), 0 2px 12px rgba(212,175,55,0.08);
        }

        /* Password toggle */
        .pw-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-muted);
            font-size: 0.85rem;
            user-select: none;
            transition: color 0.2s;
        }
        .pw-toggle:hover { color: var(--green-700); }

        /* Forgot */
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -8px;
            margin-bottom: 24px;
        }
        .forgot-row a {
            font-size: 0.76rem;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }
        .forgot-row a:hover { color: var(--green-700); }

        /* CTA Button */
        .btn-primary {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--green-700) 0%, var(--green-800) 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.07), transparent);
            transition: left 0.5s ease;
        }
        .btn-primary:hover {
            box-shadow: 0 8px 24px rgba(0,75,35,0.35);
            transform: translateY(-1px);
        }
        .btn-primary:hover::before { left: 100%; }
        .btn-primary:active { transform: scale(0.985); }

        .btn-register {
            background: linear-gradient(135deg, var(--gold-500) 0%, #B8941E 100%);
            color: var(--green-900);
        }
        .btn-register:hover { box-shadow: 0 8px 24px rgba(212,175,55,0.35); }

        /* Separator */
        .or-sep {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
        }
        .or-sep::before, .or-sep::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E8E4D9;
        }
        .or-sep span {
            font-size: 0.72rem;
            color: #C2BDB0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Toggle link */
        .auth-toggle {
            text-align: center;
            margin-top: 28px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .auth-toggle button {
            background: none; border: none;
            color: var(--green-700);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .auth-toggle button:hover { color: var(--gold-500); }

        /* Forms animation */
        .form-content {
            animation: fadeSlide 0.45s ease-out both;
        }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Trust badges */
        .trust-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid #EEE9DE;
        }
        .trust-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        .trust-item span { font-size: 0.8rem; }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 820px) {
            body { flex-direction: column; }

            .panel-left {
                padding: 50px 30px 40px;
                min-height: auto;
            }

            .feature-list {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                width: 100%;
                max-width: 500px;
            }
            .feature-list li {
                flex: 1;
                min-width: 140px;
                max-width: 160px;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .verse-footer { position: static; margin-top: 30px; }

            .panel-right {
                width: 100%;
                padding: 40px 28px 50px;
                box-shadow: none;
            }
        }

        @media (max-width: 460px) {
            .feature-list { display: none; }
            .ornate-divider { display: none; }
            .brand-tag { margin-bottom: 20px; }
            .panel-left { padding: 40px 20px 30px; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--green-900); }
        ::-webkit-scrollbar-thumb { background: var(--gold-500); border-radius: 3px; }
    </style>
</head>
<body>

<!-- ══ LEFT PANEL ═══════════════════════════════════════ -->
<div class="panel-left">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <!-- Geometric SVG background -->
    <svg class="geo-bg" viewBox="0 0 600 700" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
        <defs>
            <pattern id="star8" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
                <polygon points="40,5 48,32 75,32 54,50 62,77 40,60 18,77 26,50 5,32 32,32" fill="none" stroke="#D4AF37" stroke-width="0.8"/>
                <circle cx="40" cy="40" r="4" fill="none" stroke="#D4AF37" stroke-width="0.8"/>
            </pattern>
        </defs>
        <rect width="600" height="700" fill="url(#star8)"/>
        <!-- Central medallion -->
        <g transform="translate(300,350)">
            <circle r="180" fill="none" stroke="#D4AF37" stroke-width="0.8" stroke-dasharray="6,10"/>
            <circle r="140" fill="none" stroke="#D4AF37" stroke-width="0.5" stroke-dasharray="3,8"/>
            <polygon points="0,-130 75,-65 75,65 0,130 -75,65 -75,-65" fill="none" stroke="#D4AF37" stroke-width="0.8"/>
            <polygon points="0,-130 75,-65 75,65 0,130 -75,65 -75,-65" fill="none" stroke="#D4AF37" stroke-width="0.5" transform="rotate(30)"/>
        </g>
    </svg>

    <div class="brand-area">
        <div class="arabic-header">بسم الله الرحمن الرحيم</div>
        <div class="brand-name">MalamAI</div>
        <div class="brand-tag">Guided Quranic Excellence</div>
    </div>

    <div class="ornate-divider">
        <span>۩</span>
    </div>

    <ul class="feature-list">
        <li>
            <div class="feat-icon">📖</div>
            <div class="feat-text">
                <strong>Tajweed Mastery</strong>
                <span>AI-guided pronunciation with real-time feedback</span>
            </div>
        </li>
        <li>
            <div class="feat-icon">🎙️</div>
            <div class="feat-text">
                <strong>Voice Analysis</strong>
                <span>Detect makhaarij errors instantly</span>
            </div>
        </li>
        <li>
            <div class="feat-icon">📊</div>
            <div class="feat-text">
                <strong>Progress Tracking</strong>
                <span>Personalised Hifz journey milestones</span>
            </div>
        </li>
    </ul>

    <div class="verse-footer">
        "And We have certainly made the Quran easy for remembrance" — Al-Qamar 54:17
    </div>
</div>


<!-- ══ RIGHT PANEL ══════════════════════════════════════ -->
<div class="panel-right">
    <div class="form-wrapper">

        <div class="form-header">
            <div class="ornament-row">
                <div class="line"></div>
                <div class="dot"></div>
                <div class="gem"></div>
                <div class="dot"></div>
                <div class="line right"></div>
            </div>
            <h3 id="form-title">Welcome Back</h3>
            <p id="form-subtitle">Continue your Quranic journey</p>
        </div>

        <!-- LOGIN FORM -->
        <div id="login-view" class="form-content">
            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">

                <div class="input-group">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉</span>
                        <input type="email" name="email" placeholder="musa@abuja.com" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" id="pw-login" placeholder="••••••••" required>
                        <span class="pw-toggle" onclick="togglePw('pw-login', this)">Show</span>
                    </div>
                </div>

                <div class="forgot-row">
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit" class="btn-primary">Enter the Majlis →</button>
            </form>
        </div>

        <!-- REGISTER FORM -->
        <div id="register-view" class="form-content" style="display:none;">
            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">

                <div class="input-group">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" name="fullname" placeholder="Musa Abdullahi" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉</span>
                        <input type="email" name="email" placeholder="musa@abuja.com" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Create Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" id="pw-reg" placeholder="Min. 8 characters" required>
                        <span class="pw-toggle" onclick="togglePw('pw-reg', this)">Show</span>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-register">Begin Your Journey →</button>
            </form>
        </div>

        <!-- Trust indicators -->
        <div class="trust-row">
            <div class="trust-item"><span>🛡</span> Secure & Private</div>
            <div class="trust-item"><span>✦</span> Scholars Reviewed</div>
            <div class="trust-item"><span>🕌</span> 12k+ Students</div>
        </div>

        <div class="auth-toggle">
            <span id="toggle-text">New to MalamAI?</span>
            <button onclick="switchForm()">Create an account</button>
        </div>

    </div>
</div>

<script>
    let isLogin = true;

    function switchForm() {
        isLogin = !isLogin;
        const loginEl    = document.getElementById('login-view');
        const registerEl = document.getElementById('register-view');
        const title      = document.getElementById('form-title');
        const subtitle   = document.getElementById('form-subtitle');
        const toggleTxt  = document.getElementById('toggle-text');
        const toggleBtn  = document.querySelector('.auth-toggle button');

        if (isLogin) {
            loginEl.style.display = 'block';
            registerEl.style.display = 'none';
            loginEl.style.animation = 'none';
            void loginEl.offsetWidth;
            loginEl.style.animation = 'fadeSlide 0.4s ease-out both';
            title.textContent    = 'Welcome Back';
            subtitle.textContent = 'Continue your Quranic journey';
            toggleTxt.textContent = 'New to MalamAI?';
            toggleBtn.textContent = 'Create an account';
        } else {
            loginEl.style.display = 'none';
            registerEl.style.display = 'block';
            registerEl.style.animation = 'none';
            void registerEl.offsetWidth;
            registerEl.style.animation = 'fadeSlide 0.4s ease-out both';
            title.textContent    = 'Join the Majlis';
            subtitle.textContent = 'Start your sacred learning journey';
            toggleTxt.textContent = 'Already a student?';
            toggleBtn.textContent = 'Sign in here';
        }
    }

    function togglePw(id, el) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            el.textContent = 'Hide';
        } else {
            input.type = 'password';
            el.textContent = 'Show';
        }
    }
</script>
</body>
</html>