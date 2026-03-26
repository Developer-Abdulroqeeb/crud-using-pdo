<?php

session_start();
require "config.php";

if (isset($_POST['userid'])) {
    $_SESSION['userid'] = $_POST['userid'];
}

$id = $_SESSION['userid'] ?? null;

if ($id) {
    $select = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $select->execute([$id]);
    $user = $select->fetch(PDO::FETCH_ASSOC);
}
  
if($_SERVER['REQUEST_METHOD'] == "POST" && $id){

  $name = $_POST['full_name'] ?? '';
  $email = $_POST['email'] ?? '';  
  $edit = $pdo->prepare("UPDATE  users SET name = ?, email = ? WHERE id =?");
  $edit->execute([$name, $email, $id]);              
                    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Info</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            width: 300px;
            text-align: center;
        }

        p {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        input[type="text"]:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            background: #ffffff;
            color: #764ba2;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }

        input[type="submit"]:hover {
            background: #764ba2;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
                    <a href="dashboard.php">back</a>
    <div class="form-container">
        <p>Edit User</p>
        <form action="" method="POST">
            <input type="text" name="full_name"  value="<?php  echo $user['name'] ?? '';
            ?>">
            <input type="text" name="email" value="<?php echo $user['email'] ?? ''; ?>"  >
            <input type="submit" name="submit" value="Update Profile">
        </form>
    </div>
</body>
