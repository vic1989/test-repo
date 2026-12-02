<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class Seeder
{
    public function __construct(
        private PDO $pdo,
        private array $data,
        private string $uploadsDir
    ) {
    }

    public function run(): void
    {
        $this->prepareUploadsDir();
        $this->truncate();

        $this->pdo->beginTransaction();

        $categoryIds = $this->seedCategories();
        $this->seedPosts($categoryIds);

        $this->pdo->commit();
    }

    private function prepareUploadsDir(): void
    {
        if (!is_dir($this->uploadsDir) && !mkdir($this->uploadsDir, 0775, true)) {
            throw new RuntimeException('Не удалось создать папку ' . $this->uploadsDir);
        }
    }

    private function truncate(): void
    {
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

        foreach (['category_post', 'posts', 'categories'] as $table) {
            $this->pdo->exec("TRUNCATE TABLE $table");
        }

        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    private function seedCategories(): array
    {
        $statement = $this->pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        $ids = [];

        foreach ($this->data['categories'] as $key => $category) {
            $statement->execute([$category['name'], $category['description']]);
            $ids[$key] = (int) $this->pdo->lastInsertId();
        }

        return $ids;
    }

    private function seedPosts(array $categoryIds): void
    {
        $insertPost = $this->pdo->prepare(
            'INSERT INTO posts (image, title, description, content, views, published_at)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $attachCategory = $this->pdo->prepare(
            'INSERT INTO category_post (category_id, post_id) VALUES (?, ?)'
        );

        foreach ($this->data['posts'] as $index => [$title, $description, $categories]) {
            $image = $this->createImage($index + 1, $this->data['categories'][$categories[0]]['color']);

            $insertPost->execute([
                $image,
                $title,
                $description,
                $this->randomContent(),
                random_int(0, 1500),
                date('Y-m-d H:i:s', time() - random_int(3600, 180 * 86400)),
            ]);

            $postId = (int) $this->pdo->lastInsertId();

            foreach ($categories as $key) {
                $attachCategory->execute([$categoryIds[$key], $postId]);
            }
        }
    }

    private function randomContent(): string
    {
        $paragraphs = $this->data['paragraphs'];
        shuffle($paragraphs);

        return implode("\n\n", array_slice($paragraphs, 0, random_int(4, 6)));
    }

    private function createImage(int $number, string $color): string
    {
        $fileName = "post-$number.svg";

        $x = random_int(150, 650);
        $y = random_int(100, 350);
        $radius = random_int(90, 220);

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">
            <rect width="800" height="450" fill="$color"/>
            <circle cx="$x" cy="$y" r="$radius" fill="#ffffff" fill-opacity="0.18"/>
            <circle cx="$y" cy="$x" r="80" fill="#000000" fill-opacity="0.12"/>
        </svg>
        SVG;

        file_put_contents($this->uploadsDir . '/' . $fileName, $svg);

        return $fileName;
    }
}
