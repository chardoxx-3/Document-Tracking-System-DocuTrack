<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>DocuTrack - Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy:        #0b1f4a;
            --navy-mid:    #102860;
            --navy-light:  #1a3a7c;
            --accent:      #3b7fff;
            --accent-glow: rgba(59, 127, 255, 0.35);
            --white:       #ffffff;
            --surface:     #f4f7ff;
            --border:      #dce5f5;
            --txt-main:    #0d1f3c;
            --txt-sub:     #5b6f94;
            --txt-hint:    #9badc8;
            --radius-card: 26px;
            --radius-inp:  12px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            display: flex;
            flex-direction: column;
        }

        /* ══════════════════════════════════
           MOBILE LAYOUT  (< 992px)
        ══════════════════════════════════ */
        .mobile-page {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
        }

        /* ─── HERO (mobile top strip) ─── */
        .hero {
            position: relative;
            background: linear-gradient(160deg, var(--navy-mid) 0%, var(--navy) 100%);
            padding: 28px 24px 60px;
            overflow: hidden;
            text-align: center;
            flex-shrink: 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            border-radius: 50%;
            border: 1.5px solid rgba(59,127,255,0.13);
            top: -70px; right: -70px;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,127,255,0.10) 0%, transparent 70%);
            bottom: 20px; left: -30px;
        }

        .hero-dot-ring {
            position: absolute;
            width: 150px; height: 150px;
            border-radius: 50%;
            border: 1px dashed rgba(255,255,255,0.07);
            top: 10px; left: -50px;
        }

        .logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px; height: 58px;
            border-radius: 17px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.13);
            margin-bottom: 10px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.22);
        }

        .logo-wrap img {
            width: 40px; height: 40px;
            object-fit: contain;
        }

        .hero-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -0.4px;
            line-height: 1.1;
        }

        .hero-title span {
            background: linear-gradient(90deg, #7eb3ff, #a8d0ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            margin-top: 5px;
            font-size: 0.74rem;
            color: rgba(255,255,255,0.50);
            font-weight: 400;
            letter-spacing: 0.2px;
        }

        /* ─── CARD WRAP ─── */
        .card-wrap {
            flex: 1;
            position: relative;
            margin-top: -36px;
            padding: 0 14px 16px;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            min-height: 0;
        }

        .card {
            background: var(--white);
            border-radius: var(--radius-card);
            padding: 22px 20px 20px;
            box-shadow: 0 20px 60px rgba(10,20,60,0.22), 0 2px 8px rgba(0,0,0,0.06);
            border: none;
            display: flex;
            flex-direction: column;
        }

        .card-inner {
            display: flex;
            flex-direction: column;
        }

        /* Tab toggle */
        .tab-row {
            display: flex;
            background: var(--surface);
            border-radius: 10px;
            padding: 3px;
            margin-bottom: 16px;
            gap: 3px;
            flex-shrink: 0;
        }

        .tab-btn {
            flex: 1;
            padding: 7px 0;
            border: none;
            border-radius: 8px;
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--txt-sub);
            cursor: pointer;
            transition: all 0.22s ease;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .tab-btn.active {
            background: var(--white);
            color: var(--navy);
            box-shadow: 0 2px 8px rgba(11,31,74,0.1);
        }

        /* Form heading */
        .form-heading { margin-bottom: 14px; flex-shrink: 0; }
        .form-heading h2 {
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--txt-main);
            letter-spacing: -0.2px;
        }
        .form-heading p {
            font-size: 0.73rem;
            color: var(--txt-sub);
            margin-top: 2px;
        }

        /* Fields */
        .field { margin-bottom: 11px; }

        .field label {
            display: block;
            font-size: 0.70rem;
            font-weight: 600;
            color: var(--txt-main);
            margin-bottom: 4px;
            letter-spacing: 0.15px;
        }

        /* Two-column row */
        .field-row {
            display: flex;
            gap: 10px;
            margin-bottom: 11px;
        }
        .field-row .field {
            flex: 1;
            margin-bottom: 0;
        }
        .field-row .field.mi {
            flex: 0 0 72px;
        }

        .input-wrap { position: relative; }

        .input-wrap input,
        .input-wrap select {
            width: 100%;
            padding: 10px 38px 10px 38px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-inp);
            font-size: 0.82rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--txt-main);
            background: var(--surface);
            transition: all 0.2s ease;
            -webkit-appearance: none;
        }

        .input-wrap input::placeholder { color: var(--txt-hint); }

        .input-wrap input:focus,
        .input-wrap select:focus {
            outline: none;
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .input-wrap .ico-left {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            font-size: 0.8rem;
            color: var(--txt-hint);
            pointer-events: none;
        }

        .input-wrap .ico-right {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            font-size: 0.8rem;
            color: var(--txt-hint);
            cursor: pointer;
            padding: 4px;
        }
        .input-wrap .ico-right:hover { color: var(--accent); }

        /* No left icon for MI field */
        .input-wrap.no-icon input {
            padding-left: 12px;
        }

        /* Password criteria */
        .pwd-criteria {
            margin-top: 6px;
            padding: 10px 12px;
            background: var(--surface);
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        .pwd-criteria-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3px 10px;
        }
        .criteria-item {
            font-size: 0.68rem;
            color: var(--txt-hint);
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s ease;
        }
        .criteria-item.valid   { color: #10b981; }
        .criteria-item.invalid { color: #ef4444; }
        .criteria-item i { font-size: 0.6rem; }

        /* Password match */
        .pwd-match {
            font-size: 0.70rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
            color: var(--txt-hint);
            transition: color 0.2s ease;
        }
        .pwd-match.valid   { color: #10b981; }
        .pwd-match.invalid { color: #ef4444; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--navy-light), var(--navy));
            color: #fff;
            border: none;
            border-radius: var(--radius-inp);
            font-family: 'Sora', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.2px;
            cursor: pointer;
            transition: all 0.22s ease;
            box-shadow: 0 5px 16px rgba(11,31,74,0.26);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            margin-top: 14px;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.07), transparent);
            pointer-events: none;
        }

        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(11,31,74,0.32); }
        .btn-submit:active { transform: none; }

        /* Switch text */
        .switch-text {
            text-align: center;
            margin-top: 10px;
            font-size: 0.74rem;
            color: var(--txt-sub);
            flex-shrink: 0;
        }
        .switch-text a {
            color: var(--accent);
            font-weight: 700;
            text-decoration: none;
        }

        /* Terms */
        .terms-text {
            text-align: center;
            font-size: 0.68rem;
            color: var(--txt-hint);
            margin-top: 10px;
            line-height: 1.6;
        }
        .terms-text a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        /* Alert */
        .alert-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff2f2;
            border: 1px solid #fcc;
            color: #b91c1c;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 0.74rem;
            font-weight: 500;
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        /* ─── POWERED BY FOOTER ─── */
        .powered-footer {
            flex-shrink: 0;
            text-align: center;
            padding: 10px 0 16px;
            background: var(--navy);
            width: 100%;
        }

        /* On mobile, card-wrap has white bg from card, footer needs explicit navy */
        @media (max-width: 991px) {
            .powered-footer {
                background: var(--navy) !important;
                margin-top: 0;
            }
            /* Ensure the card-wrap doesn't bleed white into footer area */
            .card-wrap {
                padding-bottom: 0;
            }
        }

        .powered-footer span {
            display: block;
            font-size: 0.60rem;
            font-weight: 600;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.28);
            margin-bottom: 5px;
        }

        .powered-footer img {
            height: 18px;
            width: auto;
            opacity: 0.55;
        }

        /* ══════════════════════════════════
           DESKTOP LAYOUT  (≥ 992px)
        ══════════════════════════════════ */
        @media (min-width: 992px) {
            html, body { overflow: auto; height: auto; }

            .mobile-page {
                flex-direction: row;
                min-height: 100vh;
            }

            /* Left photo panel */
            .hero {
                flex: 1.3;
                padding: 60px;
                text-align: left;
                border-radius: 0;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                background:
                    linear-gradient(rgba(16, 68, 148, 0.72), rgba(16, 68, 148, 0.72)),
                    url('https://images.unsplash.com/photo-1568667256549-094345857637?ixlib=rb-4.0.3&auto=format&fit=crop&w=1073&q=80');
                background-size: cover;
                background-position: center;
                margin-bottom: 0;
            }

            .hero-title { font-size: 3rem; }
            .hero-sub { font-size: 1rem; }
            .logo-wrap { width: 86px; height: 86px; border-radius: 22px; margin-bottom: 0; }
            .logo-wrap img { width: 62px; height: 62px; }

            /* Right form panel */
            .right-panel {
                flex: 1;
                display: flex;
                flex-direction: column;
                background: #fff;
                overflow-y: auto;
            }

            .card-wrap {
                flex: 1;
                display: flex;
                align-items: flex-start;
                justify-content: center;
                padding: 40px 40px;
                margin-top: 0;
            }

            .card {
                width: 100%;
                max-width: 460px;
                flex: none;
                box-shadow: 0 8px 40px rgba(10,20,60,0.1);
                padding: 28px 28px 24px;
                margin: auto;
            }

            .card-inner { overflow: visible; }

            /* Desktop powered-by sits at bottom of right panel */
            .powered-footer {
                background: #fff;
                border-top: 1px solid #edf2fb;
                padding: 12px 0 14px;
            }

            .powered-footer span { color: #b0bdd4; }
            .powered-footer img {
                filter: grayscale(30%);
                opacity: 0.55;
            }

            /* Show desktop tagline */
            .desktop-tagline { display: block !important; }
        }

        /* Animations */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .anim-1 { animation: slideUp 0.40s ease both; }
        .anim-2 { animation: slideUp 0.40s 0.07s ease both; }
        .anim-3 { animation: slideUp 0.40s 0.14s ease both; }
        .anim-4 { animation: slideUp 0.40s 0.21s ease both; }
    </style>
</head>
<body>

<div class="mobile-page">

    <!-- ── HERO ── -->
    <div class="hero">
        <div class="hero-dot-ring"></div>

        <div style="display:flex;flex-direction:column;align-items:center;">
            <div class="logo-wrap anim-1">
                <img src="<?= base_url('images/DICTwhite.png') ?>" alt="DocuTrack">
            </div>
            <h1 class="hero-title anim-2" style="margin-top:10px;">Docu<span>Track</span></h1>
            <p class="hero-sub anim-3">Digital Archiving &amp; Document Tracking</p>
        </div>

        <!-- Desktop tagline (hidden on mobile via CSS) -->
        <div class="desktop-tagline" style="display:none;">
            <p style="color:rgba(255,255,255,0.62);font-size:1.05rem;max-width:380px;line-height:1.7;">
                A secure, organized workspace for all your letters and documents — always accessible, always accountable.
            </p>
        </div>
        <div></div>
    </div>

    <!-- ── RIGHT PANEL (desktop wraps card + footer) ── -->
    <div class="right-panel" style="display:contents;">

        <!-- Card -->
        <div class="card-wrap">
            <div class="card anim-4">
                <div class="card-inner">

                    <!-- Alert -->
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert-custom">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>


                    <!-- Form heading -->
                    <div class="form-heading">
                        <h2>Create account ✨</h2>
                        <p>Fill in your details to get started.</p>
                    </div>

                    <form action="<?= base_url('auth/register') ?>" method="POST">

                        <!-- Name row: First + MI -->
                        <div class="field-row">
                            <div class="field">
                                <label>First Name</label>
                                <div class="input-wrap">
                                    <input type="text" name="first_name" placeholder="Juan" required autocomplete="given-name">
                                    <i class="fa-regular fa-user ico-left"></i>
                                </div>
                            </div>
                            <div class="field mi">
                                <label>M.I.</label>
                                <div class="input-wrap no-icon">
                                    <input type="text" name="middle_initial" placeholder="D." maxlength="1" autocomplete="additional-name">
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label>Last Name</label>
                            <div class="input-wrap">
                                <input type="text" name="last_name" placeholder="dela Cruz" required autocomplete="family-name">
                                <i class="fa-regular fa-user ico-left"></i>
                            </div>
                        </div>

                        <!-- Position + Contact row -->
                        <div class="field-row">
                            <div class="field">
                                <label>Position</label>
                                <div class="input-wrap">
                                    <input type="text" name="position" placeholder="e.g. Clerk" required>
                                    <i class="fa-solid fa-briefcase ico-left"></i>
                                </div>
                            </div>
                            <div class="field">
                                <label>Contact No. <span style="font-weight:400;color:var(--txt-hint)">(opt.)</span></label>
                                <div class="input-wrap">
                                    <input type="tel" name="contact_number" placeholder="09xxxxxxxxx" autocomplete="tel">
                                    <i class="fa-solid fa-phone ico-left"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="field">
                            <label>Email Address</label>
                            <div class="input-wrap">
                                <input type="email" name="email" placeholder="you@example.com" required autocomplete="email">
                                <i class="fa-regular fa-envelope ico-left"></i>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="field">
                            <label>Password</label>
                            <div class="input-wrap">
                                <input type="password" name="password" id="regPassword" class="pwd-input" placeholder="Min. 8 chars with uppercase, number &amp; symbol" required>
                                <i class="fa-solid fa-lock ico-left"></i>
                                <i class="fa-regular fa-eye-slash ico-right" onclick="togglePwd('regPassword', this)"></i>
                            </div>
                            <!-- Criteria badge grid -->
                            <div class="pwd-criteria" id="passwordCriteria">
                                <div class="pwd-criteria-grid">
                                    <div class="criteria-item" id="c-length"><i class="fa-solid fa-circle"></i> 8+ characters</div>
                                    <div class="criteria-item" id="c-upper"><i class="fa-solid fa-circle"></i> Uppercase letter</div>
                                    <div class="criteria-item" id="c-lower"><i class="fa-solid fa-circle"></i> Lowercase letter</div>
                                    <div class="criteria-item" id="c-number"><i class="fa-solid fa-circle"></i> Number</div>
                                    <div class="criteria-item" id="c-special"><i class="fa-solid fa-circle"></i> Special character</div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="field">
                            <label>Confirm Password</label>
                            <div class="input-wrap">
                                <input type="password" name="confirm_password" id="confirmPassword" class="pwd-input" placeholder="Re-enter your password" required>
                                <i class="fa-solid fa-lock ico-left"></i>
                                <i class="fa-regular fa-eye-slash ico-right" onclick="togglePwd('confirmPassword', this)"></i>
                            </div>
                            <div class="pwd-match" id="passwordMatch">
                                <i class="fa-solid fa-circle-minus"></i> Passwords must match
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            Create Account &nbsp;<i class="fa-solid fa-arrow-right-long"></i>
                        </button>

                        <p class="terms-text">
                            By registering you agree to our
                            <a href="#">Terms of Service</a> &amp; <a href="#">Privacy Policy</a>
                        </p>

                    </form>

                    <p class="switch-text">
                        Already have an account? <a href="<?= base_url('auth/login') ?>">Sign in</a>
                    </p>

                </div><!-- /.card-inner -->
            </div><!-- /.card -->
        </div><!-- /.card-wrap -->

        <!-- ── POWERED BY (inside right-panel, visible on both mobile & desktop) ── -->
        <div class="powered-footer">
            <span>Powered by <img src="<?= base_url('images/logoteam.png') ?>" alt="Internix – Student-Driven Technology"></span>
        </div>

    </div><!-- /.right-panel -->
</div><!-- /.mobile-page -->

<script>
    // On desktop, make right-panel a real flex column
    function applyLayout() {
        const rp = document.querySelector('.right-panel');
        if (window.innerWidth >= 992) {
            rp.style.display = 'flex';
            rp.style.flexDirection = 'column';
            rp.style.flex = '1';
            rp.style.background = '#fff';
        } else {
            rp.style.display = 'contents';
        }
    }
    applyLayout();
    window.addEventListener('resize', applyLayout);

    // Toggle password visibility
    function togglePwd(inputId, icon) {
        const input = document.getElementById(inputId);
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye-slash', !isHidden);
        icon.classList.toggle('fa-eye', isHidden);
    }

    // Password strength validation
    const passwordInput  = document.getElementById('regPassword');
    const confirmInput   = document.getElementById('confirmPassword');
    const matchEl        = document.getElementById('passwordMatch');

    const criteriaMap = {
        'c-length':  (p) => p.length >= 8,
        'c-upper':   (p) => /[A-Z]/.test(p),
        'c-lower':   (p) => /[a-z]/.test(p),
        'c-number':  (p) => /\d/.test(p),
        'c-special': (p) => /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(p),
    };

    function validatePassword(password) {
        let allValid = true;
        for (const [id, test] of Object.entries(criteriaMap)) {
            const el   = document.getElementById(id);
            const icon = el.querySelector('i');
            const ok   = test(password);
            el.classList.toggle('valid',   ok);
            el.classList.toggle('invalid', !ok && password.length > 0);
            icon.className = ok
                ? 'fa-solid fa-circle-check'
                : (password.length > 0 ? 'fa-solid fa-circle-xmark' : 'fa-solid fa-circle');
            if (!ok) allValid = false;
        }
        return allValid;
    }

    function checkPasswordMatch() {
        const pw  = passwordInput.value;
        const cpw = confirmInput.value;

        if (cpw === '') {
            matchEl.className = 'pwd-match';
            matchEl.innerHTML = '<i class="fa-solid fa-circle-minus"></i> Passwords must match';
            return false;
        }
        if (pw === cpw) {
            matchEl.className = 'pwd-match valid';
            matchEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> Passwords match';
            return true;
        } else {
            matchEl.className = 'pwd-match invalid';
            matchEl.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Passwords do not match';
            return false;
        }
    }

    passwordInput.addEventListener('input', function () {
        validatePassword(this.value);
        checkPasswordMatch();
    });

    confirmInput.addEventListener('input', checkPasswordMatch);

    // Block submission if validation fails
    document.querySelector('form').addEventListener('submit', function (e) {
        const isValidPassword = validatePassword(passwordInput.value);
        const isMatching      = checkPasswordMatch();
        if (!isValidPassword || !isMatching) {
            e.preventDefault();
            alert('Please ensure your password meets all criteria and matches the confirmation.');
        }
    });
</script>

</body>
</html>