<?php
session_start();
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$db = $database->getConnection();

$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';

$controllerClass = ucfirst($controller) . "Controller";
// sanitize controller and action to letters only (prevents directory traversal)
$controller = preg_replace('/[^a-zA-Z]/', '', $controller);
$action = preg_replace('/[^a-zA-Z]/', '', $action);

// build controller file path using the corrected variable name
$controllerFile = __DIR__ . "/../controllers/{$controllerClass}.php";

if(!file_exists($controllerFile)){
http_response_code(404);
echo "صفحه مورد نظر یافت نشد!";
exit;
}
require_once $controllerFile;

$controllerObject = new $controllerClass($db);

if(!method_exists($controllerObject, $action)){
http_response_code(404);
echo "متد مورد نظر یافت نشد!";
exit;
}
$controllerObject->$action();
?>
