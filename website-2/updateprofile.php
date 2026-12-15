<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') { header('Location: login.php'); exit; }
$parentId = (int)$_SESSION['parent_id']; $errors = []; $saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['uname'] ?? ''));
    $email = trim((string)($_POST['uemail'] ?? ''));
    $phone = trim((string)($_POST['uphone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $password = (string)($_POST['upass'] ?? '');
    if (strlen($name) < 3) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($password !== '' && strlen($password) < 8) $errors[] = 'New password must be at least 8 characters.';
    if (!$errors) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE parents SET name=?, email=?, password=?, phone_no=?, address=? WHERE id=?');
            $stmt->bind_param('sssssi', $name, $email, $hash, $phone, $address, $parentId);
        } else {
            $stmt = $conn->prepare('UPDATE parents SET name=?, email=?, phone_no=?, address=? WHERE id=?');
            $stmt->bind_param('ssssi', $name, $email, $phone, $address, $parentId);
        }
        $saved = $stmt->execute(); $stmt->close();
        if ($saved) { $_SESSION['parent_name'] = $name; $_SESSION['email'] = $email; }
        else $errors[] = 'Profile could not be updated (that email may already be in use).';
    }
}
$stmt = $conn->prepare('SELECT name, email, phone_no, address FROM parents WHERE id = ?');
$stmt->bind_param('i', $parentId); $stmt->execute();
$parent = $stmt->get_result()->fetch_assoc(); $stmt->close();
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
  <div class="vax-panel">
    <span class="vax-eyebrow">Update Profile</span>
    <h1 class="h2 mb-4">Your VaxiCare profile</h1>
    <?php if ($saved): ?><div class="alert alert-success vax-flash">Profile updated.</div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-danger vax-flash"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    <form method="post"><div class="row g-3">
      <div class="col-12"><label class="form-label fw-semibold">Full name</label><input class="form-control py-3" name="uname" required value="<?= htmlspecialchars($parent['name'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input type="email" class="form-control py-3" name="uemail" required value="<?= htmlspecialchars($parent['email'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input class="form-control py-3" name="uphone" required value="<?= htmlspecialchars($parent['phone_no'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label fw-semibold">Address</label><input class="form-control py-3" name="address" required value="<?= htmlspecialchars($parent['address'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label fw-semibold">New password <span class="text-muted">(leave blank to keep current)</span></label>
        <input type="password" class="form-control py-3" name="upass" minlength="8" autocomplete="new-password"></div>
      <div class="col-12 d-flex gap-2"><button class="btn btn-primary px-5 py-3" type="submit">Save Changes</button>
        <a href="profile.php" class="btn btn-outline-secondary px-4 py-3">Back to Profile</a></div>
    </div></form>
  </div>
</div></div></div>
<?php include __DIR__ . '/footer.php'; ?>
