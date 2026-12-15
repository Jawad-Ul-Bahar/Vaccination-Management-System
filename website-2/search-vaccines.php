<?php
include __DIR__ . '/header.php';
$search = trim((string)($_GET['search'] ?? ''));
$status = (string)($_GET['status'] ?? '');
if (!in_array($status, ['', 'available', 'unavailable'], true)) $status = '';
$sql = "SELECT v.id, v.name, v.vaccines_detail, v.vaccines_qty, v.status, h.id AS hospital_id, h.hospital_name, h.address
        FROM vaccines v JOIN hospitals h ON h.id = v.hospital_id
        WHERE v.name LIKE CONCAT('%',?,'%')";
if ($status !== '') $sql .= ' AND v.status = ?';
$sql .= ' ORDER BY v.vaccines_qty DESC, v.name';
$stmt = $conn->prepare($sql);
if ($status !== '') $stmt->bind_param('ss', $search, $status); else $stmt->bind_param('s', $search);
$stmt->execute(); $vaccines = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
?>
<div class="container py-5">
  <span class="vax-eyebrow">Vaccines</span>
  <h1 class="display-6 mb-2">Live vaccine availability</h1>
  <p class="text-muted mb-4">Stock below is the real quantity in the database. Booking reserves one dose immediately.</p>
  <form method="get" class="vax-panel mb-4"><div class="row g-3">
    <div class="col-md-6"><input class="form-control py-3" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search vaccine, e.g. Polio…"></div>
    <div class="col-md-3"><select class="form-select py-3" name="status">
      <option value="">All statuses</option>
      <option value="available" <?= $status==='available'?'selected':'' ?>>Available</option>
      <option value="unavailable" <?= $status==='unavailable'?'selected':'' ?>>Unavailable</option></select></div>
    <div class="col-md-3"><button class="btn btn-primary w-100 py-3" type="submit">Search</button></div>
  </div></form>
  <?php if (!$vaccines): ?><div class="alert alert-warning vax-flash text-center">No vaccines match your search.</div><?php endif; ?>
  <div class="row g-4">
  <?php foreach ($vaccines as $v): $inStock = $v['status']==='available' && (int)$v['vaccines_qty']>0; ?>
    <div class="col-md-6 col-xl-4"><article class="vaccine-card h-100 p-4">
      <div class="d-flex justify-content-between gap-2 mb-3"><h2 class="h5 mb-0"><?= htmlspecialchars($v['name']) ?></h2>
      <span class="status-badge status-<?= $inStock?'available':'unavailable' ?>"><?= $inStock?'available':'unavailable' ?></span></div>
      <p class="text-muted"><?= htmlspecialchars($v['vaccines_detail'] ?: '') ?></p>
      <p class="mb-1"><strong>Hospital:</strong> <?= htmlspecialchars($v['hospital_name']) ?></p>
      <p class="mb-3"><strong>Stock:</strong> <?= (int)$v['vaccines_qty'] ?> dose(s)</p>
      <?php if ($inStock): ?><a href="appointment.php?hid=<?= (int)$v['hospital_id'] ?>" class="btn btn-primary px-4">Book at this Hospital</a>
      <?php else: ?><button class="btn btn-outline-secondary px-4" disabled>Out of Stock</button><?php endif; ?>
    </article></div>
  <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
