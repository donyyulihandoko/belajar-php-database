<?php
require_once __DIR__ . "/GetConnection.php";
require_once __DIR__ . "/Model/Comment.php";
require_once __DIR__ . "/Repository/CommentRepository.php";

use Model\Comment;
use Repository\CommentRepositoryImpl;

$connection = getConnection();
$repository = new CommentRepositoryImpl($connection);

$comment = new Comment(email: "dika@test.com", comment: "Hallo");
$repository->insert($comment);

// var_dump($repository->findAll());
var_dump($repository->findById(2));

$connection = null;
