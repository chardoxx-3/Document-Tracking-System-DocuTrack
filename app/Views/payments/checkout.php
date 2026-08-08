<?= view('layout/header') ?>
<?= view('layout/navbar') ?>

<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg overflow-hidden">
            <div class="bg-primary p-4 text-white text-center">
                <i class="fa-solid fa-shield-halved fa-3x mb-3 opacity-50"></i>
                <h4 class="fw-bold mb-1">Document Fee</h4>
                <p class="mb-0 opacity-75 small">Secure Transaction for ID #<?= $letter['id'] ?></p>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                    <span class="text-muted">Item Description</span>
                    <span class="fw-bold"><?= $letter['subject'] ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-muted">Processing Fee</span>
                    <span class="h4 fw-bold text-dark">$25.00</span>
                </div>

                <form action="<?= base_url('payments/process') ?>" method="POST">
                    <input type="hidden" name="letter_id" value="<?= $letter['id'] ?>">
                    <input type="hidden" name="amount" value="25.00">
                    
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Cardholder Name</label>
                        <input type="text" class="form-control" placeholder="John Doe">
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-muted">Card Details</label>
                        <div class="input-group">
                            <input type="text" class="form-control w-50" placeholder="Card Number">
                            <input type="text" class="form-control" placeholder="MM/YY">
                            <input type="text" class="form-control" placeholder="CVC">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow">
                        Confirm & Pay Securely
                    </button>
                    <p class="text-center mt-3 small text-muted">
                        <i class="fa-solid fa-lock me-1"></i> Encrypted Transaction
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>