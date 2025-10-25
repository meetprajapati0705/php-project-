<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<style>
body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #1e3c72, #2a5298, #1cb5e0, #000428);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  overflow: hidden;
  position: relative;
}

/* Back to homepage button fixed at top-right of page */
.back-home {
  position: fixed;
  top: 20px;
  width: 15%;
  right: 20px;
  background: rgba(0,198,255,0.85);
  border: none;
  color: #fff;
  padding: 8px 14px;
  border-radius: 10px;
  font-size: 14px;
  cursor: pointer;
  z-index: 100;
  transition: all 0.3s ease;
}
.back-home:hover {
  background: rgba(0,198,255,1);
}

.container {
  width: 370px;
  background: rgba(255, 255, 255, 0.12);
  padding: 35px 28px;
  border-radius: 20px;
  box-shadow: 0 12px 28px rgba(0,0,0,0.5);
  backdrop-filter: blur(15px);
  color: #fff;
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  font-size: 26px;
  letter-spacing: 1.3px;
  color: #fff;
  text-shadow: 0 0 10px rgba(0,198,255,0.6);
}

input {
  width: 100%;
  padding: 13px 15px;
  margin: 12px 0;
  border: 1px solid rgba(255,255,255,0.35);
  border-radius: 10px;
  outline: none;
  background: rgba(255,255,255,0.15);
  color: #fff;
  font-size: 14px;
  transition: all 0.25s ease;
}
input::placeholder { color: rgba(255,255,255,0.65); }
input:focus {
  border-color: #00c6ff;
  background: rgba(255,255,255,0.22);
  box-shadow: 0 0 8px #00c6ff;
}

button {
  width: 100%;
  padding: 13px;
  border: none;
  background: linear-gradient(135deg,#00c6ff,#0072ff);
  color: #fff;
  font-size: 15px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  margin-top: 14px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,114,255,0.4);
}
button:hover {
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  box-shadow: 0 6px 18px rgba(0,198,255,0.6);
}

.show-pass {
  font-size: 13px;
  margin-top: 2px;
  display: flex;
  align-items: center;
  gap: 6px;
  color: #ddd;
}
.show-pass input {
  width: auto;
  accent-color: #00c6ff;
  transform: scale(1.15);
  cursor: pointer;
}
</style>
</head>
<body>

<!-- Back button fixed -->
<button class="back-home" onclick="window.location.href='Untitled.php'">← Back to Homepage</button>

<div class="container">
  <form id="loginForm">
    <h2>Admin Login</h2>
    <input type="email" id="loginEmail" placeholder="Email ID" required>
    <input type="password" id="loginPassword" placeholder="Password" required>
    <div class="show-pass">
      <input type="checkbox" onclick="togglePassword('loginPassword')"> Show Password
    </div>
    <button type="submit">Login</button>
  </form>
</div>

<script>
const adminEmail = "admin11@gmail.com";
const adminPass = "Admin@123";

function togglePassword(id) {
  let input = document.getElementById(id);
  input.type = input.type === "password" ? "text" : "password";
}

document.getElementById("loginForm").addEventListener("submit", function(e){
  e.preventDefault();
  let email = document.getElementById("loginEmail").value;
  let pass = document.getElementById("loginPassword").value;

  if(email === adminEmail && pass === adminPass){
    alert("Login successful");
    window.location.href='adminhome.php';
  } else {
    alert("Invalid email or password");
  }
});
</script>
</body>
</html>
