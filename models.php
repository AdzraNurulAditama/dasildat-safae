<?php
include 'components/header.php';

$models = [
    'DT' => [
        'name' => 'Decision Tree',
        'short' => 'DT',
        'icon' => '🌳',
        'color' => '#38bdf8',
        'description' => 'Decision Tree mengklasifikasikan performa akademik siswa melalui struktur pohon keputusan. Model membagi data berdasarkan atribut tertentu hingga menghasilkan kategori prediksi.',
        'parameters' => [
            ['label' => 'Maximum Depth', 'value' => '8'],
            ['label' => 'Random State', 'value' => '42']
        ],
        'advantages' => [
            'Struktur keputusan mudah dipahami.',
            'Dapat menunjukkan hubungan antara atribut dan hasil klasifikasi.'
        ],
        'limitations' => [
            'Berpotensi mengalami overfitting jika pohon terlalu dalam.',
            'Perubahan data dapat memengaruhi struktur pohon keputusan.'
        ]
    ],
    'KNN' => [
        'name' => 'K-Nearest Neighbor',
        'short' => 'KNN',
        'icon' => '👥',
        'color' => '#818cf8',
        'description' => 'KNN menentukan kategori performa akademik dengan membandingkan karakteristik data siswa baru terhadap sejumlah data siswa yang memiliki karakteristik paling dekat.',
        'parameters' => [
            ['label' => 'Number of Neighbors', 'value' => '5']
        ],
        'advantages' => [
            'Konsep klasifikasi mudah dipahami.',
            'Dapat mengelompokkan data berdasarkan kemiripan karakteristik.'
        ],
        'limitations' => [
            'Proses prediksi dapat melambat ketika jumlah data bertambah.',
            'Hasil dipengaruhi oleh pemilihan jumlah tetangga dan skala fitur.'
        ]
    ],
    'SVM' => [
        'name' => 'Support Vector Machine',
        'short' => 'SVM',
        'icon' => '📐',
        'color' => '#a5b4fc',
        'description' => 'SVM mengklasifikasikan performa akademik dengan mencari batas pemisah terbaik antar kategori berdasarkan karakteristik data siswa.',
        'parameters' => [
            ['label' => 'Probability', 'value' => 'True'],
            ['label' => 'Random State', 'value' => '42']
        ],
        'advantages' => [
            'Dapat menangani klasifikasi dengan banyak fitur.',
            'Menggunakan batas pemisah untuk membedakan kategori data.'
        ],
        'limitations' => [
            'Pemilihan parameter dapat memengaruhi hasil model.',
            'Proses pelatihan dapat membutuhkan waktu lebih lama pada dataset besar.'
        ]
    ]
];
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

<div id="model-page">

    <!-- HERO -->
    <section class="model-hero">
        <div class="model-container">

            <div class="hero-content">
                <span class="hero-badge">
                    <span class="pulse-dot"></span>
                    Academic Performance Prediction
                </span>

                <h1>
                    Classification
                    <span>Models</span>
                </h1>

                <p>
                    Mengenal algoritma Machine Learning yang digunakan
                    untuk mengklasifikasikan performa akademik siswa
                    berdasarkan karakteristik dan aktivitas pembelajaran
                    pada dataset xAPI-Edu-Data.
                </p>

                <div class="hero-tags">
                    <span>Decision Tree</span>
                    <span>KNN</span>
                    <span>SVM</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="visual-top">
                    <div class="window-dots">
                        <span></span><span></span><span></span>
                    </div>
                    <span>ML_MODEL_OVERVIEW</span>
                </div>

                <div class="visual-content">
                    <div class="visual-heading">
                        <span>MODEL CLASSIFICATION</span>
                        <span class="status-label">3 MODELS</span>
                    </div>

                    <?php foreach ($models as $model): ?>
                        <div class="visual-model">
                            <div class="visual-model-icon">
                                <?= $model['icon']; ?>
                            </div>
                            <div class="visual-model-info">
                                <strong><?= htmlspecialchars($model['name']); ?></strong>
                                <span>Academic Performance Classifier</span>
                            </div>
                            <span class="model-indicator"></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="visual-result">
                        <span>OUTPUT CLASS</span>
                        <div>
                            <span class="class-low">LOW</span>
                            <span class="class-middle">MIDDLE</span>
                            <span class="class-high">HIGH</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- MODEL OVERVIEW -->
    <section class="model-section">
        <div class="model-container">

            <div class="section-heading">
                <span class="section-badge">🤖 Machine Learning</span>
                <h2>Algoritma yang Digunakan</h2>
                <p>
                    Sistem menggunakan tiga algoritma klasifikasi yang
                    dilatih secara terpisah untuk memprediksi kategori
                    performa akademik siswa.
                </p>
            </div>

            <div class="model-grid">
                <?php foreach ($models as $code => $model): ?>
                    <article class="model-card"
                        style="--model-color: <?= $model['color']; ?>;">

                        <div class="card-top">
                            <div class="model-icon">
                                <?= $model['icon']; ?>
                            </div>
                            <span class="model-code">
                                MODEL <?= $model['short']; ?>
                            </span>
                        </div>

                        <h3><?= htmlspecialchars($model['name']); ?></h3>

                        <p class="model-description">
                            <?= htmlspecialchars($model['description']); ?>
                        </p>

                        <div class="card-divider"></div>

                        <h4>Parameter Algoritma</h4>

                        <div class="parameter-list">
                            <?php foreach ($model['parameters'] as $parameter): ?>
                                <div class="parameter-item">
                                    <span><?= htmlspecialchars($parameter['label']); ?></span>
                                    <strong><?= htmlspecialchars($parameter['value']); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="card-divider"></div>

                        <div class="pros-cons">
                            <div>
                                <h4 class="advantage-title">✓ Kelebihan</h4>
                                <ul>
                                    <?php foreach ($model['advantages'] as $item): ?>
                                        <li><?= htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div>
                                <h4 class="limitation-title">! Keterbatasan</h4>
                                <ul>
                                    <?php foreach ($model['limitations'] as $item): ?>
                                        <li><?= htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                    </article>
                <?php endforeach; ?>
            </div>

            <!-- PREPROCESSING -->
            <div class="preprocessing-panel">
                <div class="section-heading">
                    <span class="section-badge">⚙️ Data Preparation</span>
                    <h2>Preprocessing Data</h2>
                    <p>
                        Sebelum proses training, data diproses agar dapat
                        digunakan oleh ketiga algoritma Machine Learning.
                    </p>
                </div>

                <div class="preprocessing-grid">
                    <div class="process-card">
                        <span class="process-number">01</span>
                        <div class="process-icon">🔢</div>
                        <h3>Numeric Features</h3>
                        <p>
                            Menggunakan median untuk menangani nilai kosong
                            dan StandardScaler untuk menyamakan skala fitur numerik.
                        </p>
                    </div>

                    <div class="process-card">
                        <span class="process-number">02</span>
                        <div class="process-icon">🔠</div>
                        <h3>Categorical Features</h3>
                        <p>
                            Menggunakan most frequent untuk menangani nilai
                            kosong dan OneHotEncoder untuk mengubah kategori
                            menjadi representasi numerik.
                        </p>
                    </div>

                    <div class="process-card">
                        <span class="process-number">03</span>
                        <div class="process-icon">🧪</div>
                        <h3>Data Splitting</h3>
                        <p>
                            Dataset dibagi menjadi 80% data training
                            dan 20% data testing dengan random state 42
                            serta stratifikasi berdasarkan target.
                        </p>
                    </div>
                </div>
            </div>

            <!-- PREDICTION TARGET -->
            <div class="target-panel">
                <div class="section-heading">
                    <span class="section-badge">🎯 Prediction Output</span>
                    <h2>Kategori Performa Akademik</h2>
                    <p>
                        Ketiga model menghasilkan klasifikasi berdasarkan
                        atribut target Class pada dataset.
                    </p>
                </div>

                <div class="target-grid">
                    <div class="target-item low">
                        <span>📉</span>
                        <h3>Low (L)</h3>
                        <p>Kategori performa akademik rendah.</p>
                    </div>

                    <div class="target-item middle">
                        <span>📊</span>
                        <h3>Middle (M)</h3>
                        <p>Kategori performa akademik menengah.</p>
                    </div>

                    <div class="target-item high">
                        <span>📈</span>
                        <h3>High (H)</h3>
                        <p>Kategori performa akademik tinggi.</p>
                    </div>
                </div>
            </div>

            <!-- MODEL FLOW -->
            <div class="flow-panel">
                <div class="section-heading">
                    <span class="section-badge">🔄 Model Workflow</span>
                    <h2>Alur Kerja Prediksi</h2>
                    <p>
                        Setiap model menggunakan tahapan pemrosesan
                        dan menghasilkan prediksi berdasarkan data siswa.
                    </p>
                </div>

                <div class="workflow">
                    <div class="workflow-step">
                        <span>01</span>
                        <strong>Input Data</strong>
                        <p>Data karakteristik dan aktivitas belajar siswa.</p>
                    </div>
                    <div class="workflow-arrow">→</div>
                    <div class="workflow-step">
                        <span>02</span>
                        <strong>Preprocessing</strong>
                        <p>Imputasi, encoding, dan scaling data.</p>
                    </div>
                    <div class="workflow-arrow">→</div>
                    <div class="workflow-step">
                        <span>03</span>
                        <strong>Classification</strong>
                        <p>DT, KNN, atau SVM memproses data.</p>
                    </div>
                    <div class="workflow-arrow">→</div>
                    <div class="workflow-step">
                        <span>04</span>
                        <strong>Prediction</strong>
                        <p>Hasil kategori Low, Middle, atau High.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<style>
#model-page {
    --ink: #0f172a;
    --text: #475569;
    --muted: #64748b;
    --line: #e2e8f0;
    --surface: #ffffff;
    --soft: #f8faff;
    --blue: #0284c7;
    --indigo: #4f46e5;
    --gradient: linear-gradient(135deg, #0284c7, #4f46e5);
    --shadow: 0 1px 2px rgba(15,23,42,.04), 0 12px 32px rgba(49,71,140,.09);
    --shadow-hover: 0 24px 48px rgba(49,71,140,.16);
    width: 100%;
    overflow: hidden;
    color: var(--ink);
    background: #fff;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

#model-page * {
    box-sizing: border-box;
}

#model-page .model-container {
    width: min(1200px, calc(100% - 48px));
    margin: auto;
}

/* HERO */
#model-page .model-hero {
    padding: 13rem 0 6rem;
    position: relative;
    isolation: isolate;
    background:
        radial-gradient(circle at 85% 15%, rgba(56,189,248,.28), transparent 32%),
        radial-gradient(circle at 10% 75%, rgba(129,140,248,.24), transparent 34%),
        radial-gradient(circle at 55% 100%, rgba(52,211,153,.14), transparent 30%),
        linear-gradient(180deg, #f5f9ff, #eef2ff);
}

#model-page .model-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image: radial-gradient(rgba(79,70,229,.18) 1px, transparent 1px);
    background-size: 26px 26px;
    -webkit-mask-image: linear-gradient(180deg, #000, transparent 75%);
    mask-image: linear-gradient(180deg, #000, transparent 75%);
}

#model-page .model-hero .model-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 55px;
}

#model-page .hero-content {
    width: 100%;
    max-width: 900px;
    text-align: center;
    position: relative;
}

#model-page .hero-badge,
#model-page .section-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 16px;
    border-radius: 50px;
    color: #4338ca;
    background: #fff;
    border: 1px solid #c7d2fe;
    box-shadow: 0 6px 18px rgba(79,70,229,.1);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .1em;
    text-transform: uppercase;
}

#model-page .pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    animation: modelPulse 2s infinite;
}

#model-page .hero-content h1 {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 28px 0 22px;
    color: var(--ink);
    font-size: clamp(3.5rem, 7vw, 6rem);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -.055em;
}

#model-page .hero-content h1 span {
    padding: 0 .08em .08em;
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

#model-page .hero-content > p {
    max-width: 690px;
    margin: 0 auto;
    color: var(--text);
    font-size: 17px;
    line-height: 1.85;
}

#model-page .hero-tags {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 28px;
}

#model-page .hero-tags span {
    padding: 10px 20px;
    border-radius: 50px;
    color: #fff;
    background: var(--gradient);
    box-shadow: 0 8px 20px rgba(79,70,229,.25);
    font-size: 12px;
    font-weight: 700;
}

/* HERO VISUAL */
#model-page .hero-visual {
    width: 100%;
    border: 1px solid #fff;
    border-radius: 24px;
    overflow: hidden;
    background: rgba(255,255,255,.85);
    box-shadow: 0 30px 70px rgba(49,71,140,.18);
    backdrop-filter: blur(22px);
}

#model-page .visual-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 17px 25px;
    color: var(--muted);
    background: var(--soft);
    border-bottom: 1px solid var(--line);
    font: 11px 'JetBrains Mono', monospace;
    letter-spacing: 1px;
}

#model-page .window-dots {
    display: flex;
    gap: 7px;
}

#model-page .window-dots span {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ff5f56;
}

#model-page .window-dots span:nth-child(2) {
    background: #ffbd2e;
}

#model-page .window-dots span:nth-child(3) {
    background: #27c93f;
}

#model-page .visual-content {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    padding: 25px;
}

#model-page .visual-heading {
    grid-column: 1 / -1;
    display: flex;
    justify-content: space-between;
    color: var(--muted);
    font: 11px 'JetBrains Mono', monospace;
    margin-bottom: 5px;
}

#model-page .status-label {
    color: var(--indigo);
    font-weight: 700;
}

#model-page .visual-model {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 18px 15px;
    border-radius: 16px;
    background: var(--surface);
    border: 1px solid var(--line);
    transition: .3s ease;
}

#model-page .visual-model:hover {
    transform: translateY(-4px);
    border-color: #a5b4fc;
    box-shadow: 0 14px 28px rgba(79,70,229,.13);
}

#model-page .visual-model-icon {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 13px;
    background: linear-gradient(135deg, #e0f2fe, #e0e7ff);
    font-size: 22px;
}

#model-page .visual-model-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

#model-page .visual-model-info strong {
    color: var(--ink);
    font-size: 13px;
}

#model-page .visual-model-info span {
    color: var(--muted);
    font-size: 11px;
}

#model-page .model-indicator {
    width: 8px;
    height: 8px;
    margin-left: auto;
    flex-shrink: 0;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 4px #d1fae5;
}

#model-page .visual-result {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 5px;
    padding: 15px 18px;
    border-radius: 16px;
    background: #eef2ff;
    border: 1px solid #c7d2fe;
}

#model-page .visual-result > span {
    color: #4338ca;
    font: 700 11px 'JetBrains Mono', monospace;
}

#model-page .visual-result > div {
    display: flex;
    gap: 8px;
}

#model-page .visual-result > div span {
    min-width: 85px;
    text-align: center;
    padding: 9px 12px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 800;
}

#model-page .class-low {
    color: #be123c;
    background: #ffe4e6;
}

#model-page .class-middle {
    color: #92400e;
    background: #fef3c7;
}

#model-page .class-high {
    color: #047857;
    background: #d1fae5;
}

/* MAIN SECTION */
#model-page .model-section {
    padding: 100px 0;
    background:
        radial-gradient(circle at 5% 12%, rgba(56,189,248,.10), transparent 25%),
        radial-gradient(circle at 95% 50%, rgba(129,140,248,.11), transparent 27%),
        var(--soft);
    border-top: 1px solid var(--line);
}

#model-page .section-heading {
    text-align: center;
    max-width: 760px;
    margin: 0 auto 48px;
}

#model-page .section-heading h2 {
    color: var(--ink);
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 800;
    margin: 20px 0 14px;
    letter-spacing: -.03em;
}

#model-page .section-heading p {
    color: var(--text);
    font-size: 15px;
    line-height: 1.8;
    margin: 0;
}

/* MODEL CARDS */
#model-page .model-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 22px;
}

#model-page .model-card {
    position: relative;
    overflow: hidden;
    padding: 30px 27px 27px;
    border-radius: 24px;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
}

#model-page .model-card::before {
    content: "";
    position: absolute;
    inset: 0 0 auto;
    height: 5px;
    background: var(--model-color);
}

#model-page .model-card:hover {
    transform: translateY(-8px);
    border-color: var(--model-color);
    box-shadow: var(--shadow-hover);
}

#model-page .card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#model-page .model-icon {
    display: grid;
    place-items: center;
    width: 58px;
    height: 58px;
    border-radius: 17px;
    background: #eef2ff;
    background: color-mix(in srgb, var(--model-color) 18%, white);
    font-size: 28px;
}

#model-page .model-code {
    padding: 7px 12px;
    border-radius: 30px;
    color: #3730a3;
    color: color-mix(in srgb, var(--model-color) 45%, #172554);
    background: #eef2ff;
    background: color-mix(in srgb, var(--model-color) 14%, white);
    font: 700 11px 'JetBrains Mono', monospace;
}

#model-page .model-card h3 {
    color: var(--ink);
    font-size: 21px;
    font-weight: 800;
    margin: 25px 0 13px;
}

#model-page .model-description {
    color: var(--text);
    font-size: 13px;
    line-height: 1.85;
    min-height: 145px;
    margin: 0;
}

#model-page .card-divider {
    height: 1px;
    background: var(--line);
    margin: 22px 0;
}

#model-page .model-card h4 {
    color: var(--ink);
    font-size: 13px;
    font-weight: 800;
    margin: 0 0 14px;
}

#model-page .parameter-list {
    display: grid;
    gap: 10px;
}

#model-page .parameter-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 11px;
    background: var(--soft);
    border: 1px solid var(--line);
}

#model-page .parameter-item span {
    color: var(--text);
    font-size: 12px;
}

#model-page .parameter-item strong {
    color: var(--indigo);
    font: 700 13px 'JetBrains Mono', monospace;
}

#model-page .pros-cons {
    display: grid;
    gap: 16px;
}

#model-page .pros-cons > div {
    padding: 16px;
    border-radius: 14px;
    background: #ecfdf5;
}

#model-page .pros-cons > div + div {
    background: #fff1f2;
}

#model-page .pros-cons h4 {
    margin-bottom: 10px;
    font: 700 11px 'JetBrains Mono', monospace;
    letter-spacing: .05em;
}

#model-page .advantage-title {
    color: #047857 !important;
}

#model-page .limitation-title {
    color: #be123c !important;
}

#model-page .pros-cons ul {
    padding-left: 17px;
    margin: 0;
    color: #334155;
    font-size: 12px;
    line-height: 1.75;
}

#model-page .pros-cons li {
    margin-bottom: 6px;
}

/* PANELS */
#model-page .preprocessing-panel,
#model-page .target-panel,
#model-page .flow-panel {
    margin-top: 90px;
    padding: 45px;
    border-radius: 28px;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
}

#model-page .preprocessing-panel .section-heading,
#model-page .target-panel .section-heading,
#model-page .flow-panel .section-heading {
    margin-bottom: 35px;
}

#model-page .preprocessing-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 18px;
}

#model-page .process-card {
    position: relative;
    padding: 25px;
    border-radius: 18px;
    background: var(--soft);
    border: 1px solid var(--line);
    transition: .3s ease;
}

#model-page .process-card:hover,
#model-page .workflow-step:hover {
    transform: translateY(-5px);
    border-color: #a5b4fc;
    background: #fff;
    box-shadow: 0 16px 32px rgba(79,70,229,.12);
}

#model-page .process-number {
    position: absolute;
    top: 14px;
    right: 20px;
    color: #c7d2fe;
    font: 700 32px 'JetBrains Mono', monospace;
}

#model-page .process-icon {
    display: grid;
    place-items: center;
    width: 54px;
    height: 54px;
    margin-bottom: 20px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 8px 18px rgba(49,71,140,.11);
    font-size: 26px;
}

#model-page .process-card h3 {
    color: var(--ink);
    font-size: 16px;
    margin: 0 0 10px;
}

#model-page .process-card p {
    color: var(--text);
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* TARGET */
#model-page .target-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 18px;
}

#model-page .target-item {
    text-align: center;
    padding: 30px 18px;
    border-radius: 18px;
    border: 1px solid transparent;
    transition: .3s ease;
}

#model-page .target-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 32px rgba(49,71,140,.12);
}

#model-page .target-item > span {
    font-size: 36px;
}

#model-page .target-item h3 {
    font-size: 20px;
    font-weight: 800;
    margin: 13px 0 8px;
}

#model-page .target-item p {
    font-size: 13px;
    margin: 0;
    line-height: 1.7;
}

#model-page .target-item.low {
    background: #fff1f2;
    border-color: #fecdd3;
}

#model-page .target-item.low h3,
#model-page .target-item.low p {
    color: #9f1239;
}

#model-page .target-item.middle {
    background: #fffbeb;
    border-color: #fde68a;
}

#model-page .target-item.middle h3,
#model-page .target-item.middle p {
    color: #92400e;
}

#model-page .target-item.high {
    background: #ecfdf5;
    border-color: #a7f3d0;
}

#model-page .target-item.high h3,
#model-page .target-item.high p {
    color: #065f46;
}

/* WORKFLOW */
#model-page .workflow {
    display: grid;
    grid-template-columns: 1fr auto 1fr auto 1fr auto 1fr;
    align-items: stretch;
    gap: 13px;
}

#model-page .workflow-step {
    min-height: 165px;
    padding: 20px 15px;
    border-radius: 16px;
    background: var(--soft);
    border: 1px solid var(--line);
    transition: .3s ease;
}

#model-page .workflow-step > span {
    display: inline-grid;
    place-items: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: #fff;
    background: var(--gradient);
    font: 700 11px 'JetBrains Mono', monospace;
}

#model-page .workflow-step strong {
    display: block;
    color: var(--ink);
    font-size: 14px;
    margin: 17px 0 8px;
}

#model-page .workflow-step p {
    color: var(--text);
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
}

#model-page .workflow-arrow {
    align-self: center;
    color: #818cf8;
    font-size: 22px;
}

/* RESPONSIVE */
@media (max-width: 950px) {
    #model-page .model-grid {
        grid-template-columns: 1fr 1fr;
    }

    #model-page .workflow {
        grid-template-columns: 1fr 1fr;
    }

    #model-page .workflow-arrow {
        display: none;
    }

    #model-page .visual-content {
        grid-template-columns: 1fr;
    }

    #model-page .visual-heading,
    #model-page .visual-result {
        grid-column: auto;
    }
}

@media (max-width: 650px) {
    #model-page .model-container {
        width: min(100% - 32px, 1200px);
    }

    #model-page .model-hero {
        padding: 10rem 0 4rem;
    }

    #model-page .model-hero .model-container {
        gap: 35px;
    }

    #model-page .hero-content h1 {
        font-size: clamp(2.6rem, 12vw, 4rem);
    }

    #model-page .hero-content > p {
        font-size: 14px;
    }

    #model-page .visual-content {
        padding: 18px;
    }

    #model-page .visual-result {
        flex-direction: column;
        align-items: flex-start;
    }

    #model-page .visual-result > div {
        width: 100%;
    }

    #model-page .visual-result > div span {
        min-width: 0;
        flex: 1;
    }

    #model-page .model-grid,
    #model-page .preprocessing-grid,
    #model-page .target-grid {
        grid-template-columns: 1fr;
    }

    #model-page .preprocessing-panel,
    #model-page .target-panel,
    #model-page .flow-panel {
        padding: 25px 18px;
        margin-top: 55px;
    }

    #model-page .workflow {
        grid-template-columns: 1fr;
    }

    #model-page .model-description {
        min-height: auto;
    }
}

/* =================================
   PAGE ENTRY ANIMATION
================================= */

@keyframes modelFadeUp {
    from {
        opacity: 0;
        transform: translateY(35px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes modelZoomIn {
    from {
        opacity: 0;
        transform: scale(.94);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes modelPulse {
    0% { box-shadow: 0 0 0 0 rgba(16,185,129,.55); }
    70% { box-shadow: 0 0 0 8px rgba(16,185,129,0); }
    100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
}

#model-page .hero-content > * {
    animation: modelFadeUp .8s ease backwards;
}

#model-page .hero-content .hero-badge {
    animation-delay: .15s;
}

#model-page .hero-content h1 {
    animation-delay: .3s;
}

#model-page .hero-content > p {
    animation-delay: .45s;
}

#model-page .hero-content .hero-tags {
    animation-delay: .6s;
}

#model-page .hero-visual {
    animation: modelZoomIn .9s ease .65s backwards;
}

#model-page .section-heading {
    animation: modelFadeUp .8s ease both;
}

/* "backwards" agar efek hover kartu tetap berfungsi setelah animasi */
#model-page .model-card {
    animation: modelFadeUp .7s ease backwards;
    transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
}

#model-page .model-card:nth-child(1) {
    animation-delay: .15s;
}

#model-page .model-card:nth-child(2) {
    animation-delay: .3s;
}

#model-page .model-card:nth-child(3) {
    animation-delay: .45s;
}

#model-page .preprocessing-panel,
#model-page .target-panel,
#model-page .flow-panel {
    animation: modelFadeUp .8s ease backwards;
}

/* Mengurangi animasi jika pengguna memilih reduced motion */
@media (prefers-reduced-motion: reduce) {
    #model-page *,
    #model-page *::before,
    #model-page *::after {
        animation: none !important;
        transform: none !important;
        transition: none !important;
    }
}

</style>

<?php include 'components/footer.php'; ?>