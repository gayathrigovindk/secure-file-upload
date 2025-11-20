<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized. Please <a href='login.php'>login</a> first.");
}

$user_id = $_SESSION['user_id'];
$ip = $_SERVER['REMOTE_ADDR'];

$allowed_extensions = ['jpg', 'png', 'pdf', 'docx'];
$max_size = 5 * 1024 * 1024; // 5MB

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $file = $_FILES['file'];
    $filename = $file['name'];
    $file_tmp = $file['tmp_name'];
    $filesize = $file['size'];

    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed_extensions)) {
        $stmt = $conn->prepare("INSERT INTO logs (user_id, ip_address, file_name, status)
                                VALUES (?, ?, ?, 'rejected')");
        $stmt->bind_param("iss", $user_id, $ip, $filename);
        $stmt->execute();

        die("Error: Invalid file type!");
    }

    if ($filesize > $max_size) {
        die("Error: File is too large!");
    }

    $clean_name = preg_replace("/[^A-Za-z0-9.\-_]/", "_", $filename);
    $new_name = uniqid() . "_" . $clean_name;

    $upload_dir = "uploads/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (move_uploaded_file($file_tmp, $upload_dir . $new_name)) {

        $stmt = $conn->prepare("INSERT INTO uploads (user_id, filename) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $new_name);
        $stmt->execute();

        $stmt = $conn->prepare("INSERT INTO logs (user_id, ip_address, file_name, status)
                                VALUES (?, ?, ?, 'success')");
        $stmt->bind_param("iss", $user_id, $ip, $new_name);
        $stmt->execute();

        echo "File uploaded successfully!";
    } else {
        echo "Error uploading file!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Upload – Upload File</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="card">
        <h1>Upload a File</h1>
        <p class="subtitle">Allowed: .jpg, .png, .pdf, .docx – Max size 5 MB.</p>

        <?php
        
        if (!empty($uploadMessage ?? '')) {
            echo '<div class="message-info">'.htmlspecialchars($uploadMessage).'</div>';
        }
        ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select file</label>
                <input type="file" name="file" required>
            </div>

            <button type="submit" class="btn">Upload</button>
            <a href="login.php" class="btn btn-secondary">Logout</a>
        </form>

        <div class="link-row">
            <span>Quick links:</span>
            <a href="files.php">View my files</a>
            <span>•</span>
            <a href="logs.php">View logs</a>
        </div>
    </div>
</div>
</body>
</html>