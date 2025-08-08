<?php
require_once __DIR__ . "/GetConnection.php";

$connection = getConnection();

$username = 'admin';
$password = 'admin';

$sql = "SELECT * FROM admin WHERE username = :username AND password = :password";
$result = $connection->prepare($sql);
$result->bindParam('username', $username);
$result->bindParam('password', $password);
$result->execute();

if ($row = $result->fetch()) {
    echo "Berhasil Login: " . $row['username'] . PHP_EOL;
} else {
    echo "Gagal Login" . PHP_EOL;
}

var_dump($result->fetch());

$connection = null;
