
<style>
/* ===== EDUPREDICT FOOTER ===== */
.custom-footer {
    --ink-900: #0f172a;
    --ink-700: #334155;
    --ink-500: #64748b;
    --ink-400: #94a3b8;
    --line: #e2e8f0;
    --brand: #0ea5e9;
    --brand-dark: #0284c7;
    --accent: #6366f1;

    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at 8% 0%, rgba(14, 165, 233, 0.10), transparent 36%),
        radial-gradient(circle at 95% 100%, rgba(99, 102, 241, 0.10), transparent 38%),
        linear-gradient(180deg, #ffffff 0%, #f3f8ff 100%);
    color: var(--ink-700);
    padding: 65px 0 22px;
    margin-top: auto;
    font-family: inherit;
    border-top: 1px solid var(--line);
    border-radius: 32px 32px 0 0;
    box-shadow: 0 -18px 50px rgba(30, 64, 175, 0.07);
}

/* Garis aksen gradient di tepi atas footer */
.custom-footer .footer-content::before {
    content: "";
    position: absolute;
    top: -65px;
    left: 50%;
    transform: translateX(-50%);
    width: 140px;
    height: 4px;
    border-radius: 0 0 8px 8px;
    background: linear-gradient(90deg, #0ea5e9, #6366f1, #ec4899);
}

.custom-footer::before {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: rgba(14, 165, 233, 0.14);
    filter: blur(75px);
    top: -190px;
    right: 8%;
    pointer-events: none;
}

.custom-footer::after {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(99, 102, 241, 0.13);
    filter: blur(80px);
    bottom: -180px;
    left: 10%;
    pointer-events: none;
}

.footer-content {
    position: relative;
    z-index: 1;
}

.footer-brand {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    color: var(--ink-900);
    text-decoration: none;
    font-size: 1.65rem;
    font-weight: 800;
    letter-spacing: -0.8px;
    transition: color 0.2s ease;
}

.footer-brand:hover {
    color: var(--brand-dark);
}

.footer-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 13px;
    background: linear-gradient(135deg, #0ea5e9, #6366f1);
    color: #fff;
    font-size: 1.35rem;
    box-shadow: 0 10px 24px rgba(14, 165, 233, 0.35);
    transition: transform 0.3s ease;
}

.footer-brand:hover .footer-logo {
    transform: rotate(-8deg) scale(1.06);
}

.footer-description {
    color: var(--ink-500);
    font-size: 0.93rem;
    line-height: 1.8;
    max-width: 390px;
    margin-top: 17px;
}

.footer-tagline {
    display: inline-block;
    margin-top: 18px;
    padding: 8px 14px;
    border: 1px solid rgba(14, 165, 233, 0.28);
    border-radius: 30px;
    color: var(--brand-dark);
    background: #ffffff;
    box-shadow: 0 4px 14px rgba(14, 165, 233, 0.10);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.4px;
}

.footer-heading {
    color: var(--ink-900);
    font-size: 0.95rem;
    font-weight: 800;
    margin-bottom: 20px;
}

.footer-heading::after {
    content: "";
    display: block;
    width: 34px;
    height: 3px;
    margin-top: 9px;
    border-radius: 5px;
    background: linear-gradient(90deg, #0ea5e9, #6366f1);
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.footer-link {
    color: var(--ink-500);
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 500;
    transition: 0.3s ease;
}

.footer-link i {
    margin-right: 7px;
    color: var(--brand);
    font-size: 0.8rem;
}

.footer-link:hover {
    color: var(--brand-dark);
    padding-left: 5px;
}

.footer-contact {
    color: var(--ink-500);
    font-size: 0.88rem;
    line-height: 1.8;
}

.footer-contact i {
    color: var(--brand);
    margin-right: 9px;
}

.footer-social {
    display: flex;
    gap: 10px;
    margin-top: 18px;
}

.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border-radius: 11px;
    border: 1px solid var(--line);
    background: #ffffff;
    color: var(--brand-dark);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    text-decoration: none;
    transition: 0.3s ease;
}

.social-icon:hover {
    background: linear-gradient(135deg, #0ea5e9, #6366f1);
    border-color: transparent;
    color: #fff;
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(99, 102, 241, 0.32);
}

.footer-divider {
    position: relative;
    z-index: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--line) 15%, var(--line) 85%, transparent);
    margin: 45px 0 20px;
}

.footer-bottom {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.footer-copyright {
    color: var(--ink-500);
    font-size: 0.82rem;
    margin: 0;
}

.footer-bottom-text {
    color: var(--ink-400);
    font-size: 0.8rem;
    margin: 0;
}

.footer-bottom-text span {
    background: linear-gradient(90deg, #0284c7, #6366f1);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: var(--brand-dark);
    font-weight: 700;
}

@media (max-width: 767px) {
    .custom-footer {
        padding: 45px 0 20px;
        border-radius: 24px 24px 0 0;
    }

    .custom-footer .footer-content::before {
        top: -45px;
    }

    .footer-bottom {
        justify-content: center;
        text-align: center;
    }

    .footer-divider {
        margin: 30px 0 20px;
    }
}
</style>

<footer class="custom-footer">
    <div class="container footer-content">

        <div class="row g-5">

            <!-- BRAND -->
            <div class="col-lg-5 col-md-6">
                <a href="index.php" class="footer-brand">
                    <span class="footer-logo">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                    EduPredict
                </a>

                <p class="footer-description">
                    Platform prediksi performa akademik siswa
                    yang membantu memahami pola belajar melalui
                    analisis data dan machine learning.
                </p>

                <div class="footer-tagline">
                    <i class="bi bi-stars me-1"></i>
                    Understand Learning. Predict Performance.
                </div>
            </div>

            <!-- NAVIGATION -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">Explore</h6>

                <div class="footer-links">
                    <a href="index.php" class="footer-link">
                        <i class="bi bi-house-door"></i> Home
                    </a>

                    <a href="predict_manual.php" class="footer-link">
                        <i class="bi bi-pencil-square"></i> Prediksi Manual
                    </a>

                    <a href="predict_csv.php" class="footer-link">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Prediksi Dataset
                    </a>
                </div>
            </div>

            <!-- INFORMATION -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">About EduPredict</h6>

                <p class="footer-contact">
                    <i class="bi bi-graph-up-arrow"></i>
                    Analisis performa akademik siswa
                </p>

                <p class="footer-contact">
                    <i class="bi bi-cpu"></i>
                    Machine Learning Classification
                </p>

                <p class="footer-contact">
                    <i class="bi bi-database"></i>
                    Based on Student Academic Dataset
                </p>

                <div class="footer-social">
                    <a href="#" class="social-icon" title="GitHub">
                        <i class="bi bi-github"></i>
                    </a>
                    <a href="#" class="social-icon" title="Email">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <p class="footer-copyright">
                &copy; <?php echo date("Y"); ?> EduPredict. All rights reserved.
            </p>

            <p class="footer-bottom-text">
                Powered by <span>Data & Machine Learning</span>
            </p>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>