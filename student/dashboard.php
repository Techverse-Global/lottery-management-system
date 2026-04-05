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
$entries = [];
$upcomingLotteries = [];
$stats = [
    'entries' => 0,
    'wins' => 0,
    'pending' => 0,
];

$userStmt = $conn->prepare("SELECT user_id FROM users WHERE student_id = ?");
$userStmt->bind_param('s', $studentId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 1) {
    $user = $userResult->fetch_assoc();
    $userId = (int) $user['user_id'];
}

if ($userId > 0) {
    $entriesStmt = $conn->prepare("SELECT l.title, l.draw_date, l.status AS lottery_status, le.entry_date,
        CASE
            WHEN w.winner_id IS NOT NULL THEN 'Winner'
            WHEN l.status = 'Completed' THEN 'Not Selected'
            ELSE 'Waiting'
        END AS result
        FROM lottery_entries le
        INNER JOIN lotteries l ON le.lottery_id = l.lottery_id
        LEFT JOIN winners w ON w.lottery_id = l.lottery_id AND w.user_id = le.user_id
        WHERE le.user_id = ?
        ORDER BY
            CASE WHEN l.status = 'Open' THEN 0 WHEN l.status = 'Completed' THEN 1 ELSE 2 END,
            l.draw_date DESC");
    $entriesStmt->bind_param('i', $userId);
    $entriesStmt->execute();
    $entriesResult = $entriesStmt->get_result();

    while ($row = $entriesResult->fetch_assoc()) {
        $entries[] = $row;
        $stats['entries']++;
        if ($row['result'] === 'Winner') {
            $stats['wins']++;
        }
        if ($row['result'] === 'Waiting') {
            $stats['pending']++;
        }
    }

    $upcomingStmt = $conn->prepare("SELECT l.lottery_id, l.title, l.description, l.draw_date,
        (SELECT COUNT(*) FROM lottery_entries WHERE lottery_id = l.lottery_id) AS participant_count,
        EXISTS(SELECT 1 FROM lottery_entries WHERE lottery_id = l.lottery_id AND user_id = ?) AS has_applied
        FROM lotteries l
        WHERE l.status = 'Open'
        ORDER BY l.draw_date ASC");
    $upcomingStmt->bind_param('i', $userId);
    $upcomingStmt->execute();
    $upcomingResult = $upcomingStmt->get_result();

    while ($row = $upcomingResult->fetch_assoc()) {
        $upcomingLotteries[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - ESTAM Lottery Portal</title>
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
                    <li class="nav-item"><a class="nav-link active" href="dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="results">My Results</a></li>
                    <li class="nav-item"><a class="nav-link" href="lotteries">All Lotteries</a></li>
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
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success mb-4">
                    <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger mb-4">
                    <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <section class="dashboard-hero mb-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <p class="eyebrow mb-2">Student Lottery Workspace</p>
                        <h1 class="h2 mb-3">Welcome back, <?php echo htmlspecialchars($studentName); ?>.</h1>
                        <p class="mb-0">Track your applications, monitor pending draws, and join new ESTAM lotteries from one focused dashboard.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-4">
                                <div class="dashboard-stat">
                                    <small>Total Entries</small>
                                    <strong><?php echo $stats['entries']; ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="dashboard-stat">
                                    <small>Wins</small>
                                    <strong><?php echo $stats['wins']; ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="dashboard-stat">
                                    <small>Pending</small>
                                    <strong><?php echo $stats['pending']; ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-lg-7">
                    <section class="panel-card">
                        <div class="panel-header">
                            <div>
                                <h2 class="h4">My lottery activity</h2>
                                <p class="text-muted mb-0">A complete view of your submissions and current status.</p>
                            </div>
                            <a href="results" class="btn btn-primary btn-sm">Detailed Results</a>
                        </div>

                        <?php if (!empty($entries)): ?>
                            <div class="d-grid gap-3">
                                <?php foreach ($entries as $entry): ?>
                                    <article class="timeline-item">
                                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                            <div>
                                                <h3 class="h6 mb-1"><?php echo htmlspecialchars($entry['title']); ?></h3>
                                                <div class="inline-meta">
                                                    <span><i class='bx bx-calendar'></i> Draw: <?php echo date('F j, Y', strtotime($entry['draw_date'])); ?></span>
                                                    <span><i class='bx bx-time-five'></i> Entered: <?php echo date('F j, Y', strtotime($entry['entry_date'])); ?></span>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <span class="soft-badge <?php echo strtolower($entry['lottery_status']) === 'open' ? 'open' : 'completed'; ?>">
                                                    <?php echo htmlspecialchars($entry['lottery_status']); ?>
                                                </span>
                                                <?php if ($entry['result'] === 'Winner'): ?>
                                                    <span class="result-badge result-won"><i class='bx bx-trophy'></i> Winner</span>
                                                <?php elseif ($entry['result'] === 'Not Selected'): ?>
                                                    <span class="result-badge result-lost"><i class='bx bx-x-circle'></i> Not Selected</span>
                                                <?php else: ?>
                                                    <span class="result-badge result-waiting"><i class='bx bx-loader-circle'></i> Waiting</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="icon-badge mb-3"><i class='bx bx-ticket'></i></div>
                                <h3 class="h5">No lottery entries yet</h3>
                                <p class="text-muted mb-3">You have not joined any lottery. Start by applying to an open ESTAM lottery.</p>
                                <a href="lotteries" class="btn btn-primary">Browse Lotteries</a>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>

                <div class="col-lg-5">
                    <section class="panel-card">
                        <div class="panel-header">
                            <div>
                                <h2 class="h4">Open lotteries</h2>
                                <p class="text-muted mb-0">Join any available lottery directly from your dashboard.</p>
                            </div>
                        </div>

                        <?php if (!empty($upcomingLotteries)): ?>
                            <?php foreach ($upcomingLotteries as $lottery): ?>
                                <article class="lottery-tile">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                        <h3 class="h6 mb-0"><?php echo htmlspecialchars($lottery['title']); ?></h3>
                                        <span class="soft-badge open">Open</span>
                                    </div>
                                    <p class="text-muted mb-3"><?php echo htmlspecialchars($lottery['description']); ?></p>
                                    <div class="lottery-meta mb-3">
                                        <span><i class='bx bx-calendar-event'></i> <?php echo date('F j, Y', strtotime($lottery['draw_date'])); ?></span>
                                        <span><i class='bx bx-group'></i> <?php echo (int) $lottery['participant_count']; ?> entries</span>
                                    </div>
                                    <?php if ((int) $lottery['has_applied'] === 1): ?>
                                        <button class="btn btn-success w-100" disabled>Already Joined</button>
                                    <?php else: ?>
                                        <a href="join-lottery?lottery_id=<?php echo (int) $lottery['lottery_id']; ?>" class="btn btn-primary w-100">Join Lottery</a>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="icon-badge mb-3"><i class='bx bx-calendar-x'></i></div>
                                <h3 class="h5">No open lotteries</h3>
                                <p class="text-muted mb-0">New lottery announcements will appear here when published by the admin team.</p>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
