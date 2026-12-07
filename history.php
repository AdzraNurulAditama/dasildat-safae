<?php
session_start(); require 'config/database.php';
if(!isset($_SESSION['user_id'])){header('Location: login.php');exit;}
$uid=(int)$_SESSION['user_id'];
if(isset($_GET['delete'])){ $s=mysqli_prepare($conn,'DELETE FROM education_history WHERE user_id=?');mysqli_stmt_bind_param($s,'i',$uid);mysqli_stmt_execute($s);header('Location: history.php');exit; }
$s=mysqli_prepare($conn,'SELECT * FROM education_history WHERE user_id=? ORDER BY id DESC');mysqli_stmt_bind_param($s,'i',$uid);mysqli_stmt_execute($s);$rows=mysqli_stmt_get_result($s);
include 'components/header.php'; ?>
<main style="max-width:1100px;margin:130px auto 60px;padding:24px"><h1>Riwayat Prediksi Hasil Belajar</h1><p><a href="history.php?delete=1" onclick="return confirm('Hapus semua riwayat pendidikan?')">Hapus semua riwayat</a></p>
<div style="overflow:auto"><table border="1" cellpadding="9" cellspacing="0" style="width:100%;border-collapse:collapse"><thead><tr><th>Waktu</th><th>Class</th><th>Confidence</th><th>Model</th><th>Detail</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($rows)): ?><tr><td><?=htmlspecialchars($r['created_at'])?></td><td><?=htmlspecialchars($r['prediction_result'])?></td><td><?=htmlspecialchars((string)$r['confidence'])?>%</td><td><?=htmlspecialchars($r['algorithm'])?></td><td><a href="detail_history.php?id=<?=(int)$r['id']?>">Lihat</a></td></tr><?php endwhile; ?>
</tbody></table></div></main><?php include 'components/footer.php'; ?>
