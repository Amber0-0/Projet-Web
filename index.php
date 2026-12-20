<?php
require_once __DIR__ . '/vendor/autoload.php';

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use controllers\MainController;
use controllers\Router\Router;

$fsl = new FilesystemLoader('views');
$twig = new Environment($fsl, ['debug' => true]);
$twig->addExtension(new DebugExtension());

//$controller = new MainController($twig);
//$controller->index();

$router = new Router($twig);
$router->routing($_GET, $_POST);
?>