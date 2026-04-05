<?php
session_start();
include_once 'config/database.php';
include_once 'student/check_login.php';
include_once 'includes/public_layout.php';

$winners = [];
$sql = "SELECT w.*, l.title AS lottery_title, l.draw_date, u.name, u.student_id
    FROM winners w
    INNER JOIN lotteries l ON w.lottery_id = l.lottery_id
    INNER JOIN users u ON w.user_id = u.user_id
    ORDER BY l.draw_date DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $winners[] = $row;
    }
}

render_public_head('Winners');
render_public_nav('winners');
?>

<main class="page-shell">
    <div class="container">
        <section class="hero-panel fade-in mb-4">
            <div class="spotlight-grid align-items-center">
                <div>
                    <span class="eyebrow"><i class='bx bx-medal'></i> Winner Publication</span>
                    <h1 class="display-4 mb-3">A more official gallery of confirmed lottery winners.</h1>
                    <p class="hero-copy mb-0">This winner view now feels closer to a proper publication board, helping the portal present completed draws and selected students in a clearer, more credible way.</p>
                </div>
                <div class="hero-showcase">
                    <div class="mini-stat-row">
                        <div class="mini-stat">
                            <span>Published winners</span>
                            <strong><?php echo count($winners); ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Status</span>
                            <strong>Confirmed</strong>
                        </div>
                        <div class="mini-stat">
                            <span>Result style</span>
                            <strong>Transparent</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="surface-section">
            <div class="section-heading">
                <h2 class="mb-2">Winner archive</h2>
                <p class="mb-0">Review all students who have already been selected as winners in completed lotteries.</p>
            </div>

            <?php if (!empty($winners)): ?>
                <div class="winner-grid">
                    <?php foreach ($winners as $winner): ?>
                        <article class="winner-card">
                            <div class="winner-card-top">
                                <div class="icon-badge"><i class='bx bxs-medal'></i></div>
                                <span class="status-chip winner">Winner</span>
                            </div>
                            <h3 class="h5 mb-1"><?php echo htmlspecialchars($winner['name']); ?></h3>
                            <p class="text-muted small mb-3">Student ID: <?php echo htmlspecialchars($winner['student_id']); ?></p>
                            <p class="mb-1 fw-semibold"><?php echo htmlspecialchars($winner['lottery_title']); ?></p>
                            <p class="text-muted mb-0">Draw date: <?php echo date('F j, Y', strtotime($winner['draw_date'])); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon-badge mb-3"><i class='bx bx-trophy'></i></div>
                    <h3 class="h4">No winners published yet</h3>
                    <p class="text-muted mb-0">Confirmed winners will appear here after the first completed lottery draw.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php render_public_footer(); ?>
