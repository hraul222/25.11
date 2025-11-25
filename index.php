<?php

session_start();

require_once __DIR__ . '/config/app.php';

$isAdminLayout = (isset($_GET['prefix']) && $_GET['prefix'] == 'admin') == true;

$page = $_GET['page'] ?? 'home';

if ($isAdminLayout) {
    $menu = $_GET['menu'] ?? 'errors/404.php';
    $viewPath = __DIR__ . '/views/back/pages/' . $menu . '/' . $page . '.php';
    $controllerPath = __DIR__ . '/controllers/back/' . $menu . 'Controller.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    }

    if (!file_exists($viewPath)) {
        $viewPath = __DIR__ . '/views/back/pages/errors/404.php';
    }
} else {
    $viewPath = __DIR__ . '/views/front/pages/' . $page . '.php';
    $controllerPath = __DIR__ . '/controllers/front/' . $page . 'Controller.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    }

    if (!file_exists($viewPath)) {
        $viewPath = __DIR__ . '/views/front/pages/errors/404.php';
    }
}

$pageController = $page . 'Controller.php';

if ($isAdminLayout) {
    require_once __DIR__ . '/views/back/layouts/master.php';
} else {
    require_once __DIR__ . '/views/front/layouts/master.php';
}

