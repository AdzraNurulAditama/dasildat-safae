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
body { background: #f5f8ff !important; }

.csv-page {
    --ink: #0f172a;
    --text: #475569;
    --line: #e2e8f0;
    --soft: #f8faff;
    --gradient: linear-gradient(135deg, #0284c7, #4f46e5);
    --shadow: 0 1px 2px rgba(15,23,42,.04), 0 12px 32px rgba(49,71,140,.09);
    max-width: 1100px;
    margin: 35px auto 70px;
    padding: 0 22px;
    color: var(--ink);
    font-family: inherit;
}

.csv-page * {
    box-sizing: border-box;
}

/* HEADING */

.csv-heading {
    position: relative;
    overflow: hidden;
    text-align: center;
    margin-bottom: 25px;
    padding: 40px 24px;
    border-radius: 24px;
    background: var(--gradient);
    box-shadow: 0 20px 44px rgba(79,70,229,.24);
}

.csv-heading::before,
.csv-heading::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    border: 38px solid rgba(255,255,255,.11);
}

.csv-heading::before {
    width: 210px;
    height: 210px;
    left: -80px;
    bottom: -110px;
}

.csv-heading::after {
    width: 260px;
    height: 260px;
    right: -70px;
    top: -120px;
}

.csv-heading > * {
    position: relative;
    z-index: 1;
}

.csv-label {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    color: #3730a3;
    background: #fff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 15px;
}

.csv-heading h1 {
    color: #fff;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    letter-spacing: -.02em;
    margin-bottom: 12px;
}

.csv-heading p {
    color: #eef2ff;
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
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 22px;
    padding: 27px;
    box-shadow: var(--shadow);
}

.csv-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid var(--line);
}

.csv-icon {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 13px;
    background: var(--gradient);
    box-shadow: 0 8px 18px rgba(79,70,229,.25);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.csv-card-header h2 {
    color: var(--ink);
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.csv-card-header p {
    font-size: 12px;
    color: var(--text);
    margin: 5px 0 0;
}

/* FORM */

.csv-field {
    margin-bottom: 22px;
}

.csv-field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 9px;
}

/* ALGORITHM SELECT */

.csv-select {
    display: block;
    width: 100%;
    padding: 14px 15px;
    background: var(--soft);
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    color: var(--ink);
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.csv-select:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,.18);
}

.csv-select option {
    background: #fff;
    color: var(--ink);
}

/* FILE INPUT */

.csv-file {
    display: block;
    width: 100%;
    padding: 24px 16px;
    background: #eef2ff;
    border: 2px dashed #a5b4fc;
    border-radius: 14px;
    font-size: 12px;
    color: #334155;
    cursor: pointer;
    transition: .2s;
}

.csv-file:hover,
.csv-file:focus-visible {
    border-color: #4f46e5;
    background: #e0e7ff;
}

.csv-file::file-selector-button {
    background: #fff;
    color: #3730a3;
    border: 1px solid #c7d2fe;
    border-radius: 30px;
    padding: 9px 15px;
    margin-right: 10px;
    font-weight: 700;
    cursor: pointer;
}

.csv-help {
    font-size: 11px;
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
    min-height: 50px;
    padding: 13px 18px;
    border: 1px solid transparent;
    border-radius: 50px;
    background: var(--gradient);
    box-shadow: 0 12px 26px rgba(79,70,229,.3);
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .25s ease;
    margin-top: 12px;
}

.csv-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 32px rgba(79,70,229,.4);
    color: #fff;
}

.csv-btn-secondary {
    background: #fff;
    border-color: #c7d2fe;
    box-shadow: none;
    color: #3730a3;
}

.csv-btn-secondary:hover {
    background: #eef2ff;
    box-shadow: none;
    color: #3730a3;
}

.csv-btn-green {
    background: #ecfdf5;
    border-color: #6ee7b7;
    box-shadow: none;
    color: #047857;
}

.csv-btn-green:hover {
    background: #d1fae5;
    box-shadow: none;
    color: #065f46;
}

/* ALERT */

.csv-alert {
    padding: 15px 18px;
    border: 1px solid #fecdd3;
    background: #fff1f2;
    color: #9f1239;
    border-radius: 14px;
    font-size: 13px;
    margin-bottom: 22px;
    line-height: 1.6;
}

/* RESULT */

.csv-result-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 16px;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 18px;
}

/* TABLE */

.csv-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: 14px;
}

.csv-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}

.csv-table thead {
    background: #eef2ff;
    color: #3730a3;
}

.csv-table th {
    padding: 15px 16px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .6px;
    white-space: nowrap;
}

.csv-table td {
    padding: 14px 16px;
    border-top: 1px solid var(--line);
    color: #334155;
}

.csv-table tbody tr:hover {
    background: var(--soft);
}

.csv-table td:last-child,
.csv-table th:last-child {
    text-align: right;
}

.csv-table td:last-child {
    font-weight: 800;
    color: #4338ca;
}

/* CLASS BADGES */

.csv-badge {
    display: inline-block;
    min-width: 76px;
    text-align: center;
    padding: 6px 11px;
    border-radius: 30px;
    border: 1px solid;
    font-size: 12px;
    font-weight: 800;
}

.csv-high {
    background: #d1fae5;
    color: #065f46;
    border-color: #a7f3d0;
}

.csv-medium {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
}

.csv-low {
    background: #ffe4e6;
    color: #9f1239;
    border-color: #fecdd3;
}

/* EMPTY STATE */

.csv-empty {
    text-align: center;
    padding: 70px 20px;
    background: var(--soft);
    border: 2px dashed #c7d2fe;
    border-radius: 16px;
    color: var(--text);
}

.csv-empty-icon {
    display: grid;
    place-items: center;
    width: 82px;
    height: 82px;
    margin: 0 auto 20px;
    border-radius: 24px;
    background: var(--gradient);
    box-shadow: 0 14px 30px rgba(79,70,229,.28);
    font-size: 38px;
    color: #fff;
}

.csv-empty h3 {
    color: var(--ink);
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 8px;
}

.csv-empty p {
    font-size: 13px;
    margin: 0;
    line-height: 1.7;
}

.csv-note {
    font-size: 12px;
    color: var(--text);
    margin-top: 16px;
    line-height: 1.7;
}

/* ANIMASI MASUK */

@keyframes csvFadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

.csv-heading,
.csv-card { animation: csvFadeUp .6s ease backwards; }
.csv-card { animation-delay: .12s; }
.csv-card + .csv-card { animation-delay: .22s; }

@media (prefers-reduced-motion: reduce) {
    .csv-page * {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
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

    .csv-heading {
        padding: 28px 18px;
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