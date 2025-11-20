<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized. Please <a href='login.php'>login</a> first.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, filename, uploaded_at FROM uploads WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Upload – My Files</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page card-wide">
    <div class="card">
        <h1>My Uploaded Files</h1>
        <p class="subtitle">Download previously uploaded documents.</p>

        <div class="link-row">
            <a href="upload.php">⬆ Upload new file</a>
            <span>•</span>
            <a href="logs.php">View logs</a>
            <span>•</span>
            <a href="login.php">Logout</a>
        </div>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Filename</th>
                    <th>Uploaded At</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['filename']); ?></td>
                    <td><?php echo htmlspecialchars($row['uploaded_at']); ?></td>
                    <td><a href="download.php?id=<?php echo $row['id']; ?>">Download</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>