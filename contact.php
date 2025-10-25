<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Voting System - Contact Election Helpdesk</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #004d40, #00796b);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      color: #333;
    }

    header {
      background: #00251a;
      color: white;
      padding: 20px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2.2rem;
    }

    nav {
      background: #00695c;
      padding: 12px;
      text-align: center;
    }

    nav a {
      font-size: 1rem;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      margin: 0 20px;
    }

    nav a:hover {
      color: #ffeb3b;
    }

    .contact-info {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      margin: 30px auto;
      max-width: 1000px;
      color: #fff;
    }

    .info-card {
      background: #00897b;
      padding: 20px;
      border-radius: 10px;
      width: 280px;
      margin: 10px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .info-card h3 {
      margin: 10px 0;
      font-size: 1.2rem;
    }

    .info-card p {
      margin: 5px 0;
      font-size: 0.95rem;
    }

    .container {
      max-width: 700px;
      margin: 20px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      flex: 1;
    }

    label {
      display: block;
      margin: 12px 0 6px;
      font-weight: bold;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #bbb;
      border-radius: 6px;
      font-size: 1rem;
    }

    button {
      background-color: #004d40;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
      width: 100%;
    }

    button:hover {
      background-color: #00251a;
    }

    .popup {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.3);
      text-align: center;
      display: none;
      z-index: 1000;
    }

    .popup h2 {
      margin: 10px 0;
      color: #004d40;
    }

    footer {
      background-color: #00251a;
      color: white;
      text-align: center;
      padding: 15px 0;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <header>
    <h1>Election Helpdesk</h1>
  </header>

  <nav>
    <a href="home.php">Home</a>
    <a href="about.php">About</a>
    <a href="service.php">Services</a>
    <a href="contact.php">Contact us</a>
    <a href="feedback.php">Feedback</a>
    <a href="Untitled-1.php">Back to Login</a>
  </nav>

  
  <div class="contact-info">
    <div class="info-card">
      <h3>📧 Email Support</h3>
      <p>support@electionvote.com</p>
    </div>
    <div class="info-card">
      <h3>📞 Voter Helpline</h3>
      <p>1800-111-123 (Toll Free)</p>
    </div>
    <div class="info-card">
      <h3>📍 Head Office</h3>
      <p>Election Commission,Sarkhej , Ahmedabad, India</p>
    </div>
  </div>

 
  <div class="container">
    <h2 style="text-align:center; color:#004d40;">Raise Your Voting Query</h2>
    <form id="contactForm">
      <label>Voter Name</label>
      <input type="text" name="name" placeholder="Enter your full name" required>

      <label>Voter ID / Email</label>
      <input type="text" name="email" placeholder="Enter your Voter ID or Email" required>

      <label>Query Subject</label>
      <input type="text" name="subject" placeholder="Eg. Voting Issue, Registration Problem" required>

      <label>Message</label>
      <textarea name="message" rows="6" placeholder="Describe your voting related issue..." required></textarea>

      <button type="submit">Submit Query</button>
    </form>
  </div>


  <div class="popup" id="successPopup">
    <h2>✅ Query Submitted!</h2>
    <p>Thank you voter. Our helpdesk will assist you shortly.</p>
  </div>

  <footer>
    <p>© 2025 Online Voting System. All rights reserved.</p>
  </footer>

  <script>
    const form = document.getElementById('contactForm');
    const popup = document.getElementById('successPopup');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      popup.style.display = 'block';   
      form.reset();                    

      setTimeout(() => {
        popup.style.display = 'none';
      }, 2500);
    });
  </script>
</body>
</php>
