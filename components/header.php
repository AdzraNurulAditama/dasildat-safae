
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
           GLOBAL BRIGHT THEME
        ========================================= */

        :root {
            --bg: #f6f9fe;
            --surface: #ffffff;
            --ink-900: #0f172a;
            --ink-700: #334155;
            --ink-500: #64748b;
            --ink-400: #94a3b8;
            --line: #e2e8f0;
            --brand: #0ea5e9;
            --brand-dark: #0284c7;
            --accent: #6366f1;
            --brand-soft: #e0f2fe;
        }

        html {
            min-height: 100%;
            background: var(--bg) !important;
        }

        body {
            min-height: 100vh;
            background: var(--bg) !important;
            color: var(--ink-700);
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
            border-radius: 20px;

            background: rgba(255, 255, 255, 0.86) !important;
            backdrop-filter: blur(20px) saturate(1.4);
            -webkit-backdrop-filter: blur(20px) saturate(1.4);

            border: 1px solid rgba(255, 255, 255, 0.9) !important;

            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.05),
                0 14px 40px rgba(30, 64, 175, 0.14),
                0 0 0 1px rgba(14, 165, 233, 0.10);

            transition: all 0.3s ease;
        }

        /* Garis aksen gradient tipis di tepi atas navbar */
        .custom-navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 28px;
            right: 28px;
            height: 3px;
            border-radius: 0 0 6px 6px;
            background: linear-gradient(90deg, #0ea5e9, #6366f1, #ec4899);
            pointer-events: none;
        }

        .custom-navbar:hover {
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.05),
                0 18px 48px rgba(30, 64, 175, 0.20),
                0 0 0 1px rgba(14, 165, 233, 0.22);
        }

        /* =========================================
           BRAND
        ========================================= */

        .custom-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--ink-900) !important;
            letter-spacing: -0.02em;
            transition: color 0.2s ease;
        }

        .custom-navbar .navbar-brand i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
            color: #ffffff;
            font-size: 1.15rem;
            box-shadow: 0 8px 18px rgba(14, 165, 233, 0.35);
            transition: transform 0.3s ease;
        }

        .custom-navbar .navbar-brand:hover {
            color: var(--brand-dark) !important;
        }

        .custom-navbar .navbar-brand:hover i {
            transform: rotate(-8deg) scale(1.08);
        }

        /* =========================================
           NAVIGATION LINKS
        ========================================= */

        .custom-navbar .nav-link {
            position: relative;
            color: var(--ink-500) !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;

            padding: 10px 14px !important;
            border-radius: 12px;

            transition: all 0.2s ease;
        }

        .custom-navbar .nav-link:hover,
        .custom-navbar .nav-link:focus {
            color: var(--brand-dark) !important;
            background: var(--brand-soft);
        }

        .custom-navbar .nav-link.active {
            color: var(--brand-dark) !important;
            font-weight: 800;
            background: linear-gradient(135deg, #e0f2fe 0%, #e0e7ff 100%);
        }

        /* Titik penanda menu aktif */
        .custom-navbar .nav-link.active::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 3px;
            width: 18px;
            height: 3px;
            transform: translateX(-50%);
            border-radius: 6px;
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }

        .custom-navbar .dropdown-toggle::after {
            vertical-align: 0.15em;
        }

        .custom-navbar .nav-link.dropdown-toggle.active::after {
            position: static;
            width: auto;
            height: auto;
            transform: none;
            border-radius: 0;
            background: none;
            content: '';
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            border-top: .3em solid;
            border-right: .3em solid transparent;
            border-bottom: 0;
            border-left: .3em solid transparent;
        }

        /* =========================================
           NAVBAR TOGGLER
        ========================================= */

        .custom-navbar .navbar-toggler {
            border: 1.5px solid var(--line);
            background: #ffffff;
            border-radius: 12px;
            padding: 7px 10px;
            box-shadow: none !important;
            transition: all 0.2s ease;
        }

        .custom-navbar .navbar-toggler:hover {
            border-color: var(--brand);
        }

        .custom-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.16) !important;
        }

        .custom-navbar .navbar-toggler-icon {
            filter: none;
        }

        /* =========================================
           DROPDOWN
        ========================================= */

        .custom-navbar .dropdown-menu {
            background: #ffffff !important;
            border: 1px solid var(--line) !important;

            box-shadow: 0 18px 40px rgba(30, 64, 175, 0.16);

            padding: 8px;
            border-radius: 16px;
            margin-top: 12px;
        }

        .custom-navbar .dropdown-item {
            color: var(--ink-700) !important;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 600;

            transition: all 0.2s ease;
        }

        .custom-navbar .dropdown-item:hover,
        .custom-navbar .dropdown-item:focus {
            background: linear-gradient(135deg, #e0f2fe 0%, #e0e7ff 100%) !important;
            color: var(--brand-dark) !important;
            transform: translateX(3px);
        }

        .custom-navbar .dropdown-item i {
            color: var(--brand);
        }

        /* =========================================
           USERNAME
        ========================================= */

        .username-display {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            color: var(--ink-900);
            background: linear-gradient(135deg, #f0f9ff 0%, #eef2ff 100%);

            border: 1px solid rgba(14, 165, 233, 0.25);

            padding: 9px 14px;
            border-radius: 999px;

            font-size: 13px;
            font-weight: 700;
        }

        .username-display i {
            color: var(--brand);
            font-size: 16px;
        }

        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .nav-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: var(--brand-dark) !important;
            background: #ffffff;

            border: 1.5px solid rgba(14, 165, 233, 0.4);

            padding: 10px 20px;
            border-radius: 12px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.2s ease;
        }

        .nav-btn-secondary:hover {
            color: var(--brand-dark) !important;
            border-color: var(--brand);
            background: var(--brand-soft);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.18);
        }

        /* =========================================
           REGISTER BUTTON
        ========================================= */

        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: #ffffff !important;
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);

            border: 1px solid transparent;

            padding: 10px 22px;
            border-radius: 12px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.25s ease;

            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.32);
        }

        .nav-btn:hover {
            color: #ffffff !important;
            background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%);

            transform: translateY(-2px);

            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.42);
        }

        /* =========================================
           LOGOUT BUTTON
        ========================================= */

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none !important;

            color: #be123c !important;
            background: #fff1f2;

            border: 1.5px solid #fecdd3;

            padding: 10px 18px;
            border-radius: 12px;

            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;

            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            color: #ffffff !important;
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(244, 63, 94, 0.30);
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
                border-radius: 16px;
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

            .custom-navbar .nav-link.active::after {
                left: 14px;
                bottom: 6px;
                transform: none;
            }

            .custom-navbar .dropdown-menu {
                margin-top: 4px;
                box-shadow: none;
                background: #f8fafc !important;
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
