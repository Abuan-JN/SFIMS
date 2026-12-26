<?php
/**
 * About — system overview, development team, and acknowledgments.
 */

require_once 'config/app.php';

$page_title = 'About';
require_once 'partials/header.php';

/**
 * Development team. 'photo' points at a square-ish portrait under assets/img;
 * when the file is absent the member falls back to their initials avatar.
 */
$team = [
    [
        'name'     => 'Jaifi Niel D. Abuan',
        'role'     => 'Project Manager &amp; Lead Developer',
        'initials' => 'J',
        'photo'    => 'assets/img/team/jnplmun.jpg',
    ],
    [
        'name'     => 'Benjamin Arado',
        'role'     => 'Frontend Developer',
        'initials' => 'B',
        'photo'    => 'assets/img/team/aradoplmun.jpg',
    ],
    [
        'name'     => 'Allysa Mae Lopena',
        'role'     => 'Documentation &amp; Quality Assurance',
        'initials' => 'A',
        'photo'    => 'assets/img/team/lopenaplmun.jpg',
    ],
];
?>

<?php if (!is_logged_in()): ?>
<nav class="breadcrumb-chip">
    <a href="<?php echo BASE_URL; ?>auth/login.php"><i class="bi bi-arrow-left"></i> Back to Sign In</a>
</nav>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">About SFIMS</h1>
        <p class="page-subtitle">Supply &amp; Facilities Inventory Management System &middot; PLMun</p>
    </div>
    <div class="page-actions">
        <span class="badge bg-success align-self-center">Version 2.5</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header">System Overview</div>
            <div class="card-body">
                <p class="mb-2">
                    SFIMS digitizes the asset lifecycle of Pamantasan ng Lungsod ng Muntinlupa &mdash;
                    receiving, tracking, relocation, and disposal of consumable supplies and
                    non-expendable equipment.
                </p>
                <p class="text-muted small mb-3">
                    The system separates bulk-tracked consumables from individually barcoded fixed assets,
                    enforces role-based access, and provides CSV import and export reporting for the
                    Supply and Property Management Office.
                </p>
                <div class="row g-2 small">
                    <div class="col-sm-6"><i class="bi bi-check2 text-success me-2"></i>Consumable stock tracking</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-success me-2"></i>Barcoded fixed-asset registry</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-success me-2"></i>Receiving and disbursement ledger</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-success me-2"></i>CSV import and report export</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Technology</div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-sm-6"><strong>PHP 8</strong><div class="text-muted">Server-side application logic</div></div>
                    <div class="col-sm-6"><strong>MySQL / MariaDB</strong><div class="text-muted">Relational data storage</div></div>
                    <div class="col-sm-6"><strong>Bootstrap 5</strong><div class="text-muted">Responsive interface framework</div></div>
                    <div class="col-sm-6"><strong>JavaScript (ES6)</strong><div class="text-muted">Client-side interactions and PDF export</div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">Development Team</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($team as $member): $photo = $member['photo']; ?>
                    <li class="list-group-item d-flex align-items-center gap-3 py-3">
                        <?php if ($photo && is_file(__DIR__ . '/' . $photo)): ?>
                            <img src="<?php echo BASE_URL . $photo; ?>"
                                 alt="<?php echo strip_tags($member['name']); ?>"
                                 class="team-avatar" loading="lazy">
                        <?php else: ?>
                            <span class="avatar-initials"><?php echo $member['initials']; ?></span>
                        <?php endif; ?>
                        <div>
                            <div class="fw-semibold"><?php echo $member['name']; ?></div>
                            <div class="small text-muted"><?php echo $member['role']; ?></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card">
            <div class="card-header">Acknowledgments</div>
            <div class="card-body">
                <ul class="mb-0 small">
                    <li class="mb-2"><strong>PLMun Administration</strong> &mdash; for the trust and resources provided.</li>
                    <li class="mb-2"><strong>IT Faculty</strong> &mdash; for mentorship and technical guidance.</li>
                    <li><strong>SPMO Staff</strong> &mdash; for operational workflow insights.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
