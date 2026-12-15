<?php
include __DIR__ . '/header.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['uname'] ?? ''));
    $email = trim((string)($_POST['uemail'] ?? ''));
    $password = (string)($_POST['upass'] ?? '');
    $phone = trim((string)($_POST['uphone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    if (strlen($name) < 3) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (strlen($phone) < 7) $errors[] = 'Please enter a valid phone number.';
    if ($address === '') $errors[] = 'Please enter your address.';
    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM parents WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email); $stmt->execute();
        $exists = (bool)$stmt->get_result()->fetch_assoc(); $stmt->close();
        if ($exists) {
            $errors[] = 'An account with this email already exists. Please log in.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'parent';
            $stmt = $conn->prepare('INSERT INTO parents (name, email, password, phone_no, role, address) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssss', $name, $email, $hash, $phone, $role, $address);
            if ($stmt->execute()) {
                $_SESSION['flash'] = 'Account created. Log in to register your child and book a vaccination.';
                header('Location: login.php'); exit;
            }
            $errors[] = 'Registration could not be completed. Please try again.';
            $stmt->close();
        }
    }
}
?>
<div class="container py-5">
  <div class="row justify-content-center"><div class="col-md-8 col-lg-6">
    <div class="vax-panel">
      <span class="vax-eyebrow">Create Parent Account</span>
      <h1 class="h2 mb-3">Join VaxiCare</h1>
      <p class="text-muted">One account for every child: booking, approval tracking and vaccination reports.</p>
      <?php foreach ($errors as $e): ?><div class="alert alert-danger vax-flash"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
      <form method="post">
        <div class="row g-3">
          <div class="col-12"><label class="form-label fw-semibold">Full name</label>
            <input class="form-control py-3" name="uname" required autocomplete="name"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control py-3" name="uemail" required autocomplete="email"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Phone</label>
            <input type="tel" class="form-control py-3" name="uphone" required autocomplete="tel"></div>
          <div class="col-12"><label class="form-label fw-semibold">Password (8+ characters)</label>
            <input type="password" class="form-control py-3" name="upass" required minlength="8" autocomplete="new-password"></div>
          <div class="col-12"><label class="form-label fw-semibold">Address</label>
            <input class="form-control py-3" name="address" required autocomplete="street-address"></div>
          <div class="col-12"><button class="btn btn-primary w-100 py-3" type="submit">Create Account</button></div>
        </div>
      </form>
      <p class="mt-3 mb-0">Already registered? <a href="login.php">Log in</a></p>
    </div>
  </div></div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
