<?php

declare(strict_types=1);

use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Data;
use App\Core\Router;
use App\Core\View;
use App\Model\PreviewCatalog;

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }

    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';

    if (is_file($path)) {
        require $path;
    }
});

$root = dirname(__DIR__);
$dataset = $root . '/dataset';
$view = new View($root . '/views', Data::json($dataset . '/pages.json'));
$home = new HomeController($view, $dataset . '/assets/shop-logo.svg');
$catalog = new CatalogController($view, new PreviewCatalog());
$errors = new ErrorController($view);
$controllers = [
    'HomeController' => $home,
    'CatalogController' => $catalog,
    'ErrorController' => $errors,
];

$router = new Router($errors->notFound(...));

foreach (Data::csv($dataset . '/routes.csv') as $route) {
    $router->add($route['method'], $route['path'], [$controllers[$route['controller']], $route['action']]);
}

$router->add('GET', '/shop-logo.svg', $home->logo(...));

return $router;
