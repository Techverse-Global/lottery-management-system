<?php
session_start();
include_once '../config/database.php';

if (isset($_SESSION['student_id'])) {
    header('Location: dashboard');
    exit();
}

$error = '';
$success = $_SESSION['auth_success_message'] ?? '';
unset($_SESSION['auth_success_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT student_id, name, password FROM users WHERE student_id = ?");
    $stmt->bind_param('s', $studentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['student_name'] = $user['name'];
            header('Location: dashboard');
            exit();
        }
    }

    $error = 'Invalid student ID or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | ESTAM Opportunity Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/variables.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/main.css" rel="stylesheet">
    <link href="/Lottery_Management_System/css/style.css" rel="stylesheet">
</head>
<body>
    <main class="auth-shell">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <section class="auth-card fade-in">
                        <div class="auth-brand text-center">
                            <div class="brand-mark mx-auto mb-3"><i class='bx bxs-graduation'></i></div>
                            <p class="eyebrow justify-content-center d-inline-flex mb-2">ESTAM University</p>
                            <h1 class="h2 mb-2">Student login</h1>
                            <p class="mb-0">Access your dashboard, review active entries, and track lottery outcomes.</p>
                        </div>

                        <?php if ($success !== ''): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="login">
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Student ID</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-id-card'></i></span>
                                    <input type="text" class="form-control" name="student_id" id="student_id" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
                                    <input type="password" class="form-control" name="password" id="password" required>
                                </div>
                            </div>

                            <p class="helper-text small mb-4">First-time access uses your student ID as the default password.</p>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Sign In</button>
                                <a href="../home" class="btn btn-outline-secondary">Back to Home</a>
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
