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

    public function findLatestByCategory(int $limit): array
    {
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

    public function countByCategory(int $categoryId): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM category_post WHERE category_id = ?');
        $statement->execute([$categoryId]);

        return (int) $statement->fetchColumn();
    }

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

    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, image, title, description, content, views, published_at FROM posts WHERE id = ?'
        );
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public function incrementViews(int $id): void
    {
        $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$id]);
    }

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
