<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?message=Silakan login terlebih dahulu.');
    exit;
}

require_once __DIR__ . '/config/database.php';

// ============================================================
// 1. DATASET DAN MODEL
// ============================================================

$features = [
    'gender',
    'NationalITy',
    'PlaceofBirth',
    'StageID',
    'GradeID',
    'SectionID',
    'Topic',
    'Semester',
    'Relation',
    'raisedhands',
    'VisITedResources',
    'AnnouncementsView',
    'Discussion',
    'ParentAnsweringSurvey',
    'ParentschoolSatisfaction',
    'StudentAbsenceDays'
];

$allowedModels = ['DT', 'KNN', 'SVM'];
$model = $_POST['algorithm'] ?? 'SVM';

if (!in_array($model, $allowedModels, true)) {
    $model = 'SVM';
}

$result = [];
$error = null;

// ============================================================
// 2. PROSES UPLOAD DAN PREDIKSI CSV
// ============================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['predict_csv'])) {

    if (
        !isset($_FILES['csv_file']) ||
        $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = 'Upload gagal. Pastikan file CSV sudah dipilih.';
    } else {

        $originalName = $_FILES['csv_file']['name'];
        $tmpName = $_FILES['csv_file']['tmp_name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($extension !== 'csv') {
            $error = 'Format file harus CSV.';
        } elseif ($_FILES['csv_file']['size'] > 10 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 10 MB.';
        } else {

            $uploadDir = __DIR__ . '/uploads';

            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                $error = 'Folder uploads tidak dapat dibuat.';
            } else {

                $safeName = preg_replace(
                    '/[^a-zA-Z0-9._-]/',
                    '_',
                    basename($originalName)
                );

                $uploadPath = $uploadDir . '/' .
                    uniqid('education_', true) . '_' . $safeName;

                if (!move_uploaded_file($tmpName, $uploadPath)) {
                    $error = 'File gagal dipindahkan ke folder uploads.';
                } else {

                    // Jalankan model sesuai algoritma yang dipilih

                    $command = 'py '
                        . escapeshellarg(__DIR__ . '/predict.py') . ' '
                        . escapeshellarg($model) . ' '
                        . escapeshellarg($uploadPath) . ' 2>&1';

                    $output = shell_exec($command);

                    @unlink($uploadPath);

                    $decoded = json_decode(trim((string) $output), true);

                    if (!is_array($decoded)) {
                        $error = 'Output Python tidak valid. Periksa predict.py dan file model.';
                    } elseif (isset($decoded['error'])) {
                        $error = 'Prediksi gagal: ' . $decoded['error'];
                    } elseif (!array_is_list($decoded)) {
                        $error = 'Format hasil prediksi tidak sesuai.';
                    } elseif (count($decoded) === 0) {
                        $error = 'Dataset tidak memiliki baris untuk diprediksi.';
                    } else {

                        // ====================================================
                        // 3. SIMPAN HASIL PREDIKSI KE DATABASE
                        // ====================================================

                        $userId = (int) $_SESSION['user_id'];

                        $insert = mysqli_prepare(
                            $conn,
                            'INSERT INTO education_history
                            (user_id, features_json, prediction_result, confidence, algorithm)
                            VALUES (?, ?, ?, ?, ?)'
                        );

                        if (!$insert) {
                            $error = 'Gagal menyiapkan penyimpanan database: '
                                . mysqli_error($conn);
                        } else {

                            mysqli_begin_transaction($conn);
                            $saved = true;

                            foreach ($decoded as $row) {

                                $prediction = strtoupper(
                                    trim((string) ($row['prediction'] ?? ''))
                                );

                                if (!in_array($prediction, ['H', 'M', 'L'], true)) {
                                    $saved = false;
                                    $error = 'Ada hasil prediksi dengan kelas yang tidak dikenal.';
                                    break;
                                }

                                $featureData = [];

                                foreach ($features as $feature) {
                                    $featureData[$feature] =
                                        $row['data'][$feature] ?? null;
                                }

                                $featuresJson = json_encode(
                                    $featureData,
                                    JSON_UNESCAPED_UNICODE
                                );

                                $confidence = (
                                    isset($row['confidence']) &&
                                    is_numeric($row['confidence'])
                                ) ? (float) $row['confidence'] : null;

                                mysqli_stmt_bind_param(
                                    $insert,
                                    'issds',
                                    $userId,
                                    $featuresJson,
                                    $prediction,
                                    $confidence,
                                    $model
                                );

                                if (!mysqli_stmt_execute($insert)) {
                                    $saved = false;
                                    $error = 'Gagal menyimpan hasil prediksi: '
                                        . mysqli_stmt_error($insert);
                                    break;
                                }

                                $result[] = [
                                    'prediction' => $prediction,
                                    'confidence' => $confidence
                                ];
                            }

                            mysqli_stmt_close($insert);

                            if ($saved) {
                                mysqli_commit($conn);
                            } else {
                                mysqli_rollback($conn);
                                $result = [];
                            }
                        }
                    }
                }
            }
        }
    }
}

include __DIR__ . '/components/header.php';
?>

<style>
/* ============================================================
   LEARNLYTICS - CSV PREDICTION
   TEMA SAMA DENGAN PREDICT MANUAL
============================================================ */

.csv-page {
    max-width: 1100px;
    margin: 35px auto 70px;
    padding: 0 22px;
    color: #e2e8f0;
    font-family: inherit;
}

.csv-page * {
    box-sizing: border-box;
}

/* HEADING */

.csv-heading {
    text-align: center;
    margin-bottom: 30px;
}

.csv-label {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    color: #7dd3fc;
    background: rgba(56, 189, 248, .12);
    border: 1px solid rgba(56, 189, 248, .25);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 15px;
}

.csv-heading h1 {
    color: #f8fafc;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    margin-bottom: 12px;
}

.csv-heading p {
    color: #94a3b8;
    font-size: 14px;
    max-width: 650px;
    margin: auto;
    line-height: 1.8;
}

/* LAYOUT */

.csv-layout {
    display: grid;
    grid-template-columns: minmax(280px, .85fr) minmax(0, 1.4fr);
    gap: 22px;
    align-items: start;
}

/* CARD */

.csv-card {
    background: #172338;
    border: 1px solid rgba(125, 211, 252, .15);
    border-radius: 22px;
    padding: 27px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, .2);
}

.csv-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid rgba(148, 163, 184, .15);
}

.csv-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    background: rgba(56, 189, 248, .13);
    color: #38bdf8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.csv-card-header h2 {
    color: #f8fafc;
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.csv-card-header p {
    font-size: 11px;
    color: #94a3b8;
    margin: 5px 0 0;
}

/* FORM */

.csv-field {
    margin-bottom: 22px;
}

.csv-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #cbd5e1;
    margin-bottom: 9px;
}

/* ALGORITHM SELECT */

.csv-select {
    display: block;
    width: 100%;
    padding: 14px 15px;
    background: #0f1b2e;
    border: 1px solid #334155;
    border-radius: 10px;
    color: #e2e8f0;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.csv-select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, .12);
}

.csv-select option {
    background: #172338;
    color: #e2e8f0;
}

/* FILE INPUT */

.csv-file {
    display: block;
    width: 100%;
    padding: 17px;
    background: #0f1b2e;
    border: 1.5px dashed #475569;
    border-radius: 10px;
    font-size: 12px;
    color: #cbd5e1;
    cursor: pointer;
}

.csv-file:hover {
    border-color: #38bdf8;
    background: #13243b;
}

.csv-file::file-selector-button {
    background: #1e3a5f;
    color: #7dd3fc;
    border: 1px solid #334155;
    border-radius: 7px;
    padding: 8px 12px;
    margin-right: 10px;
    cursor: pointer;
}

.csv-help {
    font-size: 10px;
    color: #64748b;
    margin-top: 9px;
    line-height: 1.6;
}

/* BUTTON */

.csv-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 49px;
    padding: 13px 18px;
    border: none;
    border-radius: 11px;
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #0f172a;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .25s ease;
    margin-top: 12px;
}

.csv-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(56, 189, 248, .2);
    color: #0f172a;
}

.csv-btn-secondary {
    background: #0f1b2e;
    border: 1px solid #334155;
    color: #7dd3fc;
}

.csv-btn-secondary:hover {
    background: #1e293b;
    color: #7dd3fc;
}

.csv-btn-green {
    background: rgba(16, 185, 129, .1);
    border: 1px solid rgba(52, 211, 153, .3);
    color: #6ee7b7;
}

.csv-btn-green:hover {
    background: rgba(16, 185, 129, .18);
    color: #6ee7b7;
}

/* ALERT */

.csv-alert {
    padding: 15px 18px;
    border: 1px solid rgba(248, 113, 113, .3);
    background: rgba(239, 68, 68, .12);
    color: #fca5a5;
    border-radius: 12px;
    font-size: 13px;
    margin-bottom: 22px;
    line-height: 1.6;
}

/* RESULT */

.csv-result-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 15px;
    background: rgba(56, 189, 248, .08);
    color: #7dd3fc;
    border: 1px solid rgba(56, 189, 248, .2);
    border-radius: 11px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 18px;
}

/* TABLE */

.csv-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #334155;
    border-radius: 12px;
}

.csv-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 12px;
}

.csv-table thead {
    background: #0f1b2e;
    color: #7dd3fc;
}

.csv-table th {
    padding: 15px 16px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .6px;
    white-space: nowrap;
}

.csv-table td {
    padding: 14px 16px;
    border-top: 1px solid rgba(148, 163, 184, .12);
    color: #cbd5e1;
}

.csv-table tbody tr:hover {
    background: rgba(56, 189, 248, .05);
}

.csv-table td:last-child,
.csv-table th:last-child {
    text-align: right;
}

/* CLASS BADGES */

.csv-badge {
    display: inline-block;
    min-width: 76px;
    text-align: center;
    padding: 6px 11px;
    border-radius: 30px;
    border: 1px solid;
    font-size: 11px;
    font-weight: 800;
}

.csv-high {
    background: rgba(56, 189, 248, .12);
    color: #7dd3fc;
    border-color: rgba(56, 189, 248, .3);
}

.csv-medium {
    background: rgba(251, 191, 36, .1);
    color: #fcd34d;
    border-color: rgba(251, 191, 36, .3);
}

.csv-low {
    background: rgba(148, 163, 184, .1);
    color: #cbd5e1;
    border-color: rgba(148, 163, 184, .3);
}

/* EMPTY STATE */

.csv-empty {
    text-align: center;
    padding: 55px 20px;
    background: #0f1b2e;
    border: 1px dashed #475569;
    border-radius: 13px;
    color: #94a3b8;
}

.csv-empty-icon {
    font-size: 35px;
    margin-bottom: 13px;
    color: #38bdf8;
}

.csv-empty h3 {
    color: #f8fafc;
    font-size: 15px;
    margin: 0 0 8px;
}

.csv-empty p {
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

.csv-note {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 16px;
    line-height: 1.7;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .csv-layout {
        grid-template-columns: 1fr;
    }

    .csv-page {
        margin-top: 35px;
        padding: 0 17px 50px;
    }
}

@media (max-width: 480px) {
    .csv-card {
        padding: 19px;
    }

    .csv-heading h1 {
        font-size: 27px;
    }
}
</style>

<main class="csv-page">

    <!-- HEADING -->

    <div class="csv-heading">
        <div class="csv-label">
            <span>●</span>
            Academic Performance Prediction
        </div>

        <h1>Dataset Prediction</h1>

        <p>
            Upload dataset siswa dalam format CSV untuk memprediksi
            kategori performa akademik menggunakan algoritma
            Machine Learning.
        </p>
    </div>

    <!-- ERROR MESSAGE -->

    <?php if ($error): ?>
        <div class="csv-alert">
            ⚠ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="csv-layout">

        <!-- FORM UPLOAD -->

        <section class="csv-card">

            <div class="csv-card-header">
                <div class="csv-icon">↑</div>

                <div>
                    <h2>Upload Dataset</h2>
                    <p>Masukkan file CSV untuk diproses</p>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data">

                <!-- PILIH ALGORITMA -->

                <div class="csv-field">
                    <label for="algorithm">Pilih Algoritma Prediksi</label>

                    <select
                        name="algorithm"
                        id="algorithm"
                        class="csv-select"
                        required
                    >
                        <option value="DT" <?= $model === 'DT' ? 'selected' : '' ?>>
                            Decision Tree (DT)
                        </option>

                        <option value="KNN" <?= $model === 'KNN' ? 'selected' : '' ?>>
                            K-Nearest Neighbors (KNN)
                        </option>

                        <option value="SVM" <?= $model === 'SVM' ? 'selected' : '' ?>>
                            Support Vector Machine (SVM)
                        </option>
                    </select>
                </div>

                <!-- PILIH FILE -->

                <div class="csv-field">
                    <label for="csv_file">Pilih File Dataset</label>

                    <input
                        type="file"
                        name="csv_file"
                        id="csv_file"
                        accept=".csv"
                        required
                        class="csv-file"
                    >

                    <p class="csv-help">
                        Format file harus CSV dengan kolom sesuai dataset
                        xAPI-Edu-Data. Ukuran maksimal 10 MB.
                    </p>
                </div>

                <!-- BUTTON PREDIKSI -->

                <button
                    type="submit"
                    name="predict_csv"
                    class="csv-btn"
                >
                    Jalankan Prediksi →
                </button>

                <?php if (!empty($result)): ?>
                    <a
                        href="history.php"
                        class="csv-btn csv-btn-secondary"
                    >
                        Lihat Riwayat Prediksi
                    </a>
                <?php endif; ?>

                <!-- DOWNLOAD TEMPLATE -->

                <a
                    href="template/template_dataset.csv"
                    download
                    class="csv-btn csv-btn-green"
                >
                    ↓ Download Template Dataset
                </a>

            </form>

        </section>

        <!-- HASIL PREDIKSI -->

        <section class="csv-card">

            <div class="csv-card-header">
                <div class="csv-icon">▤</div>

                <div>
                    <h2>Hasil Prediksi</h2>
                    <p>Hasil klasifikasi performa akademik siswa</p>
                </div>
            </div>

            <?php if (!empty($result)): ?>

                <div class="csv-result-info">
                    ✓ Berhasil memprediksi <?= count($result) ?> baris
                    menggunakan model <?= htmlspecialchars($model, ENT_QUOTES, 'UTF-8') ?>.
                </div>

                <div class="csv-table-wrap">
                    <table class="csv-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Predicted Class</th>
                                <th>Confidence</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($result as $index => $row): ?>

                                <?php
                                $class = $row['prediction'];

                                if ($class === 'H') {
                                    $badge = 'csv-high';
                                    $className = 'High';
                                } elseif ($class === 'M') {
                                    $badge = 'csv-medium';
                                    $className = 'Middle';
                                } else {
                                    $badge = 'csv-low';
                                    $className = 'Low';
                                }

                                $confidence = $row['confidence'];

                                if ($confidence !== null && $confidence <= 1) {
                                    $confidence *= 100;
                                }
                                ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <span class="csv-badge <?= $badge ?>">
                                            <?= htmlspecialchars(
                                                $className,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= $confidence !== null
                                            ? htmlspecialchars(
                                                number_format($confidence, 2),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) . '%'
                                            : 'N/A' ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <p class="csv-note">
                    Keterangan: High (H) menunjukkan performa tinggi,
                    Middle (M) menunjukkan performa menengah, dan
                    Low (L) menunjukkan performa rendah.
                </p>

            <?php else: ?>

                <div class="csv-empty">
                    <div class="csv-empty-icon">▤</div>

                    <h3>Belum Ada Hasil Prediksi</h3>

                    <p>
                        Upload dataset CSV terlebih dahulu.
                        Hasil prediksi akan ditampilkan di bagian ini.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </div>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>