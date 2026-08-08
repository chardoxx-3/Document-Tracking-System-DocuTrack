<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocuTrack | Archive System</title>
    <!-- Google Fonts — matches login/register -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --navy:        #0b1f4a;
            --navy-mid:    #102860;
            --navy-light:  #1a3a7c;
            --accent:      #3b7fff;
            --accent-glow: rgba(59, 127, 255, 0.25);
            --white:       #ffffff;
            --surface:     #f4f7ff;
            --border:      #dce5f5;
            --txt-main:    #0d1f3c;
            --txt-sub:     #5b6f94;
            --txt-hint:    #9badc8;
            --radius-card: 20px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--surface);
            color: var(--txt-main);
            overflow-x: hidden;
        }

        /* ── BLUR EFFECT — sidebar open ── */
        body.sidebar-open .main-content,
        body.sidebar-open .fixed-bottom {
            filter: blur(8px);
            pointer-events: none;
            user-select: none;
            transition: filter 0.3s ease;
        }

        /* ══════════════════════
           SIDEBAR
        ══════════════════════ */
        .sidebar {
            width: 270px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--navy-mid) 0%, var(--navy) 100%);
            color: white;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 2100;
            box-shadow: 6px 0 32px rgba(11, 31, 74, 0.28);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Decorative ring — matches login hero orbs */
        .sidebar::before {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 1.5px solid rgba(59, 127, 255, 0.12);
            top: -80px; right: -80px;
            pointer-events: none;
        }
        .sidebar::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,127,255,0.09) 0%, transparent 70%);
            bottom: 60px; left: -60px;
            pointer-events: none;
        }

        /* Logo area */
        .sidebar .logo-area {
            padding: 2rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .logo-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px; height: 56px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }

        .logo-icon-wrap img {
            width: 36px; height: 36px;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.4rem;
            letter-spacing: -0.3px;
            line-height: 1;
        }
        .brand-docu { font-weight: 300; color: rgba(255,255,255,0.82); }
        .brand-track {
            font-weight: 800;
            background: linear-gradient(90deg, #fff 0%, #a8cfff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
        }

        .brand-sub {
            margin-top: 4px;
            font-size: 0.68rem;
            color: rgba(255, 255, 255, 0.38);
            letter-spacing: 0.3px;
        }

        /* Nav */
        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.62);
            padding: 0.75rem 1rem;
            margin-bottom: 0.15rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.85;
        }

        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.10);
        }

        .sidebar .nav-link.active {
            color: white;
            background: rgba(59, 127, 255, 0.28);
            border: 1px solid rgba(59, 127, 255, 0.30);
            box-shadow: 0 2px 12px rgba(59, 127, 255, 0.15);
        }

        .sidebar .nav-link.active i { opacity: 1; }

        .nav-divider {
            height: 1px;
            background: rgba(255,255,255,0.07);
            margin: 0.75rem 0.5rem;
        }

        .sidebar .nav-link.logout-link {
            color: rgba(255, 100, 100, 0.75);
        }
        .sidebar .nav-link.logout-link:hover {
            color: #ff7a7a;
            background: rgba(255, 80, 80, 0.12);
        }

        /* ══════════════════════
           MAIN CONTENT
        ══════════════════════ */
.main-content {
    margin-left: 270px;
    padding: 1.75rem;
    min-height: 100vh;
    transition: filter 0.3s ease, margin 0.3s ease;
    position: relative;
    z-index: 1;
}

        /* ══════════════════════
           MOBILE HEADER
        ══════════════════════ */
.mobile-header {
    position: sticky;
    top: 0;
    z-index: 900;
            margin: -1.75rem -1.75rem 2rem -1.75rem;
            display: none;

            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0.7rem 1.25rem;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-toggle {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--navy);
            width: 40px; height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        .sidebar-toggle:hover { background: var(--border); }

        .mobile-brand {
            font-family: 'Sora', sans-serif;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .mobile-brand img { height: 26px; width: auto; }
        .mobile-docu { font-weight: 300; color: var(--txt-sub); }
        .mobile-track { font-weight: 800; color: var(--navy); text-transform: uppercase; }

        /* ── Responsive ── */
@media (max-width: 992px) {
    .sidebar { transform: translateX(-270px); }
    .sidebar.show { transform: translateX(0); }
    .main-content { margin-left: 0; padding-top: 0; }
    .mobile-header { display: flex; }
}

/* ── Fix: page-header full-bleed within main-content, not viewport ── */
.page-header {
    width: calc(100% + 3.5rem) !important;
    margin-left: -1.75rem !important;
    margin-right: -1.75rem !important;
    box-sizing: border-box !important;
}
@media (max-width: 992px) {
    .page-header {
        width: calc(100% + 3.5rem) !important;
        margin-left: -1.75rem !important;
        margin-right: -1.75rem !important;
    }
}
    </style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<div class="sidebar" id="sidebar">

    <div class="logo-area">
        <div class="logo-icon-wrap">
            <img src="<?= base_url('images/DICTwhite.png') ?>" alt="DICT">
        </div>
        <div class="brand-name">
            <span class="brand-docu">Docu</span><span class="brand-track">Track</span>
        </div>
        <div class="brand-sub">Digital Archiving &amp; Document Tracking</div>
    </div>

    <div class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= url_is('dashboard*') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                    <i class="fas fa-th-large"></i> Archives
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('analytics*') ? 'active' : '' ?>" href="<?= base_url('analytics') ?>">
                    <i class="fas fa-chart-pie"></i> Analytics
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (url_is('profile') && !url_is('profile/manageUsers*')) ? 'active' : '' ?>" href="<?= base_url('profile') ?>">
                    <i class="fas fa-user-circle"></i> Profile
                </a>
            </li>
            <?php if (session()->get('role') === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= url_is('profile/manageUsers*') ? 'active' : '' ?>" href="<?= base_url('profile/manageUsers') ?>">
                    <i class="fas fa-users-cog"></i> Manage Users
                </a>
            </li>
            <?php endif; ?>

            <div class="nav-divider"></div>

            <li class="nav-item">
                <a class="nav-link logout-link" href="<?= base_url('auth/logout') ?>">
                    <i class="fas fa-power-off"></i> Logout
                </a>
            </li>
        </ul>
    </div>

</div>
<!-- ══ END SIDEBAR ══ -->

<!-- ══ MAIN CONTENT ══ -->
<div class="main-content" id="mainContent">

    <!-- Mobile sticky header -->
    <div class="mobile-header d-lg-none">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars-staggered"></i>
        </button>

        <div class="mobile-brand">
            <img src="<?= base_url('images/DICTlogo.png') ?>" alt="DICT">
            <span class="mobile-docu">Docu</span><span class="mobile-track">Track</span>
        </div>

        <div style="width:40px;"></div><!-- spacer to center brand -->
    </div>