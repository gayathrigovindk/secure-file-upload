<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // var_dump($_POST);

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($uid, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && $password === $hashed_password) {
        $_SESSION['user_id'] = $uid;
        header("Location: upload.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Upload - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="card">
        <h1>Login ⏳</h1>
        <p class="subtitle">Sign in to upload and manage your secure files.</p>

        <?php if (!empty($error)): ?>
            <div class="message-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input class="input" type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input class="input" type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</div>
</body>
</html>