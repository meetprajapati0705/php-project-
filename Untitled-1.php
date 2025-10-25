<?php
$host = "localhost";   // usually localhost
$user = "root";        // default XAMPP user
$pass = "";            // default password is blank
$db   = "voting_system1"; // your database name

$conn =  mysqli_connect($host, $user, $pass, $db);

$name = $_POST['fullname'];
$email = $_POST['email'];
$age = $_POST['age'];
$voting_id = $_POST['voting_id'];
$password  = $_POST['password'];

$sql = "INSERT INTO `registration`(`fullname`, `email`, `age`, `voting_id`, `password`) VALUES ('$name','$email','$age','$voting_id','$password')";

$result = mysqli_query($conn , $sql);

if($result)
{
  echo "databsubmited";
}else{
  echo "Error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Register</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{
    display:flex;justify-content:center;align-items:center;
    min-height:100vh;flex-direction:column;position:relative;
    overflow:hidden;background:linear-gradient(135deg,#0d0d1f,#1a1a40,#2a003f);
    color:#fff
}
/* Background video */
#bgVideo{
    position:fixed;top:0;left:0;width:100%;height:100%;
    object-fit:cover;z-index:-2;opacity:0.6;  /* thoda zyada visible */
}
/* Overlay */
.overlay{
    position:fixed;top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,0.4); /* halka sa dark effect */
    z-index:-1
}
header{
    position:fixed;top:0;left:0;width:100%;
    padding:20px 100px;display:flex;justify-content:space-between;
    align-items:center;z-index:99;
    background:rgba(20,20,50,0.9);backdrop-filter:blur(10px);
    box-shadow:0 0 15px rgba(0,255,255,0.2)
}
.logo{font-size:2em;color:#00fff7;text-shadow:0 0 10px #00fff7,0 0 20px #7000ff}
.navigation a{
    position:relative;font-size:1.1em;color:#eaeaea;text-decoration:none;
    font-weight:500;margin-left:40px;transition:color 0.3s ease
}
.navigation a::after{
    content:'';position:absolute;width:0;left:0;bottom:-6px;
    height:3px;background:#00fff7;border-radius:5px;
    transition:width .3s ease
}
.navigation a:hover{color:#00fff7;text-shadow:0 0 15px #00fff7}
.navigation a:hover::after{width:100%}
.navigation .btnlogin-popup,.navigation .btnhome-popup{
    width:160px;height:50px;background:transparent;
    border:2px solid #00fff7;border-radius:6px;cursor:pointer;
    font-size:1.1em;color:#00fff7;font-weight:500;margin-left:40px;
    transition:all 0.3s ease;text-align:center;line-height:46px;
    display:inline-block
}
.navigation .btnlogin-popup:hover,.navigation .btnhome-popup:hover{
    background:#00fff7;color:#000;box-shadow:0 0 20px #00fff7,0 0 40px #7000ff
}
.wrapper{
    position:relative;width:400px;background:rgba(20,20,40,0.95);
    border:2px solid rgba(0,255,255,.4);border-radius:20px;
    backdrop-filter:blur(20px);box-shadow:0 0 40px rgba(0,255,255,.3);
    overflow:hidden;transform:scale(0);
    transition:transform .3s ease;z-index:100
}
.wrapper.active-popup{transform:scale(1)}
.wrapper .form-box{width:100%;padding:40px}
.icon-close{
    position:absolute;top:0;right:0;width:45px;height:45px;
    background:rgba(20,20,40,0.9);font-size:2em;color:#ff4f81;
    display:flex;justify-content:center;align-items:center;
    border-bottom-left-radius:20px;cursor:pointer;z-index:1;
    transition:background 0.3s ease
}
.icon-close:hover{background:#ff0033}
.form-box h2{font-size:2em;color:#00fff7;text-align:center;text-shadow:0 0 15px #00fff7}
.input-box{
    position:relative;width:100%;height:50px;
    border-bottom:2px solid #666;margin:30px 0
}
.input-box label{
    position:absolute;top:50%;left:5px;transform:translateY(-50%);
    font-size:1em;color:#aaa;font-weight:500;
    pointer-events:none;transition:.3s
}
.input-box input:focus~label,.input-box input:valid~label{top:-5px;color:#ffdd00}
.input-box input{
    width:100%;height:100%;background:transparent;border:none;
    outline:none;font-size:1em;color:#fff;font-weight:600;
    padding:0 35px 0 5px
}
.input-box .icon{
    position:absolute;right:8px;font-size:1.2em;
    color:#00fff7;line-height:57px;cursor:pointer
}
.remember-forgot{
    font-size:.9em;color:#ccc;font-weight:500;
    margin:-15px 0 15px;display:flex;justify-content:space-between
}
.btn{
    width:100%;height:45px;background:linear-gradient(90deg,#00fff7,#7000ff);
    border:none;border-radius:6px;cursor:pointer;font-size:1em;color:#000;
    font-weight:600;transition:all 0.3s ease
}
.btn:hover{background:linear-gradient(90deg,#ffdd00,#ff4f81);color:#000;box-shadow:0 0 20px #ffdd00,0 0 30px #ff4f81}
.message{font-size:.8em;margin-top:5px}
.message.invalid{color:#ff4f81}
.message.valid{color:#00ff9d}
.switch-link{font-size:.9em;text-align:center;margin-top:15px;color:#eee}
.switch-link a{color:#00fff7;text-decoration:none;font-weight:500}
.switch-link a:hover{text-decoration:underline;color:#ffdd00}
</style>
</head>
<body>
<video autoplay muted loop playsinline id="bgVideo">
  <source src="c.webm" type="video/webm">
</video>
<div class="overlay"></div>

<header>
    <h1 class="logo">Logo</h1>
    <nav class="navigation">
        <a href="ahome.php">Home</a>
        <a href="about.php">About</a>
        <a href="service.php">Service</a>
        <a href="contact.php">Contact Us</a>
        <a href="feedback.php">Feedback</a>
        <button class="btnlogin-popup">Register / Login</button>
        <a href="Untitled.php" class="btnhome-popup">Back</a>
    </nav>
</header>

<div class="wrapper">
    <span class="icon-close"><ion-icon name="close"></ion-icon></span>

    <!-- Login -->
    <div class="form-box login" style="display:none;">
        <h2>Login</h2>
        <form id="loginForm">
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" id="loginEmail" required>
                <label>Email</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="calendar"></ion-icon></span>
                <input type="number" id="loginAge" required min="18" max="100">
                <label>Age</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="card"></ion-icon></span>
                <input type="text" id="loginVotingId" required>
                <label>Voting ID</label>
            </div>
            <div class="input-box">
                <span class="icon toggle-password" onclick="togglePassword('loginPassword', this)">
                    <ion-icon name="eye-off"></ion-icon>
                </span>
                <input type="password" id="loginPassword" required>
                <label>Password</label>
            </div>
            <div class="message" id="loginMessage"></div>
            <div class="remember-forgot">
                <label><input type="checkbox">Remember me</label>
                <a href="#">Forgot Password?</a>
            </div>
            <button type="submit" class="btn">Login</button>
            <div class="switch-link">Don't have an account? <a href="#" id="showRegister">Register</a></div>
        </form>
    </div>

    <!-- Register -->
    <div class="form-box register">
        <h2>Register</h2>
        <form id="registerForm" method="POST">
            <div class="input-box">
                <span class="icon"><ion-icon name="person"></ion-icon></span>
                <input type="text" id="regName" name="fullname" required>
                <label>Full Name</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" id="regEmail" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="calendar"></ion-icon></span>
                <input type="number" id="regAge" name="age" required min="18" max="100">
                <label>Age</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="card"></ion-icon></span>
                <input type="text" id="regVotingId" name="voting_id" required>
                <label>Voting ID</label>
            </div>
            <div class="input-box">
                <span class="icon toggle-password" onclick="togglePassword('regPassword', this)">
                    <ion-icon name="eye-off"></ion-icon>
                </span>
                <input type="password" id="regPassword" name="password" required>
                <label>Password</label>
            </div>
            <div class="message" id="registerMessage"></div>
            <button type="submit" class="btn">Register</button>
            <div class="switch-link">Already have an account? <a href="#" id="showLogin">Login</a></div>
        </form>
    </div>
</div>

<script>
const wrapper=document.querySelector('.wrapper');
const btnPopup=document.querySelector('.btnlogin-popup');
const iconClose=document.querySelector('.icon-close');
const loginFormBox=document.querySelector('.form-box.login');
const registerFormBox=document.querySelector('.form-box.register');
const showRegisterLink=document.getElementById('showRegister');
const showLoginLink=document.getElementById('showLogin');

function switchToLogin(){registerFormBox.style.display='none';loginFormBox.style.display='block'}
function switchToRegister(){loginFormBox.style.display='none';registerFormBox.style.display='block'}

function getUsers() {
    let data = localStorage.getItem("users");
    if (!data) return [];
    return data.split("|").map(str => {
        const [name, email, password, age, votingId] = str.split(",");
        return { name, email, password, age, votingId };
    });
}

function saveUsers(users) {
    const data = users.map(u => [u.name, u.email, u.password, u.age, u.votingId].join(",")).join("|");
    localStorage.setItem("users", data);
}

document.getElementById("loginForm").addEventListener("submit",function(e){
    e.preventDefault();
    const email=document.getElementById("loginEmail").value;
    const password=document.getElementById("loginPassword").value;
    const age=parseInt(document.getElementById("loginAge").value);
    const votingId=document.getElementById("loginVotingId").value;

    const users = getUsers();
    const user = users.find(u=>u.email===email&&u.password===password&&parseInt(u.age)===age&&u.votingId===votingId);

    if(user){
        document.getElementById("loginMessage").innerText="✅ Login successful!";
        document.getElementById("loginMessage").className="message valid";
        localStorage.setItem("currentVoter", email + "," + votingId);
        setTimeout(()=>{window.location.href="vote.php"},1000);
    }else{
        document.getElementById("loginMessage").innerText="❌ Invalid details!";
        document.getElementById("loginMessage").className="message invalid";
    }
});

document.getElementById("registerForm").addEventListener("submit",function(e){
    e.preventDefault();
    const name=document.getElementById("regName").value;
    const email=document.getElementById("regEmail").value;
    const password=document.getElementById("regPassword").value;
    const age=parseInt(document.getElementById("regAge").value);
    const votingId=document.getElementById("regVotingId").value;

    let users=getUsers();
    if(users.find(u=>u.email===email)){
        document.getElementById("registerMessage").innerText="⚠ User already exists!";
        document.getElementById("registerMessage").className="message invalid";
        return;
    }
    users.push({name,email,password,age,votingId});
    saveUsers(users);
    document.getElementById("registerMessage").innerText="✅ Registration successful!";
    document.getElementById("registerMessage").className="message valid";
    setTimeout(()=>{switchToLogin()},1500);
});

btnPopup.addEventListener('click',()=>{wrapper.classList.add('active-popup');switchToRegister()});
iconClose.addEventListener('click',()=>{wrapper.classList.remove('active-popup')});
showRegisterLink.addEventListener('click',(e)=>{e.preventDefault();switchToRegister()});
showLoginLink.addEventListener('click',(e)=>{e.preventDefault();switchToLogin()});

function togglePassword(inputId,iconElement){
    const input=document.getElementById(inputId);
    const icon=iconElement.querySelector("ion-icon");
    if(input.type==="password"){input.type="text";icon.setAttribute("name","eye")}
    else{input.type="password";icon.setAttribute("name","eye-off")}
}
</script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
