
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================================================
   CEK LOGIN
   ========================================================= */

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

/* =========================================================
   CEK DATA HALAMAN PERTAMA
   Jangan redirect otomatis jika data belum lengkap.
   ========================================================= */

$requiredStep1 = [
    'gender',
    'NationalITy',
    'PlaceofBirth',
    'StageID',
    'GradeID',
    'SectionID'
];

$predictionData = $_SESSION['prediction_data'] ?? [];
$missingFields = [];

foreach ($requiredStep1 as $field) {
    if (
        !isset($predictionData[$field]) ||
        trim((string) $predictionData[$field]) === ''
    ) {
        $missingFields[] = $field;
    }
}

/* =========================================================
   PILIHAN DATA HALAMAN KEDUA
   ========================================================= */

$fields = [
    'Topic' => [
        'label' => 'Topik Pelajaran',
        'description' => 'Pilih mata pelajaran yang sedang dipelajari.',
        'options' => [
            'Arabic',
            'Biology',
            'Chemistry',
            'English',
            'French',
            'Geology',
            'History',
            'IT',
            'Math',
            'Quran',
            'Science',
            'Spanish'
        ]
    ],

    'Semester' => [
        'label' => 'Semester',
        'description' => 'Pilih semester pembelajaran.',
        'options' => ['F', 'S']
    ],

    'Relation' => [
        'label' => 'Hubungan dengan Orang Tua',
        'description' => 'Pilih anggota keluarga yang bertanggung jawab terhadap siswa.',
        'options' => ['Father', 'Mum']
    ],

    'ParentAnsweringSurvey' => [
        'label' => 'Pengisian Survei Orang Tua',
        'description' => 'Apakah orang tua siswa mengisi survei yang diberikan?',
        'options' => ['Yes', 'No']
    ],

    'ParentschoolSatisfaction' => [
        'label' => 'Kepuasan Orang Tua terhadap Sekolah',
        'description' => 'Pilih tingkat kepuasan orang tua terhadap sekolah.',
        'options' => ['Good', 'Bad']
    ],

    'StudentAbsenceDays' => [
        'label' => 'Jumlah Ketidakhadiran Siswa',
        'description' => 'Pilih kategori jumlah hari ketidakhadiran siswa.',
        'options' => ['Under-7', 'Above-7']
    ]
];

/* =========================================================
   PROSES FORM
   ========================================================= */

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($missingFields)) {

    $submittedData = [];

    foreach ($fields as $fieldName => $fieldInfo) {

        $value = trim($_POST[$fieldName] ?? '');

        if ($value === '') {
            $errors[] = $fieldInfo['label'] . ' wajib dipilih.';
            continue;
        }

        if (!in_array($value, $fieldInfo['options'], true)) {
            $errors[] = 'Pilihan ' . $fieldInfo['label'] . ' tidak valid.';
            continue;
        }

        $submittedData[$fieldName] = $value;
    }

    if (empty($errors)) {

        // Gabungkan data halaman pertama dan halaman kedua.
        $_SESSION['prediction_data'] = array_merge(
            $_SESSION['prediction_data'],
            $submittedData
        );

        // Lanjutkan ke halaman ketiga.
        header('Location: predict_manual_3.php');
        exit;
    }
}

include 'components/header.php';
?>

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    important: '#tailwind-scope',
    corePlugins: {
        preflight: false
    }
};
</script>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div id="tailwind-scope" class="min-h-screen py-16 px-5"
     style="font-family:'Plus Jakarta Sans',sans-serif; background:#0b1535;">

    <div class="max-w-4xl mx-auto">

        <!-- HEADER -->
        <div class="text-center mb-10">

            <span class="inline-block px-4 py-2 rounded-full text-xs font-bold tracking-widest uppercase mb-5"
                  style="color:#7dd3fc;background:rgba(14,165,233,.12);border:1px solid rgba(125,211,252,.25);">
                Academic Performance Prediction
            </span>

            <h1 class="text-3xl md:text-4xl font-black text-white mb-4">
                Informasi Akademik Siswa
            </h1>

            <p class="text-sm md:text-base leading-relaxed max-w-2xl mx-auto"
               style="color:#b8c7df;">
                Lengkapi informasi akademik dan keterlibatan orang tua
                untuk melanjutkan proses prediksi performa akademik siswa.
            </p>

        </div>

        <!-- PROGRESS -->
        <div class="rounded-2xl p-6 mb-8"
             style="background:rgba(255,255,255,.06);border:1px solid rgba(148,190,255,.18);">

            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-sky-300">TAHAP 2 DARI 3</span>
                <span class="text-xs text-slate-400">Informasi Akademik</span>
            </div>

            <div class="flex gap-2">
                <div class="h-2 flex-1 rounded-full bg-sky-400"></div>
                <div class="h-2 flex-1 rounded-full bg-sky-400"></div>
                <div class="h-2 flex-1 rounded-full bg-slate-700"></div>
            </div>

        </div>

        <?php if (!empty($missingFields)): ?>

            <!-- DATA HALAMAN PERTAMA BELUM LENGKAP -->
            <div class="rounded-2xl p-7 text-center"
                 style="background:rgba(245,158,11,.09);border:1px solid rgba(251,191,36,.3);">

                <div class="text-4xl mb-4">⚠️</div>

                <h2 class="text-xl font-bold text-white mb-3">
                    Data Tahap Pertama Belum Lengkap
                </h2>

                <p class="text-sm leading-relaxed mb-5"
                   style="color:#cbd5e1;">
                    Kamu perlu melengkapi informasi dasar siswa pada tahap pertama
                    sebelum melanjutkan ke tahap berikutnya.
                </p>

                <a href="predict_manual.php"
                   class="inline-block px-6 py-3 rounded-xl font-bold text-sm text-white"
                   style="background:linear-gradient(110deg,#0ea5e9,#6366f1);">
                    Kembali ke Tahap Pertama
                </a>

            </div>

        <?php else: ?>

            <!-- FORM -->
            <form method="POST" action="predict_manual_2.php"
                  class="rounded-3xl p-6 md:p-10"
                  style="background:rgba(255,255,255,.065);border:1px solid rgba(148,190,255,.2);">

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-white mb-2">
                        Informasi Akademik dan Orang Tua
                    </h2>

                    <p class="text-sm" style="color:#b8c7df;">
                        Isi seluruh informasi berikut sesuai dengan kondisi siswa.
                    </p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="rounded-xl p-4 mb-6"
                         style="background:rgba(239,68,68,.12);border:1px solid rgba(248,113,113,.3);">

                        <?php foreach ($errors as $error): ?>
                            <p class="text-sm text-red-300 mb-1">
                                <?= htmlspecialchars($error); ?>
                            </p>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <?php foreach ($fields as $fieldName => $fieldInfo): ?>

                        <div class="field-group">

                            <label for="<?= htmlspecialchars($fieldName); ?>"
                                   class="block text-sm font-bold text-white mb-2">

                                <?= htmlspecialchars($fieldInfo['label']); ?>

                                <span class="text-sky-400">*</span>

                            </label>

                            <p class="text-xs mb-3" style="color:#94a3b8;">
                                <?= htmlspecialchars($fieldInfo['description']); ?>
                            </p>

                            <select
                                name="<?= htmlspecialchars($fieldName); ?>"
                                id="<?= htmlspecialchars($fieldName); ?>"
                                required
                                class="w-full px-4 py-3 rounded-xl text-sm outline-none"
                                style="background:#172b61;color:#fff;border:1px solid rgba(148,190,255,.25);">

                                <option value="">-- Pilih <?= htmlspecialchars($fieldInfo['label']); ?> --</option>

                                <?php foreach ($fieldInfo['options'] as $option): ?>

                                    <option
                                        value="<?= htmlspecialchars($option); ?>"
                                        <?= (
                                            ($_POST[$fieldName] ?? $_SESSION['prediction_data'][$fieldName] ?? '') === $option
                                        ) ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($option); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    <?php endforeach; ?>

                </div>

                <!-- BUTTON -->
                <div class="flex flex-col sm:flex-row justify-between gap-4 mt-10 pt-7"
                     style="border-top:1px solid rgba(148,163,184,.2);">

                    <a href="predict_manual.php"
                       class="text-center px-6 py-3 rounded-xl text-sm font-bold"
                       style="color:#cbd5e1;background:rgba(255,255,255,.08);border:1px solid rgba(148,163,184,.2);">

                        ← Kembali
                    </a>

                    <button type="submit"
                            class="px-7 py-3 rounded-xl text-sm font-bold text-white"
                            style="background:linear-gradient(110deg,#0ea5e9,#6366f1);">

                        Lanjut ke Tahap 3 →
                    </button>

                </div>

            </form>

        <?php endif; ?>

    </div>

</div>

<style>
#tailwind-scope {
    width: 100%;
    overflow: hidden;
}

#tailwind-scope select {
    cursor: pointer;
    transition: .2s ease;
}

#tailwind-scope select:focus {
    border-color: #38bdf8 !important;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
}

#tailwind-scope select option {
    background: #172b61;
    color: #fff;
}

#tailwind-scope button {
    cursor: pointer;
    transition: .3s ease;
}

#tailwind-scope button:hover,
#tailwind-scope a:hover {
    filter: brightness(1.12);
    transform: translateY(-2px);
}

#tailwind-scope .field-group {
    min-width: 0;
}
</style>

<?php include 'components/footer.php'; ?>
