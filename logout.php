<?php
session_start();
session_unset();
session_destroy();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Logging out...</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', sans-serif; height:100vh; display:flex; justify-content:center; align-items:center; background:#ff6a00; color:white; overflow:hidden;">

  <div id="logoutBox" style="text-align:center; opacity:0; transform:scale(0.8); animation:fadeIn 0.8s forwards;">
    <h2 style="font-size:28px; margin-bottom:10px;">🔒 Logging out...</h2>
    <p style="font-size:16px;">Please wait a moment</p>
    <!-- Simple spinner -->
    <div style="margin-top:20px; border:4px solid rgba(255,255,255,0.3); border-top:4px solid white; border-radius:50%; width:40px; height:40px; animation:spin 1s linear infinite;"></div>
  </div>

  <style>
    @keyframes fadeIn {
      from {opacity:0; transform:scale(0.8);}
      to {opacity:1; transform:scale(1);}
    }
    @keyframes spin {
      0% {transform:rotate(0deg);}
      100% {transform:rotate(360deg);}
    }
  </style>

  <script>
    // Redirect after short delay
    setTimeout(function(){
      window.location.href = "index.php";
    }, 2000); // 2 seconds
  </script>

</body>
</html>
