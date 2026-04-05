<?php
session_start();
include_once 'config/database.php';
include_once 'student/check_login.php';
include_once 'includes/public_layout.php';

$lotteries = [];
$sql = "SELECT l.*,
    (SELECT COUNT(DISTINCT user_id) FROM lottery_entries WHERE lottery_id = l.lottery_id) AS participant_count
    FROM lotteries l
    WHERE l.status = 'Open'
    ORDER BY l.draw_date ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $lotteries[] = $row;
    }
}

render_public_head('Lotteries');
render_public_nav('lotteries');
?>

<main class="page-shell">
    <div class="container">
        <section class="hero-panel fade-in mb-4">
            <div class="spotlight-grid align-items-center">
                <div>
                    <span class="eyebrow"><i class='bx bx-briefcase-alt-2'></i> Open Lottery Directory</span>
                    <h1 class="display-4 mb-3">Live ESTAM lotteries presented as a proper opportunity board.</h1>
                    <p class="hero-copy mb-0">Each lottery card now highlights the important information students care about most: title, draw timing, number of entries, and the direct action to join.</p>
                </div>
                <div class="hero-showcase">
                    <div class="mini-stat-row">
                        <div class="mini-stat">
                            <span>Open lotteries</span>
                            <strong><?php echo count($lotteries); ?></strong>
                        </div>
                        <div class="mini-stat">
                            <span>Entry style</span>
                            <strong>Online</strong>
                        </div>
                        <div class="mini-stat">
                            <span>Winner selection</span>
                            <strong>Draw-based</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="surface-section">
            <div class="section-heading">
                <h2 class="mb-2">Available lotteries</h2>
                <p class="mb-0">Review current open lotteries and enter the one that matches your opportunity.</p>
            </div>

            <div class="row g-4">
                <?php if (!empty($lotteries)): ?>
                    <?php foreach ($lotteries as $lottery): ?>
                        <?php $daysLeft = max(0, (int) ceil((strtotime($lottery['draw_date']) - time()) / 86400)); ?>
                        <div class="col-md-6 col-xl-4">
                            <article class="opportunity-card h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="status-chip open">Open</span>
                                    <span class="text-muted small"><?php echo (int) $lottery['participant_count']; ?> participants</span>
                                </div>
                                <h3 class="h5"><?php echo htmlspecialchars($lottery['title']); ?></h3>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($lottery['description']); ?></p>
                                <div class="ticket-meta mt-4">
                                    <span><i class='bx bx-calendar-event'></i> Draw date: <?php echo date('F j, Y', strtotime($lottery['draw_date'])); ?></span>
                                    <span><i class='bx bx-time-five'></i> Remaining time: <?php echo $daysLeft; ?> days</span>
                                </div>
                                <div class="mt-4">
                                    <a href="register?lottery_id=<?php echo (int) $lottery['lottery_id']; ?>" class="btn btn-primary w-100">Join This Lottery</a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="icon-badge mb-3"><i class='bx bx-calendar-x'></i></div>
                            <h3 class="h4">No lotteries are open right now</h3>
                            <p class="text-muted mb-0">Come back when the next ESTAM lottery is published by the admin team.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php render_public_footer(); ?>
