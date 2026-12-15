<?php
include __DIR__ . '/header.php';
$search = trim((string)($_GET['search'] ?? ''));
$status = (string)($_GET['status'] ?? '');
if (!in_array($status, ['', 'active', 'inactive'], true)) $status = '';
$sql = "SELECT h.id, h.hospital_name, h.address, h.phone, h.email, h.status,
               COALESCE(SUM(CASE WHEN v.status='available' AND v.vaccines_qty>0 THEN v.vaccines_qty ELSE 0 END),0) AS doses
        FROM hospitals h LEFT JOIN vaccines v ON v.hospital_id = h.id
        WHERE (h.hospital_name LIKE CONCAT('%',?,'%') OR h.address LIKE CONCAT('%',?,'%'))";
if ($status !== '') $sql .= ' AND h.status = ?';
$sql .= ' GROUP BY h.id ORDER BY h.hospital_name';
$stmt = $conn->prepare($sql);
if ($status !== '') $stmt->bind_param('sss', $search, $search, $status); else $stmt->bind_param('ss', $search, $search);
$stmt->execute(); $hospitals = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
?>
<div class="container py-5">
  <span class="vax-eyebrow">Hospitals</span>
  <h1 class="display-6 mb-2">Find a hospital</h1>
  <p class="text-muted mb-4">Search by hospital name or area, then book directly — only in-stock vaccines at that hospital can be selected.</p>
  <form method="get" class="vax-panel mb-4"><div class="row g-3">
    <div class="col-md-6"><input class="form-control py-3" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search hospital or area…"></div>
    <div class="col-md-3"><select class="form-select py-3" name="status">
      <option value="">All statuses</option>
      <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
      <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option></select></div>
    <div class="col-md-3"><button class="btn btn-primary w-100 py-3" type="submit">Search</button></div>
  </div></form>
  <?php if (!$hospitals): ?><div class="alert alert-warning vax-flash text-center">No hospitals match your search.</div><?php endif; ?>
  <div class="row g-4">
  <?php foreach ($hospitals as $h): ?>
    <div class="col-md-6 col-xl-4"><article class="hospital-card h-100 p-4">
      <div class="d-flex justify-content-between gap-2 mb-3"><h2 class="h5 mb-0"><?= htmlspecialchars($h['hospital_name']) ?></h2>
      <span class="status-badge status-<?= $h['status']==='active'?'available':'unavailable' ?>"><?= htmlspecialchars($h['status']) ?></span></div>
      <p class="mb-1"><i class="fa fa-map-marker-alt text-primary me-2"></i><?= htmlspecialchars($h['address']) ?></p>
      <p class="mb-1"><i class="fa fa-phone-alt text-primary me-2"></i><?= htmlspecialchars($h['phone']) ?></p>
      <p class="mb-3"><i class="fa fa-syringe text-primary me-2"></i><strong><?= (int)$h['doses'] ?></strong> vaccine dose(s) in stock</p>
      <?php if ($h['status']==='active'): ?><a href="appointment.php?hid=<?= (int)$h['id'] ?>" class="btn btn-primary px-4">Book Appointment</a><?php endif; ?>
    </article></div>
  <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
