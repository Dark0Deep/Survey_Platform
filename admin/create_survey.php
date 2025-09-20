<?php
session_start();
require '../db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: ../login.php'); exit; }

$err=''; $msg='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $title = $conn->real_escape_string($_POST['title']);
    $desc  = $conn->real_escape_string($_POST['description']);
    if(!$title) $err='Provide title';
    else{
        $conn->query("INSERT INTO surveys (title, description, created_by) VALUES ('$title','$desc', ".$_SESSION['user']['id'].")");
        $sid = $conn->insert_id;
        if(isset($_POST['q_text'])){
            foreach($_POST['q_text'] as $idx => $qtext){
                $qtext = $conn->real_escape_string($qtext);
                $qtype = $conn->real_escape_string($_POST['q_type'][$idx] ?? 'radio');
                $required = isset($_POST['q_required'][$idx]) ? 1 : 0;
                $conn->query("INSERT INTO questions (survey_id, question_text, qtype, required) VALUES ($sid, '$qtext', '$qtype', $required)");
                $qid = $conn->insert_id;
                if(isset($_POST["opt_$idx"])){
                    foreach($_POST["opt_$idx"] as $opt){
                        $opt = $conn->real_escape_string($opt);
                        if(trim($opt)!='') $conn->query("INSERT INTO options (question_id, option_text) VALUES ($qid, '$opt')");
                    }
                }
            }
        }
        $msg = 'Survey created successfully';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Create Survey</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0; font-family:'Segoe UI', sans-serif; background:#1e1e2f; color:white; min-height:100vh; display:flex; flex-direction:column; overflow-x:hidden;">

<!-- Animated Background -->
<div style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:-1; overflow:hidden;">
  <div style="position:absolute; width:200%; height:200%; background:linear-gradient(135deg,#4b6cb7,#182848,#6b5b95); animation:bgMove 25s linear infinite;"></div>
</div>

<header style="padding:15px 25px; background:linear-gradient(135deg,#4b6cb7,#182848); box-shadow:0 4px 15px rgba(0,0,0,0.3); display:flex; justify-content:space-between; align-items:center;">
  <h1 style="margin:0; font-size:22px;">Create Survey</h1>
  <nav style="display:flex; gap:15px;">
    <a href="dashboard.php" style="color:white; text-decoration:none;">Back</a>
    <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
  </nav>
</header>

<main style="flex-grow:1; max-width:900px; margin:40px auto; padding:0 20px;">
  <?php if($err): ?><div style="padding:10px; background:#c94c4c; border-radius:8px; margin-bottom:12px;"><?=$err?></div><?php endif; ?>
  <?php if($msg): ?><div style="padding:10px; background:#4bcf7c; border-radius:8px; margin-bottom:12px;"><?=$msg?></div><?php endif; ?>

  <form method="post" id="surveyBuilder">
    <input name="title" placeholder="Survey Title" required style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:none; font-size:16px; background:#2b2b3b; color:white;">
    <textarea name="description" placeholder="Description (optional)" style="width:100%; padding:10px; margin-bottom:20px; border-radius:8px; border:none; font-size:15px; background:#2b2b3b; color:white;"></textarea>

    <div id="questionsWrap"></div>

    <button type="button" id="addQuestion" style="padding:10px 20px; background:#4b6cb7; color:white; border:none; border-radius:10px; cursor:pointer; margin-top:10px;">Add Question</button>
    <div style="margin-top:15px;">
      <button type="submit" style="padding:12px 25px; background:#6b5b95; color:white; border:none; border-radius:12px; cursor:pointer; font-size:16px;">Create Survey</button>
    </div>
  </form>
</main>

<style>
  /* Background animation */
  @keyframes bgMove {0%{transform:translate(0,0) scale(1);}50%{transform:translate(-20%,10%) scale(1.1);}100%{transform:translate(0,0) scale(1);} }

  .question-builder {background:rgba(255,255,255,0.05); padding:15px; border-radius:12px; margin-bottom:20px; transition:0.3s; }
  .question-builder:hover {transform:scale(1.02); box-shadow:0 10px 25px rgba(0,0,0,0.3);}
  .question-builder input, .question-builder select, .question-builder textarea {background:#2b2b3b; color:white; border:none; border-radius:8px; padding:8px; margin-top:5px; width:100%; font-size:14px;}
  .opts div {margin-top:5px;}
  input[type="radio"], input[type="checkbox"] {accent-color:#6b5b95; width:18px; height:18px; margin-right:6px; cursor:pointer; background:#2b2b3b;}
  label {color:white; display:flex; align-items:center; margin-top:5px;}
  .btn.small {padding:5px 10px; background:#c94c4c; color:white; border:none; border-radius:8px; cursor:pointer; margin-top:5px;}
</style>

<script>
let qIndex = 0;

function addQuestionBlock(){
  const wrap = document.getElementById('questionsWrap');
  const div = document.createElement('div');
  div.className = 'question-builder';
  div.innerHTML = `
    <input name="q_text[]" placeholder="Question text" required>
    <select name="q_type[]" onchange="toggleOptions(this, ${qIndex})">
      <option value="radio">Single choice (radio)</option>
      <option value="checkbox">Multiple choice (checkbox)</option>
      <option value="text">Text answer</option>
    </select>
    <label><input type="checkbox" name="q_required[]"> Required</label>
    <div class="opts" id="opts_${qIndex}">
      <p>Options (for radio/checkbox):</p>
      <div><input name="opt_${qIndex}[]" placeholder="Option 1"></div>
      <div><input name="opt_${qIndex}[]" placeholder="Option 2"></div>
      <button type="button" onclick="addOption(${qIndex})" style="padding:5px 10px; margin-top:5px; background:#4b6cb7; color:white; border:none; border-radius:8px; cursor:pointer;">Add Option</button>
    </div>
    <button type="button" onclick="removeThis(this)" class="btn small">Remove Question</button>
    <hr>
  `;
  wrap.appendChild(div);
  qIndex++;
}

function removeThis(el){ el.parentNode.remove(); }

function addOption(idx){
  const optsDiv = document.getElementById(`opts_${idx}`);
  const inputCount = optsDiv.querySelectorAll('input[name^="opt_"]').length + 1;
  const newInput = document.createElement('div');
  newInput.innerHTML = `<input name="opt_${idx}[]" placeholder="Option ${inputCount}">`;
  optsDiv.insertBefore(newInput, optsDiv.querySelector('button'));
}

function toggleOptions(select, idx){
  const optsDiv = document.getElementById(`opts_${idx}`);
  if(select.value === 'text') optsDiv.style.display = 'none';
  else optsDiv.style.display = 'block';
}

document.getElementById('addQuestion').addEventListener('click', addQuestionBlock);
addQuestionBlock();
</script>
</body>
</html>
