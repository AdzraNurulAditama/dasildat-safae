

<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Pilihan kategori berdasarkan dataset xAPI-Edu-Data
// (nilai asli dipertahankan agar cocok dengan model ML)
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
    'gender'       => 'Jenis Kelamin',
    'NationalITy'  => 'Kewarganegaraan',
    'PlaceofBirth' => 'Tempat Lahir',
    'StageID'      => 'Jenjang Pendidikan',
    'GradeID'      => 'Tingkat Kelas',
    'SectionID'    => 'Kelompok Kelas'
];

// Teks yang ditampilkan ke pengguna (nilai yang dikirim tetap kode asli)
$countryNames = [
    'KW' => 'Kuwait', 'KuwaIT' => 'Kuwait', 'lebanon' => 'Lebanon',
    'Egypt' => 'Mesir', 'SaudiArabia' => 'Arab Saudi',
    'USA' => 'Amerika Serikat', 'Jordan' => 'Yordania',
    'venzuela' => 'Venezuela', 'Iran' => 'Iran', 'Tunis' => 'Tunisia',
    'Morocco' => 'Maroko', 'Syria' => 'Suriah', 'Palestine' => 'Palestina',
    'Iraq' => 'Irak', 'Lybia' => 'Libya'
];

$displayLabels = [
    'gender' => [
        'M' => 'Laki-laki',
        'F' => 'Perempuan'
    ],
    'NationalITy'  => $countryNames,
    'PlaceofBirth' => $countryNames,
    'StageID' => [
        'lowerlevel'   => 'Tingkat dasar (Lower Level)',
        'MiddleSchool' => 'Menengah pertama (Middle School)',
        'HighSchool'   => 'Menengah atas (High School)'
    ],
    'GradeID' => [],
    'SectionID' => [
        'A' => 'Kelompok A',
        'B' => 'Kelompok B',
        'C' => 'Kelompok C'
    ]
];

foreach ($fields['GradeID'] as $g) {
    $displayLabels['GradeID'][$g] = 'Kelas ' . (int) substr($g, 2) . ' (' . $g . ')';
}

// Penjelasan kode gender
$genderInfo = [
    'M' => ['title' => 'Laki-laki', 'meaning' => 'M = Male'],
    'F' => ['title' => 'Perempuan', 'meaning' => 'F = Female']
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

function selectedValue($key, $value, $previousData) {
    return (($previousData[$key] ?? '') === $value) ? 'selected' : '';
}

function checkedValue($key, $value, $previousData) {
    return (($previousData[$key] ?? '') === $value) ? 'checked' : '';
}

function pmEsc($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function pmLabel($key, $value, $displayLabels) {
    return $displayLabels[$key][$value] ?? $value;
}

include 'components/header.php';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body { background: #f3f7f7 !important; }

.pm {
    --pm-ink: #0f2027;
    --pm-surface: #ffffff;
    --pm-surface-2: #f6f9f9;
    --pm-line: #d5e1e2;
    --pm-chalk: #0f2027;
    --pm-muted: #50676d;
    --pm-amber: #f5b942;
    --pm-mint: #12806a;
    --pm-danger: #b3261e;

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

.pm-head p {
    margin: 0;
    font-size: 15px;
    line-height: 1.7;
    color: var(--pm-muted);
}

/* ---------- Layout dua kolom ---------- */

.pm-layout {
    display: grid;
    grid-template-columns: 330px minmax(0, 1fr);
    gap: 28px;
    align-items: start;
}

.pm-aside {
    position: sticky;
    top: 24px;
    display: grid;
    gap: 22px;
}

/* ---------- Langkah (urutan nyata, jadi bernomor) ---------- */

.pm-steps {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 0;
}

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

.pm-steps .is-current .pm-step-dot {
    background: var(--pm-amber);
    border-color: var(--pm-amber);
    color: var(--pm-ink);
}

.pm-step-text strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--pm-muted);
    line-height: 32px;
}

.pm-step-text span {
    display: block;
    font-size: 12px;
    color: var(--pm-muted);
    margin-top: -4px;
    opacity: .8;
}

.pm-steps .is-current .pm-step-text strong { color: var(--pm-chalk); }

/* ---------- Kartu siswa (pratinjau langsung) ---------- */

.pm-idcard {
    background: #ffffff;
    border: 1px solid var(--pm-line);
    color: var(--pm-ink);
    border-radius: 18px;
    padding: 20px 20px 18px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 22px 40px -22px rgba(15, 32, 39, .25);
}

.pm-idcard::before {
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 8px;
    background: var(--pm-amber);
}

.pm-idcard-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 6px 0 14px;
}

.pm-idcard-top h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.pm-count {
    font-size: 12px;
    font-weight: 700;
    background: var(--pm-ink);
    color: #ffffff;
    border-radius: 999px;
    padding: 4px 10px;
}

.pm-idcard dl { margin: 0; display: grid; gap: 0; }

.pm-idcard dl > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 0;
    border-top: 1px dashed rgba(15, 32, 39, .28);
    font-size: 13px;
}

.pm-idcard dt { color: rgba(15, 32, 39, .62); font-weight: 500; }

.pm-idcard dd {
    margin: 0;
    font-weight: 700;
    text-align: right;
}

.pm-idcard dd.is-empty { color: rgba(15, 32, 39, .35); font-weight: 500; }

.pm-bar {
    margin-top: 14px;
    height: 6px;
    border-radius: 6px;
    background: rgba(15, 32, 39, .14);
    overflow: hidden;
}

.pm-bar span {
    display: block;
    height: 100%;
    width: 0;
    background: var(--pm-ink);
    transition: width .3s ease;
}

/* ---------- Formulir ---------- */

.pm-form {
    background: var(--pm-surface);
    border: 1px solid var(--pm-line);
    border-radius: 20px;
    padding: 8px 30px 30px;
}

.pm-group {
    border: 0;
    margin: 0;
    padding: 26px 0;
    min-width: 0;
}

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

.pm-group-desc {
    clear: both;
    margin: 0 0 20px;
    font-size: 13.5px;
    color: var(--pm-muted);
    line-height: 1.6;
}

/* Pilihan gender */

.pm-gender {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.pm-tile { position: relative; display: block; cursor: pointer; }

.pm-tile input {
    position: absolute;
    opacity: 0;
    inset: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    cursor: pointer;
}

.pm-tile-body {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 18px;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 14px;
    transition: border-color .2s, background .2s;
}

.pm-tile:hover .pm-tile-body { border-color: #8fb0b5; }

.pm-tile-mark {
    flex: 0 0 52px;
    height: 52px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 26px;
    background: #fdf0d0;
    color: #855600;
    transition: background .2s, color .2s;
}

.pm-tile-text strong { display: block; font-size: 16px; font-weight: 700; }

.pm-tile-text small { display: block; margin-top: 2px; font-size: 13px; color: var(--pm-muted); }

.pm-tile input:checked + .pm-tile-body {
    border-color: var(--pm-amber);
    background: rgba(245, 185, 66, .14);
}

.pm-tile input:checked + .pm-tile-body .pm-tile-mark {
    background: var(--pm-amber);
    color: var(--pm-ink);
}

.pm-tile input:focus-visible + .pm-tile-body {
    outline: 3px solid var(--pm-mint);
    outline-offset: 2px;
}

.pm-note {
    margin: 14px 0 0;
    font-size: 13px;
    line-height: 1.6;
    color: var(--pm-muted);
}

.pm-note b { color: var(--pm-chalk); font-weight: 600; }

/* Dropdown */

.pm-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.pm-grid.three { grid-template-columns: repeat(3, minmax(0, 1fr)); }

.pm-field { min-width: 0; }

.pm-field label {
    display: block;
    margin-bottom: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--pm-chalk);
}

.pm-field select {
    width: 100%;
    height: 48px;
    padding: 0 40px 0 14px;
    background-color: var(--pm-surface-2);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%2350676d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    border: 2px solid var(--pm-line);
    border-radius: 12px;
    color: var(--pm-chalk);
    font-family: inherit;
    font-size: 14px;
    appearance: none;
    -webkit-appearance: none;
    cursor: pointer;
    transition: border-color .2s;
}

.pm-field select:hover { border-color: #8fb0b5; }

.pm-field select:focus-visible {
    outline: 3px solid var(--pm-mint);
    outline-offset: 2px;
    border-color: var(--pm-mint);
}

.pm-field select option { background: var(--pm-surface); color: var(--pm-chalk); }

.pm-hint {
    margin: 7px 0 0;
    font-size: 12px;
    line-height: 1.5;
    color: var(--pm-muted);
}

/* Error */

.pm-error {
    margin: 22px 0 0;
    padding: 14px 16px;
    border-radius: 12px;
    background: #fdecea;
    border: 1px solid #f2b8b5;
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

.pm-submit p { margin: 0; font-size: 13px; color: var(--pm-muted); max-width: 340px; line-height: 1.5; }

.pm-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 26px;
    border: 0;
    border-radius: 12px;
    background: var(--pm-amber);
    color: var(--pm-ink);
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s, transform .15s;
}

.pm-btn:hover { background: #ffc965; }
.pm-btn:active { transform: translateY(1px); }

.pm-btn:focus-visible {
    outline: 3px solid var(--pm-mint);
    outline-offset: 3px;
}

/* ---------- Responsif ---------- */

@media (max-width: 960px) {
    .pm-layout { grid-template-columns: 1fr; }
    .pm-aside { position: static; }
    .pm-idcard { display: none; }

    .pm-steps { grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .pm-steps li { flex-direction: column; align-items: flex-start; gap: 8px; padding-bottom: 0; }
    .pm-steps li::before { display: none; }
    .pm-step-text strong { line-height: 1.3; font-size: 13px; }
    .pm-step-text span { display: none; }
}

@media (max-width: 720px) {
    .pm-form { padding: 4px 18px 24px; }
    .pm-grid.three { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 520px) {
    .pm { margin-top: 26px; padding: 0 16px; }
    .pm-gender, .pm-grid, .pm-grid.three { grid-template-columns: 1fr; }
    .pm-btn { width: 100%; justify-content: center; }
    .pm-submit p { max-width: none; }
}

@media (prefers-reduced-motion: reduce) {
    .pm * { transition: none !important; }
}
</style>

<main class="pm">

    <header class="pm-head">
        <h1>Prediksi hasil belajar siswa</h1>
        <p>
            Isi data dasar siswa. Bersama informasi akademik dan aktivitas belajar
            di langkah berikutnya, data ini dipakai model untuk memprediksi hasil belajar.
        </p>
    </header>

    <div class="pm-layout">

        <aside class="pm-aside" aria-label="Ringkasan dan langkah">

            <ol class="pm-steps">
                <li class="is-current" aria-current="step">
                    <span class="pm-step-dot">1</span>
                    <span class="pm-step-text">
                        <strong>Informasi siswa</strong>
                        <span>Identitas dan posisi kelas</span>
                    </span>
                </li>
                <li>
                    <span class="pm-step-dot">2</span>
                    <span class="pm-step-text">
                        <strong>Informasi akademik</strong>
                        <span>Mata pelajaran dan kehadiran</span>
                    </span>
                </li>
                <li>
                    <span class="pm-step-dot">3</span>
                    <span class="pm-step-text">
                        <strong>Aktivitas belajar</strong>
                        <span>Keterlibatan di kelas</span>
                    </span>
                </li>
            </ol>

            <div class="pm-idcard" aria-live="polite">
                <div class="pm-idcard-top">
                    <h2>Kartu siswa</h2>
                    <span class="pm-count" id="pmCount">0 dari 6</span>
                </div>

                <dl>
                    <?php foreach ($fieldLabels as $key => $label): ?>
                        <div>
                            <dt><?= pmEsc($label) ?></dt>
                            <dd class="is-empty" data-preview="<?= pmEsc($key) ?>">Belum dipilih</dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <div class="pm-bar"><span id="pmBar"></span></div>
            </div>

        </aside>

        <form method="POST" class="pm-form" id="pmForm">

            <?php if ($error): ?>
                <div class="pm-error" role="alert"><?= pmEsc($error) ?></div>
            <?php endif; ?>

            <!-- Identitas -->
            <fieldset class="pm-group">
                <legend>Identitas siswa</legend>
                <p class="pm-group-desc">Data pribadi siswa sesuai catatan sekolah.</p>

                <div class="pm-field" style="margin-bottom:22px;">
                    <label id="genderLabel"><?= pmEsc($fieldLabels['gender']) ?></label>

                    <div class="pm-gender" role="radiogroup" aria-labelledby="genderLabel">
                        <?php foreach ($fields['gender'] as $code): ?>
                            <label class="pm-tile">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="<?= pmEsc($code) ?>"
                                    data-text="<?= pmEsc($genderInfo[$code]['title']) ?>"
                                    <?= checkedValue('gender', $code, $previousData) ?>
                                    required>
                                <span class="pm-tile-body">
                                    <span class="pm-tile-mark" aria-hidden="true"><?= pmEsc($code) ?></span>
                                    <span class="pm-tile-text">
                                        <strong><?= pmEsc($genderInfo[$code]['title']) ?></strong>
                                        <small><?= pmEsc($genderInfo[$code]['meaning']) ?></small>
                                    </span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <p class="pm-note">
                        Kode pada dataset: <b>M</b> berarti <i>Male</i> (laki-laki),
                        <b>F</b> berarti <i>Female</i> (perempuan).
                    </p>
                </div>

                <div class="pm-grid">
                    <?php foreach (['NationalITy', 'PlaceofBirth'] as $key): ?>
                        <div class="pm-field">
                            <label for="<?= pmEsc($key) ?>"><?= pmEsc($fieldLabels[$key]) ?></label>
                            <select name="<?= pmEsc($key) ?>" id="<?= pmEsc($key) ?>" required>
                                <option value="">Pilih <?= pmEsc(strtolower($fieldLabels[$key])) ?></option>
                                <?php foreach ($fields[$key] as $value): ?>
                                    <option
                                        value="<?= pmEsc($value) ?>"
                                        <?= selectedValue($key, $value, $previousData) ?>>
                                        <?= pmEsc(pmLabel($key, $value, $displayLabels)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <!-- Posisi sekolah -->
            <fieldset class="pm-group">
                <legend>Posisi di sekolah</legend>
                <p class="pm-group-desc">Jenjang, kelas, dan kelompok tempat siswa belajar.</p>

                <div class="pm-grid three">
                    <?php
                    $hints = [
                        'StageID'   => 'Tingkat sekolah siswa saat ini.',
                        'GradeID'   => 'Kode G-xx menunjukkan nomor kelas.',
                        'SectionID' => 'Rombongan belajar di kelas yang sama.'
                    ];
                    foreach (['StageID', 'GradeID', 'SectionID'] as $key):
                    ?>
                        <div class="pm-field">
                            <label for="<?= pmEsc($key) ?>"><?= pmEsc($fieldLabels[$key]) ?></label>
                            <select name="<?= pmEsc($key) ?>" id="<?= pmEsc($key) ?>" required>
                                <option value="">Pilih <?= pmEsc(strtolower($fieldLabels[$key])) ?></option>
                                <?php foreach ($fields[$key] as $value): ?>
                                    <option
                                        value="<?= pmEsc($value) ?>"
                                        <?= selectedValue($key, $value, $previousData) ?>>
                                        <?= pmEsc(pmLabel($key, $value, $displayLabels)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="pm-hint"><?= pmEsc($hints[$key]) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="pm-submit">
                <p>Semua isian wajib diisi. Data bisa diubah lagi sebelum prediksi dijalankan.</p>
                <button type="submit" class="pm-btn">Lanjut ke informasi akademik</button>
            </div>

        </form>

    </div>
</main>

<script>
(function () {
    var form  = document.getElementById('pmForm');
    var count = document.getElementById('pmCount');
    var bar   = document.getElementById('pmBar');
    var keys  = ['gender', 'NationalITy', 'PlaceofBirth', 'StageID', 'GradeID', 'SectionID'];

    function textFor(key) {
        if (key === 'gender') {
            var r = form.querySelector('input[name="gender"]:checked');
            return r ? r.getAttribute('data-text') + ' (' + r.value + ')' : '';
        }
        var s = form.elements[key];
        if (!s || !s.value) return '';
        return s.options[s.selectedIndex].text.trim();
    }

    function refresh() {
        var filled = 0;

        keys.forEach(function (key) {
            var target = document.querySelector('[data-preview="' + key + '"]');
            var text = textFor(key);

            if (!target) return;

            if (text) {
                target.textContent = text;
                target.classList.remove('is-empty');
                filled++;
            } else {
                target.textContent = 'Belum dipilih';
                target.classList.add('is-empty');
            }
        });

        count.textContent = filled + ' dari ' + keys.length;
        bar.style.width = (filled / keys.length * 100) + '%';
    }

    form.addEventListener('change', refresh);
    refresh();
})();
</script>

<?php include 'components/footer.php'; ?>