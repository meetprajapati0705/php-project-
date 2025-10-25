<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Online Voting – Homepage</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  overflow-x: hidden;
  color: #fff;
  min-height: 100vh;
  background: #000;
  display: flex;
  flex-direction: column;
}

#bgVideo {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  object-fit: cover;
  z-index: -2;
}

header {
  background: rgba(0,0,0,0.55);
  padding: 25px;
  text-align: center;
  border-bottom: 2px solid rgba(255,255,255,0.2);
  backdrop-filter: blur(12px);
  z-index: 1;
}
header h1 {
  font-size: 2.5rem;
  letter-spacing: 2px;
  text-shadow: 0 0 10px cyan;
}
header p {
  font-size: 1.1rem;
  margin-top: 6px;
  color: #eee;
  letter-spacing: 1px;
}

.main-content {
  margin-top: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
}

.role-buttons {
  margin-bottom: 80px; /* space before cards */
}
.role-buttons button {
  width: 220px;
  padding: 15px;
  margin: 15px;
  border: none;
  border-radius: 12px;
  font-size: 1.2em;
  font-weight: bold;
  color: white;
  cursor: pointer;
  background: linear-gradient(135deg,#00c6ff,#0072ff);
  box-shadow: 0 0 15px rgba(0,198,255,0.6);
  transition: all 0.3s ease;
}
.role-buttons button:hover {
  transform: scale(1.05);
  background: linear-gradient(135deg,#0072ff,#00c6ff);
}

.cards {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
}
.card {
  width: 260px;
  height: 180px;
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  background: rgba(0,0,0,0.2);
}

footer {
  padding: 20px;
  text-align: center;
  background: rgba(0,0,0,0.5);
}
footer p { margin-bottom: 10px; }
.social-icons a {
  margin: 0 10px;
  font-size: 20px;
  text-decoration: none;
  color: cyan;
  transition: 0.3s;
}
.social-icons a:hover { color: yellow; }
</style>
</head>
<body>

<video autoplay muted loop playsinline id="bgVideo">
  <source src="v.webm" type="video/webm">
</video>

<header>
  <h1>Online Voting System</h1>
  <p>Your Voice, Your Power</p>
</header>

<div class="main-content">
  <div class="role-buttons">
    <button onclick="window.location.href='Untitled-1.php'">👤 User Login / Register</button>
    <button onclick="window.location.href='loginadmin.php'">🛡️ Admin Login</button>
  </div>

  <div class="cards">
    <div class="card">🔒 Secure Voting</div>
    <div class="card">⚡ Fast & Easy</div>
    <div class="card">🌍 Anywhere</div>
  </div>
</div>

<footer>
  <p>© 2025 Online Voting System. All Rights Reserved.</p>
  <div class="social-icons">
    <a href="#">🌐</a>
    <a href="#">🐦</a>
    <a href="#">📘</a>
    <a href="#">▶</a>
  </div>
</footer>

</body>
</html>
<?php
$servername = "localhost"; // Database server
$username = "root";        // Database username
$password = "";            // Database password
$dbname = "votingsystem"; // Database name


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
