<?php
/**
 * Read2Recall - Protected Student Dashboard (Module 1)
 *
 * Accessible only to authenticated users with an active PHP session.
 * Unauthenticated visitors are redirected to login.html.
 */

declare(strict_types=1);

require_once __DIR__ . '/../backend/auth/session.php';

// Enforce authentication before rendering any dashboard content
requireAuth('login.html?auth_required=1');

// Prevent browser caching of protected pages after logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$userName = htmlspecialchars((string) ($_SESSION['full_name'] ?? 'Student'), ENT_QUOTES, 'UTF-8');
$userEmail = htmlspecialchars((string) ($_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Read2Recall</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >

    <!-- Reuse existing Read2Recall theme stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-surface">

    <!-- ==================== Navigation Bar ==================== -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light fixed-top custom-navbar scrolled">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
                    <span class="brand-icon d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </span>
                    <span class="brand-text">Read2<span class="text-purple">Recall</span></span>
                </a>

                <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">
                    <a href="index.html" class="btn btn-outline-navy btn-sm px-3 py-2">
                        Home
                    </a>
                    <a href="../backend/auth/logout.php" class="btn btn-primary-custom btn-sm px-3 py-2">
                        Logout
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- ==================== Protected Dashboard Content ==================== -->
    <main class="flex-grow-1 py-5" style="margin-top: 4.5rem;">
        <div class="container">
            <div class="preview-card p-4 p-md-5 mb-4">
                <span class="hero-badge d-inline-flex align-items-center gap-2 mb-3">
                    <span class="badge-dot"></span>
                    Authenticated Session Active
                </span>
                <h1 class="h2 fw-bold text-navy mb-2">
                    Welcome, <?php echo $userName; ?>!
                </h1>
                <p class="text-muted mb-0">
                    Signed in<?php echo $userEmail !== '' ? ' as <strong>' . $userEmail . '</strong>' : ''; ?>. Your Read2Recall student session is protected and active.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card h-100 p-4">
                        <h2 class="feature-title">Study Documents (Coming Next)</h2>
                        <p class="feature-text mb-0">
                            Document upload and library management for PDF, DOCX, PPTX, and TXT files will be added in the next step of Module 1.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-card h-100 p-4">
                        <h2 class="feature-title">Learning Maps &amp; Active Recall</h2>
                        <p class="feature-text mb-0">
                            AI learning maps, active recall quizzes, feedback, and gamification progress will connect to this dashboard in upcoming modules.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== Footer ==================== -->
    <footer class="site-footer py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                <div>
                    <span class="fw-bold text-white fs-5">Read2Recall</span>
                    <span class="footer-divider mx-2 d-none d-sm-inline">&bull;</span>
                    <span class="d-block d-sm-inline footer-tagline">
                        AI-Powered Gamified Active Recall Learning System
                    </span>
                </div>
                <div class="footer-note">
                    Final-Year Diploma Project
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"
    ></script>
</body>
</html>
