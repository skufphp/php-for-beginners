<?php

declare(strict_types=1);

require '../includes/init.php';

Auth::requireLogin();

$conn = require '../includes/db.php';

if (isset($_GET['id'])) {

    $article = Article::getByID($conn, (int)$_GET['id']);

    if (!$article) {
        die("article not found");
    }

} else {
    die("id not supplied, article not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $previousImage = $article->image_file;

    if ($article->setImageFile($conn, null)) {

        if ($previousImage) {
            unlink("../uploads/$previousImage");
        }

        Url::redirect("/admin/edit-article-image.php?id=$article->id");
    }
}

?>

<?php require '../includes/header.php'; ?>

    <h2>Delete article image</h2>

<?php if ($article->image_file) : ?>
    <img src="/uploads/<?= $article->image_file; ?>" alt="Article image">
<?php endif; ?>

    <form method="post">
        <p>Are you sure?</p>
        <button>Delete</button>
        <a href="edit-article-image.php?id=<?= $article->id; ?>">Cancel</a>
    </form>

<?php require '../includes/footer.php'; ?>