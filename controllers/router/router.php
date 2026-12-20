<?php

namespace controllers\Router;

use controllers\CardController;
use controllers\MainController;
use controllers\Router\Route\RouteAddCard;
use controllers\Router\Route\RouteIndex;
use Twig\Environment;
use controllers\Router\Route\RouteAddExtension;
use controllers\Router\Route\RouteLogin;
use controllers\Router\Route\RouteLogs;
use controllers\Router\Route\RouteDelCard;
use controllers\Router\Route\RouteEditCard;
use Exception;

class Router
{
    private array $routeList = [];
    private array $ctrlList = [];
    private string $action_key;
    private Environment $twig;

    public function __construct(Environment $twig, string $name_of_action_key = "action")
    {
        $this->twig = $twig;
        $this->action_key = $name_of_action_key;
        $this->createControllerList();
        $this->createRouteList();
    }

    private function createControllerList(): void
    {
        $this->ctrlList = [
            "main" => new MainController($this->twig),
            "card" => new CardController($this->twig),
        ];
    }

    private function createRouteList(): void
    {
        $this->routeList = [
            "index" => new RouteIndex("", $this->ctrlList["main"]),
            "add-card" => new RouteAddCard("add-card", $this->ctrlList["card"]),
             "add-card-extension" => new RouteAddExtension("add-card-extension", $this->ctrlList["card"]),
            "logs" => new RouteLogs("logs", $this->ctrlList["main"]),
            "login" => new RouteLogin("login", $this->ctrlList["main"]),
            "edit-card" => new RouteEditCard("edit-card", $this->ctrlList["card"]),
            "del-card"  => new RouteDelCard("del-card", $this->ctrlList["card"]),
        ];
    }

    public function routing(array $get, array $post): void
    {
        try {
        
            if (empty($post)) {
                $method = 'GET';
                $params = $get;
            } else {
                $method = 'POST';
                $params = $post;
            }

            if (isset($get[$this->action_key]) && isset($this->routeList[$get[$this->action_key]])) {
                $route = $this->routeList[$get[$this->action_key]];
            } else {
                $route = $this->routeList["index"];
            }

            $route->action($params, $method);
        } catch (Exception $e) {
            $this->ctrlList["main"]->displayError($e->getMessage());
        }
    }
}