<?= view('layout/header') ?>
<?= view('layout/navbar') ?>

<style>
    /* ── DocuTrack Design System (matches create/login/register) ── */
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

    /* ── Page header — matches hero strip from create.php ── */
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

    /* ── Action buttons in header ── */
    .header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }
    .btn-hdr {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: var(--radius-inp);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        transition: var(--transition);
        text-decoration: none;
    }
    .btn-hdr-edit {
        background: rgba(255,255,255,0.12);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.18);
        backdrop-filter: blur(6px);
    }
    .btn-hdr-edit:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(59,127,255,0.35);
    }
    .btn-hdr-delete {
        background: rgba(220,53,69,0.15);
        color: #ff8080;
        border: 1px solid rgba(220,53,69,0.25);
    }
    .btn-hdr-delete:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(220,53,69,0.35);
    }
    .btn-hdr-sync {
        background: rgba(255,193,7,0.15);
        color: #ffc107;
        border: 1px solid rgba(255,193,7,0.25);
    }
    .btn-hdr-sync:hover {
        background: #ffc107;
        border-color: #ffc107;
        color: #000;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(255,193,7,0.35);
    }

    /* ── Main body area — overlaps header like create.php ── */
    .main-body {
        position: relative;
        margin-top: -32px;
        padding: 0 1px 32px;
        z-index: 10;
    }

    /* ── Section cards — match create.php .dt-card ── */
    .dt-card {
        background: var(--white);
        border-radius: var(--radius-card);
        border: none;
        box-shadow: 0 20px 60px rgba(10,20,60,0.14), 0 2px 8px rgba(0,0,0,0.05);
        padding: 18px 16px;
        margin-bottom: 12px;
    }
    .dt-card-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--txt-sub);
        text-transform: uppercase;
        letter-spacing: 0.9px;
        margin-bottom: 14px;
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

    /* ── Detail rows ── */
    .detail-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 14px;
    }
    .detail-row.single { grid-template-columns: 1fr; }
    .detail-item { display: flex; flex-direction: column; gap: 3px; }
    .detail-label {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--txt-hint);
    }
    .detail-value {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--txt-main);
    }
    .detail-value.accent { color: var(--accent); }
    .detail-value.muted  { color: var(--txt-sub); font-weight: 400; font-style: italic; }

    /* ── Description box ── */
    .desc-box {
        background: var(--surface);
        border: 1.5px dashed var(--border);
        border-radius: var(--radius-inp);
        padding: 10px 12px;
        font-size: 0.80rem;
        color: var(--txt-sub);
        min-height: 70px;
        line-height: 1.6;
    }

    /* ── Tags ── */
    .tag-item {
        display: inline-flex;
        align-items: center;
        background: rgba(59,127,255,0.10);
        border: 1px solid rgba(59,127,255,0.22);
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--navy-light);
        gap: 4px;
    }
    .tags-wrap { display: flex; flex-wrap: wrap; gap: 5px; }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-synced   { background: rgba(16,185,129,0.12); color: #059669; border: 1px solid rgba(16,185,129,0.22); }
    .badge-warning  { background: rgba(245,158,11,0.12); color: #b45309; border: 1px solid rgba(245,158,11,0.22); }
    .badge-danger   { background: rgba(220,53,69,0.10);  color: #dc3545; border: 1px solid rgba(220,53,69,0.20); }

    .mega-link {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: var(--transition);
    }
    .mega-link:hover { color: var(--navy-light); }

    /* ── Preview window ── */
    .preview-window {
        border-radius: var(--radius-card);
        background: var(--white);
        box-shadow: 0 20px 60px rgba(10,20,60,0.14), 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 12px;
    }
    .preview-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .preview-header span {
        font-size: 0.66rem;
        font-weight: 700;
        color: var(--txt-sub);
        text-transform: uppercase;
        letter-spacing: 0.7px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .preview-header span i { color: var(--accent); }

    .btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        background: rgba(59,127,255,0.09);
        border: 1.5px solid rgba(59,127,255,0.20);
        color: var(--accent);
        font-size: 0.70rem;
        font-weight: 700;
        text-decoration: none;
        transition: var(--transition);
    }
    .btn-pdf:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }

    #display-area {
        min-height: 260px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        background-image: radial-gradient(#dee2e6 1px, transparent 1px);
        background-size: 18px 18px;
    }
    #preview-img {
        max-width: 95%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.14);
        margin: 12px;
    }
    .no-image-ui { text-align: center; padding: 28px; }
    .no-image-ui i { font-size: 2.2rem; color: #ced4da; display: block; margin-bottom: 8px; }
    .no-image-ui h6 { font-size: 0.74rem; font-weight: 700; color: var(--txt-sub); margin-bottom: 3px; }
    .no-image-ui p  { font-size: 0.66rem; color: var(--txt-hint); margin: 0; }

    .preview-footer {
        padding: 8px 14px;
        border-top: 1px solid var(--border);
        text-align: center;
    }
    .preview-footer span {
        font-size: 0.60rem;
        color: var(--txt-hint);
        letter-spacing: 0.8px;
        text-transform: uppercase;
        font-weight: 600;
    }

    /* ── Divider ── */
    .dt-divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 14px 0;
    }

    /* ── Animations — same as create/login/register ── */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-1 { animation: slideUp 0.40s ease both; }
    .anim-2 { animation: slideUp 0.40s 0.07s ease both; }
    .anim-3 { animation: slideUp 0.40s 0.14s ease both; }
    .anim-4 { animation: slideUp 0.40s 0.21s ease both; }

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
    .modal-header h5 {
        font-family: 'Sora', sans-serif;
        font-size: 0.90rem;
        font-weight: 700;
        color: var(--txt-main);
        margin: 0;
    }
    .modal-body  { padding: 16px 20px 20px; }
    .modal-footer { padding: 10px 20px 16px; border-top: 1px solid var(--border) !important; }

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

    .btn-modal-danger {
        padding: 8px 18px;
        border-radius: var(--radius-inp);
        border: none;
        background: #dc3545;
        color: #fff;
        font-family: 'Sora', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 4px 12px rgba(220,53,69,0.25);
    }
    .btn-modal-danger:hover   { background: #b91c2c; transform: translateY(-1px); }
    .btn-modal-danger:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

    .btn-modal-primary {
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
    }
    .btn-modal-primary:hover { transform: translateY(-1px); }

    .modal-warn-box {
        background: rgba(245,158,11,0.08);
        border: 1px solid rgba(245,158,11,0.22);
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 0.76rem;
        color: #92400e;
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 10px;
    }
    .modal-check-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding: 10px 12px;
        background: var(--surface);
        border-radius: 10px;
        border: 1.5px solid var(--border);
    }
    .modal-check-row input[type="checkbox"] {
        width: 15px; height: 15px;
        accent-color: #dc3545;
        flex-shrink: 0;
    }
    .modal-check-row label {
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--txt-main);
        cursor: pointer;
    }

    /* Sync modal */
    .sync-spinner-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 18px 0 10px;
        gap: 10px;
    }
    .sync-spinner-wrap h6 {
        font-family: 'Sora', sans-serif;
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--txt-main);
        margin: 0;
    }
    .sync-spinner-wrap p {
        font-size: 0.72rem;
        color: var(--txt-sub);
        margin: 0;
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
        #display-area { min-height: 360px; }
        .preview-window { position: sticky; top: 16px; }
    }
</style>

<!-- ── PAGE HEADER ── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <a href="<?= base_url('dashboard') ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Archives
    </a>
    <h1><?= htmlspecialchars($letter['subject']) ?> <span></span></h1>
    <p>Archived on <?= date('M d, Y', strtotime($letter['date_time'])) ?></p>

    <div class="header-actions">
        <a href="<?= base_url('letters/edit/'.$letter['id']) ?>" class="btn-hdr btn-hdr-edit">
            <i class="fa-solid fa-pen-to-square"></i> Edit
        </a>
        <button onclick="confirmDelete(<?= $letter['id'] ?>, <?= !empty($letter['drive_id']) ? 'true' : 'false' ?>)" class="btn-hdr btn-hdr-delete">
            <i class="fa-solid fa-trash-can"></i> Delete
        </button>
        <?php if(empty($letter['drive_id']) || $letter['status'] === 'not_synced' || $letter['status'] === 'resync_needed'): ?>
            <button onclick="syncNowDocument(<?= $letter['id'] ?>, '<?= $letter['status'] ?>')" class="btn-hdr btn-hdr-sync">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <?= ($letter['status'] === 'resync_needed') ? 'Resync' : 'Sync Now' ?>
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- ── MAIN BODY ── -->
<div class="main-body">
    <div class="row g-0" style="gap:0;">

        <!-- ══ LEFT COLUMN ══ -->
        <div class="col-lg-5 pe-lg-2">

            <!-- General Information Card -->
            <div class="dt-card anim-2">
                <div class="dt-card-title">
                    <i class="fa-solid fa-file-lines"></i> General Information
                </div>

                <div class="detail-row single">
                    <div class="detail-item">
                        <span class="detail-label">Receiver Name</span>
                        <span class="detail-value accent"><?= htmlspecialchars($letter['sender_receiver']) ?></span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-item">
                        <span class="detail-label">Classification</span>
                        <span class="detail-value">
                            <span class="tag-item" style="font-size:0.66rem;">
                                <i class="fa-solid fa-tag"></i>
                                <?= htmlspecialchars($letter['letter_type']) ?>
                            </span>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Department</span>
                        <span class="detail-value"><?= !empty($letter['department']) ? htmlspecialchars($letter['department']) : '—' ?></span>
                    </div>
                </div>

                <?php if (!empty($letter['service_id'])): ?>
                <div class="detail-row single" style="margin-bottom:14px;">
                    <div class="detail-item">
                        <span class="detail-label">Services Acquired</span>
                        <span class="detail-value">
                            <?php
                                $serviceModel = new \App\Models\ServiceModel();
                                $service = $serviceModel->find($letter['service_id']);
                                echo $service ? htmlspecialchars($service['name']) : '—';
                            ?>
                        </span>
                    </div>
                </div>
                <?php endif; ?>

                <div class="detail-row">
                    <div class="detail-item">
                        <span class="detail-label">Recording Date</span>
                        <span class="detail-value"><?= date('M d, Y', strtotime($letter['date_time'])) ?></span>
                        <span style="font-size:0.68rem;color:var(--txt-hint);"><?= date('h:i A', strtotime($letter['date_time'])) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Last Modified</span>
                        <span class="detail-value">
                            <?= !empty($letter['modified_date']) ? date('M d, Y', strtotime($letter['modified_date'])) : 'No edits' ?>
                        </span>
                        <span style="font-size:0.68rem;color:var(--txt-hint);">
                            <?= !empty($letter['modified_date']) ? date('h:i A', strtotime($letter['modified_date'])) : '' ?>
                        </span>
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <span class="detail-label" style="display:block;margin-bottom:6px;">Description / Purpose</span>
                    <div class="desc-box">
                        <?= !empty($letter['purpose']) ? nl2br(htmlspecialchars($letter['purpose'])) : '<span style="color:var(--txt-hint);font-style:italic;">No description provided.</span>' ?>
                    </div>
                </div>

                <!-- Tags -->
                <div style="margin-bottom:14px;">
                    <span class="detail-label" style="display:block;margin-bottom:6px;">Tags / Categories</span>
                    <div class="tags-wrap">
                        <?php if (!empty($tags)): ?>
                            <?php foreach ($tags as $tag): ?>
                                <span class="tag-item">
                                    <i class="fa-solid fa-tag" style="font-size:0.58rem;"></i>
                                    <?= htmlspecialchars($tag['name']) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span style="color:var(--txt-hint);font-size:0.78rem;font-style:italic;">No tags assigned.</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="dt-divider">

                <!-- Cloud Storage Status -->
                <div>
                    <span class="detail-label" style="display:block;margin-bottom:8px;">Google Drive Storage</span>
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <?php if($letter['status'] === 'synced'): ?>
                            <span class="status-badge badge-synced">
                                <i class="fa-solid fa-check-circle"></i> Synced to Google Drive
                            </span>
                            <?php if(!empty($letter['drive_id'])): ?>
                                <a href="#" onclick="openDriveLink(<?= $letter['id'] ?>); return false;" class="mega-link" id="driveLink_<?= $letter['id'] ?>">
                                    <i class="fa-solid fa-external-link-alt"></i> View in MEGA
                                </a>
                            <?php else: ?>
                                <span style="font-size:0.70rem;color:var(--txt-hint);display:flex;align-items:center;gap:4px;">
                                    <i class="fa-solid fa-cloud"></i> MEGA Storage
                                </span>
                            <?php endif; ?>
                        <?php elseif($letter['status'] === 'resync_needed'): ?>
                            <span class="status-badge badge-warning">
                                <i class="fa-solid fa-clock-rotate-left"></i> Update Needed
                            </span>
                            <?php if(!empty($letter['drive_id'])): ?>
                                <span style="font-size:0.70rem;color:var(--txt-hint);display:flex;align-items:center;gap:4px;">
                                    <i class="fa-solid fa-cloud"></i> MEGA Storage
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="status-badge badge-danger">
                                <i class="fa-solid fa-circle-xmark"></i> Not Synced
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div><!-- /col-lg-5 -->

        <!-- ══ RIGHT COLUMN ══ -->
        <div class="col-lg-7 ps-lg-2 anim-3">

            <!-- Preview Window -->
            <div class="preview-window">
                <div class="preview-header">
                    <span><i class="fa-solid fa-file-invoice"></i> Document Scan</span>
                    <a href="<?= base_url('letters/downloadPdf/'.$letter['id']) ?>" class="btn-pdf">
                        <i class="fa-solid fa-file-pdf"></i> PDF
                    </a>
                </div>

                <div id="display-area">
                    <?php if($letter['image_path']): ?>
                        <img id="preview-img" src="<?= base_url('uploads/'.$letter['image_path']) ?>" alt="Letter Document">
                    <?php else: ?>
                        <div class="no-image-ui">
                            <i class="fa-solid fa-image"></i>
                            <h6>No Image Attached</h6>
                            <p>This document has no scanned image on file.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="preview-footer">
                    <span>DRIVE ID: <?= !empty($letter['drive_id']) ? basename($letter['drive_id']) : 'NOT_SYNCED' ?></span>
                </div>
            </div>

        </div><!-- /col-lg-7 -->

    </div><!-- /row -->
</div><!-- /.main-body -->


<!-- ══ DELETE MODAL ═══════════════════════════════════════════════════ -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-triangle-exclamation me-2" style="color:#dc3545;"></i>Permanently Delete?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:0.80rem;color:var(--txt-sub);">
                    This will permanently remove the record from the archive and the file from the server. This action cannot be undone.
                </p>
                <div id="driveWarning" class="modal-warn-box" style="display:none;">
                    <i class="fa-solid fa-cloud" style="margin-top:1px;flex-shrink:0;"></i>
                    <span>The linked MEGA Cloud file will also be deleted.</span>
                </div>
                <div class="modal-check-row">
                    <input type="checkbox" id="confirmDeleteCheck">
                    <label for="confirmDeleteCheck">I confirm that I want to permanently delete this document.</label>
                </div>
            </div>
            <div class="modal-footer" style="justify-content:flex-end;gap:8px;">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-modal-danger" id="confirmDeleteBtn" disabled>Confirm Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- ══ CONNECTION ERROR MODAL ═════════════════════════════════════════ -->
<div class="modal fade" id="connectionErrorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-wifi me-2" style="color:#f59e0b;"></i>Connection Issue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="text-align:center;padding-top:20px;">
                <i class="fa-solid fa-cloud-slash" style="font-size:2.2rem;color:#f59e0b;margin-bottom:12px;display:block;"></i>
                <h6 style="font-family:'Sora',sans-serif;font-weight:700;font-size:0.90rem;margin-bottom:6px;">Unable to Sync to Google Drive Cloud</h6>
                <p id="connectionErrorMessage" style="font-size:0.76rem;color:var(--txt-sub);margin:0;">
                    Internet connection is unstable or unavailable. Please check your network and try again.
                </p>
            </div>
            <div class="modal-footer" style="justify-content:center;">
                <button type="button" class="btn-modal-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- ══ SYNC PROGRESS MODAL ════════════════════════════════════════════ -->
<div class="modal fade" id="syncProgressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-cloud-arrow-up me-2" style="color:var(--accent);"></i>Syncing to Google Drive</h5>
            </div>
            <div class="modal-body">
                <div class="sync-spinner-wrap">
                    <div class="spinner-border" role="status" id="syncSpinner" style="width:2rem;height:2rem;color:var(--accent);"></div>
                    <h6 id="syncStatus">Checking internet connection…</h6>
                    <p id="syncDetails">Please wait</p>
                </div>
            </div>
            <div class="modal-footer" style="justify-content:center;gap:8px;">
                <button type="button" class="btn-modal-cancel" id="cancelSyncBtn" onclick="cancelSync()">Cancel</button>
                <button type="button" class="btn-modal-primary" id="closeSyncBtn" style="display:none;" data-bs-dismiss="modal">Done</button>
            </div>
        </div>
    </div>
</div>


<script>
let letterIdToDelete = null;

function confirmDelete(id, hasDriveId = false) {
    closeAllModals();
    letterIdToDelete = id;
    document.getElementById('driveWarning').style.display = hasDriveId ? 'flex' : 'none';
    document.getElementById('confirmDeleteCheck').checked = false;
    document.getElementById('confirmDeleteBtn').disabled = true;
    setTimeout(() => {
        cleanupModals();
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }, 300);
}

document.getElementById('confirmDeleteCheck').addEventListener('change', function() {
    document.getElementById('confirmDeleteBtn').disabled = !this.checked;
});

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    window.location.href = '<?= base_url('letters/delete/') ?>' + letterIdToDelete;
});

let syncCancelled = false;
let syncModal = null;
let errorModal = null;

function closeAllModals() {
    document.querySelectorAll('.modal.show').forEach(modal => {
        const inst = bootstrap.Modal.getInstance(modal);
        if (inst) inst.hide();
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

function syncNowDocument(letterId, status) {
    syncCancelled = false;
    closeAllModals();
    setTimeout(() => {
        const modalElement = document.getElementById('syncProgressModal');
        cleanupModals();
        syncModal = new bootstrap.Modal(modalElement, { backdrop: 'static', keyboard: false });
        syncModal.show();
        document.getElementById('syncStatus').textContent = 'Checking internet connection…';
        document.getElementById('syncDetails').textContent = 'Please wait';
        document.getElementById('syncSpinner').style.display = 'inline-block';
        document.getElementById('cancelSyncBtn').style.display = 'inline-block';
        document.getElementById('closeSyncBtn').style.display = 'none';
        checkConnectionAndSync(letterId, status);
    }, 300);
}

function checkConnectionAndSync(letterId, status) {
    const connectionCheck = new Promise((resolve, reject) => {
        fetch('https://www.google.com/favicon.ico', { mode: 'no-cors', cache: 'no-cache' })
            .then(() => resolve(true))
            .catch(() => {
                const img = new Image();
                img.onload = () => resolve(true);
                img.onerror = () => reject(false);
                img.src = 'https://www.google.com/favicon.ico?' + Math.random();
            });
    });
    connectionCheck
        .then(() => { if (!syncCancelled) { document.getElementById('syncStatus').textContent = 'Connected! Syncing document…'; performSyncNow(letterId, status); } })
        .catch(() => {
            if (!syncCancelled) {
                if (syncModal) { syncModal.hide(); setTimeout(cleanupModals, 300); }
                setTimeout(() => {
                    errorModal = new bootstrap.Modal(document.getElementById('connectionErrorModal'));
                    document.getElementById('connectionErrorMessage').textContent = 'Cannot connect to the internet. Please check your network connection and try again.';
                    errorModal.show();
                }, 300);
            }
        });
}

function performSyncNow(letterId, status) {
    if (syncCancelled) return;
    const syncTimeout = setTimeout(() => {
        if (!syncCancelled) {
            syncCancelled = true;
            document.getElementById('syncStatus').textContent = '⚠ Sync Failed';
            document.getElementById('syncDetails').textContent = 'Connection timed out. Please check your internet.';
            document.getElementById('syncSpinner').style.display = 'none';
            document.getElementById('cancelSyncBtn').style.display = 'none';
            document.getElementById('closeSyncBtn').style.display = 'inline-block';
        }
    }, 15000);

    fetch('<?= base_url('letters/syncNow') ?>/' + letterId, {
        method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => { clearTimeout(syncTimeout); return r.json(); })
    .then(data => {
        if (syncCancelled) return;
        if (data.success) {
            document.getElementById('syncStatus').textContent = '✓ Sync Complete';
            document.getElementById('syncDetails').textContent = data.message || 'Document synced successfully to MEGA Cloud.';
            document.getElementById('syncSpinner').style.display = 'none';
            document.getElementById('cancelSyncBtn').style.display = 'none';
            document.getElementById('closeSyncBtn').style.display = 'inline-block';
            setTimeout(() => { if (!syncCancelled) location.reload(); }, 2000);
        } else {
            document.getElementById('syncStatus').textContent = '⚠ Sync Failed';
            document.getElementById('syncDetails').textContent = data.message || 'An error occurred during sync.';
            document.getElementById('syncSpinner').style.display = 'none';
            document.getElementById('cancelSyncBtn').style.display = 'none';
            document.getElementById('closeSyncBtn').style.display = 'inline-block';
        }
    })
    .catch(() => {
        clearTimeout(syncTimeout);
        if (syncCancelled) return;
        document.getElementById('syncStatus').textContent = '⚠ Connection Error';
        document.getElementById('syncDetails').textContent = 'Network error. Please check your internet connection.';
        document.getElementById('syncSpinner').style.display = 'none';
        document.getElementById('cancelSyncBtn').style.display = 'none';
        document.getElementById('closeSyncBtn').style.display = 'inline-block';
    });
}

function cancelSync() {
    syncCancelled = true;
    document.getElementById('syncStatus').textContent = 'Sync Cancelled';
    document.getElementById('syncDetails').textContent = 'Operation was cancelled.';
    document.getElementById('syncSpinner').style.display = 'none';
    document.getElementById('cancelSyncBtn').style.display = 'none';
    document.getElementById('closeSyncBtn').style.display = 'inline-block';
}

document.addEventListener('DOMContentLoaded', function() {
    cleanupModals();

    document.getElementById('closeSyncBtn').addEventListener('click', () => location.reload());

    ['syncProgressModal','connectionErrorModal','deleteModal'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('hidden.bs.modal', cleanupModals);
    });
});

window.addEventListener('beforeunload', cleanupModals);

document.addEventListener('show.bs.modal', function(event) {
    const openModals = document.querySelectorAll('.modal.show');
    if (openModals.length > 0 && openModals[0] !== event.target) {
        event.preventDefault();
        closeAllModals();
        setTimeout(() => new bootstrap.Modal(event.target).show(), 300);
    }
});

document.addEventListener('change', function(e) {
    if (e.target && e.target.id === 'confirmDeleteCheck') {
        document.getElementById('confirmDeleteBtn').disabled = !e.target.checked;
    }
});

function openDriveLink(letterId) {
    const linkElement = document.getElementById('driveLink_' + letterId);
    const originalHTML = linkElement.innerHTML;
    linkElement.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Checking…';
    linkElement.style.pointerEvents = 'none';

    fetch('<?= base_url('letters/getDriveLink') ?>/' + letterId, {
        method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.link) {
            window.open(data.link, '_blank');
            linkElement.innerHTML = originalHTML;
        } else {
            let errorTitle = '⚠ Drive Access Error';
            switch(data.error_type) {
                case 'no_mega_path':         errorTitle = '⚠ No Drive Reference';       break;
                case 'file_not_found':       errorTitle = '❌ File Missing in Drive';    break;
                case 'link_generation_failed': errorTitle = '🔗 Link Generation Failed'; break;
            }
            showInlineError(errorTitle, data.message || 'Failed to generate MEGA link', data.suggestion || '');
            linkElement.innerHTML = originalHTML;
        }
    })
    .catch(() => {
        showInlineError('🌐 Connection Error', 'Unable to connect to the server. Please check your internet connection and try again.', 'Verify your network connection and refresh the page.');
        linkElement.innerHTML = originalHTML;
    })
    .finally(() => { linkElement.style.pointerEvents = 'auto'; });
    return false;
}

function showInlineError(title, message, suggestion) {
    document.querySelectorAll('.mega-error-dialog, .mega-error-backdrop').forEach(el => el.remove());
    const errorHtml = `
        <div class="mega-error-dialog" style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;padding:24px;border-radius:20px;box-shadow:0 20px 60px rgba(11,31,74,0.20);z-index:9999;max-width:380px;width:90%;border-top:4px solid #dc3545;">
            <h4 style="margin:0 0 10px;color:#dc3545;font-family:'Sora',sans-serif;font-size:0.92rem;font-weight:700;">${title}</h4>
            <p style="margin:0 0 10px;color:#0d1f3c;font-size:0.80rem;">${message}</p>
            ${suggestion ? `<p style="background:#f4f7ff;padding:10px 12px;border-radius:10px;font-size:0.76rem;border-left:3px solid #ffc107;margin-bottom:10px;"><strong>💡</strong> ${suggestion}</p>` : ''}
            <div style="text-align:right;">
                <button onclick="this.closest('.mega-error-dialog').remove(); document.querySelector('.mega-error-backdrop')?.remove();" style="background:linear-gradient(135deg,#1a3a7c,#0b1f4a);color:#fff;border:none;padding:7px 18px;border-radius:8px;cursor:pointer;font-family:'Sora',sans-serif;font-size:0.76rem;font-weight:700;">OK</button>
            </div>
        </div>
        <div class="mega-error-backdrop" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.45);z-index:9998;" onclick="document.querySelector('.mega-error-dialog')?.remove();this.remove();"></div>
    `;
    document.body.insertAdjacentHTML('beforeend', errorHtml);
}
</script>

<?= view('layout/footer') ?>