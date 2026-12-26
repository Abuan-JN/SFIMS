<?php if (is_logged_in()): ?>
        </main>

        <footer class="app-footer">
            &copy; <?php echo date('Y'); ?> Supply &amp; Facilities Inventory Management System &middot; Pamantasan ng Lungsod ng Muntinlupa
        </footer>
    </div>
</div>

<!-- Help / Glossary Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="helpModalLabel"><i class="bi bi-question-circle me-2"></i>Help &amp; Glossary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="border: 1px solid var(--sfims-border); background: var(--sfims-hover);">
                            <h6 class="fw-bold mb-2"><i class="bi bi-box-seam me-2"></i>Consumables vs Fixed Assets</h6>
                            <p class="small mb-2"><strong>Consumables</strong> are used up over time (paper, ink). Stock is tracked as bulk quantities.</p>
                            <p class="small mb-0"><strong>Fixed assets</strong> are permanent equipment (laptops, desks). Each unit is tracked individually with its own barcode and location.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="border: 1px solid var(--sfims-border); background: var(--sfims-hover);">
                            <h6 class="fw-bold mb-2"><i class="bi bi-arrow-down-up me-2"></i>Receive vs Disburse</h6>
                            <p class="small mb-2"><strong>Receive</strong> records stock entering the supply office from a supplier or purchase order.</p>
                            <p class="small mb-0"><strong>Disburse</strong> records stock issued out to a person, room, or department.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Searchable dropdowns
    $(function () {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
        $('.select2').on('select2:select', function () {
            if (this.hasAttribute('onchange') && this.getAttribute('onchange').includes('this.form.submit()')) {
                this.form.submit();
            }
        });
    });
</script>
<script>
    // Header clock
    function updateClock() {
        var now = new Date();
        var t = document.getElementById('header-time');
        var d = document.getElementById('header-date');
        if (t) t.textContent = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        if (d) d.textContent = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Mark notifications read when the bell is opened
    function markAsRead() {
        var dot = document.getElementById('notif-red-dot');
        if (dot) dot.classList.add('d-none');
        fetch('<?php echo BASE_URL; ?>ajax/mark_notif_read.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).catch(function () { /* non-critical */ });
    }
</script>
<script>
    // Theme toggle
    var themeToggle = document.getElementById('darkModeToggle');
    var root = document.documentElement;
    if (themeToggle) {
        themeToggle.checked = (localStorage.getItem('sfims-theme') || 'dark') === 'dark';
        themeToggle.addEventListener('change', function () {
            var theme = themeToggle.checked ? 'dark' : 'light';
            root.setAttribute('data-theme', theme);
            root.setAttribute('data-bs-theme', theme);
            localStorage.setItem('sfims-theme', theme);
        });
    }

    // Sidebar collapse (desktop)
    var sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    if (sidebarToggleBtn) {
        if (localStorage.getItem('sfims-sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
        sidebarToggleBtn.addEventListener('click', function () {
            var collapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sfims-sidebar-collapsed', collapsed);
        });
    }

    // Sidebar drawer (mobile)
    var mobileToggle = document.getElementById('sidebarMobileToggle');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            document.body.classList.add('sidebar-open');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
        });
    }
</script>
</body>
</html>
