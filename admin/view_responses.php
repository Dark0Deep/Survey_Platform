<?php
session_start();
require '../db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: ../login.php'); exit; }
$survey_id = intval($_GET['survey_id'] ?? 0);
if(!$survey_id) { echo "Survey required"; exit; }

$survey = $conn->query("SELECT * FROM surveys WHERE id=$survey_id")->fetch_assoc();
$responses = $conn->query("SELECT r.*, u.name, u.email FROM responses r LEFT JOIN users u ON r.user_id=u.id WHERE r.survey_id=$survey_id ORDER BY r.submitted_at DESC");

$questions = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id ORDER BY id ASC");
$qarr = [];
while($q = $questions->fetch_assoc()){
    $qarr[$q['id']] = $q;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Responses - <?=htmlspecialchars($survey['title'])?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body {
  margin:0; font-family:'Segoe UI', sans-serif; background: linear-gradient(135deg,#e0f7fa,#fff3e0); color:#333; transition: all 0.5s;
}
.topbar {
  background:#0277bd; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;
}
.topbar h1 {margin:0; font-size:20px;}
.topbar nav a {color:white; text-decoration:none; margin-left:15px; font-weight:bold; transition:0.3s;}
.topbar nav a:hover {color:#ffca28;}
.container {padding:20px; display:flex; flex-direction:column; gap:20px;}
.response-card {
  background:white; border-radius:10px; padding:15px; box-shadow:0 3px 10px rgba(0,0,0,0.2); animation: fadeIn 0.5s ease-in-out;
}
.response-card h3 {margin-top:0; color:#0277bd;}
.response-card ul {margin:10px 0 0 0; padding-left:20px;}
.question-card {background:white; border-radius:10px; padding:15px; box-shadow:0 3px 10px rgba(0,0,0,0.2); animation: fadeIn 0.5s ease-in-out;}
.option-item {padding:8px 12px; margin:4px 0; border-radius:6px; background:#e0e0e0; display:flex; justify-content:space-between; align-items:center; transition: all 0.3s;}
.option-item.max {background:#ffca28; color:#333; font-weight:bold;}
.users-list {font-size:13px; color:#555; margin-top:4px; display:none;}
.toggle-btn {background:#0277bd;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;margin-left:10px;}
.toggle-btn:hover {background:#ffb300;}
@keyframes fadeIn {0%{opacity:0;transform:translateY(10px);}100%{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>
<header class="topbar">
<h1>Survey Responses - <?=htmlspecialchars($survey['title'])?></h1>
<nav><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">

<h2>All Responses</h2>
<?php while($r = $responses->fetch_assoc()): ?>
<div class="response-card">
  <p><strong>By:</strong> <?=htmlspecialchars($r['name'] ?? 'Guest')?> (<?=htmlspecialchars($r['email'] ?? '')?>) at <?=$r['submitted_at']?></p>
  <ul>
  <?php
    $ans = $conn->query("SELECT a.*, q.question_text FROM answers a JOIN questions q ON a.question_id=q.id WHERE a.response_id=".$r['id']);
    while($a = $ans->fetch_assoc()){
      echo "<li><strong>".htmlspecialchars($a['question_text'])."</strong>: ".nl2br(htmlspecialchars($a['answer_text']))."</li>";
    }
  ?>
  </ul>
</div>
<?php endwhile; ?>

<h2>Summary</h2>
<?php
// Prepare summary
$summaryData=[];
foreach($qarr as $qid=>$q){
    if($q['qtype']!='text'){
        $opts = $conn->query("SELECT option_text FROM options WHERE question_id=$qid");
        $optionSummary=[]; $maxCount=0;
        while($o=$opts->fetch_assoc()){
            $optText=$o['option_text'];
            $ansRes = $conn->query("SELECT a.*, r.user_id, u.name FROM answers a LEFT JOIN responses r ON a.response_id=r.id LEFT JOIN users u ON r.user_id=u.id WHERE a.question_id=$qid AND (answer_text = '".$conn->real_escape_string($optText)."' OR answer_text LIKE '%||".$conn->real_escape_string($optText)."||%' OR answer_text LIKE '".$conn->real_escape_string($optText)."||%' OR answer_text LIKE '%||".$conn->real_escape_string($optText)."')");
            $users=[];
            while($ar=$ansRes->fetch_assoc()){$users[]=$ar['name']??'Guest';}
            $count=count($users);
            if($count>$maxCount) $maxCount=$count;
            $optionSummary[$optText]=['count'=>$count,'users'=>$users];
        }
        $summaryData[]=['question'=>$q['question_text'],'options'=>$optionSummary,'maxCount'=>$maxCount];
    }
}
?>

<?php foreach($summaryData as $q): ?>
<div class="question-card">
<h3><?=htmlspecialchars($q['question'])?></h3>
<?php foreach($q['options'] as $optText=>$data): ?>
<div class="option-item <?=($data['count']==$q['maxCount'])?'max':''?>">
  <span><?=htmlspecialchars($optText)?></span>
  <span><?= $data['count']?> selected</span>
  <?php if($data['count']>0): ?>
    <button class="toggle-btn" onclick="toggleUsers(this)">Show Users</button>
    <div class="users-list"><?=htmlspecialchars(implode(', ',$data['users']))?></div>
  <?php endif; ?>
</div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>

</main>
<script>
function toggleUsers(btn){
    const list=btn.nextElementSibling;
    list.style.display=(list.style.display==='block')?'none':'block';
}
</script>
</body>
</html>
