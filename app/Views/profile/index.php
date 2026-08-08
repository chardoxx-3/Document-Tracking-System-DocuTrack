<?= view('layout/header') ?>
<?= view('layout/navbar') ?>

<style>
    /* ── DocuTrack Design System (matches create/view/login/register) ── */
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

    /* ── Main body area ── */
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
        margin-bottom: 12px;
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

    /* ── Avatar card ── */
    .avatar-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }
    .avatar-ring {
        width: 100px; height: 100px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, var(--accent), var(--navy-light));
        margin-bottom: 12px;
        box-shadow: 0 6px 20px rgba(59,127,255,0.25);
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
    .avatar-placeholder i { font-size: 2rem; color: var(--txt-hint); }
    .avatar-name {
        font-family: 'Sora', sans-serif;
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--txt-main);
        margin-bottom: 2px;
    }
    .avatar-position {
        font-size: 0.72rem;
        color: var(--txt-sub);
    }

    /* ── Account status items ── */
    .status-item {
        margin-bottom: 12px;
    }
    .status-item:last-child { margin-bottom: 0; }
    .status-label {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--txt-hint);
        margin-bottom: 4px;
    }
    .status-value {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--txt-main);
        word-break: break-all;
    }
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(59,127,255,0.10);
        border: 1px solid rgba(59,127,255,0.22);
        color: var(--navy-light);
    }

    /* ── Form fields — match create.php ── */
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
    .dt-input {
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
    .dt-input::placeholder { color: var(--txt-hint); }
    .dt-input:focus {
        outline: none;
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 0 0 3px var(--accent-glow);
    }
    .dt-input.no-icon { padding-left: 12px; }

    /* Password toggle icon (right side) */
    .ico-right {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        font-size: 0.78rem;
        color: var(--txt-hint);
        cursor: pointer;
        padding: 4px;
        transition: var(--transition);
        z-index: 2;
    }
    .ico-right:hover { color: var(--accent); }

    /* Two-column grid for name row */
    .dt-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .dt-row-3 {
        display: grid;
        grid-template-columns: 1fr 60px 1fr;
        gap: 10px;
    }
    .dt-row .dt-field,
    .dt-row-3 .dt-field { margin-bottom: 0; }

    /* ── Password criteria — match register.php ── */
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

    .pwd-match {
        font-size: 0.70rem;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
        color: var(--txt-hint);
        transition: color 0.2s ease;
    }
    .pwd-match.valid   { color: #10b981; }
    .pwd-match.invalid { color: #ef4444; }

    /* ── File input ── */
    .dt-file-input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px dashed var(--border);
        border-radius: var(--radius-inp);
        font-size: 0.76rem;
        font-family: 'DM Sans', sans-serif;
        color: var(--txt-sub);
        background: var(--surface);
        cursor: pointer;
        transition: var(--transition);
    }
    .dt-file-input:hover { border-color: var(--accent); background: #fff; }

    /* ── Divider ── */
    .dt-divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 16px 0;
    }

    /* ── Submit / Cancel buttons ── */
    .btn-submit {
        padding: 11px 24px;
        background: linear-gradient(135deg, var(--navy-light), var(--navy));
        color: #fff;
        border: none;
        border-radius: var(--radius-inp);
        font-family: 'Sora', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 5px 16px rgba(11,31,74,0.26);
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(11,31,74,0.32); }
    .btn-submit:active { transform: none; }

    .btn-cancel {
        padding: 11px 22px;
        background: var(--surface);
        color: var(--txt-sub);
        border: 1.5px solid var(--border);
        border-radius: var(--radius-inp);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .btn-cancel:hover { border-color: var(--txt-sub); color: var(--txt-main); background: #fff; }

    /* ── Alert ── */
    .dt-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #fff2f2;
        border: 1px solid #fcc;
        border-radius: var(--radius-inp);
        padding: 12px 14px;
        font-size: 0.76rem;
        font-weight: 500;
        color: #b91c1c;
        margin-bottom: 12px;
    }
    .dt-alert i { flex-shrink: 0; margin-top: 1px; }
    .dt-alert ul { margin: 0; padding-left: 14px; }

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
    .modal-header h5, .modal-header h6 {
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
        padding: 10px 12px;
        font-size: 0.76rem;
        color: #92400e;
        margin-bottom: 12px;
    }
    .modal-check-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        background: var(--surface);
        border-radius: 10px;
        border: 1.5px solid var(--border);
        margin-top: 10px;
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
        opacity: 0.45;
        pointer-events: none;
        cursor: not-allowed;
        transform: none;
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
    }
</style>

<!-- ── PAGE HEADER ── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <a href="<?= base_url('dashboard') ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
    </a>
    <h1>My <span>Profile</span></h1>
    <p>Manage your personal information and account settings</p>
</div>

<!-- ── MAIN BODY ── -->
<div class="main-body">

    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="dt-alert anim-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-0" style="gap:0;">

            <!-- ══ LEFT COLUMN ══ -->
            <div class="col-lg-4 pe-lg-2">

                <!-- Avatar Card -->
                <div class="dt-card anim-2">
                    <div class="avatar-wrap">
                        <div class="avatar-ring">
                            <?php if (!empty($user['image'])): ?>
                                <img src="<?= base_url($user['image']) ?>" alt="Profile">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="avatar-name"><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></div>
                        <div class="avatar-position"><?= esc($user['position']) ?></div>
                    </div>

                    <!-- Update photo -->
                    <div class="dt-field">
                        <label>Update Profile Picture <span class="opt">(opt.)</span></label>
                        <input type="file" class="dt-file-input" id="image" name="image" accept="image/*">
                    </div>
                </div>

                <!-- Account Status Card -->
                <div class="dt-card anim-3">
                    <div class="dt-card-title">
                        <i class="fa-solid fa-shield-halved"></i> Account Status
                    </div>
                    <div class="status-item">
                        <div class="status-label">Email Address</div>
                        <div class="status-value"><?= esc($user['email']) ?></div>
                    </div>
                    <hr class="dt-divider">
                    <div class="status-item">
                        <div class="status-label">System Role</div>
                        <span class="role-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            <?= strtoupper(esc($user['role'])) ?>
                        </span>
                    </div>
                </div>

            </div><!-- /col-lg-4 -->

            <!-- ══ RIGHT COLUMN ══ -->
            <div class="col-lg-8 ps-lg-2">

                <!-- General Information Card -->
                <div class="dt-card anim-3">
                    <div class="dt-card-title">
                        <i class="fa-solid fa-user"></i> General Information
                    </div>

                    <!-- First / MI / Last -->
                    <div class="dt-row-3" style="margin-bottom:12px;">
                        <div class="dt-field">
                            <label>First Name *</label>
                            <div class="inp-wrap">
                                <i class="ico fa-regular fa-user"></i>
                                <input type="text" class="dt-input" id="first_name" name="first_name"
                                    value="<?= old('first_name', $user['first_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="dt-field">
                            <label>M.I. <span class="opt">(opt.)</span></label>
                            <input type="text" class="dt-input no-icon" id="middle_initial" name="middle_initial"
                                value="<?= old('middle_initial', $user['middle_initial'] ?? '') ?>" maxlength="1"
                                placeholder="D.">
                        </div>
                        <div class="dt-field">
                            <label>Last Name *</label>
                            <div class="inp-wrap">
                                <i class="ico fa-regular fa-user"></i>
                                <input type="text" class="dt-input" id="last_name" name="last_name"
                                    value="<?= old('last_name', $user['last_name'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="dt-field">
                        <label>Job Position *</label>
                        <div class="inp-wrap">
                            <i class="ico fa-solid fa-briefcase"></i>
                            <input type="text" class="dt-input" id="position" name="position"
                                value="<?= old('position', $user['position'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="dt-field" style="margin-bottom:0;">
                        <label>Contact Number <span class="opt">(opt.)</span></label>
                        <div class="inp-wrap">
                            <i class="ico fa-solid fa-phone"></i>
                            <input type="tel" class="dt-input" id="contact_number" name="contact_number"
                                value="<?= old('contact_number', $user['contact_number'] ?? '') ?>"
                                placeholder="09xxxxxxxxx">
                        </div>
                    </div>
                </div>

                <!-- Password Management Card -->
                <div class="dt-card anim-4">
                    <div class="dt-card-title">
                        <i class="fa-solid fa-lock"></i> Password Management
                    </div>

                    <!-- Current password -->
                    <div class="dt-field">
                        <label>Current Password</label>
                        <div class="inp-wrap">
                            <i class="ico fa-solid fa-lock"></i>
                            <input type="password" class="dt-input" id="old_password" name="old_password"
                                placeholder="Enter current password to authorise changes">
                        </div>
                    </div>

                        <!-- New password -->
                        <div class="dt-field">
                            <label>New Password</label>
                            <div class="inp-wrap">
                                <i class="ico fa-solid fa-key"></i>
                                <input type="password" class="dt-input" id="new_password" name="new_password"
                                    placeholder="Min. 8 chars" style="padding-right:36px;">
                                <i class="fa-regular fa-eye-slash ico-right" id="toggleNewPwdIcon"
                                    onclick="toggleNewPassword()"></i>
                            </div>
                            <!-- Password criteria — original logic preserved -->
                            <div class="pwd-criteria" id="passwordCriteria">
                                <div class="pwd-criteria-grid">
                                    <div class="criteria-item" id="length"><i class="fa-solid fa-circle"></i> 8+ characters</div>
                                    <div class="criteria-item" id="uppercase"><i class="fa-solid fa-circle"></i> Uppercase</div>
                                    <div class="criteria-item" id="lowercase"><i class="fa-solid fa-circle"></i> Lowercase</div>
                                    <div class="criteria-item" id="number"><i class="fa-solid fa-circle"></i> Number</div>
                                    <div class="criteria-item" id="special"><i class="fa-solid fa-circle"></i> Special char</div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm password -->
                        <div class="dt-field" style="margin-bottom:0;">
                            <label>Confirm New Password</label>
                            <div class="inp-wrap">
                                <i class="ico fa-solid fa-key"></i>
                                <input type="password" class="dt-input" id="confirm_password" name="confirm_password"
                                    placeholder="Re-enter new password" style="padding-right:36px;">
                                <i class="fa-regular fa-eye-slash ico-right" id="toggleConfirmPwdIcon"
                                    onclick="toggleConfirmPassword()"></i>
                            </div>
                            <div class="pwd-match" id="passwordMatch">
                                <i class="fa-solid fa-circle-minus"></i> Passwords must match
                            </div>
                        </div>
                </div>

                <!-- Action Buttons -->
                <div class="anim-5" style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Update Profile
                    </button>
                    <a href="<?= base_url('dashboard') ?>" class="btn-cancel">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </a>
                </div>

            </div><!-- /col-lg-8 -->

        </div><!-- /row -->
    </form>
</div><!-- /.main-body -->


<!-- ══ PROMOTION MODALS (admin only — all functionality preserved) ════ -->
<?php if (session()->get('role') === 'admin'): ?>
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
                            You are granting <strong><?= esc($aUser['name']) ?></strong> full system access. This allows the user to manage all documents and users.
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
                           onclick="return confirm('Final confirmation: Promote <?= esc($aUser['name']) ?>?')">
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
<?php endif; ?>


<!-- ══ SCRIPTS — ALL ORIGINAL LOGIC PRESERVED ════════════════════════ -->
<script>
    function toggleNewPassword() {
        const input = document.getElementById('new_password');
        const icon  = document.getElementById('toggleNewPwdIcon');
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye-slash', !hidden);
        icon.classList.toggle('fa-eye', hidden);
    }

    function toggleConfirmPassword() {
        const input = document.getElementById('confirm_password');
        const icon  = document.getElementById('toggleConfirmPwdIcon');
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye-slash', !hidden);
        icon.classList.toggle('fa-eye', hidden);
    }

    const newPasswordInput     = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    const criteriaMap = {
        length:    { el: document.getElementById('length'),    test: p => p.length >= 8,                                               label: '8+ characters'  },
        uppercase: { el: document.getElementById('uppercase'), test: p => /[A-Z]/.test(p),                                             label: 'Uppercase'      },
        lowercase: { el: document.getElementById('lowercase'), test: p => /[a-z]/.test(p),                                             label: 'Lowercase'      },
        number:    { el: document.getElementById('number'),    test: p => /\d/.test(p),                                                label: 'Number'         },
        special:   { el: document.getElementById('special'),   test: p => /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(p),            label: 'Special char'   },
    };

    const matchEl = document.getElementById('passwordMatch');

    function validatePassword(password) {
        let allValid = true;
        for (const [key, cfg] of Object.entries(criteriaMap)) {
            const ok   = cfg.test(password);
            const icon = cfg.el.querySelector('i');
            cfg.el.classList.toggle('valid',   ok);
            cfg.el.classList.toggle('invalid', !ok && password.length > 0);
            icon.className = ok
                ? 'fa-solid fa-circle-check'
                : (password.length > 0 ? 'fa-solid fa-circle-xmark' : 'fa-solid fa-circle');
            if (!ok) allValid = false;
        }
        return allValid;
    }

    function checkPasswordMatch() {
        const pw  = newPasswordInput.value;
        const cpw = confirmPasswordInput.value;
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

    newPasswordInput.addEventListener('input', function() {
        validatePassword(this.value);
        checkPasswordMatch();
    });
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);

    // Form submission validation — original logic
    document.querySelector('form').addEventListener('submit', function(e) {
        const oldPassword     = document.getElementById('old_password').value;
        const newPassword     = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (oldPassword || newPassword || confirmPassword) {
            if (!oldPassword || !newPassword || !confirmPassword) {
                e.preventDefault();
                alert('To change password, please fill all three password fields.');
                return false;
            }
            if (!validatePassword(newPassword) || !checkPasswordMatch()) {
                e.preventDefault();
                alert('Please ensure your new password meets all criteria.');
                return false;
            }
        }
    });
</script>

<?= view('layout/footer') ?>