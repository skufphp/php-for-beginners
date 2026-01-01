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

    try {
        switch ($_FILES['image']['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new Exception('No file uploaded');
            case UPLOAD_ERR_INI_SIZE:
                throw new Exception('File too large (php.ini limit)');
            default:
                throw new Exception('Unknown error');
        }

        if ($_FILES['image']['size'] > 1000000) {
            throw new Exception('File too large');
        }

        $mineTypes = ['image/jpeg', 'image/png', 'image/gif'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $mineTypes)) {
            throw new Exception('Invalid file type');
        }

        $pathInfo = pathinfo($_FILES['image']['name']);
        $baseName = $pathInfo['filename'];
        $baseName = preg_replace('/[^a-zA-Z0-9\-]/', '_', $baseName);
        $baseName = mb_substr($baseName, 0, 200);
        $fileName = $baseName . '.' . $pathInfo['extension'];

        $destination = "../uploads/$fileName";

        $i = 1;

        while (file_exists($destination)) {

            $fileName = $baseName . "-$i." . $pathInfo['extension'];
            $destination = "../uploads/$fileName";
            $i++;
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {

            $previousImage = $article->image_file;

            if ($article->setImageFile($conn, $fileName)) {

                if ($previousImage) {
                    unlink("../uploads/$previousImage");
                }

                Url::redirect("/admin/edit-article-image.php?id=$article->id");
            }
        } else {
            throw new Exception('Unable to move uploaded file');
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

?>

<?php require '../includes/header.php'; ?>

    <h2>Edit article image</h2>

<?php if ($article->image_file) : ?>
    <img src="/uploads/<?= $article->image_file; ?>" alt="Article image">
    <a class="delete" href="delete-article-image.php?id=<?= $article->id; ?>">Delete</a>
<?php endif; ?>

<?php if (isset($error)) : ?>
    <p><?= $error ?></p>
<?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div>
            <label for="image">Image file</label>
            <input type="file" name="image" id="image">
        </div>
        <button type="submit">Upload</button>
    </form>

<?php require '../includes/footer.php'; ?>