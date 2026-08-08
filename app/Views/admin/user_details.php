<?= view('layout/header') ?>
<?= view('layout/navbar') ?>

<style>
    /* ── DocuTrack Design System ── */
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
        --radius-card: 26px;
        --radius-inp:  12px;
        --transition:  all 0.22s ease;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
        color: var(--txt-main);
        background: var(--surface);
        -webkit-font-smoothing: antialiased;
    }

    /* ── Page header ── */
    .page-header {
        background: linear-gradient(160deg, var(--navy-mid) 0%, var(--navy) 100%);
        padding: 20px 16px 52px;
        position: relative;
        overflow: hidden;
        width: 100vw;
        margin-left: calc(-1 * ((100vw - 100%) / 2));
        box-sizing: border-box;
    }
    .page-header::before {
        content: '';
        position: absolute;
        width: 260px; height: 260px;
        border-radius: 50%;
        border: 1.5px solid rgba(59,127,255,0.13);
        top: -70px; right: -70px;
        pointer-events: none;
    }
    .page-header::after {
        content: '';
        position: absolute;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(59,127,255,0.10) 0%, transparent 70%);
        bottom: 10px; left: -30px;
        pointer-events: none;
    }
    .header-dot-ring {
        position: absolute;
        width: 150px; height: 150px;
        border-radius: 50%;
        border: 1px dashed rgba(255,255,255,0.07);
        top: 10px; left: -50px;
        pointer-events: none;
    }
    .back-link {
        color: rgba(255,255,255,0.55);
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-decoration: none;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 8px;
        transition: color 0.2s;
    }
    .back-link:hover { color: rgba(255,255,255,0.90); }
    .page-header h1 {
        font-family: 'Sora', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.4px;
        margin: 0;
        line-height: 1.15;
    }
    .page-header h1 span {
        background: linear-gradient(90deg, #7eb3ff, #a8d0ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p {
        font-size: 0.70rem;
        color: rgba(255,255,255,0.45);
        margin: 3px 0 0;
    }

    /* ── Main body ── */
    .main-body {
        position: relative;
        margin-top: -32px;
        padding: 0 1px 40px;
        z-index: 10;
    }

    /* ── Cards ── */
    .dt-card {
        background: var(--white);
        border-radius: var(--radius-card);
        border: none;
        box-shadow: 0 20px 60px rgba(10,20,60,0.14), 0 2px 8px rgba(0,0,0,0.05);
        padding: 18px 16px;
        margin-bottom: 14px;
    }
    .dt-card-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--txt-sub);
        text-transform: uppercase;
        letter-spacing: 0.9px;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .dt-card-title i {
        color: var(--accent);
        font-size: 0.72rem;
        width: 22px; height: 22px;
        background: rgba(59,127,255,0.09);
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .dt-card-title .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px; height: 20px;
        border-radius: 20px;
        font-size: 0.64rem;
        font-weight: 700;
        padding: 0 6px;
        background: rgba(59,127,255,0.12);
        color: var(--accent);
        border: 1px solid rgba(59,127,255,0.22);
        margin-left: 2px;
    }

    /* ── Avatar ── */
    .avatar-ring {
        width: 86px; height: 86px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, var(--accent), var(--navy-light));
        box-shadow: 0 6px 20px rgba(59,127,255,0.25);
        flex-shrink: 0;
    }
    .avatar-ring img,
    .avatar-ring .avatar-placeholder {
        width: 100%; height: 100%;
        border-radius: 50%;
        object-fit: cover;
        background: var(--surface);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--white);
    }
    .avatar-placeholder i { font-size: 1.8rem; color: var(--txt-hint); }

    /* ── User hero row ── */
    .user-hero {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
    }
    .user-hero-info { flex: 1; min-width: 0; }
    .user-hero-info h2 {
        font-family: 'Sora', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--txt-main);
        margin: 0 0 6px;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .user-hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }
    .user-email-row {
        font-size: 0.74rem;
        color: var(--txt-sub);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Pill badges ── */
    .pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .pill-admin    { background: rgba(220,53,69,0.10);  color: #dc3545; border: 1px solid rgba(220,53,69,0.22); }
    .pill-user     { background: rgba(59,127,255,0.10); color: var(--accent); border: 1px solid rgba(59,127,255,0.22); }
    .pill-approved { background: rgba(16,185,129,0.10); color: #059669; border: 1px solid rgba(16,185,129,0.22); }
    .pill-pending  { background: rgba(245,158,11,0.12); color: #d97706; border: 1px solid rgba(245,158,11,0.22); }
    .pill-you      { background: rgba(59,127,255,0.10); color: var(--accent); border: 1px solid rgba(59,127,255,0.22); }

    /* ── Detail items ── */
    .detail-item { margin-bottom: 14px; }
    .detail-item:last-child { margin-bottom: 0; }
    .detail-label {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--txt-hint);
        margin-bottom: 3px;
    }
    .detail-value {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--txt-main);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .detail-value i { color: var(--txt-hint); font-size: 0.72rem; }

    /* ── Divider ── */
    .dt-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }

    /* ── Admin action buttons ── */
    .btn-action-promote {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: var(--radius-inp);
        border: 1.5px solid rgba(59,127,255,0.30);
        background: rgba(59,127,255,0.06);
        color: var(--accent);
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-action-promote:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59,127,255,0.28);
    }
    .btn-action-approve {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: var(--radius-inp);
        background: rgba(16,185,129,0.10);
        color: #059669;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        border: 1px solid rgba(16,185,129,0.22);
    }
    .btn-action-approve:hover {
        background: #10b981;
        border-color: #10b981;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16,185,129,0.28);
    }
    .btn-action-reject {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: var(--radius-inp);
        background: rgba(220,53,69,0.08);
        color: #dc3545;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        border: 1px solid rgba(220,53,69,0.20);
    }
    .btn-action-reject:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220,53,69,0.28);
    }

    /* ── Stats grid ── */
    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .stat-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 14px 12px;
        text-align: center;
        transition: var(--transition);
    }
    .stat-item:hover {
        border-color: rgba(59,127,255,0.30);
        background: #fff;
        box-shadow: 0 4px 14px rgba(59,127,255,0.08);
    }
    .stat-number {
        font-family: 'Sora', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--navy-light);
        line-height: 1;
        margin-bottom: 4px;
    }
    .stat-label {
        font-size: 0.64rem;
        font-weight: 600;
        color: var(--txt-hint);
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    .stat-item.accent-stat { border-color: rgba(59,127,255,0.22); background: rgba(59,127,255,0.04); }
    .stat-item.accent-stat .stat-number { color: var(--accent); }
    .stat-item.green-stat  { border-color: rgba(16,185,129,0.22); background: rgba(16,185,129,0.04); }
    .stat-item.green-stat  .stat-number { color: #059669; }

    /* ── Letters table ── */
    .dt-table {
        width: 100%;
        border-collapse: collapse;
    }
    .dt-table thead th {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--txt-hint);
        padding: 0 12px 10px;
        border-bottom: 1.5px solid var(--border);
        white-space: nowrap;
    }
    .dt-table thead th:last-child { text-align: right; }
    .dt-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }
    .dt-table tbody tr:last-child { border-bottom: none; }
    .dt-table tbody tr:hover { background: var(--surface); }
    .dt-table tbody td {
        padding: 12px;
        vertical-align: middle;
    }
    .dt-table tbody td:last-child { text-align: right; }

    /* ── Sync status badges ── */
    .sync-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 8px;
        font-size: 0.66rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .sync-synced  { background: rgba(16,185,129,0.10); color: #059669; border: 1px solid rgba(16,185,129,0.22); }
    .sync-resync  { background: rgba(245,158,11,0.10); color: #d97706; border: 1px solid rgba(245,158,11,0.22); }
    .sync-none    { background: rgba(220,53,69,0.08);  color: #dc3545; border: 1px solid rgba(220,53,69,0.18); }

    /* ── Type badge ── */
    .type-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 0.64rem;
        font-weight: 600;
        background: var(--surface);
        color: var(--txt-sub);
        border: 1px solid var(--border);
        text-transform: capitalize;
    }

    /* ── View button ── */
    .btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px; height: 30px;
        border-radius: 8px;
        background: rgba(59,127,255,0.08);
        border: 1.5px solid rgba(59,127,255,0.20);
        color: var(--accent);
        font-size: 0.72rem;
        text-decoration: none;
        transition: var(--transition);
    }
    .btn-view:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 40px 16px;
    }
    .empty-state i { font-size: 2.4rem; color: #ced4da; display: block; margin-bottom: 10px; }
    .empty-state p { font-size: 0.78rem; color: var(--txt-hint); margin: 0; }

    /* ── Mobile letter cards ── */
    .mobile-letter-card {
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }
    .mobile-letter-card:last-child { border-bottom: none; }
    .mobile-letter-subject {
        font-size: 0.80rem;
        font-weight: 700;
        color: var(--txt-main);
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .mobile-letter-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
        margin-bottom: 5px;
    }
    .mobile-letter-date { font-size: 0.66rem; color: var(--txt-hint); }

    /* Show/hide by breakpoint */
    .desktop-only { display: none; }
    .mobile-only  { display: block; }
    @media (min-width: 768px) {
        .desktop-only { display: block; }
        .mobile-only  { display: none; }
    }

    /* ── Modal polish ── */
    .modal-content {
        border-radius: var(--radius-card) !important;
        border: none !important;
        box-shadow: 0 20px 60px rgba(11,31,74,0.18) !important;
    }
    .modal-header {
        padding: 16px 20px 10px;
        border-bottom: 1px solid var(--border) !important;
    }
    .modal-header h6 {
        font-family: 'Sora', sans-serif;
        font-size: 0.90rem;
        font-weight: 700;
        color: var(--txt-main);
        margin: 0;
    }
    .modal-body  { padding: 16px 20px 20px; }
    .modal-footer { padding: 10px 20px 16px; border-top: 1px solid var(--border) !important; gap: 8px; }
    .modal-warn-box {
        background: rgba(245,158,11,0.08);
        border: 1px solid rgba(245,158,11,0.22);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.76rem;
        color: #92400e;
        margin-bottom: 12px;
        line-height: 1.5;
    }
    .modal-check-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        background: var(--surface);
        border-radius: 10px;
        border: 1.5px solid var(--border);
    }
    .modal-check-row input[type="checkbox"] {
        width: 15px; height: 15px;
        accent-color: var(--accent);
        flex-shrink: 0;
        margin-top: 1px;
    }
    .modal-check-row label {
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--txt-main);
        cursor: pointer;
        line-height: 1.4;
    }
    .btn-modal-cancel {
        padding: 8px 18px;
        border-radius: var(--radius-inp);
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--txt-sub);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-modal-cancel:hover { border-color: var(--txt-sub); color: var(--txt-main); }
    .btn-modal-promote {
        padding: 8px 18px;
        border-radius: var(--radius-inp);
        border: none;
        background: linear-gradient(135deg, var(--navy-light), var(--navy));
        color: #fff;
        font-family: 'Sora', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(11,31,74,0.22);
    }
    .btn-modal-promote:hover { transform: translateY(-1px); color: #fff; }
    .btn-modal-promote.disabled {
        opacity: 0.40;
        pointer-events: none;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* ── Animations ── */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-1 { animation: slideUp 0.40s ease both; }
    .anim-2 { animation: slideUp 0.40s 0.07s ease both; }
    .anim-3 { animation: slideUp 0.40s 0.14s ease both; }
    .anim-4 { animation: slideUp 0.40s 0.21s ease both; }

    /* ── Desktop ── */
    @media (min-width: 992px) {
        .page-header { padding: 24px 40px 60px; }
        .page-header h1 { font-size: 1.55rem; }
        .main-body {
            padding: 0 40px 48px;
            max-width: 1100px;
            margin: -32px auto 0;
        }
        .dt-card { padding: 22px 20px; }
        .avatar-ring { width: 96px; height: 96px; }
    }
</style>

<!-- ── PAGE HEADER ── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <a href="<?= base_url('profile/manageUsers') ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to User Directory
    </a>
    <h1>User <span>Details</span></h1>
    <p><?= esc($user['first_name'] . ' ' . $user['last_name']) ?> · <?= esc($user['position'] ?? 'No position') ?></p>
</div>

<!-- ── MAIN BODY ── -->
<div class="main-body">

    <div class="row g-0" style="gap:0;">

        <!-- ══ LEFT COLUMN ══ -->
        <div class="col-lg-8 pe-lg-2">

            <!-- User Profile Card -->
            <div class="dt-card anim-2">
                <div class="dt-card-title">
                    <i class="fa-solid fa-id-card"></i> User Profile
                </div>

                <!-- Hero row: avatar + name + badges -->
                <div class="user-hero">
                    <div class="avatar-ring">
                        <?php if (!empty($user['image'])): ?>
                            <img src="<?= base_url($user['image']) ?>" alt="Profile">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="user-hero-info">
                        <h2><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></h2>
                        <div class="user-hero-badges">
                            <span class="pill <?= $user['role'] === 'admin' ? 'pill-admin' : 'pill-user' ?>">
                                <i class="fa-solid <?= $user['role'] === 'admin' ? 'fa-shield-halved' : 'fa-user' ?>"></i>
                                <?= strtoupper($user['role']) ?>
                            </span>
                            <span class="pill <?= $user['status'] === 'approved' ? 'pill-approved' : 'pill-pending' ?>">
                                <i class="fa-solid <?= $user['status'] === 'approved' ? 'fa-circle-check' : 'fa-clock' ?>"></i>
                                <?= strtoupper($user['status']) ?>
                            </span>
                            <?php if ($user['id'] == session()->get('user_id')): ?>
                                <span class="pill pill-you">YOU</span>
                            <?php endif; ?>
                        </div>
                        <div class="user-email-row">
                            <i class="fa-regular fa-envelope"></i>
                            <?= esc($user['email']) ?>
                        </div>
                    </div>
                </div>

                <!-- Detail fields -->
                <div class="detail-item">
                    <div class="detail-label">Position</div>
                    <div class="detail-value">
                        <i class="fa-solid fa-briefcase"></i>
                        <?= esc($user['position'] ?? 'Not specified') ?>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Contact Number</div>
                    <div class="detail-value">
                        <i class="fa-solid fa-phone"></i>
                        <?= esc($user['contact_number'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Account Created</div>
                    <div class="detail-value">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <?= date('M d, Y', strtotime($user['created_at'])) ?>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">
                        <i class="fa-solid fa-calendar-check"></i>
                        <?= date('M d, Y', strtotime($user['updated_at'])) ?>
                    </div>
                </div>

                <!-- Admin Actions -->
                <?php if (session()->get('role') === 'admin' && $user['id'] != session()->get('user_id')): ?>
                    <hr class="dt-divider">
                    <div class="detail-label" style="margin-bottom:10px;">Admin Actions</div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <?php if ($user['role'] !== 'admin'): ?>
                            <button class="btn-action-promote"
                                    data-bs-toggle="modal"
                                    data-bs-target="#roleModal<?= $user['id'] ?>">
                                <i class="fa-solid fa-shield-halved"></i> Promote to Admin
                            </button>
                        <?php endif; ?>

                        <?php if ($user['status'] === 'pending'): ?>
                            <a href="<?= base_url('profile/approveUser/' . $user['id']) ?>"
                               class="btn-action-approve"
                               onclick="return confirm('Approve this user?')">
                                <i class="fa-solid fa-check"></i> Approve
                            </a>
                            <a href="<?= base_url('profile/rejectUser/' . $user['id']) ?>"
                               class="btn-action-reject"
                               onclick="return confirm('Reject and delete this user?')">
                                <i class="fa-solid fa-xmark"></i> Reject
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div><!-- /col-lg-8 -->

        <!-- ══ RIGHT COLUMN: Stats ══ -->
        <div class="col-lg-4 ps-lg-2 anim-3">
            <div class="dt-card">
                <div class="dt-card-title">
                    <i class="fa-solid fa-chart-bar"></i> User Statistics
                </div>

                <?php
                    $syncedCount   = 0;
                    $incomingCount = 0;
                    $outgoingCount = 0;
                    foreach ($letters as $letter) {
                        if ($letter['status'] === 'synced')             $syncedCount++;
                        if ($letter['letter_type'] === 'incoming')      $incomingCount++;
                        else                                             $outgoingCount++;
                    }
                ?>

                <div class="stats-grid">
                    <div class="stat-item accent-stat">
                        <div class="stat-number"><?= count($letters) ?></div>
                        <div class="stat-label">Total Letters</div>
                    </div>
                    <div class="stat-item green-stat">
                        <div class="stat-number"><?= $syncedCount ?></div>
                        <div class="stat-label">Synced</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= $incomingCount ?></div>
                        <div class="stat-label">Incoming</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= $outgoingCount ?></div>
                        <div class="stat-label">Outgoing</div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /row -->

    <!-- ══ RECORDED LETTERS CARD ══ -->
    <div class="dt-card anim-4">
        <div class="dt-card-title">
            <i class="fa-solid fa-file-lines"></i>
            Recorded Letters
            <span class="count-badge"><?= count($letters) ?></span>
        </div>

        <?php if (empty($letters)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-folder-open"></i>
                <p>No letters recorded by this user yet.</p>
            </div>
        <?php else: ?>

            <!-- DESKTOP TABLE -->
            <div class="desktop-only">
                <div class="table-responsive">
                    <table class="dt-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Type</th>
                                <th>Department</th>
                                <th>Date Recorded</th>
                                <th>Status</th>
                                <th style="text-align:right;">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($letters as $letter): ?>
                            <tr>
                                <td>
                                    <span style="font-size:0.78rem;font-weight:700;color:var(--txt-main);">
                                        <?= esc($letter['subject']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="type-badge"><?= ucfirst($letter['letter_type']) ?></span>
                                </td>
                                <td style="font-size:0.76rem;color:var(--txt-sub);">
                                    <?= esc($letter['department'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <span style="font-size:0.76rem;color:var(--txt-sub);display:block;">
                                        <?= date('M d, Y', strtotime($letter['date_time'])) ?>
                                    </span>
                                    <span style="font-size:0.66rem;color:var(--txt-hint);">
                                        <?= date('h:i A', strtotime($letter['date_time'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($letter['status'] === 'synced'): ?>
                                        <span class="sync-badge sync-synced">
                                            <i class="fa-solid fa-cloud-arrow-up"></i> Synced
                                        </span>
                                    <?php elseif ($letter['status'] === 'resync_needed'): ?>
                                        <span class="sync-badge sync-resync">
                                            <i class="fa-solid fa-rotate"></i> Resync
                                        </span>
                                    <?php else: ?>
                                        <span class="sync-badge sync-none">
                                            <i class="fa-solid fa-cloud-slash"></i> Not Synced
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('letters/view/' . $letter['id']) ?>" class="btn-view">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MOBILE CARDS -->
            <div class="mobile-only">
                <?php foreach ($letters as $letter): ?>
                <div class="mobile-letter-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
                        <div style="flex:1;min-width:0;">
                            <div class="mobile-letter-subject"><?= esc($letter['subject']) ?></div>
                            <div class="mobile-letter-meta">
                                <span class="type-badge"><?= ucfirst($letter['letter_type']) ?></span>
                                <?php if ($letter['status'] === 'synced'): ?>
                                    <span class="sync-badge sync-synced"><i class="fa-solid fa-cloud-arrow-up"></i> Synced</span>
                                <?php elseif ($letter['status'] === 'resync_needed'): ?>
                                    <span class="sync-badge sync-resync"><i class="fa-solid fa-rotate"></i> Resync</span>
                                <?php else: ?>
                                    <span class="sync-badge sync-none"><i class="fa-solid fa-cloud-slash"></i> Not Synced</span>
                                <?php endif; ?>
                            </div>
                            <div class="mobile-letter-date">
                                <?= esc($letter['department'] ?? 'N/A') ?> &middot;
                                <?= date('M d, Y · h:i A', strtotime($letter['date_time'])) ?>
                            </div>
                        </div>
                        <a href="<?= base_url('letters/view/' . $letter['id']) ?>" class="btn-view" style="flex-shrink:0;margin-top:2px;">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>

</div><!-- /.main-body -->


<!-- ══ PROMOTION MODAL — all functionality preserved ═════════════════ -->
<?php if (session()->get('role') === 'admin' && $user['id'] != session()->get('user_id') && $user['role'] !== 'admin'): ?>
<div class="modal fade" id="roleModal<?= $user['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6>
                    <i class="fa-solid fa-shield-halved me-2" style="color:var(--accent);font-size:0.85rem;"></i>
                    Promote to Administrator?
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="modal-warn-box">
                    <i class="fa-solid fa-triangle-exclamation me-2" style="color:#f59e0b;"></i>
                    You are granting <strong><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></strong> full system access. This allows the user to manage all documents and users.
                </div>
                <div class="modal-check-row">
                    <input type="checkbox" id="confirmPromoteCheck<?= $user['id'] ?>">
                    <label for="confirmPromoteCheck<?= $user['id'] ?>">
                        I confirm this user should have administrator privileges.
                    </label>
                </div>
            </div>
            <div class="modal-footer" style="justify-content:flex-end;">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <a href="<?= base_url('profile/updateUserRole/' . $user['id']) ?>"
                   class="btn-modal-promote disabled"
                   id="confirmPromoteBtn<?= $user['id'] ?>"
                   onclick="return confirm('Final confirmation: Promote <?= esc($user['first_name'] . ' ' . $user['last_name']) ?>?')">
                    <i class="fa-solid fa-shield-halved"></i> Grant Admin Role
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('confirmPromoteCheck<?= $user['id'] ?>').addEventListener('change', function() {
        const btn = document.getElementById('confirmPromoteBtn<?= $user['id'] ?>');
        if (this.checked) btn.classList.remove('disabled');
        else btn.classList.add('disabled');
    });
</script>
<?php endif; ?>

<?= view('layout/footer') ?>