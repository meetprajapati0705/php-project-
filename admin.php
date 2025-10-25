<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Voting System</title>
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(135deg, #0d1b2a, #1b263b);
    color: white;
  }

  header {
    background: linear-gradient(135deg, #283593, #1e3c72);
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
  }
  header h2 {
    margin: 0;
    font-size: 22px;
    color: #fff;
    letter-spacing: 1px;
  }
  .btn, .btm {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1em;
    font-weight: bold;
    color: white;
    transition: 0.3s;
  }
  .btn { background: linear-gradient(135deg, #e63946, #d62828); }
  .btn:hover { background: linear-gradient(135deg, #d62828, #e63946); transform: scale(1.05); }
  .btm { background: linear-gradient(135deg, #06beb6, #48b1bf); margin-left: 10px; }
  .btm:hover { background: linear-gradient(135deg, #48b1bf, #06beb6); transform: scale(1.05); }

  .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 20px; margin-bottom: 30px; }
  .stat-box { background: rgba(255,255,255,0.05); backdrop-filter: blur(15px); border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.4); }
  .stat-box h3 { margin: 0; font-size: 28px; color: #00c6ff; }
  .stat-box p { margin: 5px 0 0; font-size: 14px; color: #ddd; }

  table { width: 100%; border-collapse: collapse; margin-top: 15px; border-radius: 8px; overflow: hidden; }
  th, td { padding: 14px; text-align: center; }
  th { background: #415a77; color: #fff; font-size: 15px; }
  tr:nth-child(even) { background: rgba(255,255,255,0.05); }
  tr:nth-child(odd) { background: rgba(255,255,255,0.08); }
  td { color: #eee; }

  .delete-btn {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white; border: none; padding: 7px 12px;
    border-radius: 6px; cursor: pointer; font-weight: bold;
  }
  .delete-btn:hover { background: linear-gradient(135deg, #c82333, #dc3545); }

  #resultBox {
    margin-top: 25px; padding: 20px; background: rgba(0,0,0,0.5);
    border-radius: 12px; display: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
  }
  #resultBox h3 { margin: 8px 0; color: #00ffcc; }

  .section {
    margin-top: 30px; background: rgba(255,255,255,0.05);
    padding: 20px; border-radius: 12px; backdrop-filter: blur(10px);
  }
  .section h3 { margin-top: 0; color: #00c6ff; }
  ul { padding-left: 20px; } ul li { margin: 6px 0; }

  footer { margin-top: 40px; background: #1b263b; color: #fff;
    text-align: center; padding: 15px; box-shadow: 0 -3px 10px rgba(0,0,0,0.4); }
</style>
</head>
<body>

  <header>
    <h2>🛠 Admin Panel - Voting System</h2>
    <div>
      <button class="btn" onclick="logout()">🚪 Logout</button>
      <button class="btm" onclick="back()">⬅ Back to Home</button>
    </div>
  </header>

  <div class="container">

    <div class="stats">
      <div class="stat-box">
        <h3 id="totalVoters">0</h3><p>Total Voters</p>
      </div>
      <div class="stat-box">
        <h3 id="totalVotes">0</h3><p>Votes Cast</p>
      </div>
      <div class="stat-box">
        <h3 id="bjpVotes">0</h3><p>BJP Votes</p>
      </div>
      <div class="stat-box">
        <h3 id="congressVotes">0</h3><p>Congress Votes</p>
      </div>
    </div>

    <h3>📋 Voters Who Voted</h3>
    <table>
      <thead>
        <tr>
          <th>#</th><th>Voter ID</th><th>Email</th><th>Choice</th><th>Action</th>
        </tr>
      </thead>
      <tbody id="voteList"></tbody>
    </table>

    <button class="btn" onclick="restartVoting()">🔄 Restart Voting</button>
    <button class="btn" onclick="showResult()">📊 Show Results</button>

    <div id="resultBox"></div>

    <div class="section">
      <h3>📢 Announcements</h3>
      <ul>
        <li>🛠 Maintenance scheduled on Sept 10, 2025.</li>
        <li>✅ New analytics dashboard added.</li>
        <li>⚡ Faster vote counting enabled.</li>
      </ul>
    </div>
  </div>

  <footer><p>&copy; 2025 Voting System | Admin Panel</p></footer>

<script>
// ✅ Simulated in-memory data (instead of JSON/localStorage)
let users = [
  { votingId: "V001", email: "a@example.com", choice: "BJP" },
  { votingId: "V002", email: "b@example.com", choice: "Congress" },
  { votingId: "V003", email: "c@example.com", choice: "BJP" }
];

function renderVotes() {
  const voteList = document.getElementById("voteList");
  voteList.innerHTML = "";

  const votersWhoVoted = users.filter(user => user.choice);

  votersWhoVoted.forEach((voter, index) => {
    voteList.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${voter.votingId}</td>
        <td>${voter.email}</td>
        <td>${voter.choice}</td>
        <td><button class="delete-btn" onclick="deleteVoter('${voter.email}')">Delete</button></td>
      </tr>`;
  });

  document.getElementById("totalVoters").innerText = users.length;
  document.getElementById("totalVotes").innerText = votersWhoVoted.length;
}

function deleteVoter(emailToDelete) {
  if (confirm("Are you sure you want to delete this voter's data?")) {
    users = users.filter(user => user.email !== emailToDelete);
    renderVotes();
  }
}

function restartVoting() {
  if (confirm("⚠ Clear all votes? This will reset all data.")) {
    users = [];
    renderVotes();
    document.getElementById("resultBox").style.display = "none";
  }
}

function showResult() {
  let bjpCount = 0, congressCount = 0;
  users.forEach(u => {
    if (u.choice === "BJP") bjpCount++;
    if (u.choice === "Congress") congressCount++;
  });

  let winner = "";
  if (bjpCount > congressCount) winner = "🏆 BJP Wins!";
  else if (congressCount > bjpCount) winner = "🏆 Congress Wins!";
  else winner = "🤝 It's a Tie!";

  document.getElementById("bjpVotes").innerText = bjpCount;
  document.getElementById("congressVotes").innerText = congressCount;

  const resultBox = document.getElementById("resultBox");
  resultBox.style.display = "block";
  resultBox.innerHTML = `
    <h3>📊 Final Vote Count:</h3>
    <p>🟠 BJP: <b>${bjpCount}</b></p>
    <p>🔵 Congress: <b>${congressCount}</b></p>
    <h3>${winner}</h3>`;
}

function logout() {
  window.location.href = "loginadmin.php";   
}

function back() {
  window.location.href = "Untitled.php";
}

renderVotes();
</script>
</body>
</html>
