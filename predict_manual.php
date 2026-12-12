
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Pastikan Halaman 1 sudah diisi
$requiredStep1 = [
    'gender',
    'NationalITy',
    'PlaceofBirth',
    'StageID',
    'GradeID',
    'SectionID'
];

if (!isset($_SESSION['prediction_data'])) {
    header('Location: predict_manual.php');
    exit;
}

foreach ($requiredStep1 as $key) {
    if (!isset($_SESSION['prediction_data'][$key])) {
        header('Location: predict_manual.php');
        exit;
    }
}

// Pilihan sesuai dataset xAPI-Edu-Data
$fields = [
    'Topic' => [
        'Arabic', 'Biology', 'Chemistry', 'English',
        'French', 'Geology', 'History', 'IT',
        'Math', 'Quran', 'Science', 'Spanish'
    ],

    'Semester' => ['F', 'S'],
    'Relation' => ['Father', 'Mum'],
    'ParentAnsweringSurvey' => ['Yes', 'No'],
    'ParentschoolSatisfaction' => ['Good', 'Bad'],
    'StudentAbsenceDays' => ['Under-7', 'Above-7']
];

$fieldLabels = [
    'Topic' => 'Mata Pelajaran',
    'Semester' => 'Semester',
    'Relation' => 'Hubungan dengan Orang Tua',
    'ParentAnsweringSurvey' => 'Orang Tua Mengisi Survei',
    'ParentschoolSatisfaction' => 'Kepuasan Orang Tua terhadap Sekolah',
    'StudentAbsenceDays' => 'Jumlah Hari Ketidakhadiran'
];

$fieldDescriptions = [
    'Topic' => 'Mata pelajaran yang sedang dipelajari siswa.',
    'Semester' => 'Semester pembelajaran yang sedang berlangsung.',
    'Relation' => 'Anggota keluarga yang menjadi wali atau pendamping siswa.',
    'ParentAnsweringSurvey' => 'Apakah orang tua telah mengisi survei sekolah.',
    'ParentschoolSatisfaction' => 'Penilaian orang tua terhadap sekolah.',
    'StudentAbsenceDays' => 'Jumlah hari siswa tidak hadir selama periode pengamatan.'
];

$error = null;

// Proses penyimpanan Halaman 2
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [];

    foreach ($fields as $key => $options) {
        $value = $_POST[$key] ?? '';

        if (!in_array($value, $options, true)) {
            $error = "Pilihan " . $fieldLabels[$key] . " tidak valid.";
            break;
        }

        $data[$key] = $value;
    }

    if (!$error) {

        // Tambahkan data halaman 2 tanpa menghapus data halaman 1
        $_SESSION['prediction_data'] = array_merge(
            $_SESSION['prediction_data'],
            $data
        );

        // Lanjut ke halaman 3
        header('Location: predict_manual_3.php');
        exit;
    }
}

// Nilai pilihan sebelumnya
function selectedValue($key, $value) {
    return (($_POST[$key] ?? '') === $value) ? 'selected' : '';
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
    background: rgba(56, 189, 248, .12);
    border: 1px solid rgba(56, 189, 248, .25);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 15px;
}

.prediction-heading h1 {
    color: #f8fafc;
    font-size: clamp(28px, 4vw, 40px);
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

/* PROGRESS */

.progress-wrapper {
    max-width: 650px;
    margin: 0 auto 30px;
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
}

.progress-steps::before {
    content: "";
    position: absolute;
    top: 18px;
    left: 12%;
    right: 12%;
    height: 3px;
    background: #334155;
    z-index: 0;
}

.progress-step {
    position: relative;
    z-index: 1;
    text-align: center;
    width: 33.33%;
}

.step-number {
    width: 38px;
    height: 38px;
    margin: 0 auto 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #1e293b;
    border: 2px solid #475569;
    color: #94a3b8;
    font-size: 13px;
    font-weight: 800;
}

.progress-step.completed .step-number {
    background: #0ea5e9;
    border-color: #0ea5e9;
    color: white;
}

.progress-step.active .step-number {
    background: #38bdf8;
    border-color: #38bdf8;
    color: #0f172a;
    box-shadow: 0 0 0 5px rgba(56, 189, 248, .12);
}

.step-label {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.progress-step.active .step-label,
.progress-step.completed .step-label {
    color: #7dd3fc;
}

/* CARD */

.prediction-card {
    background: #172338;
    border: 1px solid rgba(125, 211, 252, .15);
    border-radius: 22px;
    padding: 30px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, .2);
}

.form-section {
    margin-bottom: 30px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 22px;
    border-bottom: 1px solid rgba(148, 163, 184, .15);
}

.section-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(56, 189, 248, .13);
    color: #38bdf8;
    font-size: 19px;
    flex-shrink: 0;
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

/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.form-group {
    min-width: 0;
}

.form-group label {
    display: block;
    color: #cbd5e1;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.form-group select {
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
    transition: .25s ease;
}

.form-group select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, .12);
}

.form-group select option {
    background: #172338;
    color: #e2e8f0;
}

.field-description {
    display: block;
    color: #64748b;
    font-size: 10px;
    margin-top: 7px;
    line-height: 1.6;
}

/* INFO */

.info-box {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 15px 17px;
    margin-top: 25px;
    background: rgba(56, 189, 248, .07);
    border: 1px solid rgba(56, 189, 248, .18);
    border-radius: 12px;
    color: #94a3b8;
    font-size: 12px;
    line-height: 1.7;
}

.info-box i {
    color: #38bdf8;
    font-size: 17px;
    margin-top: 2px;
}

/* BUTTONS */

.form-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-top: 25px;
}

.btn-back,
.btn-next {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border-radius: 12px;
    padding: 15px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .25s ease;
}

.btn-back {
    background: #0f1b2e;
    border: 1px solid #334155;
    color: #cbd5e1;
}

.btn-back:hover {
    border-color: #38bdf8;
    color: #7dd3fc;
}

.btn-next {
    border: none;
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #0f172a;
}

.btn-next:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(56, 189, 248, .2);
}

.error-card {
    padding: 15px 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    background: rgba(239, 68, 68, .12);
    border: 1px solid rgba(248, 113, 113, .3);
    color: #fca5a5;
    font-size: 13px;
}

@media (max-width: 768px) {
    .prediction-card {
        padding: 22px 17px;
    }
}

@media (max-width: 480px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-buttons {
        grid-template-columns: 1fr;
    }

    .step-label {
        font-size: 9px;
    }

    .prediction-heading h1 {
        font-size: 27px;
    }
}
</style>

<main class="prediction-page">

    <!-- HEADING -->
    <div class="prediction-heading">
        <span class="eyebrow">
            <i class="bi bi-cpu me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Prediksi Hasil Belajar</h1>

        <p>
            Lengkapi informasi akademik dan keterlibatan orang tua
            untuk melanjutkan proses prediksi hasil belajar siswa.
        </p>
    </div>

    <!-- PROGRESS -->
    <div class="progress-wrapper">
        <div class="progress-steps">

            <div class="progress-step completed">
                <div class="step-number">
                    <i class="bi bi-check-lg"></i>
                </div>
                <div class="step-label">Informasi Siswa</div>
            </div>

            <div class="progress-step active">
                <div class="step-number">2</div>
                <div class="step-label">Informasi Akademik</div>
            </div>

            <div class="progress-step">
                <div class="step-number">3</div>
                <div class="step-label">Aktivitas Belajar</div>
            </div>

        </div>
    </div>

    <?php if ($error): ?>
        <div class="error-card">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="prediction-card">

        <!-- ACADEMIC INFORMATION -->
        <section class="form-section">

            <div class="section-title">
                <div class="section-icon">
                    <i class="bi bi-book"></i>
                </div>

                <div>
                    <h3>Informasi Akademik</h3>
                    <p>Informasi mengenai mata pelajaran dan semester</p>
                </div>
            </div>

            <div class="form-grid">

                <?php foreach (['Topic', 'Semester'] as $key): ?>

                    <div class="form-group">

                        <label for="<?= htmlspecialchars($key) ?>">
                            <?= htmlspecialchars($fieldLabels[$key]) ?>
                        </label>

                        <select
                            name="<?= htmlspecialchars($key) ?>"
                            id="<?= htmlspecialchars($key) ?>"
                            required>

                            <option value="">
                                Pilih <?= htmlspecialchars($fieldLabels[$key]) ?>
                            </option>

                            <?php foreach ($fields[$key] as $value): ?>

                                <option
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= selectedValue($key, $value) ?>>

                                    <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <small class="field-description">
                            <?= htmlspecialchars($fieldDescriptions[$key]) ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- PARENT INFORMATION -->
        <section class="form-section">

            <div class="section-title">
                <div class="section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h3>Informasi Orang Tua</h3>
                    <p>Informasi keterlibatan orang tua dalam pendidikan siswa</p>
                </div>
            </div>

            <div class="form-grid">

                <?php
                $parentFields = [
                    'Relation',
                    'ParentAnsweringSurvey',
                    'ParentschoolSatisfaction',
                    'StudentAbsenceDays'
                ];

                foreach ($parentFields as $key):
                ?>

                    <div class="form-group">

                        <label for="<?= htmlspecialchars($key) ?>">
                            <?= htmlspecialchars($fieldLabels[$key]) ?>
                        </label>

                        <select
                            name="<?= htmlspecialchars($key) ?>"
                            id="<?= htmlspecialchars($key) ?>"
                            required>

                            <option value="">
                                Pilih <?= htmlspecialchars($fieldLabels[$key]) ?>
                            </option>

                            <?php foreach ($fields[$key] as $value): ?>

                                <option
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= selectedValue($key, $value) ?>>

                                    <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <small class="field-description">
                            <?= htmlspecialchars($fieldDescriptions[$key]) ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- INFORMATION -->
        <div class="info-box">
            <i class="bi bi-info-circle-fill"></i>

            <div>
                <strong style="color:#7dd3fc;">Informasi pengisian</strong><br>
                Pastikan informasi akademik dan orang tua sudah sesuai.
                Setelah melanjutkan, kamu akan mengisi aktivitas pembelajaran
                dan memilih model prediksi pada tahap terakhir.
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="form-buttons">

            <a href="predict_manual.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="btn-next">
                Lanjutkan ke Aktivitas Belajar
                <i class="bi bi-arrow-right"></i>
            </button>

        </div>

    </form>

</main>

<?php include 'components/footer.php'; ?>
