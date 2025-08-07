<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM menus WHERE id = $id");
header("Location: menu.php");
