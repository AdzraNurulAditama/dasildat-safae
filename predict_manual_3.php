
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

// Judul bahasa Indonesia untuk tampilan
$labelsId = [
    'raisedhands' => 'Angkat tangan',
    'VisITedResources' => 'Membuka materi',
    'AnnouncementsView' => 'Melihat pengumuman',
    'Discussion' => 'Ikut diskusi'
];

$descriptions = [
    'raisedhands' => 'Berapa kali siswa mengangkat tangan selama pembelajaran.',
    'VisITedResources' => 'Berapa kali siswa mengakses materi pembelajaran.',
    'AnnouncementsView' => 'Berapa kali siswa melihat pengumuman.',
    'Discussion' => 'Berapa kali siswa terlibat dalam diskusi.'
];

/* =========================================
   4. DATA MODEL
========================================= */

$models = [
    'DT' => [
        'name' => 'Decision Tree',
        'description' => 'Pohon keputusan',
        'short' => 'DT'
    ],
    'KNN' => [
        'name' => 'K-Nearest Neighbors',
        'description' => 'Klasifikasi berdasarkan tetangga',
        'short' => 'KNN'
    ],
    'SVM' => [
        'name' => 'Support Vector Machine',
        'description' => 'Klasifikasi berbasis hyperplane',
        'short' => 'SVM'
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

function pmEsc($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function displayFeatureValue($value, $key = '') {

    $value = (string) $value;

    $countries = [
        'KW' => 'Kuwait', 'KuwaIT' => 'Kuwait', 'lebanon' => 'Lebanon',
        'Egypt' => 'Mesir', 'SaudiArabia' => 'Arab Saudi',
        'USA' => 'Amerika Serikat', 'Jordan' => 'Yordania',
        'venzuela' => 'Venezuela', 'Iran' => 'Iran', 'Tunis' => 'Tunisia',
        'Morocco' => 'Maroko', 'Syria' => 'Suriah', 'Palestine' => 'Palestina',
        'Iraq' => 'Irak', 'Lybia' => 'Libya'
    ];

    $topics = [
        'Arabic' => 'Bahasa Arab', 'Biology' => 'Biologi', 'Chemistry' => 'Kimia',
        'English' => 'Bahasa Inggris', 'French' => 'Bahasa Prancis',
        'Geology' => 'Geologi', 'History' => 'Sejarah',
        'IT' => 'Teknologi Informasi', 'Math' => 'Matematika',
        'Quran' => "Al-Qur'an", 'Science' => 'IPA', 'Spanish' => 'Bahasa Spanyol'
    ];

    switch ($key) {
        case 'gender':
            if ($value === 'M') return 'Laki-laki (M)';
            if ($value === 'F') return 'Perempuan (F)';
            break;

        case 'Semester':
            if ($value === 'F') return 'Semester ganjil (F)';
            if ($value === 'S') return 'Semester genap (S)';
            break;

        case 'NationalITy':
        case 'PlaceofBirth':
            return $countries[$value] ?? $value;

        case 'Topic':
            return $topics[$value] ?? $value;

        case 'GradeID':
            if (preg_match('/^G-(\d+)$/', $value, $m)) {
                return 'Kelas ' . (int) $m[1] . ' (' . $value . ')';
            }
            break;

        case 'SectionID':
            return 'Kelompok ' . $value;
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

    // Pastikan seluruh fitur tersedia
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

    // Jalankan Python
    if (!$error) {

        $tmp = tempnam(sys_get_temp_dir(), 'edu_');

        if ($tmp === false) {

            $error = 'Gagal membuat file sementara.';

        } else {

            $jsonData = json_encode(
                $data,
                JSON_UNESCAPED_UNICODE
            );

            if (
                $jsonData === false ||
                file_put_contents($tmp, $jsonData) === false
            ) {

                $error = 'Gagal menyiapkan data untuk prediksi.';
                @unlink($tmp);

            } else {

                $script = __DIR__ . '/predict_manual.py';

                $cmd = 'py '
                    . escapeshellarg($script)
                    . ' '
                    . escapeshellarg($model)
                    . ' '
                    . escapeshellarg($tmp)
                    . ' 2>&1';

                $raw = shell_exec($cmd);

                @unlink($tmp);

                $decoded = json_decode(trim((string) $raw), true);

                if (!is_array($decoded)) {

                    $error = 'Hasil Python tidak dapat dibaca. Periksa konfigurasi Python.';

                } elseif (isset($decoded['error'])) {

                    $error = 'Prediksi gagal: ' . $decoded['error'];

                } elseif (!isset($decoded['prediction'])) {

                    $error = 'Python tidak mengembalikan hasil prediksi.';

                } else {

                    $pred = strtoupper(
                        trim((string) $decoded['prediction'])
                    );

                    if (!array_key_exists($pred, $resultInfo)) {
                        $error = 'Kategori hasil prediksi tidak dikenali.';
                        $pred = null;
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

            $confidence = (float) ($decoded['confidence'] ?? 0);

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
$confidenceValue = null;

if (
    $pred !== null &&
    isset($decoded['confidence']) &&
    is_numeric($decoded['confidence'])
) {

    $confidenceValue = (float) $decoded['confidence'];

    // Jika confidence berbentuk 0-1, ubah ke 0-100
    if ($confidenceValue >= 0 && $confidenceValue <= 1) {
        $confidenceValue *= 100;
    }

    $confidenceDisplay = number_format($confidenceValue, 2);
}

$isResult = ($pred !== null && !$error);

// Nilai awal form aktivitas
function metricValue($key, $range, $previous) {
    return $_POST[$key] ?? $previous[$key] ?? $range['min'];
}

include 'components/header.php';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.pm {
    --pm-ink: #0f2027;
    --pm-surface: #14292f;
    --pm-surface-2: #1b343b;
    --pm-line: #2b4850;
    --pm-chalk: #eef1ea;
    --pm-muted: #9db6ba;
    --pm-amber: #f5b942;
    --pm-mint: #6fd3b5;
    --pm-danger: #ff9b8a;

    max-width: 1120px;
    margin: 40px auto 80px;
    padding: 0 22px;
    color: var(--pm-chalk);
    font-family: 'Figtree', system-ui, sans-serif;
}

.pm *, .pm *::before, .pm *::after { box-sizing: border-box; }

/* ---------- Judul ---------- */

.pm-head { margin-bottom: 34px; max-width: 640px; }

.pm-head h1 {
    font-family: 'Bricolage Grotesque', 'Figtree', sans-serif;
    font-weight: 800;
    font-size: clamp(30px, 4.6vw, 46px);
    line-height: 1.08;
    letter-spacing: -.02em;
    margin: 0 0 12px;
    color: var(--pm-chalk);
}

.pm-head p { margin: 0; font-size: 15px; line-height: 1.7; color: var(--pm-muted); }

/* ---------- Layout ---------- */

.pm-layout {
    display: grid;
    grid-template-columns: 330px minmax(0, 1fr);
    gap: 28px;
    align-items: start;
}

.pm-aside { position: sticky; top: 24px; display: grid; gap: 22px; }

/* ---------- Langkah ---------- */

.pm-steps { list-style: none; margin: 0; padding: 0; display: grid; }

.pm-steps li {
    position: relative;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    padding-bottom: 20px;
}

.pm-steps li:last-child { padding-bottom: 0; }

.pm-steps li::before {
    content: "";
    position: absolute;
    left: 15px;
    top: 34px;
    bottom: 2px;
    width: 2px;
    background: var(--pm-line);
}

.pm-steps li.is-done::before { background: var(--pm-mint); }
.pm-steps li:last-child::before { display: none; }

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

.pm-steps .is-done .pm-step-dot { background: var(--pm-mint); border-color: var(--pm-mint); color: var(--pm-ink); }
.pm-steps .is-current .pm-step-dot { background: var(--pm-amber); border-color: var(--pm-amber); color: var(--pm-ink); }

.pm-step-text strong { display: block; font-size: 14px; font-weight: 600; color: var(--pm-muted); line-height: 32px; }
.pm-step-text span { display: block; font-size: 12px; color: var(--pm-muted); margin-top: -4px; opacity: .8; }

.pm-steps .is-current .pm-step-text strong,
.pm-steps .is-done .pm-step-text strong { color: var(--pm-chalk); }

.pm-steps a { color: inherit; text-decoration: none; display: contents; }

/* ---------- Kartu siswa ---------- */

.pm-idcard {
    background: var(--pm-chalk);
    color: var(--pm-ink);
    border-radius: 18px;
    padding: 20px 20px 18px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 22px 40px -22px rgba(0, 0, 0, .65);
}

.pm-idcard::before {
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 8px;
    background: var(--pm-amber);
}

.pm-idcard-top { display: flex; justify-content: space-between; align-items: center; margin: 6px 0 10px; }

.pm-idcard-top h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 17px; font-weight: 800; margin: 0; }

.pm-idcard h3 { margin: 12px 0 0; font-size: 12px; font-weight: 700; color: rgba(15, 32, 39, .6); }

.pm-idcard dl { margin: 4px 0 0; display: grid; }

.pm-idcard dl > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 0;
    border-top: 1px dashed rgba(15, 32, 39, .28);
    font-size: 13px;
}

.pm-idcard dt { color: rgba(15, 32, 39, .62); font-weight: 500; }
.pm-idcard dd { margin: 0; font-weight: 700; text-align: right; }

/* ---------- Catatan samping (mode hasil) ---------- */

.pm-saved {
    padding: 16px 18px;
    border: 1px solid var(--pm-line);
    border-radius: 14px;
    background: var(--pm-surface);
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--pm-muted);
}

.pm-saved strong { display: block; color: var(--pm-chalk); font-size: 14px; margin-bottom: 4px; }

/* ---------- Formulir ---------- */

.pm-form,
.pm-panel {
    background: var(--pm-surface);
    border: 1px solid var(--pm-line);
    border-radius: 20px;
    padding: 8px 30px 30px;
}

.pm-group { border: 0; margin: 0; padding: 26px 0; min-width: 0; }
.pm-group + .pm-group { border-top: 1px solid var(--pm-line); }

.pm-group > legend {
    float: left;
    width: 100%;
    padding: 0;
    margin-bottom: 4px;
    font-family: 'Bricolage Grotesque', 'Figtree', sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: var(--pm-chalk);
}

.pm-group-desc { clear: both; margin: 0 0 20px; font-size: 13.5px; color: var(--pm-muted); line-height: 1.6; }

/* Isian angka dengan penggeser */

.pm-metrics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 26px 28px; }

.pm-metric-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 10px; }

.pm-label { display: block; font-size: 14px; font-weight: 600; color: var(--pm-chalk); }

.pm-en { display: block; margin-top: 1px; font-size: 12px; font-weight: 400; color: var(--pm-muted); }

.pm-num {
    width: 84px;
    height: 44px;
    text-align: center;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 12px;
    color: var(--pm-chalk);
    font-family: inherit;
    font-size: 16px;
    font-weight: 700;
    transition: border-color .2s;
}

.pm-num:hover { border-color: #44707a; }

.pm-num:focus-visible,
.pm-range:focus-visible {
    outline: 3px solid var(--pm-mint);
    outline-offset: 2px;
    border-color: var(--pm-mint);
}

.pm-range { width: 100%; accent-color: var(--pm-amber); cursor: pointer; }

.pm-hint { margin: 6px 0 0; font-size: 12.5px; line-height: 1.5; color: var(--pm-muted); }

/* Pilihan model */

.pm-choice { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }

.pm-tile { position: relative; display: block; cursor: pointer; }

.pm-tile input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }

.pm-tile-body {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    height: 100%;
    padding: 16px;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 14px;
    transition: border-color .2s, background .2s;
}

.pm-tile:hover .pm-tile-body { border-color: #44707a; }

.pm-tile-mark {
    min-width: 52px;
    height: 40px;
    padding: 0 10px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 16px;
    background: var(--pm-ink);
    color: var(--pm-amber);
    transition: background .2s, color .2s;
}

.pm-tile-text strong { display: block; font-size: 14.5px; font-weight: 700; }
.pm-tile-text small { display: block; margin-top: 3px; font-size: 12.5px; color: var(--pm-muted); line-height: 1.45; }

.pm-tile input:checked + .pm-tile-body { border-color: var(--pm-amber); background: rgba(245, 185, 66, .1); }
.pm-tile input:checked + .pm-tile-body .pm-tile-mark { background: var(--pm-amber); color: var(--pm-ink); }

.pm-tile input:focus-visible + .pm-tile-body { outline: 3px solid var(--pm-mint); outline-offset: 2px; }

/* Error */

.pm-error {
    margin: 0 0 22px;
    padding: 14px 16px;
    border-radius: 12px;
    background: rgba(255, 155, 138, .12);
    border: 1px solid rgba(255, 155, 138, .45);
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

.pm-btn,
.pm-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 26px;
    border-radius: 12px;
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: background .2s, border-color .2s, transform .15s;
}

.pm-btn { border: 0; background: var(--pm-amber); color: var(--pm-ink); }
.pm-btn:hover { background: #ffc965; color: var(--pm-ink); }
.pm-btn:active { transform: translateY(1px); }

.pm-btn-ghost { background: transparent; color: var(--pm-chalk); border: 2px solid var(--pm-line); }
.pm-btn-ghost:hover { border-color: #44707a; color: var(--pm-chalk); }

.pm-btn:focus-visible,
.pm-btn-ghost:focus-visible { outline: 3px solid var(--pm-mint); outline-offset: 3px; }

/* ---------- Hasil ---------- */

.pm-result {
    --tone: var(--pm-mint);
    display: grid;
    grid-template-columns: 150px minmax(0, 1fr);
    gap: 28px;
    padding: 30px;
    background: var(--pm-surface);
    border: 2px solid var(--tone);
    border-radius: 22px;
}

.pm-result.middle { --tone: var(--pm-amber); }
.pm-result.low { --tone: var(--pm-danger); }

.pm-stamp {
    width: 150px;
    height: 150px;
    border-radius: 24px;
    background: var(--tone);
    color: var(--pm-ink);
    display: grid;
    place-items: center;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 92px;
    line-height: 1;
}

.pm-result-kicker { margin: 0 0 4px; font-size: 13px; color: var(--pm-muted); }

.pm-result h2 {
    margin: 0;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: clamp(32px, 5vw, 46px);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.05;
    color: var(--tone);
}

.pm-result h2 small { font-size: .5em; font-weight: 600; color: var(--pm-muted); letter-spacing: 0; margin-left: 6px; }

.pm-result-desc { margin: 12px 0 0; font-size: 14.5px; line-height: 1.7; color: var(--pm-chalk); max-width: 62ch; }

.pm-meter { margin-top: 22px; }

.pm-meter-top { display: flex; justify-content: space-between; align-items: baseline; font-size: 13px; color: var(--pm-muted); margin-bottom: 8px; }
.pm-meter-top strong { font-size: 20px; color: var(--pm-chalk); font-family: 'Bricolage Grotesque', sans-serif; }

.pm-meter-track { height: 10px; border-radius: 10px; background: var(--pm-ink); overflow: hidden; }
.pm-meter-track span { display: block; height: 100%; background: var(--tone); border-radius: 10px; }

.pm-algo { margin: 18px 0 0; font-size: 13.5px; color: var(--pm-muted); }
.pm-algo strong { color: var(--pm-chalk); font-weight: 600; }

.pm-result-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }
.pm-result-actions form { margin: 0; }

/* Ringkasan data */

.pm-panel { margin-top: 24px; padding-top: 28px; }

.pm-panel > h2 {
    margin: 0 0 4px;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 22px;
    font-weight: 600;
    color: var(--pm-chalk);
}

.pm-panel > p { margin: 0 0 8px; font-size: 13.5px; color: var(--pm-muted); }

.pm-sum { padding: 20px 0 6px; }
.pm-sum + .pm-sum { border-top: 1px solid var(--pm-line); }

.pm-sum h3 { margin: 0 0 8px; font-size: 15px; font-weight: 700; color: var(--pm-amber); }

.pm-sum dl { margin: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 32px; }

.pm-sum dl > div {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    padding: 10px 0;
    border-bottom: 1px dashed var(--pm-line);
    font-size: 14px;
}

.pm-sum dt { color: var(--pm-muted); }
.pm-sum dd { margin: 0; font-weight: 600; text-align: right; overflow-wrap: anywhere; }

/* ---------- Responsif ---------- */

@media (max-width: 960px) {
    .pm-layout { grid-template-columns: 1fr; }
    .pm-aside { position: static; }
    .pm-idcard, .pm-saved { display: none; }

    .pm-steps { grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .pm-steps li { flex-direction: column; align-items: flex-start; gap: 8px; padding-bottom: 0; }
    .pm-steps li::before { display: none; }
    .pm-step-text strong { line-height: 1.3; font-size: 13px; }
    .pm-step-text span { display: none; }
}

@media (max-width: 720px) {
    .pm-form, .pm-panel { padding: 4px 18px 24px; }
    .pm-panel { padding-top: 22px; }
    .pm-metrics, .pm-choice, .pm-sum dl { grid-template-columns: 1fr; }
    .pm-result { grid-template-columns: 1fr; padding: 22px 18px; gap: 20px; }
    .pm-stamp { width: 96px; height: 96px; font-size: 58px; border-radius: 18px; }
}

@media (max-width: 520px) {
    .pm { margin-top: 26px; padding: 0 16px; }
    .pm-submit { flex-direction: column-reverse; align-items: stretch; }
    .pm-btn, .pm-btn-ghost { width: 100%; }
    .pm-result-actions, .pm-result-actions form { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
    .pm * { transition: none !important; }
}
</style>

<main class="pm">

    <header class="pm-head">
        <?php if ($isResult): ?>
            <h1>Hasil prediksi</h1>
            <p>Kategori hasil belajar siswa berdasarkan data yang sudah kamu isi dan algoritma yang dipilih.</p>
        <?php else: ?>
            <h1>Aktivitas belajar siswa</h1>
            <p>Isi seberapa aktif siswa di kelas, lalu pilih algoritma untuk menjalankan prediksi hasil belajar.</p>
        <?php endif; ?>
    </header>

    <div class="pm-layout">

        <aside class="pm-aside" aria-label="Langkah dan ringkasan">

            <ol class="pm-steps">
                <li class="is-done">
                    <span class="pm-step-dot" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2.5 7.5l3 3 6-7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="pm-step-text">
                        <a href="predict_manual.php"><strong>Informasi siswa</strong></a>
                        <span>Selesai</span>
                    </span>
                </li>
                <li class="is-done">
                    <span class="pm-step-dot" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2.5 7.5l3 3 6-7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="pm-step-text">
                        <a href="predict_manual_2.php"><strong>Informasi akademik</strong></a>
                        <span>Selesai</span>
                    </span>
                </li>
                <?php if ($isResult): ?>
                    <li class="is-done">
                        <span class="pm-step-dot" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2.5 7.5l3 3 6-7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="pm-step-text">
                            <strong>Aktivitas belajar</strong>
                            <span>Prediksi selesai</span>
                        </span>
                    </li>
                <?php else: ?>
                    <li class="is-current" aria-current="step">
                        <span class="pm-step-dot">3</span>
                        <span class="pm-step-text">
                            <strong>Aktivitas belajar</strong>
                            <span>Keterlibatan di kelas</span>
                        </span>
                    </li>
                <?php endif; ?>
            </ol>

            <?php if ($isResult): ?>

                <div class="pm-saved">
                    <strong>Tersimpan di riwayat</strong>
                    Hasil ini sudah dicatat dan bisa dibuka lagi kapan saja dari halaman riwayat prediksi.
                </div>

            <?php else: ?>

                <div class="pm-idcard" aria-live="polite">
                    <div class="pm-idcard-top">
                        <h2>Kartu siswa</h2>
                    </div>

                    <h3>Dari langkah sebelumnya</h3>
                    <dl>
                        <?php
                        $recap = [
                            'gender' => 'Jenis kelamin',
                            'GradeID' => 'Tingkat kelas',
                            'Topic' => 'Mata pelajaran',
                            'Semester' => 'Semester'
                        ];
                        foreach ($recap as $key => $label):
                        ?>
                            <div>
                                <dt><?= pmEsc($label) ?></dt>
                                <dd><?= pmEsc(displayFeatureValue($previous[$key] ?? '-', $key)) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <h3>Langkah 3</h3>
                    <dl>
                        <?php foreach ($numericFields as $key => $range): ?>
                            <div>
                                <dt><?= pmEsc($labelsId[$key]) ?></dt>
                                <dd data-preview="<?= pmEsc($key) ?>">
                                    <?= pmEsc(metricValue($key, $range, $previous)) ?>
                                </dd>
                            </div>
                        <?php endforeach; ?>
                        <div>
                            <dt>Algoritma</dt>
                            <dd data-preview="model"><?= pmEsc($models[$_POST['model'] ?? 'DT']['name'] ?? $models['DT']['name']) ?></dd>
                        </div>
                    </dl>
                </div>

            <?php endif; ?>

        </aside>

        <div>

            <?php if ($isResult): ?>

                <?php $result = $resultInfo[$pred]; ?>

                <!-- HASIL PREDIKSI -->
                <section class="pm-result <?= pmEsc($result['class']) ?>" aria-labelledby="resultTitle">

                    <div class="pm-stamp" aria-hidden="true"><?= pmEsc($pred) ?></div>

                    <div>
                        <p class="pm-result-kicker">Hasil belajar siswa diprediksi</p>

                        <h2 id="resultTitle">
                            <?= pmEsc($result['translation']) ?>
                            <small><?= pmEsc($result['name']) ?> (kode <?= pmEsc($pred) ?>)</small>
                        </h2>

                        <p class="pm-result-desc"><?= pmEsc($result['description']) ?></p>

                        <div class="pm-meter">
                            <div class="pm-meter-top">
                                <span>Tingkat keyakinan model</span>
                                <strong>
                                    <?= $confidenceDisplay !== null
                                        ? pmEsc($confidenceDisplay) . '%'
                                        : 'Tidak tersedia' ?>
                                </strong>
                            </div>
                            <?php if ($confidenceValue !== null): ?>
                                <div class="pm-meter-track" role="img" aria-label="Keyakinan <?= pmEsc($confidenceDisplay) ?> persen">
                                    <span style="width: <?= pmEsc(max(0, min(100, $confidenceValue))) ?>%"></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <p class="pm-algo">
                            Algoritma: <strong><?= pmEsc($models[$model]['name']) ?></strong>
                        </p>

                        <div class="pm-result-actions">
                            <a href="history.php" class="pm-btn-ghost">Lihat riwayat prediksi</a>

                            <form method="POST">
                                <button type="submit" name="new_prediction" value="1" class="pm-btn">
                                    Buat prediksi baru
                                </button>
                            </form>
                        </div>
                    </div>

                </section>

                <!-- RINGKASAN SELURUH DATA -->
                <section class="pm-panel">

                    <h2>Data yang dipakai</h2>
                    <p>Seluruh isian dari tiga langkah yang diproses model.</p>

                    <?php foreach ($summaryGroups as $groupName => $groupFields): ?>
                        <div class="pm-sum">
                            <h3><?= pmEsc($groupName) ?></h3>
                            <dl>
                                <?php foreach ($groupFields as $key => $label): ?>
                                    <div>
                                        <dt><?= pmEsc($label) ?></dt>
                                        <dd><?= pmEsc(displayFeatureValue($previous[$key] ?? '-', $key)) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        </div>
                    <?php endforeach; ?>

                </section>

            <?php else: ?>

                <!-- FORM AKTIVITAS PEMBELAJARAN -->
                <form method="POST" class="pm-form" id="pmForm">

                    <?php if ($error): ?>
                        <div class="pm-error" role="alert" style="margin-top:26px;"><?= pmEsc($error) ?></div>
                    <?php endif; ?>

                    <fieldset class="pm-group">
                        <legend>Aktivitas di kelas</legend>
                        <p class="pm-group-desc">Geser penggeser atau ketik angkanya langsung.</p>

                        <div class="pm-metrics">
                            <?php foreach ($numericFields as $key => $range): ?>
                                <?php $current = metricValue($key, $range, $previous); ?>
                                <div class="pm-metric">
                                    <div class="pm-metric-head">
                                        <label class="pm-label" for="<?= pmEsc($key) ?>">
                                            <?= pmEsc($labelsId[$key]) ?>
                                            <span class="pm-en"><?= pmEsc($labels[$key]) ?></span>
                                        </label>

                                        <input
                                            type="number"
                                            class="pm-num"
                                            id="<?= pmEsc($key) ?>"
                                            name="<?= pmEsc($key) ?>"
                                            min="<?= (int) $range['min'] ?>"
                                            max="<?= (int) $range['max'] ?>"
                                            value="<?= pmEsc($current) ?>"
                                            required>
                                    </div>

                                    <input
                                        type="range"
                                        class="pm-range"
                                        data-for="<?= pmEsc($key) ?>"
                                        min="<?= (int) $range['min'] ?>"
                                        max="<?= (int) $range['max'] ?>"
                                        value="<?= pmEsc($current) ?>"
                                        aria-label="Penggeser <?= pmEsc($labelsId[$key]) ?>">

                                    <p class="pm-hint">
                                        <?= pmEsc($descriptions[$key]) ?>
                                        Rentang <?= (int) $range['min'] ?> sampai <?= (int) $range['max'] ?>.
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <fieldset class="pm-group">
                        <legend>Algoritma prediksi</legend>
                        <p class="pm-group-desc">Pilih model yang akan memproses data siswa.</p>

                        <div class="pm-choice" role="radiogroup">
                            <?php foreach ($models as $key => $info): ?>
                                <label class="pm-tile">
                                    <input
                                        type="radio"
                                        name="model"
                                        value="<?= pmEsc($key) ?>"
                                        data-text="<?= pmEsc($info['name']) ?>"
                                        <?= (($_POST['model'] ?? 'DT') === $key) ? 'checked' : '' ?>>
                                    <span class="pm-tile-body">
                                        <span class="pm-tile-mark" aria-hidden="true"><?= pmEsc($info['short']) ?></span>
                                        <span class="pm-tile-text">
                                            <strong><?= pmEsc($info['name']) ?></strong>
                                            <small><?= pmEsc($info['description']) ?></small>
                                        </span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="pm-submit">
                        <a href="predict_manual_2.php" class="pm-btn-ghost">Kembali ke informasi akademik</a>
                        <button type="submit" class="pm-btn">Prediksi hasil belajar</button>
                    </div>

                </form>

            <?php endif; ?>

        </div>

    </div>
</main>

<?php if (!$isResult): ?>
<script>
(function () {
    var form = document.getElementById('pmForm');
    if (!form) return;

    function preview(key, text) {
        var el = document.querySelector('[data-preview="' + key + '"]');
        if (el) el.textContent = text;
    }

    // Sinkronkan kolom angka dengan penggeser
    form.querySelectorAll('.pm-range').forEach(function (range) {
        var key = range.getAttribute('data-for');
        var num = document.getElementById(key);

        range.addEventListener('input', function () {
            num.value = range.value;
            preview(key, range.value);
        });

        num.addEventListener('input', function () {
            if (num.value !== '') {
                range.value = num.value;
            }
            preview(key, num.value === '' ? '-' : num.value);
        });
    });

    // Pratinjau algoritma
    form.querySelectorAll('input[name="model"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            preview('model', radio.getAttribute('data-text'));
        });
    });
})();
</script>
<?php endif; ?>

<?php include 'components/footer.php'; ?>