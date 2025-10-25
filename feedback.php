<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Feedback</title>
<style>
/* --- same CSS, unchanged --- */
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #fff;
  min-height: 100vh;
  position: relative;
  overflow-x: hidden;
}
#bgVideo { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
#overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: -1; }
header { background: rgba(0,0,0,0.5); padding: 20px; text-align: center; box-shadow: 0 3px 12px rgba(0,0,0,0.4); }
header h1 { font-size: 28px; letter-spacing: 1px; }
nav { margin-top: 12px; }
nav a { color: #fff; text-decoration: none; margin: 0 12px; font-weight: 500; transition: 0.3s; }
nav a:hover { color: #00c6ff; border-bottom: 2px solid #00c6ff; padding-bottom: 3px; }
.btnlogin-popup { margin-left: 20px; padding: 6px 14px; background: #00c6ff; border: none; border-radius: 6px; color: #fff; cursor: pointer; transition: 0.3s; }
.btnlogin-popup:hover { background: #0096c7; }
.container { max-width: 700px; margin: 80px auto 30px; background: rgba(255,255,255,0.08); padding: 25px; border-radius: 12px; backdrop-filter: blur(12px); box-shadow: 0 6px 20px rgba(0,0,0,0.4); }
label { display: block; margin: 12px 0 6px; font-weight: bold; color: #eee; }
input, textarea { width: 100%; padding: 12px; margin-bottom: 20px; border: none; border-radius: 8px; outline: none; background: rgba(255,255,255,0.1); color: #fff; }
input:focus, textarea:focus { border: 1px solid #00c6ff; }
button[type="submit"] { background: linear-gradient(135deg, #00c6ff, #0096c7); color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
button[type="submit"]:hover { transform: scale(1.05); background: linear-gradient(135deg, #0096c7, #00c6ff); }
.popup { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; color: #333; padding: 30px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.3); text-align: center; display: none; animation: fadeIn 0.5s ease-in-out; }
.popup img { width: 60px; margin-bottom: 12px; }
@keyframes fadeIn { from {opacity:0; transform: translate(-50%, -45%);} to {opacity:1; transform: translate(-50%, -50%);} }
</style>
</head>
<body>

<!-- Background Video -->
<video autoplay muted loop playsinline id="bgVideo">
  <source src="f.mp4" type="video/mp4">
  Your browser does not support the video tag.
</video>
<div id="overlay"></div>

<header>
  <h1>💬 Give Your Feedback</h1>
  <nav>
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="service.php">Service</a>
      <a href="contact.php">Contact</a>
      <a href="feedback.php">Feedback</a>
      <button onclick="window.location.href='Untitled-1.php'" class="btnlogin-popup">
        Register / Login
      </button>
  </nav>
</header>

<div class="container">
  <form id="contactForm">
    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Your Email</label>
    <input type="email" name="email" required>

    <label>Your Feedback</label>
    <textarea name="message" rows="6" required></textarea>

    <button type="submit">Send Feedback</button>
  </form>
</div>

<div class="popup" id="successPopup">
  <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Yes_Check_Circle.svg/1024px-Yes_Check_Circle.svg.png" alt="Success">
  <h2>Message Sent!</h2>
  <p>Thanks for your feedback 🙏</p>
</div>

<script>
// --- No JSON version ---
const form = document.getElementById('contactForm');
const popup = document.getElementById('successPopup');

function getFeedbacks() {
  let data = localStorage.getItem("feedbacks");
  if (!data) return [];
  return data.split("|").map(entry => {
    const [name, email, message, date] = entry.split("~");
    return { name, email, message, date };
  });
}

function saveFeedbacks(feedbacks) {
  const data = feedbacks.map(f => [f.name, f.email, f.message, f.date].join("~")).join("|");
  localStorage.setItem("feedbacks", data);
}

form.addEventListener('submit', function(e) {
  e.preventDefault();

  const name = form.name.value.trim();
  const email = form.email.value.trim();
  const message = form.message.value.trim();

  let feedbacks = getFeedbacks();
  feedbacks.push({ name, email, message, date: new Date().toLocaleString() });
  saveFeedbacks(feedbacks);

  popup.style.display = 'block';
  form.reset();

  setTimeout(() => { popup.style.display = 'none'; }, 2000);
});
</script>
</body>
</html>
