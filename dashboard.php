<?php
  require "config.php";
  

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['userId'];

    $del_stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $del_stmt->execute([$id]);
   
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>People Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 70%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .action-btn {
            padding: 5px 10px;
            margin-right: 5px;
            text-decoration: none;
            color: #fff;
            border-radius: 3px;
            font-size: 14px;
        }

        .view {
            background-color: #3498db;
        }

        .edit {
            background-color: #f1c40f;
        }

        .delete {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>

<h2>People Table</h2>

<table>
    <?php
$stmt = $pdo->prepare("SELECT * FROM users");
$stmt->execute();
$user = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<?php
 foreach($user as $users){
?>
    <tr>
        <td><?php echo $users['name'] ?></td>
        <td><?php echo  $users['email'] ?></td>
        <td style="display:flex; gap:10px;">
                    <form method="post" action="individual.php">
              <input type="hidden" value="<?php echo $users['id'] ?>" name="user_id">
              <button class="action-btn view" name="submit" type="submit">View</button>
                    </form>
       
                    <form method="post" action="edit.php">
              <input type="hidden" value="<?php echo $users['id'] ?>" name="userid">
              <button class="action-btn edit" type="submit">edit</button>
                    </form>

            <form method="post">
              <input type="hidden" value="<?php echo $users['id'] ?>" name="userId">
              <button class="action-btn delete" name="submit" type="submit">delete</button>
                    </form>
        </td>
    </tr>
    <?php
 }
    ?>
</table>

</body>
</html>