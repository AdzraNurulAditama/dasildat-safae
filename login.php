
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
        * {
            box-sizing: border-box;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: #0f172a !important;
            color: #e2e8f0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.09), transparent 32%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.07), transparent 32%),
                linear-gradient(180deg, #0f172a 0%, #111c32 55%, #0f172a 100%) !important;
        }

        body::before {
            content: '';
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.08), transparent 70%);
            top: -250px;
            right: -150px;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.07), transparent 70%);
            bottom: -220px;
            left: -120px;
            pointer-events: none;
            z-index: 0;
        }

        #tailwind-scope {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            color: #e2e8f0;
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
            background: rgba(56, 189, 248, 0.09);
            border: 1px solid rgba(56, 189, 248, 0.25);
            color: #7dd3fc;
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
            background: #38bdf8;
            box-shadow: 0 0 10px #38bdf8;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            50% {
                opacity: 0.4;
            }
        }

        .hero-title {
            margin: 26px 0 20px;
            color: #f8fafc;
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
        }

        .hero-highlight {
            color: #38bdf8;
        }

        .hero-description {
            max-width: 570px;
            color: #94a3b8;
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
            background: rgba(30, 41, 59, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 18px;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(56, 189, 248, 0.4);
            background: rgba(30, 41, 59, 0.9);
        }

        .feature-icon {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: rgba(56, 189, 248, 0.12);
            color: #38bdf8;
            font-size: 21px;
        }

        .feature-card h4 {
            margin: 2px 0 7px;
            color: #f1f5f9;
            font-size: 13px;
            font-weight: 800;
        }

        .feature-card p {
            margin: 0;
            color: #94a3b8;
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
            background: rgba(30, 41, 59, 0.82);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 28px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(24px);
        }

        .login-card::before {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            top: -100px;
            right: -80px;
            border-radius: 50%;
            background: rgba(56, 189, 248, 0.08);
            pointer-events: none;
        }

        .login-heading {
            position: relative;
            margin-bottom: 32px;
        }

        .login-heading h2 {
            color: #f8fafc;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-heading p {
            color: #94a3b8;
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
            border: 1px solid rgba(248, 113, 113, 0.3);
            border-radius: 12px;
            background: rgba(127, 29, 29, 0.2);
            color: #fca5a5;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label-custom {
            display: block;
            margin-bottom: 9px;
            color: #cbd5e1;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .form-control-custom {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #475569;
            border-radius: 12px;
            outline: none;
            background: rgba(15, 23, 42, 0.7);
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .form-control-custom::placeholder {
            color: #64748b;
        }

        .form-control-custom:focus {
            border-color: #38bdf8;
            background: rgba(15, 23, 42, 0.95);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
            color: #f8fafc;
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
            color: #7dd3fc;
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle-btn:hover {
            color: #bae6fd;
        }

        .login-button {
            position: relative;
            width: 100%;
            min-height: 54px;
            margin-top: 8px;
            overflow: hidden;
            border: none;
            border-radius: 12px;
            background: #38bdf8;
            color: #0f172a;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-button:hover {
            background: #7dd3fc;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.18);
        }

        .login-button:active {
            transform: scale(0.99);
        }

        .register-link {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid rgba(148, 163, 184, 0.15);
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        .register-link a {
            margin-left: 5px;
            color: #38bdf8;
            font-weight: 800;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #bae6fd;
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
                padding: 26px 22px;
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
                label.style.color = '#38bdf8';
            }
        });

        input.addEventListener('blur', () => {
            const label = input.closest('.form-group').querySelector('label');

            if (label) {
                label.style.color = '#cbd5e1';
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
