<?php
session_start();
require '../db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: ../login.php'); exit; }

// Handle survey deletion
if(isset($_GET['delete_id'])){
    $del_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM surveys WHERE id=$del_id");
    $conn->query("DELETE FROM questions WHERE survey_id=$del_id");
    $conn->query("DELETE FROM options WHERE question_id IN (SELECT id FROM questions WHERE survey_id=$del_id)");
    $conn->query("DELETE FROM responses WHERE survey_id=$del_id");
    echo "<script>alert('Survey deleted successfully'); window.location.href='dashboard.php';</script>";
    exit;
}

// fetch surveys and basic stats
$surveys = $conn->query("SELECT s.*, (SELECT COUNT(*) FROM responses r WHERE r.survey_id=s.id) AS submissions FROM surveys s ORDER BY s.created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{margin:0; font-family:'Segoe UI',sans-serif; background:#f0f2f5; color:#333;}
    .topbar{background:#182848; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;}
    .topbar h1{margin:0; font-size:20px;}
    .topbar nav a{color:white; text-decoration:none; margin-left:15px; font-weight:bold;}
    .container{padding:20px;}
    .survey-list{display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:15px;}
    .survey-card{background:white; border-radius:8px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.15); position:relative; transition:transform 0.2s;}
    .survey-card:hover{transform:translateY(-3px);}
    .survey-card h3{margin-top:0;}
    .btn{background:#182848; color:white; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; text-decoration:none; display:inline-block;}
    .btn:hover{background:#4b6cb7;}
    .btn-delete{background:#c0392b; margin-left:5px;}
    .btn-delete:hover{background:#e74c3c;}
  </style>
</head>
<body>
  <header class="topbar">
    <h1>Admin Dashboard</h1>
    <nav>
      <a href="../index.php">Site</a>
      <a href="create_survey.php">Create Survey</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h2>Surveys & Stats</h2>
    <div class="survey-list">
      <?php while($s = $surveys->fetch_assoc()): ?>
        <div class="survey-card" id="survey_<?=$s['id']?>">
          <h3><?=htmlspecialchars($s['title'])?></h3>
          <p><?=htmlspecialchars($s['description'])?></p>
          <p><strong>Submissions:</strong> <?=$s['submissions']?></p>
          <a class="btn" href="view_responses.php?survey_id=<?=$s['id']?>">View Responses</a>
          <button class="btn btn-delete" onclick="deleteSurvey(<?=$s['id']?>)">Delete</button>
        </div>
      <?php endwhile; ?>
    </div>
  </main>

  <script>
    function deleteSurvey(id){
      if(confirm('Are you sure you want to delete this survey? This action cannot be undone.')){
        window.location.href = 'dashboard.php?delete_id=' + id;
      }
    }
  </script>
</body>
</html>
