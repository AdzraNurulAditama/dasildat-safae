
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$in_admin_dir = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$base_path = $in_admin_dir ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Learnlytics | Academic Performance Prediction</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           GLOBAL NAVY THEME
        ========================================= */

        html {
            min-height: 100%;
            background: #0f172a !important;
        }

        body {
            min-height: 100vh;
            background: #0f172a !important;
            color: #e2e8f0;
            margin: 0;
            padding: 0;
            padding-top: 100px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* =========================================
           NAVBAR
        ========================================= */

        .custom-navbar {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 32px);
            max-width: 1280px;
            z-index: 1030;

            padding: 12px 22px;
            border-radius: 18px;

            background: rgba(15, 23, 42, 0.88) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border: 1px solid rgba(125, 211, 252, 0.22) !important;

            box-shadow:
                0 14px 34px rgba(0, 0, 0, 0.35),
                0 0 20px rgba(14, 165, 233, 0.06);

            transition: all 0.3s ease;
        }

        .custom-navbar:hover {
            border-color: rgba(125, 211, 252, 0.38) !important;
        }

        /* =========================================
           BRAND
        ========================================= */

        .custom-navbar .navbar-brand {
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 1.25rem;
            color: #f8fafc !important;
            letter-spacing: -0.02em;
            transition: color 0.2s ease;
        }

        .custom-navbar .navbar-brand:hover {
            color: #38bdf8 !important;
        }

        /* =========================================
           NAVIGATION LINKS
        ========================================= */

        .custom-navbar .nav-link {
            color: #cbd5e1 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;

            padding: 10px 14px !important;
            border-radius: 10px;

            transition: all 0.2s ease;
        }

        .custom-navbar .nav-link:hover,
        .custom-navbar .nav-link:focus,
        .custom-navbar .nav-link.active {
            color: #ffffff !important;
            background: rgba(56, 189, 248, 0.14);
        }

        .custom-navbar .nav-link.active {
            font-weight: 800;
        }

        /* =========================================
           NAVBAR TOGGLER
        ========================================= */

        .custom-navbar .navbar-toggler {
            border: 1px solid rgba(148, 163, 184, 0.4);
            border-radius: 10px;
            padding: 7px 10px;
            box-shadow: none !important;
        }

        .custom-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15) !important;
        }

        .custom-navbar .navbar-toggler-icon {
            filter: invert(1) brightness(1.8);
        }

        /* =========================================
           DROPDOWN
        ========================================= */

        .custom-navbar .dropdown-menu {
            background: #1e293b !important;
            border: 1px solid rgba(125, 211, 252, 0.2) !important;

            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);

            padding: 8px;
            border-radius: 12px;
            margin-top: 10px;
        }

        .custom-navbar .dropdown-item {
            color: #e2e8f0 !important;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 500;

            transition: all 0.2s ease;
        }

        .custom-navbar .dropdown-item:hover,
        .custom-navbar .dropdown-item:focus {
            background: rgba(56, 189, 248, 0.16) !important;
            color: #ffffff !important;
        }

        .custom-navbar .dropdown-item i {
            color: #38bdf8;
        }

        /* =========================================
           USERNAME
        ========================================= */

        .username-display {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            color: #e0f2fe;
            background: rgba(14, 165, 233, 0.14);

            border: 1px solid rgba(125, 211, 252, 0.25);

            padding: 9px 14px;
            border-radius: 999px;

            font-size: 13px;
            font-weight: 600;
        }

        .username-display i {
            color: #38bdf8;
            font-size: 15px;
        }

        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .nav-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: #e2e8f0 !important;
            background: transparent;

            border: 1px solid rgba(148, 163, 184, 0.4);

            padding: 10px 20px;
            border-radius: 10px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.2s ease;
        }

        .nav-btn-secondary:hover {
            color: #ffffff !important;
            border-color: #38bdf8;
            background: rgba(56, 189, 248, 0.12);
            transform: translateY(-2px);
        }

        /* =========================================
           REGISTER BUTTON
        ========================================= */

        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: #0f172a !important;
            background: linear-gradient(135deg, #38bdf8, #818cf8);

            border: 1px solid transparent;

            padding: 10px 20px;
            border-radius: 10px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.2s ease;

            box-shadow: 0 5px 15px rgba(14, 165, 233, 0.18);
        }

        .nav-btn:hover {
            color: #0f172a !important;
            background: linear-gradient(135deg, #7dd3fc, #a5b4fc);

            transform: translateY(-2px);

            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.28);
        }

        /* =========================================
           LOGOUT BUTTON
        ========================================= */

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: #fecdd3 !important;
            background: rgba(244, 63, 94, 0.14);

            border: 1px solid rgba(251, 113, 133, 0.35);

            padding: 10px 18px;
            border-radius: 10px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            color: #ffffff !important;
            background: rgba(244, 63, 94, 0.28);
            border-color: #fb7185;
            transform: translateY(-2px);
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 991.98px) {

            body {
                padding-top: 90px;
            }

            .custom-navbar {
                top: 12px;
                width: calc(100% - 24px);
                padding: 11px 16px;
                border-radius: 15px;
            }

            .custom-navbar .navbar-collapse {
                margin-top: 14px;
                padding: 10px 2px 4px;
                max-height: 75vh;
                overflow-y: auto;
            }

            .custom-navbar .navbar-nav {
                align-items: stretch !important;
                gap: 5px !important;
            }

            .custom-navbar .nav-item {
                width: 100%;
                margin-left: 0 !important;
                margin-bottom: 4px;
            }

            .custom-navbar .nav-link {
                display: block;
                width: 100%;
            }

            .custom-navbar .dropdown-menu {
                margin-top: 4px;
                box-shadow: none;
                background: rgba(30, 41, 59, 0.95) !important;
            }

            .username-display,
            .nav-btn,
            .nav-btn-secondary,
            .logout-btn {
                display: flex;
                justify-content: center;
                width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .custom-navbar .navbar-brand {
                font-size: 1.1rem;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body>

<nav class="navbar navbar-expand-lg custom-navbar" id="learnlytics-navbar">

    <div class="container-fluid">

        <!-- BRAND -->
        <a class="navbar-brand" href="<?= $base_path; ?>index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Learnlytics
        </a>

        <!-- MOBILE TOGGLER -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 gap-lg-1 mt-3 mt-lg-0">

                <!-- HOME -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= ($current_page === 'index.php') ? 'active' : ''; ?>"
                        href="<?= $base_path; ?>index.php">
                        Home
                    </a>
                </li>

                <!-- ADMIN UPDATE MODEL -->
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a
                            class="nav-link <?= ($current_page === 'update_model.php') ? 'active' : ''; ?>"
                            href="<?= $base_path; ?>update_model.php">
                            Update Model
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MODELS -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= ($current_page === 'models.php') ? 'active' : ''; ?>"
                        href="<?= $base_path; ?>models.php">
                        Models
                    </a>
                </li>

                <!-- PREDICT DROPDOWN -->
                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle <?= (in_array($current_page, ['predict_manual.php', 'predict_csv.php'], true)) ? 'active' : ''; ?>"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Predict
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <?php
                        $predict_target = isset($_SESSION['user_id'])
                            ? ''
                            : 'login.php';
                        ?>

                        <li>
                            <a
                                class="dropdown-item"
                                href="<?= $base_path . ($predict_target ?: 'predict_manual.php'); ?>">
                                <i class="bi bi-pencil-square me-2"></i>
                                Manual Input
                            </a>
                        </li>

                        <li>
                            <a
                                class="dropdown-item"
                                href="<?= $base_path . ($predict_target ?: 'predict_csv.php'); ?>">
                                <i class="bi bi-file-earmark-spreadsheet me-2"></i>
                                Upload CSV
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- USER MENU -->
                <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- HISTORY -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= ($current_page === 'history.php') ? 'active' : ''; ?>"
                            href="<?= $base_path; ?>history.php">
                            History
                        </a>
                    </li>

                    <!-- USERNAME -->
                    <li class="nav-item ms-lg-3">
                        <div class="username-display">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </li>

                    <!-- LOGOUT -->
                    <li class="nav-item ms-lg-2">
                        <a
                            href="<?= $base_path; ?>logout.php"
                            class="logout-btn">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <!-- LOGIN -->
                    <li class="nav-item ms-lg-3">
                        <a
                            href="<?= $base_path; ?>login.php"
                            class="nav-btn-secondary">
                            LOGIN
                        </a>
                    </li>

                    <!-- REGISTER -->
                    <li class="nav-item ms-lg-2">
                        <a
                            href="<?= $base_path; ?>register.php"
                            class="nav-btn">
                            REGISTER
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
