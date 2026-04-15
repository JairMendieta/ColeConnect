<?php
// router.php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Quitar el prefijo /ColeConnect si se sirve desde una subcarpeta de XAMPP
$uri = str_replace('/ColeConnect', '', $uri);
if ($uri === '' || $uri === 'index.php') {
    $uri = '/';
}

require_once 'controllers/AuthController.php';
$authController = new AuthController();

switch ($uri) {
    case '/':
    case '/login':
        $authController->showLogin();
        break;
        
    case '/login-process':
        $authController->processLogin();
        break;
        
    case '/logout':
        $authController->logout();
        break;
        
    case '/dashboard':
        require 'views/dashboard.php';
        break;
        
    default:
        http_response_code(404);
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='utf-8'><title>404</title><script src='https://cdn.tailwindcss.com'></script></head>
        <body class='bg-gray-50 flex items-center justify-center h-screen'>
            <div class='text-center'>
                <h1 class='text-6xl font-bold text-gray-800 border-b-2 border-blue-500 pb-2 drop-shadow-sm'>404</h1>
                <p class='text-xl text-gray-600 mt-4'>Página no encontrada</p>
                <a href='/' class='mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition'>Volver al inicio</a>
            </div>
        </body></html>";
        break;
}
?>
