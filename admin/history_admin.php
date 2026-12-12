<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';
$conn = $conn ?? $connection ?? $db ?? $mysqli ?? null;

if (!$conn) {
    die('Database connection not established.');
}

// Logika Hapus Semua Data
if(isset($_POST['delete_all'])) {
    mysqli_query($conn, "TRUNCATE TABLE history");
    header("Location: history_admin.php?status=deleted");
    exit;
}

$query = "
SELECT 
    h.*, 
    u.username 
FROM education_history h
LEFT JOIN users u ON h.user_id = u.id
ORDER BY h.created_at DESC
";

$result = mysqli_query($conn, $query);

include '../components/header_admin.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

<style>
body { background: #f4f7fb; color: #1e293b; }

.admin-page-wrapper {
    --ink: #1e293b;
    --deep: #0c4a6e;
    --teal: #0284c7;
    --mint: #bae6fd;
    --muted: #64748b;
    --line: #e2e8f0;
    min-height: calc(100vh - 80px);
    padding-top: 100px;
    padding-bottom: 80px;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}

/* Header dengan motif grafik hasil belajar */
.page-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #0c4a6e, #0369a1);
    color: #ffffff;
    border-radius: 24px 24px 0 0;
    padding: 40px 32px 64px;
}
.page-hero::after {
    content: "";
    position: absolute;
    left: 0; right: 0; bottom: 6px;
    height: 44px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='44' fill='%23bae6fd'%3E%3Cpath d='M4 30h8v14H4zM20 18h8v26h-8zM36 4h8v40h-8z'/%3E%3C/svg%3E") repeat-x;
    opacity: .4;
    pointer-events: none;
}
.page-hero > * { position: relative; z-index: 1; }
.page-title { font-size: clamp(28px, 4vw, 40px); font-weight: 800; letter-spacing: -0.02em; color: #ffffff; }
.page-subtitle { color: var(--mint); margin: 0; }

.btn-export { background: #ffffff; color: var(--deep); border: 1px solid transparent; padding: 11px 20px; border-radius: 12px; font-weight: 700; font-size: .9rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color .2s; }
.btn-export:hover { background: var(--mint); color: var(--deep); }
.btn-delete { background: transparent; color: #ffffff; border-color: rgba(255,255,255,.4); }
.btn-delete:hover { background: #b42318; border-color: #b42318; color: #ffffff; }

.table-card { background: #ffffff; border-radius: 0 0 24px 24px; box-shadow: 0 18px 40px -24px rgba(15,23,42,.35); overflow: hidden; }
.table-custom { margin: 0; }
.table-custom thead th { background: #f8fafc !important; color: var(--muted); font-size: .85rem; font-weight: 700; padding: 16px 24px; border-bottom: 1px solid var(--line); white-space: nowrap; }
.table-custom tbody td { padding: 18px 24px; vertical-align: middle; border-bottom: 1px solid var(--line); color: var(--ink); }
.table-custom tbody tr:last-child td { border-bottom: 0; }
.table-custom tbody tr:hover td { background: #f8fafc; }
.admin-page-wrapper .text-muted { color: var(--muted) !important; }

/* Label risiko dengan indikator tingkat (1-3 batang) */
.status-badge { padding: 7px 14px; border-radius: 999px; font-size: .82rem; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; }
.status-badge::before {
    content: "";
    width: 16px; height: 12px;
    background:
        linear-gradient(currentColor, currentColor) left bottom / 4px 5px no-repeat,
        linear-gradient(var(--bar2), var(--bar2)) center bottom / 4px 8px no-repeat,
        linear-gradient(var(--bar3), var(--bar3)) right bottom / 4px 12px no-repeat;
}
.status-high { background: #fdeceb; color: #b42318; --bar2: currentColor; --bar3: currentColor; }
.status-moderate { background: #fff3d9; color: #8a5300; --bar2: currentColor; --bar3: rgba(138,83,0,.25); }
.status-low { background: #e0f2fe; color: #0369a1; --bar2: rgba(3,105,161,.25); --bar3: rgba(3,105,161,.25); }

.algo-badge { background: #f4f7fb; color: var(--deep); padding: 6px 12px; border-radius: 8px; font-size: .82rem; font-weight: 600; }
.btn-detail { display: inline-block; color: var(--teal); border: 1px solid var(--teal); padding: 7px 18px; border-radius: 10px; font-size: .85rem; font-weight: 700; text-decoration: none; transition: background-color .2s, color .2s; }
.btn-detail:hover { background: var(--teal); color: #ffffff; }

.admin-page-wrapper a:focus-visible,
.admin-page-wrapper button:focus-visible { outline: 3px solid #f2b84b; outline-offset: 2px; }

@keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade-up { animation: fadeUp .6s cubic-bezier(0.16, 1, 0.3, 1) both; }
@media (prefers-reduced-motion: reduce) { .animate-fade-up { animation: none; } }

/* Tampilan HP: tiap baris menjadi kartu */
@media (max-width: 767px) {
    .page-hero { padding: 28px 20px 60px; }
    .table-custom thead { display: none; }
    .table-custom, .table-custom tbody, .table-custom tr, .table-custom td { display: block; width: 100%; }
    .table-custom tr { padding: 14px 0; border-bottom: 1px solid var(--line); }
    .table-custom tbody td { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 6px 20px; border: 0; }
    .table-custom td[data-label]::before { content: attr(data-label); color: var(--muted); font-size: .85rem; }
}
</style>

<div class="admin-page-wrapper">
<div class="container">

    <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4 animate-fade-up" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> Seluruh data history telah berhasil dihapus.
        </div>
    <?php endif; ?>

    <div class="animate-fade-up">
        <div class="page-hero d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <h2 class="page-title mb-1">Prediction History</h2>
                <p class="page-subtitle">Pantau semua riwayat prediksi dan diagnosis algoritma.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="export_csv.php" class="btn-export"><i class="bi bi-cloud-arrow-down-fill"></i> Export</a>
                <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus SELURUH riwayat prediksi? Tindakan ini tidak dapat dibatalkan.');">
                    <button type="submit" name="delete_all" class="btn-export btn-delete">
                        <i class="bi bi-trash-fill"></i> Hapus Semua
                    </button>
                </form>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th>User Info</th>
                            <th>Date & Time</th>
                            <th>Risk Result</th>
                            <th>Algorithm</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <?php 
                                    $res = $row['prediction_result'];
                                    $badgeClass = ($res == 'High Risk') ? 'status-high' : (($res == 'Moderate Risk') ? 'status-moderate' : 'status-low');
                                ?>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($row['username'] ?? 'Unknown') ?></h6>
                                            <small class="text-muted">ID: #<?= htmlspecialchars($row['user_id']) ?></small>
                                        </div>
                                    </td>
                                    <td data-label="Date & Time"><?= date("d M Y, H:i", strtotime($row['created_at'])) ?> WIB</td>
                                    <td data-label="Risk Result"><span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars($res) ?></span></td>
                                    <td data-label="Algorithm"><span class="algo-badge"><?= htmlspecialchars($row['algorithm']) ?></span></td>
                                    <td class="text-end"><a href="history_detail.php?id=<?= urlencode($row['id']) ?>" class="btn-detail">Detail</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data history.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php include '../components/footer_admin.php'; ?>