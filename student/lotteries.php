<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login');
    exit();
}

$studentId = $_SESSION['student_id'];
$studentName = $_SESSION['student_name'];
$userId = 0;
$lotteries = [];

// Get user_id
$userStmt = $conn->prepare("SELECT user_id FROM users WHERE student_id = ?");
$userStmt->bind_param('s', $studentId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 1) {
    $user = $userResult->fetch_assoc();
    $userId = (int) $user['user_id'];
}

// Get all lotteries with user's application status
if ($userId > 0) {
    $stmt = $conn->prepare("SELECT l.lottery_id, l.title, l.description, l.draw_date, l.status,
        (SELECT COUNT(*) FROM lottery_entries WHERE lottery_id = l.lottery_id) AS participant_count,
        EXISTS(SELECT 1 FROM lottery_entries WHERE lottery_id = l.lottery_id AND user_id = ?) AS has_applied
        FROM lotteries l
        ORDER BY 
            CASE l.status WHEN 'Open' THEN 0 WHEN 'Closed' THEN 1 ELSE 2 END,
            l.draw_date ASC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $lotteries[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Lotteries - Student Dashboard</title>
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
                    <li class="nav-item"><a class="nav-link active" href="lotteries">All Lotteries</a></li>
                </ul>
                <div class="navbar-actions">
                    <span class="user-pill"><i class='bx bx-user-circle'></i><?php echo htmlspecialchars($studentName); ?></span>
                    <a class="btn btn-sm btn-outline-light" href="change-password">Password</a>
                    <a class="btn btn-sm btn-light" href="logout">Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="dashboard-shell">
        <div class="container">
            <section class="dashboard-hero mb-4">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <p class="eyebrow mb-2">Available Opportunities</p>
                        <h1 class="h2 mb-3">All Lotteries</h1>
                        <p class="mb-0">Browse all ESTAM lotteries. Join open draws or view results of completed ones.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="dashboard-stat">
                            <small>Total Lotteries</small>
                            <strong><?php echo count($lotteries); ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel-card">
                <div class="panel-header">
                    <div>
                        <h2 class="h4">Lottery Directory</h2>
                        <p class="text-muted mb-0">All available and past lotteries.</p>
                    </div>
                    <a href="dashboard" class="btn btn-primary btn-sm">Back to Dashboard</a>
                </div>

                <?php if (!empty($lotteries)): ?>
                    <div class="row g-4">
                        <?php foreach ($lotteries as $lottery): ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="lottery-tile">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                        <h3 class="h6 mb-0"><?php echo htmlspecialchars($lottery['title']); ?></h3>
                                        <span class="soft-badge <?php echo strtolower($lottery['status']); ?>">
                                            <?php echo htmlspecialchars($lottery['status']); ?>
                                        </span>
                                    </div>
                                    <p class="text-muted mb-3"><?php echo htmlspecialchars($lottery['description']); ?></p>
                                    <div class="lottery-meta mb-3">
                                        <span><i class='bx bx-calendar-event'></i> <?php echo date('F j, Y', strtotime($lottery['draw_date'])); ?></span>
                                        <span><i class='bx bx-group'></i> <?php echo (int) $lottery['participant_count']; ?> entries</span>
                                    </div>
                                    <?php if ($lottery['status'] === 'Open'): ?>
                                        <?php if ((int) $lottery['has_applied'] === 1): ?>
                                            <button class="btn btn-success w-100" disabled><i class='bx bx-check'></i> Already Joined</button>
                                        <?php else: ?>
                                            <a href="join-lottery?lottery_id=<?php echo (int) $lottery['lottery_id']; ?>" class="btn btn-primary w-100">Join Lottery</a>
                                        <?php endif; ?>
                                    <?php elseif ($lottery['status'] === 'Completed'): ?>
                                        <a href="results" class="btn btn-outline-primary w-100">View Results</a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary w-100" disabled>Closed</button>
                                    <?php endif; ?>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon-badge mb-3"><i class='bx bx-calendar-x'></i></div>
                        <h3 class="h5">No Lotteries Available</h3>
                        <p class="text-muted mb-0">Check back later for new lottery announcements.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
