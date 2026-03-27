<?php
// =============================================================
//  public/admin/ajax_student_tests.php
//  Returns JSON map of test_type => latest result for a student
//  Called by the Encode modal when a student is selected
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

header('Content-Type: application/json');

$studentId = (int) ($_GET['student_id'] ?? 0);
if (!$studentId) {
    echo json_encode([]);
    exit;
}

// Get latest result per test type
$stmt = db()->prepare(
    'SELECT test_type, result, test_date, remarks
       FROM medical_records
      WHERE student_id = ?
      ORDER BY test_date DESC'
);
$stmt->execute([$studentId]);
$rows = $stmt->fetchAll();

// Build map: test_type => { result, test_date, remarks }
$map = [];
foreach (REQUIRED_TESTS as $t) {
    $map[$t] = null;
}
foreach ($rows as $row) {
    if (array_key_exists($row['test_type'], $map) && $map[$row['test_type']] === null) {
        $map[$row['test_type']] = [
            'result'    => $row['result'],
            'test_date' => $row['test_date'],
            'remarks'   => $row['remarks'] ?? '',
        ];
    }
}

echo json_encode($map);
