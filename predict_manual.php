<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'components/header.php';
$fields = ['gender'=>['M','F'],'NationalITy'=>['KW','lebanon','Egypt','SaudiArabia','USA','Other'],'PlaceofBirth'=>['KuwaIT','lebanon','Egypt','SaudiArabia','USA','Other'],'StageID'=>['lowerlevel','MiddleSchool','HighSchool'],'GradeID'=>['G-01','G-02','G-03','G-04','G-05','G-06','G-07','G-08','G-09','G-10','G-11','G-12'],'SectionID'=>['A','B','C'],'Topic'=>['IT','Math','Arabic','Science','English','Other'],'Semester'=>['F','S'],'Relation'=>['Father','Mum'],'ParentAnsweringSurvey'=>['Yes','No'],'ParentschoolSatisfaction'=>['Good','Bad'],'StudentAbsenceDays'=>['Under-7','Above-7']];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $data=[]; foreach($fields as $k=>$opts) $data[$k]=$_POST[$k]??$opts[0];
  foreach(['raisedhands','VisITedResources','AnnouncementsView','Discussion'] as $k) $data[$k]=max(0,(int)($_POST[$k]??0));
  $model=$_POST['model']??'DT'; $tmp=tempnam(sys_get_temp_dir(),'edu'); file_put_contents($tmp,json_encode($data));
  $cmd='python predict_manual.py '.escapeshellarg($model).' '.escapeshellarg($tmp).' 2>&1'; $raw=shell_exec($cmd); @unlink($tmp); $decoded=json_decode($raw,true); $pred=$decoded['prediction']??null;
  if($pred){ require_once 'config/database.php'; $stmt=mysqli_prepare($conn,'INSERT INTO education_history (user_id, features_json, prediction_result, confidence, algorithm) VALUES (?, ?, ?, ?, ?)'); $features=json_encode($data); $confidence=$decoded['confidence']??null; mysqli_stmt_bind_param($stmt,'issds',$_SESSION['user_id'],$features,$pred,$confidence,$model); mysqli_stmt_execute($stmt); }
}
?>
<main style="max-width:900px;margin:130px auto 50px;padding:24px"><h1>Prediksi Hasil Belajar</h1>
<?php if(!empty($pred)): ?><h2>Prediksi kelas: <?=htmlspecialchars($pred)?></h2><p>Confidence: <?=htmlspecialchars((string)($decoded['confidence']??'N/A'))?>%</p><?php elseif(isset($raw)): ?><p><?=htmlspecialchars($raw)?></p><?php endif; ?>
<form method="post" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
<?php foreach($fields as $key=>$opts): ?><label><?=htmlspecialchars($key)?><select name="<?=htmlspecialchars($key)?>" required><?php foreach($opts as $v): ?><option><?=htmlspecialchars($v)?></option><?php endforeach?></select></label><?php endforeach; foreach(['raisedhands','VisITedResources','AnnouncementsView','Discussion'] as $key): ?><label><?=htmlspecialchars($key)?><input type="number" min="0" max="100" name="<?=$key?>" value="0" required></label><?php endforeach; ?>
<label>Model<select name="model"><option>DT</option><option>KNN</option><option>SVM</option></select></label><button>Prediksi Class</button></form></main>
<?php include 'components/footer.php'; ?>
