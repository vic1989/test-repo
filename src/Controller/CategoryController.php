<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\NotFoundException;
use App\Paginator;
use App\PostSort;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\View;

final class CategoryController
{
    public function __construct(
        private CategoryRepository $categories,
        private PostRepository $posts,
        private View $view,
        private int $perPage
    ) {
    }

    /**
     * Category page with sorting and pagination
     */
    public function show(int $id, array $query): string
    {
        $category = $this->categories->find($id) ?? throw new NotFoundException();

        $sort = PostSort::tryFrom($this->stringParam($query, 'sort')) ?? PostSort::Date;
        $page = max(1, (int) $this->stringParam($query, 'page'));

        $paginator = new Paginator($this->posts->countByCategory($id), $this->perPage, $page);

        if ($paginator->isOutOfRange()) {
            throw new NotFoundException();
        }

        return $this->view->render('category.tpl', [
            'category' => $category,
            'posts' => $this->posts->findByCategory($id, $sort, $paginator->perPage, $paginator->offset()),
            'sort' => $sort->value,
            'sortOptions' => PostSort::cases(),
            'paginator' => $paginator,
        ]);
    }

    /**
     * Returns a query parameter only if it is a string
     */
    private function stringParam(array $query, string $name): string
    {
        $value = $query[$name] ?? '';

        return is_string($value) ? $value : '';
    }
}
