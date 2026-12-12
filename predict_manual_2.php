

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

// Nama mata pelajaran dalam Bahasa Indonesia (nilai yang dikirim tetap kode asli)
$topicNames = [
    'Arabic' => 'Bahasa Arab',
    'Biology' => 'Biologi',
    'Chemistry' => 'Kimia',
    'English' => 'Bahasa Inggris',
    'French' => 'Bahasa Prancis',
    'Geology' => 'Geologi',
    'History' => 'Sejarah',
    'IT' => 'Teknologi Informasi',
    'Math' => 'Matematika',
    'Quran' => "Al-Qur'an",
    'Science' => 'IPA',
    'Spanish' => 'Bahasa Spanyol'
];

// Penjelasan pilihan berbentuk kartu: [judul, keterangan kode]
$choiceInfo = [
    'Semester' => [
        'F' => ['Semester ganjil', 'F = First (pertama)'],
        'S' => ['Semester genap', 'S = Second (kedua)']
    ],
    'Relation' => [
        'Father' => ['Ayah', 'Father'],
        'Mum'    => ['Ibu', 'Mum']
    ],
    'ParentAnsweringSurvey' => [
        'Yes' => ['Ya', 'Sudah mengisi survei'],
        'No'  => ['Tidak', 'Belum mengisi survei']
    ],
    'ParentschoolSatisfaction' => [
        'Good' => ['Puas', 'Good'],
        'Bad'  => ['Tidak puas', 'Bad']
    ],
    'StudentAbsenceDays' => [
        'Under-7' => ['Kurang dari 7 hari', 'Under-7'],
        'Above-7' => ['Lebih dari 7 hari', 'Above-7']
    ]
];

// Label untuk data langkah 1 yang ditampilkan di kartu siswa
$genderNames = ['M' => 'Laki-laki (M)', 'F' => 'Perempuan (F)'];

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

// Pertahankan input ketika validasi gagal
if ($error) {
    $previous = array_merge($previous, $_POST);
}

function pmEsc($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Ringkasan data langkah 1
$step1Grade = $previous['GradeID'] ?? '';
$step1GradeText = preg_match('/^G-(\d+)$/', $step1Grade, $m)
    ? 'Kelas ' . (int) $m[1] . ' (' . $step1Grade . ')'
    : '—';
$step1GenderText  = $genderNames[$previous['gender'] ?? ''] ?? '—';
$step1SectionText = isset($previous['SectionID']) ? 'Kelompok ' . $previous['SectionID'] : '—';

// Render satu kelompok pilihan berbentuk kartu
function renderChoice($key, $fields, $labels, $choiceInfo, $previous, $withMark = false) {
    ?>
    <div class="pm-field">
        <span class="pm-label" id="label-<?= pmEsc($key) ?>"><?= pmEsc($labels[$key]) ?></span>

        <div class="pm-choice" role="radiogroup" aria-labelledby="label-<?= pmEsc($key) ?>">
            <?php foreach ($fields[$key] as $value): ?>
                <?php [$title, $sub] = $choiceInfo[$key][$value]; ?>
                <label class="pm-tile">
                    <input
                        type="radio"
                        name="<?= pmEsc($key) ?>"
                        value="<?= pmEsc($value) ?>"
                        data-text="<?= pmEsc($title) ?>"
                        <?= (($previous[$key] ?? '') === $value) ? 'checked' : '' ?>
                        required>
                    <span class="pm-tile-body">
                        <?php if ($withMark): ?>
                            <span class="pm-tile-mark" aria-hidden="true"><?= pmEsc($value) ?></span>
                        <?php endif; ?>
                        <span class="pm-tile-text">
                            <strong><?= pmEsc($title) ?></strong>
                            <small><?= pmEsc($sub) ?></small>
                        </span>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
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

/* ---------- Langkah ---------- */

.pm-steps {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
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

.pm-steps li.is-done::before { background: var(--pm-mint); }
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

.pm-steps .is-done .pm-step-dot {
    background: var(--pm-mint);
    border-color: var(--pm-mint);
    color: #ffffff;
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

.pm-steps .is-current .pm-step-text strong,
.pm-steps .is-done .pm-step-text strong { color: var(--pm-chalk); }

.pm-steps a { color: inherit; text-decoration: none; display: contents; }

/* ---------- Kartu siswa ---------- */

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
    margin: 6px 0 10px;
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

.pm-idcard h3 {
    margin: 12px 0 0;
    font-size: 12px;
    font-weight: 700;
    color: rgba(15, 32, 39, .6);
}

.pm-idcard dl { margin: 0; display: grid; }

.pm-idcard dl > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 0;
    border-top: 1px dashed rgba(15, 32, 39, .28);
    font-size: 13px;
}

.pm-idcard dl:first-of-type { margin-top: 4px; }

.pm-idcard dt { color: rgba(15, 32, 39, .62); font-weight: 500; }

.pm-idcard dd { margin: 0; font-weight: 700; text-align: right; }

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

.pm-stack { display: grid; gap: 22px; }

.pm-field { min-width: 0; }

.pm-field label.pm-label,
.pm-label {
    display: block;
    margin-bottom: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--pm-chalk);
}

/* Pilihan kartu */

.pm-choice {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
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
    gap: 14px;
    height: 100%;
    padding: 13px 16px;
    background: var(--pm-surface-2);
    border: 2px solid var(--pm-line);
    border-radius: 14px;
    transition: border-color .2s, background .2s;
}

.pm-tile:hover .pm-tile-body { border-color: #8fb0b5; }

.pm-tile-mark {
    flex: 0 0 44px;
    height: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 22px;
    background: #fdf0d0;
    color: #855600;
    transition: background .2s, color .2s;
}

.pm-tile-text strong { display: block; font-size: 15px; font-weight: 700; }

.pm-tile-text small { display: block; margin-top: 2px; font-size: 12.5px; color: var(--pm-muted); }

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

/* Dropdown */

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

.pm-btn,
.pm-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 26px;
    border-radius: 12px;
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: background .2s, border-color .2s, transform .15s;
}

.pm-btn { border: 0; background: var(--pm-amber); color: var(--pm-ink); }
.pm-btn:hover { background: #ffc965; color: var(--pm-ink); }
.pm-btn:active { transform: translateY(1px); }

.pm-btn-ghost {
    background: transparent;
    color: var(--pm-chalk);
    border: 2px solid var(--pm-line);
}

.pm-btn-ghost:hover { border-color: #8fb0b5; color: var(--pm-chalk); }

.pm-btn:focus-visible,
.pm-btn-ghost:focus-visible {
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
}

@media (max-width: 520px) {
    .pm { margin-top: 26px; padding: 0 16px; }
    .pm-choice { grid-template-columns: 1fr; }
    .pm-submit { flex-direction: column-reverse; align-items: stretch; }
    .pm-btn, .pm-btn-ghost { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
    .pm * { transition: none !important; }
}
</style>

<main class="pm">

    <header class="pm-head">
        <h1>Informasi akademik siswa</h1>
        <p>
            Pilih mata pelajaran dan semester, lalu isi keterlibatan orang tua
            serta jumlah hari siswa tidak hadir.
        </p>
    </header>

    <div class="pm-layout">

        <aside class="pm-aside" aria-label="Ringkasan dan langkah">

            <ol class="pm-steps">
                <li class="is-done">
                    <span class="pm-step-dot" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2.5 7.5l3 3 6-7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="pm-step-text">
                        <a href="predict_manual.php"><strong>Informasi siswa</strong></a>
                        <span>Selesai</span>
                    </span>
                </li>
                <li class="is-current" aria-current="step">
                    <span class="pm-step-dot">2</span>
                    <span class="pm-step-text">
                        <strong>Informasi akademik</strong>
                        <span>Pelajaran, orang tua, kehadiran</span>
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

                <h3>Dari langkah 1</h3>
                <dl>
                    <div><dt>Jenis kelamin</dt><dd><?= pmEsc($step1GenderText) ?></dd></div>
                    <div><dt>Tingkat kelas</dt><dd><?= pmEsc($step1GradeText) ?></dd></div>
                    <div><dt>Kelompok</dt><dd><?= pmEsc($step1SectionText) ?></dd></div>
                </dl>

                <h3>Langkah 2</h3>
                <dl>
                    <?php foreach ($labels as $key => $label): ?>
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

            <!-- Pelajaran -->
            <fieldset class="pm-group">
                <legend>Mata pelajaran</legend>
                <p class="pm-group-desc">Pelajaran yang dinilai dan semester berjalan.</p>

                <div class="pm-stack">
                    <div class="pm-field">
                        <label class="pm-label" for="Topic"><?= pmEsc($labels['Topic']) ?></label>
                        <select name="Topic" id="Topic" required>
                            <option value="">Pilih mata pelajaran</option>
                            <?php foreach ($fields['Topic'] as $value): ?>
                                <option
                                    value="<?= pmEsc($value) ?>"
                                    <?= (($previous['Topic'] ?? '') === $value) ? 'selected' : '' ?>>
                                    <?= pmEsc($topicNames[$value] ?? $value) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php renderChoice('Semester', $fields, $labels, $choiceInfo, $previous, true); ?>
                </div>
            </fieldset>

            <!-- Orang tua -->
            <fieldset class="pm-group">
                <legend>Keterlibatan orang tua</legend>
                <p class="pm-group-desc">Seberapa terlibat orang tua dalam pendidikan siswa.</p>

                <div class="pm-stack">
                    <?php
                    renderChoice('Relation', $fields, $labels, $choiceInfo, $previous);
                    renderChoice('ParentAnsweringSurvey', $fields, $labels, $choiceInfo, $previous);
                    renderChoice('ParentschoolSatisfaction', $fields, $labels, $choiceInfo, $previous);
                    ?>
                </div>
            </fieldset>

            <!-- Kehadiran -->
            <fieldset class="pm-group">
                <legend>Kehadiran siswa</legend>
                <p class="pm-group-desc">Total hari siswa tidak masuk selama periode ini.</p>

                <?php renderChoice('StudentAbsenceDays', $fields, $labels, $choiceInfo, $previous); ?>
            </fieldset>

            <div class="pm-submit">
                <a href="predict_manual.php" class="pm-btn-ghost">Kembali ke informasi siswa</a>
                <button type="submit" class="pm-btn">Lanjut ke aktivitas belajar</button>
            </div>

        </form>

    </div>
</main>

<script>
(function () {
    var form  = document.getElementById('pmForm');
    var count = document.getElementById('pmCount');
    var bar   = document.getElementById('pmBar');
    var keys  = ['Topic', 'Semester', 'Relation', 'ParentAnsweringSurvey', 'ParentschoolSatisfaction', 'StudentAbsenceDays'];

    function textFor(key) {
        var radio = form.querySelector('input[type="radio"][name="' + key + '"]');

        if (radio) {
            var checked = form.querySelector('input[name="' + key + '"]:checked');
            return checked ? checked.getAttribute('data-text') : '';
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