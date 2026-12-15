<?php
/**
 * VaxiCare Assistant endpoint.
 *
 * A lightweight, database-grounded assistant: it answers from the live
 * hospitals / vaccines / appointments tables in this project, so replies
 * reflect real stock and real booking status. No external service or
 * paid key is required, which keeps the demo runnable offline on XAMPP.
 * It gives navigation and availability help only — never medical advice.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/connection.php';

header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
$question = trim((string) ($data['message'] ?? $_POST['message'] ?? $_GET['message'] ?? ''));
$q = mb_strtolower($question);

function vaxReply(string $answer, array $links = []): void
{
    echo json_encode(['answer' => $answer, 'links' => $links], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($question === '') {
    vaxReply('Ask me about vaccine availability, hospitals, booking an appointment, or tracking your appointments.');
}

$has = static fn(array $words): bool => (bool) array_filter($words, static fn($w) => str_contains($q, $w));

// 1) A named vaccine: answer with live stock per hospital.
$stmt = $conn->prepare(
    "SELECT v.name, v.vaccines_detail, v.vaccines_qty, v.status, h.hospital_name, h.address
     FROM vaccines v JOIN hospitals h ON h.id = v.hospital_id
     WHERE LOWER(v.name) LIKE CONCAT('%', ?, '%')
     ORDER BY v.vaccines_qty DESC LIMIT 6"
);
$probe = preg_replace('/[^a-z0-9\- ]/', ' ', $q);
$stmt->bind_param('s', $probe);
$stmt->execute();
$named = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
// The LIKE above only matches when the whole question is inside a vaccine
// name, so also try each meaningful word as a vaccine-name probe.
if (!$named) {
    foreach (array_filter(explode(' ', $probe), static fn($w) => strlen($w) >= 3) as $word) {
        $stmt = $conn->prepare(
            "SELECT v.name, v.vaccines_detail, v.vaccines_qty, v.status, h.hospital_name, h.address
             FROM vaccines v JOIN hospitals h ON h.id = v.hospital_id
             WHERE LOWER(v.name) LIKE CONCAT('%', ?, '%')
             ORDER BY v.vaccines_qty DESC LIMIT 6"
        );
        $stmt->bind_param('s', $word);
        $stmt->execute();
        $named = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        if ($named) {
            break;
        }
    }
}
if ($named && $has(['available', 'stock', 'where', 'have', 'get', 'vaccine', 'dose', 'quantity', 'near'])) {
    $lines = [];
    foreach ($named as $row) {
        $state = ((int) $row['vaccines_qty'] > 0 && $row['status'] === 'available')
            ? $row['vaccines_qty'] . ' dose(s) in stock'
            : 'currently out of stock';
        $lines[] = '• ' . $row['name'] . ' at ' . $row['hospital_name'] . ' (' . $row['address'] . ') — ' . $state . '.';
    }
    vaxReply(
        "Here is the live availability I found:\n" . implode("\n", $lines) .
        "\nOpen Book Appointment, choose that hospital and vaccine, then pick your child and a date.",
        [['label' => 'Book Appointment', 'href' => 'appointment.php'], ['label' => 'Search Vaccines', 'href' => 'search-vaccines.php']]
    );
}

// 2) Tracking: only the signed-in parent's own appointments.
if ($has(['track', 'status', 'my appointment', 'booked', 'booking status', 'upcoming'])) {
    if (empty($_SESSION['parent_id'])) {
        vaxReply(
            'Log in as a parent first, then open My Appointments — every booking shows its live status there: pending, approved, completed or rejected.',
            [['label' => 'Parent Login', 'href' => 'login.php']]
        );
    }
    $stmt = $conn->prepare(
        "SELECT a.appointment_date, a.appointment_time, a.status,
                c.first_name, v.name AS vaccine_name, h.hospital_name
         FROM appointments a
         JOIN children c ON c.id = a.child_id
         JOIN vaccines v ON v.id = a.vaccine_id
         JOIN hospitals h ON h.id = a.hospital_id
         WHERE a.parent_id = ?
         ORDER BY a.appointment_date DESC, a.appointment_time DESC LIMIT 5"
    );
    $parentId = (int) $_SESSION['parent_id'];
    $stmt->bind_param('i', $parentId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    if (!$rows) {
        vaxReply('You have no appointments yet. Book one and it will appear here with its status.',
            [['label' => 'Book Appointment', 'href' => 'appointment.php']]);
    }
    $lines = array_map(static fn($r) =>
        '• ' . $r['first_name'] . ' — ' . $r['vaccine_name'] . ' at ' . $r['hospital_name'] .
        ' on ' . date('M d, Y', strtotime($r['appointment_date'])) . ' (' . ucfirst($r['status']) . ')', $rows);
    vaxReply("Your latest appointments:\n" . implode("\n", $lines),
        [['label' => 'My Appointments', 'href' => 'appointments.php']]);
}

// 3) How to book / register a child.
if ($has(['book', 'appointment', 'schedule', 'register child', 'add child', 'how'])) {
    vaxReply(
        "Booking takes four steps:\n1. Create a parent account and log in.\n2. Register your child (name, date of birth, blood group).\n3. Open Book Appointment and choose a hospital — only vaccines in stock at that hospital are listed.\n4. Pick the vaccine, child, date and time, then confirm. One dose is reserved from stock and the booking appears under My Appointments as Pending until the hospital approves it.",
        [['label' => 'Register Child', 'href' => 'add_child.php'], ['label' => 'Book Appointment', 'href' => 'appointment.php']]
    );
}

// 4) Hospitals list (live).
if ($has(['hospital', 'clinic', 'centre', 'center', 'where'])) {
    $rows = $conn->query(
        "SELECT hospital_name, address, phone FROM hospitals WHERE status = 'active' ORDER BY hospital_name LIMIT 6"
    )->fetch_all(MYSQLI_ASSOC);
    $lines = array_map(static fn($r) => '• ' . $r['hospital_name'] . ' — ' . $r['address'] . ' · ' . $r['phone'], $rows);
    vaxReply("Active hospitals in VaxiCare right now:\n" . implode("\n", $lines),
        [['label' => 'Search Hospitals', 'href' => 'search-hospital.php']]);
}

// 5) Reports / records.
if ($has(['report', 'record', 'history', 'certificate', 'completed'])) {
    vaxReply(
        'Completed vaccinations are collected under Reports, with the child, vaccine, hospital and date for each one. Appointments still pending or approved stay under My Appointments until the hospital marks them completed.',
        [['label' => 'Vaccination Reports', 'href' => 'vaccine_report.php'], ['label' => 'My Appointments', 'href' => 'appointments.php']]
    );
}

// 6) Available vaccines overview (live counts).
if ($has(['vaccine', 'available', 'stock', 'list'])) {
    $rows = $conn->query(
        "SELECT name, SUM(vaccines_qty) AS total FROM vaccines
         WHERE status = 'available' AND vaccines_qty > 0
         GROUP BY name ORDER BY total DESC LIMIT 8"
    )->fetch_all(MYSQLI_ASSOC);
    $lines = array_map(static fn($r) => '• ' . $r['name'] . ' — ' . $r['total'] . ' dose(s) across hospitals', $rows);
    vaxReply("Vaccines in stock right now:\n" . implode("\n", $lines) .
        "\nAsk me about a specific one, for example: “Is the Polio vaccine available?”",
        [['label' => 'Search Vaccines', 'href' => 'search-vaccines.php']]);
}

// 7) Medical-advice boundary.
if ($has(['side effect', 'fever', 'safe', 'should i', 'dose for', 'medicine', 'sick'])) {
    vaxReply('I can help with availability, hospitals, booking and tracking, but I cannot give medical advice. Please ask the hospital or your child\'s doctor about suitability and side effects before booking.');
}

vaxReply(
    "I can help with:\n• Vaccine availability — “Is the MMR vaccine available?”\n• Hospitals — “Which hospitals are active?”\n• Booking — “How do I book an appointment?”\n• Tracking — “What is my appointment status?”",
    [['label' => 'Search Vaccines', 'href' => 'search-vaccines.php'], ['label' => 'Book Appointment', 'href' => 'appointment.php']]
);
