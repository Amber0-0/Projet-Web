<?php

namespace services;

use models\Card;
use models\CardDAO;

class CardService
{
    private CardDAO $cardDAO;

    public function __construct()
    {
        $this->cardDAO = new CardDAO();
    }

    /** @return Card[] */
    public function getAllCards(): array
    {
        $cards = [];
        foreach ($this->cardDAO->getAll() as $row) {
            $cards[] = new Card($row);
        }
        return $cards;
    }

    public function getCardById(string $id): Card
    {
        return new Card($this->cardDAO->getByID($id));
    }

    public function createCard(Card $card): bool
    {
        return $this->cardDAO->createCard($card) > 0;
    }

    public function deleteCard(string $id): bool
    {
        return $this->cardDAO->deleteCard($id) > 0;
    }

    public function editCard(Card $card): int
    {
        return $this->cardDAO->editCard($card);
    }
}