<style>
.custom-footer {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at 0% 100%, rgba(14, 165, 233, 0.10), transparent 35%),
        radial-gradient(circle at 100% 0%, rgba(99, 102, 241, 0.10), transparent 35%),
        #ffffff;
    border-top: 1px solid #e2e8f0;
    padding: 56px 0 22px 0;
    margin-top: auto;
    font-family: inherit;
}

/* Garis aksen di atas footer */
.custom-footer::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0284c7, #4f46e5, #7c3aed);
}

.footer-brand {
    font-weight: 800;
    color: #0f172a;
    font-size: 1.35rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 11px;
    letter-spacing: -0.5px;
}

.footer-brand:hover {
    color: #3730a3;
}

.footer-brand i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 13px;
    background: linear-gradient(135deg, #0284c7, #4f46e5);
    box-shadow: 0 8px 18px rgba(79, 70, 229, 0.3);
    color: #ffffff;
    font-size: 1.35rem;
    transition: transform 0.25s ease;
}

.footer-brand:hover i {
    transform: rotate(-8deg) scale(1.06);
}

.footer-text {
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.7;
    margin-top: 14px;
}

.custom-footer .d-flex {
    flex-wrap: wrap;
}

.footer-link {
    color: #334155;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9rem;
    padding: 6px 0;
    background: linear-gradient(90deg, #0284c7, #4f46e5) left bottom / 0 2px no-repeat;
    transition: color 0.3s ease, background-size 0.3s ease;
}

.footer-link:hover,
.footer-link:focus-visible {
    color: #3730a3;
    background-size: 100% 2px;
}

.footer-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #c7d2fe, transparent);
    margin: 32px 0 20px 0;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background-color: #eef2ff;
    color: #4338ca;
    text-decoration: none;
    font-size: 1.15rem;
    transition: all 0.3s ease;
    border: 1px solid #c7d2fe;
}

.social-icon:hover {
    background: linear-gradient(135deg, #0284c7, #4f46e5);
    border-color: transparent;
    color: #ffffff;
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(79, 70, 229, 0.28);
}

@media (prefers-reduced-motion: reduce) {
    .footer-brand i,
    .footer-link,
    .social-icon {
        transition: none;
    }

    .footer-brand:hover i,
    .social-icon:hover {
        transform: none;
    }
}
</style>

<footer class="custom-footer">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6 mb-4 mb-md-0 text-center text-md-start">
                <a href="index.php" class="footer-brand">
                    <i class="bi bi-mortarboard-fill"></i> EduPredict
                </a>
                <p class="footer-text mb-0 pe-md-5">
                    Understand Learning. Predict Performance.<br>
                    Membantu menganalisis pola belajar siswa
                    untuk memprediksi tingkat performa akademik.
                </p>
            </div>

            <div class="col-md-6 text-center text-md-end">
                <div class="d-flex justify-content-center justify-content-md-end gap-4 mb-3">
                    <a href="index.php" class="footer-link">Home</a>
                    <a href="predict_manual.php" class="footer-link">Prediksi Manual</a>
                    <a href="predict_csv.php" class="footer-link">Prediksi Dataset</a>
                </div>

                <div class="d-flex justify-content-center justify-content-md-end gap-2">
                    <a href="#" class="social-icon" title="Github">
                        <i class="bi bi-github"></i>
                    </a>
                    <a href="#" class="social-icon" title="Email">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-divider"></div>

        <div class="text-center">
            <p class="footer-text mb-0" style="font-size: 0.85rem;">
                &copy; <?php echo date("Y"); ?> EduPredict. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>