
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Pilihan kategori berdasarkan dataset xAPI-Edu-Data
$fields = [
    'gender' => ['M', 'F'],

    'NationalITy' => [
        'KW', 'lebanon', 'Egypt', 'SaudiArabia',
        'USA', 'Jordan', 'venzuela', 'Iran',
        'Tunis', 'Morocco', 'Syria', 'Palestine',
        'Iraq', 'Lybia'
    ],

    'PlaceofBirth' => [
        'KuwaIT', 'lebanon', 'Egypt', 'SaudiArabia',
        'USA', 'Jordan', 'venzuela', 'Iran',
        'Tunis', 'Morocco', 'Syria', 'Iraq',
        'Palestine', 'Lybia'
    ],

    'StageID' => [
        'lowerlevel', 'MiddleSchool', 'HighSchool'
    ],

    'GradeID' => [
        'G-02', 'G-04', 'G-05', 'G-06', 'G-07',
        'G-08', 'G-09', 'G-10', 'G-11', 'G-12'
    ],

    'SectionID' => ['A', 'B', 'C']
];

$fieldLabels = [
    'gender' => 'Jenis Kelamin',
    'NationalITy' => 'Kewarganegaraan',
    'PlaceofBirth' => 'Tempat Lahir',
    'StageID' => 'Jenjang Pendidikan',
    'GradeID' => 'Tingkat Kelas',
    'SectionID' => 'Kelompok Kelas'
];

$error = null;

// Ambil data sebelumnya dari session
$previousData = $_SESSION['prediction_data'] ?? [];

// Proses penyimpanan Halaman 1
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];

    foreach ($fields as $key => $options) {
        $value = trim($_POST[$key] ?? '');

        if (!in_array($value, $options, true)) {
            $error = 'Pilihan ' . $fieldLabels[$key] . ' tidak valid.';
            break;
        }

        $data[$key] = $value;
    }

    if (!$error) {
        // Simpan enam fitur ke session
        $_SESSION['prediction_data'] = array_merge(
            $_SESSION['prediction_data'] ?? [],
            $data
        );

        header('Location: predict_manual_2.php');
        exit;
    }

    // Pertahankan input ketika validasi gagal
    $previousData = array_merge($previousData, $_POST);
}

// Fungsi pilihan dropdown
function selectedValue($key, $value, $previousData) {
    return (($previousData[$key] ?? '') === $value)
        ? 'selected'
        : '';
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

.progress-step.active .step-label {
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
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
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

/* BUTTON */

.btn-next {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: none;
    border-radius: 12px;
    padding: 15px;
    margin-top: 25px;
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #0f172a;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .5px;
    cursor: pointer;
    transition: .25s ease;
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

    .form-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 480px) {
    .form-grid {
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

    <div class="prediction-heading">
        <span class="eyebrow">
            <i class="bi bi-cpu me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Prediksi Hasil Belajar</h1>

        <p>
            Lengkapi informasi dasar siswa untuk memulai proses
            klasifikasi hasil belajar menggunakan model Machine Learning.
        </p>
    </div>

    <!-- PROGRESS -->
    <div class="progress-wrapper">
        <div class="progress-steps">

            <div class="progress-step active">
                <div class="step-number">1</div>
                <div class="step-label">Informasi Siswa</div>
            </div>

            <div class="progress-step">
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

        <section class="form-section">

            <div class="section-title">
                <div class="section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h3>Informasi Siswa</h3>
                    <p>Masukkan informasi dasar mengenai siswa</p>
                </div>
            </div>

            <div class="form-grid">

                <?php foreach ($fields as $key => $options): ?>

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

                            <?php foreach ($options as $value): ?>

                                <option
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= selectedValue($key, $value, $previousData) ?>>

                                    <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <div class="info-box">
            <i class="bi bi-info-circle-fill"></i>

            <div>
                <strong style="color:#7dd3fc;">Informasi pengisian</strong><br>
                Pastikan seluruh informasi siswa sudah sesuai.
                Data akan digunakan bersama informasi akademik dan
                aktivitas belajar pada tahap selanjutnya.
            </div>
        </div>

        <button type="submit" class="btn-next">
            Lanjutkan ke Informasi Akademik
            <i class="bi bi-arrow-right"></i>
        </button>

    </form>

</main>

<?php include 'components/footer.php'; ?>
