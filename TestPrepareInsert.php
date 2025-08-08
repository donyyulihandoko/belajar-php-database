<?php
require_once __DIR__ . "/GetConnection.php";

$connection = getConnection();

$username = 'bulan';
$password = 'rahasia';

$sql = "INSERT INTO admin(username, password) VALUES (:username, :password)";
$result = $connection->prepare($sql);
$result->bindParam('username', $username);
$result->bindParam('password', $password);
$result->execute();

// $success = false;
// $find_user = null;

// foreach ($result as $row) {
//     $success = true;
//     $find_user = $row['username'];
// }
// if ($success) {
//     echo "Anda berhasil login : " . $find_user . PHP_EOL;
// } else {
//     echo "Gagal Login" . PHP_EOL;
// }

$connection = null;
