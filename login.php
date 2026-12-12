
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/database.php';

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if ($query && mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }

            exit;
        } else {
            $error = "Kombinasi password yang Anda masukkan tidak sesuai.";
        }
    } else {
        $error = "Alamat email tersebut belum terdaftar di sistem kami.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Learnlytics</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

        * {
            box-sizing: border-box;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: var(--bg) !important;
            color: var(--ink-700);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            background:
                radial-gradient(circle at 0% 0%, rgba(14, 165, 233, 0.13), transparent 38%),
                radial-gradient(circle at 100% 100%, rgba(99, 102, 241, 0.11), transparent 38%),
                linear-gradient(180deg, #f8fbff 0%, #f1f6fd 100%) !important;
            background-attachment: fixed !important;
        }

        /* Pola titik halus */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(15, 23, 42, 0.07) 1px, transparent 1px);
            background-size: 26px 26px;
            -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 78%);
            mask-image: radial-gradient(ellipse at center, #000 30%, transparent 78%);
            pointer-events: none;
            z-index: 0;
        }

        /* Glow dekoratif */
        body::after {
            content: '';
            position: fixed;
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.16), transparent 70%);
            top: -240px;
            right: -160px;
            filter: blur(10px);
            pointer-events: none;
            z-index: 0;
        }

        #tailwind-scope {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            color: var(--ink-700);
        }

        .login-wrapper {
            max-width: 1240px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 60px 24px;
            display: flex;
            align-items: center;
        }

        .login-grid {
            display: grid;
            grid-template-columns: 7fr 5fr;
            align-items: center;
            gap: 64px;
            width: 100%;
        }

        .brand-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            border-radius: 50px;
            background: #ffffff;
            border: 1px solid rgba(14, 165, 233, 0.28);
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.10);
            color: var(--brand-dark);
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--brand);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.18);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            50% {
                opacity: 0.4;
            }
        }

        .hero-title {
            margin: 26px 0 20px;
            color: var(--ink-900);
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
        }

        .hero-highlight {
            background: linear-gradient(90deg, #0284c7 0%, #0ea5e9 45%, #6366f1 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }

        .hero-description {
            max-width: 570px;
            color: var(--ink-500);
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 0;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 34px;
        }

        .feature-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(14, 165, 233, 0.45);
            box-shadow: 0 14px 34px rgba(14, 165, 233, 0.16);
        }

        .feature-icon {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: linear-gradient(135deg, #e0f2fe 0%, #e0e7ff 100%);
            border: 1px solid rgba(14, 165, 233, 0.18);
            color: var(--brand-dark);
            font-size: 21px;
        }

        .feature-card h4 {
            margin: 2px 0 7px;
            color: var(--ink-900);
            font-size: 13px;
            font-weight: 800;
        }

        .feature-card p {
            margin: 0;
            color: var(--ink-500);
            font-size: 11px;
            line-height: 1.7;
        }

        .login-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 550px;
            padding: 40px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 28px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 24px 60px rgba(30, 64, 175, 0.12);
            backdrop-filter: blur(20px);
        }

        /* Garis aksen gradient di atas kartu */
        .login-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }

        .login-card::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            top: -110px;
            right: -90px;
            border-radius: 50%;
            background: rgba(14, 165, 233, 0.10);
            pointer-events: none;
        }

        .login-heading {
            position: relative;
            margin-bottom: 32px;
        }

        .login-heading h2 {
            color: var(--ink-900);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .login-heading p {
            color: var(--ink-500);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 22px;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label-custom {
            display: block;
            margin-bottom: 9px;
            color: var(--ink-700);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .form-control-custom {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            outline: none;
            background: #f8fafc;
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            transition: all 0.25s ease;
        }

        .form-control-custom::placeholder {
            color: var(--ink-400);
        }

        .form-control-custom:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .form-control-custom:focus {
            border-color: var(--brand);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.14);
            color: var(--ink-900);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control-custom {
            padding-right: 75px;
        }

        .password-toggle-btn {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--brand-dark);
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle-btn:hover {
            color: var(--accent);
        }

        .login-button {
            position: relative;
            width: 100%;
            min-height: 54px;
            margin-top: 8px;
            overflow: hidden;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.30);
            transition: all 0.3s ease;
        }

        .login-button:hover {
            background: linear-gradient(135deg, #38bdf8 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.35);
        }

        .login-button:active {
            transform: scale(0.99);
        }

        .register-link {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid var(--line);
            color: var(--ink-500);
            font-size: 12px;
            text-align: center;
        }

        .register-link a {
            margin-left: 5px;
            color: var(--brand-dark);
            font-weight: 800;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: var(--accent);
        }

        @media (max-width: 991px) {
            .login-grid {
                grid-template-columns: 1fr;
                gap: 40px;
                max-width: 620px;
                margin: 0 auto;
            }

            .login-wrapper {
                padding-top: 50px;
                padding-bottom: 50px;
            }

            .hero-title {
                font-size: 44px;
            }

            .login-card {
                min-height: 520px;
            }
        }

        @media (max-width: 575px) {
            .login-wrapper {
                padding: 35px 18px;
            }

            .hero-title {
                font-size: 36px;
                letter-spacing: -1px;
            }

            .hero-description {
                font-size: 13px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .login-card {
                min-height: 500px;
                padding: 28px 22px;
                border-radius: 22px;
            }

            .login-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div id="tailwind-scope">
    <div class="login-wrapper">
        <div class="login-grid">

            <!-- BAGIAN INFORMASI -->
            <div data-aos="fade-right" data-aos-duration="1000">

                <div class="brand-label">
                    <span class="brand-dot"></span>
                    Learnlytics Analytics System
                </div>

                <h1 class="hero-title">
                    Welcome Back To
                    <br>
                    <span class="hero-highlight">Learnlytics Portal</span>
                </h1>

                <p class="hero-description">
                    Masuk menggunakan akun Anda untuk mengakses sistem analisis
                    performa akademik, melihat riwayat prediksi, serta menjalankan
                    pengujian model machine learning.
                </p>

                <div class="feature-grid">

                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h4>Instant Analytics</h4>
                            <p>
                                Lakukan prediksi performa akademik berdasarkan
                                indikator dan karakteristik siswa.
                            </p>
                        </div>
                    </div>

                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-spreadsheet"></i>
                        </div>
                        <div>
                            <h4>CSV Prediction</h4>
                            <p>
                                Unggah dataset CSV untuk melakukan prediksi
                                terhadap beberapa data sekaligus.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- BAGIAN FORM LOGIN -->
            <div data-aos="fade-left" data-aos-duration="1000">

                <div class="login-card">

                    <div class="login-heading">
                        <h2>Login Account</h2>
                        <p>
                            Masukkan email dan kata sandi untuk mengakses
                            akun Learnlytics Anda.
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-group">
                            <label class="form-label-custom">Alamat Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control-custom"
                                placeholder="nama@email.com"
                                value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom">Kata Sandi</label>

                            <div class="password-wrapper">
                                <input
                                    type="password"
                                    name="password"
                                    id="password-field"
                                    class="form-control-custom"
                                    placeholder="Masukkan kata sandi"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    id="toggle-password"
                                    class="password-toggle-btn"
                                >
                                    SHOW
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="login" class="login-button">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Sign In
                        </button>

                    </form>

                    <div class="register-link">
                        Belum memiliki akun?
                        <a href="register.php">Buat Akun Baru</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 800
    });

    // Mengubah warna label saat input difokuskan
    document.querySelectorAll('.form-group input').forEach(input => {
        input.addEventListener('focus', () => {
            const label = input.closest('.form-group').querySelector('label');

            if (label) {
                label.style.color = '#0284c7';
            }
        });

        input.addEventListener('blur', () => {
            const label = input.closest('.form-group').querySelector('label');

            if (label) {
                label.style.color = '#334155';
            }
        });
    });

    // Toggle visibility password
    const passwordField = document.getElementById('password-field');
    const togglePasswordBtn = document.getElementById('toggle-password');

    if (togglePasswordBtn && passwordField) {
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordField.type === 'password';

            passwordField.type = isPassword ? 'text' : 'password';
            togglePasswordBtn.textContent = isPassword ? 'HIDE' : 'SHOW';
        });
    }
</script>

</body>
</html>