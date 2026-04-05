<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create_lottery') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $drawDate = trim($_POST['draw_date'] ?? '');

        if ($title !== '' && $description !== '' && $drawDate !== '') {
            $stmt = $conn->prepare("INSERT INTO lotteries (title, description, draw_date, status) VALUES (?, ?, ?, 'Open')");
            $stmt->bind_param('sss', $title, $description, $drawDate);
            $stmt->execute();
        }
    }

    if ($_POST['action'] === 'draw_winner') {
        $lotteryId = (int) ($_POST['lottery_id'] ?? 0);

        $winnerQuery = "SELECT DISTINCT le.user_id
            FROM lottery_entries le
            LEFT JOIN winners w ON w.user_id = le.user_id AND w.lottery_id = le.lottery_id
            WHERE le.lottery_id = $lotteryId AND w.winner_id IS NULL
            ORDER BY RAND()
            LIMIT 1";
        $winnerResult = $conn->query($winnerQuery);

        if ($winnerResult && $winnerResult->num_rows === 1) {
            $winner = $winnerResult->fetch_assoc();
            $winnerId = (int) $winner['user_id'];

            $insertWinnerStmt = $conn->prepare("INSERT INTO winners (user_id, lottery_id) VALUES (?, ?)");
            $insertWinnerStmt->bind_param('ii', $winnerId, $lotteryId);
            $insertWinnerStmt->execute();

            $updateStmt = $conn->prepare("UPDATE lotteries SET status = 'Completed' WHERE lottery_id = ?");
            $updateStmt->bind_param('i', $lotteryId);
            $updateStmt->execute();
        }
    }
}

$stats = [
    'open' => 0,
    'participants' => 0,
    'entries' => 0,
    'winners' => 0,
];

$statsResult = $conn->query("SELECT
    (SELECT COUNT(*) FROM lotteries WHERE status = 'Open') AS open_count,
    (SELECT COUNT(*) FROM users) AS participant_count,
    (SELECT COUNT(*) FROM lottery_entries) AS entry_count,
    (SELECT COUNT(*) FROM winners) AS winner_count");
if ($statsResult) {
    $statsRow = $statsResult->fetch_assoc();
    $stats['open'] = (int) $statsRow['open_count'];
    $stats['participants'] = (int) $statsRow['participant_count'];
    $stats['entries'] = (int) $statsRow['entry_count'];
    $stats['winners'] = (int) $statsRow['winner_count'];
}

$lotteries = [];
$lotteryResult = $conn->query("SELECT l.*,
    (SELECT COUNT(*) FROM lottery_entries le WHERE le.lottery_id = l.lottery_id) AS participant_count
    FROM lotteries l
    ORDER BY l.draw_date DESC");
if ($lotteryResult) {
    while ($row = $lotteryResult->fetch_assoc()) {
        $lotteries[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ESTAM Lottery Portal</title>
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
                <span class="brand-mark"><i class='bx bx-shield-quarter'></i></span>
                <span><small>ESTAM Administration</small>Lottery Control Center</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="participants">Participants</a></li>
                </ul>
                <div class="navbar-actions">
                    <span class="user-pill"><i class='bx bx-user'></i><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a class="btn btn-sm btn-light" href="logout">Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="dashboard-shell">
        <div class="container">
            <section class="dashboard-hero mb-4">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <p class="eyebrow mb-2">Lottery Administration</p>
                        <h1 class="h2 mb-3">Manage draws, monitor entries, and publish winners.</h1>
                        <p class="mb-0">This admin workspace is built around the real lottery workflow: create draws, track participation, and complete a fair winner selection process.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="dashboard-stat">
                                    <small>Open Lotteries</small>
                                    <strong><?php echo $stats['open']; ?></strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="dashboard-stat">
                                    <small>Participants</small>
                                    <strong><?php echo $stats['participants']; ?></strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="dashboard-stat">
                                    <small>Total Entries</small>
                                    <strong><?php echo $stats['entries']; ?></strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="dashboard-stat">
                                    <small>Winners</small>
                                    <strong><?php echo $stats['winners']; ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="admin-grid">
                <section class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="h4">Create a new lottery</h2>
                            <p class="text-muted mb-0">Publish a new lottery with title, draw date, and a clear description.</p>
                        </div>
                    </div>

                    <form method="POST" action="dashboard" class="row g-3">
                        <input type="hidden" name="action" value="create_lottery">
                        <div class="col-12">
                            <label for="title" class="form-label">Lottery Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="col-12">
                            <label for="draw_date" class="form-label">Draw Date</label>
                            <input type="datetime-local" class="form-control" id="draw_date" name="draw_date" required>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="6" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100">Publish Lottery</button>
                        </div>
                    </form>
                </section>

                <section class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="h4">Lottery management board</h2>
                            <p class="text-muted mb-0">Review every lottery, inspect participation volume, and run the winner draw on open lotteries.</p>
                        </div>
                    </div>

                    <?php if (!empty($lotteries)): ?>
                        <?php foreach ($lotteries as $lottery): ?>
                            <article class="lottery-tile">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-2">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($lottery['title']); ?></h3>
                                        <div class="lottery-meta">
                                            <span><i class='bx bx-calendar-event'></i> <?php echo date('F j, Y g:i A', strtotime($lottery['draw_date'])); ?></span>
                                            <span><i class='bx bx-group'></i> <?php echo (int) $lottery['participant_count']; ?> participants</span>
                                        </div>
                                    </div>
                                    <span class="soft-badge <?php echo strtolower($lottery['status']) === 'open' ? 'open' : 'completed'; ?>">
                                        <?php echo htmlspecialchars($lottery['status']); ?>
                                    </span>
                                </div>
                                <p class="text-muted mb-3"><?php echo htmlspecialchars($lottery['description']); ?></p>
                                <?php if ($lottery['status'] === 'Open'): ?>
                                    <form method="POST" action="dashboard">
                                        <input type="hidden" name="action" value="draw_winner">
                                        <input type="hidden" name="lottery_id" value="<?php echo (int) $lottery['lottery_id']; ?>">
                                        <button type="submit" class="btn btn-primary">Run Winner Draw</button>
                                    </form>
                                <?php else: ?>
                                    <span class="result-badge result-won"><i class='bx bx-medal'></i> Winner Published</span>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="icon-badge mb-3"><i class='bx bx-folder-open'></i></div>
                            <h3 class="h5">No lotteries created yet</h3>
                            <p class="text-muted mb-0">Use the creation form to publish your first lottery.</p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
