<?php

declare(strict_types=1);

/**
 * @var Paginator $paginator
 */

$base = strtok($_SERVER['REQUEST_URI'], '?');

?>

<nav>
    <ul class="pagination">
        <li class="page-item">
            <?php if ($paginator->previousPage): ?>
                <a class="page-link" href="<?= $base; ?>?page=<?= $paginator->previousPage; ?>">Previous</a>
            <?php else: ?>
                <span class="page-link">Previous</span>
            <?php endif; ?>
        </li>
        <li class="page-item">
            <?php if ($paginator->nextPage): ?>
                <a class="page-link" href="<?= $base; ?>?page=<?= $paginator->nextPage; ?>">Next</a>
            <?php else: ?>
                <span class="page-link">Next</span>
            <?php endif; ?>
        </li>
    </ul>
</nav>