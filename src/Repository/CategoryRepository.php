<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class CategoryRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Categories that have at least one post
     */
    public function findNotEmpty(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.name, c.description
             FROM categories c
             WHERE EXISTS (SELECT 1 FROM category_post cp WHERE cp.category_id = c.id)
             ORDER BY c.id'
        )->fetchAll();
    }

    /**
     * Category by id
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, description FROM categories WHERE id = ?');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    /**
     * Categories of a post
     */
    public function findByPost(int $postId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.name
             FROM categories c
             JOIN category_post cp ON cp.category_id = c.id
             WHERE cp.post_id = ?
             ORDER BY c.name'
        );
        $statement->execute([$postId]);

        return $statement->fetchAll();
    }
}
