<!DOCTYPE php>
<php lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Online Voting – Homepage</title>
<style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  color: #222;
}
.bg-video {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -1;
}
.overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.4);
  z-index: 0;
}
.navigation {
  background: rgba(22,41,56,0.8);
  padding: 15px;
  text-align: center;
  position: relative;
  z-index: 1;
}
.navigation a {
  font-size: 1.1em;
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  margin: 0 20px;
  transition: color 0.3s ease;
}
.navigation a:hover {
  color: yellow;
  text-shadow: 0 0 10px;
}
header {
  background-color: rgba(0,74,173,0.8);
  color: white;
  padding: 20px;
  text-align: center;
  position: relative;
  z-index: 1;
}
header h1 {
  margin: 0;
  font-size: 2rem;
}
header p {
  margin: 5px 0 0;
}
.container {
  max-width: 900px;
  margin: 20px auto;
  padding: 20px;
  background-color: rgba(255,255,255,0.9);
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.3);
  position: relative;
  z-index: 1;
}
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-top: 30px;
}
.card {
  background-color: #fafafa;
  border-radius: 8px;
  padding: 20px;
  text-align: center;
  border: 1px solid #ddd;
  transition: 0.3s;
}
.card:hover {
  transform: scale(1.05);
}
.card img {
  width: 100%;
  max-width: 250px;
  height: auto;
  border-radius: 50%;
  margin: 0 auto 15px;
  display: block;
  object-fit: contain;
}
.card h3 {
  margin: 10px 0;
  color: #004aad;
}
.btn {
  display: inline-block;
  margin-top: 10px;
  padding: 10px 20px;
  background-color: #004aad;
  color: #fff;
  border-radius: 5px;
  text-decoration: none;
  transition: 0.3s;
}
.btn:hover {
  background-color: #002d75;
}
.rules {
  margin-top: 40px;
  padding: 20px;
  background: #e8f4f8;
  border-left: 6px solid #004aad;
  border-radius: 8px;
}
.rules h2 {
  margin-top: 0;
  color: #004aad;
}
.rules ul {
  padding-left: 20px;
  line-height: 1.8;
}
.rules ul li {
  margin-bottom: 10px;
}
</style>
</head>
<body>
<video autoplay muted loop class="bg-video">
  <source src="m.webm" type="video/webm">
  Your browser does not support the video tag.
</video>
<div class="overlay"></div>
<nav class="navigation">
  <a href="home.php">Home</a>
  <a href="about.php">About</a>
  <a href="service.php">Service</a>
  <a href="contact.php">Contact Us</a>
  <a href="feedback.php">Feedback</a>
  <a href="Untitled-1.php">Back to Login</a>
</nav>
<header>
  <marquee>
    <h1>Online Voting System</h1>
    <p>Your Voice, Your Power</p>
  </marquee>
</header>
<div class="container">
  <div class="intro">
    <h2>About Voting</h2>
    <p>Voting is the process by which citizens express their choice for leaders or policies...</p>
  </div>
  <div class="grid">
    <div class="card">
      <img src="bjb.jpeg" alt="Candidate A">
      <h3>Bhajab</h3>
      <p>Bhajab is committed to development, progress, and prosperity for all citizens.</p>
      <a href="bjp.php" class="btn">More About BJP</a>
    </div>
    <div class="card">
      <img src="congress.png" alt="Candidate B">
      <h3>Congaresh</h3>
      <p>Congaresh focuses on equality, justice, and welfare programs for the people.</p>
      <a href="congress.php" class="btn">More About Congress</a>
    </div>
  </div>
  <div class="rules">
    <h2>Rules of Voting</h2>
    <ul>
      <li>Only Indian citizens aged 18 years or above are eligible to vote.</li>
      <li>Voters must be registered in the official electoral roll.</li>
      <li>Each voter is allowed to cast only one vote.</li>
    </ul>
  </div>
</div>
</body>
</php>
