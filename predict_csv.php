<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?message=Silakan login terlebih dahulu.');
    exit;
}

require_once __DIR__ . '/config/database.php';
include __DIR__ . '/components/header.php';

// ============================================================
// 1. FITUR DATASET XAPI-EDU-DATA
// ============================================================

$features = [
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

// Model yang digunakan
$model = 'SVM';

$result = [];
$error = null;

// ============================================================
// 2. PROSES UPLOAD DAN PREDIKSI CSV
// ============================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['predict_csv'])) {

    if (
        !isset($_FILES['csv_file']) ||
        $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = 'Upload gagal. Pastikan file CSV sudah dipilih.';
    } else {

        $originalName = $_FILES['csv_file']['name'];
        $tmpName = $_FILES['csv_file']['tmp_name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($extension !== 'csv') {
            $error = 'Format file harus CSV.';
        } elseif ($_FILES['csv_file']['size'] > 10 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 10 MB.';
        } else {

            $uploadDir = __DIR__ . '/uploads';

            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                $error = 'Folder uploads tidak dapat dibuat.';
            } else {

                $safeName = preg_replace(
                    '/[^a-zA-Z0-9._-]/',
                    '_',
                    basename($originalName)
                );

                $uploadPath = $uploadDir . '/' .
                    uniqid('education_', true) . '_' . $safeName;

                if (!move_uploaded_file($tmpName, $uploadPath)) {
                    $error = 'File gagal dipindahkan ke folder uploads.';
                } else {

                    // Jalankan predict.py menggunakan model SVM
                    $command = 'py '
                        . escapeshellarg(__DIR__ . '/predict.py') . ' '
                        . escapeshellarg($model) . ' '
                        . escapeshellarg($uploadPath) . ' 2>&1';

                    $output = shell_exec($command);

                    @unlink($uploadPath);

                    $decoded = json_decode(trim((string)$output), true);

                    if (!is_array($decoded)) {
                        $error = 'Output Python tidak valid. Periksa predict.py dan model SVM.';
                    } elseif (isset($decoded['error'])) {
                        $error = 'Prediksi gagal: ' . $decoded['error'];
                    } elseif (!array_is_list($decoded)) {
                        $error = 'Format hasil prediksi tidak sesuai.';
                    } elseif (count($decoded) === 0) {
                        $error = 'Dataset tidak memiliki baris untuk diprediksi.';
                    } else {

                        // ====================================================
                        // 3. SIMPAN HASIL PREDIKSI KE DATABASE
                        // ====================================================

                        $userId = (int) $_SESSION['user_id'];

                        $insert = mysqli_prepare(
                            $conn,
                            'INSERT INTO education_history
                            (user_id, features_json, prediction_result, confidence, algorithm)
                            VALUES (?, ?, ?, ?, ?)'
                        );

                        if (!$insert) {
                            $error = 'Gagal menyiapkan penyimpanan database: '
                                . mysqli_error($conn);
                        } else {

                            mysqli_begin_transaction($conn);
                            $saved = true;

                            foreach ($decoded as $row) {

                                $prediction = strtoupper(
                                    trim((string)($row['prediction'] ?? ''))
                                );

                                if (!in_array($prediction, ['H', 'M', 'L'], true)) {
                                    $saved = false;
                                    $error = 'Ada hasil prediksi dengan kelas yang tidak dikenal.';
                                    break;
                                }

                                $featureData = [];

                                foreach ($features as $feature) {
                                    $featureData[$feature] =
                                        $row['data'][$feature] ?? null;
                                }

                                $featuresJson = json_encode(
                                    $featureData,
                                    JSON_UNESCAPED_UNICODE
                                );

                                $confidence = (
                                    isset($row['confidence']) &&
                                    is_numeric($row['confidence'])
                                ) ? (float)$row['confidence'] : null;

                                mysqli_stmt_bind_param(
                                    $insert,
                                    'issds',
                                    $userId,
                                    $featuresJson,
                                    $prediction,
                                    $confidence,
                                    $model
                                );

                                if (!mysqli_stmt_execute($insert)) {
                                    $saved = false;
                                    $error = 'Gagal menyimpan hasil prediksi: '
                                        . mysqli_stmt_error($insert);
                                    break;
                                }

                                $result[] = [
                                    'prediction' => $prediction,
                                    'confidence' => $confidence
                                ];
                            }

                            mysqli_stmt_close($insert);

                            if ($saved) {
                                mysqli_commit($conn);
                            } else {
                                mysqli_rollback($conn);
                                $result = [];
                            }
                        }
                    }
                }
            }
        }
    }
}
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

<div id="tailwind-scope"
     class="text-slate-900 antialiased"
     style="margin-top:200px;display:block;clear:both;font-family:Arial,sans-serif;">

    <div class="max-w-5xl mx-auto px-4 pb-24">

        <div class="text-center mb-10">

            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-xs font-semibold tracking-widest text-blue-600 uppercase mb-5">
                Academic Performance Prediction
            </span>

            <h1 class="text-4xl md:text-5xl font-black tracking-tight mb-4 text-blue-700">
                Dataset Prediction
            </h1>

            <p class="text-slate-600 text-sm md:text-base max-w-xl mx-auto">
                Upload dataset siswa dalam format CSV untuk memprediksi
                kategori performa akademik menggunakan algoritma
                Support Vector Machine (SVM).
            </p>

        </div>

        <?php if ($error): ?>
            <div class="mb-8 p-5 rounded-2xl border border-red-200 bg-red-50 text-red-700 text-sm">
                ⚠️ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- FORM UPLOAD -->
            <div class="lg:col-span-5">

                <div class="border border-slate-200 rounded-3xl p-6 shadow-lg bg-white">

                    <form method="POST" enctype="multipart/form-data" class="space-y-6">

                        <div>
                            <label class="text-xs font-bold uppercase tracking-wider text-blue-600 block mb-2">
                                Algoritma Prediksi
                            </label>

                            <div class="w-full bg-blue-50 border border-blue-200 rounded-xl px-4 py-4 text-sm font-bold text-blue-700">
                                Support Vector Machine (SVM)
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold uppercase tracking-wider text-blue-600 block mb-2">
                                Upload Dataset
                            </label>

                            <input
                                type="file"
                                name="csv_file"
                                accept=".csv"
                                required
                                class="w-full border border-dashed border-slate-300 rounded-xl p-5 bg-slate-50"
                            >

                            <p class="text-xs text-slate-500 mt-2">
                                Format CSV. Maksimal 10 MB.
                            </p>
                        </div>

                        <button
                            type="submit"
                            name="predict_csv"
                            class="w-full h-14 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700"
                        >
                            Prediksi Dataset dengan SVM
                        </button>

                        <?php if (!empty($result)): ?>
                            <a
                                href="history.php"
                                class="block text-center p-3 rounded-xl border border-blue-200 bg-blue-50 text-blue-700 font-semibold"
                            >
                                Lihat Riwayat Prediksi
                            </a>
                        <?php endif; ?>

                        <a
                            href="template/template_dataset.csv"
                            download
                            class="block text-center p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 font-semibold"
                        >
                            Download Template Dataset
                        </a>

                    </form>

                </div>
            </div>

            <!-- HASIL PREDIKSI -->
            <div class="lg:col-span-7">

                <div class="border border-slate-200 rounded-3xl p-6 shadow-lg bg-white">

                    <h3 class="text-base font-bold mb-5 border-b border-slate-100 pb-4">
                        Hasil Prediksi
                    </h3>

                    <?php if (!empty($result)): ?>

                        <p class="text-sm text-slate-600 mb-3">
                            Berhasil memprediksi <?= count($result) ?> baris
                            menggunakan model SVM.
                        </p>

                        <div class="overflow-x-auto rounded-xl border border-slate-200">

                            <table class="w-full border-collapse text-left text-sm">

                                <thead class="bg-slate-50 text-blue-700">
                                    <tr>
                                        <th class="px-4 py-3">No.</th>
                                        <th class="px-4 py-3">Predicted Class</th>
                                        <th class="px-4 py-3 text-right">Confidence</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100">

                                    <?php foreach ($result as $index => $row): ?>

                                        <?php
                                        $class = $row['prediction'];

                                        $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';

                                        if ($class === 'H') {
                                            $badge = 'bg-red-50 text-red-700 border-red-200';
                                        } elseif ($class === 'M') {
                                            $badge = 'bg-amber-50 text-amber-700 border-amber-200';
                                        }
                                        ?>

                                        <tr>
                                            <td class="px-4 py-3">
                                                <?= $index + 1 ?>
                                            </td>

                                            <td class="px-4 py-3">
                                                <span class="inline-block px-3 py-1 rounded-full border <?= $badge ?>">
                                                    <?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </td>

                                            <td class="px-4 py-3 text-right">
                                                <?= $row['confidence'] !== null
                                                    ? htmlspecialchars((string)$row['confidence'], ENT_QUOTES, 'UTF-8') . '%'
                                                    : 'N/A' ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <p class="text-xs text-slate-500 mt-4">
                            Keterangan: L = Low, M = Medium, H = High.
                        </p>

                    <?php else: ?>

                        <div class="text-center border border-dashed border-slate-200 rounded-xl p-10 bg-slate-50 text-slate-500">
                            Hasil prediksi akan muncul di sini setelah dataset diproses.
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>
