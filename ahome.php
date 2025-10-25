<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Home - Voting System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: linear-gradient(135deg, #141e30, #243b55);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(12px);
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid rgba(255,255,255,0.2);
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    header h1 {
      margin: 0;
      font-size: 24px;
      background: linear-gradient(90deg,#ffcc00,#ff0066,#00ffff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    header nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 25px;
      font-weight: 600;
      position: relative;
    }
    header nav a::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -5px;
      width: 0;
      height: 3px;
      background: #ffcc00;
      transition: width .3s;
    }
    header nav a:hover::after {
      width: 100%;
    }

 
    .container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
      flex: 1;
    }

 
    .welcome {
      background: rgba(255,255,255,0.05);
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
      margin-bottom: 30px;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .welcome h2 {
      margin-bottom: 10px;
      color: #ffcc00;
    }


    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
      gap: 25px;
      margin-bottom: 30px;
    }
    .stat-card {
      background: rgba(255,255,255,0.08);
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .stat-card h3 {
      font-size: 22px;
      color: #00ffff;
    }
    .stat-card p {
      font-size: 14px;
      color: #ddd;
    }

   
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }
    .card {
      background: rgba(255,255,255,0.07);
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      text-align: center;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .card h3 {
      margin: 10px 0;
      color: #ffcc00;
    }
    .card p {
      font-size: 14px;
      color: #ccc;
    }
    .card button {
      margin-top: 15px;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(135deg,#ffcc00,#ff0066,#00ffff);
      color: #000;
      font-weight: bold;
      cursor: pointer;
    }
    .card button:hover {
      opacity: 0.9;
    }

   
    .extra-section {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 25px;
    }
    .profile, .notifications {
      background: rgba(255,255,255,0.08);
      padding: 20px;
      border-radius: 15px;
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .profile h3, .notifications h3 {
      margin-bottom: 15px;
      color: #00ffff;
    }
    .profile p, .notifications p {
      font-size: 14px;
      color: #ddd;
      margin-bottom: 10px;
    }

    footer {
      background: rgba(0,0,0,0.6);
      color: #fff;
      text-align: center;
      padding: 15px;
      border-top: 2px solid rgba(255,255,255,0.2);
      backdrop-filter: blur(8px);
    }
  </style>
</head>
<body>
  <header>
    <h1>Voting System - Admin Panel</h1>
    <nav>
      <a href="ahome.php">Home</a>
      <a href="aabout.php">About</a>
      <a href="afeedback.php">Feedback</a>
      <a href="admin.php">Check Votes</a>
      <a href="adminhome.php">Back</a>
      <a href="loginadmin.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <div class="welcome">
      <h2>Welcome, Admin!</h2>
      <p>Here you can manage candidates, monitor voters, and view live results of the voting system.</p>
    </div>

 
    <div class="stats">
      <div class="stat-card">
        <h3>120</h3>
        <p>Registered Voters</p>
      </div>
      <div class="stat-card">
        <h3>15</h3>
        <p>Candidates</p>
      </div>
      <div class="stat-card">
        <h3>98</h3>
        <p>Votes Cast</p>
      </div>
      <div class="stat-card">
        <h3>22%</h3>
        <p>Turnout</p>
      </div>
    </div>


    <div class="cards">
      <div class="card">
        <h3>Manage Candidates</h3>
        <p>Add, update, or remove candidates for the election.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>Manage Voters</h3>
        <p>Approve or block voters and keep track of registered users.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>View Results</h3>
        <p>Check real-time election results and statistics.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>Settings</h3>
        <p>Update system preferences, security, and account info.</p>
        <button>Go</button>
      </div>
    </div>

    
    <div class="extra-section">
      <div class="profile">
        <h3>Admin Profile</h3>
        <p><strong>Name:-</strong> Meet <br>Vishavaraj <br> Frensh</p>
        <p><strong>Email:-</strong> admin@example.com</p>
        <p><strong>Role:-</strong> You are Super Admin</p>
      </div>
      <div class="notifications">
        <h3>Recent Notifications</h3>
        <p>✔ New voter registered (ID: V1023)</p>
        <p>✔ Candidate list updated</p>
        <p>⚠ Attempted duplicate vote detected</p>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Voting System | Admin Panel</p>
  </footer>
</body>
</html>
