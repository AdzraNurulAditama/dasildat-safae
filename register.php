
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/database.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // CHECK EMAIL
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (!$check) {
        $error = "Terjadi kesalahan saat memeriksa alamat email.";
    } elseif (mysqli_num_rows($check) > 0) {
        $error = "Alamat email tersebut sudah terdaftar di dalam sistem kami.";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi kata sandi tidak cocok dengan input pertama.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password)
                  VALUES ('$username', '$email', '$hash')";

        if (mysqli_query($conn, $query)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';

            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memproses pendaftaran. Terjadi kesalahan pada database.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Learnlytics</title>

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
            --brand-soft: #e0f2fe;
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
            z-index: 0;
            pointer-events: none;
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
            z-index: 0;
            pointer-events: none;
            filter: blur(10px);
        }

        #tailwind-scope {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            color: var(--ink-700);
        }

        .register-wrapper {
            max-width: 1240px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 60px 24px;
            display: flex;
            align-items: center;
        }

        .register-grid {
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

        .register-card {
            position: relative;
            padding: 38px 40px;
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
        .register-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }

        .register-card::before {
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

        .register-heading {
            position: relative;
            margin-bottom: 26px;
        }

        .register-heading h2 {
            color: var(--ink-900);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .register-heading p {
            color: var(--ink-500);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 18px;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 600;
        }

        .success-message {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 18px;
            border: 1px solid #a7f3d0;
            border-left: 4px solid #10b981;
            border-radius: 12px;
            background: #ecfdf5;
            color: #047857;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label-custom {
            display: block;
            margin-bottom: 8px;
            color: var(--ink-700);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .form-control-custom {
            width: 100%;
            padding: 13px 16px;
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
            display: flex;
            align-items: center;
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
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle-btn:hover {
            color: var(--accent);
        }

        .strength-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 10px;
        }

        .strength-track {
            height: 5px;
            flex-grow: 1;
            overflow: hidden;
            border-radius: 20px;
            background: #e2e8f0;
        }

        .strength-bar {
            width: 0%;
            height: 100%;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .strength-text {
            min-width: 55px;
            color: var(--ink-400);
            font-family: 'Space Mono', monospace;
            font-size: 9px;
            font-weight: 700;
            text-align: right;
            text-transform: uppercase;
        }

        .register-button {
            position: relative;
            width: 100%;
            min-height: 54px;
            margin-top: 5px;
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

        .register-button:hover {
            background: linear-gradient(135deg, #38bdf8 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.35);
        }

        .register-button:active {
            transform: scale(0.99);
        }

        .signin-link {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            color: var(--ink-500);
            font-size: 12px;
            text-align: center;
        }

        .signin-link a {
            margin-left: 5px;
            color: var(--brand-dark);
            font-weight: 800;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .signin-link a:hover {
            color: var(--accent);
        }

        @media (max-width: 991px) {
            .register-grid {
                grid-template-columns: 1fr;
                gap: 40px;
                max-width: 620px;
                margin: 0 auto;
            }

            .register-wrapper {
                padding-top: 50px;
                padding-bottom: 50px;
            }

            .hero-title {
                font-size: 44px;
            }
        }

        @media (max-width: 575px) {
            .register-wrapper {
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

            .register-card {
                padding: 30px 22px;
                border-radius: 22px;
            }

            .register-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div id="tailwind-scope">
    <div class="register-wrapper">
        <div class="register-grid">

            <!-- BAGIAN INFORMASI -->
            <div data-aos="fade-right" data-aos-duration="1000">

                <div class="brand-label">
                    <span class="brand-dot"></span>
                    Learnlytics Analytics System
                </div>

                <h1 class="hero-title">
                    Join The Future of
                    <br>
                    <span class="hero-highlight">Academic Analytics</span>
                </h1>

                <p class="hero-description">
                    Buat akun untuk mengakses sistem prediksi performa akademik
                    berbasis machine learning dan mengeksplorasi hasil analisis
                    data pendidikan melalui Learnlytics.
                </p>

                <div class="feature-grid">

                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <div>
                            <h4>Academic Analytics</h4>
                            <p>
                                Analisis data pendidikan untuk memahami
                                karakteristik dan performa akademik siswa.
                            </p>
                        </div>
                    </div>

                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <h4>Machine Learning</h4>
                            <p>
                                Manfaatkan model klasifikasi untuk memprediksi
                                tingkat performa akademik siswa.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- BAGIAN FORM REGISTER -->
            <div data-aos="fade-left" data-aos-duration="1000">

                <div class="register-card">

                    <div class="register-heading">
                        <h2>Create Account</h2>
                        <p>
                            Daftarkan akun baru untuk mengakses seluruh
                            fitur analisis Learnlytics.
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="success-message">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-group">
                            <label class="form-label-custom">Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control-custom"
                                placeholder="Contoh: adzranurul"
                                value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                autocomplete="username"
                                required
                            >
                        </div>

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
                                    placeholder="Buat kata sandi"
                                    autocomplete="new-password"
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

                            <div class="strength-wrapper">
                                <div class="strength-track">
                                    <div id="strength-bar" class="strength-bar"></div>
                                </div>
                                <span id="strength-text" class="strength-text">None</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom">Konfirmasi Kata Sandi</label>

                            <div class="password-wrapper">
                                <input
                                    type="password"
                                    name="confirm_password"
                                    id="confirm-field"
                                    class="form-control-custom"
                                    placeholder="Ulangi kata sandi"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    id="toggle-confirm"
                                    class="password-toggle-btn"
                                >
                                    SHOW
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="register" class="register-button">
                            <i class="bi bi-person-plus-fill me-2"></i>
                            Create Account
                        </button>

                    </form>

                    <div class="signin-link">
                        Sudah memiliki akun?
                        <a href="login.php">Sign In</a>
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

    // Input focus effect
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
    const makeToggleable = (fieldId, btnId) => {
        const field = document.getElementById(fieldId);
        const btn = document.getElementById(btnId);

        if (field && btn) {
            btn.addEventListener('click', () => {
                const isPassword = field.type === 'password';

                field.type = isPassword ? 'text' : 'password';
                btn.textContent = isPassword ? 'HIDE' : 'SHOW';
            });
        }
    };

    makeToggleable('password-field', 'toggle-password');
    makeToggleable('confirm-field', 'toggle-confirm');

    // Password strength indicator
    const passField = document.getElementById('password-field');
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');

    if (passField && strengthBar && strengthText) {
        passField.addEventListener('input', () => {
            const val = passField.value;
            let score = 0;

            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (val.length === 0) {
                strengthBar.style.width = '0%';
                strengthBar.style.backgroundColor = 'transparent';
                strengthText.textContent = 'None';
                strengthText.style.color = '#94a3b8';
            } else if (score <= 1) {
                strengthBar.style.width = '33%';
                strengthBar.style.backgroundColor = '#ef4444';
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#dc2626';
            } else if (score <= 3) {
                strengthBar.style.width = '66%';
                strengthBar.style.backgroundColor = '#eab308';
                strengthText.textContent = 'Medium';
                strengthText.style.color = '#a16207';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.style.backgroundColor = '#10b981';
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#059669';
            }
        });
    }
</script>

</body>
</html>