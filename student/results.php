<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login');
    exit();
}

$studentId = $_SESSION['student_id'];
$studentName = $_SESSION['student_name'];
$results = [];

$stmt = $conn->prepare("SELECT l.title, l.draw_date, le.entry_date,
    CASE
        WHEN w.winner_id IS NOT NULL THEN 'Winner'
        WHEN l.status = 'Completed' THEN 'Not Selected'
        ELSE 'Waiting'
    END AS result
    FROM lottery_entries le
    INNER JOIN lotteries l ON le.lottery_id = l.lottery_id
    LEFT JOIN winners w ON w.lottery_id = l.lottery_id AND w.user_id = le.user_id
    INNER JOIN users u ON le.user_id = u.user_id
    WHERE u.student_id = ?
    ORDER BY l.draw_date DESC");
$stmt->bind_param('s', $studentId);
$stmt->execute();
$queryResult = $stmt->get_result();

while ($row = $queryResult->fetch_assoc()) {
    $results[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - ESTAM Lottery Portal</title>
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
                    <li class="nav-item"><a class="nav-link active" href="results">My Results</a></li>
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
            <section class="dashboard-hero mb-4">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <p class="eyebrow mb-2">Lottery Results</p>
                        <h1 class="h2 mb-3">Your complete lottery history</h1>
                        <p class="mb-0">See every lottery you joined, when it was drawn, and whether you won, were not selected, or are still waiting on a result.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="dashboard-stat">
                            <small>Total Records</small>
                            <strong><?php echo count($results); ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel-card">
                <div class="panel-header">
                    <div>
                        <h2 class="h4">Result timeline</h2>
                        <p class="text-muted mb-0">Listed from most recent draw to oldest entry.</p>
                    </div>
                    <a href="dashboard" class="btn btn-primary btn-sm">Back to Dashboard</a>
                </div>

                <?php if (!empty($results)): ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($results as $row): ?>
                            <article class="timeline-item">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($row['title']); ?></h3>
                                        <div class="inline-meta">
                                            <span><i class='bx bx-calendar'></i> Draw: <?php echo date('F j, Y', strtotime($row['draw_date'])); ?></span>
                                            <span><i class='bx bx-time'></i> Entered: <?php echo date('F j, Y', strtotime($row['entry_date'])); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($row['result'] === 'Winner'): ?>
                                        <span class="result-badge result-won"><i class='bx bx-trophy'></i> Winner</span>
                                    <?php elseif ($row['result'] === 'Not Selected'): ?>
                                        <span class="result-badge result-lost"><i class='bx bx-x-circle'></i> Not Selected</span>
                                    <?php else: ?>
                                        <span class="result-badge result-waiting"><i class='bx bx-loader-circle'></i> Waiting</span>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon-badge mb-3"><i class='bx bx-search-alt'></i></div>
                        <h3 class="h5">No results yet</h3>
                        <p class="text-muted mb-0">Once you join a lottery, your history and outcomes will appear here.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
