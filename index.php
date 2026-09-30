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
switch($_SERVER['REQUEST_URI']) {
    case '/':
        include __DIR__ . '/index.php';
        break;
    case '/us.php':
        include __DIR__ . '/us.php';
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
}