<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') {
    header('Location: login.php');
    exit;
}

$parentId = (int) $_SESSION['parent_id'];
$filter = $_GET['status'] ?? 'all';
$allowed = ['all', 'pending', 'approved', 'completed', 'rejected'];
if (!in_array($filter, $allowed, true)) {
    $filter = 'all';
}

$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.created_at,
               c.first_name, c.last_name, v.name AS vaccine_name,
               h.hospital_name, h.address, h.phone
        FROM appointments a
        JOIN children c ON c.id = a.child_id
        JOIN vaccines v ON v.id = a.vaccine_id
        JOIN hospitals h ON h.id = a.hospital_id
        WHERE a.parent_id = ?";
if ($filter !== 'all') {
    $sql .= ' AND a.status = ?';
}
$sql .= ' ORDER BY a.appointment_date DESC, a.appointment_time DESC';

$stmt = $conn->prepare($sql);
if ($filter !== 'all') {
    $stmt->bind_param('is', $parentId, $filter);
} else {
    $stmt->bind_param('i', $parentId);
}
$stmt->execute();
$appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<div class="container py-5">
    <span class="vax-eyebrow">Tracking</span>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="display-6 mb-2">My Appointments</h1>
            <p class="text-muted mb-0">Every booking and its live status — pending, approved, completed or rejected by the hospital.</p>
        </div>
        <a href="appointment.php" class="btn btn-primary px-4 py-2"><i class="fa fa-plus me-2"></i>Book Appointment</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-success vax-flash"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php foreach ($allowed as $status): ?>
            <a href="appointments.php?status=<?= $status ?>"
               class="btn btn-sm <?= $filter === $status ? 'btn-primary' : 'btn-outline-secondary' ?> px-3">
                <?= $status === 'all' ? 'All' : ucfirst($status) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!$appointments): ?>
        <div class="vax-panel text-center py-5">
            <i class="fa fa-calendar-alt fa-3x text-primary mb-3"></i>
            <h2 class="h4">No <?= $filter === 'all' ? '' : htmlspecialchars($filter) . ' ' ?>appointments yet</h2>
            <p class="text-muted">Book a vaccination and it will appear here with its status.</p>
            <a href="appointment.php" class="btn btn-primary px-4">Book Appointment</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($appointments as $a): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="vax-card h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <h2 class="h5 mb-0"><?= htmlspecialchars(trim($a['first_name'] . ' ' . $a['last_name'])) ?></h2>
                            <span class="status-badge status-<?= htmlspecialchars($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span>
                        </div>
                        <p class="mb-2"><strong>Vaccine:</strong> <?= htmlspecialchars($a['vaccine_name']) ?></p>
                        <p class="mb-2"><strong>Hospital:</strong> <?= htmlspecialchars($a['hospital_name']) ?><br>
                            <span class="text-muted"><?= htmlspecialchars($a['address']) ?> · <?= htmlspecialchars($a['phone']) ?></span></p>
                        <p class="mb-2"><strong>When:</strong>
                            <?= htmlspecialchars(date('D, M d, Y', strtotime($a['appointment_date']))) ?>
                            at <?= htmlspecialchars(date('g:i A', strtotime($a['appointment_time']))) ?></p>
                        <p class="mb-0 text-muted"><small>Appointment #<?= (int) $a['id'] ?> · booked <?= htmlspecialchars(date('M d, Y', strtotime($a['created_at']))) ?></small></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/footer.php'; ?>
