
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
        if ($value === 'F') return 'Semester F';
        if ($value === 'S') return 'Semester S';
    }

    if ($key === 'gender') {
        if ($value === 'M') return 'Laki-laki';
        if ($value === 'F') return 'Perempuan';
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

function pm3Esc($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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
                . $range['max'] . '.';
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
                    @unlink($tmp);

                } else {

                    $cmd = 'py '
                        . escapeshellarg($script)
                        . ' '
                        . escapeshellarg($model)
                        . ' '
                        . escapeshellarg($tmp)
                        . ' 2>&1';

                    $raw = shell_exec($cmd);
                    @unlink($tmp);

                    if ($raw === null || trim($raw) === '') {
                        $error = 'Python tidak menghasilkan output. Periksa instalasi Python dan konfigurasi shell_exec.';

                    } else {

                        $decoded = null;

                        $outputLines = preg_split(
                            '/\r\n|\r|\n/',
                            trim($raw)
                        );

                        foreach (array_reverse($outputLines) as $line) {

                            $line = trim($line);

                            if ($line === '') continue;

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
                                    . $pred;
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
            $error = 'Gagal menyiapkan penyimpanan: ' . mysqli_error($conn);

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
                $error = 'Gagal menyimpan hasil: ' . mysqli_stmt_error($stmt);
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

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    background: #f3f7f7 !important;
}

.pm {
    --pm-ink: #0f2027;
    --pm-surface: #ffffff;
    --pm-surface-2: #f6f9f9;
    --pm-line: #d5e1e2;
    --pm-chalk: #0f2027;
    --pm-muted: #50676d;
    --pm-amber: #f5b942;
    --pm-mint: #12806a;
    --pm-danger: #b3261e;

    max-width: 1120px;
    margin: 40px auto 80px;
    padding: 0 22px;
    color: var(--pm-chalk);
    font-family: 'Figtree', system-ui, sans-serif;
}

.pm *, .pm *::before, .pm *::after {
    box-sizing: border-box;
}

/* Judul */

.pm-head {
    margin-bottom: 34px;
    max-width: 700px;
}

.pm-head h1 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: clamp(30px, 4.6vw, 46px);
    line-height: 1.08;
    letter-spacing: -.02em;
    margin: 0 0 12px;
    color: var(--pm-chalk);
}

.pm-head p {
    margin: 0;
    font-size: 15px;
    line-height: 1.7;
    color: var(--pm-muted);
}

/* Layout */

.pm-layout {
    display: grid;
    grid-template-columns: 330px minmax(0, 1fr);
    gap: 28px;
    align-items: start;
}

.pm-aside {
    position: sticky;
    top: 24px;
    display: grid;
    gap: 22px;
}

/* Langkah */

.pm-steps {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
}

.pm-steps li {
    position: relative;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    padding-bottom: 20px;
}

.pm-steps li:last-child {
    padding-bottom: 0;
}

.pm-steps li::before {
    content: "";
    position: absolute;
    left: 15px;
    top: 34px;
    bottom: 2px;
    width: 2px;
    background: var(--pm-line);
}

.pm-steps li:last-child::before {
    display: none;
}

.pm-step-dot {
    flex: 0 0 32px;
    height: 32px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: 700;
    font-size: 13px;
    background: var(--pm-surface);
    border: 2px solid var(--pm-line);
    color: var(--pm-muted);
}

.pm-steps .is-complete .pm-step-dot {
    background: var(--pm-mint);
    border-color: var(--pm-mint);
    color: #fff;
}

.pm-steps .is-current .pm-step-dot {
    background: var(--pm-amber);
    border-color: var(--pm-amber);
    color: var(--pm-ink);
}

.pm-step-text strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--pm-muted);
    line-height: 32px;
}

.pm-step-text span {
    display: block;
    font-size: 12px;
    color: var(--pm-muted);
    margin-top: -4px;
    opacity: .8;
}

.pm-steps .is-current .pm-step-text strong {
    color: var(--pm-chalk);
}

/* Kartu ringkasan siswa */

.pm-idcard {
    background: #fff;
    border: 1px solid var(--pm-line);
    color: var(--pm-ink);
    border-radius: 18px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 22px 40px -22px rgba(15, 32, 39, .25);
}

.pm-idcard::before {
    content: "";
    position: absolute;
    inset: 0 0 auto;
    height: 8px;
    background: var(--pm-amber);
}

.pm-idcard-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 6px 0 14px;
}

.pm-idcard-top h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.pm-count {
    font-size: 12px;
    font-weight: 700;
    background: var(--pm-ink);
    color: #fff;
    border-radius: 999px;
    padding: 4px 10px;
}

.pm-idcard dl {
    margin: 0;
    display: grid;
}

.pm-idcard dl > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 0;
    border-top: 1px dashed rgba(15, 32, 39, .28);
    font-size: 13px;
}

.pm-idcard dt {
    color: rgba(15, 32, 39, .62);
    font-weight: 500;
}

.pm-idcard dd {
    margin: 0;
    font-weight: 700;
    text-align: right;
}

.pm-bar {
    margin-top: 14px;
    height: 6px;
    border-radius: 6px;
    background: rgba(15, 32, 39, .14);
    overflow: hidden;
}

.pm-bar span {
    display: block;
    height: 100%;
    width: 100%;
    background: var(--pm-ink);
}

/* Form */

.pm-form {
    background: var(--pm-surface);
    border: 1px solid var(--pm-line);
    border-radius: 20px;
    padding: 8px 30px 30px;
}

.pm-group {
    border: 0;
    margin: 0;
    padding: 26px 0;
    min-width: 0;
}

.pm-group + .pm-group {
    border-top: 1px solid var(--pm-line);
}

.pm-group > legend {
    float: left;
    width: 100%;
    padding: 0;
    margin-bottom: 4px;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: var(--pm-chalk);
}

.pm-group-desc {
    clear: both;
    margin: 0 0 20px;
    font-size: 13.5px;
    color: var(--pm-muted);
    line-height: 1.6;
}

.pm-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.pm-field {
    min-width: 0;
}

.pm-field label {
    display: block;
    margin-bottom: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--pm-chalk);
}

.pm-field input {
    width: 100%;
    height: 48px;
    padding: 0 14px;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 12px;
    color: var(--pm-chalk);
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s;
}

.pm-field input:hover {
    border-color: #8fb0b5;
}

.pm-field input:focus-visible {
    outline: 3px solid var(--pm-mint);
    outline-offset: 2px;
    border-color: var(--pm-mint);
}

.pm-hint {
    margin: 7px 0 0;
    font-size: 12px;
    line-height: 1.5;
    color: var(--pm-muted);
}

/* Pilihan model */

.pm-model-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.pm-model {
    position: relative;
    display: block;
    cursor: pointer;
}

.pm-model input {
    position: absolute;
    opacity: 0;
    inset: 0;
}

.pm-model-body {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 90px;
    padding: 15px;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 14px;
    transition: border-color .2s, background .2s;
}

.pm-model:hover .pm-model-body {
    border-color: #8fb0b5;
}

.pm-model input:checked + .pm-model-body {
    border-color: var(--pm-amber);
    background: rgba(245, 185, 66, .14);
}

.pm-model input:focus-visible + .pm-model-body {
    outline: 3px solid var(--pm-mint);
    outline-offset: 2px;
}

.pm-model-icon {
    flex: 0 0 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #fdf0d0;
    color: #855600;
    font-size: 19px;
}

.pm-model-text strong {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--pm-chalk);
    line-height: 1.4;
}

.pm-model-text small {
    display: block;
    margin-top: 5px;
    font-size: 11px;
    color: var(--pm-muted);
    line-height: 1.4;
}

/* Error */

.pm-error {
    margin: 22px 0 0;
    padding: 14px 16px;
    border-radius: 12px;
    background: #fdecea;
    border: 1px solid #f2b8b5;
    color: var(--pm-danger);
    font-size: 14px;
    font-weight: 500;
}

/* Tombol */

.pm-submit {
    margin-top: 6px;
    padding-top: 26px;
    border-top: 1px solid var(--pm-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.pm-submit p {
    margin: 0;
    font-size: 13px;
    color: var(--pm-muted);
    max-width: 340px;
    line-height: 1.5;
}

.pm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 26px;
    border: 0;
    border-radius: 12px;
    background: var(--pm-amber);
    color: var(--pm-ink);
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: background .2s, transform .15s;
}

.pm-btn:hover {
    background: #ffc965;
}

.pm-btn:active {
    transform: translateY(1px);
}

.pm-btn:focus-visible {
    outline: 3px solid var(--pm-mint);
    outline-offset: 3px;
}

/* Hasil prediksi */

.pm-result {
    background: #fff;
    border: 1px solid var(--pm-line);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: 0 22px 40px -22px rgba(15, 32, 39, .2);
}

.pm-result.high {
    border-top: 7px solid #12806a;
}

.pm-result.middle {
    border-top: 7px solid #d69b22;
}

.pm-result.low {
    border-top: 7px solid #b3261e;
}

.pm-result-top {
    display: flex;
    align-items: center;
    gap: 16px;
}

.pm-result-icon {
    flex: 0 0 54px;
    height: 54px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: #e3f4ed;
    color: #12806a;
    font-size: 24px;
}

.pm-result.middle .pm-result-icon {
    background: #fff4d9;
    color: #a16b00;
}

.pm-result.low .pm-result-icon {
    background: #fdecea;
    color: #b3261e;
}

.pm-result-status {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    color: var(--pm-muted);
}

.pm-result h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 28px;
    font-weight: 800;
    margin: 7px 0;
    color: var(--pm-ink);
}

.pm-result-description {
    color: var(--pm-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 20px 0;
}

.pm-metrics {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.pm-metric {
    padding: 17px;
    background: var(--pm-surface-2);
    border: 1px solid var(--pm-line);
    border-radius: 13px;
}

.pm-metric span {
    display: block;
    color: var(--pm-muted);
    font-size: 12px;
    margin-bottom: 7px;
}

.pm-metric strong {
    color: var(--pm-ink);
    font-size: 17px;
}

.pm-result-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
}

.pm-btn-secondary {
    background: var(--pm-surface-2);
    border: 1px solid var(--pm-line);
}

.pm-btn-secondary:hover {
    background: #eaf1f1;
}

/* Ringkasan data */

.pm-summary {
    background: #fff;
    border: 1px solid var(--pm-line);
    border-radius: 20px;
    padding: 26px;
}

.pm-summary h3 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 21px;
    font-weight: 800;
    margin: 0 0 7px;
    color: var(--pm-ink);
}

.pm-summary-intro {
    color: var(--pm-muted);
    font-size: 13px;
    line-height: 1.6;
    margin: 0 0 24px;
}

.pm-summary-group {
    margin-bottom: 24px;
}

.pm-summary-group:last-child {
    margin-bottom: 0;
}

.pm-summary-group h4 {
    color: var(--pm-mint);
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 12px;
}

.pm-summary-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.pm-summary-item {
    padding: 13px 15px;
    background: var(--pm-surface-2);
    border: 1px solid var(--pm-line);
    border-radius: 10px;
    min-width: 0;
}

.pm-summary-item span {
    display: block;
    color: var(--pm-muted);
    font-size: 11px;
    margin-bottom: 6px;
}

.pm-summary-item strong {
    display: block;
    color: var(--pm-ink);
    font-size: 13px;
    overflow-wrap: anywhere;
}

/* Responsif */

@media (max-width: 960px) {
    .pm-layout {
        grid-template-columns: 1fr;
    }

    .pm-aside {
        position: static;
    }

    .pm-idcard {
        display: none;
    }

    .pm-steps {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .pm-steps li {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding-bottom: 0;
    }

    .pm-steps li::before {
        display: none;
    }

    .pm-step-text strong {
        line-height: 1.3;
        font-size: 13px;
    }

    .pm-step-text span {
        display: none;
    }
}

@media (max-width: 720px) {
    .pm-form {
        padding: 4px 18px 24px;
    }

    .pm-model-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .pm {
        margin-top: 26px;
        padding: 0 16px;
    }

    .pm-grid,
    .pm-summary-grid,
    .pm-metrics {
        grid-template-columns: 1fr;
    }

    .pm-btn {
        width: 100%;
    }

    .pm-submit p {
        max-width: none;
    }

    .pm-result,
    .pm-summary {
        padding: 21px 17px;
    }

    .pm-result h2 {
        font-size: 23px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .pm * {
        transition: none !important;
    }
}
</style>

<main class="pm">

    <header class="pm-head">
        <h1>Aktivitas pembelajaran</h1>
        <p>
            Masukkan data aktivitas siswa selama proses pembelajaran.
            Setelah itu, pilih algoritma Machine Learning untuk
            mendapatkan prediksi hasil belajar.
        </p>
    </header>

    <div class="pm-layout">

        <aside class="pm-aside" aria-label="Ringkasan dan langkah">

            <ol class="pm-steps">
                <li class="is-complete">
                    <span class="pm-step-dot">1</span>
                    <span class="pm-step-text">
                        <strong>Informasi siswa</strong>
                        <span>Identitas dan posisi kelas</span>
                    </span>
                </li>

                <li class="is-complete">
                    <span class="pm-step-dot">2</span>
                    <span class="pm-step-text">
                        <strong>Informasi akademik</strong>
                        <span>Mata pelajaran dan kehadiran</span>
                    </span>
                </li>

                <li class="is-current" aria-current="step">
                    <span class="pm-step-dot">3</span>
                    <span class="pm-step-text">
                        <strong>Aktivitas belajar</strong>
                        <span>Keterlibatan dalam pembelajaran</span>
                    </span>
                </li>
            </ol>

            <div class="pm-idcard">
                <div class="pm-idcard-top">
                    <h2>Kartu siswa</h2>
                    <span class="pm-count">12 dari 12</span>
                </div>

                <dl>
                    <?php
                    $previewFields = [
                        'gender' => 'Jenis Kelamin',
                        'NationalITy' => 'Kewarganegaraan',
                        'PlaceofBirth' => 'Tempat Lahir',
                        'StageID' => 'Jenjang Pendidikan',
                        'GradeID' => 'Tingkat Kelas',
                        'SectionID' => 'Kelompok Kelas',
                        'Topic' => 'Mata Pelajaran',
                        'Semester' => 'Semester',
                        'Relation' => 'Hubungan Orang Tua',
                        'ParentAnsweringSurvey' => 'Survei Orang Tua',
                        'ParentschoolSatisfaction' => 'Kepuasan Orang Tua',
                        'StudentAbsenceDays' => 'Ketidakhadiran'
                    ];

                    foreach ($previewFields as $key => $label):
                    ?>
                        <div>
                            <dt><?= pm3Esc($label) ?></dt>
                            <dd><?= pm3Esc(
                                displayFeatureValue($previous[$key] ?? '-', $key)
                            ) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <div class="pm-bar"><span></span></div>
            </div>

        </aside>

        <?php if ($pred !== null && !$error): ?>

            <?php $result = $resultInfo[$pred]; ?>

            <section class="pm-result <?= pm3Esc($result['class']) ?>">

                <div class="pm-result-top">

                    <div class="pm-result-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <div>
                        <span class="pm-result-status">
                            PREDICTION COMPLETED
                        </span>

                        <h2>
                            <?= pm3Esc($result['name']) ?>
                            (<?= pm3Esc($result['translation']) ?>)
                        </h2>

                        <p style="margin:0;color:#50676d;font-size:13px;">
                            Kode kelas prediksi:
                            <strong><?= pm3Esc($pred) ?></strong>
                        </p>
                    </div>

                </div>

                <p class="pm-result-description">
                    <?= pm3Esc($result['description']) ?>
                </p>

                <div class="pm-metrics">

                    <div class="pm-metric">
                        <span>
                            <i class="bi bi-bullseye me-1"></i>
                            Confidence
                        </span>

                        <strong>
                            <?= $confidenceDisplay !== null
                                ? pm3Esc($confidenceDisplay) . '%'
                                : 'Tidak tersedia' ?>
                        </strong>
                    </div>

                    <div class="pm-metric">
                        <span>
                            <i class="bi bi-cpu me-1"></i>
                            Algoritma yang Digunakan
                        </span>

                        <strong>
                            <?= pm3Esc($models[$model]['name']) ?>
                        </strong>
                    </div>

                </div>

                <div class="pm-result-actions">

                    <a href="history.php" class="pm-btn pm-btn-secondary">
                        <i class="bi bi-clock-history"></i>
                        Lihat Riwayat Prediksi
                    </a>

                    <form method="POST" style="margin:0;">
                        <button
                            type="submit"
                            name="new_prediction"
                            value="1"
                            class="pm-btn">
                            <i class="bi bi-plus-circle"></i>
                            Buat Prediksi Baru
                        </button>
                    </form>

                </div>

            </section>

        <?php else: ?>

            <form method="POST" class="pm-form">

                <?php if ($error): ?>
                    <div class="pm-error" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <?= pm3Esc($error) ?>
                    </div>
                <?php endif; ?>

                <fieldset class="pm-group">

                    <legend>Aktivitas pembelajaran</legend>

                    <p class="pm-group-desc">
                        Masukkan jumlah aktivitas siswa selama mengikuti
                        kegiatan pembelajaran di sekolah.
                    </p>

                    <div class="pm-grid">

                        <?php foreach ($numericFields as $key => $range): ?>

                            <div class="pm-field">

                                <label for="<?= pm3Esc($key) ?>">
                                    <?= pm3Esc($labels[$key]) ?>
                                </label>

                                <input
                                    type="number"
                                    id="<?= pm3Esc($key) ?>"
                                    name="<?= pm3Esc($key) ?>"
                                    min="<?= $range['min'] ?>"
                                    max="<?= $range['max'] ?>"
                                    value="<?= pm3Esc(
                                        $_POST[$key]
                                        ?? $previous[$key]
                                        ?? $range['min']
                                    ) ?>"
                                    required>

                                <p class="pm-hint">
                                    <?= pm3Esc($descriptions[$key]) ?>
                                    Rentang nilai:
                                    <?= $range['min'] ?>–<?= $range['max'] ?>.
                                </p>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </fieldset>

                <fieldset class="pm-group">

                    <legend>Pilih model prediksi</legend>

                    <p class="pm-group-desc">
                        Pilih algoritma Machine Learning yang akan digunakan
                        untuk memprediksi hasil belajar siswa.
                    </p>

                    <div class="pm-model-grid">

                        <?php foreach ($models as $key => $info): ?>

                            <label class="pm-model">

                                <input
                                    type="radio"
                                    name="model"
                                    value="<?= pm3Esc($key) ?>"
                                    <?= (
                                        ($_POST['model'] ?? 'DT') === $key
                                    ) ? 'checked' : '' ?>>

                                <span class="pm-model-body">

                                    <span class="pm-model-icon">
                                        <i class="bi <?= pm3Esc($info['icon']) ?>"></i>
                                    </span>

                                    <span class="pm-model-text">
                                        <strong>
                                            <?= pm3Esc($info['name']) ?>
                                        </strong>

                                        <small>
                                            <?= pm3Esc($info['description']) ?>
                                        </small>
                                    </span>

                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </fieldset>

                <div class="pm-submit">

                    <a href="predict_manual_2.php" class="pm-btn pm-btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="pm-btn">
                        <i class="bi bi-magic"></i>
                        Prediksi Hasil Belajar
                    </button>

                </div>

            </form>

        <?php endif; ?>

        <?php if ($pred !== null && !$error): ?>

            <section class="pm-summary" style="grid-column: 1 / -1;">

                <h3>
                    <i class="bi bi-clipboard-data me-2"></i>
                    Ringkasan Data Prediksi
                </h3>

                <p class="pm-summary-intro">
                    Berikut seluruh data yang digunakan dalam proses
                    prediksi hasil belajar siswa.
                </p>

                <?php foreach ($summaryGroups as $groupName => $fields): ?>

                    <div class="pm-summary-group">

                        <h4>
                            <i class="bi bi-folder2-open me-2"></i>
                            <?= pm3Esc($groupName) ?>
                        </h4>

                        <div class="pm-summary-grid">

                            <?php foreach ($fields as $key => $label): ?>

                                <div class="pm-summary-item">

                                    <span><?= pm3Esc($label) ?></span>

                                    <strong>
                                        <?= pm3Esc(
                                            displayFeatureValue(
                                                $previous[$key] ?? '-',
                                                $key
                                            )
                                        ) ?>
                                    </strong>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

    </div>

</main>

<?php include 'components/footer.php'; ?>
