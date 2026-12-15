<?php
// Homepage live search (AJAX fragment). Included at the top of index.php;
// a POST with a category answers with result cards and exits.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category'])) {
    require_once __DIR__ . '/connection.php';
    $category = (string) $_POST['category'];
    $search = trim((string) ($_POST['search'] ?? ''));
    $term = '%' . $search . '%';

    if ($category === '2') {
        $stmt = $conn->prepare(
            "SELECT v.name, v.vaccines_detail, v.vaccines_qty, v.status, h.id AS hospital_id, h.hospital_name
             FROM vaccines v JOIN hospitals h ON h.id = v.hospital_id
             WHERE v.name LIKE ? AND v.status = 'available' AND v.vaccines_qty > 0
             ORDER BY v.vaccines_qty DESC LIMIT 6"
        );
    } else {
        $stmt = $conn->prepare(
            "SELECT id, hospital_name, address, phone, status FROM hospitals
             WHERE (hospital_name LIKE ? OR address LIKE ?) AND status = 'active'
             ORDER BY hospital_name LIMIT 6"
        );
    }
    if ($category === '2') $stmt->bind_param('s', $term); else $stmt->bind_param('ss', $term, $term);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo '<div class="container"><div class="row g-4">';
    if (!$rows) {
        echo '<div class="col-12"><div class="alert alert-warning vax-flash text-center">No results found. Try another name or area.</div></div>';
    }
    foreach ($rows as $row) {
        echo '<div class="col-md-4">';
        if ($category === '2') {
            echo '<article class="vaccine-card h-100 p-4"><h3 class="h5">' . htmlspecialchars($row['name']) . '</h3>'
                . '<p class="text-muted">' . htmlspecialchars($row['vaccines_detail'] ?? '') . '</p>'
                . '<p class="mb-1"><strong>Hospital:</strong> ' . htmlspecialchars($row['hospital_name']) . '</p>'
                . '<p class="mb-3"><strong>Stock:</strong> ' . (int) $row['vaccines_qty'] . ' dose(s)</p>'
                . '<a href="appointment.php?hid=' . (int) $row['hospital_id'] . '" class="btn btn-primary px-4">Book Appointment</a></article>';
        } else {
            echo '<article class="hospital-card h-100 p-4"><h3 class="h5">' . htmlspecialchars($row['hospital_name']) . '</h3>'
                . '<p class="mb-1"><i class="fa fa-map-marker-alt text-primary me-2"></i>' . htmlspecialchars($row['address']) . '</p>'
                . '<p class="mb-3"><i class="fa fa-phone-alt text-primary me-2"></i>' . htmlspecialchars($row['phone']) . '</p>'
                . '<a href="appointment.php?hid=' . (int) $row['id'] . '" class="btn btn-primary px-4">Book Appointment</a></article>';
        }
        echo '</div>';
    }
    echo '</div></div>';
    exit;
}
