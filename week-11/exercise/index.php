<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Exercise:   Session 11 - Exercises B & C (MVC Front Controller Router)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

try {
    $pdo = getDatabaseConnection();
    $controller = new ProductController($pdo);

    $action = (string) ($_GET['action'] ?? 'list');
    switch ($action) {
        case 'list':
            $controller->index();
            break;
        case 'detail':
            $id = (int) ($_GET['id'] ?? 0);
            $controller->detail($id);
            break;
        default:
            $controller->notFound("Unknown action '{$action}'.");
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    $view = new ErrorView(500, 'Could not connect to shop_db. Please import week-10/exercise/setup.sql first.');
    echo $view->render();
}
