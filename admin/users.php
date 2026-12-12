<?php
session_start();

require_once __DIR__ . '/../config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

/* =========================
HAPUS USER
========================= */

if(isset($_GET['delete'])){

    $id = (int) $_GET['delete'];

    // Mencegah admin menghapus akunnya sendiri
    if($id != $_SESSION['user_id']){

        mysqli_query(
            $conn,
            "DELETE FROM users
             WHERE id='$id'"
        );

    }

    header("Location: users.php");
    exit;
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM users
     ORDER BY id DESC"
);

include '../components/header_admin.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* 1. Global Background */
body {
    background-color: #f5f8ff;
    background-image:
        radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.10) 0px, transparent 45%),
        radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 45%);
    background-attachment: fixed;
    color: #0f172a;
}

.admin-page-wrapper {
    min-height: calc(100vh - 80px);
    padding-top: 36px;
    padding-bottom: 80px;
}

/* 2. Animasi Masuk */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-up {
    animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}

/* 3. Banner Judul */
.admin-page-wrapper .container > .animate-fade-up:first-child {
    position: relative;
    overflow: hidden;
    padding: 36px 34px;
    border-radius: 28px;
    background: linear-gradient(135deg, #0284c7, #4f46e5);
    box-shadow: 0 22px 48px rgba(79, 70, 229, 0.25);
}
.admin-page-wrapper .container > .animate-fade-up:first-child::after {
    content: "";
    position: absolute;
    right: -70px;
    top: -120px;
    width: 290px;
    height: 290px;
    border-radius: 50%;
    border: 46px solid rgba(255, 255, 255, 0.12);
    pointer-events: none;
}
.admin-page-wrapper .rounded-pill {
    background: #ffffff !important;
    color: #3730a3 !important;
}
.page-title {
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    letter-spacing: -0.5px;
    color: #ffffff;
}
.admin-page-wrapper .page-title + .text-muted {
    color: #eef2ff !important;
}

/* 4. Card Container */
.glass-table-card {
    background: #ffffff;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 14px 38px rgba(49, 71, 140, 0.10);
    overflow: hidden;
}

/* 5. Custom Table Styling */
.table-custom { margin-bottom: 0; }
.table-custom thead th {
    background: #eef2ff !important;
    border-bottom: 1px solid #c7d2fe;
    color: #3730a3;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
    padding: 18px 24px;
}
.table-custom tbody td {
    padding: 17px 24px;
    vertical-align: middle;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
    white-space: nowrap;
    transition: background-color 0.2s ease;
}
.table-custom tbody tr:hover td {
    background-color: #f8faff;
}
.table-custom tbody tr td:first-child {
    box-shadow: inset 0 0 0 0 #4f46e5;
}
.table-custom tbody tr:hover td:first-child {
    box-shadow: inset 4px 0 0 0 #4f46e5;
}
.table-custom tbody tr:last-child td { border-bottom: none; }

/* 6. User Avatar Initial */
.avatar-initial {
    width: 46px; height: 46px;
    flex-shrink: 0;
    border-radius: 15px;
    display: flex; justify-content: center; align-items: center;
    font-weight: 800;
    font-size: 1.1rem;
    background: linear-gradient(135deg, #0284c7, #4f46e5);
    box-shadow: 0 8px 16px rgba(79, 70, 229, 0.22);
    color: #ffffff;
    margin-right: 14px;
}
.table-custom tbody tr:nth-child(3n+2) .avatar-initial {
    background: linear-gradient(135deg, #7c3aed, #a21caf);
}
.table-custom tbody tr:nth-child(3n) .avatar-initial {
    background: linear-gradient(135deg, #047857, #0e7490);
}

/* 7. Badges */
.badge-role {
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.role-admin {
    background: #ede9fe;
    color: #5b21b6;
    border: 1px solid #ddd6fe;
}
.role-user {
    background: #e0f2fe;
    color: #075985;
    border: 1px solid #bae6fd;
}

/* 8. Action Button (Delete) */
.btn-delete {
    color: #be123c;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    width: 40px; height: 40px;
    border-radius: 12px;
    display: inline-flex; justify-content: center; align-items: center;
    transition: all 0.2s ease;
}
.btn-delete:hover,
.btn-delete:focus-visible {
    color: #ffffff;
    background: #e11d48;
    border-color: #e11d48;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(225, 29, 72, 0.28);
}

@media (max-width: 575px) {
    .admin-page-wrapper { padding-top: 20px; }
    .admin-page-wrapper .container > .animate-fade-up:first-child { padding: 26px 20px; }
}
@media (prefers-reduced-motion: reduce) {
    .animate-fade-up { animation: none; }
    .table-custom tbody td, .btn-delete { transition: none; }
}
</style>

<div class="admin-page-wrapper">
<div class="container">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 animate-fade-up">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(139,92,246,0.1); color: #8b5cf6; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px;">
                <i class="bi bi-people"></i> USER MANAGER
            </div>
            <h2 class="page-title mb-1">Daftar Pengguna</h2>
            <p class="text-muted mb-0">Kelola akses, pantau pendaftaran, atau hapus akun pengguna sistem.</p>
        </div>
    </div>

    <div class="glass-table-card animate-fade-up" style="animation-delay: 0.1s;">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th>User Profile</th>
                        <th>Email Address</th>
                        <th>Access Role</th>
                        <th>Date Registered</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                            <?php 
                                $username = htmlspecialchars($user['username']);
                                $initial = strtoupper(substr($username, 0, 1)); 
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-initial">
                                            <?= $initial ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark"><?= $username ?></h6>
                                            <small class="text-muted fw-medium">ID: #<?= $user['id'] ?></small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="text-secondary fw-medium">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if($user['role'] == 'admin'): ?>
                                        <span class="badge-role role-admin">
                                            <i class="bi bi-shield-lock-fill"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-role role-user">
                                            <i class="bi bi-person-fill"></i> User
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="d-block text-dark fw-bold">
                                        <?= date("d M Y", strtotime($user['created_at'])) ?>
                                    </span>
                                </td>

                                <td class="text-center">
                                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="?delete=<?= $user['id'] ?>" 
                                           class="btn-delete" 
                                           title="Hapus Pengguna"
                                           onclick="return confirm('Peringatan: Anda yakin ingin menghapus pengguna <?= $username ?> secara permanen? Data yang dihapus tidak bisa dikembalikan.')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 0.8rem; font-style: italic;">(You)</span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4 text-muted">
                                    <i class="bi bi-people fs-1 mb-3 d-block opacity-50"></i>
                                    <h6 class="fw-bold text-dark mb-1">Belum ada pengguna</h6>
                                    <p class="mb-0 text-sm">Sistem saat ini belum memiliki pengguna terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<?php include '../components/footer_admin.php'; ?>