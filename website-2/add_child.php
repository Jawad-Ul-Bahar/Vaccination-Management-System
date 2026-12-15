<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') { header('Location: login.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim((string)($_POST['child_first_name'] ?? ''));
    $last = trim((string)($_POST['child_last_name'] ?? ''));
    $dob = trim((string)($_POST['dob'] ?? ''));
    $gender = (string)($_POST['gender'] ?? '');
    $blood = trim((string)($_POST['blood_gr'] ?? ''));
    $medical = trim((string)($_POST['medi_con'] ?? ''));
    if ($first === '' || $last === '') $errors[] = 'Please enter the child\'s first and last name.';
    $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $dob);
    if (!$dobObj || $dobObj->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) $errors[] = 'Please enter a valid date of birth (not in the future).';
    if (!in_array($gender, ['male','female','other'], true)) $errors[] = 'Please select a gender.';
    if (!$errors) {
        $parentId = (int)$_SESSION['parent_id'];
        $stmt = $conn->prepare('INSERT INTO children (parent_id, first_name, last_name, dob, gender, blood_group, medical_conditions) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssss', $parentId, $first, $last, $dob, $gender, $blood, $medical);
        if ($stmt->execute()) {
            $_SESSION['flash'] = $first . ' has been registered. You can now book a vaccination.';
            header('Location: appointment.php'); exit;
        }
        $errors[] = 'Child could not be added. Please try again.';
        $stmt->close();
    }
}
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
  <div class="vax-panel">
    <span class="vax-eyebrow">Register Child</span>
    <h1 class="h2 mb-3">Add your child to VaxiCare</h1>
    <p class="text-muted">This profile is used for every booking and vaccination report.</p>
    <?php foreach ($errors as $e): ?><div class="alert alert-danger vax-flash"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    <form method="post"><div class="row g-3">
      <div class="col-md-6"><label class="form-label fw-semibold">First name</label><input class="form-control py-3" name="child_first_name" required></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Last name</label><input class="form-control py-3" name="child_last_name" required></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Date of birth</label><input type="date" class="form-control py-3" name="dob" required max="<?= date('Y-m-d') ?>"></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Gender</label>
        <select class="form-select py-3" name="gender" required><option value="">Select…</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Blood group</label>
        <select class="form-select py-3" name="blood_gr"><option value="">Not known</option><?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?><option><?= $g ?></option><?php endforeach; ?></select></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Medical conditions</label><input class="form-control py-3" name="medi_con" placeholder="e.g. Asthma, or leave blank"></div>
      <div class="col-12"><button class="btn btn-primary w-100 py-3" type="submit">Register Child &amp; Continue to Booking</button></div>
    </div></form>
  </div>
</div></div></div>
<?php include __DIR__ . '/footer.php'; ?>
