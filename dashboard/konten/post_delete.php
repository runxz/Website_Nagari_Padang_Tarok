<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM posts WHERE id = $id");
header("Location: post.php");
