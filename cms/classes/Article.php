<?php

declare(strict_types=1);

/**
 * Represents an article entity, providing methods to interact with the associated database table.
 */
class Article
{
    /**
     * @var int $id The unique identifier of the article.
     */
    public int $id;
    /**
     * @var string $title The title of the article.
     */
    public string $title = '';
    /**
     * @var string $content The content of the article.
     */
    public string $content = '';
    /**
     * @var string|null $published_at The date and time when the article was published (Y-m-d\TH:i:s format).
     */
    public ?string $published_at = null;

    /**
     * @var string|null $image_file The name of the uploaded image file.
     */
    public ?string $image_file = null;

    /**
     * @var array $errors An array of validation errors.
     */
    public array $errors = [];

    /**
     * Retrieves all rows from the article table, ordered by the published date.
     *
     * @param PDO $conn The database connection instance.
     * @return array An array of associative arrays representing the rows of the article table.
     */
    public static function getAll(PDO $conn): array
    {
        $sql = "SELECT * 
                FROM article
                ORDER BY published_at";

        $results = $conn->query($sql);

        return $results->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieves a paginated list of articles, optionally filtering by published status and including associated categories.
     *
     * @param PDO $conn The database connection instance.
     * @param int $limit The maximum number of articles to retrieve.
     * @param int $offset The offset for paginated results.
     * @param bool $only_published Optional. Whether to include only published articles. Defaults to false.
     * @return array An array of associative arrays representing the articles and their associated categories.
     */
    public static function getPage(PDO $conn, int $limit, int $offset, bool $only_published = false): array
    {
        $condition = $only_published ? ' WHERE published_at IS NOT NULL' : '';

        $sql = "SELECT a.*, category.name AS category_name
                FROM (SELECT * 
                        FROM article
                        $condition
                        ORDER BY published_at
                        LIMIT :limit
                        OFFSET :offset) AS a
                            LEFT JOIN article_category
                                ON a.id = article_category.article_id
                            LEFT JOIN category
                                ON article_category.category_id = category.id";

        $stmt = $conn->prepare($sql);

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $articles = [];
        $previous_article_id = null;

        foreach ($results as $row) {
            $article_id = $row['id'];

            if ($previous_article_id !== $article_id) {
                $row['category_names'] = [];
                $articles[$article_id] = $row;
            }

            if ($row['category_name'] !== null) {
                $articles[$article_id]['category_names'][] = $row['category_name'];
            }

            $previous_article_id = $article_id;
        }
        return $articles;
    }

    /**
     * Retrieves an article from the database based on the given ID.
     *
     * @param PDO $conn The database connection object.
     * @param int $id The ID of the article to be retrieved.
     * @param string $columns The columns to be retrieved from the database.
     * @return self|null An Article object if found, or null if not.
     */
    public static function getByID(PDO $conn, int $id, string $columns = '*'): ?self
    {
        $sql = "SELECT $columns
                FROM article 
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);

        if ($stmt->execute()) {
            $result = $stmt->fetch();
            return $result === false ? null : $result;
        }
        return null;
    }

    /**
     * Retrieves an article along with its associated categories from the database.
     *
     * @param PDO $conn The database connection instance.
     * @param int $id The ID of the article to retrieve.
     * @param bool $only_published Optional. If set to true, only retrieves the article if it has been published.
     * @return array An array of associative arrays containing the article data and related category information.
     */
    public static function getWithCategories(PDO $conn, int $id, bool $only_published = false): array
    {
        $sql = "SELECT article.*, category.name AS category_name
                FROM article
                    LEFT JOIN article_category
                        ON article.id = article_category.article_id
                    LEFT JOIN category
                        ON article_category.category_id = category.id   
                WHERE article.id = :id";

        if ($only_published) {
            $sql .= " AND article.published_at IS NOT NULL";
        }

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieves all categories associated with a specific article.
     *
     * @param PDO $conn The database connection instance.
     * @return array An array of associative arrays representing the rows of the category table.
     */
    public function getCategories(PDO $conn): array
    {
        $sql = "SELECT category.*
                FROM category
                JOIN article_category
                ON category.id = article_category.category_id
                WHERE article_id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Updates the article record in the database with the current instance's properties.
     *
     * @param PDO $conn The database connection instance.
     * @return bool True on success, or false on failure.
     */
    public function update(PDO $conn): bool
    {
        if ($this->validate()) {

            $sql = "UPDATE article
                    SET title = :title, 
                        content = :content, 
                        published_at = :published_at
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindValue(':title', $this->title);
            $stmt->bindValue(':content', $this->content);

            if (empty($this->published_at)) {
                $stmt->bindValue(':published_at', null, PDO::PARAM_NULL);

            } else {
                $stmt->bindValue(':published_at', $this->published_at);
            }

            return $stmt->execute();

        } else {
            return false;
        }
    }

    /**
     * Sets the categories for the current article by associating category IDs in the database.
     *
     * @param PDO $conn The database connection instance.
     * @param array $categoryIds
     * @return void
     */
    public function setCategories(PDO $conn, array $categoryIds): void
    {
        if ($categoryIds) {
            $sql = "INSERT IGNORE INTO article_category (article_id, category_id) 
                    VALUES ";

            $values = array_fill(0, count($categoryIds), "($this->id, ?)");

            $sql .= implode(', ', $values);

            $stmt = $conn->prepare($sql);

            foreach ($categoryIds as $i => $categoryId) {
                $stmt->bindValue($i + 1, $categoryId, PDO::PARAM_INT);
            }
            $stmt->execute();
        }

        $sql = "DELETE FROM article_category 
                WHERE article_id = $this->id";

        if ($categoryIds) {
            $placeholders = array_fill(0, count($categoryIds), '?');
            $sql .= " AND category_id NOT IN (" . implode(', ', $placeholders) . ")";
        }

        $stmt = $conn->prepare($sql);

        foreach ($categoryIds as $i => $categoryId) {
            $stmt->bindValue($i + 1, $categoryId, PDO::PARAM_INT);
        }
        $stmt->execute();
    }

    /**
     * Validates an article's title, content, and published date and time.
     *
     * @return bool True if validation passes without errors, false if validation fails.
     */
    protected function validate(): bool
    {
        if ($this->title === '') {
            $this->errors[] = "Title is required";
        }
        if ($this->content === '') {
            $this->errors[] = "Content is required";
        }
        if ($this->published_at !== '') {
            $date_time = date_create_from_format('Y-m-d H:i:s', $this->published_at);

            if ($date_time === false) {
                $this->errors[] = "Invalid date and time format";

            } else {
                $date_errors = date_get_last_errors();

                if ($date_errors !== false && $date_errors['warning_count'] > 0) {
                    $this->errors[] = "Invalid date and time format";
                }
            }
        }
        return empty($this->errors);
    }

    /**
     * Deletes a row from the article table based on the provided ID.
     *
     * @param PDO $conn The database connection instance.
     * @return bool True on successful execution, false otherwise.
     */
    public function delete(PDO $conn): bool
    {
        $sql = "DELETE FROM article 
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Inserts a new article into the database.
     *
     * @param PDO $conn The database connection instance.
     * @return bool True if the article was successfully created, false otherwise.
     */
    public function create(PDO $conn): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $sql = "INSERT INTO article (title, content, published_at) 
                VALUES (:title, :content, :published_at)";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':title', $this->title);
        $stmt->bindValue(':content', $this->content);

        if (empty($this->published_at)) {
            $stmt->bindValue(':published_at', null, PDO::PARAM_NULL);

        } else {
            $stmt->bindValue(':published_at', $this->published_at);
        }

        if ($stmt->execute()) {
            $this->id = (int)$conn->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Retrieves the total count of articles, with an optional filter for published articles.
     *
     * @param PDO $conn The database connection instance.
     * @param bool $only_published Whether to count only published articles. Defaults to false.
     * @return int The total count of articles based on the specified condition.
     */
    public static function getTotal(PDO $conn, bool $only_published = false): int
    {
        $condition = $only_published ? ' WHERE published_at IS NOT NULL' : '';

        $sql = "SELECT COUNT(*)
                FROM article
                $condition";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }

    /**
     * Updates the image file name for the article.
     *
     * @param PDO $conn The database connection instance.
     * @param string|null $fileName The name of the image file to set, or null to remove the image.
     * @return bool True on success, false on failure.
     */
    public function setImageFile(PDO $conn, ?string $fileName): bool
    {
        $sql = "UPDATE article
                SET image_file = :image_file 
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($fileName === null) {
            $stmt->bindValue(':image_file', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':image_file', $fileName);
        }

        return $stmt->execute();
    }

    public function publish(PDO $conn): ?string
    {
        $sql = "UPDATE article 
                SET published_at = :published_at
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);

        $published_at = date('Y-m-d H:i:s');
        $stmt->bindValue(':published_at', $published_at);

        if ($stmt->execute()) {
            return $published_at;
        }
        return null;
    }
}