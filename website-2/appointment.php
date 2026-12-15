<?php
include __DIR__ . '/header.php';
if (empty($_SESSION['parent_id']) || ($_SESSION['role'] ?? '') !== 'parent') {
    header('Location: login.php');
    exit;
}

$parentId = (int) $_SESSION['parent_id'];
$selectedHospital = (int) ($_GET['hid'] ?? $_POST['hospital_id'] ?? 0);
$errors = [];

// Active hospitals for the picker.
$hospitals = $conn->query(
    "SELECT id, hospital_name, address FROM hospitals WHERE status = 'active' ORDER BY hospital_name"
)->fetch_all(MYSQLI_ASSOC);

// Only vaccines actually in stock at the chosen hospital can be booked.
$vaccines = [];
if ($selectedHospital > 0) {
    $stmt = $conn->prepare(
        "SELECT id, name, vaccines_detail, vaccines_qty FROM vaccines
         WHERE hospital_id = ? AND status = 'available' AND vaccines_qty > 0
         ORDER BY name"
    );
    $stmt->bind_param('i', $selectedHospital);
    $stmt->execute();
    $vaccines = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// This parent's children only.
$stmt = $conn->prepare(
    "SELECT id, first_name, last_name, dob FROM children WHERE parent_id = ? ORDER BY first_name"
);
$stmt->bind_param('i', $parentId);
$stmt->execute();
$children = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hospitalId = (int) ($_POST['hospital_id'] ?? 0);
    $vaccineId  = (int) ($_POST['vaccine_id'] ?? 0);
    $childId    = (int) ($_POST['child_id'] ?? 0);
    $email      = trim((string) ($_POST['email'] ?? ''));
    $date       = trim((string) ($_POST['date'] ?? ''));
    $time       = trim((string) ($_POST['time'] ?? ''));

    if ($hospitalId <= 0) $errors[] = 'Please choose a hospital.';
    if ($vaccineId <= 0)  $errors[] = 'Please choose a vaccine available at that hospital.';
    if ($childId <= 0)    $errors[] = 'Please choose a child. Register a child first if the list is empty.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    $dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $date);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
        $errors[] = 'Please choose a valid appointment date.';
    } elseif ($date < date('Y-m-d')) {
        $errors[] = 'The appointment date cannot be in the past.';
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) {
        $errors[] = 'Please choose a valid appointment time.';
    } elseif ($date === date('Y-m-d') && $time <= date('H:i')) {
        $errors[] = 'Please choose a time later than now for today.';
    }

    if (!$errors) {
        // The child must belong to this parent.
        $stmt = $conn->prepare('SELECT id FROM children WHERE id = ? AND parent_id = ?');
        $stmt->bind_param('ii', $childId, $parentId);
        $stmt->execute();
        $ownsChild = (bool) $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$ownsChild) {
            $errors[] = 'That child profile does not belong to your account.';
        }
    }

    if (!$errors) {
        // Reserve one dose and create the booking atomically: the stock
        // decrement only succeeds while a dose is still available at the
        // chosen hospital, so two parents cannot book the last dose twice.
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare(
                "UPDATE vaccines
                 SET vaccines_qty = vaccines_qty - 1,
                     status = IF(vaccines_qty - 1 <= 0, 'unavailable', status)
                 WHERE id = ? AND hospital_id = ? AND status = 'available' AND vaccines_qty > 0"
            );
            $stmt->bind_param('ii', $vaccineId, $hospitalId);
            $stmt->execute();
            $reserved = $stmt->affected_rows === 1;
            $stmt->close();

            if (!$reserved) {
                $conn->rollback();
                $errors[] = 'That vaccine just went out of stock at the chosen hospital. Please pick another vaccine or hospital.';
            } else {
                $parentName = (string) ($_SESSION['parent_name'] ?? '');
                $stmt = $conn->prepare(
                    "INSERT INTO appointments
                        (name, parent_name, child_id, hospital_id, vaccine_id, email, appointment_date, appointment_time, status, parent_id)
                     VALUES ('', ?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
                );
                $stmt->bind_param('siiisssi', $parentName, $childId, $hospitalId, $vaccineId, $email, $date, $time, $parentId);
                $stmt->execute();
                $appointmentId = (int) $stmt->insert_id;
                $stmt->close();
                $conn->commit();

                $_SESSION['flash'] = 'Appointment #' . $appointmentId . ' booked. It is Pending until the hospital approves it — track it here any time.';
                header('Location: appointments.php');
                exit;
            }
        } catch (Throwable $e) {
            $conn->rollback();
            $errors[] = 'Booking could not be completed. Please try again.';
        }
    }
    $selectedHospital = $hospitalId;
}
?>
<div class="container py-5">
    <div class="row gx-5 align-items-start">
        <div class="col-lg-5 mb-5 mb-lg-0">
            <span class="vax-eyebrow">Book Appointment</span>
            <h1 class="display-5 mb-3">Schedule a vaccination for your child</h1>
            <p class="text-muted mb-4">Choose a hospital first — VaxiCare then lists only the vaccines that hospital actually has in stock. Confirming reserves one dose for your child, and the booking starts as <strong>Pending</strong> until the hospital approves it.</p>
            <ol class="text-muted">
                <li class="mb-2">Pick a hospital and an in-stock vaccine.</li>
                <li class="mb-2">Choose your registered child, date and time.</li>
                <li>Track approval under <a href="appointments.php">My Appointments</a>.</li>
            </ol>
            <?php if (!$children): ?>
                <div class="alert alert-warning vax-flash mt-4">
                    You have not registered a child yet.
                    <a href="add_child.php" class="alert-link">Register your child</a> first, then come back to book.
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-7">
            <div class="vax-panel">
                <h2 class="h3 mb-4">Appointment details</h2>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger vax-flash"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
                <form method="post" id="bookingForm">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="hospital_id">Hospital</label>
                            <select class="form-select" id="hospital_id" name="hospital_id" required>
                                <option value="">Choose hospital…</option>
                                <?php foreach ($hospitals as $h): ?>
                                    <option value="<?= (int) $h['id'] ?>" <?= $selectedHospital === (int) $h['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($h['hospital_name'] . ' — ' . $h['address']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="vaccine_id">Vaccine (in stock at this hospital)</label>
                            <select class="form-select" id="vaccine_id" name="vaccine_id" required <?= $selectedHospital ? '' : 'disabled' ?>>
                                <option value=""><?= $selectedHospital ? 'Select vaccine…' : 'Choose a hospital first' ?></option>
                                <?php foreach ($vaccines as $v): ?>
                                    <option value="<?= (int) $v['id'] ?>">
                                        <?= htmlspecialchars($v['name']) ?> — <?= (int) $v['vaccines_qty'] ?> dose(s) left
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($selectedHospital && !$vaccines): ?>
                                <div class="form-text text-danger">No vaccines are in stock at this hospital right now. Please choose another hospital.</div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="child_id">Child</label>
                            <select class="form-select" id="child_id" name="child_id" required>
                                <option value="">Select child…</option>
                                <?php foreach ($children as $c): ?>
                                    <option value="<?= (int) $c['id'] ?>">
                                        <?= htmlspecialchars(trim($c['first_name'] . ' ' . $c['last_name'])) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="email">Your email</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="date">Date</label>
                            <input type="date" class="form-control" id="date" name="date" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="time">Time</label>
                            <input type="time" class="form-control" id="time" name="time" required>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">
                                <i class="fa fa-calendar-check me-2"></i>Confirm Appointment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    // Reload with the chosen hospital so its in-stock vaccines are listed.
    document.getElementById('hospital_id').addEventListener('change', function () {
        if (this.value) window.location.href = 'appointment.php?hid=' + encodeURIComponent(this.value);
    });
</script>
<?php include __DIR__ . '/footer.php'; ?>
