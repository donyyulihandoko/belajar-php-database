<?php
require_once __DIR__ . "/GetConnection.php";

$connection = getConnection();
$sql = "INSERT INTO admin(username, password)
        VALUES ('admin', 'admin')";

$connection->exec($sql);
$connection = null;
