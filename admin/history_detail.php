<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';

if (!isset($conn)) {
    die('Database connection not established.');
}

/* =========================================
   1. AMBIL DATA RIWAYAT
========================================= */

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare(
    $conn,
    "SELECT h.*, u.username
     FROM education_history h
     LEFT JOIN users u ON h.user_id = u.id
     WHERE h.id = ?"
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: history_admin.php");
    exit;
}

/* =========================================
   2. DECODE FITUR
========================================= */

$features = json_decode($data['features_json'] ?? '{}', true);

if (!is_array($features)) {
    $features = [];
}

/* =========================================
   3. HASIL PREDIKSI
========================================= */

$prediction = strtoupper((string) ($data['prediction_result'] ?? ''));

$classInfo = [
    'H' => [
        'name' => 'High',
        'translation' => 'Tinggi',
        'description' => 'Hasil klasifikasi menunjukkan bahwa siswa termasuk dalam kategori hasil belajar tinggi berdasarkan pola data yang diproses oleh model.',
        'class' => 'high',
        'icon' => 'bi-graph-up-arrow'
    ],
    'M' => [
        'name' => 'Middle',
        'translation' => 'Menengah',
        'description' => 'Hasil klasifikasi menunjukkan bahwa siswa termasuk dalam kategori hasil belajar menengah berdasarkan pola data yang diproses oleh model.',
        'class' => 'middle',
        'icon' => 'bi-activity'
    ],
    'L' => [
        'name' => 'Low',
        'translation' => 'Rendah',
        'description' => 'Hasil klasifikasi menunjukkan bahwa siswa termasuk dalam kategori hasil belajar rendah berdasarkan pola data yang diproses oleh model.',
        'class' => 'low',
        'icon' => 'bi-graph-down-arrow'
    ]
];

$result = $classInfo[$prediction] ?? [
    'name' => $prediction ?: 'Unknown',
    'translation' => 'Tidak diketahui',
    'description' => 'Informasi kategori hasil prediksi tidak tersedia.',
    'class' => 'unknown',
    'icon' => 'bi-question-circle'
];

/* =========================================
   4. ALGORITMA
========================================= */

$modelNames = [
    'DT' => 'Decision Tree',
    'KNN' => 'K-Nearest Neighbors',
    'SVM' => 'Support Vector Machine'
];

$algorithm = $data['algorithm'] ?? '-';
$modelName = $modelNames[$algorithm] ?? $algorithm;

/* =========================================
   5. CONFIDENCE
========================================= */

$confidence = $data['confidence'] ?? null;

if (is_numeric($confidence)) {
    $confidence = (float) $confidence;

    if ($confidence >= 0 && $confidence <= 1) {
        $confidence *= 100;
    }

    $confidence = number_format($confidence, 2) . '%';
} else {
    $confidence = 'Tidak tersedia';
}

/* =========================================
   6. KELOMPOK FITUR
========================================= */

$studentFields = [
    'gender' => 'Jenis Kelamin',
    'NationalITy' => 'Kewarganegaraan',
    'PlaceofBirth' => 'Tempat Lahir',
    'StageID' => 'Jenjang Pendidikan',
    'GradeID' => 'Tingkat Kelas',
    'SectionID' => 'Bagian Kelas'
];

$academicFields = [
    'Topic' => 'Mata Pelajaran',
    'Semester' => 'Semester',
    'Relation' => 'Hubungan dengan Orang Tua',
    'ParentAnsweringSurvey' => 'Orang Tua Mengisi Survei',
    'ParentschoolSatisfaction' => 'Kepuasan Orang Tua terhadap Sekolah',
    'StudentAbsenceDays' => 'Jumlah Hari Ketidakhadiran'
];

$activityFields = [
    'raisedhands' => 'Raised Hands',
    'VisITedResources' => 'Visited Resources',
    'AnnouncementsView' => 'Announcements View',
    'Discussion' => 'Discussion'
];

/* =========================================
   7. TERJEMAHAN NILAI
========================================= */

function displayFeatureValue($key, $value)
{
    $value = (string) $value;

    $translations = [
        'gender' => [
            'M' => 'Laki-laki',
            'F' => 'Perempuan'
        ],
        'Semester' => [
            'F' => 'First Semester',
            'S' => 'Second Semester'
        ],
        'Relation' => [
            'Father' => 'Ayah',
            'Mum' => 'Ibu'
        ],
        'ParentAnsweringSurvey' => [
            'Yes' => 'Ya',
            'No' => 'Tidak'
        ],
        'ParentschoolSatisfaction' => [
            'Good' => 'Baik',
            'Bad' => 'Buruk'
        ],
        'StudentAbsenceDays' => [
            'Under-7' => 'Kurang dari 7 hari',
            'Above-7' => 'Lebih dari 7 hari'
        ],
        'StageID' => [
            'lowerlevel' => 'Lower Level',
            'MiddleSchool' => 'Middle School',
            'HighSchool' => 'High School'
        ]
    ];

    return $translations[$key][$value] ?? $value;
}

/* =========================================
   8. WAKTU PREDIKSI
========================================= */

$timestamp = !empty($data['created_at'])
    ? strtotime($data['created_at'])
    : false;

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

include __DIR__ . '/../components/header_admin.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

<style>
body { background: #f4f7fb; color: #1e293b; }
.admin-page-wrapper { min-height: calc(100vh - 80px); padding: 110px 0 75px; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
.detail-container { max-width: 1100px; }

.detail-heading .eyebrow { display: inline-block; color: #0284c7; font-size: 12px; font-weight: 700; margin-bottom: 4px; }
.detail-heading h1 { color: #0c4a6e; font-size: clamp(26px,4vw,36px); font-weight: 800; letter-spacing: -.02em; margin-bottom: 4px; }
.detail-heading p { color: #64748b; font-size: 14px; margin: 0; }
.btn-back-custom { flex: 0 0 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: #fff; color: #0c4a6e; text-decoration: none; }
.btn-back-custom:hover { background: #0c4a6e; color: #fff; }

/* Kartu hasil: bagian utama halaman */
.result-card { --accent: #64748b; position: relative; padding: 34px; margin-bottom: 18px; border-radius: 24px; background: #0c4a6e; color: #fff; box-shadow: 0 20px 40px -22px rgba(15,23,42,.6); }
.result-card.high { --accent: #7dd3fc; }
.result-card.middle { --accent: #ffc45c; }
.result-card.low { --accent: #ff9a91; }
.result-top { display: flex; align-items: center; gap: 18px; padding-right: 130px; }
.result-icon { flex: 0 0 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 18px; background: var(--accent); color: #0c4a6e; font-size: 28px; }
.result-label { color: #bae6fd; font-size: 12px; font-weight: 700; }
.result-card h2 { color: var(--accent); font-size: clamp(34px,6vw,52px); font-weight: 800; line-height: 1.1; margin: 2px 0 4px; overflow-wrap: anywhere; }
.result-translation { color: #e0f2fe; font-size: 14px; }
.result-description { margin-top: 24px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,.18); color: #e0f2fe; font-size: 14px; line-height: 1.8; max-width: 75ch; }

/* Tangga tingkat hasil belajar */
.result-card::after {
    --b1: var(--accent); --b2: rgba(255,255,255,.18); --b3: rgba(255,255,255,.18);
    content: ""; position: absolute; top: 34px; right: 34px; width: 96px; height: 72px;
    background:
        linear-gradient(var(--b1), var(--b1)) left bottom / 24px 28px no-repeat,
        linear-gradient(var(--b2), var(--b2)) center bottom / 24px 50px no-repeat,
        linear-gradient(var(--b3), var(--b3)) right bottom / 24px 72px no-repeat;
}
.result-card.middle::after { --b2: var(--accent); }
.result-card.high::after { --b2: var(--accent); --b3: var(--accent); }
.result-card.unknown::after { display: none; }

.summary-grid { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 1px; margin-bottom: 18px; background: #e2e8f0; border-radius: 18px; overflow: hidden; }
.summary-item { padding: 20px; background: #fff; }
.summary-item span { display: block; color: #64748b; font-size: 12px; margin-bottom: 8px; }
.summary-item strong { color: #1e293b; font-size: 15px; font-weight: 800; overflow-wrap: anywhere; }

.data-card { padding: 26px; margin-bottom: 18px; background: #fff; border-radius: 20px; }
.data-heading { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; }
.data-icon { flex: 0 0 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: #e0f2fe; color: #0c4a6e; font-size: 20px; }
.data-heading h3 { color: #0c4a6e; font-size: 17px; font-weight: 800; margin: 0; }
.data-heading p { color: #64748b; font-size: 12px; margin: 3px 0 0; }

.feature-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); column-gap: 32px; }
.feature-item { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 14px 0; border-bottom: 1px solid #eef2f7; }
.feature-item span { color: #64748b; font-size: 13px; }
.feature-item strong { color: #1e293b; font-size: 14px; font-weight: 700; text-align: right; overflow-wrap: anywhere; }
.empty-feature { padding: 14px 0; color: #64748b; font-size: 13px; }

.detail-actions { display: flex; justify-content: space-between; gap: 12px; margin-top: 26px; }
.btn-action { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 20px; border-radius: 12px; font-size: 13px; font-weight: 800; text-decoration: none; }
.btn-back { background: #fff; color: #0c4a6e; border: 1px solid #cbd5e1; }
.btn-back:hover { background: #e0f2fe; color: #0c4a6e; }
.btn-new { background: #0284c7; color: #fff; }
.btn-new:hover { background: #0c4a6e; color: #fff; }
.admin-page-wrapper a:focus-visible { outline: 3px solid #f2b84b; outline-offset: 2px; }

@media(max-width:750px) {
    .summary-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .feature-grid { grid-template-columns: 1fr; }
}
@media(max-width:600px) {
    .admin-page-wrapper { padding-top: 95px; }
    .data-card, .result-card { padding: 22px 18px; }
    .result-top { padding-right: 0; }
    .result-card::after { display: none; }
    .detail-actions { flex-direction: column; }
}

/* Aktivitas belajar ditampilkan sebagai grafik (skala 0-100) */
.feature-item.is-score { flex-wrap: wrap; row-gap: 8px; border-bottom: 0; }
.is-score strong { font-size: 22px; font-weight: 800; color: #0c4a6e; }
.score-bar { flex: 0 0 100%; height: 10px; border-radius: 99px; background: #eef2f7; overflow: hidden; }
.score-bar i { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0369a1, #38bdf8); transform-origin: left; animation: grow .9s cubic-bezier(.16,1,.3,1) both; }
@keyframes grow { from { transform: scaleX(0); } }
@media (prefers-reduced-motion: reduce) { .score-bar i { animation: none; } }
.result-card { background: linear-gradient(120deg, #0c4a6e, #0369a1); }
</style>

<div class="admin-page-wrapper">
<div class="container detail-container">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="history_admin.php" class="btn-back-custom" aria-label="Kembali ke Riwayat">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div class="detail-heading mb-0">
            <span class="eyebrow"><i class="bi bi-hash"></i> RECORD <?= e($data['id']) ?></span>
            <h1>Prediction Detail</h1>
            <p>Informasi lengkap hasil prediksi dan data siswa.</p>
        </div>
    </div>

    <!-- HASIL PREDIKSI -->
    <section class="result-card <?= e($result['class']) ?>">
        <div class="result-top">
            <div class="result-icon"><i class="bi <?= e($result['icon']) ?>"></i></div>
            <div>
                <span class="result-label">PREDICTION RESULT</span>
                <h2><?= e($result['name']) ?></h2>
                <span class="result-translation">
                    Kategori Hasil Belajar:
                    <?= e($result['translation']) ?>
                    (<?= e($prediction) ?>)
                </span>
            </div>
        </div>
        <div class="result-description"><?= e($result['description']) ?></div>
    </section>

    <!-- RINGKASAN -->
    <section class="summary-grid">
        <div class="summary-item">
            <span><i class="bi bi-person me-1"></i> Nama User</span>
            <strong><?= e($data['username'] ?? 'Unknown') ?></strong>
        </div>
        <div class="summary-item">
            <span><i class="bi bi-bullseye me-1"></i> Confidence</span>
            <strong><?= e($confidence) ?></strong>
        </div>
        <div class="summary-item">
            <span><i class="bi bi-cpu me-1"></i> Algoritma</span>
            <strong><?= e($modelName) ?></strong>
        </div>
        <div class="summary-item">
            <span><i class="bi bi-calendar3 me-1"></i> Waktu Prediksi</span>
            <strong><?= $timestamp ? e(date('d M Y, H:i', $timestamp)) : '-' ?></strong>
        </div>
    </section>

    <!-- INFORMASI SISWA -->
    <?php
    $sections = [
        [
            'title' => 'Informasi Siswa',
            'subtitle' => 'Data identitas dan jenjang pendidikan siswa',
            'icon' => 'bi-person-vcard',
            'fields' => $studentFields
        ],
        [
            'title' => 'Informasi Akademik',
            'subtitle' => 'Data mata pelajaran dan informasi akademik',
            'icon' => 'bi-journal-bookmark',
            'fields' => $academicFields
        ],
        [
            'title' => 'Aktivitas Pembelajaran',
            'subtitle' => 'Aktivitas siswa selama proses pembelajaran',
            'icon' => 'bi-graph-up-arrow',
            'fields' => $activityFields
        ]
    ];
    ?>

    <?php foreach ($sections as $section): ?>
        <section class="data-card">
            <div class="data-heading">
                <div class="data-icon"><i class="bi <?= e($section['icon']) ?>"></i></div>
                <div>
                    <h3><?= e($section['title']) ?></h3>
                    <p><?= e($section['subtitle']) ?></p>
                </div>
            </div>
            <div class="feature-grid">
                <?php
                $hasFeature = false;

                foreach ($section['fields'] as $key => $label):

                    if (!array_key_exists($key, $features)) {
                        continue;
                    }

                    $hasFeature = true;
                ?>
                    <?php $isScore = isset($activityFields[$key]) && is_numeric($features[$key]); ?>
                    <div class="feature-item<?= $isScore ? ' is-score' : '' ?>">
                        <span><?= e($label) ?></span>
                        <strong><?= e(displayFeatureValue($key, $features[$key])) ?></strong>
                        <?php if ($isScore): ?>
                            <div class="score-bar" aria-hidden="true"><i style="width: <?= max(0, min(100, (float) $features[$key])) ?>%"></i></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php if (!$hasFeature): ?>
                    <div class="empty-feature">Data pada bagian ini tidak tersedia.</div>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <!-- AKSI -->
    <div class="detail-actions">
        <a href="history_admin.php" class="btn-action btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
        <a href="dashboard.php" class="btn-action btn-new">
            <i class="bi bi-speedometer2"></i> Kembali ke Dashboard
        </a>
    </div>

</div>
</div>

<?php include __DIR__ . '/../components/footer_admin.php'; ?>