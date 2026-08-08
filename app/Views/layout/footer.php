</div> <!-- End main-content -->

<?php 
$show_fab = false;
$uri = service('uri');
$segments = $uri->getSegments();
if (empty($segments) || $segments[0] == 'dashboard') { $show_fab = true; }
?>

<?php if ($show_fab): ?>
<style>
    .fab-button {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #3b7fff 0%, #1a3a7c 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        box-shadow: 0 8px 28px rgba(59, 127, 255, 0.40);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        pointer-events: auto;
        border: 1px solid rgba(255,255,255,0.18);
    }
    .fab-button:hover {
        transform: scale(1.1) rotate(90deg);
        color: white;
        box-shadow: 0 12px 36px rgba(59, 127, 255, 0.55);
    }
</style>

<div class="fixed-bottom p-4 d-flex justify-content-end" style="pointer-events: none; z-index: 2000;">
    <a href="<?= base_url('letters/create') ?>" class="fab-button text-decoration-none">
        <i class="fas fa-plus"></i>
    </a>
</div>
<?php endif; ?>

<!-- Powered-by footer strip -->
<style>
    .powered-footer {
        margin-left: 270px;
        padding: 10px 1.75rem;
        border-top: 1px solid #dce5f5;
        background: rgba(244, 247, 255, 0.85);
        display: flex;
        align-items: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        color: #9badc8;
    }
    .powered-footer img {
        height: 18px;
        width: auto;
        opacity: 0.5;
        filter: grayscale(30%);
    }
    @media (max-width: 992px) {
        .powered-footer { margin-left: 0; }
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar        = document.getElementById('sidebar');
    const sidebarToggle  = document.getElementById('sidebarToggle');
    const body           = document.body;

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            body.classList.toggle('sidebar-open');
        });
    }

    document.addEventListener('click', (e) => {
        if (
            window.innerWidth <= 992 &&
            !sidebar.contains(e.target) &&
            sidebarToggle && !sidebarToggle.contains(e.target) &&
            sidebar.classList.contains('show')
        ) {
            sidebar.classList.remove('show');
            body.classList.remove('sidebar-open');
        }
    });
</script>
</body>
</html>