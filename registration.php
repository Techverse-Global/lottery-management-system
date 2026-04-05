<?php
session_start();
include_once 'config/database.php';
include_once 'student/check_login.php';
include_once 'includes/public_layout.php';

$lotteryId = isset($_GET['lottery_id']) ? (int) $_GET['lottery_id'] : 0;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $lotteryId = (int) ($_POST['lottery_id'] ?? 0);

    if ($studentId === '' || $name === '' || $email === '' || $phone === '' || $lotteryId <= 0) {
        $errorMessage = 'Please complete all required fields before submitting your application.';
    } else {
        $lotteryStmt = $conn->prepare("SELECT lottery_id FROM lotteries WHERE lottery_id = ? AND status = 'Open'");
        $lotteryStmt->bind_param('i', $lotteryId);
        $lotteryStmt->execute();
        $lotteryResult = $lotteryStmt->get_result();

        if ($lotteryResult->num_rows === 0) {
            $errorMessage = 'The selected lottery is no longer available for registration.';
        } else {
            $userStmt = $conn->prepare("SELECT user_id FROM users WHERE student_id = ? OR email = ?");
            $userStmt->bind_param('ss', $studentId, $email);
            $userStmt->execute();
            $userResult = $userStmt->get_result();

            if ($userResult->num_rows > 0) {
                $user = $userResult->fetch_assoc();
                $userId = (int) $user['user_id'];
            } else {
                $hashedPassword = password_hash($studentId, PASSWORD_DEFAULT);
                $insertUserStmt = $conn->prepare("INSERT INTO users (student_id, name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
                $insertUserStmt->bind_param('sssss', $studentId, $name, $email, $phone, $hashedPassword);

                if (!$insertUserStmt->execute()) {
                    $errorMessage = 'We could not create the student profile right now. Please try again.';
                }

                $userId = $conn->insert_id;
            }

            if ($errorMessage === '') {
                $entryStmt = $conn->prepare("SELECT entry_id FROM lottery_entries WHERE user_id = ? AND lottery_id = ?");
                $entryStmt->bind_param('ii', $userId, $lotteryId);
                $entryStmt->execute();
                $entryResult = $entryStmt->get_result();

                if ($entryResult->num_rows > 0) {
                    $errorMessage = 'You have already applied for this lottery.';
                } else {
                    $insertEntryStmt = $conn->prepare("INSERT INTO lottery_entries (user_id, lottery_id) VALUES (?, ?)");
                    $insertEntryStmt->bind_param('ii', $userId, $lotteryId);

                    if ($insertEntryStmt->execute()) {
                        $_SESSION['auth_success_message'] = 'Registration completed successfully. Sign in with your student ID and use the same student ID as your initial password.';
                        header('Location: student/login');
                        exit();
                    }

                    $errorMessage = 'Your application could not be submitted. Please try again.';
                }
            }
        }
    }
}

$openLotteries = [];
$lotteriesResult = $conn->query("SELECT lottery_id, title, draw_date FROM lotteries WHERE status = 'Open' ORDER BY draw_date ASC");
if ($lotteriesResult) {
    while ($row = $lotteriesResult->fetch_assoc()) {
        $openLotteries[] = $row;
    }
}

render_public_head('Apply');
render_public_nav('register');
?>

<main class="page-shell">
    <div class="container">
        <section class="hero-panel fade-in mb-4">
            <div class="spotlight-grid align-items-center">
                <div>
                    <span class="eyebrow"><i class='bx bx-edit-alt'></i> Lottery Application</span>
                    <h1 class="display-4 mb-3">Apply to an ESTAM lottery through a guided, professional form.</h1>
                    <p class="hero-copy mb-0">The application page now clearly supports the full lottery flow: identify the student, choose a live lottery, submit once, and continue to account access after a successful entry.</p>
                </div>
                <div class="hero-showcase">
                    <div class="mini-stat-row">
                        <div class="mini-stat">
                            <span>Open lotteries</span>
                            <strong><?php echo count($openLotteries); ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>First password</span>
                            <strong>Student ID</strong>
                        </div>
                        <div class="mini-stat">
                            <span>Submission mode</span>
                            <strong>Secure</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="application-shell">
            <section class="surface-section">
                <div class="section-heading">
                    <h2 class="mb-2">Student lottery application form</h2>
                    <p class="mb-0">Complete the fields below carefully to create your profile and submit your lottery entry.</p>
                </div>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                <?php endif; ?>

                <form method="POST" action="register" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="student_id" class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="student_id" name="student_id" placeholder="Enter institutional ID" required>
                        </div>
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter official student name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="student@estam.edu" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter active phone number" required>
                        </div>
                        <div class="col-12">
                            <label for="lottery_id" class="form-label">Select Lottery</label>
                            <select class="form-select" id="lottery_id" name="lottery_id" required>
                                <option value="">Choose an open lottery</option>
                                <?php foreach ($openLotteries as $lottery): ?>
                                    <option value="<?php echo (int) $lottery['lottery_id']; ?>" <?php echo (int) $lottery['lottery_id'] === $lotteryId ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($lottery['title']); ?> - Draw <?php echo date('F j, Y', strtotime($lottery['draw_date'])); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <button type="submit" class="btn btn-primary">Submit Lottery Entry</button>
                        <a href="lotteries" class="btn btn-outline-secondary">See All Lotteries</a>
                    </div>
                </form>
            </section>

            <aside class="surface-section">
                <div class="section-heading">
                    <h2 class="mb-2">Important notes</h2>
                    <p class="mb-0">Use these checks to avoid registration mistakes.</p>
                </div>
                <div class="application-note-list">
                    <article class="info-card">
                        <h3 class="h6">Use your real student record</h3>
                        <p class="text-muted mb-0">Your student ID, name, and email should match official university information.</p>
                    </article>
                    <article class="info-card">
                        <h3 class="h6">One entry per lottery</h3>
                        <p class="text-muted mb-0">The system prevents duplicate applications for the same lottery.</p>
                    </article>
                    <article class="info-card">
                        <h3 class="h6">First login credentials</h3>
                        <p class="text-muted mb-0">After submission, use your student ID as the initial password and change it from the dashboard.</p>
                    </article>
                </div>
            </aside>
        </div>
    </div>
</main>

<script>
(function () {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

<?php render_public_footer(); ?>
