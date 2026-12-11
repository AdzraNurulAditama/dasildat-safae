<style>
/* ===== EDUPREDICT FOOTER ===== */
.custom-footer {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #0f172a 0%, #172554 55%, #1e3a8a 100%);
    color: #fff;
    padding: 65px 0 22px;
    margin-top: auto;
    font-family: inherit;
}

.custom-footer::before {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: rgba(14, 165, 233, 0.13);
    filter: blur(70px);
    top: -180px;
    right: 8%;
    pointer-events: none;
}

.custom-footer::after {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(99, 102, 241, 0.15);
    filter: blur(75px);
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
    color: #fff;
    text-decoration: none;
    font-size: 1.65rem;
    font-weight: 800;
    letter-spacing: -0.8px;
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
    box-shadow: 0 6px 20px rgba(14, 165, 233, 0.25);
}

.footer-description {
    color: #a5b4fc;
    font-size: 0.93rem;
    line-height: 1.8;
    max-width: 390px;
    margin-top: 17px;
}

.footer-tagline {
    display: inline-block;
    margin-top: 18px;
    padding: 7px 13px;
    border: 1px solid rgba(125, 211, 252, 0.25);
    border-radius: 30px;
    color: #7dd3fc;
    background: rgba(14, 165, 233, 0.08);
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.4px;
}

.footer-heading {
    color: #fff;
    font-size: 0.95rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.footer-heading::after {
    content: "";
    display: block;
    width: 30px;
    height: 3px;
    margin-top: 9px;
    border-radius: 5px;
    background: #38bdf8;
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.footer-link {
    color: #a5b4fc;
    text-decoration: none;
    font-size: 0.88rem;
    transition: 0.3s ease;
}

.footer-link i {
    margin-right: 7px;
    color: #38bdf8;
    font-size: 0.8rem;
}

.footer-link:hover {
    color: #fff;
    padding-left: 5px;
}

.footer-contact {
    color: #a5b4fc;
    font-size: 0.88rem;
    line-height: 1.8;
}

.footer-contact i {
    color: #38bdf8;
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
    border: 1px solid rgba(148, 163, 184, 0.2);
    background: rgba(255, 255, 255, 0.06);
    color: #bae6fd;
    text-decoration: none;
    transition: 0.3s ease;
}

.social-icon:hover {
    background: #0ea5e9;
    border-color: #0ea5e9;
    color: #fff;
    transform: translateY(-4px);
}

.footer-divider {
    position: relative;
    z-index: 1;
    height: 1px;
    background: rgba(148, 163, 184, 0.18);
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
    color: #94a3b8;
    font-size: 0.82rem;
    margin: 0;
}

.footer-bottom-text {
    color: #64748b;
    font-size: 0.8rem;
    margin: 0;
}

.footer-bottom-text span {
    color: #38bdf8;
    font-weight: 600;
}

@media (max-width: 767px) {
    .custom-footer {
        padding: 45px 0 20px;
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
