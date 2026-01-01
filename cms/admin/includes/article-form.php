<?php

declare(strict_types=1);

/**
 * @var Article $article
 * @var array<string> $errors
 * @var array<array> $categories
 * @var array<int> $category_ids
 */

if (!empty($article->errors)): ?>
    <ul>
        <?php foreach ($article->errors as $error): ?>
            <li><?= $error; ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" id="formArticle">
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" class="form-control" placeholder="Article title"
               value="<?= htmlspecialchars($article->title); ?>">
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea name="content" id="content" cols="40" rows="4" class="form-control"
                  placeholder="Article content"><?= $article->content; ?></textarea>
    </div>

    <div class="mb-3">
        <label for="published_at" class="form-label">Publication date and time</label>
        <input name="published_at" class="form-control" id="published_at"
               value="<?= $article->published_at; ?>">
    </div>

    <fieldset>

        <legend>Categories</legend>

        <?php foreach ($categories as $category): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="category[]" value="<?= $category['id'] ?>"
                       id="category<?= $category['id'] ?>"
                       <?php if (in_array($category['id'], $category_ids)) : ?>checked<?php endif; ?>>
                <label class="form-check-label"
                       for="category<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></label>
            </div>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit" class="btn btn-primary">Save</button>
</form>