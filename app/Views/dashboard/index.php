<?= view('layout/header') ?>

<!-- Viewport safety — ensures mobile scaling works -->
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<style>
    /* ── Design tokens — matches login/register/header ── */
    :root {
        --navy:        #0b1f4a;
        --navy-mid:    #102860;
        --accent:      #3b7fff;
        --accent-glow: rgba(59, 127, 255, 0.22);
        --surface:     #f4f7ff;
        --border:      #dce5f5;
        --txt-main:    #0d1f3c;
        --txt-sub:     #5b6f94;
        --txt-hint:    #9badc8;
        --radius:      14px;
        --radius-sm:   10px;
    }

    /* ── Animations ── */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes dropdownFade {
        from { opacity: 0; transform: translateY(-8px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.45; }
    }

    .animate-item { animation: fadeInUp 0.38s ease forwards; }

    .dropdown-menu.show { animation: dropdownFade 0.18s ease-out forwards; }

    /* ── Body ── */
    body { background-color: var(--surface); font-family: 'DM Sans', sans-serif; }

    /* ── Search bar ── */
    .search-input {
        height: 50px;
        font-size: 0.93rem;
        font-family: 'DM Sans', sans-serif;
        border: 1.5px solid var(--border) !important;
        border-radius: 50px !important;
        background: #fff;
        color: var(--txt-main);
        box-shadow: 0 2px 12px rgba(11,31,74,0.06) !important;
        transition: border-color 0.2s, box-shadow 0.2s;
        padding-right: 56px !important;
    }
    .search-input:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 3px var(--accent-glow) !important;
        outline: none;
    }
    .search-input::placeholder { color: var(--txt-hint); }

    .search-btn {
        width: 38px; height: 38px;
        right: 6px; top: 6px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--navy-mid) 100%);
        border: none;
        border-radius: 50px;
        box-shadow: 0 4px 14px rgba(59,127,255,0.35);
        transition: opacity 0.2s, transform 0.2s;
    }
    .search-btn:hover { opacity: 0.9; transform: scale(1.05); }

    /* ── Toolbar buttons ── */
    .toolbar-btn {
        background: #fff;
        border: 1.5px solid var(--border) !important;
        color: var(--accent);
        border-radius: 50px;
        height: 36px;
        padding: 0 14px;
        font-size: 0.82rem;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(11,31,74,0.06);
        transition: all 0.2s;
        cursor: pointer;
    }
    .toolbar-btn:hover {
        border-color: var(--accent) !important;
        box-shadow: 0 4px 16px var(--accent-glow);
        color: var(--navy);
    }

    .sync-btn {
        background: linear-gradient(135deg, rgba(59,127,255,0.10) 0%, rgba(16,40,96,0.08) 100%);
        border: 1.5px solid rgba(59,127,255,0.30) !important;
        color: var(--accent);
    }
    .sync-btn:hover {
        background: linear-gradient(135deg, rgba(59,127,255,0.18) 0%, rgba(16,40,96,0.14) 100%);
        border-color: var(--accent) !important;
    }

    /* ── Dropdown ── */
    .dropdown-menu {
        border: 1.5px solid var(--border) !important;
        border-radius: var(--radius) !important;
        box-shadow: 0 12px 40px rgba(11,31,74,0.14) !important;
        padding: 6px !important;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
    }
    .dropdown-header {
        font-family: 'Sora', sans-serif;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        color: var(--txt-hint) !important;
        padding: 6px 10px 4px;
    }
    .dropdown-item {
        border-radius: 8px;
        padding: 7px 10px;
        color: var(--txt-main);
        transition: all 0.18s ease;
        font-weight: 500;
    }
    .dropdown-item:hover {
        background: var(--surface);
        color: var(--accent);
        padding-left: 14px;
    }
    .dropdown-item.active, .dropdown-item:active {
        background: var(--accent) !important;
        color: #fff !important;
    }
    .dropdown-divider { border-color: var(--border); margin: 4px 6px; }

    /* ── Filter badge ── */
    .filter-badge {
        background: var(--accent) !important;
        font-size: 0.6rem;
        border-radius: 50px;
        padding: 2px 7px;
    }

    /* ── List items ── */
    .list-item-custom {
        background: #fff;
        border-radius: var(--radius);
        border: 1.5px solid var(--border);
        transition: all 0.25s ease;
    }
    .list-item-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(11,31,74,0.10) !important;
        border-color: var(--accent);
    }

    /* Letter subject */
    .letter-subject {
        font-family: 'Sora', sans-serif;
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--txt-main);
        line-height: 1.3;
    }

    /* Letter meta */
    .letter-meta {
        font-size: 0.78rem;
        color: var(--txt-sub);
    }
    .letter-meta i { color: var(--txt-hint); width: 16px; text-align: center; }

    /* Type badge */
    .type-badge {
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-radius: 50px;
        padding: 3px 10px;
        color: var(--accent);
        background: rgba(59,127,255,0.10);
        border: 1px solid rgba(59,127,255,0.22);
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* Date row */
    .date-row {
        font-size: 0.72rem;
        color: var(--txt-hint);
    }
    .date-row .divider {
        width: 1px; height: 11px;
        background: var(--border);
    }

    /* Sync icons */
    .sync-icon-hover { transition: transform 0.2s; cursor: default; }
    .sync-icon-hover:hover { transform: scale(1.18); }
    .syncing-icon { animation: pulse 1.5s infinite; }

    /* ── Grid cards ── */
    .grid-card {
        border-radius: var(--radius);
        height: 200px;
        background: #fff;
        border: 1.5px solid var(--border);
        transition: all 0.28s ease;
        overflow: hidden;
    }
    .grid-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 36px rgba(11,31,74,0.15) !important;
        border-color: var(--accent);
    }

    @media (min-width: 576px) { .grid-card { height: 230px; } }
    @media (min-width: 768px) { .grid-card { height: 260px; } }

    .grid-overlay {
        background: linear-gradient(to top, rgba(11,31,74,0.97) 0%, rgba(16,40,96,0.72) 55%, transparent 100%);
        padding-top: 50px !important;
    }

    .grid-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        white-space: normal;
        overflow: hidden;
    }
    .grid-details { font-size: 0.7rem; opacity: 0.88; }
    .grid-footer  { font-size: 0.65rem; }

    @media (min-width: 768px) {
        .grid-title   { font-size: 1rem; }
        .grid-details { font-size: 0.8rem; }
        .grid-footer  { font-size: 0.75rem; }
    }

    .width-icon { width: 18px; text-align: center; }
    .shrink-0   { flex-shrink: 0; }
    .object-fit-cover { object-fit: cover; }
    .text-nowrap { white-space: nowrap; }

    /* ── Empty state ── */
    .empty-state {
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--txt-hint);
    }
    .empty-state i { font-size: 2.5rem; opacity: 0.3; margin-bottom: 0.75rem; }
    .empty-state p { font-size: 0.88rem; margin: 0; }

    /* ── Modals ── */
    .modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(11,31,74,0.20);
    }
    .modal-header {
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--border);
    }
    .modal-header.navy-header {
        background: linear-gradient(135deg, var(--navy-mid), var(--navy));
        color: #fff;
        border-bottom: none;
    }
    .modal-header.warning-header {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
        border-bottom: none;
    }
    .modal-header .modal-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
    }
    .modal-header .btn-close-white {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }
    .modal-body { padding: 1.75rem; font-family: 'DM Sans', sans-serif; }
    .modal-body h5, .modal-body h6 {
        font-family: 'Sora', sans-serif;
        color: var(--txt-main);
    }
    .modal-body p, .modal-body .text-muted { color: var(--txt-sub) !important; font-size: 0.88rem; }
    .modal-footer {
        border-top: 1px solid var(--border);
        padding: 1rem 1.4rem;
    }

    /* Modal buttons */
    .btn-modal-primary {
        background: linear-gradient(135deg, var(--accent), var(--navy-mid));
        border: none;
        color: #fff;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        padding: 8px 24px;
        font-size: 0.88rem;
        box-shadow: 0 4px 14px var(--accent-glow);
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-modal-primary:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

    .btn-modal-secondary {
        background: var(--surface);
        border: 1.5px solid var(--border);
        color: var(--txt-sub);
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        padding: 8px 20px;
        font-size: 0.88rem;
        transition: all 0.2s;
    }
    .btn-modal-secondary:hover { border-color: var(--accent); color: var(--accent); }

    .btn-modal-success {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none;
        color: #fff;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        padding: 8px 24px;
        font-size: 0.88rem;
        box-shadow: 0 4px 14px rgba(34,197,94,0.28);
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-modal-success:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

    /* Spinner */
    .spinner-border.text-primary { color: var(--accent) !important; }

    /* ════════════════════════════════════════
       MOBILE RESPONSIVE — Full-width layout
       ════════════════════════════════════════ */

    /* Force Bootstrap container to go edge-to-edge on mobile */
    @media (max-width: 767.98px) {
        .container,
        .container-fluid,
        .container-sm,
        .container-md {
            padding-left: 12px !important;
            padding-right: 12px !important;
            max-width: 100% !important;
            width: 100% !important;
        }

        /* ── Search bar ── */
        .search-section {
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .search-input {
            height: 46px !important;
            font-size: 0.88rem !important;
            border-radius: 50px !important;
            width: 100% !important;
        }
        .search-btn {
            width: 34px !important;
            height: 34px !important;
        }

        /* ── Toolbar ── */
        .d-flex.flex-wrap.justify-content-between.align-items-center.gap-2.mb-3.px-1 {
            flex-wrap: nowrap !important;
            justify-content: space-between !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .toolbar-btn {
            height: 34px !important;
            padding: 0 12px !important;
            font-size: 0.78rem !important;
            white-space: nowrap !important;
        }

        /* ── List items — full width, polished spacing ── */
        #list-view-container {
            width: 100% !important;
        }
        .list-item-custom {
            width: 100% !important;
            border-radius: 12px !important;
            padding: 12px 14px !important;
            margin-bottom: 10px !important;
        }
        .letter-subject {
            font-size: 0.86rem !important;
            max-width: calc(100vw - 130px) !important;
        }
        .letter-meta {
            font-size: 0.74rem !important;
        }
        .date-row {
            font-size: 0.68rem !important;
        }
        .type-badge {
            font-size: 0.58rem !important;
            padding: 3px 8px !important;
            flex-shrink: 0 !important;
        }

        /* ── Grid view — 2 columns, full width ── */
        #grid-view-container {
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        #grid-view-container .col-6,
        #grid-view-container .col-md-4,
        #grid-view-container .col-lg-3 {
            width: 50% !important;
            padding: 4px !important;
        }
        .grid-card {
            height: 175px !important;
            border-radius: 12px !important;
        }
        .grid-title {
            font-size: 0.78rem !important;
            -webkit-line-clamp: 2 !important;
        }
        .grid-details {
            font-size: 0.65rem !important;
        }
        .grid-footer {
            font-size: 0.6rem !important;
        }

        /* ── Modals — nearly full screen on mobile ── */
        .modal-dialog {
            margin: 12px !important;
            max-width: calc(100vw - 24px) !important;
        }
        .modal-content {
            border-radius: 18px !important;
        }
        .modal-body {
            padding: 1.25rem 1rem !important;
        }
        .modal-footer {
            padding: 0.75rem 1rem !important;
        }

        /* ── Empty state ── */
        .empty-state {
            padding: 2rem 1rem !important;
        }
    }

    /* ── Very small phones (< 400px) — single column grid ── */
    @media (max-width: 399.98px) {
        #grid-view-container .col-6 {
            width: 100% !important;
        }
        .grid-card {
            height: 200px !important;
        }
        .letter-subject {
            max-width: calc(100vw - 110px) !important;
        }
    }
</style>

<?php 
$needsSync = false;
foreach($letters as $letter) {
    if(empty($letter['drive_id']) || $letter['status'] === 'not_synced' || $letter['status'] === 'resync_needed') {
        $needsSync = true;
        break;
    }
}
?>

<!-- ══ Search Bar ══ -->
<div class="search-section mb-3 mt-2">
    <form action="<?= base_url('dashboard') ?>" method="GET" class="position-relative">
        <input type="text" name="search" class="form-control search-input ps-4"
               placeholder="Search letters…" value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES) ?>">
        <button type="submit" class="btn btn-primary rounded-circle position-absolute d-flex align-items-center justify-content-center search-btn">
            <i class="fa-solid fa-magnifying-glass" style="font-size:0.8rem;"></i>
        </button>
    </form>
</div>

<!-- ══ Toolbar ══ -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 px-1">
    <div class="d-flex align-items-center gap-2">
        <!-- View toggle -->
        <button class="toolbar-btn" onclick="cycleView()">
            <i class="fa-solid fa-list-ul" id="view-icon"></i>
            <span id="view-text">List</span>
        </button>

        <!-- Sync All (conditional) -->
        <?php if($needsSync): ?>
        <button type="button" class="toolbar-btn sync-btn" onclick="syncAllDocuments()">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <span class="d-none d-sm-inline">Sync All</span>
            <span class="d-inline d-sm-none">Sync</span>
        </button>
        <?php endif; ?>
    </div>

    <!-- Sort & Filter dropdown -->
    <div class="dropdown">
        <button class="toolbar-btn" data-bs-toggle="dropdown">
            <span>Sort &amp; Filter</span>
            <i class="fa-solid fa-sliders" style="font-size:0.75rem;"></i>
            <?php if($current_type !== 'all'): ?>
                <span class="filter-badge badge ms-1"><?= ucfirst($current_type) ?></span>
            <?php endif; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end p-2">
            <li class="dropdown-header">Sort By</li>
            <li><a class="dropdown-item <?= $current_sort === 'date_desc' ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['sort' => 'date_desc', 'type' => $current_type]))) ?>">Newest First</a></li>
            <li><a class="dropdown-item <?= $current_sort === 'date_asc'  ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['sort' => 'date_asc',  'type' => $current_type]))) ?>">Oldest First</a></li>
            <li><a class="dropdown-item <?= $current_sort === 'name_asc'  ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['sort' => 'name_asc',  'type' => $current_type]))) ?>">Name A–Z</a></li>
            <li><a class="dropdown-item <?= $current_sort === 'name_desc' ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['sort' => 'name_desc', 'type' => $current_type]))) ?>">Name Z–A</a></li>
            <li><hr class="dropdown-divider"></li>
            <li class="dropdown-header">Filter By Type</li>
            <li><a class="dropdown-item <?= $current_type === 'all'      ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['type' => 'all'])))      ?>">All Letters</a></li>
            <li><a class="dropdown-item <?= $current_type === 'incoming' ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['type' => 'incoming']))) ?>"><i class="fa-solid fa-inbox me-2 opacity-75"></i>Incoming</a></li>
            <li><a class="dropdown-item <?= $current_type === 'outgoing' ? 'active' : '' ?>" href="<?= base_url('dashboard?' . http_build_query(array_merge($_GET, ['type' => 'outgoing']))) ?>"><i class="fa-solid fa-paper-plane me-2 opacity-75"></i>Outgoing</a></li>
        </ul>
    </div>
</div>

<!-- ══ List View ══ -->
<div id="list-view-container">
    <?php if(empty($letters)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-folder-open d-block"></i>
            <p>No records found.</p>
        </div>
    <?php else: ?>
        <?php foreach($letters as $letter): ?>
        <div class="list-item-custom mb-2 p-3 shadow-sm position-relative animate-item">
            <a href="<?= base_url('letters/view/'.$letter['id']) ?>" class="text-decoration-none d-block">
                <!-- Top row: subject + type badge -->
                <div class="d-flex justify-content-between align-items-start mb-2 gap-3">
                    <div class="letter-subject text-truncate">
                        <?= $letter['subject'] ?>
                    </div>
                    <span class="type-badge"><?= $letter['letter_type'] ?></span>
                </div>
                <!-- Meta -->
                <div class="mb-3 pe-2">
                    <div class="letter-meta text-truncate mb-1">
                        <i class="fa-solid fa-user-tie width-icon me-1"></i>
                        <?= $letter['sender_receiver'] ?>
                    </div>
                    <div class="letter-meta text-truncate">
                        <i class="fa-solid fa-building width-icon me-1"></i>
                        <?= $letter['department'] ?? 'N/A' ?>
                    </div>
                </div>
                <!-- Footer: sync + date -->
                <div class="d-flex justify-content-between align-items-center border-top pt-2" style="border-color: var(--border) !important;">
                    <span title="Status: <?= ucfirst(str_replace('_', ' ', $letter['status'])) ?>">
                        <?php if($letter['status'] === 'synced'): ?>
                            <i class="fa-solid fa-cloud-arrow-up text-success fs-6 sync-icon-hover"></i>
                        <?php elseif($letter['status'] === 'resync_needed'): ?>
                            <i class="fa-solid fa-rotate text-warning fs-6 sync-icon-hover"></i>
                        <?php else: ?>
                            <i class="fa-solid fa-cloud-slash text-danger fs-6 sync-icon-hover"></i>
                        <?php endif; ?>
                    </span>
                    <div class="d-flex align-items-center gap-2 date-row">
                        <span><i class="fa-regular fa-calendar me-1"></i><?= date('m/d/Y', strtotime(!empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'])) ?></span>
                        <div class="divider"></div>
                        <span><i class="fa-solid fa-clock-rotate-left me-1"></i><?= date('h:i a', strtotime(!empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'])) ?></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ══ Grid View ══ -->
<div id="grid-view-container" class="row g-2 g-md-3 d-none">
    <?php foreach($letters as $letter): ?>
    <div class="col-6 col-md-4 col-lg-3 animate-item">
        <div class="card grid-card border-0 shadow-sm overflow-hidden position-relative">
            <?php if($letter['image_path']): ?>
                <img src="<?= base_url('uploads/'.$letter['image_path']) ?>" class="w-100 h-100 object-fit-cover" alt="img">
            <?php else: ?>
                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: var(--surface);">
                    <i class="fa-regular fa-image fs-1 mb-2" style="color: var(--txt-hint); opacity:0.4;"></i>
                    <span style="font-size: 0.78rem; color: var(--txt-hint);">No Image</span>
                </div>
            <?php endif; ?>

            <div class="position-absolute bottom-0 start-0 end-0 p-2 p-md-3 text-white grid-overlay d-flex flex-column justify-content-end h-100">
                <h6 class="fw-bold mb-1 text-capitalize grid-title overflow-hidden"><?= $letter['subject'] ?></h6>
                <div class="grid-details text-truncate mb-1">
                    <i class="fa-solid fa-user width-icon text-center me-1 opacity-75"></i><?= $letter['sender_receiver'] ?>
                </div>
                <div class="grid-details text-truncate border-bottom border-white border-opacity-25 pb-2 mb-2">
                    <i class="fa-solid fa-building width-icon text-center me-1 opacity-75"></i><?= $letter['department'] ?? 'N/A' ?>
                </div>
                <div class="d-flex justify-content-between align-items-end grid-footer">
                    <div class="d-flex flex-column gap-1">
                        <span class="text-white bg-opacity-25 border border-white border-opacity-25 fw-normal px-1 py-0 rounded-1 text-uppercase text-start d-inline-block" style="font-size: 0.6rem; width: fit-content;">
                            <?= $letter['letter_type'] ?>
                        </span>
                        <span title="<?= ucfirst(str_replace('_', ' ', $letter['status'])) ?>" class="mt-1">
                            <?php if($letter['status'] === 'synced'): ?>
                                <i class="fa-solid fa-cloud-arrow-up text-success"></i>
                            <?php elseif($letter['status'] === 'resync_needed'): ?>
                                <i class="fa-solid fa-rotate text-warning"></i>
                            <?php else: ?>
                                <i class="fa-solid fa-cloud-slash text-danger"></i>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="d-flex flex-column text-end opacity-90" style="font-size: 0.6rem;">
                        <span class="text-nowrap"><i class="fa-regular fa-calendar me-1"></i><?= date('m/d/y', strtotime(!empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'])) ?></span>
                        <span class="text-nowrap"><i class="fa-solid fa-clock-rotate-left me-1"></i><?= date('h:i a', strtotime(!empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'])) ?></span>
                    </div>
                </div>
            </div>
            <a href="<?= base_url('letters/view/'.$letter['id']) ?>" class="stretched-link"></a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ══ Connection Error Modal ══ -->
<div class="modal fade" id="connectionErrorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header warning-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-wifi me-2"></i>Connection Issue
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <div style="width:56px;height:56px;border-radius:16px;background:rgba(245,158,11,0.12);display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;">
                    <i class="fa-solid fa-cloud-slash" style="font-size:1.5rem;color:#f59e0b;"></i>
                </div>
                <h5 class="mb-2">Unable to Sync to Google Drive</h5>
                <p id="connectionErrorMessage">
                    Internet connection is unstable or unavailable. Please check your network and try again.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0">
                <button type="button" class="btn-modal-primary btn" data-bs-dismiss="modal">Got it</button>
            </div>
        </div>
    </div>
</div>

<!-- ══ Sync Progress Modal ══ -->
<div class="modal fade" id="syncProgressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header navy-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i>Syncing to Google Drive
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status" id="syncSpinner">
                    <span class="visually-hidden">Loading…</span>
                </div>
                <h6 id="syncStatus" style="font-family:'Sora',sans-serif;">Checking internet connection…</h6>
                <p class="mb-0" id="syncDetails">Please wait</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 gap-2">
                <button type="button" class="btn-modal-secondary btn" id="cancelSyncBtn" onclick="cancelSync()">Cancel</button>
                <button type="button" class="btn-modal-success btn"  id="closeSyncBtn" style="display:none;" data-bs-dismiss="modal">Done</button>
            </div>
        </div>
    </div>
</div>

<script>
/* ── View Toggle ── */
function toggleView(viewType) {
    const listContainer = document.getElementById('list-view-container');
    const gridContainer = document.getElementById('grid-view-container');
    const viewIcon = document.getElementById('view-icon');
    const viewText = document.getElementById('view-text');

    const items = document.querySelectorAll('.animate-item');
    items.forEach(el => {
        el.style.animation = 'none';
        el.offsetHeight;
        el.style.animation = null;
    });

    if (viewType === 'list') {
        listContainer.classList.remove('d-none');
        gridContainer.classList.add('d-none');
        viewIcon.className = 'fa-solid fa-list-ul';
        viewText.innerText = 'List';
    } else {
        listContainer.classList.add('d-none');
        gridContainer.classList.remove('d-none');
        viewIcon.className = 'fa-solid fa-grip-vertical';
        viewText.innerText = 'Grid';
    }
    localStorage.setItem('archive_view', viewType);
}

function cycleView() {
    const current = localStorage.getItem('archive_view') || 'list';
    toggleView(current === 'list' ? 'grid' : 'list');
}

document.addEventListener('DOMContentLoaded', () => {
    const saved = localStorage.getItem('archive_view') || 'list';
    toggleView(saved);
    cleanupModals();
});

/* ── Sync Logic ── */
let syncCancelled = false;
let syncModal = null;
let errorModal = null;

function closeAllModals() {
    const openModals = document.querySelectorAll('.modal.show');
    openModals.forEach(modal => {
        const modalInstance = bootstrap.Modal.getInstance(modal);
        if (modalInstance) modalInstance.hide();
    });
    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

function cleanupModals() {
    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

function syncAllDocuments() {
    syncCancelled = false;
    closeAllModals();

    setTimeout(() => {
        const modalElement = document.getElementById('syncProgressModal');
        cleanupModals();

        syncModal = new bootstrap.Modal(modalElement, { backdrop: 'static', keyboard: false });
        syncModal.show();

        document.getElementById('syncStatus').textContent  = 'Checking internet connection…';
        document.getElementById('syncDetails').textContent = 'Please wait';
        document.getElementById('syncSpinner').style.display    = 'inline-block';
        document.getElementById('cancelSyncBtn').style.display  = 'inline-block';
        document.getElementById('closeSyncBtn').style.display   = 'none';

        checkConnectionAndSync();
    }, 300);
}

function checkConnectionAndSync() {
    const connectionCheck = new Promise((resolve, reject) => {
        fetch('https://www.google.com/favicon.ico', { mode: 'no-cors', cache: 'no-cache', timeout: 3000 })
            .then(() => resolve(true))
            .catch(() => {
                const img = new Image();
                img.onload  = () => resolve(true);
                img.onerror = () => reject(false);
                img.src = 'https://www.google.com/favicon.ico?' + Math.random();
            });
    });

    connectionCheck
        .then(() => {
            if (!syncCancelled) {
                document.getElementById('syncStatus').textContent = 'Connected! Syncing documents…';
                performSync();
            }
        })
        .catch(() => {
            if (!syncCancelled) {
                if (syncModal) {
                    syncModal.hide();
                    setTimeout(() => cleanupModals(), 300);
                }
                setTimeout(() => {
                    const errorModalElement = document.getElementById('connectionErrorModal');
                    errorModal = new bootstrap.Modal(errorModalElement);
                    document.getElementById('connectionErrorMessage').textContent =
                        'Cannot connect to the internet. Please check your network connection and try again.';
                    errorModal.show();
                }, 300);
            }
        });
}

function performSync() {
    if (syncCancelled) return;

    fetch('<?= base_url('letters/syncAll') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (syncCancelled) return;

        if (data.success) {
            if (data.timeout) {
                document.getElementById('syncStatus').textContent  = '⚠ Sync Failed';
                document.getElementById('syncDetails').textContent = data.message || 'Connection timed out. Please check your internet.';
            } else {
                const success = data.results?.success || 0;
                const failed  = data.results?.failed  || 0;
                document.getElementById('syncStatus').textContent  = failed > 0 ? '⚠ Sync Completed with Errors' : '✓ Sync Complete';
                document.getElementById('syncDetails').textContent = failed > 0
                    ? `${success} successful, ${failed} failed. Some documents may need to be synced again.`
                    : 'All documents synced successfully to Google Drive.';
                setTimeout(() => { if (!syncCancelled) location.reload(); }, 2000);
            }
        } else {
            document.getElementById('syncStatus').textContent  = '⚠ Sync Failed';
            document.getElementById('syncDetails').textContent = data.message || 'An error occurred during sync.';
        }

        document.getElementById('syncSpinner').style.display   = 'none';
        document.getElementById('cancelSyncBtn').style.display = 'none';
        document.getElementById('closeSyncBtn').style.display  = 'inline-block';
    })
    .catch(() => {
        if (syncCancelled) return;
        document.getElementById('syncStatus').textContent  = '⚠ Connection Error';
        document.getElementById('syncDetails').textContent = 'Network error. Please check your internet connection.';
        document.getElementById('syncSpinner').style.display   = 'none';
        document.getElementById('cancelSyncBtn').style.display = 'none';
        document.getElementById('closeSyncBtn').style.display  = 'inline-block';
    });
}

function cancelSync() {
    syncCancelled = true;
    document.getElementById('syncStatus').textContent  = 'Sync Cancelled';
    document.getElementById('syncDetails').textContent = 'Operation was cancelled.';
    document.getElementById('syncSpinner').style.display   = 'none';
    document.getElementById('cancelSyncBtn').style.display = 'none';
    document.getElementById('closeSyncBtn').style.display  = 'inline-block';
}

/* ── Modal cleanup events ── */
document.addEventListener('DOMContentLoaded', function () {
    const closeBtn = document.getElementById('closeSyncBtn');
    if (closeBtn) closeBtn.addEventListener('click', () => location.reload());

    const syncModalEl  = document.getElementById('syncProgressModal');
    const errorModalEl = document.getElementById('connectionErrorModal');
    if (syncModalEl)  syncModalEl.addEventListener('hidden.bs.modal',  cleanupModals);
    if (errorModalEl) errorModalEl.addEventListener('hidden.bs.modal', cleanupModals);
});

window.addEventListener('beforeunload', cleanupModals);

document.addEventListener('show.bs.modal', function (event) {
    const openModals = document.querySelectorAll('.modal.show');
    if (openModals.length > 0 && openModals[0] !== event.target) {
        event.preventDefault();
        closeAllModals();
        setTimeout(() => {
            const modalInstance = new bootstrap.Modal(event.target);
            modalInstance.show();
        }, 300);
    }
});
</script>

<?= view('layout/footer') ?>