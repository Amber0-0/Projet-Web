<?php

namespace controllers\Router\Route;

use controllers\CardController;
use controllers\Router\Route;
use Exception;

class RouteEditCard extends Route
{
    private CardController $controller;

    public function __construct(string $name, CardController $controller)
    {
        parent::__construct($name);
        $this->controller = $controller;
    }

    public function get(array $params = []): void
    {
        try {
            $id = $this->getParam($params, 'id', false);
        } catch (Exception $e) {
            $this->controller->displayAddCard("id not found");
            return;
        }

        $this->controller->displayEditCard($id);
    }

    public function post(array $params = []): void
    {
        try {
            $data = [
                "id"          => $this->getParam($params, "id", false),
                "name"        => $this->getParam($params, "name", false),
                "cost"        => $this->getParam($params, "cost", false),
                "types"       => $this->getParam($params, "types", false),
                "rarity"      => $this->getParam($params, "rarity", false),
                "extension"   => $this->getParam($params, "extension", false),
                "illustrator" => $this->getParam($params, "illustrator", false),
                "url_img"     => $this->getParam($params, "url_img", false),
                "textbox"     => $this->getParam($params, "textbox") ?: null,
                "flavortext"  => $this->getParam($params, "flavortext") ?: null,
                "power"       => $this->toIntOrNull($this->getParam($params, "power")),
                "toughness"   => $this->toIntOrNull($this->getParam($params, "toughness")),
            ];
        } catch (Exception $e) {
            $this->controller->displayAddCard($e->getMessage());
            return;
        }

        $this->controller->editCardAndIndex($data);
    }

    private function toIntOrNull(string $value): ?int
    {
        return $value === '' ? null : (int) $value;
    }
}