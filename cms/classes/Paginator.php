<?php

declare(strict_types=1);

/**
 * A class designed to handle data pagination by calculating limit and offset based on the current page and the number of records per page.
 */
class Paginator
{
    /**
     * The maximum number of items to process or retrieve.
     * @var int
     */
    public int $limit;

    /**
     * The offset value typically used for pagination or determining the starting point in a data set.
     * @var int
     */
    public int $offset;

    /**
     * The number of the previous page in the paginated data set.
     * @var int|null
     */
    public ?int $previousPage = null;

    /**
     * The number of the next page in the paginated data set.
     * @var int|null
     */
    public ?int $nextPage = null;

    /**
     * Constructor to initialize pagination.
     *
     * @param string $page The current page number.
     * @param int $recordsPerPage The number of records per page.
     */
    public function __construct(string $page, int $recordsPerPage, $totalRecords)
    {
        $this->limit = $recordsPerPage;

        $page = filter_var($page, FILTER_VALIDATE_INT, [
            'options' => [
                'default' => 1,
                'min_range' => 1
            ]
        ]);

        if ($page > 1) {
            $this->previousPage = $page - 1;
        }

        $totalPages = ceil($totalRecords / $recordsPerPage);

        if ($page < $totalPages) {
            $this->nextPage = $page + 1;
        }

        $this->offset = ($page - 1) * $recordsPerPage;
    }
}