<?= view('layout/header') ?>

<style>
    /* ── DocuTrack Design System ── */
    :root {
        --navy:        #0b1f4a;
        --navy-mid:    #102860;
        --navy-light:  #1a3a7c;
        --accent:      #3b7fff;
        --accent-glow: rgba(59,127,255,0.22);
        --white:       #ffffff;
        --surface:     #f4f7ff;
        --border:      #dce5f5;
        --txt-main:    #0d1f3c;
        --txt-sub:     #5b6f94;
        --txt-hint:    #9badc8;
        --radius-card: 22px;
        --radius-sm:   12px;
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

    /* ── Filter pills inside header ── */
    .header-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }
    .filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.16);
        backdrop-filter: blur(6px);
    }
    .filter-pill i { font-size: 0.65rem; color: rgba(255,255,255,0.55); }
    .filter-pill select {
        background: transparent;
        border: none;
        color: rgba(255,255,255,0.88);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
        -webkit-appearance: none;
        appearance: none;
        outline: none;
        min-width: 110px;
    }
    .filter-pill select option { color: var(--txt-main); background: #fff; }

    /* ── Main body ── */
    .main-body {
        position: relative;
        margin-top: -32px;
        padding: 0 1px 48px;
        z-index: 10;
    }

    /* ── Analytics card shell ── */
    .dt-card {
        background: var(--white);
        border-radius: var(--radius-card);
        border: none;
        box-shadow: 0 20px 60px rgba(10,20,60,0.12), 0 2px 8px rgba(0,0,0,0.04);
        overflow: hidden;
        height: 100%;
    }
    .dt-card-head {
        padding: 14px 18px 12px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .dt-card-head-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--txt-main);
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
    }
    .dt-card-head-title .icon-badge {
        width: 24px; height: 24px;
        border-radius: 7px;
        background: rgba(59,127,255,0.09);
        color: var(--accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        flex-shrink: 0;
    }
    .dt-card-body { padding: 16px 18px; }

    /* ── Summary stat cards ── */
    .stat-card {
        background: var(--white);
        border-radius: var(--radius-card);
        box-shadow: 0 20px 60px rgba(10,20,60,0.10), 0 2px 8px rgba(0,0,0,0.04);
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: var(--transition);
        height: 100%;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 24px 70px rgba(10,20,60,0.14); }
    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .stat-icon-blue   { background: rgba(59,127,255,0.10); color: var(--accent); }
    .stat-icon-green  { background: rgba(16,185,129,0.10); color: #10b981; }
    .stat-icon-amber  { background: rgba(245,158,11,0.10); color: #f59e0b; }
    .stat-number {
        font-family: 'Sora', sans-serif;
        font-size: 1.7rem;
        font-weight: 800;
        color: var(--navy-light);
        line-height: 1;
        margin-bottom: 2px;
    }
    .stat-label {
        font-size: 0.66rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: var(--txt-hint);
    }

    /* ── Chart containers ── */
    .chart-container { position: relative; width: 100%; }
    .chart-h300 { height: 300px; }
    .chart-h220 { height: 220px; }
    .chart-h250 { height: 250px; }
    @media (max-width: 768px) {
        .chart-h300 { height: 220px; }
        .chart-h220 { height: 180px; }
        .chart-h250 { height: 200px; }
    }

    /* ── Incoming/Outgoing mini boxes ── */
    .type-stat-box {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ts-icon {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.70rem;
        flex-shrink: 0;
    }
    .ts-blue  { background: rgba(59,127,255,0.10); color: var(--accent); }
    .ts-amber { background: rgba(245,158,11,0.10); color: #f59e0b; }
    .ts-num {
        font-family: 'Sora', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--txt-main);
        line-height: 1;
    }
    .ts-label { font-size: 0.62rem; color: var(--txt-hint); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .pct-tag { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 0.62rem; font-weight: 700; margin-top: 3px; }
    .pct-blue  { background: rgba(59,127,255,0.10); color: var(--accent); }
    .pct-amber { background: rgba(245,158,11,0.10); color: #d97706; }

    /* ── Services top list ── */
    .service-rank-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px solid var(--border);
        gap: 8px;
    }
    .service-rank-row:last-child { border-bottom: none; }
    .rank-num {
        width: 20px; height: 20px;
        border-radius: 6px;
        background: var(--surface);
        border: 1px solid var(--border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.60rem;
        font-weight: 700;
        color: var(--txt-sub);
        flex-shrink: 0;
    }
    .rank-1 { background: rgba(245,158,11,0.12); color: #d97706; border-color: rgba(245,158,11,0.25); }
    .rank-2 { background: rgba(148,163,184,0.15); color: #64748b; border-color: rgba(148,163,184,0.30); }
    .rank-3 { background: rgba(180,128,74,0.12);  color: #92400e; border-color: rgba(180,128,74,0.25); }
    .service-name { font-size: 0.74rem; font-weight: 600; color: var(--txt-main); flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .service-count { font-family: 'Sora', sans-serif; font-size: 0.80rem; font-weight: 700; color: var(--navy-light); flex-shrink: 0; }

    /* ── View all btn ── */
    .btn-view-all {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        border: 1.5px solid rgba(59,127,255,0.25);
        background: rgba(59,127,255,0.06);
        color: var(--accent);
        font-size: 0.68rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        white-space: nowrap;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-view-all:hover { background: var(--accent); border-color: var(--accent); color: #fff; }

    /* ── Matrix scrollable container ── */
    .matrix-scroll { max-height: 360px; overflow-y: auto; }
    .matrix-scroll::-webkit-scrollbar { width: 5px; }
    .matrix-scroll::-webkit-scrollbar-track { background: var(--surface); border-radius: 4px; }
    .matrix-scroll::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

    /* ── Data tables ── */
    .dt-table { width: 100%; border-collapse: collapse; }
    .dt-table thead th {
        font-size: 0.60rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--txt-hint);
        padding: 8px 12px 10px;
        border-bottom: 1.5px solid var(--border);
        white-space: nowrap;
        background: var(--white);
        position: sticky;
        top: 0;
        z-index: 2;
        text-align: center;
    }
    .dt-table thead th:first-child { text-align: left; }
    .dt-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
    .dt-table tbody tr:last-child { border-bottom: none; }
    .dt-table tbody tr:hover { background: var(--surface); }
    .dt-table tbody td { padding: 9px 12px; vertical-align: middle; font-size: 0.76rem; text-align: center; }
    .dt-table tbody td:first-child { text-align: left; }

    .service-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(59,127,255,0.08);
        color: var(--accent);
        border: 1px solid rgba(59,127,255,0.18);
        font-size: 0.65rem;
        font-weight: 700;
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .count-num { font-family: 'Sora', sans-serif; font-size: 0.78rem; font-weight: 700; color: var(--navy-light); }
    .in-badge  { background: rgba(59,127,255,0.10); color: var(--accent); border: 1px solid rgba(59,127,255,0.20); padding: 2px 8px; border-radius: 6px; font-size: 0.66rem; font-weight: 700; display: inline-block; }
    .out-badge { background: rgba(245,158,11,0.10); color: #d97706; border: 1px solid rgba(245,158,11,0.22); padding: 2px 8px; border-radius: 6px; font-size: 0.66rem; font-weight: 700; display: inline-block; }
    .tot-badge { background: rgba(16,185,129,0.10); color: #059669; border: 1px solid rgba(16,185,129,0.22); padding: 2px 10px; border-radius: 6px; font-size: 0.66rem; font-weight: 700; display: inline-block; }

    /* ── Modal ── */
    .modal-content {
        border-radius: 26px !important;
        border: none !important;
        box-shadow: 0 20px 60px rgba(11,31,74,0.18) !important;
        overflow: hidden;
    }
    .modal-header {
        background: linear-gradient(135deg, var(--navy-mid), var(--navy)) !important;
        padding: 16px 20px !important;
        border-bottom: none !important;
    }
    .modal-header .modal-title {
        font-family: 'Sora', sans-serif;
        font-size: 0.90rem;
        font-weight: 700;
        color: #fff;
    }
    .modal-body  { padding: 20px !important; }
    .modal-footer { padding: 12px 20px !important; border-top: 1px solid var(--border) !important; }
    .btn-modal-close {
        padding: 7px 18px;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--txt-sub);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-modal-close:hover { border-color: var(--txt-sub); color: var(--txt-main); }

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
        .main-body {
            padding: 0 40px 56px;
            max-width: 1200px;
            margin: -32px auto 0;
        }
        .dt-card-head { padding: 16px 20px 14px; }
        .dt-card-body { padding: 18px 20px; }
    }
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ── PAGE HEADER ── -->
<div class="page-header anim-1">
    <div class="header-dot-ring"></div>
    <h1>Analytics <span>Dashboard</span></h1>
    <p>Comprehensive insights and statistics</p>

    <div class="header-filters">
        <div class="filter-pill">
            <i class="fa-solid fa-calendar-days"></i>
            <select id="dateRange">
                <option value="7">Last 7 Days</option>
                <option value="30" selected>Last 30 Days</option>
                <option value="90">Last 90 Days</option>
                <option value="365">Last Year</option>
            </select>
        </div>
        <div class="filter-pill">
            <i class="fa-solid fa-building"></i>
            <select id="departmentFilter">
                <option value="all">All Departments</option>
                <?php foreach ($departmentStats['details'] as $dept): ?>
                    <option value="<?= htmlspecialchars($dept['department_name']) ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-pill">
            <i class="fa-solid fa-cogs"></i>
            <select id="serviceFilter">
                <option value="all">All Services</option>
                <?php foreach ($serviceStats['details'] as $service): ?>
                    <option value="<?= htmlspecialchars($service['service_name']) ?>"><?= htmlspecialchars($service['service_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<!-- ── MAIN BODY ── -->
<div class="main-body">

    <!-- ══ SUMMARY STAT CARDS ══ -->
    <div class="row g-3 mb-3 anim-2">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <div class="stat-number"><?= $classificationStats['total'] ?></div>
                    <div class="stat-label">Total Documents</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green"><i class="fa-solid fa-building"></i></div>
                <div>
                    <div class="stat-number"><?= count($departmentStats['details']) ?></div>
                    <div class="stat-label">Active Departments</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber"><i class="fa-solid fa-cogs"></i></div>
                <div>
                    <div class="stat-number"><?= count($serviceStats['details']) ?></div>
                    <div class="stat-label">Active Services</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ ROW 1: Department Bar + Letter Type Pie ══ -->
    <div class="row g-3 mb-3 anim-3">
        <div class="col-lg-8">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-chart-bar"></i></span>
                        Letters per Department
                    </h6>
                    <span style="font-size:0.66rem;font-weight:700;color:var(--txt-hint);background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:3px 10px;">
                        Top <?= min(10, count($departmentStats['chartData']['labels'])) ?> Depts
                    </span>
                </div>
                <div class="dt-card-body">
                    <div class="chart-container chart-h300"><canvas id="departmentChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-chart-pie"></i></span>
                        Letter Type Breakdown
                    </h6>
                </div>
                <div class="dt-card-body">
                    <div class="chart-container chart-h220"><canvas id="classificationPieChart"></canvas></div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="type-stat-box">
                                <div class="ts-icon ts-blue"><i class="fa-solid fa-inbox"></i></div>
                                <div>
                                    <div class="ts-num"><?= $classificationStats['incoming'] ?></div>
                                    <div class="ts-label">Incoming</div>
                                    <div class="pct-tag pct-blue"><?= $classificationStats['incoming_percent'] ?>%</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="type-stat-box">
                                <div class="ts-icon ts-amber"><i class="fa-solid fa-paper-plane"></i></div>
                                <div>
                                    <div class="ts-num"><?= $classificationStats['outgoing'] ?></div>
                                    <div class="ts-label">Outgoing</div>
                                    <div class="pct-tag pct-amber"><?= $classificationStats['outgoing_percent'] ?>%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ ROW 2: Trends Line + Services Pie ══ -->
    <div class="row g-3 mb-3 anim-4">
        <div class="col-lg-8">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-chart-line"></i></span>
                        Department Trends (Last 12 Months)
                    </h6>
                </div>
                <div class="dt-card-body">
                    <div class="chart-container chart-h300"><canvas id="trendsChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-chart-pie"></i></span>
                        Most Acquired Services
                    </h6>
                    <button type="button" class="btn-view-all" data-bs-toggle="modal" data-bs-target="#servicesModal">
                        <i class="fa-solid fa-eye"></i> View All
                    </button>
                </div>
                <div class="dt-card-body">
                    <div class="chart-container chart-h250"><canvas id="servicesPieChart"></canvas></div>
                    <div style="margin-top:14px;">
                        <?php foreach (array_slice($serviceStats['details'], 0, 3) as $index => $service): ?>
                        <div class="service-rank-row">
                            <span class="rank-num rank-<?= $index + 1 ?>"><?= $index + 1 ?></span>
                            <span class="service-name"><?= htmlspecialchars($service['service_name']) ?></span>
                            <span class="service-count"><?= $service['total_requests'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ ROW 3: Matrix + Classification by Dept ══ -->
    <div class="row g-3 anim-5">
        <div class="col-lg-7">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-table"></i></span>
                        Services per Department Matrix
                    </h6>
                </div>
                <div class="matrix-scroll">
                    <table class="dt-table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Department</th>
                                <th>Requests</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $displayCount = 0;
                            foreach ($serviceDepartmentMatrix as $service => $departments):
                                foreach ($departments as $dept => $count):
                                    if ($displayCount >= 20) break 2;
                                    $displayCount++;
                            ?>
                            <tr>
                                <td><span class="service-pill"><?= htmlspecialchars($service) ?></span></td>
                                <td style="font-size:0.74rem;color:var(--txt-sub);text-align:left;"><?= htmlspecialchars($dept) ?></td>
                                <td><span class="count-num"><?= $count ?></span></td>
                            </tr>
                            <?php endforeach; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="dt-card">
                <div class="dt-card-head">
                    <h6 class="dt-card-head-title">
                        <span class="icon-badge"><i class="fa-solid fa-building"></i></span>
                        Classification by Department
                    </h6>
                </div>
                <div class="matrix-scroll">
                    <table class="dt-table">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Incoming</th>
                                <th>Outgoing</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($classificationStats['by_department'], 0, 10) as $dept): ?>
                            <tr>
                                <td style="font-size:0.74rem;font-weight:600;color:var(--txt-main);text-align:left;"><?= htmlspecialchars($dept['department_name']) ?></td>
                                <td><span class="in-badge"><?= $dept['incoming_count'] ?></span></td>
                                <td><span class="out-badge"><?= $dept['outgoing_count'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div><!-- /.main-body -->


<!-- ══ SERVICES MODAL — all functionality preserved ═══════════════════ -->
<div class="modal fade" id="servicesModal" tabindex="-1" aria-labelledby="servicesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="servicesModalLabel">
                    <i class="fa-solid fa-cogs me-2" style="opacity:0.7;"></i>All Services by Request Count
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="dt-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Name</th>
                                <th>Total</th>
                                <th>Incoming</th>
                                <th>Outgoing</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rank = 1; foreach ($serviceStats['details'] as $service): ?>
                            <tr>
                                <td><span class="rank-num <?= $rank <= 3 ? 'rank-'.$rank : '' ?>"><?= $rank ?></span></td>
                                <td style="font-size:0.76rem;font-weight:700;color:var(--txt-main);text-align:left;"><?= htmlspecialchars($service['service_name']) ?></td>
                                <td><span class="tot-badge"><?= $service['total_requests'] ?></span></td>
                                <td><span class="in-badge"><?= $service['incoming_count'] ?></span></td>
                                <td><span class="out-badge"><?= $service['outgoing_count'] ?></span></td>
                            </tr>
                            <?php $rank++; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="justify-content:space-between;">
                <span style="font-size:0.72rem;color:var(--txt-hint);">
                    Total Services: <strong style="color:var(--txt-main);"><?= count($serviceStats['details']) ?></strong>
                </span>
                <button type="button" class="btn-modal-close" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.font.size   = 11;
    Chart.defaults.color       = '#9badc8';

    // 1. Department Horizontal Bar Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_slice($departmentStats['chartData']['labels'], 0, 10)) ?>,
            datasets: [
                {
                    label: 'Incoming',
                    data: <?= json_encode(array_slice($departmentStats['chartData']['incoming'], 0, 10)) ?>,
                    backgroundColor: <?= json_encode(array_map(function($v){ return $v > 0 ? '#3b7fff' : '#93c5fd'; }, array_slice($departmentStats['chartData']['incoming'], 0, 10))) ?>,
                    borderRadius: 4, barPercentage: 0.9, categoryPercentage: 0.9,
                },
                {
                    label: 'Outgoing',
                    data: <?= json_encode(array_slice($departmentStats['chartData']['outgoing'], 0, 10)) ?>,
                    backgroundColor: <?= json_encode(array_map(function($v){ return $v > 0 ? '#f59e0b' : '#fde68a'; }, array_slice($departmentStats['chartData']['outgoing'], 0, 10))) ?>,
                    borderRadius: 4, barPercentage: 0.9, categoryPercentage: 0.9,
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false, indexAxis: 'y',
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 7, padding: 14 } },
                tooltip: { callbacks: { label: ctx => (ctx.dataset.label||'') + ': ' + (ctx.raw === 0 ? '0 (No requests)' : ctx.raw) } }
            },
            scales: {
                x: { beginAtZero: true, grid: { color: '#e8eef8' }, ticks: { callback: v => Math.floor(v)===v?v:null, stepSize: 1 } },
                y: { grid: { display: false } }
            },
            datasets: { bar: { barThickness: 12, maxBarThickness: 15, minBarLength: 2 } }
        }
    });

    // 2. Classification Doughnut
    const pieCtx = document.getElementById('classificationPieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Incoming', 'Outgoing'],
            datasets: [{ data: [<?= $classificationStats['incoming'] ?>, <?= $classificationStats['outgoing'] ?>], backgroundColor: ['#3b7fff','#f59e0b'], borderWidth: 0, hoverOffset: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
    });

    // 3. Trends Line Chart
    const trendsCtx = document.getElementById('trendsChart').getContext('2d');
    new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($trendsData['months']) ?>,
            datasets: [
                { label: 'Total',    data: <?= json_encode($trendsData['total']) ?>,    borderColor: '#0b1f4a', backgroundColor: 'rgba(11,31,74,0.05)', tension: 0.4, fill: true, pointBackgroundColor: '#0b1f4a', pointRadius: 3 },
                { label: 'Incoming', data: <?= json_encode($trendsData['incoming']) ?>, borderColor: '#3b7fff', tension: 0.4, pointBackgroundColor: '#3b7fff', pointRadius: 3 },
                { label: 'Outgoing', data: <?= json_encode($trendsData['outgoing']) ?>, borderColor: '#f59e0b', tension: 0.4, pointBackgroundColor: '#f59e0b', pointRadius: 3 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 7, padding: 14 } } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#e8eef8' }, ticks: { callback: v => Math.floor(v)===v?v:null, stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });

    // 4. Services Pie Chart
    const servicesPieCtx = document.getElementById('servicesPieChart').getContext('2d');
    new Chart(servicesPieCtx, {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_slice($serviceStats['pieData']['labels'], 0, 5)) ?>,
            datasets: [{ data: <?= json_encode(array_slice($serviceStats['pieData']['data'], 0, 5)) ?>, backgroundColor: ['#3b7fff','#10b981','#f59e0b','#ef4444','#8b5cf6'], borderWidth: 2, borderColor: '#fff', hoverOffset: 6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 10, font: { size: 10 } } } }
        }
    });

    // Filter listeners — original logic preserved
    document.getElementById('dateRange').addEventListener('change', updateCharts);
    document.getElementById('departmentFilter').addEventListener('change', updateCharts);
    document.getElementById('serviceFilter').addEventListener('change', updateCharts);
});

// updateCharts — original logic preserved
function updateCharts() {
    const dateRange  = document.getElementById('dateRange').value;
    const department = document.getElementById('departmentFilter').value;
    const service    = document.getElementById('serviceFilter').value;

    Swal.fire({ title: 'Updating Analytics', text: 'Please wait...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

    const dateTo   = new Date().toISOString().split('T')[0];
    const dateFrom = new Date();
    dateFrom.setDate(dateFrom.getDate() - parseInt(dateRange));
    const fromStr  = dateFrom.toISOString().split('T')[0];

    fetch(`<?= base_url('analytics/getFilteredData') ?>?date_from=${fromStr}&date_to=${dateTo}&department=${department}&service=${service}`)
        .then(r => r.json())
        .then(() => {
            Swal.close();
            Swal.fire({ icon: 'success', title: 'Updated!', text: 'Analytics have been updated based on your filters.', timer: 1500, showConfirmButton: false });
        })
        .catch(() => {
            Swal.close();
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update analytics' });
        });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?= view('layout/footer') ?>