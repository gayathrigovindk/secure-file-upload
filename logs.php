<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT ip_address, file_name, status, log_time 
                        FROM logs 
                        WHERE user_id = ?
                        ORDER BY log_time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Upload – Logs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page card-wide">
    <div class="card">
        <h1>Upload Activity Logs</h1>
        <p class="subtitle">Every upload attempt is logged with IP, status and time.</p>

        <div class="link-row">
            <a href="upload.php">⬆ Upload page</a>
            <span>•</span>
            <a href="files.php">My files</a>
            <span>•</span>
            <a href="login.php">Logout</a>
        </div>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>IP Address</th>
                    <th>File Name</th>
                    <th>Status</th>
                    <th>Time</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['ip_address']); ?></td>
                    <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                    <td class="<?php echo $row['status'] === 'success' ? 'status-success' : 'status-rejected'; ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['log_time']); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>