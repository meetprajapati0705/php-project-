<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Feedbacks</title>
  <style>
    body {font-family: Arial, sans-serif; background: #162839; color:white; margin:0; padding:0;}
    header {background:#283593; padding:20px; text-align:center;}
    .container {max-width:900px; margin:20px auto; background:white; color:black;
      padding:20px; border-radius:10px;}
    table {width:100%; border-collapse:collapse; margin-top:15px;}
    th, td {border:1px solid #ddd; padding:10px; text-align:left;}
    th {background:#283593; color:white;}
    .btn {padding:8px 15px; margin:5px; border:none; border-radius:6px; cursor:pointer;}
    .restart {background:#e63946; color:white;}
    .logout {background:#f57c00; color:white;}
    .delete {background:#d32f2f; color:white; padding:5px 10px;}
  </style>
</head>
<body>
  <header>
    <h1>📋 All User Feedbacks</h1>
    <button class="btn restart" onclick="restartFeedbacks()">🔄 Restart</button>
    <button class="btn logout" onclick="logout()">🚪 Logout</button>
    <button class="btn restart" onclick="back()">Back</button>
  </header>

  <div class="container">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="feedbackList"></tbody>
    </table>
  </div>

  <script>
    function loadFeedbacks() {
      let feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
      const list = document.getElementById("feedbackList");
      list.innerHTML = "";

      feedbacks.forEach((fb, i) => {
        list.innerHTML += `
          <tr>
            <td>${i+1}</td>
            <td>${fb.name}</td>
            <td>${fb.email}</td>
            <td>${fb.message}</td>
            <td>${fb.date}</td>
            <td><button class="delete" onclick="deleteFeedback(${i})">Delete</button></td>
          </tr>
        `;
      });
    }

    function deleteFeedback(index) {
      if (confirm("Are you sure you want to delete this feedback?")) {
        let feedbacks = JSON.parse(localStorage.getItem("feedbacks")) || [];
        feedbacks.splice(index, 1); // remove selected feedback
        localStorage.setItem("feedbacks", JSON.stringify(feedbacks));
        loadFeedbacks();
      }
    }

    function restartFeedbacks() {
      if (confirm("⚠ Are you sure you want to clear ALL feedbacks?")) {
        localStorage.removeItem("feedbacks");
        loadFeedbacks();
      }
    }

    function logout() {
  
      window.location.href = "loginadmin.html";
    }

    window.onload = loadFeedbacks;

    function back(){
      window.location.href = "adminhome.html";
    }
  </script>
</body>
</html>
