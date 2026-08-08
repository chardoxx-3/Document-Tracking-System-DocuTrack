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
        overflow: hidden;
        transition: var(--transition);
    }

    /* ── Card header row ── */
    .card-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .dt-card-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--txt-main);
        text-transform: uppercase;
        letter-spacing: 0.9px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        user-select: none;
        margin: 0;
    }
    .dt-card-title .title-icon {
        width: 26px; height: 26px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        flex-shrink: 0;
    }
    .icon-blue   { background: rgba(59,127,255,0.10); color: var(--accent); }
    .icon-amber  { background: rgba(245,158,11,0.10); color: #d97706; }

    .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px; height: 22px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0 7px;
    }
    .badge-blue  { background: rgba(59,127,255,0.12); color: var(--accent); border: 1px solid rgba(59,127,255,0.22); }
    .badge-amber { background: rgba(245,158,11,0.12); color: #d97706;      border: 1px solid rgba(245,158,11,0.22); }

    .toggle-chevron {
        font-size: 0.65rem;
        color: var(--txt-hint);
        transition: transform 0.25s ease;
        margin-left: 2px;
    }
    .dt-card.collapsed .toggle-chevron { transform: rotate(-90deg); }

    /* ── Search input ── */
    .search-wrap {
        position: relative;
        width: 100%;
        max-width: 280px;
    }
    .search-wrap i {
        position: absolute;
        left: 11px; top: 50%;
        transform: translateY(-50%);
        font-size: 0.70rem;
        color: var(--txt-hint);
        pointer-events: none;
    }
    .search-input {
        width: 100%;
        padding: 8px 12px 8px 32px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        font-size: 0.76rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-main);
        background: var(--surface);
        transition: var(--transition);
        -webkit-appearance: none;
    }
    .search-input::placeholder { color: var(--txt-hint); }
    .search-input:focus {
        outline: none;
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 0 3px var(--accent-glow);
    }

    /* ── Table ── */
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

    /* ── User cell ── */
    .user-avatar-sm {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--navy-light));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        font-family: 'Sora', sans-serif;
        flex-shrink: 0;
    }
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .user-name-link {
        font-size: 0.80rem;
        font-weight: 700;
        color: var(--txt-main);
        text-decoration: none;
        transition: color 0.2s;
        display: block;
        line-height: 1.2;
    }
    .user-name-link:hover { color: var(--accent); }
    .user-email {
        font-size: 0.68rem;
        color: var(--txt-hint);
        display: block;
        margin-top: 1px;
    }
    .you-badge {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 20px;
        font-size: 0.60rem;
        font-weight: 700;
        background: rgba(59,127,255,0.10);
        color: var(--accent);
        border: 1px solid rgba(59,127,255,0.22);
        margin-left: 5px;
        vertical-align: middle;
        letter-spacing: 0.3px;
    }

    /* ── Role badges ── */
    .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }
    .role-admin { background: rgba(220,53,69,0.10); color: #dc3545; border: 1px solid rgba(220,53,69,0.22); }
    .role-user  { background: var(--surface); color: var(--txt-sub); border: 1px solid var(--border); }

    /* ── Action buttons ── */
    .btn-promote {
        padding: 5px 14px;
        border-radius: 8px;
        border: 1.5px solid rgba(59,127,255,0.30);
        background: rgba(59,127,255,0.06);
        color: var(--accent);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        cursor: pointer;
        transition: var(--transition);
        text-transform: uppercase;
        white-space: nowrap;
    }
    .btn-promote:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59,127,255,0.28);
    }

    .btn-approve {
        padding: 5px 14px;
        border-radius: 8px;
        border: none;
        background: rgba(16,185,129,0.10);
        color: #059669;
        font-size: 0.68rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid rgba(16,185,129,0.22);
    }
    .btn-approve:hover {
        background: #10b981;
        border-color: #10b981;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16,185,129,0.28);
    }

    .btn-reject {
        padding: 5px 14px;
        border-radius: 8px;
        background: rgba(220,53,69,0.08);
        color: #dc3545;
        font-size: 0.68rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid rgba(220,53,69,0.20);
    }
    .btn-reject:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220,53,69,0.28);
    }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 32px 16px;
    }
    .empty-state i { font-size: 2rem; color: #ced4da; display: block; margin-bottom: 8px; }
    .empty-state p { font-size: 0.76rem; color: var(--txt-hint); margin: 0; }

    /* ── Flash alerts ── */
    .dt-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        border-radius: var(--radius-inp);
        padding: 11px 14px;
        font-size: 0.76rem;
        font-weight: 500;
        margin-bottom: 12px;
        position: relative;
    }
    .dt-alert-success { background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.22); color: #065f46; }
    .dt-alert-danger  { background: #fff2f2; border: 1px solid #fcc; color: #b91c1c; }
    .dt-alert i { flex-shrink: 0; margin-top: 1px; }
    .dt-alert .close-btn {
        position: absolute; right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        color: inherit; opacity: 0.5; font-size: 0.80rem;
        transition: opacity 0.2s;
        padding: 4px;
    }
    .dt-alert .close-btn:hover { opacity: 1; }

    /* ── Collapsed state ── */
    .dt-card.collapsed .card-collapsible { display: none; }

    /* ── Animations ── */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-1 { animation: slideUp 0.40s ease both; }
    .anim-2 { animation: slideUp 0.40s 0.07s ease both; }
    .anim-3 { animation: slideUp 0.40s 0.14s ease both; }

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

    /* ── Mobile user cards ── */
    .mobile-user-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }
    .mobile-user-card:last-child { border-bottom: none; }
    .mobile-user-info { flex: 1; min-width: 0; }
    .mobile-user-info .u-name {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--txt-main);
        text-decoration: none;
        display: block;
        line-height: 1.3;
        margin-bottom: 2px;
    }
    .mobile-user-info .u-name:hover { color: var(--accent); }
    .mobile-user-info .u-email {
        font-size: 0.68rem;
        color: var(--txt-hint);
        display: block;
        margin-bottom: 5px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .mobile-user-info .u-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .mobile-user-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        flex-shrink: 0;
    }

    /* Show/hide by breakpoint */
    .desktop-only { display: none; }
    .mobile-only  { display: block; }
    @media (min-width: 768px) {
        .desktop-only { display: block; }
        .mobile-only  { display: none; }
    }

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
        .search-wrap { max-width: 300px; }
    }
</style>

<!-- ── PAGE HEADER ── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <a href="<?= base_url('dashboard') ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
    </a>
    <h1>Manage <span>Users</span></h1>
    <p>Approve, promote, and manage system accounts</p>
</div>

<!-- ── MAIN BODY ── -->
<div class="main-body">

    <!-- Flash messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="dt-alert dt-alert-success anim-2">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= session()->getFlashdata('success') ?></span>
            <button class="close-btn" onclick="this.closest('.dt-alert').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="dt-alert dt-alert-danger anim-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= session()->getFlashdata('error') ?></span>
            <button class="close-btn" onclick="this.closest('.dt-alert').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- ══ USER DIRECTORY CARD ══ -->
    <div class="dt-card anim-2" id="userDirectoryCard">
        <div class="card-header-row">
            <h6 class="dt-card-title" data-toggle="userDirectory">
                <span class="title-icon icon-blue"><i class="fa-solid fa-users"></i></span>
                User Directory
                <span class="count-badge badge-blue"><?= count($approvedUsers) ?></span>
                <i class="fa-solid fa-chevron-down toggle-chevron"></i>
            </h6>
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="userDirectorySearch" class="search-input"
                       placeholder="Search by name, email, position…">
            </div>
        </div>

        <div class="card-collapsible" id="userDirectoryContent">

            <!-- DESKTOP TABLE (>=768px) -->
            <div class="desktop-only">
                <div class="table-responsive">
                    <table class="dt-table" id="userDirectoryTable">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Position</th>
                                <th>Role</th>
                                <th style="text-align:right;">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approvedUsers as $aUser): ?>
                            <tr class="user-row">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar-sm"><?= strtoupper(substr($aUser['first_name'],0,1).substr($aUser['last_name'],0,1)) ?></div>
                                        <div>
                                            <a href="<?= base_url('profile/viewUser/'.$aUser['id']) ?>" class="user-name-link user-name">
                                                <?= esc($aUser['first_name'].' '.$aUser['last_name']) ?>
                                                <?php if($aUser['id']==session()->get('user_id')): ?><span class="you-badge">YOU</span><?php endif; ?>
                                            </a>
                                            <span class="user-email"><?= esc($aUser['email']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="user-position" style="font-size:0.76rem;color:var(--txt-sub);"><?= esc($aUser['position']??'N/A') ?></span></td>
                                <td>
                                    <span class="role-pill <?= $aUser['role']==='admin'?'role-admin':'role-user' ?>">
                                        <i class="fa-solid <?= $aUser['role']==='admin'?'fa-shield-halved':'fa-user' ?>"></i>
                                        <?= strtoupper($aUser['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($aUser['id']!=session()->get('user_id')&&$aUser['role']!=='admin'): ?>
                                        <button class="btn-promote" data-bs-toggle="modal" data-bs-target="#roleModal<?= $aUser['id'] ?>">
                                            <i class="fa-solid fa-arrow-up me-1"></i>Promote
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($approvedUsers)): ?>
                            <tr><td colspan="4"><div class="empty-state"><i class="fa-solid fa-users-slash"></i><p>No approved users found.</p></div></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MOBILE CARDS (<768px) -->
            <div class="mobile-only" id="userDirectoryMobile">
                <?php if(empty($approvedUsers)): ?>
                    <div class="empty-state"><i class="fa-solid fa-users-slash"></i><p>No approved users found.</p></div>
                <?php else: ?>
                    <?php foreach($approvedUsers as $aUser): ?>
                    <div class="mobile-user-card user-row"
                         data-name="<?= strtolower(esc($aUser['first_name'].' '.$aUser['last_name'])) ?>"
                         data-email="<?= strtolower(esc($aUser['email'])) ?>"
                         data-position="<?= strtolower(esc($aUser['position']??'')) ?>">
                        <div class="user-avatar-sm"><?= strtoupper(substr($aUser['first_name'],0,1).substr($aUser['last_name'],0,1)) ?></div>
                        <div class="mobile-user-info">
                            <a href="<?= base_url('profile/viewUser/'.$aUser['id']) ?>" class="u-name user-name">
                                <?= esc($aUser['first_name'].' '.$aUser['last_name']) ?>
                                <?php if($aUser['id']==session()->get('user_id')): ?><span class="you-badge">YOU</span><?php endif; ?>
                            </a>
                            <span class="u-email user-email"><?= esc($aUser['email']) ?></span>
                            <div class="u-meta">
                                <span class="user-position" style="font-size:0.68rem;color:var(--txt-sub);"><?= esc($aUser['position']??'N/A') ?></span>
                                <span class="role-pill <?= $aUser['role']==='admin'?'role-admin':'role-user' ?>" style="font-size:0.60rem;padding:2px 8px;"><?= strtoupper($aUser['role']) ?></span>
                            </div>
                        </div>
                        <div class="mobile-user-actions">
                            <?php if($aUser['id']!=session()->get('user_id')&&$aUser['role']!=='admin'): ?>
                                <button class="btn-promote" style="font-size:0.64rem;padding:5px 10px;"
                                        data-bs-toggle="modal" data-bs-target="#roleModal<?= $aUser['id'] ?>">
                                    <i class="fa-solid fa-arrow-up"></i> Promote
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

        <div class="card-collapsible" id="pendingApprovalsContent">
            <?php if(empty($pendingUsers)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-circle-check" style="color:#10b981;opacity:0.4;"></i>
                    <p>No accounts waiting for approval.</p>
                </div>
            <?php else: ?>

                <!-- DESKTOP TABLE (>=768px) -->
                <div class="desktop-only">
                    <div class="table-responsive">
                        <table class="dt-table" id="pendingApprovalsTable">
                            <thead>
                                <tr>
                                    <th>Account</th>
                                    <th>Position</th>
                                    <th style="text-align:right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pendingUsers as $pUser): ?>
                                <tr class="pending-row">
                                    <td>
                                        <div class="user-cell">
                                            <div class="user-avatar-sm" style="background:linear-gradient(135deg,#d97706,#92400e);">
                                                <?= strtoupper(substr($pUser['first_name'],0,1).substr($pUser['last_name'],0,1)) ?>
                                            </div>
                                            <div>
                                                <span class="pending-name" style="font-size:0.80rem;font-weight:700;color:var(--txt-main);display:block;line-height:1.2;"><?= esc($pUser['first_name'].' '.$pUser['last_name']) ?></span>
                                                <span class="pending-email" style="font-size:0.68rem;color:var(--txt-hint);"><?= esc($pUser['email']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="pending-position" style="font-size:0.76rem;color:var(--txt-sub);"><?= esc($pUser['position']??'N/A') ?></span></td>
                                    <td>
                                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                                            <a href="<?= base_url('profile/approveUser/'.$pUser['id']) ?>" class="btn-approve"
                                               onclick="return confirm('Approve <?= esc($pUser['first_name'].' '.$pUser['last_name']) ?>?')">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </a>
                                            <a href="<?= base_url('profile/rejectUser/'.$pUser['id']) ?>" class="btn-reject"
                                               onclick="return confirm('Reject and delete <?= esc($pUser['first_name'].' '.$pUser['last_name']) ?>?')">
                                                <i class="fa-solid fa-xmark"></i> Reject
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- MOBILE CARDS (<768px) -->
                <div class="mobile-only" id="pendingApprovalsMobile">
                    <?php foreach($pendingUsers as $pUser): ?>
                    <div class="mobile-user-card pending-row"
                         data-name="<?= strtolower(esc($pUser['first_name'].' '.$pUser['last_name'])) ?>"
                         data-email="<?= strtolower(esc($pUser['email'])) ?>"
                         data-position="<?= strtolower(esc($pUser['position']??'')) ?>">
                        <div class="user-avatar-sm" style="background:linear-gradient(135deg,#d97706,#92400e);">
                            <?= strtoupper(substr($pUser['first_name'],0,1).substr($pUser['last_name'],0,1)) ?>
                        </div>
                        <div class="mobile-user-info" style="flex:1;">
                            <span class="pending-name" style="font-size:0.82rem;font-weight:700;color:var(--txt-main);display:block;margin-bottom:2px;">
                                <?= esc($pUser['first_name'].' '.$pUser['last_name']) ?>
                            </span>
                            <span class="pending-email" style="font-size:0.68rem;color:var(--txt-hint);display:block;margin-bottom:5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= esc($pUser['email']) ?>
                            </span>
                            <span class="pending-position" style="font-size:0.68rem;color:var(--txt-sub);"><?= esc($pUser['position']??'N/A') ?></span>
                        </div>
                        <div class="mobile-user-actions">
                            <a href="<?= base_url('profile/approveUser/'.$pUser['id']) ?>" class="btn-approve"
                               style="font-size:0.64rem;padding:5px 10px;"
                               onclick="return confirm('Approve <?= esc($pUser['first_name'].' '.$pUser['last_name']) ?>?')">
                                <i class="fa-solid fa-check"></i> Approve
                            </a>
                            <a href="<?= base_url('profile/rejectUser/'.$pUser['id']) ?>" class="btn-reject"
                               style="font-size:0.64rem;padding:5px 10px;"
                               onclick="return confirm('Reject and delete <?= esc($pUser['first_name'].' '.$pUser['last_name']) ?>?')">
                                <i class="fa-solid fa-xmark"></i> Reject
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    </div>


</div><!-- /.main-body -->


<!-- ══ PROMOTION MODALS — all functionality preserved ════════════════ -->
<?php foreach ($approvedUsers as $aUser): ?>
    <?php if ($aUser['id'] != session()->get('user_id') && $aUser['role'] !== 'admin'): ?>

    <div class="modal fade" id="roleModal<?= $aUser['id'] ?>" tabindex="-1">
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
                        You are granting <strong><?= esc($aUser['first_name'] . ' ' . $aUser['last_name']) ?></strong> full system access. This allows the user to manage all documents and users.
                    </div>
                    <div class="modal-check-row">
                        <input type="checkbox" id="confirmPromoteCheck<?= $aUser['id'] ?>">
                        <label for="confirmPromoteCheck<?= $aUser['id'] ?>">
                            I confirm this user should have administrator privileges.
                        </label>
                    </div>
                </div>
                <div class="modal-footer" style="justify-content:flex-end;">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <a href="<?= base_url('profile/updateUserRole/' . $aUser['id']) ?>"
                       class="btn-modal-promote disabled"
                       id="confirmPromoteBtn<?= $aUser['id'] ?>"
                       onclick="return confirm('Final confirmation: Promote <?= esc($aUser['first_name'] . ' ' . $aUser['last_name']) ?>?')">
                        <i class="fa-solid fa-shield-halved"></i> Grant Admin Role
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('confirmPromoteCheck<?= $aUser['id'] ?>').addEventListener('change', function() {
            const btn = document.getElementById('confirmPromoteBtn<?= $aUser['id'] ?>');
            if (this.checked) btn.classList.remove('disabled');
            else btn.classList.add('disabled');
        });
    </script>

    <?php endif; ?>
<?php endforeach; ?>


<script>
// ── Toggle collapse/expand — original logic preserved ──
document.querySelectorAll('.dt-card-title[data-toggle]').forEach(title => {
    title.addEventListener('click', function() {
        const targetId = this.getAttribute('data-toggle');
        const card     = document.getElementById(targetId + 'Card');
        card.classList.toggle('collapsed');
    });
});

// ── Search: User Directory — filters both desktop table rows and mobile cards ──
const userDirectorySearch = document.getElementById('userDirectorySearch');
if (userDirectorySearch) {
    userDirectorySearch.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        // Desktop table rows
        document.querySelectorAll('#userDirectoryTable tbody tr.user-row').forEach(row => {
            const name     = row.querySelector('.user-name').textContent.toLowerCase();
            const email    = row.querySelector('.user-email').textContent.toLowerCase();
            const position = row.querySelector('.user-position').textContent.toLowerCase();
            row.style.display = (name.includes(q) || email.includes(q) || position.includes(q)) ? '' : 'none';
        });
        // Mobile cards
        document.querySelectorAll('#userDirectoryMobile .mobile-user-card').forEach(card => {
            const name     = (card.dataset.name     || '');
            const email    = (card.dataset.email    || '');
            const position = (card.dataset.position || '');
            card.style.display = (name.includes(q) || email.includes(q) || position.includes(q)) ? '' : 'none';
        });
    });
}

// ── Search: Pending Approvals — filters both desktop table rows and mobile cards ──
const pendingApprovalsSearch = document.getElementById('pendingApprovalsSearch');
if (pendingApprovalsSearch) {
    pendingApprovalsSearch.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        // Desktop table rows
        document.querySelectorAll('#pendingApprovalsTable tbody tr.pending-row').forEach(row => {
            const name     = row.querySelector('.pending-name').textContent.toLowerCase();
            const email    = row.querySelector('.pending-email').textContent.toLowerCase();
            const position = row.querySelector('.pending-position').textContent.toLowerCase();
            row.style.display = (name.includes(q) || email.includes(q) || position.includes(q)) ? '' : 'none';
        });
        // Mobile cards
        document.querySelectorAll('#pendingApprovalsMobile .mobile-user-card').forEach(card => {
            const name     = (card.dataset.name     || '');
            const email    = (card.dataset.email    || '');
            const position = (card.dataset.position || '');
            card.style.display = (name.includes(q) || email.includes(q) || position.includes(q)) ? '' : 'none';
        });
    });
}
</script>

<?= view('layout/footer') ?>