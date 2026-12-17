
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/database.php';

/* =========================================================
   DATASET ANALYTICS - xAPI EDUCATIONAL DATA
   ========================================================= */

$possible_paths = [
    __DIR__ . '/dataset/xAPI-Edu-Data.csv',
    __DIR__ . '/xAPI-Edu-Data.csv'
];

$csv_file_path = null;
foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        $csv_file_path = $path;
        break;
    }
}

$total_records = 0;
$total_features = 16;
$class_distribution = ['L' => 0, 'M' => 0, 'H' => 0];
$topic_distribution = [];
$total_raisedhands = 0;
$total_visited_resources = 0;
$total_discussion = 0;

if ($csv_file_path !== null && ($handle = fopen($csv_file_path, "r")) !== false) {
    $headers = fgetcsv($handle, 0, ",", '"', "");
    if ($headers !== false) {
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map('trim', $headers);
        $total_features = count(array_diff($headers, ['Class']));

        while (($data = fgetcsv($handle, 0, ",", '"', "")) !== false) {
            if (count($data) !== count($headers)) continue;
            $row = array_combine($headers, $data);
            if ($row === false) continue;

            $total_records++;
            $class = strtoupper(trim($row['Class'] ?? ''));
            if (isset($class_distribution[$class])) $class_distribution[$class]++;

            $topic = trim($row['Topic'] ?? '');
            if ($topic !== '') {
                $topic_distribution[$topic] = ($topic_distribution[$topic] ?? 0) + 1;
            }

            $total_raisedhands += (float)($row['raisedhands'] ?? 0);
            $total_visited_resources += (float)($row['VisITedResources'] ?? 0);
            $total_discussion += (float)($row['Discussion'] ?? 0);
        }
    }
    fclose($handle);
}

$avg_raisedhands = $total_records > 0 ? round($total_raisedhands / $total_records, 1) : 0;
$avg_visited_resources = $total_records > 0 ? round($total_visited_resources / $total_records, 1) : 0;
$avg_discussion = $total_records > 0 ? round($total_discussion / $total_records, 1) : 0;

arsort($topic_distribution);
$top_topics = array_slice(array_keys($topic_distribution), 0, 3);
$class_labels = ['L' => 'Low', 'M' => 'Middle', 'H' => 'High'];

include 'components/header.php';
?>

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    important: '#tailwind-scope',
    corePlugins: { preflight: false }
};
</script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

<div id="tailwind-scope" class="text-slate-800 antialiased"
     style="font-family:'Plus Jakarta Sans',sans-serif;display:block;clear:both;">

    <!-- HERO -->
    <section class="hero-section relative min-h-[95vh] flex items-center pt-[14rem] pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 w-full relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                <div class="lg:col-span-7 space-y-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="hero-badge inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-bold tracking-widest uppercase font-mono">
                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                        Academic Performance Prediction
                    </div>

                    <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-[1.2] m-0 hero-title">
                        Mengenali Pola<br>
                        <span>Performa Akademik Siswa</span>
                    </h1>

                    <p class="text-base md:text-lg max-w-xl leading-relaxed m-0 hero-description">
                        Sistem prediksi berbasis machine learning untuk mengklasifikasikan performa akademik siswa ke dalam kategori Low, Middle, dan High berdasarkan karakteristik serta aktivitas belajar di sekolah.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="hero-info-card p-5 rounded-2xl space-y-2">
                            <div class="text-xl">📊 <span class="text-xs font-mono text-sky-300 font-bold ml-1">[ LEARNING_ACTIVITY ]</span></div>
                            <h4 class="text-sm font-bold m-0">Analisis Aktivitas Belajar</h4>
                            <p class="text-xs leading-relaxed m-0">Menganalisis aktivitas siswa seperti jumlah mengangkat tangan, kunjungan ke sumber belajar, dan partisipasi diskusi.</p>
                        </div>
                        <div class="hero-info-card p-5 rounded-2xl space-y-2">
                            <div class="text-xl">🧠 <span class="text-xs font-mono text-indigo-300 font-bold ml-1">[ ML_CLASSIFICATION ]</span></div>
                            <h4 class="text-sm font-bold m-0">Klasifikasi Performa</h4>
                            <p class="text-xs leading-relaxed m-0">Menggunakan model machine learning untuk memprediksi kategori performa akademik berdasarkan data siswa.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-2 flex-wrap">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="predict_manual.php" class="primary-button">🚀 Coba Prediksi</a>
                        <?php else: ?>
                            <a href="register.php" class="primary-button">🔐 Buat Akun Baru</a>
                        <?php endif; ?>
                        <a href="predict_csv.php" class="secondary-button">📁 Upload Dataset CSV</a>
                    </div>
                </div>

                <!-- MONITOR -->
                <div class="lg:col-span-5 w-full" data-aos="fade-left" data-aos-duration="1000">
                    <div class="monitor-card rounded-[32px] overflow-hidden">
                        <div class="monitor-topbar px-6 py-4 flex items-center justify-between">
                            <div class="flex gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                            </div>
                            <span class="font-mono text-[10px] tracking-widest font-bold">STUDENT_PERFORMANCE_MONITOR</span>
                        </div>

                        <div class="p-6 md:p-8 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-bold m-0">Distribusi Kategori Performa</h3>
                                    <span class="text-[10px] font-mono">TARGET: CLASS</span>
                                </div>
                                <?php
                                $class_colors = [
                                    'L' => ['text' => 'text-rose-300', 'bar' => 'bg-rose-400'],
                                    'M' => ['text' => 'text-amber-300', 'bar' => 'bg-amber-400'],
                                    'H' => ['text' => 'text-emerald-300', 'bar' => 'bg-emerald-400']
                                ];
                                foreach ($class_labels as $code => $label):
                                    $percentage = $total_records > 0 ? ($class_distribution[$code] / $total_records) * 100 : 0;
                                ?>
                                    <div class="space-y-1.5">
                                        <div class="flex justify-between text-xs font-mono tracking-wide monitor-muted">
                                            <span><?= $code; ?> - <?= $label; ?></span>
                                            <span class="<?= $class_colors[$code]['text']; ?> font-bold"><?= number_format($percentage, 1); ?>%</span>
                                        </div>
                                        <div class="h-2 rounded-full monitor-track overflow-hidden">
                                            <div class="h-full rounded-full <?= $class_colors[$code]['bar']; ?>" style="width:<?= $percentage; ?>%;"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="monitor-highlight p-4 rounded-xl flex items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <span class="font-mono text-[9px] font-bold tracking-widest uppercase block">📚 Topik Pelajaran</span>
                                    <h4 class="text-xs font-bold mb-1"><?= !empty($top_topics) ? htmlspecialchars(implode(', ', $top_topics)) : 'Belum tersedia'; ?></h4>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="text-[10px] font-mono block">🙋 Rata-rata</span>
                                    <span class="text-xs font-bold font-mono"><?= $avg_raisedhands; ?> kali</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="monitor-stat p-4 rounded-xl">
                                    <span class="text-[10px] font-mono block mb-1">VISITED RESOURCES</span>
                                    <span class="text-xl font-black"><?= $avg_visited_resources; ?></span>
                                    <span class="text-[10px] block">Rata-rata kunjungan</span>
                                </div>
                                <div class="monitor-stat p-4 rounded-xl">
                                    <span class="text-[10px] font-mono block mb-1">DISCUSSION</span>
                                    <span class="text-xl font-black"><?= $avg_discussion; ?></span>
                                    <span class="text-[10px] block">Rata-rata diskusi</span>
                                </div>
                            </div>

                            <?php if ($total_records === 0): ?>
                                <p class="text-xs text-amber-300 m-0">Dataset belum ditemukan. Statistik akan ditampilkan setelah file CSV tersedia.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- DATASET OVERVIEW -->
    <section id="models-overview" class="dataset-section py-24 relative block">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16 space-y-3" data-aos="fade-up">
                <span class="section-badge">📚 Educational Dataset</span>
                <h2 class="section-title text-3xl md:text-5xl font-black m-0 tracking-tight">Mengenal Dataset</h2>
                <p class="section-description text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
                    Dataset yang digunakan sebagai sumber data untuk proses analisis dan klasifikasi performa akademik siswa.
                </p>
            </div>

            <!-- DESCRIPTION -->
            <div class="content-panel rounded-[2rem] p-8 md:p-14 mb-16" data-aos="fade-up" data-aos-delay="50">
                <div class="mb-10">
                    <span class="soft-badge mb-4">📖 Tentang Dataset</span>
                    <h2 class="text-3xl md:text-4xl font-black mb-6">xAPI-Edu-Data</h2>
                    <p class="leading-relaxed text-lg max-w-5xl m-0">
                        Dataset <b>xAPI-Edu-Data</b> berisi informasi mengenai karakteristik siswa, latar belakang keluarga, serta aktivitas siswa selama proses pembelajaran. Data tersebut digunakan untuk mempelajari pola keterlibatan siswa dalam kegiatan belajar dan mengklasifikasikan performa akademik mereka berdasarkan atribut yang tersedia.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">👤</div><h3 class="font-bold text-lg mb-2">Identitas dan Demografi</h3><p class="text-sm leading-relaxed m-0">Berisi informasi karakteristik siswa seperti gender, kewarganegaraan, tempat lahir, serta tingkat pendidikan yang sedang ditempuh.</p></div>
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">🏫</div><h3 class="font-bold text-lg mb-2">Informasi Akademik</h3><p class="text-sm leading-relaxed m-0">Mencakup informasi pembelajaran seperti tingkat kelas, kelompok kelas, mata pelajaran, semester, dan hubungan siswa dengan orang tua.</p></div>
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">📚</div><h3 class="font-bold text-lg mb-2">Aktivitas Pembelajaran</h3><p class="text-sm leading-relaxed m-0">Menggambarkan keterlibatan siswa melalui jumlah mengangkat tangan, kunjungan sumber belajar, melihat pengumuman, dan aktivitas diskusi.</p></div>
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">👨‍👩‍👧</div><h3 class="font-bold text-lg mb-2">Dukungan Orang Tua</h3><p class="text-sm leading-relaxed m-0">Berisi informasi keterlibatan orang tua dalam pendidikan siswa, seperti pengisian survei dan tingkat kepuasan terhadap sekolah.</p></div>
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">📅</div><h3 class="font-bold text-lg mb-2">Kehadiran Siswa</h3><p class="text-sm leading-relaxed m-0">Menunjukkan kategori jumlah ketidakhadiran siswa yang dikelompokkan menjadi di bawah tujuh hari dan di atas tujuh hari.</p></div>
                    <div class="info-card p-6 rounded-2xl"><div class="text-3xl mb-3">🎯</div><h3 class="font-bold text-lg mb-2">Target Prediksi</h3><p class="text-sm leading-relaxed m-0">Atribut <b>Class</b> menjadi target klasifikasi yang terdiri dari tiga kategori, yaitu Low (L), Middle (M), dan High (H).</p></div>
                </div>
            </div>

            <!-- ALGORITHMS -->
            
<!-- ALGORITHMS -->
<div class="content-panel rounded-[2rem] p-8 md:p-14 mb-16">
    <div class="text-center mb-12">
        <span class="section-badge">🤖 Machine Learning</span>
        <h2 class="text-3xl md:text-4xl font-black mt-4 mb-4">Algoritma yang Digunakan</h2>
        <p class="section-description max-w-3xl mx-auto">
            Sistem menyediakan tiga model klasifikasi untuk mempelajari pola pada data siswa dan menghasilkan prediksi performa akademik.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- DECISION TREE -->
        <div class="info-card p-6 rounded-2xl">
            <div class="text-3xl mb-3">🌳</div>
            <h3 class="font-bold text-lg mb-3">Decision Tree</h3>
            <p class="text-sm leading-relaxed m-0">
                Decision Tree membentuk struktur seperti pohon keputusan dengan membagi data berdasarkan atribut tertentu. Setiap percabangan membantu model menentukan kategori performa akademik siswa.
            </p>
        </div>

        <!-- KNN -->
        <div class="info-card p-6 rounded-2xl">
            <div class="text-3xl mb-3">👥</div>
            <h3 class="font-bold text-lg mb-3">K-Nearest Neighbor (KNN)</h3>
            <p class="text-sm leading-relaxed m-0">
                KNN menentukan hasil klasifikasi dengan membandingkan karakteristik data baru terhadap sejumlah data terdekat, kemudian menentukan kelas berdasarkan mayoritas tetangga terdekat.
            </p>
        </div>

        <!-- NEURAL NETWORK -->
        <div class="info-card p-6 rounded-2xl">
            <div class="text-3xl mb-3">🧠</div>
            <h3 class="font-bold text-lg mb-3">Neural Network (NN)</h3>
            <p class="text-sm leading-relaxed m-0">
                Neural Network menggunakan jaringan saraf tiruan untuk mempelajari pola hubungan antarfitur pada data siswa. Pola tersebut digunakan untuk mengklasifikasikan performa akademik ke dalam kategori Low, Middle, atau High.
            </p>
        </div>

    </div>
</div>


            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-24">
                <div class="stat-card p-6 md:p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon">📜</div><div class="text-4xl font-black stat-number"><?= number_format($total_records); ?></div>
                    <h3 class="font-bold text-sm mt-2">Total Baris Data</h3><p class="text-xs leading-relaxed mt-3">Jumlah data siswa yang berhasil dibaca dari file dataset.</p>
                    <div class="stat-footer"><span>Format Berkas</span><b>CSV</b></div>
                </div>
                <div class="stat-card p-6 md:p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="150">
                    <div class="stat-icon">⛓️</div><div class="text-4xl font-black stat-number"><?= $total_features; ?></div>
                    <h3 class="font-bold text-sm mt-2">Jumlah Fitur</h3><p class="text-xs leading-relaxed mt-3">Jumlah atribut yang digunakan sebagai masukan model prediksi.</p>
                    <div class="stat-footer"><span>Target</span><b>Class</b></div>
                </div>
                <div class="stat-card p-6 md:p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon">🎯</div><div class="text-4xl font-black stat-number">3</div>
                    <h3 class="font-bold text-sm mt-2">Kategori Prediksi</h3><p class="text-xs leading-relaxed mt-3">Terdiri dari kategori Low, Middle, dan High.</p>
                    <div class="stat-footer"><span>Jenis Klasifikasi</span><b>Multiclass</b></div>
                </div>
                <div class="stat-card p-6 md:p-8 rounded-3xl" data-aos="fade-up" data-aos-delay="250">
                    <div class="stat-icon">📚</div><div class="text-2xl font-black stat-number"><?= !empty($top_topics) ? htmlspecialchars($top_topics[0]) : '-'; ?></div>
                    <h3 class="font-bold text-sm mt-2">Topik Terbanyak</h3><p class="text-xs leading-relaxed mt-3">Mata pelajaran yang paling banyak muncul pada dataset.</p>
                    <div class="stat-footer"><span>Atribut</span><b>Topic</b></div>
                </div>
            </div>

            <!-- FEATURES -->
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="section-badge">⚙️ Struktur Atribut Dataset</span>
                <h2 class="section-title text-4xl md:text-5xl font-black mt-4 mb-6">Penjelasan Tiap Fitur (<?= $total_features; ?> Kolom)</h2>
                <p class="section-description max-w-2xl mx-auto leading-relaxed text-lg">Berikut merupakan penjelasan dari 16 atribut yang digunakan untuk menggambarkan karakteristik dan aktivitas belajar siswa dalam proses klasifikasi performa akademik.</p>
            </div>

            <?php
            $features = [
                ["icon" => "🚻", "name" => "gender", "desc" => "Jenis kelamin siswa, yang menunjukkan identitas gender pada data."],
                ["icon" => "🌍", "name" => "NationalITy", "desc" => "Kewarganegaraan atau asal kebangsaan siswa."],
                ["icon" => "📍", "name" => "PlaceofBirth", "desc" => "Tempat lahir siswa berdasarkan informasi yang tercatat pada dataset."],
                ["icon" => "🏫", "name" => "StageID", "desc" => "Tingkat pendidikan atau jenjang sekolah yang sedang ditempuh siswa."],
                ["icon" => "🎓", "name" => "GradeID", "desc" => "Tingkat kelas siswa dalam jenjang pendidikan."],
                ["icon" => "👥", "name" => "SectionID", "desc" => "Identitas kelompok atau bagian kelas siswa."],
                ["icon" => "📚", "name" => "Topic", "desc" => "Mata pelajaran yang sedang dipelajari oleh siswa."],
                ["icon" => "📅", "name" => "Semester", "desc" => "Semester pembelajaran yang sedang berlangsung."],
                ["icon" => "👨‍👩‍👧", "name" => "Relation", "desc" => "Hubungan anggota keluarga yang bertanggung jawab terhadap siswa, seperti Father atau Mum."],
                ["icon" => "🙋", "name" => "raisedhands", "desc" => "Jumlah frekuensi siswa mengangkat tangan untuk berpartisipasi selama kegiatan pembelajaran."],
                ["icon" => "📖", "name" => "VisITedResources", "desc" => "Jumlah kunjungan siswa terhadap sumber atau materi pembelajaran yang tersedia."],
                ["icon" => "📢", "name" => "AnnouncementsView", "desc" => "Jumlah pengumuman sekolah atau pembelajaran yang telah dilihat oleh siswa."],
                ["icon" => "💬", "name" => "Discussion", "desc" => "Jumlah aktivitas diskusi yang dilakukan siswa dalam proses pembelajaran."],
                ["icon" => "📝", "name" => "ParentAnsweringSurvey", "desc" => "Informasi mengenai apakah orang tua siswa mengisi survei yang diberikan."],
                ["icon" => "⭐", "name" => "ParentschoolSatisfaction", "desc" => "Tingkat kepuasan orang tua terhadap sekolah, seperti kategori Good atau Bad."],
                ["icon" => "⏰", "name" => "StudentAbsenceDays", "desc" => "Kategori jumlah hari ketidakhadiran siswa, yaitu Under-7 atau Above-7."]
            ];
            ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5" data-aos="fade-up" data-aos-delay="100">
                <?php foreach ($features as $feature): ?>
                    <div class="feature-card rounded-2xl p-5 md:p-6 flex items-start gap-4">
                        <div class="feature-icon"><?= $feature['icon']; ?></div>
                        <div>
                            <h3 class="text-base md:text-lg font-bold mb-1 font-mono m-0"><?= htmlspecialchars($feature['name']); ?></h3>
                            <p class="leading-relaxed text-xs md:text-sm m-0 mt-1"><?= htmlspecialchars($feature['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- TARGET CLASSES -->
            <div class="content-panel mt-16 rounded-[2rem] p-8 md:p-10">
                <div class="text-center mb-8">
                    <span class="section-badge">🎯 Target Klasifikasi</span>
                    <h2 class="text-2xl md:text-3xl font-black mt-4 mb-3">Kategori Performa Akademik</h2>
                    <p class="section-description text-sm max-w-2xl mx-auto">Hasil prediksi sistem ditampilkan berdasarkan tiga kategori pada atribut target Class.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="target-card target-low p-6 rounded-2xl text-center"><div class="text-3xl mb-3">📉</div><h3 class="font-bold text-lg mb-2">Low (L)</h3><p class="text-sm leading-relaxed m-0">Kategori performa akademik rendah berdasarkan label pada dataset.</p></div>
                    <div class="target-card target-middle p-6 rounded-2xl text-center"><div class="text-3xl mb-3">📊</div><h3 class="font-bold text-lg mb-2">Middle (M)</h3><p class="text-sm leading-relaxed m-0">Kategori performa akademik menengah berdasarkan label pada dataset.</p></div>
                    <div class="target-card target-high p-6 rounded-2xl text-center"><div class="text-3xl mb-3">📈</div><h3 class="font-bold text-lg mb-2">High (H)</h3><p class="text-sm leading-relaxed m-0">Kategori performa akademik tinggi berdasarkan label pada dataset.</p></div>
                </div>
            </div>

        </div>
    </section>
</div>

<style>
:root {
    --bg: #f6f9fe;
    --surface: #ffffff;
    --ink-900: #0f172a;
    --ink-700: #334155;
    --ink-500: #64748b;
    --ink-400: #94a3b8;
    --line: #e2e8f0;
    --brand: #0ea5e9;
    --brand-dark: #0284c7;
    --accent: #6366f1;
}

/* Overall page and hero */
body {
    background: var(--bg) !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
#tailwind-scope {
    width: 100%;
    overflow: hidden;
    color: var(--ink-700);
    background: var(--bg);
}
#tailwind-scope .hero-section {
    position: relative;
    isolation: isolate;
    background:
        radial-gradient(circle at 85% 15%, rgba(14,165,233,.18), transparent 32%),
        radial-gradient(circle at 8% 90%, rgba(99,102,241,.14), transparent 34%),
        linear-gradient(160deg, #f8fbff 0%, #eef4ff 55%, #e8f1ff 100%) !important;
}
#tailwind-scope .hero-section::before,
#tailwind-scope .hero-section::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    filter: blur(85px);
    pointer-events: none;
    z-index: -1;
}
#tailwind-scope .hero-section::before {
    width: 360px; height: 360px; right: 3%; top: 8%;
    background: rgba(14,165,233,.18);
}
#tailwind-scope .hero-section::after {
    width: 320px; height: 320px; left: 0; bottom: 0;
    background: rgba(99,102,241,.14);
}
#tailwind-scope .hero-badge {
    color: var(--brand-dark);
    background: #ffffff;
    border: 1px solid rgba(14,165,233,.28);
    box-shadow: 0 4px 14px rgba(14,165,233,.10);
}
#tailwind-scope .hero-title {
    color: var(--ink-900) !important;
    font-size: clamp(2.5rem,5vw,4.2rem) !important;
    font-weight: 900 !important;
    line-height: 1.2 !important;
    letter-spacing: -.04em !important;
}
#tailwind-scope .hero-title span {
    display: inline-block;
    background: linear-gradient(135deg,#0284c7 0%,#0ea5e9 45%,#6366f1 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
#tailwind-scope .hero-description { color: var(--ink-500) !important; }
#tailwind-scope .hero-info-card {
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 10px 28px rgba(15,23,42,.06);
    transition: .3s ease;
}
#tailwind-scope .hero-info-card:hover {
    transform: translateY(-4px);
    border-color: rgba(14,165,233,.5);
    box-shadow: 0 16px 36px rgba(14,165,233,.16);
}
#tailwind-scope .hero-info-card h4 { color: var(--ink-900) !important; }
#tailwind-scope .hero-info-card p { color: var(--ink-500) !important; }
#tailwind-scope .hero-info-card .text-sky-300 { color: #0284c7 !important; }
#tailwind-scope .hero-info-card .text-indigo-300 { color: #4f46e5 !important; }

/* Buttons */
#tailwind-scope .primary-button,
#tailwind-scope .secondary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px 28px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
    text-decoration: none !important;
    transition: .3s ease;
}
#tailwind-scope .primary-button {
    color: #fff !important;
    border: 0;
    background: linear-gradient(135deg,#0ea5e9 0%,#2563eb 100%);
    box-shadow: 0 12px 28px rgba(14,165,233,.30);
}
#tailwind-scope .primary-button:hover {
    background: linear-gradient(135deg,#38bdf8 0%,#3b82f6 100%);
    box-shadow: 0 16px 34px rgba(37,99,235,.35);
}
#tailwind-scope .secondary-button {
    color: var(--brand-dark) !important;
    border: 1.5px solid rgba(14,165,233,.35);
    background: #ffffff;
    box-shadow: 0 6px 18px rgba(15,23,42,.05);
}
#tailwind-scope .secondary-button:hover {
    border-color: var(--brand);
    background: #f0f9ff;
}
#tailwind-scope .primary-button:hover,
#tailwind-scope .secondary-button:hover { transform: translateY(-4px); }

/* Performance monitor */
#tailwind-scope .monitor-card {
    position: relative;
    color: var(--ink-700);
    background: rgba(255,255,255,.94);
    border: 1px solid var(--line);
    box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 28px 64px rgba(30,64,175,.14);
    backdrop-filter: blur(20px);
}
#tailwind-scope .monitor-topbar {
    color: var(--ink-500);
    background: #f1f5f9;
    border-bottom: 1px solid var(--line);
}
#tailwind-scope .monitor-card h3,
#tailwind-scope .monitor-card h4 { color: var(--ink-900) !important; }
#tailwind-scope .monitor-muted,
#tailwind-scope .monitor-stat span { color: var(--ink-500); }
#tailwind-scope .monitor-track { background: #e2e8f0; }
#tailwind-scope .monitor-card .text-rose-300 { color: #e11d48 !important; }
#tailwind-scope .monitor-card .text-amber-300 { color: #b45309 !important; }
#tailwind-scope .monitor-card .text-emerald-300 { color: #059669 !important; }
#tailwind-scope .monitor-highlight {
    color: #0369a1;
    background: linear-gradient(135deg,#f0f9ff 0%,#eef2ff 100%);
    border: 1px solid rgba(14,165,233,.22);
}
#tailwind-scope .monitor-highlight h4 { color: var(--ink-900) !important; }
#tailwind-scope .monitor-stat {
    background: #f8fafc;
    border: 1px solid var(--line);
}
#tailwind-scope .monitor-stat .font-black { color: var(--ink-900); }
#tailwind-scope .monitor-stat span:last-child { color: var(--ink-500); }

/* Entire lower section */
#tailwind-scope .dataset-section {
    background:
        radial-gradient(circle at 8% 10%, rgba(14,165,233,.09), transparent 30%),
        radial-gradient(circle at 92% 55%, rgba(99,102,241,.08), transparent 32%),
        linear-gradient(180deg,#ffffff 0%,#f6f9fe 100%) !important;
    border-top: 1px solid var(--line) !important;
    color: var(--ink-700);
}
#tailwind-scope .section-title,
#tailwind-scope .dataset-section h2 { color: var(--ink-900) !important; }
#tailwind-scope .section-description { color: var(--ink-500) !important; }
#tailwind-scope .section-badge {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 999px;
    color: var(--brand-dark);
    background: #e0f2fe;
    border: 1px solid rgba(14,165,233,.25);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
}
#tailwind-scope .soft-badge {
    display: inline-block;
    padding: 9px 15px;
    border-radius: 999px;
    color: #4338ca;
    background: #eef2ff;
    border: 1px solid rgba(99,102,241,.25);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .1em;
    text-transform: uppercase;
}

/* Main panels and cards */
#tailwind-scope .content-panel {
    position: relative;
    color: var(--ink-700);
    background: var(--surface) !important;
    border: 1px solid var(--line) !important;
    box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 22px 56px rgba(30,64,175,.09) !important;
}
#tailwind-scope .content-panel h2,
#tailwind-scope .content-panel h3 { color: var(--ink-900) !important; }
#tailwind-scope .content-panel p { color: var(--ink-500); }
#tailwind-scope .content-panel b { color: var(--ink-900); }
#tailwind-scope .info-card,
#tailwind-scope .feature-card {
    color: var(--ink-700);
    background: #f8fafc !important;
    border: 1px solid var(--line) !important;
    transition: .3s ease;
}
#tailwind-scope .feature-card {
    background: var(--surface) !important;
    box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 8px 22px rgba(15,23,42,.05);
}
#tailwind-scope .info-card h3,
#tailwind-scope .feature-card h3 { color: var(--ink-900) !important; }
#tailwind-scope .info-card p,
#tailwind-scope .feature-card p { color: var(--ink-500) !important; }
#tailwind-scope .info-card:hover,
#tailwind-scope .feature-card:hover {
    transform: translateY(-4px);
    border-color: rgba(14,165,233,.5) !important;
    background: #ffffff !important;
    box-shadow: 0 16px 36px rgba(14,165,233,.14);
}
#tailwind-scope .stat-card {
    position: relative;
    overflow: hidden;
    color: var(--ink-500);
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 14px 34px rgba(15,23,42,.06);
    transition: .3s ease;
}
#tailwind-scope .stat-card::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg,#0ea5e9,#6366f1);
}
#tailwind-scope .stat-card:hover {
    transform: translateY(-5px);
    border-color: rgba(14,165,233,.5);
    box-shadow: 0 20px 44px rgba(14,165,233,.18);
}
#tailwind-scope .stat-card h3 { color: var(--ink-900); }
#tailwind-scope .stat-card p { color: var(--ink-500); }
#tailwind-scope .stat-number { color: var(--brand-dark); }
#tailwind-scope .stat-icon,
#tailwind-scope .feature-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 14px;
    background: linear-gradient(135deg,#e0f2fe 0%,#e0e7ff 100%);
    border: 1px solid rgba(14,165,233,.18);
    font-size: 23px;
}
#tailwind-scope .stat-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    margin-top: 24px;
    border-top: 1px solid var(--line);
    font-family: 'JetBrains Mono',monospace;
    font-size: 10px;
}
#tailwind-scope .stat-footer span { color: var(--ink-400); }
#tailwind-scope .stat-footer b { color: var(--brand-dark); }
#tailwind-scope .target-card {
    border: 1px solid transparent;
    box-shadow: 0 8px 22px rgba(15,23,42,.05);
    transition: .3s ease;
}
#tailwind-scope .target-card:hover { transform: translateY(-4px); }
#tailwind-scope .target-card p { color: #475569 !important; }
#tailwind-scope .target-low { background: #fff1f2; border-color: #fecdd3; }
#tailwind-scope .target-middle { background: #fffbeb; border-color: #fde68a; }
#tailwind-scope .target-high { background: #ecfdf5; border-color: #a7f3d0; }
#tailwind-scope .target-low h3 { color: #be123c !important; }
#tailwind-scope .target-middle h3 { color: #b45309 !important; }
#tailwind-scope .target-high h3 { color: #047857 !important; }

/* Subtle dot overlay */
#tailwind-scope::before {
    content: "";
    position: fixed;
    inset: 0;
    background-image: radial-gradient(rgba(15,23,42,.06) 1px, transparent 1px);
    background-size: 28px 28px;
    -webkit-mask-image: radial-gradient(ellipse at center, #000 25%, transparent 78%);
    mask-image: radial-gradient(ellipse at center, #000 25%, transparent 78%);
    pointer-events: none;
    z-index: 0;
}
#tailwind-scope > section { position: relative; z-index: 1; }

@media (max-width: 767px) {
    #tailwind-scope .hero-section {
        min-height: auto !important;
        padding-top: 10rem !important;
        padding-bottom: 4rem !important;
    }
    #tailwind-scope .dataset-section { padding-top: 4rem; padding-bottom: 4rem; }
    #tailwind-scope .content-panel { padding: 1.5rem; }
}
</style>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ once: true, duration: 800, offset: 80 });
</script>

<?php include 'components/footer.php'; ?>
