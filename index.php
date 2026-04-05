<?php
session_start();
include_once 'config/database.php';
include_once 'student/check_login.php';
include_once 'includes/public_layout.php';

$stats = [
    'active_lotteries' => 0,
    'total_participants' => 0,
    'total_winners' => 0,
];

$statsSql = "SELECT
    (SELECT COUNT(*) FROM lotteries WHERE status = 'Open') AS active_lotteries,
    (SELECT COUNT(DISTINCT user_id) FROM lottery_entries) AS total_participants,
    (SELECT COUNT(*) FROM winners) AS total_winners";
if ($statsResult = $conn->query($statsSql)) {
    $stats = $statsResult->fetch_assoc();
}

$activeLotteries = [];
$lotterySql = "SELECT l.*,
    (SELECT COUNT(*) FROM lottery_entries le WHERE le.lottery_id = l.lottery_id) AS participant_count
    FROM lotteries l
    WHERE l.status = 'Open'
    ORDER BY l.draw_date ASC
    LIMIT 6";
if ($lotteryResult = $conn->query($lotterySql)) {
    while ($row = $lotteryResult->fetch_assoc()) {
        $activeLotteries[] = $row;
    }
}

$recentWinners = [];
$winnerSql = "SELECT l.title, u.name, l.draw_date
    FROM winners w
    INNER JOIN lotteries l ON w.lottery_id = l.lottery_id
    INNER JOIN users u ON w.user_id = u.user_id
    ORDER BY l.draw_date DESC
    LIMIT 6";
if ($winnerResult = $conn->query($winnerSql)) {
    while ($row = $winnerResult->fetch_assoc()) {
        $recentWinners[] = $row;
    }
}

$featuredLottery = $activeLotteries[0] ?? null;

render_public_head('Home');
render_public_nav('home');
?>

<main class="page-shell">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg-pattern"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class='bx bxs-star'></i>
                    <span>Premium Lottery Platform</span>
                </div>
                <h1 class="hero-title">Your Gateway to <span class="text-gradient">Exciting Opportunities</span></h1>
                <p class="hero-description">
                    Join thousands of students in fair, transparent, and thrilling lottery draws. 
                    Your chance to win amazing prizes starts here.
                </p>
                <div class="hero-cta">
                    <a href="register" class="btn btn-primary btn-lg">
                        <i class='bx bx-rocket'></i>
                        Get Started Now
                    </a>
                    <a href="lotteries" class="btn btn-outline-white btn-lg">
                        <i class='bx bx-play-circle'></i>
                        Explore Lotteries
                    </a>
                </div>
                
                <!-- Stats Row -->
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-icon-large">
                            <i class='bx bx-trophy'></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-number"><?php echo (int) $stats['total_winners']; ?>+</span>
                            <span class="stat-label">Winners</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon-large blue">
                            <i class='bx bx-group'></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-number"><?php echo (int) $stats['total_participants']; ?>+</span>
                            <span class="stat-label">Participants</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon-large purple">
                            <i class='bx bx-calendar-check'></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-number"><?php echo (int) $stats['active_lotteries']; ?></span>
                            <span class="stat-label">Active Draws</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Featured Lottery Card -->
            <?php if ($featuredLottery !== null): ?>
            <?php $daysLeft = max(0, (int) ceil((strtotime($featuredLottery['draw_date']) - time()) / 86400)); ?>
            <div class="hero-card">
                <div class="featured-badge">
                    <i class='bx bxs-fire'></i> Featured Draw
                </div>
                <h3 class="card-title"><?php echo htmlspecialchars($featuredLottery['title']); ?></h3>
                <p class="card-description"><?php echo htmlspecialchars($featuredLottery['description']); ?></p>
                <div class="countdown-box">
                    <div class="countdown-item">
                        <span class="countdown-value"><?php echo $daysLeft; ?></span>
                        <span class="countdown-label">Days Left</span>
                    </div>
                    <div class="countdown-divider"></div>
                    <div class="countdown-item">
                        <span class="countdown-value"><?php echo (int) $featuredLottery['participant_count']; ?></span>
                        <span class="countdown-label">Entries</span>
                    </div>
                </div>
                <a href="register?lottery_id=<?php echo (int) $featuredLottery['lottery_id']; ?>" class="btn btn-gold btn-block">
                    Enter This Draw <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
            <?php else: ?>
            <div class="hero-card empty">
                <div class="empty-icon">
                    <i class='bx bx-hourglass'></i>
                </div>
                <h3 class="card-title">Coming Soon</h3>
                <p class="card-description">New lottery draws are being prepared. Check back soon for exciting opportunities!</p>
                <a href="lotteries" class="btn btn-outline-gold btn-block">
                    View All Lotteries
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Why Choose Us</span>
                <h2 class="section-title">The Ultimate <span class="text-gradient">Lottery Experience</span></h2>
                <p class="section-description">We've built a platform that puts transparency, fairness, and excitement at the forefront of every draw.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class='bx bx-shield-check'></i>
                    </div>
                    <h3>100% Fair & Transparent</h3>
                    <p>Every draw is conducted with complete transparency. Our automated system ensures fair selection for all participants.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon blue">
                        <i class='bx bx-bolt'></i>
                    </div>
                    <h3>Instant Results</h3>
                    <p>No more waiting! Get notified immediately when results are published. Track your entries in real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class='bx bx-mobile-alt'></i>
                    </div>
                    <h3>Easy to Use</h3>
                    <p>Simple registration process and intuitive dashboard. Participate in lotteries from any device, anywhere.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon pink">
                        <i class='bx bx-gift'></i>
                    </div>
                    <h3>Amazing Prizes</h3>
                    <p>From scholarships to tech gadgets, our lotteries feature prizes that truly make a difference in students' lives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Active Lotteries Section -->
    <section class="lotteries-section">
        <div class="container">
            <div class="section-header row-header">
                <div>
                    <span class="section-badge">Live Now</span>
                    <h2 class="section-title">Active <span class="text-gradient">Lotteries</span></h2>
                </div>
                <a href="lotteries" class="btn btn-outline-primary">
                    View All <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
            
            <div class="lotteries-grid">
                <?php if (!empty($activeLotteries)): ?>
                    <?php foreach (array_slice($activeLotteries, 0, 3) as $lottery): ?>
                        <?php $daysLeft = max(0, (int) ceil((strtotime($lottery['draw_date']) - time()) / 86400)); ?>
                        <div class="lottery-card">
                            <div class="lottery-header">
                                <span class="status-badge open">Open Now</span>
                                <span class="entries-count">
                                    <i class='bx bx-group'></i> <?php echo (int) $lottery['participant_count']; ?> entries
                                </span>
                            </div>
                            <h3 class="lottery-title"><?php echo htmlspecialchars($lottery['title']); ?></h3>
                            <p class="lottery-description"><?php echo htmlspecialchars($lottery['description']); ?></p>
                            <div class="lottery-footer">
                                <div class="draw-date">
                                    <i class='bx bx-calendar'></i>
                                    <span><?php echo date('M j, Y', strtotime($lottery['draw_date'])); ?></span>
                                </div>
                                <div class="days-left">
                                    <i class='bx bx-time'></i>
                                    <span><?php echo $daysLeft; ?> days left</span>
                                </div>
                            </div>
                            <a href="register?lottery_id=<?php echo (int) $lottery['lottery_id']; ?>" class="btn btn-primary btn-block">
                                Enter Lottery
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-lotteries">
                        <div class="empty-icon-large">
                            <i class='bx bx-calendar-x'></i>
                        </div>
                        <h3>No Active Lotteries</h3>
                        <p>New lottery draws will be available soon. Check back later!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works-section">
        <div class="container">
            <div class="section-header center">
                <span class="section-badge">Simple Process</span>
                <h2 class="section-title">How It <span class="text-gradient">Works</span></h2>
                <p class="section-description">Get started in just 3 simple steps. Participating in our lotteries has never been easier.</p>
            </div>
            
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <div class="step-icon">
                        <i class='bx bx-user-plus'></i>
                    </div>
                    <h3>Create Account</h3>
                    <p>Register with your student details. It's quick, easy, and completely free.</p>
                </div>
                <div class="step-connector">
                    <i class='bx bx-chevron-right'></i>
                </div>
                <div class="step-card">
                    <div class="step-number">02</div>
                    <div class="step-icon">
                        <i class='bx bx-select-multiple'></i>
                    </div>
                    <h3>Choose Lottery</h3>
                    <p>Browse active lotteries and select the ones that interest you most.</p>
                </div>
                <div class="step-connector">
                    <i class='bx bx-chevron-right'></i>
                </div>
                <div class="step-card">
                    <div class="step-number">03</div>
                    <div class="step-icon">
                        <i class='bx bx-party'></i>
                    </div>
                    <h3>Win Prizes</h3>
                    <p>Wait for the draw date and check if you're one of our lucky winners!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Winners Section -->
    <section class="winners-section">
        <div class="container">
            <div class="section-header row-header">
                <div>
                    <span class="section-badge">Success Stories</span>
                    <h2 class="section-title">Recent <span class="text-gradient">Winners</span></h2>
                </div>
                <a href="winners" class="btn btn-outline-white">
                    View All <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
            
            <div class="winners-grid">
                <?php if (!empty($recentWinners)): ?>
                    <?php foreach (array_slice($recentWinners, 0, 4) as $winner): ?>
                        <div class="winner-card-modern">
                            <div class="winner-avatar">
                                <i class='bx bxs-user-circle'></i>
                            </div>
                            <div class="winner-info">
                                <h4><?php echo htmlspecialchars($winner['name']); ?></h4>
                                <p class="winner-prize"><?php echo htmlspecialchars($winner['title']); ?></p>
                                <span class="winner-date">
                                    <i class='bx bx-calendar'></i> <?php echo date('M j, Y', strtotime($winner['draw_date'])); ?>
                                </span>
                            </div>
                            <div class="winner-badge">
                                <i class='bx bxs-medal'></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-winners">
                        <p>No winners yet. Be the first to win!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <div class="cta-content">
                    <h2>Ready to Try Your Luck?</h2>
                    <p>Join thousands of students already participating in our exciting lottery draws. Your winning moment could be just one click away!</p>
                    <div class="cta-buttons">
                        <a href="register" class="btn btn-white btn-lg">
                            <i class='bx bx-rocket'></i> Start Your Journey
                        </a>
                        <a href="results" class="btn btn-outline-white btn-lg">
                            <i class='bx bx-search'></i> Check Results
                        </a>
                    </div>
                </div>
                <div class="cta-decoration">
                    <div class="floating-icon icon-1"><i class='bx bx-gift'></i></div>
                    <div class="floating-icon icon-2"><i class='bx bx-trophy'></i></div>
                    <div class="floating-icon icon-3"><i class='bx bx-star'></i></div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php render_public_footer(); ?>
