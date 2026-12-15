<?php
// Buffer output so pages can still redirect (e.g. after a booking POST)
// even though the shared header has already been included.
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/connection.php';

$vaxPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$vaxNav = [
    'index.php' => 'Home',
    'search-hospital.php' => 'Hospitals',
    'search-vaccines.php' => 'Vaccines',
    'appointment.php' => 'Book Appointment',
    'appointments.php' => 'My Appointments',
    'vaccine_report.php' => 'Reports',
];
$vaxNotifications = [];
if (!empty($_SESSION['parent_id'])) {
    $stmt = $conn->prepare(
        "SELECT a.id, a.appointment_date, a.appointment_time, a.status,
                c.first_name, c.last_name, v.name AS vaccine_name, h.hospital_name
         FROM appointments a
         JOIN children c ON c.id = a.child_id
         JOIN vaccines v ON v.id = a.vaccine_id
         JOIN hospitals h ON h.id = a.hospital_id
         WHERE a.parent_id = ? AND a.status <> 'completed'
         ORDER BY a.appointment_date ASC, a.appointment_time ASC
         LIMIT 5"
    );
    $parentId = (int) $_SESSION['parent_id'];
    $stmt->bind_param('i', $parentId);
    $stmt->execute();
    $vaxNotifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>VaxiCare — Vaccination Management System</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="VaxiCare helps parents find hospitals, check vaccine availability, book appointments and track vaccination records.">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/header.css" rel="stylesheet">
    <link href="css/vaxicare.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid vax-topbar py-2 d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
        <span><i class="fa fa-shield-alt me-2"></i>Child vaccination booking &amp; tracking, in one place</span>
        <span>
            <a href="search-vaccines.php">Check vaccine availability</a>
            <span class="mx-2">|</span>
            <a href="appointment.php">Book an appointment</a>
        </span>
    </div>
</div>

<div class="container-fluid sticky-top bg-white vax-nav">
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-2">
            <a href="index.php" class="navbar-brand vax-brand" aria-label="VaxiCare home">
                <span class="vax-brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5l8-3zm-1.2 5v3.8H7v2.4h3.8V17h2.4v-3.8H17v-2.4h-3.8V7h-2.4z"/></svg></span>
                <span>
                    <span class="vax-brand-name">VaxiCare</span>
                    <span class="vax-brand-sub">Vaccination Management</span>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto align-items-lg-center">
                    <?php foreach ($vaxNav as $href => $label): ?>
                        <a href="<?= htmlspecialchars($href) ?>" class="nav-item nav-link<?= $vaxPage === $href ? ' active' : '' ?>"><?= htmlspecialchars($label) ?></a>
                    <?php endforeach; ?>
                    <?php if (empty($_SESSION['parent_id'])): ?>
                        <a href="login.php" class="btn btn-primary px-4 ms-lg-3">Parent Login</a>
                        <a href="signup.php" class="nav-item nav-link">Sign Up</a>
                    <?php else: ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle position-relative" href="#" data-bs-toggle="dropdown" aria-label="Appointment notifications">
                                <i class="fas fa-bell"></i>
                                <?php if ($vaxNotifications): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= count($vaxNotifications) ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" style="width:320px;max-height:420px;overflow-y:auto">
                                <h6 class="dropdown-header">Upcoming appointments</h6>
                                <?php if (!$vaxNotifications): ?>
                                    <div class="dropdown-item-text text-muted">No upcoming appointments.</div>
                                <?php endif; ?>
                                <?php foreach ($vaxNotifications as $n): ?>
                                    <a class="dropdown-item" href="appointments.php">
                                        <strong><?= htmlspecialchars($n['first_name'] . ' ' . $n['last_name']) ?></strong><br>
                                        <small><?= htmlspecialchars($n['vaccine_name']) ?> · <?= htmlspecialchars($n['hospital_name']) ?></small><br>
                                        <small class="text-muted"><?= htmlspecialchars(date('M d, Y', strtotime($n['appointment_date']))) ?> · <?= htmlspecialchars(ucfirst($n['status'])) ?></small>
                                    </a>
                                <?php endforeach; ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-center" href="appointments.php">Track all appointments</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['parent_name'] ?? 'Parent') ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="profile.php">Your Profile</a>
                                <a class="dropdown-item" href="add_child.php">Register Child</a>
                                <a class="dropdown-item" href="appointments.php">My Appointments</a>
                                <a class="dropdown-item" href="vaccine_report.php">Vaccination Reports</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="logout.php">Logout</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</div>
