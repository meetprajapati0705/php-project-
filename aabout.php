<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Home - Voting System</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #162839;
      color: white;
    }
    header {
      background: #283593;
      padding: 20px;
      text-align: center;
    }
    header h1 {
      margin: 0;
      font-size: 24px;
      color: #fff;
    }
    nav {
      margin-top: 10px;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 1100px;
      margin: 20px auto;
      padding: 20px;
    }
    .welcome {
      background: #1b2a49;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 25px;
    }
    .welcome h2 {
      margin: 0;
      color: #00c6ff;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: #1b2a49;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 0 8px rgba(0,0,0,0.3);
    }
    .card h3 {
      margin: 10px 0;
      color: #00c6ff;
    }
    .card p {
      font-size: 14px;
      color: #ddd;
    }
    .card button {
      margin-top: 12px;
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      background: #00c6ff;
      color: #000;
      font-weight: bold;
      cursor: pointer;
    }
    .card button:hover {
      background: #0094cc;
      color: #fff;
    }
    .section {
      background: #1b2a49;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .section h3 {
      margin-top: 0;
      color: #00c6ff;
    }
    ul {
      padding-left: 20px;
    }
    ul li {
      margin-bottom: 6px;
    }
    footer {
      background: #283593;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 30px;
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
      <p>Manage candidates, monitor voters, track elections, and view results.</p>
    </div>

    <div class="cards">
      <div class="card">
        <h3>Manage Candidates</h3>
        <p>Add, update, or remove candidates for the election.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>Manage Voters</h3>
        <p>Approve or block voters and track registered users.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>View Results</h3>
        <p>Check real-time election results and statistics.</p>
        <button>Go</button>
      </div>
      <div class="card">
        <h3>Settings</h3>
        <p>Update system preferences and account info.</p>
        <button>Go</button>
      </div>
    </div>

    <div class="section">
      <h3>📅 Upcoming Elections</h3>
      <ul>
        <li>Student Council Election - Sept 10, 2025</li>
        <li>City Ward Election - Oct 2, 2025</li>
        <li>National Assembly Election - Nov 20, 2025</li>
      </ul>
    </div>

    <div class="section">
      <h3>📢 Announcements</h3>
      <ul>
        <li>System maintenance scheduled for Sept 5, 2025.</li>
        <li>New voter verification feature added.</li>
        <li>Results dashboard upgraded with live charts.</li>
      </ul>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Voting System | Admin Panel</p>
  </footer>
</body>
</php>
