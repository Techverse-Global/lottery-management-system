<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login');
    exit();
}

$selectedLottery = isset($_GET['lottery_id']) ? (int) $_GET['lottery_id'] : 0;
$lotteries = [];
$participants = [];

$lotteryListResult = $conn->query("SELECT lottery_id, title FROM lotteries ORDER BY title ASC");
if ($lotteryListResult) {
    while ($row = $lotteryListResult->fetch_assoc()) {
        $lotteries[] = $row;
    }
}

$query = "SELECT u.name, u.student_id, u.email, u.phone, l.title AS lottery_name, le.entry_date,
    CASE WHEN w.winner_id IS NOT NULL THEN 'Winner' ELSE 'Participant' END AS status
    FROM users u
    INNER JOIN lottery_entries le ON u.user_id = le.user_id
    INNER JOIN lotteries l ON le.lottery_id = l.lottery_id
    LEFT JOIN winners w ON w.user_id = u.user_id AND w.lottery_id = l.lottery_id";

if ($selectedLottery > 0) {
    $query .= " WHERE l.lottery_id = $selectedLottery";
}

$query .= " ORDER BY l.title ASC, u.name ASC";
$participantResult = $conn->query($query);
if ($participantResult) {
    while ($row = $participantResult->fetch_assoc()) {
        $participants[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants - ESTAM Lottery Portal</title>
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
                    <li class="nav-item"><a class="nav-link" href="dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="participants">Participants</a></li>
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
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="eyebrow mb-2">Participant Directory</p>
                        <h1 class="h2 mb-3">Monitor who joined each lottery.</h1>
                        <p class="mb-0">Filter by lottery, inspect participant information, and immediately identify confirmed winners.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="dashboard-stat">
                            <small>Visible Records</small>
                            <strong><?php echo count($participants); ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel-card mb-4">
                <div class="panel-header">
                    <div>
                        <h2 class="h4">Filter participant records</h2>
                        <p class="text-muted mb-0">Limit the table to a specific lottery when needed.</p>
                    </div>
                </div>

                <form method="GET" class="filter-bar">
                    <div class="flex-grow-1">
                        <label for="lottery_id" class="form-label">Lottery</label>
                        <select name="lottery_id" id="lottery_id" class="form-select">
                            <option value="0">All lotteries</option>
                            <?php foreach ($lotteries as $lottery): ?>
                                <option value="<?php echo (int) $lottery['lottery_id']; ?>" <?php echo $selectedLottery === (int) $lottery['lottery_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($lottery['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Apply Filter</button>
                    </div>
                </form>
            </section>

            <section class="panel-card">
                <div class="panel-header">
                    <div>
                        <h2 class="h4">Participant records</h2>
                        <p class="text-muted mb-0">Student contact details, lottery participation, and outcome status.</p>
                    </div>
                </div>

                <?php if (!empty($participants)): ?>
                    <div class="table-responsive">
                        <table class="table soft-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Student ID</th>
                                    <th>Contact</th>
                                    <th>Lottery</th>
                                    <th>Entry Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($participants as $participant): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($participant['name']); ?></td>
                                        <td><?php echo htmlspecialchars($participant['student_id']); ?></td>
                                        <td>
                                            <div><?php echo htmlspecialchars($participant['email']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($participant['phone']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($participant['lottery_name']); ?></td>
                                        <td><?php echo date('F j, Y g:i A', strtotime($participant['entry_date'])); ?></td>
                                        <td>
                                            <span class="soft-badge <?php echo $participant['status'] === 'Winner' ? 'winner' : 'participant'; ?>">
                                                <?php echo htmlspecialchars($participant['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon-badge mb-3"><i class='bx bx-group'></i></div>
                        <h3 class="h5">No participant records found</h3>
                        <p class="text-muted mb-0">Try a different filter or wait until students begin entering lotteries.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
