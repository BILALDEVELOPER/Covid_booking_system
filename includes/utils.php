
<?php
// includes/utils.php
// General utilities: sanitize, redirect, flash messages, date helpers, CSV export.

require_once __DIR__ . '/session.php';

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: {$path}");
    exit;
}

// Simple flash messaging using session
function set_flash($type, $msg) {
    $_SESSION['flash'][$type] = $msg;
}
function get_flash($type) {
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}


if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}


function period_date_range($period, $refDate) {
    // Returns [startDate, endDate] (inclusive) for 'day'|'week'|'month'
    $ref = new DateTime($refDate);
    if ($period === 'day') {
        $start = clone $ref;
        $end = clone $ref;
    } elseif ($period === 'week') {
        $start = clone $ref;
        $start->modify('monday this week');
        $end = clone $start;
        $end->modify('sunday this week');
    } else { // month
        $start = new DateTime($ref->format('Y-m-01'));
        $end = clone $start;
        $end->modify('last day of this month');
    }
    return [$start->format('Y-m-d'), $end->format('Y-m-d')];
}

function export_csv($filename, $headers, $rows) {
    $dir = __DIR__ . '/../exports';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $path = $dir . '/' . $filename;
    $f = fopen($path, 'w');
    fputcsv($f, $headers);
    foreach ($rows as $r) {
        fputcsv($f, $r);
    }
    fclose($f);
    return $path;
}
?>
