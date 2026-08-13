<?php

ini_set('display_errors', 1);

use Dotenv\Dotenv;

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv::createImmutable(__DIR__);

$dotenv->load();

$db = $_ENV['DB_NAME'];

try{

$dsn = "mysql:host={$_ENV['HOST']}";

$connect = new PDO($dsn, $_ENV['USER'], $_ENV['PASSWORD']);
$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$connect->exec("USE {$_ENV['DB_NAME']}");

session_start();

}catch(PDOException $err){

  echo "Database Error: " . $err->getMessage();

}


?>

