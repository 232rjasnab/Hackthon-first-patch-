<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bal Lok Login</title>
  <link rel="stylesheet" href="styleofparentslogin.css">

</head>
<body>

<div class="login-container">
  <form onsubmit="saveData(event)" class="login-form">
    <img src="logo.png" alt="Bal Lok Logo" class="logo">
    <p class="tagline">Fun starts here! 🎉</p>

    <input type="email" id="email" placeholder="Enter your email" required>
    <input type="password" id="password" placeholder="Enter your password" required>
    <a href="parent-dashboard.html"
   style="padding:15px 30px; font-size:18px; border-radius:25px; border:none; background-color:#f54420; color:white; cursor:pointer; transition:transform 0.2s, background-color 0.2s; display:inline-block; text-decoration:none;"
   onmouseover="this.style.backgroundColor='#ff5722'; this.style.transform='scale(1.1)';"
   onmouseout="this.style.backgroundColor='#f16447'; this.style.transform='scale(1)';">
   Login as Parent
</a>
    
  </form>
</div>

<script src="scriptlogin.js"></script>
</body>
</html>
