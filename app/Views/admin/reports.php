<?= view('layout/header') ?>
<?= view('layout/navbar') ?>
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h4 class="fw-bold">Generate Reports</h4>
        <p class="text-muted mb-0">Filter archives by date range or document type.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button onclick="window.print()" class="btn btn-outline-dark"><i class="fa-solid fa-print me-2"></i>Print Report</button>
    </div>
</div>

<div class="card p-4 mb-4">
    <form class="row g-3">
        <div class="col-md-3">
            <label class="form-label small fw-bold">Date From</label>
            <input type="date" name="date_from" class="form-control" value="<?= $_GET['date_from'] ?? '' ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Date To</label>
            <input type="date" name="date_to" class="form-control" value="<?= $_GET['date_to'] ?? '' ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Type</label>
            <select name="letter_type" class="form-select">
                <option value="">All Types</option>
                <option value="incoming">Incoming</option>
                <option value="outgoing">Outgoing</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter Records</button>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Date</th>
                    <th>Subject</th>
                    <th>Type</th>
                    <th>Sender/Receiver</th>
                    <th class="text-end pe-4">Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reports as $row): ?>
                <tr>
                    <td class="ps-4 text-muted">#<?= $row['id'] ?></td>
                    <td><?= date('M d, Y', strtotime($row['date_time'])) ?></td>
                    <td class="fw-medium"><?= $row['subject'] ?></td>
                    <td>
                        <span class="badge text-uppercase bg-light text-dark border"><?= $row['letter_type'] ?></span>
                    </td>
                    <td><?= $row['sender_receiver'] ?></td>
                    <td class="text-end pe-4 font-monospace"><?= $row['payment_status'] == 'paid' ? '$'.$row['amount'] : 'Unpaid' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= view('layout/footer') ?>