<?php
require_once '../includes/session.php';

$role = $_SESSION['user']['role'];

switch ($role) {
    case 'admin':
        header("Location: admin/");
        break;
    case 'operator':
        header("Location: operator/");
        break;
    case 'warga':
        header("Location: warga/");
        break;
    default:
        echo "Halo " . $_SESSION['user']['nama'] . ". Dashboard belum tersedia.";
}
