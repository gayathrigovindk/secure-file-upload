<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized.");
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$file_id = (int) $_GET['id'];

// files to be shown for the user
$stmt = $conn->prepare("SELECT filename FROM uploads WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $file_id, $user_id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($filename);
$stmt->fetch();

if ($stmt->num_rows === 0) {
    die("File not found.");
}

$path = __DIR__ . "/uploads/" . $filename;

if (!file_exists($path)) {
    die("File missing on server.");
}

header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($filename) . "\"");
header("Content-Length: " . filesize($path));
readfile($path);
exit;