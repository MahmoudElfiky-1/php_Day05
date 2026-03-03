<?php
$dbType = 'mysql';
$dbName = 'iti_46';
$host = 'localhost';
$userName= 'root';
$password='01154';

try {
  $conn = new PDO("$dbType:host=$host;dbname=$dbName", $userName, $password);
  // echo 'Connected Successfully';
  session_start();
} catch (PDOException $e) {
  echo $e->getMessage();
}
?>