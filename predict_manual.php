<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'components/header.php';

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

    'SectionID' => ['A', 'B', 'C'],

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


$pred = null;
$decoded = null;
$raw = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];

    // Mengambil semua input kategori
    foreach ($fields as $key => $options) {
        $value = $_POST[$key] ?? '';

        if (!in_array($value, $options, true)) {
            $error = "Pilihan $key tidak valid.";
            break;
        }

        $data[$key] = $value;
    }

    // Mengambil dan memvalidasi input angka
    $numericFields = [
        'raisedhands' => ['min' => 0, 'max' => 100],
        'VisITedResources' => ['min' => 0, 'max' => 99],
        'AnnouncementsView' => ['min' => 0, 'max' => 98],
        'Discussion' => ['min' => 1, 'max' => 99]
    ];

    if (!$error) {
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
                $error = "Nilai $key harus antara "
                    . $range['min'] . " sampai " . $range['max'] . ".";
                break;
            }

            $data[$key] = $value;
        }
    }

    // Memvalidasi pilihan model
    $model = $_POST['model'] ?? 'DT';

    if (!in_array($model, ['DT', 'KNN', 'SVM'], true)) {
        $error = 'Model yang dipilih tidak valid.';
    }

    // Menjalankan Python jika input valid
    if (!$error) {
        $tmp = tempnam(sys_get_temp_dir(), 'edu_');

        if ($tmp === false) {
            $error = 'Gagal membuat file sementara.';
        } else {
            file_put_contents(
                $tmp,
                json_encode($data, JSON_UNESCAPED_UNICODE)
            );

            $script = __DIR__ . '/predict_manual.py';

            $cmd = 'python '
                . escapeshellarg($script) . ' '
                . escapeshellarg($model) . ' '
                . escapeshellarg($tmp) . ' 2>&1';

            $raw = shell_exec($cmd);
            @unlink($tmp);

            $decoded = json_decode(trim((string)$raw), true);

            if (!is_array($decoded)) {
                $error = 'Hasil dari Python tidak dapat dibaca. '
                    . 'Periksa konfigurasi Python.';
            } elseif (isset($decoded['error'])) {
                $error = 'Prediksi gagal: ' . $decoded['error'];
            } elseif (!isset($decoded['prediction'])) {
                $error = 'Python tidak mengembalikan hasil prediksi.';
            } else {
                $pred = $decoded['prediction'];
            }
        }
    }

    // Menyimpan hasil prediksi ke database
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
            }

            mysqli_stmt_close($stmt);
        }
    }
}

?>
<main style="max-width:900px;margin:130px auto 50px;padding:24px"><h1>Prediksi Hasil Belajar</h1>

<?php if ($error): ?>
    <div style="padding:12px;background:#fee2e2;color:#991b1b;margin-bottom:15px;border-radius:8px;">
        <?= htmlspecialchars($error) ?>
    </div>

<?php elseif ($pred !== null): ?>
    <div style="padding:15px;background:#dcfce7;color:#166534;margin-bottom:15px;border-radius:8px;">
        <h2>Prediksi kelas: <?= htmlspecialchars($pred) ?></h2>
        <p>
            Confidence:
            <?= htmlspecialchars((string)($decoded['confidence'] ?? 'N/A')) ?>%
        </p>
        <p>Hasil prediksi berhasil diproses.</p>
    </div>
<?php endif; ?>


<form method="post" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
<?php foreach($fields as $key=>$opts): ?><label><?=htmlspecialchars($key)?><select name="<?=htmlspecialchars($key)?>" required><?php foreach($opts as $v): ?><option><?=htmlspecialchars($v)?></option><?php endforeach?></select></label><?php endforeach; 


$numericFields = [
    'raisedhands' => ['min' => 0, 'max' => 100],
    'VisITedResources' => ['min' => 0, 'max' => 99],
    'AnnouncementsView' => ['min' => 0, 'max' => 98],
    'Discussion' => ['min' => 1, 'max' => 99]
];

foreach ($numericFields as $key => $range):
?>
<label>
    <?= htmlspecialchars($key) ?>
    <input
        type="number"
        name="<?= htmlspecialchars($key) ?>"
        min="<?= $range['min'] ?>"
        max="<?= $range['max'] ?>"
        value="<?= $range['min'] ?>"
        required
    >
</label>
<?php endforeach; ?>


<label>Model<select name="model"><option>DT</option><option>KNN</option><option>SVM</option></select></label><button>Prediksi Class</button></form></main>
<?php include 'components/footer.php'; ?>
