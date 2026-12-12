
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
.detail-page {
    max-width: 1100px;
    margin: 120px auto 70px;
    padding: 0 22px;
    color: #e2e8f0;
}

/* HEADER */

.detail-heading {
    margin-bottom: 27px;
}

.detail-heading .eyebrow {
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

.detail-heading h1 {
    color: #f8fafc;
    font-size: clamp(27px,4vw,36px);
    font-weight: 800;
    margin-bottom: 10px;
}

.detail-heading p {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.7;
}

/* RESULT */

.result-card {
    padding: 30px;
    margin-bottom: 25px;
    border-radius: 20px;
    background: #172338;
    border: 1px solid rgba(125,211,252,.15);
}

.result-card.high {
    background: rgba(34,197,94,.08);
    border-color: rgba(74,222,128,.3);
}

.result-card.middle {
    background: rgba(234,179,8,.07);
    border-color: rgba(250,204,21,.3);
}

.result-card.low {
    background: rgba(239,68,68,.07);
    border-color: rgba(248,113,113,.3);
}

.result-top {
    display: flex;
    align-items: center;
    gap: 18px;
}

.result-icon {
    width: 62px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    font-size: 27px;
    flex-shrink: 0;
}

.result-card.high .result-icon {
    color: #4ade80;
    background: rgba(34,197,94,.15);
}

.result-card.middle .result-icon {
    color: #facc15;
    background: rgba(234,179,8,.15);
}

.result-card.low .result-icon {
    color: #f87171;
    background: rgba(239,68,68,.15);
}

.result-label {
    color: #94a3b8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}

.result-card h2 {
    color: #f8fafc;
    font-size: 29px;
    font-weight: 800;
    margin: 6px 0;
}

.result-card.high h2 {
    color: #86efac;
}

.result-card.middle h2 {
    color: #fde047;
}

.result-card.low h2 {
    color: #fca5a5;
}

.result-card .result-translation {
    color: #cbd5e1;
    font-size: 12px;
}

.result-description {
    margin-top: 23px;
    padding-top: 19px;
    border-top: 1px solid rgba(148,163,184,.15);
    color: #cbd5e1;
    font-size: 13px;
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
    background: #172338;
    border: 1px solid rgba(125,211,252,.13);
    border-radius: 15px;
    padding: 19px;
}

.summary-item span {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 9px;
}

.summary-item strong {
    display: block;
    color: #f8fafc;
    font-size: 15px;
    font-weight: 800;
}

/* DATA SECTION */

.data-card {
    background: #172338;
    border: 1px solid rgba(125,211,252,.15);
    border-radius: 19px;
    padding: 25px;
    margin-bottom: 20px;
}

.data-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 17px;
    margin-bottom: 17px;
    border-bottom: 1px solid rgba(148,163,184,.15);
}

.data-icon {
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

.data-heading h3 {
    color: #f8fafc;
    font-size: 15px;
    font-weight: 800;
    margin: 0;
}

.data-heading p {
    color: #94a3b8;
    font-size: 11px;
    margin: 4px 0 0;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
}

.feature-item {
    padding: 15px;
    background: #0f1b2e;
    border: 1px solid rgba(148,163,184,.12);
    border-radius: 11px;
}

.feature-item span {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 7px;
}

.feature-item strong {
    color: #e2e8f0;
    font-size: 13px;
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
    padding: 13px 20px;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.btn-back {
    color: #cbd5e1;
    background: #26364d;
    border: 1px solid #3b4b63;
}

.btn-new {
    color: #0f172a;
    background: linear-gradient(135deg,#38bdf8,#818cf8);
    border: none;
}

.btn-back:hover,
.btn-new:hover {
    transform: translateY(-2px);
}

.btn-back:hover {
    color: #fff;
}

.btn-new:hover {
    color: #0f172a;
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
    }

    .result-card h2 {
        font-size: 23px;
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
