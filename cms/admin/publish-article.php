<?php

declare(strict_types=1);

require '../includes/init.php';

Auth::requireLogin();

$conn = require '../includes/db.php';

$article = Article::getByID($conn, (int)$_POST['id']);

$published_at = $article->publish($conn);

?><time><?= $published_at ?></time>