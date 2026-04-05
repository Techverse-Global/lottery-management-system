<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login');
    exit();
}

$studentId = $_SESSION['student_id'];
$studentName = $_SESSION['student_name'];
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE student_id = ?");
    $stmt->bind_param('s', $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        $errorMessage = 'Current password is incorrect.';
    } elseif ($newPassword !== $confirmPassword) {
        $errorMessage = 'New password and confirmation do not match.';
    } elseif (strlen($newPassword) < 6) {
        $errorMessage = 'New password must be at least 6 characters long.';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE student_id = ?");
        $updateStmt->bind_param('ss', $hashedPassword, $studentId);
        $updateStmt->execute();
        $successMessage = 'Password updated successfully.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - ESTAM Lottery Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/variables.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/main.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg estam-navbar">
        <div class="container">
            <a class="navbar-brand" href="dashboard">
                <span class="brand-mark"><i class='bx bxs-graduation'></i></span>
                <span><small>ESTAM University</small>Lottery Portal</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="results">My Results</a></li>
                    <li class="nav-item"><a class="nav-link" href="lotteries">All Lotteries</a></li>
                </ul>
                <div class="navbar-actions">
                    <span class="user-pill"><i class='bx bx-user-circle'></i><?php echo htmlspecialchars($studentName); ?></span>
                    <a class="btn btn-sm btn-light" href="logout">Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="dashboard-shell">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <section class="panel-card">
                        <div class="panel-header">
                            <div>
                                <h2 class="h4">Update your password</h2>
                                <p class="text-muted mb-0">Keep your lottery account secure by replacing the default password.</p>
                            </div>
                        </div>

                        <?php if ($successMessage !== ''): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
                        <?php endif; ?>

                        <?php if ($errorMessage !== ''): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="change-password">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                            </div>
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                            </div>
                            <div class="d-flex gap-3 flex-wrap">
                                <button type="submit" class="btn btn-primary">Save Password</button>
                                <a href="dashboard" class="btn btn-outline-secondary">Back to Dashboard</a>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
