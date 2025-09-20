<?php
session_start();
require 'db.php';
$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    if(!$name || !$email || !$password) $err = 'Fill all fields';
    else {
        $exists = $conn->query("SELECT id FROM users WHERE email='$email'")->fetch_assoc();
        if($exists) $err='Email already registered';
        else {
            $conn->query("INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','user')");
            $_SESSION['user'] = ['id'=>$conn->insert_id, 'name'=>$name, 'email'=>$email, 'role'=>'user'];
            header('Location: index.php'); exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', sans-serif; height:100vh; display:flex; justify-content:center; align-items:center; overflow:hidden;">

  <!-- Animated Gradient Background -->
  <div style="position:fixed; top:0; left:0; width:100%; height:100%; background:linear-gradient(-45deg, #ff6a00, #ee0979, #6a11cb, #2575fc); background-size:400% 400%; animation:gradientBG 12s ease infinite; z-index:-1;"></div>

  <div id="registerBox" style="width:100%; max-width:400px; background:rgba(255,255,255,0.95); padding:35px; border-radius:15px; box-shadow:0 8px 24px rgba(0,0,0,0.2); text-align:center; transform:scale(0.8); opacity:0; animation:fadeIn 0.8s forwards;">
    <h2 style="margin-bottom:20px; color:#2575fc; font-size:26px;">📝 Create Account</h2>

    <?php if($err): ?>
      <div style="background:#ffecec; color:#d8000c; padding:12px; border-radius:8px; margin-bottom:15px; font-size:14px; animation:shake 0.3s;">
        <?=$err?>
      </div>
    <?php endif; ?>

    <form method="post" style="display:flex; flex-direction:column; text-align:left;">
      <label style="font-weight:600; margin:10px 0 5px;">Name</label>
      <input name="name" placeholder="Your name" required
             style="padding:12px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:0.3s;">

      <label style="font-weight:600; margin:10px 0 5px;">Email</label>
      <input name="email" type="email" placeholder="Email" required
             style="padding:12px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:0.3s;">

      <label style="font-weight:600; margin:10px 0 5px;">Password</label>
      <input name="password" type="password" placeholder="Password" required
             style="padding:12px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:0.3s;">

      <button type="submit"
              style="background:#2575fc; color:white; padding:12px; border:none; border-radius:8px; cursor:pointer; font-weight:bold; transition:0.3s; font-size:16px;">
        Register
      </button>
    </form>

    <p style="margin-top:15px; font-size:14px;">Already have account? 
       <a href="login.php" style="color:#6a11cb; text-decoration:none; font-weight:600;">Login</a>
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
      0%,100% {transform:translateX(0);}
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
    function adjustRegisterBox(){
      const box = document.getElementById("registerBox");
      if(window.innerWidth < 480){
        box.style.padding = "25px";
      } else {
        box.style.padding = "35px";
      }
    }
    window.addEventListener("resize", adjustRegisterBox);
    window.addEventListener("load", adjustRegisterBox);
  </script>

</body>
</html>
