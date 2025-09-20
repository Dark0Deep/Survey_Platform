<?php
session_start();
session_unset();
session_destroy();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Logging Out...</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0; font-family:'Segoe UI', sans-serif; background:linear-gradient(135deg,#4b6cb7,#182848); color:white; display:flex; justify-content:center; align-items:center; height:100vh; overflow:hidden; flex-direction:column;">

<!-- Animated Circle -->
<div style="width:100px; height:100px; border:5px solid rgba(255,255,255,0.2); border-top:5px solid white; border-radius:50%; animation:spin 1s linear infinite; margin-bottom:20px;"></div>

<h2 style="margin:0; font-size:22px; text-align:center;">Logging out...</h2>
<p style="margin-top:10px; color:#ddd; text-align:center;">You will be redirected to login page shortly</p>

<style>
@keyframes spin {
  0% { transform:rotate(0deg); }
  100% { transform:rotate(360deg); }
}
</style>

<script>
setTimeout(function(){
    window.location.href = '../login.php';
}, 2500); // 2.5 seconds delay before redirect
</script>

</body>
</html>
