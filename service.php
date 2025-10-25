<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Services</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #0d1b2a;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
    }

    .navigation a {
      position: relative; 
      font-size: 1.1em; 
      color: #fff; 
      text-decoration: none;
      font-weight: 500; 
      margin-left: 40px; 
    }
    .navigation a::after {
      content: ''; 
      position: absolute; 
      width: 0; 
      left: 0; 
      bottom: -6px;
      height: 3px; 
      background: #ffdd00; 
      border-radius: 5px;
      transition: width .3s ease;
    }
    .navigation a:hover { 
      color: blue; 
    }
    .navigation a:hover::after { 
      width: 100%; 
    }

    .navigation .btnlogin-popup {
      width: 130px; 
      height: 50px; 
      background: transparent;
      border: 2px solid #fff; 
      border-radius: 6px; 
      cursor: pointer;
      font-size: 1.1em; 
      color: #fff; 
      font-weight: 500; 
      margin-left: 40px;
    }
    .navigation .btnlogin-popup:hover { 
      background: black; 
      color: white;
    }

    header {
      background: linear-gradient(90deg, #1976d2, #42a5f5);
      color: white;
      padding: 20px;
      text-align: center;
      position: relative;
      z-index: 1;
    }
    header h1 {
      margin: 0;
      font-size: 2.5rem;
      color: #fff;
    }

    /* Container */
    .services-container {
      max-width: 1000px;
      margin: 40px auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      padding: 0 20px;
      position: relative;
      z-index: 1;
    }

    /* Card Style */
    .service-card {
      background: rgba(255,255,255,0.9);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      text-align: center;
    }

    .service-card h3 {
      margin-top: 0;
      color: #1976d2;
    }

    .service-card p {
      font-size: 0.95rem;
      color: #333;
    }

    footer {
      background: linear-gradient(90deg, #1976d2, #42a5f5);
      color: white;
      text-align: center;
      padding: 15px 0;
      margin-top: 200px;
      position: relative;
      z-index: 1;
    }
  </style>
</head>
<body>
  <center>
    <nav class="navigation">
        <a href="home.php">Home</a>
        <a href="about.php">About</a>
        <a href="service.php">Service</a>
        <a href="contact.php">Contact Us</a>
        <a href="feedback.php">Feedback</a>
        <a href="Untitled-1.php">Back to Login</a>
       
    </nav>
  </center>

  <header>
    <marquee>
    <h1>Our Services</h1>
    </marquee>
  </header>
<br>
  <div class="services-container">
    <div class="service-card">
      <h3>Online Voting System</h3>
      <p>Secure and user-friendly platform for conducting online elections with real-time results and data protection.</p>
    </div>
    <div class="service-card">
      <h3>Voter Registration Assistance</h3>
      <p>Helping citizens register to vote quickly and correctly, ensuring everyone’s voice is heard.</p>
    </div>
    <div class="service-card">
      <h3>Election Management</h3>
      <p>Comprehensive election planning, monitoring, and result management for organizations and institutions.</p>
    </div>
    <br><br>
    <div class="service-card">
      <h3>Awareness Campaigns</h3>
      <p>Programs and workshops to educate people about the importance of voting and democratic participation.</p>
    </div>
  </div>

  <footer>
    <p>© 2025 Voting System. All rights reserved.</p>
  </footer>
</body>
</html>
