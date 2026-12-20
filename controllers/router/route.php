<?php

namespace controllers\Router;

use Exception;

abstract class Route
{
    protected string $name;

    public function __construct(string $name = "")
    {
        $this->name = $name;
    }

    // Appelle get() ou post() suivant la méthode demandée
    public function action(array $params = [], string $method = 'GET'): void
    {
        if ($method === 'POST') {
            $this->post($params);
        } else {
            $this->get($params);
        }
    }

    protected function getParam(array $array, string $paramName, bool $canBeEmpty = true)
    {
        if (isset($array[$paramName])) {
            if (!$canBeEmpty && empty($array[$paramName]))
                throw new Exception("Paramètre '$paramName' vide");
            return $array[$paramName];
        } else
            throw new Exception("Paramètre '$paramName' absent");
    }

    abstract public function get(array $params = []);

    abstract public function post(array $params = []);
}