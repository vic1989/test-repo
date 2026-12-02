<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\NotFoundException;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\View;

final class PostController
{
    private const SIMILAR_LIMIT = 3;

    public function __construct(
        private CategoryRepository $categories,
        private PostRepository $posts,
        private View $view
    ) {
    }

    /**
     * Post page with view counter and similar posts
     */
    public function show(int $id): string
    {
        $post = $this->posts->find($id) ?? throw new NotFoundException();

        $this->posts->incrementViews($id);
        $post['views']++;

        return $this->view->render('post.tpl', [
            'post' => $post,
            'paragraphs' => preg_split('/\R{2,}/u', trim($post['content'])),
            'categories' => $this->categories->findByPost($id),
            'similar' => $this->posts->findSimilar($id, self::SIMILAR_LIMIT),
        ]);
    }
}
