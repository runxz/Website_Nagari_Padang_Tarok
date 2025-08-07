<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM contents WHERE id = $id");
header("Location: konten.php");
