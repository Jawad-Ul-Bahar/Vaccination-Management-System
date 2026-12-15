<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') {
    header('Location: login.php');
    exit;
}

$parentId = (int) $_SESSION['parent_id'];
$stmt = $conn->prepare(
    "SELECT a.id, a.appointment_date, a.appointment_time,
            c.first_name, c.last_name, v.name AS vaccine_name, v.vaccines_detail,
            h.hospital_name, h.address
     FROM appointments a
     JOIN children c ON c.id = a.child_id
     JOIN vaccines v ON v.id = a.vaccine_id
     JOIN hospitals h ON h.id = a.hospital_id
     WHERE a.parent_id = ? AND a.status = 'completed'
     ORDER BY a.appointment_date DESC"
);
$stmt->bind_param('i', $parentId);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<div class="container py-5">
    <span class="vax-eyebrow">Vaccination Reports</span>
    <h1 class="display-6 mb-2">Completed Vaccinations</h1>
    <p class="text-muted mb-4">Your children's confirmed vaccination history. Bookings still pending or approved are tracked under <a href="appointments.php">My Appointments</a>.</p>

    <div class="row justify-content-center mb-4">
        <div class="col-lg-7">
            <input type="search" id="searchInput" class="form-control rounded-pill py-3" placeholder="Search by child, vaccine or hospital…">
        </div>
    </div>

    <?php if (!$records): ?>
        <div class="vax-panel text-center py-5">
            <i class="fa fa-clipboard-check fa-3x text-primary mb-3"></i>
            <h2 class="h4">No completed vaccinations yet</h2>
            <p class="text-muted">Once a hospital marks an appointment completed, it appears here as a permanent record.</p>
            <a href="appointments.php" class="btn btn-primary px-4">View My Appointments</a>
        </div>
    <?php else: ?>
        <div class="row g-4" id="recordGrid">
            <?php foreach ($records as $r): ?>
                <div class="col-md-6 col-xl-4 record-item">
                    <article class="vax-card h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <h2 class="h5 mb-0"><?= htmlspecialchars($r['vaccine_name']) ?></h2>
                            <span class="status-badge status-completed">Completed</span>
                        </div>
                        <p class="mb-2"><strong>Child:</strong> <?= htmlspecialchars(trim($r['first_name'] . ' ' . $r['last_name'])) ?></p>
                        <p class="mb-2"><strong>Hospital:</strong> <?= htmlspecialchars($r['hospital_name']) ?><br>
                            <span class="text-muted"><?= htmlspecialchars($r['address']) ?></span></p>
                        <p class="mb-2"><strong>Date:</strong> <?= htmlspecialchars(date('D, M d, Y', strtotime($r['appointment_date']))) ?></p>
                        <?php if ($r['vaccines_detail']): ?>
                            <p class="text-muted mb-0"><?= htmlspecialchars($r['vaccines_detail']) ?></p>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <div id="noMatches" class="alert alert-warning vax-flash text-center mt-4" style="display:none">No records match your search.</div>
    <?php endif; ?>
</div>
<script>
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var term = this.value.toLowerCase();
            var visible = 0;
            document.querySelectorAll('.record-item').forEach(function (item) {
                var show = item.textContent.toLowerCase().includes(term);
                item.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            var empty = document.getElementById('noMatches');
            if (empty) empty.style.display = visible ? 'none' : '';
        });
    }
</script>
<?php include __DIR__ . '/footer.php'; ?>
