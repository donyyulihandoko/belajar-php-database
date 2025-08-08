<?php
require_once __DIR__ . "/GetConnection.php";

$connection = getConnection();
$sql = "INSERT INTO customers(id,name,email)
        VALUES (2, 'Damar', 'damar@gmail.com')";

$connection->exec($sql);
$connection = null;
