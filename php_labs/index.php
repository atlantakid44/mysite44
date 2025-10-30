<?php
// Максимальный вывод ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Автозагрузка классов
spl_autoload_register(function($class) {
    $paths = ['config/', 'models/', 'controllers/', 'views/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Начинаем сессию в самом начале
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: ' . str_replace('?action=logout', '', $_SERVER['REQUEST_URI']));
    exit;
}

try {
    $database = new Database();
    $pdo = $database->pdo;
    $controller = new PetController($pdo);
    $controller->handleRequest();
} catch (Exception $e) {
    echo "<div style='background:red;color:white;padding:20px;margin:20px;border-radius:10px;'>";
    echo "<h3>КРИТИЧЕСКАЯ ОШИБКА:</h3>";
    echo "<p><strong>" . htmlspecialchars($e->getMessage()) . "</strong></p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}
?>
