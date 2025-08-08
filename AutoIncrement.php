<?php
require_once __DIR__ . "/GetConnection.php";
$connection = getConnection();

$connection->query("INSERT INTO customers(name, email) VALUES ('Dika', 'dika@test.com')");

$id = $connection->lastInsertId();
var_dump($id);


$connection = null;
