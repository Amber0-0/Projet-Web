<?php

namespace controllers\Router\Route;

use controllers\MainController;
use controllers\Router\Route;

class RouteIndex extends Route
{
    private MainController $controler;

    public function __construct(string $name, MainController $controler)
    {
        parent::__construct($name);
        $this->controler = $controler;
    }

    public function get(array $params = []): void
    {
        $this->controler->index();
    }

    public function post(array $params = []): void
    {
        $this->controler->index();
    }
}