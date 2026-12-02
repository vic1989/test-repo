<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\View;

final class HomeController
{
    private const POSTS_PER_CATEGORY = 3;

    public function __construct(
        private CategoryRepository $categories,
        private PostRepository $posts,
        private View $view
    ) {
    }

    /**
     * Home page: categories with their latest posts
     */
    public function index(): string
    {
        return $this->view->render('home.tpl', [
            'categories' => $this->categories->findNotEmpty(),
            'posts' => $this->posts->findLatestByCategory(self::POSTS_PER_CATEGORY),
        ]);
    }
}
