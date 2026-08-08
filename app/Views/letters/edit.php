<?= view('layout/header') ?>
<?= view('layout/navbar') ?>

<style>
    /* ── DocuTrack Design System (matches create.php) ──────── */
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

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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

    /* ── Main body area ── */
    .main-body {
        position: relative;
        margin-top: -32px;
        padding: 0 1px 5px;
        z-index: 10;
    }

    /* ── Section cards ── */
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

    /* ── Form fields ── */
    .dt-field { margin-bottom: 12px; }
    .dt-field:last-child { margin-bottom: 0; }
    .dt-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--txt-main);
        margin-bottom: 5px;
        letter-spacing: 0.1px;
    }
    .dt-field label .opt {
        font-weight: 400;
        color: var(--txt-hint);
        font-size: 0.62rem;
    }

    .inp-wrap { position: relative; }
    .inp-wrap .ico {
        position: absolute;
        left: 13px; top: 50%;
        transform: translateY(-50%);
        font-size: 0.72rem;
        color: var(--txt-hint);
        pointer-events: none;
    }
    .inp-wrap.textarea-wrap .ico { top: 11px; transform: none; }

    .dt-input,
    .dt-select,
    .dt-textarea {
        width: 100%;
        padding: 10px 12px 10px 36px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        font-size: 0.80rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-main);
        background: var(--surface);
        transition: var(--transition);
        -webkit-appearance: none;
    }
    .dt-input::placeholder,
    .dt-textarea::placeholder { color: var(--txt-hint); }
    .dt-input:focus,
    .dt-select:focus,
    .dt-textarea:focus {
        outline: none;
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 0 3px var(--accent-glow);
    }
    .dt-textarea { padding-left: 36px; resize: none; }
    .dt-input.no-icon,
    .dt-select.no-icon { padding-left: 12px; }

    /* Read-only display value */
    .dt-display-val {
        width: 100%;
        padding: 10px 12px 10px 36px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        font-size: 0.80rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-sub);
        background: var(--surface);
        font-style: italic;
        display: flex;
        align-items: center;
        min-height: 40px;
    }

    /* Two-column row */
    .dt-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .dt-row .dt-field { margin-bottom: 0; }

    /* Trigger-style select */
    .dt-trigger {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        font-size: 0.80rem;
        font-family: 'DM Sans', sans-serif;
        background: var(--surface);
        color: var(--txt-hint);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0;
        transition: var(--transition);
        position: relative;
    }
    .dt-trigger.selected { color: var(--txt-main); font-weight: 600; background: #fff; }
    .dt-trigger.selected i:first-child { color: var(--txt-hint); }
    .dt-trigger:hover { border-color: var(--accent); background: #fff; }
    .dt-trigger .ico-r {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        font-size: 0.65rem;
        color: var(--txt-hint);
    }

    /* ── Tags ── */
    .tags-box {
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        padding: 8px 10px;
        background: var(--surface);
        transition: var(--transition);
        position: relative;
    }
    .tags-box:focus-within {
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 0 3px var(--accent-glow);
    }
    #selected-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 6px; min-height: 28px; }
    .tag-item {
        display: inline-flex;
        align-items: center;
        background: rgba(59,127,255,0.10);
        border: 1px solid rgba(59,127,255,0.22);
        border-radius: 20px;
        padding: 3px 8px 3px 10px;
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--navy-light);
        gap: 4px;
    }
    .tag-item .remove-tag {
        cursor: pointer;
        color: var(--txt-hint);
        width: 14px; height: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 0.58rem;
        transition: var(--transition);
    }
    .tag-item .remove-tag:hover { background: #dc3545; color: #fff; }

    .tags-input-row { display: flex; gap: 6px; align-items: center; }
    #tag-input {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 0.76rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-main);
        outline: none;
        padding: 2px 4px;
        min-width: 0;
    }
    #tag-input::placeholder { color: var(--txt-hint); }
    .btn-tag-add {
        padding: 3px 9px;
        border-radius: 8px;
        border: 1.5px solid var(--border);
        background: var(--white);
        color: var(--accent);
        font-size: 0.70rem;
        cursor: pointer;
        transition: var(--transition);
        flex-shrink: 0;
    }
    .btn-tag-add:hover { border-color: var(--accent); background: var(--accent); color: #fff; }

    .suggested-tags-row { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 8px; }
    .suggested-tag {
        font-size: 0.64rem;
        padding: 3px 9px;
        border-radius: 20px;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--txt-sub);
        cursor: pointer;
        transition: var(--transition);
        font-weight: 500;
    }
    .suggested-tag:hover { background: var(--navy); color: #fff; border-color: var(--navy); }

    .tag-suggestions-dropdown {
        position: absolute;
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        max-height: 180px;
        overflow-y: auto;
        width: 100%;
        z-index: 1000;
        box-shadow: 0 8px 24px rgba(11,31,74,0.12);
        top: calc(100% + 4px);
        left: 0;
    }
    .tag-suggestion-item {
        padding: 8px 12px;
        cursor: pointer;
        font-size: 0.76rem;
        transition: background 0.15s;
    }
    .tag-suggestion-item:hover { background: var(--surface); }
    .tag-suggestion-item.add-new { color: var(--accent); font-weight: 600; border-top: 1px solid var(--border); }
    .tag-suggestion-item.add-new:hover { background: rgba(59,127,255,0.06); }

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
    #display-area {
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        background-image: radial-gradient(#dee2e6 1px, transparent 1px);
        background-size: 18px 18px;
        position: relative;
    }
    #preview-img {
        max-width: 100%; max-height: 100%;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.14);
        padding: 10px;
    }
    .preview-notice {
        padding: 10px 16px;
        border-top: 1px solid var(--border);
        background: var(--surface);
        display: flex;
        align-items: flex-start;
        gap: 7px;
        font-size: 0.66rem;
        color: var(--txt-hint);
    }
    .preview-notice i { color: var(--accent); margin-top: 1px; flex-shrink: 0; }

    /* ── Submit button ── */
    .btn-submit {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, var(--navy-light), var(--navy));
        color: #fff;
        border: none;
        border-radius: var(--radius-inp);
        font-family: 'Sora', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.2px;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 5px 16px rgba(11,31,74,0.26);
        position: relative;
        overflow: hidden;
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
    .btn-submit:disabled { opacity: 0.7; transform: none; cursor: not-allowed; }

    /* ── Offline banner ── */
    .offline-banner {
        border-radius: var(--radius-inp);
        font-size: 0.75rem;
        margin-bottom: 12px;
    }

    /* ── Modal polish ── */
    .modal-content {
        border-radius: var(--radius-card) !important;
        border: none !important;
        box-shadow: 0 20px 60px rgba(11,31,74,0.18) !important;
    }
    .modal-header { padding: 16px 20px 10px; border-bottom: 1px solid var(--border) !important; }
    .modal-header h5 {
        font-family: 'Sora', sans-serif;
        font-size: 0.90rem;
        font-weight: 700;
        color: var(--txt-main);
        margin: 0;
    }
    .modal-body { padding: 14px 20px 20px; }
    .modal-search-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        padding: 8px 12px;
        background: var(--surface);
        margin-bottom: 10px;
    }
    .modal-search-bar:focus-within {
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 0 3px var(--accent-glow);
    }
    .modal-search-bar i { font-size: 0.72rem; color: var(--txt-hint); }
    .modal-search-bar input {
        border: none; background: transparent;
        font-size: 0.78rem; font-family: 'DM Sans', sans-serif;
        color: var(--txt-main); outline: none; flex: 1;
    }
    .modal-search-bar input::placeholder { color: var(--txt-hint); }
    .modal-add-btn {
        padding: 4px 10px;
        border-radius: 8px;
        border: 1.5px solid var(--accent);
        background: transparent;
        color: var(--accent);
        font-size: 0.70rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        flex-shrink: 0;
    }
    .modal-add-btn:hover { background: var(--accent); color: #fff; }
    .modal-add-row {
        display: flex; gap: 6px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        padding: 6px;
        background: var(--surface);
        margin-bottom: 10px;
    }
    .modal-add-row input {
        flex: 1; border: none; background: transparent;
        font-size: 0.76rem; font-family: 'DM Sans', sans-serif;
        color: var(--txt-main); outline: none; padding: 2px 6px;
    }
    .modal-add-row input::placeholder { color: var(--txt-hint); }
    .modal-confirm-btn {
        padding: 5px 12px;
        border-radius: 8px;
        border: none;
        background: #10b981;
        color: #fff;
        font-size: 0.70rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
    }
    .modal-confirm-btn:hover { background: #059669; }
    .modal-list { max-height: 260px; overflow-y: auto; }
    .modal-list-item {
        display: block; width: 100%;
        text-align: left;
        padding: 9px 12px;
        border: none;
        background: transparent;
        border-radius: var(--radius-inp);
        font-size: 0.78rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-main);
        cursor: pointer;
        transition: var(--transition);
        margin-bottom: 2px;
    }
    .modal-list-item:hover { background: var(--surface); color: var(--navy); font-weight: 600; }

    /* ── Animations ── */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-1 { animation: slideUp 0.40s ease both; }
    .anim-2 { animation: slideUp 0.40s 0.07s ease both; }
    .anim-3 { animation: slideUp 0.40s 0.14s ease both; }
    .anim-4 { animation: slideUp 0.40s 0.21s ease both; }
    .anim-5 { animation: slideUp 0.40s 0.28s ease both; }

    /* ── Desktop ── */
    @media (min-width: 992px) {
        .page-header { padding: 24px 40px 60px; }
        .page-header h1 { font-size: 1.55rem; }
        .page-header p  { font-size: 0.82rem; }
        .main-body {
            padding: 0 40px 48px;
            max-width: 1100px;
            margin: -32px auto 0;
        }
        .dt-card { padding: 22px 20px; }
        #display-area { min-height: 340px; }
        .preview-window { position: sticky; top: 16px; }
    }
</style>

<?= view('layout/navbar') ?>

<!-- ── PAGE HEADER ──────────────────────────────────────────── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <a href="<?= base_url('letters/view/'.$letter['id']) ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to View
    </a>
    <h1>Edit Letter <span>Record</span></h1>
    <p>Update the details of the archived document</p>
</div>

<!-- ── MAIN BODY ────────────────────────────────────────────── -->
<div class="main-body">
    <form action="<?= base_url('letters/edit/'.$letter['id']) ?>" method="POST" id="letterForm">

        <div class="row g-0" style="gap:0;">

            <!-- ══ LEFT COLUMN ══════════════════════════════════ -->
            <div class="col-lg-7 pe-lg-2">

                <!-- Document Details Card -->
                <div class="dt-card anim-2">
                    <div class="dt-card-title">
                        <i class="fa-solid fa-file-lines"></i> Document Details
                    </div>

                    <!-- Title -->
                    <div class="dt-field">
                        <label>Document Title *</label>
                        <div class="inp-wrap">
                            <i class="ico fa-solid fa-heading"></i>
                            <input type="text" name="subject" class="dt-input"
                                   value="<?= htmlspecialchars($letter['subject']) ?>" required>
                        </div>
                    </div>

                    <!-- Receiver Name -->
                    <div class="dt-field">
                        <label>Receiver Name</label>
                        <div class="inp-wrap">
                            <i class="ico fa-regular fa-user"></i>
                            <div class="dt-display-val"><?= htmlspecialchars($letter['sender_receiver']) ?></div>
                        </div>
                        <input type="hidden" name="sender_receiver" value="<?= htmlspecialchars($letter['sender_receiver']) ?>">
                    </div>

                    <!-- Classification -->
                    <div class="dt-field">
                        <label>Classification *</label>
                        <div class="inp-wrap">
                            <i class="ico fa-solid fa-tag"></i>
                            <select name="letter_type" class="dt-select" required>
                                <option value="incoming" <?= $letter['letter_type'] == 'incoming' ? 'selected' : '' ?>>Incoming Letter</option>
                                <option value="outgoing" <?= $letter['letter_type'] == 'outgoing' ? 'selected' : '' ?>>Outgoing Letter</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dates row -->
                    <div class="dt-row">
                        <div class="dt-field">
                            <label>Original Date &amp; Time</label>
                            <div class="inp-wrap">
                                <i class="ico fa-regular fa-calendar"></i>
                                <div class="dt-display-val"><?= date('M d, Y', strtotime($letter['date_time'])) ?></div>
                            </div>
                            <input type="hidden" name="date_time" value="<?= $letter['date_time'] ?>">
                        </div>
                        <div class="dt-field">
                            <label>Modified Date &amp; Time <span class="opt">(opt.)</span></label>
                            <div class="inp-wrap">
                                <i class="ico fa-solid fa-pen-to-square"></i>
                                <input type="datetime-local" name="modified_date" class="dt-input">
                            </div>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="dt-field">
                        <label>Department *</label>
                        <div id="deptTrigger" class="dt-trigger <?= !empty($letter['department']) ? 'selected' : '' ?>" tabindex="0">
                            <i class="fa-solid fa-building" style="font-size:0.72rem;color:var(--txt-hint);flex-shrink:0;"></i>
                            <span id="deptLabel" style="flex:1;margin-left:8px;">
                                <?= !empty($letter['department']) ? htmlspecialchars($letter['department']) : 'Choose…' ?>
                            </span>
                            <i class="fa-solid fa-chevron-right" style="font-size:0.65rem;color:var(--txt-hint);flex-shrink:0;"></i>
                        </div>
                        <input type="hidden" name="department" id="selected_department" value="<?= htmlspecialchars($letter['department'] ?? '') ?>" required>
                    </div>

                    <!-- Service -->
                    <div class="dt-field">
                        <label>Services Acquired <span class="opt">(opt.)</span></label>
                        <div id="serviceTrigger" class="dt-trigger <?= !empty($letter['service_id']) ? 'selected' : '' ?>" tabindex="0">
                            <i class="fa-solid fa-concierge-bell" style="font-size:0.72rem;color:var(--txt-hint);flex-shrink:0;"></i>
                            <span id="serviceLabel" style="flex:1;margin-left:8px;">
                                <?php
                                $selectedServiceName = 'Select service…';
                                if (!empty($letter['service_id']) && isset($services)) {
                                    foreach ($services as $service) {
                                        if ($service['id'] == $letter['service_id']) {
                                            $selectedServiceName = htmlspecialchars($service['name']);
                                            break;
                                        }
                                    }
                                }
                                echo $selectedServiceName;
                                ?>
                            </span>
                            <i class="fa-solid fa-chevron-right" style="font-size:0.65rem;color:var(--txt-hint);flex-shrink:0;"></i>
                        </div>
                        <input type="hidden" name="service_id" id="selected_service" value="<?= $letter['service_id'] ?? '' ?>">
                    </div>

                    <!-- Description -->
                    <div class="dt-field">
                        <label>Brief Description <span class="opt">(opt.)</span></label>
                        <div class="inp-wrap textarea-wrap">
                            <i class="ico fa-solid fa-align-left"></i>
                            <textarea name="purpose" class="dt-textarea" rows="3"><?= htmlspecialchars($letter['purpose']) ?></textarea>
                        </div>
                    </div>

                    <input type="hidden" name="online_edit" id="onlineEditField" value="1">
                </div>

                <!-- Tags Card -->
                <div class="dt-card anim-3">
                    <div class="dt-card-title">
                        <i class="fa-solid fa-tags"></i> Tags / Categories
                    </div>

                    <div class="tags-box">
                        <div id="selected-tags">
                            <?php if (!empty($letter_tags)): ?>
                                <?php foreach ($letter_tags as $tag): ?>
                                    <span class="tag-item" data-id="<?= $tag['id'] ?>" data-name="<?= htmlspecialchars($tag['name']) ?>">
                                        <?= htmlspecialchars($tag['name']) ?>
                                        <span class="remove-tag" onclick="removeTagFromUI(this)">
                                            <i class="fa-solid fa-times"></i>
                                        </span>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="tags-input-row">
                            <input type="text" id="tag-input" placeholder="Type to search or add a tag…" autocomplete="off">
                            <button type="button" id="add-tag-btn" class="btn-tag-add">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="suggested-tags-row mt-2">
                        <?php
                        $defaultTags = ['Administrative','Financial','Legal','Procurement','Personnel','Compliancy','Policy','Project','Public Concern','Inter-Agency'];
                        foreach ($defaultTags as $tag): ?>
                            <span class="suggested-tag" data-tag="<?= htmlspecialchars($tag) ?>"><?= htmlspecialchars($tag) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <input type="hidden" name="tag_ids" id="tag-ids" value="<?= implode(',', array_column($letter_tags ?? [], 'id')) ?>">
                    <p style="font-size:0.62rem;color:var(--txt-hint);margin-top:7px;margin-bottom:0;">Select multiple tags to categorize this document</p>
                </div>

            </div><!-- /col-lg-7 -->

            <!-- ══ RIGHT COLUMN ══════════════════════════════════ -->
            <div class="col-lg-5 ps-lg-2 anim-4">

                <!-- Preview Window -->
                <div class="preview-window">
                    <div class="preview-header">
                        <span><i class="fa-solid fa-eye"></i> Image Preview</span>
                    </div>
                    <div id="display-area">
                        <?php if (!empty($letter['image_path']) && file_exists(FCPATH . 'uploads/' . $letter['image_path'])): ?>
                            <img id="preview-img" src="<?= base_url('uploads/' . $letter['image_path']) ?>" alt="Document Preview">
                        <?php else: ?>
                            <div style="text-align:center;padding:20px;">
                                <i class="fa-solid fa-file-circle-exclamation" style="font-size:2.2rem;color:#ced4da;display:block;margin-bottom:8px;"></i>
                                <h6 style="font-size:0.74rem;font-weight:700;color:var(--txt-sub);margin-bottom:3px;">Image Not Found</h6>
                                <p style="font-size:0.66rem;color:var(--txt-hint);margin:0;">No document image on record.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="preview-notice">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Document images are permanent. To change the photo, please archive a new record.</span>
                    </div>
                </div>

                <!-- Submit button -->
                <button type="submit" id="save-btn" class="btn-submit anim-5">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes to Archive
                </button>

            </div>

        </div><!-- /row -->
    </form>
</div>

<!-- ══ DEPARTMENT MODAL ════════════════════════════════════════ -->
<div class="modal fade" id="deptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-building me-2" style="color:var(--accent);font-size:0.85rem;"></i>Select Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="modal-search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="deptSearchInput" placeholder="Search departments…">
                    <button class="modal-add-btn" type="button" id="toggleAddDept"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div id="addDeptContainer" class="modal-add-row d-none">
                    <input type="text" id="newDeptInput" placeholder="Enter new department name…">
                    <button class="modal-confirm-btn" type="button" id="confirmAddDept">Save</button>
                </div>
                <div class="modal-list" id="deptList">
                    <?php foreach ($departments as $dept): ?>
                        <button type="button" class="modal-list-item" data-value="<?= htmlspecialchars($dept['name']) ?>">
                            <?= htmlspecialchars($dept['name']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══ SERVICE MODAL ══════════════════════════════════════════ -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-concierge-bell me-2" style="color:var(--accent);font-size:0.85rem;"></i>Select Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="modal-search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="serviceSearchInput" placeholder="Search services…">
                    <button class="modal-add-btn" type="button" id="toggleAddService"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div id="addServiceContainer" class="modal-add-row d-none">
                    <input type="text" id="newServiceInput" placeholder="Enter new service name…">
                    <button class="modal-confirm-btn" type="button" id="confirmAddService">Save</button>
                </div>
                <div class="modal-list" id="serviceList">
                    <?php if (isset($services) && !empty($services)): ?>
                        <?php foreach ($services as $service): ?>
                            <button type="button" class="modal-list-item"
                                    data-value="<?= htmlspecialchars($service['name']) ?>"
                                    data-id="<?= $service['id'] ?>">
                                <?= htmlspecialchars($service['name']) ?>
                            </button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/* ── FORM SUBMIT ─────────────────────────────────────────── */
document.getElementById('letterForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('save-btn');
    const isOnline = navigator.onLine;
    btn.disabled = true;
    btn.innerHTML = isOnline
        ? '<span class="spinner-border spinner-border-sm me-2"></span>Syncing Changes…'
        : '<span class="spinner-border spinner-border-sm me-2"></span>Saving Locally…';
});

/* ── DOMContentLoaded ────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function() {

    /* ── ONLINE / OFFLINE STATUS ── */
    const onlineField = document.getElementById('onlineEditField');
    if (onlineField) {
        function updateOnlineStatus() {
            const isOnline = navigator.onLine;
            onlineField.value = isOnline ? '1' : '0';
            const existing = document.querySelector('.offline-banner');
            if (!isOnline) {
                if (!existing) {
                    const banner = document.createElement('div');
                    banner.className = 'alert alert-warning offline-banner';
                    banner.innerHTML = '<i class="fa-solid fa-wifi-slash me-2"></i><b>Offline Mode:</b> Changes will save locally. Connect to internet and resync to update MEGA Cloud Storage.';
                    document.querySelector('.main-body').prepend(banner);
                }
            } else if (existing) {
                existing.remove();
            }
        }
        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus();
    }

    /* ── DEPARTMENT ── */
    const deptModal         = new bootstrap.Modal(document.getElementById('deptModal'));
    const deptTrigger       = document.getElementById('deptTrigger');
    const deptLabel         = document.getElementById('deptLabel');
    const hiddenDept        = document.getElementById('selected_department');
    const deptSearch        = document.getElementById('deptSearchInput');
    const deptList          = document.getElementById('deptList');
    const toggleAddDeptBtn  = document.getElementById('toggleAddDept');
    const addDeptContainer  = document.getElementById('addDeptContainer');
    const newDeptInput      = document.getElementById('newDeptInput');
    const confirmAddDeptBtn = document.getElementById('confirmAddDept');

    deptTrigger.addEventListener('click', () => { deptModal.show(); setTimeout(() => deptSearch.focus(), 400); });

    toggleAddDeptBtn.addEventListener('click', () => {
        addDeptContainer.classList.toggle('d-none');
        if (!addDeptContainer.classList.contains('d-none')) newDeptInput.focus();
    });

    confirmAddDeptBtn.addEventListener('click', () => {
        const newVal = newDeptInput.value.trim();
        if (!newVal) return;
        fetch('<?= base_url("letters/saveDepartment") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ department_name: newVal })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const btn = document.createElement('button');
                btn.type = 'button'; btn.className = 'modal-list-item';
                btn.setAttribute('data-value', newVal); btn.textContent = newVal;
                deptList.prepend(btn);
                selectDepartment(newVal);
                newDeptInput.value = ''; addDeptContainer.classList.add('d-none'); deptModal.hide();
            }
        })
        .catch(console.error);
    });

    deptSearch.addEventListener('input', function() {
        const f = this.value.toLowerCase();
        deptList.querySelectorAll('.modal-list-item').forEach(i => {
            i.style.display = i.textContent.toLowerCase().includes(f) ? 'block' : 'none';
        });
    });

    deptList.addEventListener('click', e => {
        const t = e.target.closest('.modal-list-item');
        if (t) { selectDepartment(t.getAttribute('data-value')); deptModal.hide(); }
    });

    function selectDepartment(val) {
        deptLabel.textContent = val;
        deptTrigger.classList.add('selected');
        hiddenDept.value = val;
        deptSearch.value = '';
        deptTrigger.style.borderColor = '';
        deptList.querySelectorAll('.modal-list-item').forEach(i => i.style.display = 'block');
    }

    /* ── SERVICE ── */
    const serviceModalEl    = document.getElementById('serviceModal');
    const serviceTrigger    = document.getElementById('serviceTrigger');
    const serviceLabel      = document.getElementById('serviceLabel');
    const selectedService   = document.getElementById('selected_service');
    const serviceSearch     = document.getElementById('serviceSearchInput');
    const serviceList       = document.getElementById('serviceList');
    const toggleAddSvcBtn   = document.getElementById('toggleAddService');
    const addSvcContainer   = document.getElementById('addServiceContainer');
    const newSvcInput       = document.getElementById('newServiceInput');
    const confirmAddSvcBtn  = document.getElementById('confirmAddService');

    if (serviceModalEl && serviceTrigger) {
        const serviceModal = new bootstrap.Modal(serviceModalEl);

        serviceTrigger.addEventListener('click', () => { serviceModal.show(); setTimeout(() => serviceSearch.focus(), 400); });

        toggleAddSvcBtn.addEventListener('click', () => {
            addSvcContainer.classList.toggle('d-none');
            if (!addSvcContainer.classList.contains('d-none')) newSvcInput.focus();
        });

        confirmAddSvcBtn.addEventListener('click', () => {
            const newVal = newSvcInput.value.trim();
            if (!newVal) return;
            fetch('<?= base_url("letters/saveService") ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ service_name: newVal })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const btn = document.createElement('button');
                    btn.type = 'button'; btn.className = 'modal-list-item';
                    btn.setAttribute('data-value', data.name); btn.setAttribute('data-id', data.id);
                    btn.textContent = data.name;
                    serviceList.prepend(btn);
                    selectService(data.id, data.name);
                    newSvcInput.value = ''; addSvcContainer.classList.add('d-none'); serviceModal.hide();
                } else { alert('Failed to add service: ' + (data.message || 'Unknown error')); }
            })
            .catch(console.error);
        });

        serviceSearch.addEventListener('input', function() {
            const f = this.value.toLowerCase();
            serviceList.querySelectorAll('.modal-list-item').forEach(i => {
                i.style.display = i.textContent.toLowerCase().includes(f) ? 'block' : 'none';
            });
        });

        serviceList.addEventListener('click', e => {
            const t = e.target.closest('.modal-list-item');
            if (t) { selectService(t.getAttribute('data-id'), t.getAttribute('data-value')); serviceModal.hide(); }
        });

        function selectService(id, name) {
            serviceLabel.textContent = name;
            serviceTrigger.classList.add('selected');
            selectedService.value = id;
            serviceSearch.value = '';
            serviceList.querySelectorAll('.modal-list-item').forEach(i => i.style.display = 'block');
        }
    }

    /* ── TAGS ── */
    const tagInput         = document.getElementById('tag-input');
    const selectedTagsCont = document.getElementById('selected-tags');
    const tagIdsHidden     = document.getElementById('tag-ids');
    const addTagBtn        = document.getElementById('add-tag-btn');
    const suggestedTagEls  = document.querySelectorAll('.suggested-tag');

    if (tagInput && selectedTagsCont && tagIdsHidden) {

        let selectedTags = [];

        // Load existing tags from DOM
        document.querySelectorAll('#selected-tags .tag-item').forEach(item => {
            const id   = parseInt(item.dataset.id);
            const name = item.dataset.name;
            if (id && name) selectedTags.push({ id, name });
        });

        function updateTagIds() {
            tagIdsHidden.value = selectedTags.map(t => t.id).join(',');
        }

        function renderSelectedTags() {
            selectedTagsCont.innerHTML = '';
            selectedTags.forEach(tag => {
                const el = document.createElement('span');
                el.className = 'tag-item';
                el.dataset.id   = tag.id;
                el.dataset.name = tag.name;
                el.innerHTML = `${tag.name}<span class="remove-tag ms-1" onclick="removeTagFromUI(this)"><i class="fa-solid fa-times"></i></span>`;
                selectedTagsCont.appendChild(el);
            });
            updateTagIds();
        }

        window.removeTagFromUI = function(element) {
            const tagItem = element.closest('.tag-item');
            if (tagItem) {
                selectedTags = selectedTags.filter(t => t.id !== parseInt(tagItem.dataset.id));
                renderSelectedTags();
            }
        };

        function addTag(id, name) {
            if (selectedTags.some(t => t.id === parseInt(id))) return false;
            selectedTags.push({ id: parseInt(id), name });
            renderSelectedTags();
            return true;
        }

        function searchOrCreateTag(query) {
            fetch(`<?= base_url('letters/searchTags') ?>?q=${encodeURIComponent(query)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && data.tags.length > 0) showTagSuggestions(data.tags, query);
                else showCreateNewTag(query);
            })
            .catch(console.error);
        }

        function showTagSuggestions(tags, query) {
            removeSuggestionsDropdown();
            const dd = document.createElement('div');
            dd.className = 'tag-suggestions-dropdown';
            tags.forEach(tag => {
                const item = document.createElement('div');
                item.className = 'tag-suggestion-item';
                item.textContent = tag.name;
                item.addEventListener('click', () => {
                    addTag(tag.id, tag.name);
                    tagInput.value = ''; removeSuggestionsDropdown();
                });
                dd.appendChild(item);
            });
            if (!tags.some(t => t.name.toLowerCase() === query.toLowerCase())) {
                const newItem = document.createElement('div');
                newItem.className = 'tag-suggestion-item add-new';
                newItem.innerHTML = `<i class="fa-solid fa-plus-circle me-1"></i> Create "${query}" as new tag`;
                newItem.addEventListener('click', () => createNewTag(query));
                dd.appendChild(newItem);
            }
            tagInput.closest('.tags-box').appendChild(dd);
        }

        function showCreateNewTag(query) {
            removeSuggestionsDropdown();
            const dd = document.createElement('div');
            dd.className = 'tag-suggestions-dropdown';
            const newItem = document.createElement('div');
            newItem.className = 'tag-suggestion-item add-new';
            newItem.innerHTML = `<i class="fa-solid fa-plus-circle me-1"></i> Create "${query}" as new tag`;
            newItem.addEventListener('click', () => createNewTag(query));
            dd.appendChild(newItem);
            tagInput.closest('.tags-box').appendChild(dd);
        }

        function createNewTag(name) {
            fetch('<?= base_url('letters/createTag') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ name })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) { addTag(data.tag.id, data.tag.name); tagInput.value = ''; removeSuggestionsDropdown(); }
                else alert('Failed to create tag: ' + (data.message || 'Unknown error'));
            })
            .catch(console.error);
        }

        function removeSuggestionsDropdown() {
            document.querySelector('.tag-suggestions-dropdown')?.remove();
        }

        let typingTimer;
        tagInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            const q = this.value.trim();
            if (q.length >= 2) typingTimer = setTimeout(() => searchOrCreateTag(q), 300);
            else removeSuggestionsDropdown();
        });

        tagInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const q = this.value.trim();
                if (q && !document.querySelector('.tag-suggestions-dropdown')) createNewTag(q);
            }
        });

        tagInput.addEventListener('blur', () => setTimeout(removeSuggestionsDropdown, 200));

        if (addTagBtn) {
            addTagBtn.addEventListener('click', () => {
                const q = tagInput.value.trim(); if (q) createNewTag(q);
            });
        }

        suggestedTagEls.forEach(tag => {
            tag.addEventListener('click', function() {
                const tagName = this.dataset.tag;
                fetch(`<?= base_url('letters/searchTags') ?>?q=${encodeURIComponent(tagName)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.tags.length > 0) addTag(data.tags[0].id, data.tags[0].name);
                    else createNewTag(tagName);
                });
            });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('#tag-input') && !e.target.closest('.tag-suggestions-dropdown')) removeSuggestionsDropdown();
        });

        renderSelectedTags();
    }
});
</script>

<?= view('layout/footer') ?>