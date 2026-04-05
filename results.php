<?php
session_start();
include_once 'config/database.php';
include_once 'student/check_login.php';
include_once 'includes/public_layout.php';

$studentId = trim($_GET['student_id'] ?? '');
$entries = [];
$summary = [
    'total' => 0,
    'wins' => 0,
    'pending' => 0,
];

if ($studentId !== '') {
    $stmt = $conn->prepare("SELECT l.title, l.draw_date,
        CASE
            WHEN w.winner_id IS NOT NULL THEN 'Winner'
            WHEN l.status = 'Completed' THEN 'Not Selected'
            ELSE 'Pending'
        END AS entry_status
        FROM lottery_entries le
        INNER JOIN lotteries l ON le.lottery_id = l.lottery_id
        INNER JOIN users u ON le.user_id = u.user_id
        LEFT JOIN winners w ON w.lottery_id = le.lottery_id AND w.user_id = le.user_id
        WHERE u.student_id = ?
        ORDER BY l.draw_date DESC");
    $stmt->bind_param('s', $studentId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $entries[] = $row;
        $summary['total']++;
        if ($row['entry_status'] === 'Winner') {
            $summary['wins']++;
        }
        if ($row['entry_status'] === 'Pending') {
            $summary['pending']++;
        }
    }
}

render_public_head('Results');
render_public_nav('results');
?>

<main class="page-shell">
    <div class="container">
        <section class="hero-panel fade-in mb-4">
            <div class="spotlight-grid align-items-center">
                <div>
                    <span class="eyebrow"><i class='bx bx-search-alt'></i> Lottery Result Lookup</span>
                    <h1 class="display-4 mb-3">Search student lottery results through a clearer lookup experience.</h1>
                    <p class="hero-copy mb-0">The results page now combines search, summary metrics, and a cleaner result timeline so students can understand their lottery status immediately.</p>
                </div>
                <div class="hero-showcase">
                    <div class="mini-stat-row">
                        <div class="mini-stat">
                            <span>Total records</span>
                            <strong><?php echo $summary['total']; ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Wins</span>
                            <strong><?php echo $summary['wins']; ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Pending</span>
                            <strong><?php echo $summary['pending']; ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="search-shell">
            <section class="search-panel">
                <div class="section-heading">
                    <h2 class="mb-2">Search a student record</h2>
                    <p class="mb-0">Enter a valid student ID to fetch lottery history and current draw outcomes.</p>
                </div>
                <form method="GET" action="results">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input type="text" class="form-control" id="student_id" name="student_id" value="<?php echo htmlspecialchars($studentId); ?>" placeholder="Enter student ID">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Search Results</button>
                </form>
            </section>

            <section class="search-panel">
                <div class="section-heading">
                    <h2 class="mb-2">What you can see here</h2>
                    <p class="mb-0">The lookup returns a student's completed and pending lottery history.</p>
                </div>
                <div class="application-note-list">
                    <article class="info-card">
                        <h3 class="h6">Winner status</h3>
                        <p class="text-muted mb-0">Shows when a student has been selected in a completed draw.</p>
                    </article>
                    <article class="info-card">
                        <h3 class="h6">Pending status</h3>
                        <p class="text-muted mb-0">Marks entries whose draw has not been finalized yet.</p>
                    </article>
                    <article class="info-card">
                        <h3 class="h6">Not selected status</h3>
                        <p class="text-muted mb-0">Confirms when a completed lottery did not select the student.</p>
                    </article>
                </div>
            </section>
        </div>

        <?php if ($studentId !== ''): ?>
            <section class="surface-section mt-4">
                <div class="section-heading">
                    <h2 class="mb-2">Result history for <?php echo htmlspecialchars($studentId); ?></h2>
                    <p class="mb-0">Lottery records are displayed from the newest draw to the oldest.</p>
                </div>

                <?php if (!empty($entries)): ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($entries as $entry): ?>
                            <article class="timeline-item">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($entry['title']); ?></h3>
                                        <div class="inline-meta">
                                            <span><i class='bx bx-calendar'></i> Draw date: <?php echo date('F j, Y', strtotime($entry['draw_date'])); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($entry['entry_status'] === 'Winner'): ?>
                                        <span class="result-badge result-won"><i class='bx bx-trophy'></i> Winner</span>
                                    <?php elseif ($entry['entry_status'] === 'Pending'): ?>
                                        <span class="result-badge result-waiting"><i class='bx bx-time-five'></i> Pending</span>
                                    <?php else: ?>
                                        <span class="result-badge result-lost"><i class='bx bx-x-circle'></i> Not Selected</span>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon-badge mb-3"><i class='bx bx-search'></i></div>
                        <h3 class="h5">No results found</h3>
                        <p class="text-muted mb-0">No lottery history is currently linked to student ID <?php echo htmlspecialchars($studentId); ?>.</p>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php render_public_footer(); ?>
