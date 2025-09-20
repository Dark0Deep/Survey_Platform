<?php
session_start();
require 'db.php';
$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'")->fetch_assoc();
    if($res){
        $_SESSION['user'] = ['id'=>$res['id'],'name'=>$res['name'],'email'=>$res['email'],'role'=>$res['role']];
        if($res['role']=='admin') header('Location: admin/dashboard.php');
        else header('Location: index.php');
        exit;
    } else $err='Invalid credentials';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', sans-serif; height:100vh; display:flex; justify-content:center; align-items:center; overflow:hidden;">

  <!-- Animated Gradient Background -->
  <div style="position:fixed; top:0; left:0; width:100%; height:100%; background:linear-gradient(-45deg, #6a11cb, #2575fc, #ff6a00, #ee0979); background-size:400% 400%; animation:gradientBG 12s ease infinite; z-index:-1;"></div>

  <div id="loginBox" style="width:100%; max-width:400px; background:rgba(255,255,255,0.9); padding:35px; border-radius:15px; box-shadow:0 8px 24px rgba(0,0,0,0.2); text-align:center; transform:scale(0.8); opacity:0; animation:fadeIn 0.8s forwards;">
    <h2 style="margin-bottom:20px; color:#2575fc; font-size:26px;">🔐 Secure Login</h2>

    <?php if($err): ?>
      <div style="background:#ffecec; color:#d8000c; padding:12px; border-radius:8px; margin-bottom:15px; font-size:14px; animation:shake 0.3s;">
        <?=$err?>
      </div>
    <?php endif; ?>

    <form method="post" style="display:flex; flex-direction:column; text-align:left;">
      <label style="font-weight:600; margin:10px 0 5px;">Email</label>
      <input name="email" type="email" placeholder="Enter email" required
             style="padding:12px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:0.3s;">
      
      <label style="font-weight:600; margin:10px 0 5px;">Password</label>
      <input name="password" type="password" placeholder="Enter password" required
             style="padding:12px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:0.3s;">

      <button type="submit"
              style="background:#2575fc; color:white; padding:12px; border:none; border-radius:8px; cursor:pointer; font-weight:bold; transition:0.3s; font-size:16px;">
        Login
      </button>
    </form>

    <p style="margin-top:15px; font-size:14px;">No account? 
      <a href="register.php" style="color:#6a11cb; text-decoration:none; font-weight:600;">Register</a>
    </p>
  </div>

  <!-- Inline CSS Animations -->
  <style>
    @keyframes gradientBG {
      0% {background-position:0% 50%;}
      50% {background-position:100% 50%;}
      100% {background-position:0% 50%;}
    }
    @keyframes fadeIn {
      from {opacity:0; transform:scale(0.8);}
      to {opacity:1; transform:scale(1);}
    }
    @keyframes shake {
      0%, 100% {transform:translateX(0);}
      25% {transform:translateX(-5px);}
      75% {transform:translateX(5px);}
    }
    input:focus {
      border-color:#2575fc !important;
      box-shadow:0 0 6px rgba(37,117,252,0.4);
      outline:none;
    }
    button:hover {
      background:#6a11cb !important;
      transform:scale(1.05);
    }
  </style>

  <!-- Inline JS for Responsiveness -->
  <script>
    function adjustLoginBox(){
      const box = document.getElementById("loginBox");
      if(window.innerWidth < 480){
        box.style.padding = "25px";
      } else {
        box.style.padding = "35px";
      }
    }
    window.addEventListener("resize", adjustLoginBox);
    window.addEventListener("load", adjustLoginBox);
  </script>

</body>
</html>
