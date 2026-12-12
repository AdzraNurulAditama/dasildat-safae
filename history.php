<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int) $_SESSION['user_id'];

/* =========================================
   1. PROSES HAPUS SEMUA RIWAYAT
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['delete_history'])
) {
    $stmtDelete = mysqli_prepare(
        $conn,
        'DELETE FROM education_history WHERE user_id = ?'
    );

    if ($stmtDelete) {
        mysqli_stmt_bind_param($stmtDelete, 'i', $uid);
        mysqli_stmt_execute($stmtDelete);
        mysqli_stmt_close($stmtDelete);
    }

    header('Location: history.php');
    exit;
}

/* =========================================
   2. AMBIL DATA RIWAYAT PREDIKSI
========================================= */

$stmt = mysqli_prepare(
    $conn,
    'SELECT * FROM education_history
     WHERE user_id = ?
     ORDER BY id DESC'
);

mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);

$rows = mysqli_stmt_get_result($stmt);

$history = [];

while ($row = mysqli_fetch_assoc($rows)) {
    $history[] = $row;
}

mysqli_stmt_close($stmt);

/* =========================================
   3. HITUNG STATISTIK RIWAYAT
========================================= */

$totalHistory = count($history);
$totalHigh = 0;
$totalMiddle = 0;
$totalLow = 0;

foreach ($history as $item) {

    $class = strtoupper($item['prediction_result']);

    if ($class === 'H') {
        $totalHigh++;
    } elseif ($class === 'M') {
        $totalMiddle++;
    } elseif ($class === 'L') {
        $totalLow++;
    }
}

/* =========================================
   4. INFORMASI HASIL PREDIKSI
========================================= */

$classInfo = [
    'H' => [
        'name' => 'High',
        'translation' => 'Tinggi',
        'class' => 'high',
        'icon' => 'bi-graph-up-arrow'
    ],
    'M' => [
        'name' => 'Middle',
        'translation' => 'Menengah',
        'class' => 'middle',
        'icon' => 'bi-activity'
    ],
    'L' => [
        'name' => 'Low',
        'translation' => 'Rendah',
        'class' => 'low',
        'icon' => 'bi-graph-down-arrow'
    ]
];

$modelNames = [
    'DT' => 'Decision Tree',
    'KNN' => 'K-Nearest Neighbors',
    'SVM' => 'Support Vector Machine'
];

/* =========================================
   5. FUNGSI CONFIDENCE
========================================= */

function formatConfidence($value) {

    if (!is_numeric($value)) {
        return 'Tidak tersedia';
    }

    $value = (float) $value;

    if ($value >= 0 && $value <= 1) {
        $value *= 100;
    }

    return number_format($value, 2) . '%';
}

include 'components/header.php';
?>

<style>
body { background: #f5f8ff !important; }

.history-page {
    --ink: #0f172a;
    --text: #475569;
    --line: #e2e8f0;
    --soft: #f8faff;
    --gradient: linear-gradient(135deg, #0284c7, #4f46e5);
    --shadow: 0 1px 2px rgba(15,23,42,.04), 0 12px 32px rgba(49,71,140,.09);
    max-width: 1150px;
    margin: 120px auto 70px;
    padding: 0 22px;
    color: var(--ink);
}

/* HEADER */

.history-heading {
    position: relative;
    overflow: hidden;
    margin-bottom: 25px;
    padding: 34px 32px;
    border-radius: 24px;
    background: var(--gradient);
    box-shadow: 0 20px 44px rgba(79,70,229,.24);
}

.history-heading::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: -70px;
    top: -110px;
    border-radius: 50%;
    border: 42px solid rgba(255,255,255,.12);
}

.history-heading > * {
    position: relative;
    z-index: 1;
}

.history-heading .eyebrow {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    color: #3730a3;
    background: #fff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-bottom: 15px;
}

.history-heading h1 {
    color: #fff;
    font-size: clamp(27px,4vw,36px);
    font-weight: 800;
    letter-spacing: -.02em;
    margin-bottom: 10px;
}

.history-heading p {
    max-width: 620px;
    margin-bottom: 0;
    color: #eef2ff;
    font-size: 14px;
    line-height: 1.7;
}

/* STATISTIK */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 18px;
    padding: 21px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: var(--shadow);
    transition: transform .2s, box-shadow .2s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 36px rgba(49,71,140,.15);
}

.stat-icon {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    font-size: 23px;
    flex-shrink: 0;
}

.stat-icon.total { background: var(--gradient); color: #fff; }
.stat-icon.high { background: #d1fae5; color: #047857; }
.stat-icon.middle { background: #fef3c7; color: #b45309; }
.stat-icon.low { background: #ffe4e6; color: #be123c; }

.stat-info span {
    display: block;
    color: var(--text);
    font-size: 12px;
    margin-bottom: 3px;
}

.stat-info strong {
    color: var(--ink);
    font-size: 28px;
    font-weight: 800;
}

/* KONTEN RIWAYAT */

.history-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 22px;
    padding: 25px;
    box-shadow: var(--shadow);
}

.history-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.history-title {
    display: flex;
    align-items: center;
    gap: 13px;
}

.history-title-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 13px;
    background: var(--gradient);
    box-shadow: 0 8px 18px rgba(79,70,229,.25);
    color: #fff;
    font-size: 20px;
}

.history-title h3 {
    color: var(--ink);
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.history-title p {
    color: var(--text);
    font-size: 12px;
    margin: 4px 0 0;
}

/* TOMBOL */

.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 17px;
    background: #fff;
    border: 1px solid #fda4af;
    border-radius: 50px;
    color: #be123c;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.delete-btn:hover {
    background: #ffe4e6;
    color: #9f1239;
}

.detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 15px;
    background: #eef2ff;
    border: 1px solid #c7d2fe;
    border-radius: 50px;
    color: #3730a3;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: none;
    transition: .2s;
}

.detail-btn:hover {
    background: var(--gradient);
    border-color: transparent;
    color: #fff;
}

/* TABEL */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: 16px;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

.history-table thead {
    background: #eef2ff;
}

.history-table th {
    padding: 15px 16px;
    color: #3730a3;
    font-size: 12px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid #c7d2fe;
}

.history-table td {
    padding: 17px 16px;
    color: #334155;
    font-size: 13px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
}

.history-table tbody tr {
    transition: .2s;
}

.history-table tbody tr:hover {
    background: var(--soft);
}

.history-table tbody tr:last-child td {
    border-bottom: none;
}

.date-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.date-info strong {
    color: var(--ink);
    font-size: 13px;
}

.date-info small {
    color: #64748b;
    font-size: 11px;
}

/* BADGE KELAS */

.class-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}

.class-badge.high { color: #065f46; background: #d1fae5; border: 1px solid #a7f3d0; }
.class-badge.middle { color: #92400e; background: #fef3c7; border: 1px solid #fde68a; }
.class-badge.low { color: #9f1239; background: #ffe4e6; border: 1px solid #fecdd3; }

.confidence-value {
    color: #4338ca;
    font-size: 14px;
    font-weight: 800;
}

.model-label {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 65px 20px;
    border: 2px dashed #c7d2fe;
    border-radius: 18px;
    background: var(--soft);
}

.empty-icon {
    width: 82px;
    height: 82px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border-radius: 24px;
    background: var(--gradient);
    box-shadow: 0 14px 30px rgba(79,70,229,.28);
    color: #fff;
    font-size: 36px;
}

.empty-state h3 {
    color: var(--ink);
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 9px;
}

.empty-state p {
    max-width: 400px;
    margin: 0 auto 22px;
    color: var(--text);
    font-size: 13px;
    line-height: 1.8;
}

.start-predict-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 26px;
    border-radius: 50px;
    background: var(--gradient);
    box-shadow: 0 12px 26px rgba(79,70,229,.3);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    transition: .2s;
}

.start-predict-btn:hover {
    color: #fff;
    transform: translateY(-2px);
}

/* ANIMASI MASUK */

@keyframes historyFadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

.history-page > * { animation: historyFadeUp .6s ease backwards; }
.history-page > :nth-child(2) { animation-delay: .1s; }
.history-page > :nth-child(3) { animation-delay: .2s; }

@media (prefers-reduced-motion: reduce) {
    .history-page *,
    .history-page > * {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
}

/* RESPONSIVE */

@media(max-width:850px) {
    .stats-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width:600px) {
    .history-heading {
        padding: 26px 20px;
    }

    .history-page {
        margin-top: 100px;
    }

    .stats-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 10px;
    }

    .stat-card {
        padding: 14px;
        gap: 10px;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        font-size: 16px;
    }

    .stat-info strong {
        font-size: 19px;
    }

    .history-card {
        padding: 18px 13px;
    }

    .history-card-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .delete-btn {
        width: 100%;
    }
}
</style>


<main class="history-page">

    <!-- JUDUL HALAMAN -->

    <div class="history-heading">

        <span class="eyebrow">
            <i class="bi bi-clock-history me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Riwayat Prediksi</h1>

        <p>
            Lihat kembali hasil prediksi akademik yang telah dilakukan
            menggunakan algoritma Machine Learning.
        </p>

    </div>


    <!-- STATISTIK -->

    <section class="stats-grid">

        <div class="stat-card">

            <div class="stat-icon total">
                <i class="bi bi-clipboard-data"></i>
            </div>

            <div class="stat-info">
                <span>Total Prediksi</span>
                <strong><?= $totalHistory ?></strong>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon high">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <div class="stat-info">
                <span>High</span>
                <strong><?= $totalHigh ?></strong>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon middle">
                <i class="bi bi-activity"></i>
            </div>

            <div class="stat-info">
                <span>Middle</span>
                <strong><?= $totalMiddle ?></strong>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon low">
                <i class="bi bi-graph-down-arrow"></i>
            </div>

            <div class="stat-info">
                <span>Low</span>
                <strong><?= $totalLow ?></strong>
            </div>

        </div>

    </section>


    <!-- DAFTAR RIWAYAT -->

    <section class="history-card">

        <div class="history-card-header">

            <div class="history-title">

                <div class="history-title-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <h3>Daftar Riwayat Prediksi</h3>

                    <p>
                        <?= $totalHistory ?> data prediksi tersimpan
                    </p>
                </div>

            </div>

            <?php if ($totalHistory > 0): ?>

                <form
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus seluruh riwayat prediksi?')">

                    <button
                        type="submit"
                        name="delete_history"
                        value="1"
                        class="delete-btn">

                        <i class="bi bi-trash3"></i>
                        Hapus Semua Riwayat

                    </button>

                </form>

            <?php endif; ?>

        </div>


        <?php if ($totalHistory > 0): ?>

            <div class="table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Waktu Prediksi</th>
                            <th>Hasil Prediksi</th>
                            <th>Confidence</th>
                            <th>Algoritma</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($history as $index => $item): ?>

                            <?php
                            $class = strtoupper(
                                $item['prediction_result']
                            );

                            $info = $classInfo[$class] ?? [
                                'name' => 'Tidak diketahui',
                                'translation' => '-',
                                'class' => 'low',
                                'icon' => 'bi-question-circle'
                            ];

                            $algorithm = $item['algorithm'];

                            $modelName = $modelNames[$algorithm]
                                ?? $algorithm;

                            $timestamp = strtotime($item['created_at']);
                            ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <div class="date-info">

                                        <strong>
                                            <?= $timestamp
                                                ? date('d M Y', $timestamp)
                                                : '-' ?>
                                        </strong>

                                        <small>
                                            <?= $timestamp
                                                ? date('H:i', $timestamp)
                                                : '-' ?>
                                        </small>

                                    </div>
                                </td>

                                <td>

                                    <span class="class-badge <?= $info['class'] ?>">

                                        <i class="bi <?= $info['icon'] ?>"></i>

                                        <?= htmlspecialchars($info['name']) ?>

                                    </span>

                                    <div style="font-size:10px;color:#64748b;margin-top:5px;">
                                        <?= htmlspecialchars($info['translation']) ?>
                                        (<?= htmlspecialchars($class) ?>)
                                    </div>

                                </td>

                                <td>
                                    <span class="confidence-value">
                                        <?= htmlspecialchars(
                                            formatConfidence($item['confidence'])
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="model-label">
                                        <?= htmlspecialchars($modelName) ?>
                                    </span>
                                </td>

                                <td>

                                    <a
                                        href="detail_history.php?id=<?= (int) $item['id'] ?>"
                                        class="detail-btn">

                                        <i class="bi bi-eye"></i>
                                        Lihat Detail

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <!-- JIKA BELUM ADA RIWAYAT -->

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>

                <h3>Belum Ada Riwayat Prediksi</h3>

                <p>
                    Kamu belum memiliki data prediksi hasil belajar.
                    Silakan lakukan prediksi terlebih dahulu untuk
                    melihat hasilnya di halaman ini.
                </p>

                <a
                    href="predict_manual.php"
                    class="start-predict-btn">

                    <i class="bi bi-plus-circle"></i>
                    Mulai Prediksi

                </a>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php include 'components/footer.php'; ?>