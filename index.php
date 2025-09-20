<?php
session_start();
require 'db.php';
$surveys = $conn->query("SELECT * FROM surveys ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Online Survey - Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', sans-serif; min-height:100vh; display:flex; flex-direction:column; overflow-x:hidden; background:#1c1c2e; color:white;">

  <!-- Animated Background -->
  <div style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:-1; overflow:hidden;">
    <div style="position:absolute; width:200%; height:200%; background:linear-gradient(135deg, #4b6cb7, #182848, #ff6f61); animation:backgroundMove 25s ease-in-out infinite;"></div>
  </div>

  <!-- Header -->
  <header style="width:100%; padding:15px 25px; background:linear-gradient(135deg,#4b6cb7,#182848); color:white; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; box-shadow:0 4px 20px rgba(0,0,0,0.3); position:sticky; top:0; z-index:100; animation:fadeDown 1s;">
    <h1 style="margin:0; font-size:24px; color:#ffeb3b;">Online Survey</h1>
    <nav style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; font-weight:600; font-size:14px; justify-content:flex-end;">
      <?php if(isset($_SESSION['user'])): ?>
        <span style="white-space:nowrap; color:#f0f0f0;">Hi, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
        <a href="logout.php" style="color:white; text-decoration:none; padding:8px 16px; background:#ff4b5c; border-radius:10px; transition:0.3s; white-space:nowrap;">Logout</a>
        <?php if($_SESSION['user']['role']=='admin'): ?>
          <a href="admin/dashboard.php" style="color:white; text-decoration:none; padding:8px 16px; background:#28c7fa; border-radius:10px; transition:0.3s; white-space:nowrap;">Admin Dashboard</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="register.php" style="color:white; text-decoration:none; padding:8px 16px; background:#28c7fa; border-radius:10px; transition:0.3s; white-space:nowrap;">Register</a>
        <a href="login.php" style="color:white; text-decoration:none; padding:8px 16px; background:#ff4b5c; border-radius:10px; transition:0.3s; white-space:nowrap;">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Main Content -->
  <main style="flex-grow:1; max-width:1200px; margin:50px auto 30px auto; padding:0 20px;">
    <h2 style="text-align:center; font-size:32px; margin-bottom:40px; animation:fadeUp 1s; color:#ffeb3b;">Available Surveys</h2>
    <div id="surveyList" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:30px;">
      <?php while($s = $surveys->fetch_assoc()): ?>
        <div class="survey-card" style="background:rgba(255,255,255,0.05); border-radius:18px; padding:25px; box-shadow:0 10px 30px rgba(0,0,0,0.3); display:flex; flex-direction:column; justify-content:space-between; transform:translateY(20px); opacity:0; transition:0.3s;">
          <h3 style="margin-top:0; color:#28c7fa; font-size:22px; margin-bottom:15px;"><?=htmlspecialchars($s['title'])?></h3>
          <p style="flex-grow:1; color:#d0d0d0; font-size:15px;"><?=htmlspecialchars($s['description'])?></p>
          <?php if(isset($_SESSION['user'])): ?>
            <a href="survey.php?id=<?=$s['id']?>" style="margin-top:20px; display:inline-block; text-align:center; background:#ff4b5c; color:white; padding:14px; border-radius:10px; text-decoration:none; font-weight:bold; transition:0.3s;">Take Survey</a>
          <?php else: ?>
            <a href="login.php" style="margin-top:20px; display:inline-block; text-align:center; background:#ff4b5c; color:white; padding:14px; border-radius:10px; text-decoration:none; font-weight:bold; transition:0.3s;">Login to Participate</a>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>
  </main>

  <!-- Footer -->
  <footer style="width:100%; padding:30px 15px; background:#182848; color:white; text-align:center; font-size:15px; border-top:4px solid #28c7fa; box-shadow:0 -4px 15px rgba(0,0,0,0.2);">
    "Consistency is key. Small efforts every day lead to great results!"
  </footer>

  <!-- Inline CSS Animations -->
  <style>
    /* Background Animation */
    @keyframes backgroundMove {
      0% { transform:translate(0,0) scale(1); }
      50% { transform:translate(-15%,10%) scale(1.05); }
      100% { transform:translate(0,0) scale(1); }
    }

    /* Header / Main Animations */
    @keyframes fadeDown { from {opacity:0; transform:translateY(-25px);} to {opacity:1; transform:translateY(0);} }
    @keyframes fadeUp { from {opacity:0; transform:translateY(25px);} to {opacity:1; transform:translateY(0);} }
    @keyframes cardAppear { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }

    /* Card Hover */
    .survey-card:hover { transform:translateY(-8px) scale(1.05); box-shadow:0 20px 45px rgba(0,0,0,0.35); }
    a:hover { opacity:0.85; }
  </style>

  <!-- Inline JS for Card Animation & Responsive -->
  <script>
    // Card appear animation staggered
    window.addEventListener("load", function(){
      const cards = document.querySelectorAll(".survey-card");
      cards.forEach((card, index) => {
        setTimeout(()=>{ card.style.animation="cardAppear 0.6s forwards"; }, index*150);
      });
    });

    // Responsive grid gap
    function adjustGrid(){
      const grid = document.getElementById("surveyList");
      if(window.innerWidth < 480){ grid.style.gap = "20px"; } else { grid.style.gap = "30px"; }
    }
    window.addEventListener("resize", adjustGrid);
    window.addEventListener("load", adjustGrid);
  </script>

</body>
</html>
