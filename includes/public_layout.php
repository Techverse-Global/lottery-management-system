<?php
function estam_app_name(): string
{
    return 'ESTAM Opportunity Portal';
}

function estam_current_user_label(): ?string
{
    return $_SESSION['student_name'] ?? $_SESSION['student_id'] ?? null;
}

function render_public_head(string $title): void
{
    $fullTitle = htmlspecialchars($title . ' | ' . estam_app_name(), ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$fullTitle}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Lottery_Management_System/css/variables.css">
    <link rel="stylesheet" href="/Lottery_Management_System/css/main.css">
    <link rel="stylesheet" href="/Lottery_Management_System/css/style.css">
</head>
<body>
HTML;
}

function render_public_nav(string $activePage = ''): void
{
    $links = [
        'home' => ['label' => 'Home', 'href' => 'home'],
        'lotteries' => ['label' => 'Opportunities', 'href' => 'lotteries'],
        'register' => ['label' => 'Apply', 'href' => 'register'],
        'results' => ['label' => 'Results', 'href' => 'results'],
        'winners' => ['label' => 'Awardees', 'href' => 'winners'],
    ];

    $userLabel = estam_current_user_label();

    echo '<nav class="navbar navbar-expand-lg estam-navbar">';
    echo '<div class="container">';
    echo '<a class="navbar-brand" href="home"><span class="brand-mark"><i class="bx bxs-graduation"></i></span><span><small>ESTAM University</small>Opportunity Portal</span></a>';
    echo '<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">';
    echo '<span class="navbar-toggler-icon"></span>';
    echo '</button>';
    echo '<div class="collapse navbar-collapse" id="navbarNav">';
    echo '<ul class="navbar-nav me-auto">';

    foreach ($links as $key => $link) {
        $activeClass = $activePage === $key ? ' active' : '';
        echo '<li class="nav-item"><a class="nav-link' . $activeClass . '" href="' . $link['href'] . '">' . $link['label'] . '</a></li>';
    }

    echo '</ul>';
    echo '<div class="navbar-actions">';

    if ($userLabel !== null) {
        echo '<span class="user-pill"><i class="bx bx-user-circle"></i>' . htmlspecialchars($userLabel, ENT_QUOTES, 'UTF-8') . '</span>';
        echo '<a class="btn btn-sm btn-outline-light" href="student/dashboard">Dashboard</a>';
        echo '<a class="btn btn-sm btn-light" href="logout">Sign Out</a>';
    } else {
        echo '<a class="btn btn-sm btn-outline-light" href="login">Student Login</a>';
        echo '<a class="btn btn-sm btn-light" href="admin/login">Admin</a>';
    }

    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</nav>';
}

function render_public_footer(): void
{
    $year = date('Y');

    echo <<<HTML
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <p class="footer-kicker">ESTAM University</p>
                    <h3>Professional, fair, and transparent opportunity allocation.</h3>
                    <p class="footer-copy">The portal helps students monitor active lotteries, confirm submissions, and review award decisions with confidence.</p>
                </div>
                <div>
                    <p class="footer-kicker">Quick Access</p>
                    <ul class="footer-links">
                        <li><a href="home">Home</a></li>
                        <li><a href="lotteries">Opportunities</a></li>
                        <li><a href="register">Apply</a></li>
                        <li><a href="results">Results</a></li>
                    </ul>
                </div>
                <div>
                    <p class="footer-kicker">Support</p>
                    <ul class="footer-links">
                        <li><a href="mailto:support@estam.edu">support@estam.edu</a></li>
                        <li><span>Student Services Desk</span></li>
                        <li><span>Mon - Fri, 8:00 AM - 5:00 PM</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {$year} ESTAM University.</span>
                <span>Lottery and opportunity management portal.</span>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
HTML;
}
