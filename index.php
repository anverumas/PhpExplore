<?php 
if (preg_match('/\.(?:png|jpg|jpeg|gif)$/', $_SERVER["REQUEST_URI"])) {
    return false;    // serve the requested resource as-is.
}
if (isset($title)) {
    echo $title;
} else {
    echo 'default title';
}
var_dump($_SERVER);
function dump(...$vars) {
    foreach ($vars as $var) {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
    }
}

spl_autoload_register(function ($class) {
    $class = substr($class, 4);
    $class = str_replace('\\', '/', $class);
    require_once __DIR__ . '/src/' . $class . '.php'
});

use App\Conterollers\PublicController as PC;
//require_once __DIR__ . '/src/router.php';

use App\Router;

require __DIR__ . '/../router.php';

Router::addRoute('/', [PC::class, 'index']);
Router::addRoute('/us.php', [PC::class, 'us']);

$router = new App\Router($_SERVER['REQUEST_URI']);
$match = $router->match();

if ($match) {
    if(is_callable($match['action'])) {
        call_user_func($match['action']);
    } else if (is_array($match['action'])) {
        $controller = new $match['action'][0]();
        $method = $match['action'][1];
        $controller->$method();
    }
}
$db = new DB();
$controller = new PC();
$controller = new PC();
$controller = new PC();
$controller = new PC();
$router = new Router();
dump($router);


/* switch($_SERVER['REQUEST_URI']) {
    case '/':
        $title = 'World';
        $posts = [

        ];
        include __DIR__ . '/index.php';
        break;
    case '/us.php':
        include __DIR__ . '/us.php';
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
} */