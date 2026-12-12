<?php

$host = "127.0.0.1";
$user = "root";
$pass = "190606";
$db   = "education_ml";

/* =========================
DATABASE CONNECTION
========================= */

$conn = mysqli_connect(
    $host,
    $user,
    $pass,
    $db
);

/* =========================
CHECK CONNECTION
========================= */

if(!$conn){

    die(
        "Koneksi database gagal: "
        . mysqli_connect_error()
    );
}

/* =========================
SET UTF8
========================= */

mysqli_set_charset(
    $conn,
    "utf8"
);

// Riwayat prediksi pendidikan terpisah dari tabel gaming lama.
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS education_history (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    features_json LONGTEXT NOT NULL,
    prediction_result VARCHAR(10) NOT NULL,
    confidence DECIMAL(6,2) NULL,
    algorithm VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_education_history_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

?>
