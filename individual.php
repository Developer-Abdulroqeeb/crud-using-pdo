<?php
 require "config.php";

 $id = $_POST['user_id'];
 $stmt = $pdo->prepare("SELECT * FROM users  WHERE id =?");
 $stmt->execute([$id]);
 $user = $stmt->fetch(PDO::FETCH_ASSOC)
?>

<!DOCTYPE html>
<html lang="en">
<head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Document</title>
</head>
<body>
      <p>name: <?php echo $user['name']  ?></p>    
      <p>email: <?php echo $user['email']  ?> </p>             
</body>
</html>