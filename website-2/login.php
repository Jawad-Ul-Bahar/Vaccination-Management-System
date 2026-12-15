<?php
include __DIR__ . '/header.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id, name, email, password FROM parents WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
    // Hashed passwords for new accounts; legacy plain values still verify
    // once and are immediately upgraded to a hash.
    $ok = $row && (password_verify($pass, $row['password']) || hash_equals((string)$row['password'], $pass));
    if ($ok) {
        if (!password_get_info($row['password'])['algo']) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $up = $conn->prepare('UPDATE parents SET password = ? WHERE id = ?');
            $up->bind_param('si', $hash, $row['id']); $up->execute(); $up->close();
        }
        session_regenerate_id(true);
        $_SESSION['parent_id'] = (int)$row['id'];
        $_SESSION['parent_name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = 'parent';
        header('Location: appointments.php'); exit;
    }
    $error = 'Email or password is incorrect. Please try again.';
}
?>
<div class="container py-5">
  <div class="row justify-content-center"><div class="col-md-7 col-lg-5">
    <div class="vax-panel">
      <span class="vax-eyebrow">Parent Login</span>
      <h1 class="h2 mb-3">Welcome back to VaxiCare</h1>
      <p class="text-muted">Log in to register children, book vaccinations and track appointments.</p>
      <?php if ($error): ?><div class="alert alert-danger vax-flash"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3"><label class="form-label fw-semibold" for="email">Email</label>
          <input type="email" class="form-control py-3" id="email" name="email" required autocomplete="email" placeholder="parent@demo.local"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
          <input type="password" class="form-control py-3" id="password" name="password" required autocomplete="current-password"></div>
        <button class="btn btn-primary w-100 py-3" type="submit">Login</button>
      </form>
      <p class="mt-3 mb-1">New to VaxiCare? <a href="signup.php">Create a parent account</a></p>
      <p class="text-muted mb-0"><small>Demo parent: parent@demo.local / Demo1234!</small></p>
    </div>
  </div></div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
