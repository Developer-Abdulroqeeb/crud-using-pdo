<?php

$host = "localhost";
$dbname = "pdo_db";
$username = "root";
$password = "";

try{

   $pdo =  new PDO("mysql:host=$host; dbname=$dbname", $username,$password);
   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} 
catch(PDOException $e){
      die("connection failed". $e->getMessage() );           

}

?>