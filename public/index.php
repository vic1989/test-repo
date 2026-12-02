<?php

declare(strict_types=1);

use App\Controller\CategoryController;
use App\Controller\HomeController;
use App\Controller\PostController;
use App\Database;
use App\Http\NotFoundException;
use App\Http\Router;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\View;

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';

try {
    $view = new View(__DIR__ . '/../templates', __DIR__ . '/../var/templates_c');
    $pdo = Database::connect($config['db']);

    $categories = new CategoryRepository($pdo);
    $posts = new PostRepository($pdo);

    $router = new Router();
    $router->get('/', fn () => (new HomeController($categories, $posts, $view))->index());
    $router->get('/category/(\d+)', fn (int $id) => (new CategoryController($categories, $posts, $view, $config['per_page']))->show($id, $_GET));
    $router->get('/post/(\d+)', fn (int $id) => (new PostController($categories, $posts, $view))->show($id));

    try {
        echo $router->dispatch($_SERVER['REQUEST_URI']);
    } catch (NotFoundException) {
        http_response_code(404);
        echo $view->render('404.tpl');
    }
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo 'Что-то пошло не так. Попробуйте обновить страницу позже.';
}
