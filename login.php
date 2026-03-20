<?php

require "config.php";


if($_SERVER['REQUEST_METHOD'] == "POST"){
             $email = $_POST['email'];  
             $password = $_POST['password']; 

             $stmt = $pdo->prepare("SELECT * FROM users WHERE email= ?");
             $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if($user && password_verify($password, $user['password'])){
                    header("location: dashboard.php");
                }else{
                    echo "invalid details";
                }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>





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
    background: #007BFF;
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
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="submit">Login</button>
    </form>
    <a href="register.html">Create account</a>
</div>

</body>
</html>