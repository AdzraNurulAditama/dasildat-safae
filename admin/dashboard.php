<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");   
    exit;
}

include '../config/database.php';

// Mengambil total users
$total_users = isset($conn) ? mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM users")
)['total'] : 0;

// Mengambil total history
$total_history = isset($conn) ? mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM education_history")
)['total'] : 0;

// Mengambil last updated dari tabel history berdasarkan created_at terbaru
$last_update_data = isset($conn) ? mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT MAX(created_at) as last_date FROM education_history")
) : null;
$last_update = ($last_update_data && $last_update_data['last_date']) ? date('d M Y', strtotime($last_update_data['last_date'])) : 'N/A';

include '../components/header_admin.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body { background-color: #f5f8ff; background-image: radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.10) 0px, transparent 45%), radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 45%); background-attachment: fixed; color: #0f172a; }
.admin-page { min-height: calc(100vh - 80px); padding-top: 50px; padding-bottom: 80px; }
@keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.animate-1 { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards; opacity: 0; }
.animate-2 { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards; opacity: 0; }
.animate-3 { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards; opacity: 0; }

/* Banner sambutan */
.admin-page .row.animate-1 { position: relative; overflow: hidden; margin-left: 0; margin-right: 0; padding: 38px 24px; border-radius: 28px; background: linear-gradient(135deg, #0284c7, #4f46e5); box-shadow: 0 22px 48px rgba(79, 70, 229, 0.25); }
.admin-page .row.animate-1::after { content: ''; position: absolute; right: -70px; top: -120px; width: 290px; height: 290px; border-radius: 50%; border: 46px solid rgba(255, 255, 255, 0.12); pointer-events: none; }
.date-badge { display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #3730a3; padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 700; margin-bottom: 20px; }
.date-badge i { color: #0284c7; }
.admin-title { font-size: clamp(30px, 5vw, 46px); font-weight: 800; letter-spacing: -1px; color: #ffffff; margin-bottom: 8px; }
.admin-subtitle { color: #eef2ff; font-size: 1.05rem; margin-bottom: 0; }

/* Kartu statistik */
.stat-card { --tone: #4f46e5; --tone-soft: #eef2ff; background: linear-gradient(150deg, var(--tone-soft), #ffffff 62%); border-radius: 24px; padding: 30px; height: 100%; position: relative; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 12px 34px rgba(49, 71, 140, 0.09); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.3s ease, box-shadow 0.3s ease; }
.stat-card:hover { transform: translateY(-6px); box-shadow: 0 24px 46px rgba(49, 71, 140, 0.17); }
.stat-card::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 5px; background: var(--tone); }
.bg-blob-blue { --tone: #0284c7; --tone-soft: #e0f2fe; }
.bg-blob-purple { --tone: #7c3aed; --tone-soft: #ede9fe; }
.bg-blob-green { --tone: #059669; --tone-soft: #d1fae5; }
.stat-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
.stat-label { color: #475569; font-weight: 700; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 1px; }
.stat-icon { width: 54px; height: 54px; flex-shrink: 0; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #ffffff; background: var(--tone); box-shadow: 0 10px 20px rgba(49, 71, 140, 0.18); }
.stat-number { font-size: 48px; font-weight: 800; margin-top: 16px; color: #0f172a; }

/* Kartu menu */
.menu-card { --tone: #4f46e5; --tone-soft: #eef2ff; background: #ffffff; border-radius: 24px; padding: 34px 30px 28px; height: 100%; text-decoration: none; display: flex; flex-direction: column; align-items: flex-start; position: relative; border: 1px solid #e2e8f0; box-shadow: 0 12px 34px rgba(49, 71, 140, 0.08); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.row > div:nth-child(1) > .menu-card { --tone: #7c3aed; --tone-soft: #ede9fe; }
.row > div:nth-child(2) > .menu-card { --tone: #0369a1; --tone-soft: #e0f2fe; }
.row > div:nth-child(3) > .menu-card { --tone: #047857; --tone-soft: #d1fae5; }
.menu-card:hover, .menu-card:focus-visible { transform: translateY(-8px); box-shadow: 0 26px 50px rgba(49, 71, 140, 0.18); border-color: var(--tone); }
.menu-icon-large { display: flex; align-items: center; justify-content: center; width: 70px; height: 70px; border-radius: 20px; background: var(--tone-soft); font-size: 32px; color: var(--tone); margin-bottom: 22px; transition: background 0.3s ease, color 0.3s ease; }
.menu-card:hover .menu-icon-large { background: var(--tone); color: #ffffff; }
.menu-title { font-size: 21px; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
.menu-desc { color: #475569; font-size: 0.95rem; line-height: 1.65; margin-bottom: 24px; }
.menu-arrow { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 999px; background: var(--tone-soft); font-size: 0.88rem; font-weight: 800; color: var(--tone); transition: background 0.3s ease, color 0.3s ease; }
.menu-arrow i { transition: transform 0.3s ease; }
.menu-card:hover .menu-arrow { background: var(--tone); color: #ffffff; }
.menu-card:hover .menu-arrow i { transform: translateX(6px); }

@media (max-width: 575px) {
    .admin-page { padding-top: 28px; }
    .admin-page .row.animate-1 { padding: 26px 8px; }
}
@media (prefers-reduced-motion: reduce) {
    .animate-1, .animate-2, .animate-3 { animation: none; opacity: 1; }
    .stat-card, .menu-card, .menu-arrow i { transition: none; }
}
</style>

<div class="admin-page">
<div class="container">

    <div class="row align-items-center mb-5 animate-1">
        <div class="col-lg-8">
            <div class="date-badge">
                <i class="bi bi-calendar3"></i> 
                <?= date('l, d F Y') ?>
            </div>
            <h1 class="admin-title">Welcome back, Admin.</h1>
            <p class="admin-subtitle">Berikut adalah ringkasan sistem Machine Learning dan aktivitas pengguna hari ini.</p>
        </div>
    </div>

    <div class="row g-4 mb-5 animate-2">
        <div class="col-md-4">
            <div class="stat-card bg-blob-purple">
                <div class="stat-header">
                    <span class="stat-label">Total Users</span>
                    <div class="stat-icon icon-purple"><i class="bi bi-people-fill"></i></div>
                </div>
                <div class="stat-number"><?= number_format($total_users) ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-blob-blue">
                <div class="stat-header">
                    <span class="stat-label">Predictions</span>
                    <div class="stat-icon icon-blue"><i class="bi bi-clock-history"></i></div>
                </div>
                <div class="stat-number"><?= number_format($total_history) ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-blob-green">
                <div class="stat-header">
                    <span class="stat-label">Last Updated</span>
                    <div class="stat-icon icon-green">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-number" style="font-size: 28px; margin-top: 30px;">
                    <?= $last_update ?>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 mb-4 animate-3">
        <h5 class="fw-bold mb-0 text-dark">Manajemen Sistem</h5>
        <div style="height: 1px; flex: 1; background: rgba(0,0,0,0.05);"></div>
    </div>

    <div class="row g-4 animate-3">
        <div class="col-md-4">
            <a href="users.php" class="menu-card">
                <div class="menu-icon-large"><i class="bi bi-person-bounding-box"></i></div>
                <div class="menu-title">Kelola User</div>
                <div class="menu-desc">Melihat daftar, mengedit detail, dan mengatur akses seluruh akun pengguna sistem.</div>
                <div class="menu-arrow mt-auto">Open Manager <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="history_admin.php" class="menu-card">
                <div class="menu-icon-large"><i class="bi bi-database-check"></i></div>
                <div class="menu-title">Data History</div>
                <div class="menu-desc">Memantau riwayat input prediksi dan hasil analisis psikologis dari seluruh pengguna.</div>
                <div class="menu-arrow mt-auto">View Logs <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="update_model.php" class="menu-card">
                <div class="menu-icon-large"><i class="bi bi-cpu"></i></div>
                <div class="menu-title">Retrain AI Model</div>
                <div class="menu-desc">Melatih ulang dan memperbarui parameter model Machine Learning dengan data terbaru.</div>
                <div class="menu-arrow mt-auto">System Config <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    </div>

</div>
</div>

<?php include '../components/footer_admin.php'; ?>