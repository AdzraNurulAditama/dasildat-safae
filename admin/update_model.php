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

require_once __DIR__ . '/../config/database.php';

$message = "";
$min_data = 50;

// Ambil total history
$total_history = 0;
if (isset($conn)) {
    $total_history = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) as total FROM education_history")
    )['total'];
}

$is_eligible = $total_history >= $min_data;

// Proses Retraining
if(isset($_POST['update_model'])){
    if (!$is_eligible) {
        $message = "Error: Data history belum mencukupi (Minimal $min_data data).";
    } else {
        $output = shell_exec('python ../retrain.py 2>&1');
        $message = $output;
    }
}

include '../components/header_admin.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

<style>
body { background: #f4f7fb; color: #1e293b; }
.admin-page-wrapper { min-height: calc(100vh - 80px); padding-top: 100px; padding-bottom: 80px; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
.admin-page-wrapper .container { max-width: 1000px; }
.animate-fade-up { animation: fadeUp .6s cubic-bezier(0.16, 1, 0.3, 1) both; }
@keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

.page-hero { background: linear-gradient(120deg, #0c4a6e, #0369a1); color: #fff; border-radius: 24px 24px 0 0; padding: 36px 32px; }
.page-hero h2 { font-size: clamp(28px,4vw,40px); font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
.page-hero p { color: #bae6fd; margin: 0; }

.glass-card { background: #fff; border-radius: 0 0 24px 24px; box-shadow: 0 18px 40px -24px rgba(12,74,110,.35); padding: 32px; }

/* Data history + data dasar = total data latih */
.stat-row { display: flex; align-items: stretch; gap: 12px; margin-bottom: 32px; }
.stat-box { flex: 1; background: #f4f9fd; border-radius: 18px; padding: 22px; }
.stat-box.total { background: #0369a1; color: #fff; }
.stat-icon { font-size: 24px; color: #0369a1; }
.total .stat-icon, .stat-box.total h3 { color: #fff; }
.stat-info h3 { font-size: 34px; font-weight: 800; color: #0c4a6e; margin: 8px 0 0; }
.stat-info p { font-size: .85rem; color: #64748b; margin: 0; }
.total .stat-info p { color: #e0f2fe; }
.stat-op { align-self: center; font-size: 24px; font-weight: 700; color: #94a3b8; }

.progress-track { height: 12px; border-radius: 99px; background: #e2e8f0; overflow: hidden; margin-bottom: 24px; }
.progress-track i { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0369a1, #38bdf8); }

.btn-update-premium { background: #0369a1; color: #fff; border: none; padding: 16px 36px; border-radius: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 12px 24px -10px rgba(3,105,161,.7); transition: background-color .2s; cursor: pointer; }
.btn-update-premium:hover:not(:disabled) { background: #0c4a6e; }
.btn-update-premium:disabled { background: #e2e8f0; color: #64748b; box-shadow: none; cursor: not-allowed; }
.btn-update-premium:focus-visible { outline: 3px solid #f2b84b; outline-offset: 2px; }

.terminal-window { background: #0c1a2b; border-radius: 16px; overflow: hidden; margin-top: 32px; }
.terminal-header { background: #16283d; padding: 12px 20px; display: flex; align-items: center; gap: 14px; }
.terminal-dots { display: flex; gap: 6px; }
.dot { width: 11px; height: 11px; border-radius: 50%; }
.dot.red { background: #ff6b63; }
.dot.yellow { background: #ffc45c; }
.dot.green { background: #38bdf8; }
.terminal-title { color: #94a3b8; font-size: .85rem; }
.terminal-body { padding: 24px; color: #bae6fd; font-family: 'Courier New', monospace; font-size: .9rem; line-height: 1.6; white-space: pre-wrap; max-height: 400px; overflow-y: auto; }

@keyframes spin { 100% { transform: rotate(360deg); } }
.spin { display: inline-block; animation: spin 1s linear infinite; }

@media (max-width: 767px) {
    .page-hero { padding: 28px 20px; }
    .glass-card { padding: 20px; }
    .stat-row { flex-direction: column; }
}
@media (prefers-reduced-motion: reduce) { .animate-fade-up { animation: none; } }
</style>

<div class="admin-page-wrapper">
<div class="container">
    <div class="page-hero animate-fade-up">
        <h2>Update Model</h2>
        <p>Latih ulang model dengan data history terbaru.</p>
    </div>

    <div class="glass-card animate-fade-up" style="animation-delay: 0.1s;">
        <div class="stat-row">
            <div class="stat-box">
                <div class="stat-icon"><i class="bi bi-cloud-plus-fill"></i></div>
                <div class="stat-info"><h3><?= number_format($total_history) ?></h3><p>New Data (History)</p></div>
            </div>
            <div class="stat-op" aria-hidden="true">+</div>
            <div class="stat-box">
                <div class="stat-icon"><i class="bi bi-hdd-stack-fill"></i></div>
                <div class="stat-info"><h3>1,000+</h3><p>Base Dataset</p></div>
            </div>
            <div class="stat-op" aria-hidden="true">=</div>
            <div class="stat-box total">
                <div class="stat-icon"><i class="bi bi-database-fill-check"></i></div>
                <div class="stat-info"><h3><?= number_format(1000 + $total_history) ?></h3><p>Total Training Data</p></div>
            </div>
        </div>

        <div class="text-center">
            <?php if (!$is_eligible): ?>
                <div class="alert alert-warning d-block px-4 py-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i> Data history saat ini: <strong><?= $total_history ?>/<?= $min_data ?></strong>. 
                    Retraining baru bisa dilakukan setelah mencapai minimal 50 data.
                </div>
                <div class="progress-track" aria-hidden="true"><i style="width: <?= min(100, $total_history / $min_data * 100) ?>%"></i></div>
            <?php endif; ?>

            <form method="POST">
                <button type="submit" name="update_model" class="btn-update-premium" <?= !$is_eligible ? 'disabled' : '' ?> onclick="this.innerHTML='<i class=\'bi bi-arrow-repeat spin\'></i> Memproses...';">
                    <i class="bi bi-rocket-takeoff"></i> <?= $is_eligible ? 'Update Model Sekarang' : 'Data Belum Mencukupi' ?>
                </button>
            </form>
        </div>

        <?php if(!empty($message)): ?>
            <div class="terminal-window">
                <div class="terminal-header">
                    <div class="terminal-dots"><div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div></div>
                    <div class="terminal-title">python_compiler ~ retrain.py</div>
                </div>
                <div class="terminal-body"><?= htmlspecialchars($message) ?></div>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>

<?php include '../components/footer_admin.php'; ?>