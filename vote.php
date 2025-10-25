<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voting Page</title>
  <style>
    /* Body */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      color: #f1f1f1;
      text-align: center;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Header */
    header {
      position: relative;
      background: rgba(15, 25, 40, 0.95);
      padding: 40px 0 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.6);
      backdrop-filter: blur(6px);
    }

    .logout-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: linear-gradient(135deg, #e63946, #b71c1c);
      color: white;
      padding: 6px 14px;   /* smaller size */
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.9em;
      font-weight: 600;
      letter-spacing: 0.3px;
      box-shadow: 0 3px 8px rgba(230,57,70,0.6);
    }
    .logout-btn:hover {
      background: linear-gradient(135deg, #b71c1c, #e63946);
    }

    /* Heading */
    h2 {
      margin-top: 40px;
      font-size: 28px;
      letter-spacing: 1px;
      color: #00f7ff;
      text-shadow: 0 2px 8px rgba(0, 247, 255, 0.4);
    }

    /* Container */
    .container {
      margin-top: 50px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 80px;
      flex-wrap: wrap;
    }

    /* Party Card */
    .party {
      background: rgba(255,255,255,0.05);
      border-radius: 16px;
      padding: 25px 30px;
      width: 250px;
      text-align: center;
      box-shadow: 0 6px 18px rgba(0,0,0,0.6);
      backdrop-filter: blur(8px);
      transition: 0.3s;
    }

    .party:hover {
      background: rgba(255,255,255,0.08);
      transform: translateY(-4px);
    }

    .party img {
      width: 130px;
      height: 130px;
      object-fit: contain;
      border-radius: 12px;
      background: white;
      padding: 12px;
      margin-bottom: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    }

    /* Points List */
    .points {
      text-align: left;
      margin: 15px 0;
      padding-left: 15px;
      font-size: 14px;
      color: #dfe6e9;
    }
    .points li {
      margin: 6px 0;
      list-style: "✔ ";
      color: #ffeb3b;
      text-shadow: 0 1px 4px rgba(0,0,0,0.6);
    }

    /* Buttons */
    button {
      padding: 12px 24px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1em;
      font-weight: bold;
      letter-spacing: 0.5px;
      width: 100%;
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    }

    .bjp {
      background: linear-gradient(135deg, #ff9800, #e65100);
      color: white;
      box-shadow: 0 4px 12px rgba(255,152,0,0.6);
    }

    .bjp:hover {
      background: linear-gradient(135deg, #e65100, #ff9800);
    }

    .congress {
      background: linear-gradient(135deg, #2196f3, #0d47a1);
      color: white;
      box-shadow: 0 4px 12px rgba(33,150,243,0.6);
    }

    .congress:hover {
      background: linear-gradient(135deg, #0d47a1, #2196f3);
    }

    /* Thank you message */
    h3 {
      margin-top: 40px;
      font-size: 22px;
      color: #ffeb3b;
      text-shadow: 0 2px 6px rgba(255, 235, 59, 0.4);
    }

    /* Extra Section */
    .about {
      margin: 60px auto;
      max-width: 800px;
      padding: 30px;
      background: rgba(255,255,255,0.05);
      border-radius: 14px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.6);
    }
    .about h2 {
      font-size: 26px;
      color: #ffeb3b;
    }
    .about p {
      font-size: 16px;
      line-height: 1.6;
      color: #e0e0e0;
    }

    /* Footer */
    footer {
      margin-top: auto;
      background: rgba(10, 15, 25, 0.95);
      padding: 30px;
      text-align: center;
      color: #dcdcdc;
      font-size: 14px;
    }
    footer .social {
      margin-top: 12px;
    }
    footer a {
      margin: 0 8px;
      text-decoration: none;
      color: #00f7ff;
      font-weight: bold;
    }
    footer a:hover {
      color: #ffeb3b;
    }
  </style>
</head>
<body>
  <header>
    <button onclick="logout()" class="logout-btn">Logout</button>
  </header>

  <h2>🗳 Cast Your Vote</h2>
  <div class="container" id="voteButtons">
    <div class="party">
      <img src="bjb.jpeg" alt="BJP Logo">
      <ul class="points">
        <li>Digital India Growth</li>
        <li>Startup & Innovation Support</li>
        <li>Infrastructure Development</li>
        <li>Make in India Initiatives</li>
      </ul>
      <button class="bjp" onclick="castVote('BJP')">Vote BJP</button>
    </div>

    <div class="party">
      <img src="congress.png" alt="Congress Logo">
      <ul class="points">
        <li>Focus on Education & Jobs</li>
        <li>Healthcare & Social Welfare</li>
        <li>Agriculture & Rural Development</li>
        <li>Democratic & Inclusive Policies</li>
      </ul>
      <button class="congress" onclick="castVote('Congress')">Vote Congress</button>
    </div>
  </div>

  <section class="about">
    <h2>ℹ️ About This Voting System</h2>
    <p>
      This online voting system is designed to ensure transparency, fairness, and one-person-one-vote rule.
      Every voter can securely cast their vote and contribute to a democratic decision-making process.
      Your vote is important and helps in shaping the future of our nation.
    </p>
  </section>

  <footer>
    <p>© 2025 Online Voting Platform | All Rights Reserved</p>
  </footer>

  <script>
    // Helper functions to convert object <-> string manually (no JSON)
    function objectToString(obj) {
      return Object.entries(obj).map(([k,v]) => `${k}:${v}`).join(';');
    }

    function stringToObject(str) {
      const obj = {};
      if (!str) return obj;
      str.split(';').forEach(pair => {
        const [k, v] = pair.split(':');
        if (k) obj[k] = v;
      });
      return obj;
    }

    function arrayToString(arr) {
      return arr.map(objectToString).join('|');
    }

    function stringToArray(str) {
      if (!str) return [];
      return str.split('|').map(stringToObject);
    }

    function getUsers() {
      return stringToArray(localStorage.getItem('users'));
    }

    function saveUsers(users) {
      localStorage.setItem('users', arrayToString(users));
    }

    function getCurrentVoter() {
      return stringToObject(localStorage.getItem('currentVoter'));
    }

    function saveCurrentVoter(voter) {
      localStorage.setItem('currentVoter', objectToString(voter));
    }

    function castVote(choice) {
      let currentVoter = getCurrentVoter();
      if (!currentVoter.email) {
        alert("⚠ Please login first!");
        window.location.href = "Untitled-1.html";
        return;
      }

      let users = getUsers();
      let voted = false;

      users = users.map(u => {
        if (u.email === currentVoter.email && u.votingId === currentVoter.id) {
          if (u.choice) {
            voted = true;
          } else {
            u.choice = choice;
          }
        }
        return u;
      });

      if (voted) {
        alert("⚠ You have already voted! You can only vote once.");
        return;
      }

      saveUsers(users);
      alert("✅ Your vote for " + choice + " has been recorded.");
      document.getElementById("voteButtons").innerHTML =
        "<h3>Thanks! You have already cast your vote.</h3>";
    }

    window.onload = () => {
      let currentVoter = getCurrentVoter();
      if (!currentVoter.email) return;

      let users = getUsers();
      let user = users.find(u => u.email === currentVoter.email && u.votingId === currentVoter.id);

      if (user && user.choice) {
        document.getElementById("voteButtons").innerHTML =
          "<h3>⚠ You have already cast your vote.</h3>";
      }
    };

    function logout() {
      window.location.href = "Untitled-1.php";
    }
  </script>
</body>
</html>
