<?php
session_start();

$type = $_GET['type'] ?? 'user';


if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك بالوصول ";
    exit;
}

if ($type === 'admin') {
    echo "هذا تقرير المدير";
} else {
    echo "هذا تقرير المستخدم";
}
?>
