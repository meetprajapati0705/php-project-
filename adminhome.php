<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voting System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  min-height: 100vh;
  color: #fff;
  overflow: hidden;
}

/* Background Video */
#bgVideo {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  object-fit: cover;
  z-index: -2;
}
.overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(10, 10, 20, 0.7); 
  z-index: -1;
}

/* Header */
header {
  position: fixed;
  top: 0; left: 0;
  width: 100%;
  padding: 18px 70px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(15, 15, 40, 0.65);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255, 215, 0, 0.3);
  box-shadow: 0 3px 15px rgba(0, 0, 0, 0.4);
  z-index: 99;
}

/* Gold Gradient Logo (No animation) */
.logo {
  font-size: 2em;
  font-weight: 800;
  background: linear-gradient(90deg, #FFD700, #FFA500);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 1.5px;
  text-shadow: 0 0 8px rgba(255, 215, 0, 0.3);
}

/* Navigation */
.navigation a {
  font-size: 1.05em;
  color: #f5f5f5;
  text-decoration: none;
  font-weight: 500;
  margin-left: 35px;
  position: relative;
  padding: 6px 0;
  transition: color 0.3s ease;
}

.navigation a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  height: 2px;
  width: 0%;
  background: linear-gradient(90deg, #FFD700, #FFA500);
  transition: width 0.3s ease;
}

.navigation a:hover {
  color: #FFD700;
}

.navigation a:hover::after {
  width: 100%;
}
</style>
</head>
<body>

<video autoplay muted loop playsinline id="bgVideo">
  <source src="m.webm" type="video/webm">
  Your browser does not support HTML5 video.
</video>
<div class="overlay"></div>

<header>
  <h1 class="logo">Voting System</h1>
  <nav class="navigation">
      <a href="ahome.php">Home</a>
      <a href="aabout.php">About</a>
      <a href="afeedback.php">Feedback</a>
      <a href="admin.php">Check Votes</a>
      <a href="loginadmin.php">Logout</a>
      <a href="Untitled.php">Back</a>
  </nav>
</header>

</body>
</html>
