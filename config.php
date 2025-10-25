<?php
$host = "localhost";   // usually localhost
$user = "root";        // default XAMPP user
$pass = "";            // default password is blank
$db   = "voting_system"; // your database name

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
