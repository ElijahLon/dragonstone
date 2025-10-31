<?php
session_start();
require_once 'inc/db.php';
$db = db();
$errors = [];

$email = $_SESSION['otp_email'] ?? '';
if (!$email) { header('Location: register.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);
    $stmt = $db->prepare("SELECT user_id, otp_code, otp_expires FROM users WHERE email = ? AND is_verified = 0 LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        if (new DateTime() > new DateTime($user['otp_expires'])) $errors[] = "OTP expired. Register again.";
        elseif ($otp == $user['otp_code']) {
            $stmt = $db->prepare("UPDATE users SET is_verified = 1, otp_code = NULL, otp_expires = NULL WHERE user_id = ?");
            $stmt->bind_param("i", $user['user_id']);
            $stmt->execute();
            unset($_SESSION['otp_email']);
            $_SESSION['success'] = "Email verified! You can now log in.";
            header("Location: login.php");
            exit;
        } else $errors[] = "Invalid OTP.";
    } else $errors[] = "No pending verification for this email.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify OTP - DragonStone</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f7f7f7; }
.card { border-radius: 1rem; animation: fadeIn 0.8s; }
@keyframes fadeIn { from {opacity:0; transform: translateY(-20px);} to {opacity:1; transform:translateY(0);} }
input, button { border-radius: 0.5rem; }
button:hover { transform: scale(1.02); transition: 0.2s; }
</style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
<div class="card p-4 shadow-lg" style="width: 360px;">
    <h4 class="mb-3 text-center">Verify Email</h4>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="otp" placeholder="Enter OTP" required autofocus>
        </div>
        <button type="submit" class="btn btn-dark w-100 py-2">Verify</button>
    </form>
    <div class="mt-3 text-center">
        <a href="register.php" class="text-decoration-none">&larr; Back to Register</a>
    </div>
</div>
</body>
</html>
