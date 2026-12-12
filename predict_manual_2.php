
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['new'])) {
    unset($_SESSION['prediction_data']);
}

if (!isset($_SESSION['prediction_data'])) {
    header('Location: predict_manual.php');
    exit;
}

include 'components/header.php';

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

$labels = [
    'Topic' => 'Mata Pelajaran',
    'Semester' => 'Semester',
    'Relation' => 'Hubungan Orang Tua',
    'ParentAnsweringSurvey' => 'Orang Tua Mengisi Survei',
    'ParentschoolSatisfaction' => 'Kepuasan Orang Tua terhadap Sekolah',
    'StudentAbsenceDays' => 'Jumlah Hari Ketidakhadiran'
];

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];

    foreach ($fields as $key => $options) {
        $value = $_POST[$key] ?? '';

        if (!in_array($value, $options, true)) {
            $error = 'Pilihan ' . $labels[$key] . ' tidak valid.';
            break;
        }

        $data[$key] = $value;
    }

    if (!$error) {
        $_SESSION['prediction_data'] = array_merge(
            $_SESSION['prediction_data'],
            $data
        );

        header('Location: predict_manual_3.php');
        exit;
    }
}

$previous = $_SESSION['prediction_data'];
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
    width: 66.66%;
    height: 100%;
    background: linear-gradient(90deg,#38bdf8,#818cf8);
    border-radius: 20px;
}
.prediction-card {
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
}
.form-group select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
}
.form-group select option {
    background: #172338;
}
.form-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 30px;
}
.btn-back,.btn-next {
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
.btn-next {
    color: #0f172a;
    background: linear-gradient(135deg,#38bdf8,#818cf8);
    border: none;
}
.btn-back:hover,.btn-next:hover {
    transform: translateY(-2px);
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
@media(max-width:600px) {
    .prediction-card { padding: 22px 17px; }
    .form-grid { grid-template-columns: 1fr; }
    .form-actions { flex-direction: column-reverse; }
    .btn-back,.btn-next { width: 100%; }
}
</style>

<main class="prediction-page">

    <div class="prediction-heading">
        <span class="eyebrow">
            <i class="bi bi-cpu me-1"></i>
            MACHINE LEARNING SYSTEM
        </span>

        <h1>Informasi Akademik</h1>

        <p>
            Lengkapi informasi mata pelajaran, semester, dan
            keterlibatan orang tua untuk melanjutkan proses
            prediksi hasil belajar siswa.
        </p>
    </div>

    <div class="progress-area">
        <div class="progress-label">
            <span>Step 2 of 3</span>
            <span>67% Completed</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="error-card">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="prediction-card">

        <div class="section-title">
            <div class="section-icon">
                <i class="bi bi-book"></i>
            </div>
            <div>
                <h3>Informasi Akademik</h3>
                <p>Informasi mata pelajaran dan semester siswa</p>
            </div>
        </div>

        <div class="form-grid">
            <?php foreach (['Topic','Semester'] as $key): ?>
                <div class="form-group">
                    <label><?= htmlspecialchars($labels[$key]) ?></label>
                    <select name="<?= $key ?>" required>
                        <option value="">Pilih <?= htmlspecialchars($labels[$key]) ?></option>
                        <?php foreach ($fields[$key] as $value): ?>
                            <option value="<?= htmlspecialchars($value) ?>"
                                <?= (($previous[$key] ?? '') === $value) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($value) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="section-title mt-5">
            <div class="section-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h3>Informasi Orang Tua</h3>
                <p>Informasi keterlibatan orang tua dalam pendidikan</p>
            </div>
        </div>

        <div class="form-grid">
            <?php foreach (
                ['Relation','ParentAnsweringSurvey','ParentschoolSatisfaction','StudentAbsenceDays']
                as $key
            ): ?>
                <div class="form-group">
                    <label><?= htmlspecialchars($labels[$key]) ?></label>
                    <select name="<?= $key ?>" required>
                        <option value="">Pilih <?= htmlspecialchars($labels[$key]) ?></option>
                        <?php foreach ($fields[$key] as $value): ?>
                            <option value="<?= htmlspecialchars($value) ?>"
                                <?= (($previous[$key] ?? '') === $value) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($value) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="form-actions">
            <a href="predict_manual.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="btn-next">
                Lanjutkan
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>

    </form>
</main>

<?php include 'components/footer.php'; ?>
