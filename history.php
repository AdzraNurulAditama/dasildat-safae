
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
.history-page {
    max-width: 1150px;
    margin: 120px auto 70px;
    padding: 0 22px;
    color: #e2e8f0;
}

/* HEADER */

.history-heading {
    margin-bottom: 30px;
}

.history-heading .eyebrow {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    color: #7dd3fc;
    background: rgba(56,189,248,.12);
    border: 1px solid rgba(56,189,248,.25);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-bottom: 15px;
}

.history-heading h1 {
    color: #f8fafc;
    font-size: clamp(27px,4vw,36px);
    font-weight: 800;
    margin-bottom: 10px;
}

.history-heading p {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

/* STATISTIK */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 17px;
    margin-bottom: 30px;
}

.stat-card {
    background: #172338;
    border: 1px solid rgba(125,211,252,.13);
    border-radius: 17px;
    padding: 21px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 20px;
    flex-shrink: 0;
}

.stat-icon.total {
    background: rgba(56,189,248,.13);
    color: #38bdf8;
}

.stat-icon.high {
    background: rgba(34,197,94,.13);
    color: #4ade80;
}

.stat-icon.middle {
    background: rgba(234,179,8,.13);
    color: #facc15;
}

.stat-icon.low {
    background: rgba(239,68,68,.13);
    color: #f87171;
}

.stat-info span {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 5px;
}

.stat-info strong {
    color: #f8fafc;
    font-size: 23px;
    font-weight: 800;
}

/* KONTEN RIWAYAT */

.history-card {
    background: #172338;
    border: 1px solid rgba(125,211,252,.15);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 18px 45px rgba(0,0,0,.15);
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
    gap: 12px;
}

.history-title-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(56,189,248,.13);
    color: #38bdf8;
    font-size: 19px;
}

.history-title h3 {
    color: #f8fafc;
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.history-title p {
    color: #94a3b8;
    font-size: 11px;
    margin: 4px 0 0;
}

/* TOMBOL */

.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    background: rgba(239,68,68,.1);
    border: 1px solid rgba(248,113,113,.3);
    border-radius: 10px;
    color: #fca5a5;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.delete-btn:hover {
    background: rgba(239,68,68,.2);
    color: #fecaca;
}

.detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 13px;
    background: rgba(56,189,248,.12);
    border: 1px solid rgba(56,189,248,.25);
    border-radius: 9px;
    color: #7dd3fc;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.detail-btn:hover {
    background: rgba(56,189,248,.22);
    color: #bae6fd;
}

/* TABEL */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

.history-table thead {
    background: #0f1b2e;
}

.history-table th {
    padding: 15px 14px;
    color: #94a3b8;
    font-size: 11px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid #334155;
}

.history-table td {
    padding: 17px 14px;
    color: #cbd5e1;
    font-size: 12px;
    border-bottom: 1px solid rgba(148,163,184,.1);
    vertical-align: middle;
}

.history-table tbody tr {
    transition: .2s;
}

.history-table tbody tr:hover {
    background: rgba(56,189,248,.045);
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
    color: #e2e8f0;
    font-size: 12px;
}

.date-info small {
    color: #64748b;
    font-size: 10px;
}

/* BADGE KELAS */

.class-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.class-badge.high {
    color: #86efac;
    background: rgba(34,197,94,.12);
    border: 1px solid rgba(74,222,128,.2);
}

.class-badge.middle {
    color: #fde047;
    background: rgba(234,179,8,.12);
    border: 1px solid rgba(250,204,21,.2);
}

.class-badge.low {
    color: #fca5a5;
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(248,113,113,.2);
}

.confidence-value {
    color: #7dd3fc;
    font-weight: 800;
}

.model-label {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 7px;
    background: #26364d;
    color: #cbd5e1;
    font-size: 10px;
    font-weight: 700;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 65px 20px;
}

.empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border-radius: 22px;
    background: rgba(56,189,248,.1);
    color: #38bdf8;
    font-size: 32px;
}

.empty-state h3 {
    color: #f8fafc;
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 9px;
}

.empty-state p {
    max-width: 400px;
    margin: 0 auto 22px;
    color: #94a3b8;
    font-size: 12px;
    line-height: 1.8;
}

.start-predict-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 20px;
    border-radius: 11px;
    background: linear-gradient(135deg,#38bdf8,#818cf8);
    color: #0f172a;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    transition: .2s;
}

.start-predict-btn:hover {
    color: #0f172a;
    transform: translateY(-2px);
}

@media(max-width:850px) {
    .stats-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width:600px) {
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
