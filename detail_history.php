<?php
session_start();
require_once 'config/database.php';

/* =========================================
   1. CEK LOGIN
========================================= */

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int) $_SESSION['user_id'];
$id = (int) ($_GET['id'] ?? 0);

/* =========================================
   2. AMBIL DETAIL RIWAYAT
========================================= */

$stmt = mysqli_prepare(
    $conn,
    'SELECT * FROM education_history
     WHERE id = ? AND user_id = ?'
);

mysqli_stmt_bind_param($stmt, 'ii', $id, $uid);
mysqli_stmt_execute($stmt);

$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

mysqli_stmt_close($stmt);

if (!$row) {
    http_response_code(404);
    exit('Riwayat prediksi tidak ditemukan.');
}

/* =========================================
   3. DECODE DATA FITUR
========================================= */

$features = json_decode($row['features_json'], true);

if (!is_array($features)) {
    $features = [];
}

/* =========================================
   4. INFORMASI HASIL PREDIKSI
========================================= */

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

$prediction = strtoupper($row['prediction_result']);

$result = $classInfo[$prediction] ?? [
    'name' => $prediction,
    'translation' => 'Tidak diketahui',
    'description' => 'Informasi kategori hasil prediksi tidak tersedia.',
    'class' => 'unknown',
    'icon' => 'bi-question-circle'
];

/* =========================================
   5. NAMA ALGORITMA
========================================= */

$modelNames = [
    'DT' => 'Decision Tree',
    'KNN' => 'K-Nearest Neighbors',
    'SVM' => 'Support Vector Machine'
];

$algorithm = $row['algorithm'];

$modelName = $modelNames[$algorithm] ?? $algorithm;

/* =========================================
   6. FORMAT CONFIDENCE
========================================= */

$confidence = $row['confidence'];

if (is_numeric($confidence)) {
    $confidence = (float) $confidence;

    // Jika confidence disimpan dalam bentuk desimal 0-1
    if ($confidence >= 0 && $confidence <= 1) {
        $confidence *= 100;
    }

    $confidence = number_format($confidence, 2) . '%';
} else {
    $confidence = 'Tidak tersedia';
}

/* =========================================
   7. LABEL DATA FITUR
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
   8. LABEL NILAI DATA
========================================= */

function displayFeatureValue($key, $value) {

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

    if (isset($translations[$key][$value])) {
        return $translations[$key][$value];
    }

    return $value;
}

/* =========================================
   9. WAKTU PREDIKSI
========================================= */

$timestamp = strtotime($row['created_at']);

include 'components/header.php';
?>

<style>
body { background: #f5f8ff !important; }

.detail-page {
    --ink: #0f172a;
    --text: #475569;
    --line: #e2e8f0;
    --soft: #f8faff;
    --gradient: linear-gradient(135deg, #0284c7, #4f46e5);
    --shadow: 0 1px 2px rgba(15,23,42,.04), 0 12px 32px rgba(49,71,140,.09);
    max-width: 1100px;
    margin: 120px auto 70px;
    padding: 0 22px;
    color: var(--ink);
}

/* HEADER */

.detail-heading {
    position: relative;
    overflow: hidden;
    margin-bottom: 25px;
    padding: 34px 32px;
    border-radius: 24px;
    background: var(--gradient);
    box-shadow: 0 20px 44px rgba(79,70,229,.24);
}

.detail-heading::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: -70px;
    top: -110px;
    border-radius: 50%;
    border: 42px solid rgba(255,255,255,.12);
}

.detail-heading > * {
    position: relative;
    z-index: 1;
}

.detail-heading .eyebrow {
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

.detail-heading h1 {
    color: #fff;
    font-size: clamp(27px,4vw,36px);
    font-weight: 800;
    letter-spacing: -.02em;
    margin-bottom: 10px;
}

.detail-heading p {
    max-width: 620px;
    margin-bottom: 0;
    color: #eef2ff;
    font-size: 14px;
    line-height: 1.7;
}

/* RESULT */

.result-card {
    --tone: #4f46e5;
    --tone-dark: #3730a3;
    --tone-soft: #eef2ff;
    padding: 30px;
    margin-bottom: 25px;
    border-radius: 22px;
    background: linear-gradient(135deg, var(--tone-soft), #fff 75%);
    border: 1px solid var(--line);
    border-left: 7px solid var(--tone);
    box-shadow: var(--shadow);
}

.result-card.high {
    --tone: #059669;
    --tone-dark: #065f46;
    --tone-soft: #d1fae5;
}

.result-card.middle {
    --tone: #d97706;
    --tone-dark: #92400e;
    --tone-soft: #fef3c7;
}

.result-card.low {
    --tone: #e11d48;
    --tone-dark: #9f1239;
    --tone-soft: #ffe4e6;
}

.result-top {
    display: flex;
    align-items: center;
    gap: 20px;
}

.result-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    color: #fff;
    background: var(--tone);
    box-shadow: 0 0 0 8px var(--tone-soft);
    font-size: 31px;
    flex-shrink: 0;
}

.result-label {
    color: var(--text);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}

.result-card h2 {
    color: var(--tone-dark);
    font-size: 38px;
    font-weight: 800;
    letter-spacing: -.02em;
    margin: 4px 0 6px;
}

.result-card .result-translation {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 30px;
    color: var(--tone-dark);
    background: var(--tone-soft);
    font-size: 12px;
    font-weight: 700;
}

.result-description {
    margin-top: 23px;
    padding-top: 19px;
    border-top: 1px solid var(--line);
    color: #334155;
    font-size: 14px;
    line-height: 1.8;
}

/* SUMMARY */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.summary-item {
    background: #fff;
    border: 1px solid var(--line);
    border-top: 4px solid #6366f1;
    border-radius: 16px;
    padding: 19px;
    box-shadow: var(--shadow);
    transition: transform .2s, box-shadow .2s;
}

.summary-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 36px rgba(49,71,140,.15);
}

.summary-item span {
    display: block;
    color: var(--text);
    font-size: 12px;
    margin-bottom: 9px;
}

.summary-item span i {
    color: #4f46e5;
}

.summary-item strong {
    display: block;
    color: var(--ink);
    font-size: 19px;
    font-weight: 800;
}

/* DATA SECTION */

.data-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}

.data-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 17px;
    margin-bottom: 17px;
    border-bottom: 1px solid var(--line);
}

.data-icon {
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

.data-heading h3 {
    color: var(--ink);
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.data-heading p {
    color: var(--text);
    font-size: 12px;
    margin: 4px 0 0;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
}

.feature-item {
    padding: 15px 17px;
    background: var(--soft);
    border: 1px solid var(--line);
    border-radius: 13px;
    transition: border-color .2s, background .2s;
}

.feature-item:hover {
    background: #eef2ff;
    border-color: #a5b4fc;
}

.feature-item span {
    display: block;
    color: var(--text);
    font-size: 12px;
    margin-bottom: 6px;
}

.feature-item strong {
    color: var(--ink);
    font-size: 15px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

/* BUTTON */

.detail-actions {
    display: flex;
    justify-content: space-between;
    gap: 13px;
    margin-top: 28px;
}

.btn-back,
.btn-new {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.btn-back {
    color: #334155;
    background: #fff;
    border: 1px solid #cbd5e1;
}

.btn-new {
    color: #fff;
    background: var(--gradient);
    border: none;
    box-shadow: 0 12px 26px rgba(79,70,229,.3);
}

.btn-back:hover,
.btn-new:hover {
    transform: translateY(-2px);
}

.btn-back:hover {
    color: #3730a3;
    border-color: #818cf8;
}

.btn-new:hover {
    color: #fff;
    box-shadow: 0 16px 32px rgba(79,70,229,.4);
}

/* ANIMASI MASUK */

@keyframes detailFadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

.detail-page > * {
    animation: detailFadeUp .6s ease backwards;
}

.detail-page > :nth-child(2) { animation-delay: .1s; }
.detail-page > :nth-child(3) { animation-delay: .2s; }
.detail-page > :nth-child(n+4) { animation-delay: .3s; }

@media (prefers-reduced-motion: reduce) {
    .detail-page *,
    .detail-page > * {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
}

/* RESPONSIVE */

@media(max-width:750px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .detail-page {
        margin-top: 100px;
    }

    .detail-heading {
        padding: 26px 20px;
    }

    .result-card,
    .data-card {
        padding: 20px 16px;
    }

    .result-top {
        align-items: flex-start;
    }

    .result-icon {
        width: 49px;
        height: 49px;
        font-size: 21px;
        box-shadow: 0 0 0 5px var(--tone-soft);
    }

    .result-card h2 {
        font-size: 29px;
    }

    .feature-grid {
        grid-template-columns: 1fr;
    }

    .detail-actions {
        flex-direction: column-reverse;
    }

    .btn-back,
    .btn-new {
        width: 100%;
    }
}
</style>


<main class="detail-page">

    <!-- JUDUL -->

    <div class="detail-heading">

        <span class="eyebrow">
            <i class="bi bi-file-earmark-bar-graph me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Detail Prediksi Hasil Belajar</h1>

        <p>
            Informasi lengkap hasil klasifikasi dan data siswa
            yang digunakan dalam proses prediksi.
        </p>

    </div>


    <!-- HASIL PREDIKSI -->

    <section class="result-card <?= htmlspecialchars($result['class']) ?>">

        <div class="result-top">

            <div class="result-icon">
                <i class="bi <?= htmlspecialchars($result['icon']) ?>"></i>
            </div>

            <div>

                <span class="result-label">
                    PREDICTION RESULT
                </span>

                <h2>
                    <?= htmlspecialchars($result['name']) ?>
                </h2>

                <span class="result-translation">
                    Kategori Hasil Belajar: <?= htmlspecialchars($result['translation']) ?>
                    (<?= htmlspecialchars($prediction) ?>)
                </span>

            </div>

        </div>

        <div class="result-description">
            <?= htmlspecialchars($result['description']) ?>
        </div>

    </section>


    <!-- RINGKASAN PREDIKSI -->

    <section class="summary-grid">

        <div class="summary-item">

            <span>
                <i class="bi bi-bullseye me-1"></i>
                Confidence
            </span>

            <strong>
                <?= htmlspecialchars($confidence) ?>
            </strong>

        </div>


        <div class="summary-item">

            <span>
                <i class="bi bi-cpu me-1"></i>
                Algoritma
            </span>

            <strong>
                <?= htmlspecialchars($modelName) ?>
            </strong>

        </div>


        <div class="summary-item">

            <span>
                <i class="bi bi-calendar3 me-1"></i>
                Waktu Prediksi
            </span>

            <strong>
                <?= $timestamp
                    ? htmlspecialchars(date('d M Y, H:i', $timestamp))
                    : '-' ?>
            </strong>

        </div>

    </section>


    <!-- INFORMASI SISWA -->

    <section class="data-card">

        <div class="data-heading">

            <div class="data-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h3>Informasi Siswa</h3>
                <p>Data identitas dan jenjang pendidikan siswa</p>
            </div>

        </div>

        <div class="feature-grid">

            <?php foreach ($studentFields as $key => $label): ?>

                <?php if (array_key_exists($key, $features)): ?>

                    <div class="feature-item">

                        <span><?= htmlspecialchars($label) ?></span>

                        <strong>
                            <?= htmlspecialchars(
                                displayFeatureValue($key, $features[$key])
                            ) ?>
                        </strong>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- INFORMASI AKADEMIK -->

    <section class="data-card">

        <div class="data-heading">

            <div class="data-icon">
                <i class="bi bi-journal-bookmark"></i>
            </div>

            <div>
                <h3>Informasi Akademik</h3>
                <p>Data mata pelajaran dan informasi akademik siswa</p>
            </div>

        </div>

        <div class="feature-grid">

            <?php foreach ($academicFields as $key => $label): ?>

                <?php if (array_key_exists($key, $features)): ?>

                    <div class="feature-item">

                        <span><?= htmlspecialchars($label) ?></span>

                        <strong>
                            <?= htmlspecialchars(
                                displayFeatureValue($key, $features[$key])
                            ) ?>
                        </strong>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- AKTIVITAS PEMBELAJARAN -->

    <section class="data-card">

        <div class="data-heading">

            <div class="data-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <div>
                <h3>Aktivitas Pembelajaran</h3>
                <p>Data aktivitas siswa selama proses pembelajaran</p>
            </div>

        </div>

        <div class="feature-grid">

            <?php foreach ($activityFields as $key => $label): ?>

                <?php if (array_key_exists($key, $features)): ?>

                    <div class="feature-item">

                        <span><?= htmlspecialchars($label) ?></span>

                        <strong>
                            <?= htmlspecialchars((string) $features[$key]) ?>
                        </strong>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- TOMBOL AKSI -->

    <div class="detail-actions">

        <a href="history.php" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Riwayat
        </a>

        <a href="predict_manual.php?new=1" class="btn-new">
            <i class="bi bi-plus-circle"></i>
            Buat Prediksi Baru
        </a>

    </div>

</main>

<?php include 'components/footer.php'; ?>