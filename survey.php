<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])) {
  header('Location: login.php'); exit;
}
$survey_id = intval($_GET['id'] ?? 0);
if(!$survey_id) { echo "Invalid survey"; exit; }

$s = $conn->query("SELECT * FROM surveys WHERE id=$survey_id")->fetch_assoc();
if(!$s){ echo "Survey not found"; exit; }

$questions = $conn->query("SELECT * FROM questions WHERE survey_id=$survey_id ORDER BY id ASC");
$qarr=[];
while($q = $questions->fetch_assoc()){
    $q['options'] = [];
    if($q['qtype']!='text'){
        $opts = $conn->query("SELECT * FROM options WHERE question_id=".$q['id']);
        while($o = $opts->fetch_assoc()) $q['options'][] = $o;
    }
    $qarr[] = $q;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($s['title'])?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
/* Lighter Animated Background */
body {
  margin:0; font-family:'Segoe UI', sans-serif; color:#2c3e50;
  background: linear-gradient(-45deg, #e0f7fa, #b2ebf2, #e0f7fa, #80deea);
  background-size: 400% 400%; animation: gradientBG 25s ease infinite;
  transition: all 0.3s;
}

/* Header */
.topbar {
  background: rgba(3,155,229,0.95); color:white; padding:18px 25px;
  display:flex; justify-content:space-between; align-items:center; box-shadow: 0 5px 18px rgba(0,0,0,0.2);
  animation: slideDown 0.7s;
}
.topbar h1 {margin:0; font-size:24px; font-weight:700; letter-spacing:1px; text-shadow:1px 1px 2px rgba(0,0,0,0.2);}
.topbar nav a {color:white; text-decoration:none; margin-left:20px; font-weight:600; transition:0.3s;}
.topbar nav a:hover {color:#ffccbc; text-shadow:0 0 3px rgba(0,0,0,0.3);}

/* Container */
.container {max-width:900px; margin:25px auto; padding:0 20px; display:flex; flex-direction:column; gap:22px;}

/* Question Card */
.question-block {
  background: rgba(255,255,255,0.98); padding:18px 22px; border-radius:14px;
  box-shadow:0 6px 20px rgba(0,0,0,0.12); animation: fadeInUp 0.6s ease forwards;
}
.q-title {font-weight:700; font-size:18px; color:#0277bd; margin-bottom:10px; text-shadow:0 1px 2px rgba(0,0,0,0.1);}
.required {color:#d32f2f; margin-left:5px; font-weight:700;}
textarea {width:100%; min-height:70px; padding:10px 12px; border-radius:10px; border:1px solid #b0bec5; transition:0.3s; resize:vertical; font-size:15px; font-family:'Segoe UI', sans-serif;}
textarea:focus {border-color:#0277bd; box-shadow:0 0 8px rgba(2,119,189,0.4); outline:none;}

.opt {margin:8px 0; display:flex; align-items:center; gap:12px; transition:0.3s;}
.opt input[type="radio"], .opt input[type="checkbox"] {width:18px; height:18px; accent-color:#03a9f4; cursor:pointer;}
.opt label {font-size:15px; font-weight:500; color:#455a64;}

/* Submit Button */
.form-actions {margin-top:18px; text-align:right;}
.btn {background:#03a9f4; color:white; border:none; padding:12px 25px; border-radius:10px; cursor:pointer; font-weight:700; transition:0.3s; box-shadow:0 4px 12px rgba(3,155,229,0.3);}
.btn:hover {background:#0288d1; transform:scale(1.06); box-shadow:0 6px 18px rgba(3,155,229,0.4);}

/* Success popup */
#successMsg {
  display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%);
  background:#43a047; color:white; padding:22px 32px; font-size:20px; font-weight:bold;
  border-radius:14px; box-shadow:0 8px 22px rgba(0,0,0,0.35); animation: popup 0.6s forwards;
  z-index:1000; text-align:center;
}

/* Animations */
@keyframes gradientBG {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}
@keyframes fadeInUp {
    0%{opacity:0; transform:translateY(20px);}
    100%{opacity:1; transform:translateY(0);}
}
@keyframes slideDown {
    0%{opacity:0; transform:translateY(-20px);}
    100%{opacity:1; transform:translateY(0);}
}
@keyframes popup {
  0% {opacity:0; transform:translate(-50%, -60%) scale(0.5);}
  50% {opacity:1; transform:translate(-50%, -50%) scale(1.1);}
  100% {opacity:1; transform:translate(-50%, -50%) scale(1);}
}

/* Responsive */
@media(max-width:600px){
    .topbar h1{font-size:20px;}
    .topbar nav a{margin-left:12px; font-size:14px;}
    .btn{width:100%; padding:14px;}
}
</style>
</head>
<body>

<header class="topbar">
<h1><?=htmlspecialchars($s['title'])?></h1>
<nav>
  <a href="index.php">Home</a>
  <a href="logout.php">Logout</a>
</nav>
</header>

<main class="container">
<p style="font-size:16px; font-weight:600; color:#37474f; text-shadow:0 1px 1px rgba(0,0,0,0.05);"><?=htmlspecialchars($s['description'])?></p>

<form id="surveyForm" method="post" action="submit_response.php">
  <input type="hidden" name="survey_id" value="<?=$survey_id?>">
  <?php foreach($qarr as $i => $q): ?>
  <div class="question-block">
    <label class="q-title"><?=$i+1?>. <?=htmlspecialchars($q['question_text'])?> <?php if($q['required']) echo '<span class="required">*</span>';?></label>

    <?php if($q['qtype']=='text'): ?>
      <textarea name="q_<?=$q['id']?>" placeholder="Type your answer here..." <?php if($q['required']) echo 'required';?>></textarea>

    <?php elseif($q['qtype']=='radio'): ?>
      <?php foreach($q['options'] as $opt): ?>
      <div class="opt">
        <input type="radio" id="opt<?=$opt['id']?>" name="q_<?=$q['id']?>" value="<?=htmlspecialchars($opt['option_text'])?>" <?php if($q['required']) echo 'required';?>>
        <label for="opt<?=$opt['id']?>"><?=htmlspecialchars($opt['option_text'])?></label>
      </div>
      <?php endforeach;?>

    <?php elseif($q['qtype']=='checkbox'): ?>
      <?php foreach($q['options'] as $opt): ?>
      <div class="opt">
        <input type="checkbox" id="opt<?=$opt['id']?>" name="q_<?=$q['id']?>[]" value="<?=htmlspecialchars($opt['option_text'])?>">
        <label for="opt<?=$opt['id']?>"><?=htmlspecialchars($opt['option_text'])?></label>
      </div>
      <?php endforeach;?>

    <?php endif; ?>
  </div>
  <?php endforeach; ?>

  <div class="form-actions">
    <button class="btn" type="submit">Submit Survey</button>
  </div>
</form>
</main>

<!-- Success Popup -->
<div id="successMsg">✅ Response Submitted Successfully!</div>

<script>
// Animate inputs on focus
document.querySelectorAll('textarea,input[type=radio],input[type=checkbox]').forEach(el=>{
  el.addEventListener('focus', ()=>{el.style.transform='scale(1.05)';});
  el.addEventListener('blur', ()=>{el.style.transform='scale(1)';});
});

// Handle form submission via JS to show success popup
document.getElementById('surveyForm').addEventListener('submit', function(e){
  e.preventDefault();
  const form = this;
  const data = new FormData(form);
  fetch(form.action, {method:'POST', body:data})
  .then(res=>res.text())
  .then(text=>{
    const popup = document.getElementById('successMsg');
    popup.style.display='block';
    setTimeout(()=>{popup.style.display='none'; form.reset();}, 2500);
    window.scrollTo({top:0, behavior:'smooth'});
  })
  .catch(err=>alert('Error submitting response'));
});
</script>

</body>
</html>
