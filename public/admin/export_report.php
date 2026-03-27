<?php
// =============================================================
//  public/admin/export_report.php  —  CSV download
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="mers_report_' . date('Ymd_His') . '.csv"');

$out = fopen('php://output', 'w');

// Header row
$head = ['Student ID', 'Last Name', 'First Name', 'Course', 'Year'];
foreach (REQUIRED_TESTS as $t) $head[] = $t;
$head[] = 'Eligible';
$head[] = 'Certificate Status';
fputcsv($out, $head);

// Data rows
foreach (StudentModel::all() as $s) {
    $ts   = MedicalModel::latestStatusByStudent($s['id']);
    $cert = CertificateModel::latestByStudent($s['id']);

    $row = [
        $s['student_code'],
        $s['last_name'],
        $s['first_name'],
        $s['course'],
        $s['year_level'],
    ];
    foreach (REQUIRED_TESTS as $t) {
        $row[] = $ts[$t]['result'] ?? 'Not Taken';
    }
    $row[] = $s['passed_count'] >= 5 ? 'Yes' : 'No';
    $row[] = $cert['status'] ?? 'No Request';

    fputcsv($out, $row);
}
fclose($out);
exit;
