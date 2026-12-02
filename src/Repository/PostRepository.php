<?php

declare(strict_types=1);

namespace App\Repository;

use App\PostSort;
use PDO;

final class PostRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Latest posts of every category, grouped by category id
     *
     * A window function numbers posts inside each category by publish date,
     * so we get the top N for all categories in one query. A plain LIMIT
     * applies to the whole result, and a query per category would be N+1.
     */
    public function findLatestByCategory(int $limit): array
    {
        /*
         * Inner query: ROW_NUMBER() restarts for each category (PARTITION BY),
         * newest post gets 1, id breaks ties on equal dates.
         * Outer query: keeps the first N positions. The subquery is needed
         * because a window function result cannot be filtered in the same WHERE.
         */
        $statement = $this->pdo->prepare(
            'SELECT ranked.*
             FROM (
                 SELECT cp.category_id, p.id, p.image, p.title, p.description, p.views, p.published_at,
                        ROW_NUMBER() OVER (
                            PARTITION BY cp.category_id
                            ORDER BY p.published_at DESC, p.id DESC
                        ) AS position
                 FROM category_post cp
                 JOIN posts p ON p.id = cp.post_id
             ) AS ranked
             WHERE ranked.position <= :limit
             ORDER BY ranked.category_id, ranked.position'
        );
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        $grouped = [];

        foreach ($statement as $post) {
            $grouped[$post['category_id']][] = $post;
        }

        return $grouped;
    }

    /**
     * Number of posts in a category
     */
    public function countByCategory(int $categoryId): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM category_post WHERE category_id = ?');
        $statement->execute([$categoryId]);

        return (int) $statement->fetchColumn();
    }

    /**
     * One page of posts in a category
     */
    public function findByCategory(int $categoryId, PostSort $sort, int $limit, int $offset): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.image, p.title, p.description, p.views, p.published_at
             FROM posts p
             JOIN category_post cp ON cp.post_id = p.id
             WHERE cp.category_id = :category
             ORDER BY ' . $sort->orderBy() . '
             LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue('category', $categoryId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Post by id
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, image, title, description, content, views, published_at FROM posts WHERE id = ?'
        );
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    /**
     * Adds one view to a post
     */
    public function incrementViews(int $id): void
    {
        $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$id]);
    }

    /**
     * Posts sharing the most categories with the given one
     */
    public function findSimilar(int $postId, int $limit): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.image, p.title, p.description, p.views, p.published_at
             FROM category_post own
             JOIN category_post related
                 ON related.category_id = own.category_id AND related.post_id <> own.post_id
             JOIN posts p ON p.id = related.post_id
             WHERE own.post_id = :post
             GROUP BY p.id
             ORDER BY COUNT(*) DESC, p.published_at DESC, p.id DESC
             LIMIT :limit'
        );
        $statement->bindValue('post', $postId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
