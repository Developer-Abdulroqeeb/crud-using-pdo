<?php
 require "config.php";

 if($_SERVER['REQUEST_METHOD'] == "POST"){
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
           $stmt = $pdo->prepare("INSERT INTO users(name, email, password) VALUES(?,?,?) ") ;
           $stmt->execute([$name,$email,$password]);
           
           echo "operation sucessful";
 }
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: white;
    padding: 30px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
}
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
}
a {
    display: block;
    text-align: center;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>
    <form method="POST" >
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="submit">Register</button>
    </form>
    <a href="login.php">Already have an account?</a>
</div>

</body>
</html>