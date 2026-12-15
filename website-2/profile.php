<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') { header('Location: login.php'); exit; }
$parentId = (int) $_SESSION['parent_id'];
$stmt = $conn->prepare('SELECT id, name, email, phone_no, address FROM parents WHERE id = ?');
$stmt->bind_param('i', $parentId); $stmt->execute();
$parent = $stmt->get_result()->fetch_assoc(); $stmt->close();
$stmt = $conn->prepare('SELECT id, first_name, last_name, dob, gender, blood_group, medical_conditions FROM children WHERE parent_id = ? ORDER BY first_name');
$stmt->bind_param('i', $parentId); $stmt->execute();
$children = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
$stmt = $conn->prepare("SELECT COUNT(*) AS total, SUM(status='pending') AS pending, SUM(status='approved') AS approved, SUM(status='completed') AS completed FROM appointments WHERE parent_id = ?");
$stmt->bind_param('i', $parentId); $stmt->execute();
$counts = $stmt->get_result()->fetch_assoc(); $stmt->close();
?>
<div class="container py-5">
  <span class="vax-eyebrow">Parent Profile</span>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="vax-panel text-center">
        <img src="img/8121295.png" alt="Parent profile" class="rounded-circle mb-3" style="width:130px;height:130px;object-fit:cover">
        <h1 class="h3 mb-2"><?= htmlspecialchars($parent['name'] ?? '') ?></h1>
        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($parent['email'] ?? '') ?></p>
        <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($parent['phone_no'] ?? '') ?></p>
        <p class="text-muted"><?= htmlspecialchars($parent['address'] ?? '') ?></p>
        <a href="updateprofile.php" class="btn btn-primary px-4">Update Profile</a>
      </div>
      <div class="vax-panel mt-4">
        <h2 class="h5 mb-3">Appointment summary</h2>
        <div class="row text-center">
          <div class="col-3"><strong class="d-block fs-4"><?= (int)($counts['total'] ?? 0) ?></strong><small class="text-muted">Total</small></div>
          <div class="col-3"><strong class="d-block fs-4"><?= (int)($counts['pending'] ?? 0) ?></strong><small class="text-muted">Pending</small></div>
          <div class="col-3"><strong class="d-block fs-4"><?= (int)($counts['approved'] ?? 0) ?></strong><small class="text-muted">Approved</small></div>
          <div class="col-3"><strong class="d-block fs-4"><?= (int)($counts['completed'] ?? 0) ?></strong><small class="text-muted">Done</small></div>
        </div>
        <a href="appointments.php" class="btn btn-outline-primary w-100 mt-3">Track Appointments</a>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h3 mb-0">Registered Children</h2>
        <a href="add_child.php" class="btn btn-primary px-4"><i class="fa fa-plus me-2"></i>Add Child</a>
      </div>
      <?php if (!$children): ?>
        <div class="vax-panel text-center py-5">
          <p class="text-muted mb-3">No children registered yet. Add a child to start booking vaccinations.</p>
          <a href="add_child.php" class="btn btn-primary px-4">Register Child</a>
        </div>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($children as $child): ?>
            <div class="col-md-6"><article class="vax-card h-100 p-4">
              <h3 class="h5 text-primary"><?= htmlspecialchars(trim($child['first_name'].' '.$child['last_name'])) ?></h3>
              <p class="mb-1"><strong>Date of birth:</strong> <?= htmlspecialchars(date('M d, Y', strtotime($child['dob']))) ?></p>
              <p class="mb-1"><strong>Gender:</strong> <?= htmlspecialchars(ucfirst($child['gender'])) ?></p>
              <p class="mb-1"><strong>Blood group:</strong> <?= htmlspecialchars($child['blood_group'] ?: '—') ?></p>
              <p class="mb-0"><strong>Medical conditions:</strong> <?= htmlspecialchars($child['medical_conditions'] ?: 'None recorded') ?></p>
            </article></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
