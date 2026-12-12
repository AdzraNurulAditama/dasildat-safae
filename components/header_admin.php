
<!DOCTYPE html>
<html lang="en">
<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
    /* Styling Navbar Premium */
    .custom-navbar {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid #e2e8f0;
        box-shadow: 0 8px 28px rgba(49, 71, 140, 0.08) !important;
        padding: 14px 0;
        z-index: 9999;
        transition: all 0.3s ease;
    }

    /* Garis aksen di atas navbar */
    .custom-navbar::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #0284c7, #4f46e5, #7c3aed);
    }

    /* Brand Logo Text */
    .custom-navbar .navbar-brand {
        color: #0f172a;
        font-size: 1.25rem;
        letter-spacing: -0.5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .custom-navbar .navbar-brand i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0284c7, #4f46e5);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.3);
        color: #ffffff;
        font-size: 1.2rem;
        transition: transform 0.25s ease;
    }

    .custom-navbar .navbar-brand:hover i {
        transform: rotate(-8deg) scale(1.06);
    }

    .brand-highlight {
        background: linear-gradient(135deg, #0284c7, #4f46e5);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Navigation Links */
    .custom-navbar .nav-link {
        color: #475569;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 9px 17px !important;
        border-radius: 999px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .custom-navbar .nav-link i {
        color: #6366f1;
        transition: color 0.2s ease;
    }

    .custom-navbar .nav-link:hover {
        background: #eef2ff;
        color: #3730a3;
        transform: translateY(-1px);
    }

    .custom-navbar .nav-link.active {
        background: linear-gradient(135deg, #0284c7, #4f46e5);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.28);
        color: #ffffff;
    }

    .custom-navbar .nav-link.active i {
        color: #ffffff;
    }

    /* Logout Button */
    .btn-logout {
        color: #be123c;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        font-weight: 700;
        padding: 8px 22px;
        border-radius: 999px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-logout:hover {
        background: #e11d48;
        border-color: #e11d48;
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(225, 29, 72, 0.28);
    }

    /* Toggler untuk versi Mobile */
    .navbar-toggler {
        border: none;
        box-shadow: none !important;
        padding: 0 8px;
        border-radius: 12px;
        background: #eef2ff;
    }
    .navbar-toggler:focus {
        outline: none;
    }
    .navbar-toggler:focus-visible {
        outline: 3px solid #6366f1;
    }

    @media (max-width: 991px) {
        #adminNavbar .navbar-nav {
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .custom-navbar *, .custom-navbar *:hover {
            transition: none !important;
            transform: none !important;
        }
    }
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg custom-navbar fixed-top shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../admin/dashboard.php">
            <i class="bi bi-layers-fill"></i>
           Learnlytics <span class="brand-highlight">Admin</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#adminNavbar">
            <i class="bi bi-list fs-1 text-dark"></i>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <div class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">

                <a class="nav-link" href="../admin/dashboard.php">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>

                <a class="nav-link" href="../admin/users.php">
                    <i class="bi bi-people"></i> Users
                </a>

                <a class="nav-link" href="../admin/history_admin.php">
                    <i class="bi bi-clock-history"></i> History
                </a>

                <a class="nav-link" href="../admin/update_model.php">
                    <i class="bi bi-cpu"></i> Retraining
                </a>

                <span class="mx-3 text-secondary opacity-25 d-none d-lg-block">
                    |
                </span>

                <a class="btn btn-logout mt-2 mt-lg-0" href="../logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            </div>
        </div>

    </div>
</nav>

<div style="padding-top: 80px;"></div>

</body>
</html>