
<?php
session_start();

/* =========================================
   1. CEK LOGIN DAN DATA SESSION
========================================= */

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['prediction_data'])) {
    header('Location: predict_manual.php');
    exit;
}

$sessionData = $_SESSION['prediction_data'];

$requiredPrevious = [
    'gender',
    'NationalITy',
    'PlaceofBirth',
    'StageID',
    'GradeID',
    'SectionID',
    'Topic',
    'Semester',
    'Relation',
    'ParentAnsweringSurvey',
    'ParentschoolSatisfaction',
    'StudentAbsenceDays'
];

foreach ($requiredPrevious as $field) {
    if (!array_key_exists($field, $sessionData)) {
        header('Location: predict_manual.php');
        exit;
    }
}

/* =========================================
   2. TOMBOL PREDIKSI BARU
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['new_prediction'])
) {
    unset($_SESSION['prediction_data']);

    header('Location: predict_manual.php');
    exit;
}

/* =========================================
   3. DATA AKTIVITAS PEMBELAJARAN
========================================= */

$numericFields = [
    'raisedhands' => ['min' => 0, 'max' => 100],
    'VisITedResources' => ['min' => 0, 'max' => 99],
    'AnnouncementsView' => ['min' => 0, 'max' => 98],
    'Discussion' => ['min' => 1, 'max' => 99]
];

$labels = [
    'raisedhands' => 'Raised Hands',
    'VisITedResources' => 'Visited Resources',
    'AnnouncementsView' => 'Announcements View',
    'Discussion' => 'Discussion'
];

$descriptions = [
    'raisedhands' => 'Jumlah siswa mengangkat tangan selama pembelajaran.',
    'VisITedResources' => 'Jumlah akses siswa terhadap materi pembelajaran.',
    'AnnouncementsView' => 'Jumlah pengumuman yang telah dilihat siswa.',
    'Discussion' => 'Jumlah aktivitas diskusi yang dilakukan siswa.'
];

/* =========================================
   4. DATA MODEL
========================================= */

$models = [
    'DT' => [
        'name' => 'Decision Tree',
        'description' => 'Klasifikasi menggunakan pohon keputusan',
        'icon' => 'bi-diagram-3'
    ],

    'KNN' => [
        'name' => 'K-Nearest Neighbors',
        'description' => 'Klasifikasi berdasarkan tetangga terdekat',
        'icon' => 'bi-people'
    ],

    'NN' => [
        'name' => 'Neural Network',
        'description' => 'Klasifikasi menggunakan jaringan saraf tiruan',
        'icon' => 'bi-diagram-2'
    ]
];

/* =========================================
   5. LABEL RINGKASAN DATA
========================================= */

$summaryGroups = [
    'Informasi Siswa' => [
        'gender' => 'Jenis Kelamin',
        'NationalITy' => 'Kewarganegaraan',
        'PlaceofBirth' => 'Tempat Lahir',
        'StageID' => 'Tingkat Pendidikan',
        'GradeID' => 'Kelas',
        'SectionID' => 'Bagian Kelas'
    ],

    'Informasi Akademik' => [
        'Topic' => 'Mata Pelajaran',
        'Semester' => 'Semester',
        'Relation' => 'Hubungan dengan Orang Tua',
        'ParentAnsweringSurvey' => 'Orang Tua Mengisi Survei',
        'ParentschoolSatisfaction' => 'Kepuasan Orang Tua',
        'StudentAbsenceDays' => 'Jumlah Hari Ketidakhadiran'
    ],

    'Aktivitas Pembelajaran' => [
        'raisedhands' => 'Raised Hands',
        'VisITedResources' => 'Visited Resources',
        'AnnouncementsView' => 'Announcements View',
        'Discussion' => 'Discussion'
    ]
];

/* =========================================
   6. INFORMASI HASIL PREDIKSI
========================================= */

$resultInfo = [
    'H' => [
        'name' => 'High',
        'translation' => 'Tinggi',
        'description' => 'Siswa termasuk dalam kategori hasil belajar tinggi berdasarkan pola data yang diproses oleh model.',
        'class' => 'high'
    ],

    'M' => [
        'name' => 'Middle',
        'translation' => 'Menengah',
        'description' => 'Siswa termasuk dalam kategori hasil belajar menengah berdasarkan pola data yang diproses oleh model.',
        'class' => 'middle'
    ],

    'L' => [
        'name' => 'Low',
        'translation' => 'Rendah',
        'description' => 'Siswa termasuk dalam kategori hasil belajar rendah berdasarkan pola data yang diproses oleh model.',
        'class' => 'low'
    ]
];

/* =========================================
   7. FUNGSI TERJEMAHAN NILAI
========================================= */

function displayFeatureValue($value, $key = '')
{
    $value = (string) $value;

    if ($key === 'Semester') {
        if ($value === 'F') {
            return 'Semester F';
        }

        if ($value === 'S') {
            return 'Semester S';
        }
    }

    if ($key === 'gender') {
        if ($value === 'M') {
            return 'Laki-laki';
        }

        if ($value === 'F') {
            return 'Perempuan';
        }
    }

    $translations = [
        'Father' => 'Ayah',
        'Mum' => 'Ibu',
        'Yes' => 'Ya',
        'No' => 'Tidak',
        'Good' => 'Baik',
        'Bad' => 'Kurang',
        'Under-7' => 'Di bawah 7 hari',
        'Above-7' => 'Di atas 7 hari',
        'lowerlevel' => 'Lower Level',
        'MiddleSchool' => 'Middle School',
        'HighSchool' => 'High School'
    ];

    return $translations[$value] ?? $value;
}

/* =========================================
   8. PROSES PREDIKSI
========================================= */

$error = null;
$pred = null;
$decoded = null;
$model = 'DT';

$data = $_SESSION['prediction_data'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = $_SESSION['prediction_data'];

    // Validasi empat fitur aktivitas
    foreach ($numericFields as $key => $range) {

        $value = filter_var(
            $_POST[$key] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $value === false ||
            $value < $range['min'] ||
            $value > $range['max']
        ) {
            $error = $labels[$key]
                . ' harus bernilai antara '
                . $range['min']
                . ' sampai '
                . $range['max']
                . '.';

            break;
        }

        $data[$key] = $value;
    }

    // Validasi pilihan model
    $model = $_POST['model'] ?? 'DT';

    if (!array_key_exists($model, $models)) {
        $error = 'Model yang dipilih tidak valid.';
    }

    // Daftar seluruh fitur
    $requiredFeatures = [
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

    // Pastikan seluruh fitur tersedia
    if (!$error) {
        foreach ($requiredFeatures as $feature) {
            if (!array_key_exists($feature, $data)) {
                $error = 'Data ' . $feature . ' belum lengkap.';
                break;
            }
        }
    }

    /* =========================================
       MENJALANKAN PYTHON
    ========================================= */

    if (!$error) {

        $tmp = tempnam(sys_get_temp_dir(), 'edu_');

        if ($tmp === false) {

            $error = 'Gagal membuat file sementara.';

        } else {

            $jsonData = json_encode(
                $data,
                JSON_UNESCAPED_UNICODE
            );

            if ($jsonData === false) {

                $error = 'Gagal mengubah data menjadi JSON.';
                @unlink($tmp);

            } elseif (file_put_contents($tmp, $jsonData) === false) {

                $error = 'Gagal menyiapkan data untuk prediksi.';
                @unlink($tmp);

            } else {

                $script = __DIR__ . DIRECTORY_SEPARATOR . 'predict_manual.py';

                if (!file_exists($script)) {

                    $error = 'File predict_manual.py tidak ditemukan.';

                } else {

                    // Jalankan Python dan tangkap output-nya
                    $cmd = 'py '
                        . escapeshellarg($script)
                        . ' '
                        . escapeshellarg($model)
                        . ' '
                        . escapeshellarg($tmp)
                        . ' 2>&1';

                    $raw = shell_exec($cmd);

                    // Hapus file sementara
                    @unlink($tmp);

                    if ($raw === null || trim($raw) === '') {

                        $error = 'Python tidak menghasilkan output. Periksa instalasi Python dan konfigurasi shell_exec.';

                    } else {

                        /*
                         * Cari baris JSON yang valid.
                         * Ini menghindari kegagalan jika output
                         * Python memiliki pesan tambahan.
                         */

                        $decoded = null;

                        $outputLines = preg_split(
                            '/\r\n|\r|\n/',
                            trim($raw)
                        );

                        foreach (array_reverse($outputLines) as $line) {

                            $line = trim($line);

                            if ($line === '') {
                                continue;
                            }

                            $jsonResult = json_decode($line, true);

                            if (
                                json_last_error() === JSON_ERROR_NONE &&
                                is_array($jsonResult)
                            ) {
                                $decoded = $jsonResult;
                                break;
                            }
                        }

                        if (!is_array($decoded)) {

                            $error = 'Output Python bukan JSON yang valid. Detail: '
                                . substr(trim($raw), 0, 1200);

                        } elseif (isset($decoded['error'])) {

                            $error = 'Prediksi gagal: ' . $decoded['error'];

                        } elseif (!isset($decoded['prediction'])) {

                            $error = 'Python tidak mengembalikan hasil prediksi. Output: '
                                . substr(trim($raw), 0, 1200);

                        } else {

                            $pred = strtoupper(
                                trim((string) $decoded['prediction'])
                            );

                            if (!array_key_exists($pred, $resultInfo)) {
                                $error = 'Kategori hasil prediksi tidak dikenali: '
                                    . htmlspecialchars($pred);
                                $pred = null;
                            }
                        }
                    }
                }
            }
        }
    }

    /* =========================================
       9. SIMPAN HASIL KE DATABASE
    ========================================= */

    if (!$error && $pred !== null) {

        require_once __DIR__ . '/config/database.php';

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO education_history
            (user_id, features_json, prediction_result, confidence, algorithm)
            VALUES (?, ?, ?, ?, ?)'
        );

        if (!$stmt) {

            $error = 'Gagal menyiapkan penyimpanan: '
                . mysqli_error($conn);

        } else {

            $userId = (int) $_SESSION['user_id'];

            $featuresJson = json_encode(
                $data,
                JSON_UNESCAPED_UNICODE
            );

            $confidence = null;

            if (
                isset($decoded['confidence']) &&
                is_numeric($decoded['confidence'])
            ) {
                $confidence = (float) $decoded['confidence'];

                if ($confidence >= 0 && $confidence <= 1) {
                    $confidence *= 100;
                }
            }

            mysqli_stmt_bind_param(
                $stmt,
                'issds',
                $userId,
                $featuresJson,
                $pred,
                $confidence,
                $model
            );

            if (!mysqli_stmt_execute($stmt)) {

                $error = 'Gagal menyimpan hasil: '
                    . mysqli_stmt_error($stmt);

                $pred = null;

            }

            mysqli_stmt_close($stmt);
        }

        if (!$error) {
            $_SESSION['prediction_data'] = $data;
        }
    }
}

/* =========================================
   10. PERSIAPAN TAMPILAN HASIL
========================================= */

$previous = $_SESSION['prediction_data'];

$confidenceDisplay = null;

if (
    $pred !== null &&
    isset($decoded['confidence']) &&
    is_numeric($decoded['confidence'])
) {

    $confidenceValue = (float) $decoded['confidence'];

    if ($confidenceValue >= 0 && $confidenceValue <= 1) {
        $confidenceValue *= 100;
    }

    $confidenceDisplay = number_format($confidenceValue, 2);
}

include 'components/header.php';
?>

<style>
.prediction-page {
    max-width: 1100px;
    margin: 35px auto 70px;
    padding: 0 22px;
    color: #e2e8f0;
}

.prediction-heading {
    text-align: center;
    margin-bottom: 25px;
}

.prediction-heading .eyebrow {
    display: inline-block;
    padding: 7px 15px;
    border-radius: 30px;
    color: #7dd3fc;
    background: rgba(56,189,248,.12);
    border: 1px solid rgba(56,189,248,.25);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 15px;
}

.prediction-heading h1 {
    color: #f8fafc;
    font-size: clamp(28px,4vw,40px);
    font-weight: 800;
    margin-bottom: 12px;
}

.prediction-heading p {
    color: #94a3b8;
    font-size: 14px;
    max-width: 650px;
    margin: auto;
    line-height: 1.8;
}

.progress-area {
    max-width: 550px;
    margin: 0 auto 30px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    color: #94a3b8;
    font-size: 12px;
    margin-bottom: 9px;
}

.progress-track {
    height: 7px;
    background: #26364d;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg,#38bdf8,#818cf8);
}

.prediction-card,
.summary-card {
    background: #172338;
    border: 1px solid rgba(125,211,252,.15);
    border-radius: 22px;
    padding: 30px;
    box-shadow: 0 18px 45px rgba(0,0,0,.2);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 22px;
    border-bottom: 1px solid rgba(148,163,184,.15);
}

.section-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(56,189,248,.13);
    color: #38bdf8;
    font-size: 18px;
}

.section-title h3 {
    font-size: 16px;
    font-weight: 800;
    color: #f8fafc;
    margin: 0;
}

.section-title p {
    font-size: 11px;
    color: #94a3b8;
    margin: 4px 0 0;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 22px;
}

.form-group label {
    display: block;
    color: #cbd5e1;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.form-group input {
    width: 100%;
    height: 47px;
    background: #0f1b2e;
    border: 1px solid #334155;
    border-radius: 10px;
    color: #e2e8f0;
    padding: 0 13px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
}

.form-group input:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
}

.form-group small {
    display: block;
    color: #64748b;
    font-size: 10px;
    line-height: 1.6;
    margin-top: 7px;
}

.model-selection {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 14px;
}

.model-option {
    position: relative;
}

.model-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.model-option label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 17px;
    min-height: 85px;
    background: #0f1b2e;
    border: 1px solid #334155;
    border-radius: 13px;
    cursor: pointer;
    transition: .25s;
}

.model-option label:hover {
    border-color: #38bdf8;
    transform: translateY(-2px);
}

.model-option input:checked + label {
    border-color: #38bdf8;
    background: rgba(14,165,233,.12);
    box-shadow: 0 0 0 2px rgba(56,189,248,.08);
}

.model-symbol {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: rgba(56,189,248,.12);
    border-radius: 11px;
    color: #38bdf8;
    font-size: 19px;
}

.model-info strong {
    display: block;
    color: #f8fafc;
    font-size: 12px;
    margin-bottom: 4px;
}

.model-info small {
    color: #94a3b8;
    font-size: 10px;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 30px;
}

.btn-back,
.btn-predict,
.btn-history {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 14px 22px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .25s;
}

.btn-back {
    color: #cbd5e1;
    background: #26364d;
    border: 1px solid #3b4b63;
}

.btn-predict {
    color: #0f172a;
    background: linear-gradient(135deg,#38bdf8,#818cf8);
    border: none;
}

.btn-history {
    color: #e2e8f0;
    background: #26364d;
    border: 1px solid #3b4b63;
}

.btn-back:hover,
.btn-predict:hover,
.btn-history:hover {
    transform: translateY(-2px);
}

.result-card {
    padding: 30px;
    margin-bottom: 25px;
    border-radius: 18px;
    border: 1px solid;
}

.result-card.high {
    background: rgba(34,197,94,.09);
    border-color: rgba(74,222,128,.3);
}

.result-card.middle {
    background: rgba(234,179,8,.08);
    border-color: rgba(250,204,21,.3);
}

.result-card.low {
    background: rgba(239,68,68,.08);
    border-color: rgba(248,113,113,.3);
}

.result-top {
    display: flex;
    align-items: center;
    gap: 17px;
}

.result-icon {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 15px;
    background: rgba(34,197,94,.15);
    color: #4ade80;
    font-size: 25px;
}

.result-card.middle .result-icon {
    background: rgba(234,179,8,.15);
    color: #facc15;
}

.result-card.low .result-icon {
    background: rgba(239,68,68,.15);
    color: #f87171;
}

.result-status {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}

.result-card.high .result-status,
.result-card.high h2 {
    color: #86efac;
}

.result-card.middle .result-status,
.result-card.middle h2 {
    color: #fde047;
}

.result-card.low .result-status,
.result-card.low h2 {
    color: #fca5a5;
}

.result-card h2 {
    font-size: 27px;
    font-weight: 800;
    margin: 8px 0;
}

.result-description {
    color: #cbd5e1;
    font-size: 13px;
    line-height: 1.8;
    margin: 18px 0 0;
}

.result-metrics {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 15px;
    margin-top: 25px;
}

.metric-box {
    padding: 17px;
    background: rgba(15,23,42,.45);
    border: 1px solid rgba(148,163,184,.15);
    border-radius: 13px;
}

.metric-box span {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 7px;
}

.metric-box strong {
    color: #f8fafc;
    font-size: 16px;
}

.result-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

.summary-card {
    margin-top: 25px;
}

.summary-heading {
    margin-bottom: 22px;
}

.summary-heading h3 {
    color: #f8fafc;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 6px;
}

.summary-heading p {
    color: #94a3b8;
    font-size: 12px;
    margin: 0;
}

.summary-group {
    margin-bottom: 24px;
}

.summary-group:last-child {
    margin-bottom: 0;
}

.summary-group h4 {
    color: #7dd3fc;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 13px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
}

.summary-item {
    padding: 13px 15px;
    background: #0f1b2e;
    border: 1px solid #26364d;
    border-radius: 10px;
}

.summary-item span {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-bottom: 6px;
}

.summary-item strong {
    display: block;
    color: #e2e8f0;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.error-card {
    padding: 15px 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(248,113,113,.3);
    color: #fca5a5;
    font-size: 13px;
}

@media(max-width:768px) {
    .model-selection {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .prediction-card,
    .summary-card {
        padding: 22px 17px;
    }

    .form-grid,
    .summary-grid,
    .result-metrics {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .btn-back,
    .btn-predict {
        width: 100%;
    }

    .result-card {
        padding: 22px 17px;
    }

    .result-card h2 {
        font-size: 22px;
    }
}
</style>

<main class="prediction-page">

    <div class="prediction-heading">

        <span class="eyebrow">
            <i class="bi bi-cpu me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Aktivitas Pembelajaran</h1>

        <p>
            Masukkan data aktivitas siswa selama proses pembelajaran,
            kemudian pilih algoritma Machine Learning untuk
            mendapatkan prediksi hasil belajar.
        </p>

    </div>

    <div class="progress-area">

        <div class="progress-label">
            <span>Step 3 of 3</span>
            <span>100% Completed</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>

    </div>

    <?php if ($error): ?>

        <div class="error-card">
            <i class="bi bi-exclamation-circle-fill me-2"></i>

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </div>

    <?php endif; ?>

    <?php if ($pred !== null && !$error): ?>

        <?php $result = $resultInfo[$pred]; ?>

        <section class="result-card <?= $result['class'] ?>">

            <div class="result-top">

                <div class="result-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div>

                    <span class="result-status">
                        PREDICTION COMPLETED
                    </span>

                    <h2>
                        <?= htmlspecialchars($result['name']) ?>
                        (<?= htmlspecialchars($result['translation']) ?>)
                    </h2>

                    <p style="margin:0;color:#cbd5e1;font-size:12px;">
                        Kode kelas prediksi:
                        <strong>
                            <?= htmlspecialchars($pred) ?>
                        </strong>
                    </p>

                </div>

            </div>

            <p class="result-description">
                <?= htmlspecialchars($result['description']) ?>
            </p>

            <div class="result-metrics">

                <div class="metric-box">

                    <span>
                        <i class="bi bi-bullseye me-1"></i>
                        Confidence
                    </span>

                    <strong>
                        <?= $confidenceDisplay !== null
                            ? htmlspecialchars($confidenceDisplay) . '%'
                            : 'Tidak tersedia' ?>
                    </strong>

                </div>

                <div class="metric-box">

                    <span>
                        <i class="bi bi-cpu me-1"></i>
                        Algoritma yang Digunakan
                    </span>

                    <strong>
                        <?= htmlspecialchars($models[$model]['name']) ?>
                    </strong>

                </div>

            </div>

            <div class="result-actions">

                <a href="history.php" class="btn-history">
                    <i class="bi bi-clock-history"></i>
                    Lihat Riwayat Prediksi
                </a>

                <form method="POST" style="margin:0;">

                    <button
                        type="submit"
                        name="new_prediction"
                        value="1"
                        class="btn-predict">

                        <i class="bi bi-plus-circle"></i>
                        Buat Prediksi Baru

                    </button>

                </form>

            </div>

        </section>

        <section class="summary-card">

            <div class="summary-heading">

                <h3>
                    <i class="bi bi-clipboard-data me-2"></i>
                    Ringkasan Data Prediksi
                </h3>

                <p>
                    Berikut merupakan seluruh data yang digunakan
                    dalam proses prediksi hasil belajar siswa.
                </p>

            </div>

            <?php foreach ($summaryGroups as $groupName => $fields): ?>

                <div class="summary-group">

                    <h4>
                        <i class="bi bi-folder2-open me-2"></i>
                        <?= htmlspecialchars($groupName) ?>
                    </h4>

                    <div class="summary-grid">

                        <?php foreach ($fields as $key => $label): ?>

                            <div class="summary-item">

                                <span>
                                    <?= htmlspecialchars($label) ?>
                                </span>

                                <strong>
                                    <?= htmlspecialchars(
                                        displayFeatureValue(
                                            $previous[$key] ?? '-',
                                            $key
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </section>

    <?php else: ?>

        <form method="POST" class="prediction-card">

            <div class="section-title">

                <div class="section-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div>
                    <h3>Aktivitas Pembelajaran</h3>
                    <p>Data aktivitas siswa selama proses belajar</p>
                </div>

            </div>

            <div class="form-grid">

                <?php foreach ($numericFields as $key => $range): ?>

                    <div class="form-group">

                        <label>
                            <?= htmlspecialchars($labels[$key]) ?>
                        </label>

                        <input
                            type="number"
                            name="<?= htmlspecialchars($key) ?>"
                            min="<?= $range['min'] ?>"
                            max="<?= $range['max'] ?>"
                            value="<?= htmlspecialchars(
                                (string)(
                                    $_POST[$key]
                                    ?? $previous[$key]
                                    ?? $range['min']
                                )
                            ) ?>"
                            required>

                        <small>
                            <?= htmlspecialchars($descriptions[$key]) ?>

                            Rentang nilai:
                            <?= $range['min'] ?>–<?= $range['max'] ?>.
                        </small>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="section-title mt-5">

                <div class="section-icon">
                    <i class="bi bi-cpu"></i>
                </div>

                <div>
                    <h3>Pilih Model Prediksi</h3>
                    <p>Tentukan algoritma yang akan digunakan</p>
                </div>

            </div>

            <div class="model-selection">

                <?php foreach ($models as $key => $info): ?>

                    <div class="model-option">

                        <input
                            type="radio"
                            name="model"
                            id="model_<?= $key ?>"
                            value="<?= $key ?>"
                            <?= (
                                ($_POST['model'] ?? 'DT') === $key
                            ) ? 'checked' : '' ?>>

                        <label for="model_<?= $key ?>">

                            <div class="model-symbol">
                                <i class="bi <?= $info['icon'] ?>"></i>
                            </div>

                            <div class="model-info">

                                <strong>
                                    <?= htmlspecialchars($info['name']) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($info['description']) ?>
                                </small>

                            </div>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="form-actions">

                <a
                    href="predict_manual_2.php"
                    class="btn-back">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

                <button
                    type="submit"
                    class="btn-predict">

                    <i class="bi bi-magic"></i>
                    Prediksi Hasil Belajar

                </button>

            </div>

        </form>

    <?php endif; ?>

</main>

<?php include 'components/footer.php'; ?>
