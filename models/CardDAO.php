<?php

namespace models;

use exceptions\CardNotFoundException;
use PDO;

class CardDAO extends BasePDODAO
{
    public function getAll(): array
    {
        $stmt = $this->execRequest('SELECT * FROM card');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByID(string $id): array
    {
        $stmt = $this->execRequest('SELECT * FROM card WHERE id = ?', [$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            throw new CardNotFoundException("Aucune carte trouvée avec l'id $id");
        }

        return $row;
    }
    public function createCard(Card $card): int
    {
        $sql = 'INSERT INTO card
                    (id, name, cost, types, flavortext, textbox, rarity, power, toughness, extension, illustrator, url_img)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = $this->execRequest($sql, [
            $card->getId(),
            $card->getName(),
            $card->getCost(),
            $card->getTypes(),
            $card->getFlavortext(),
            $card->getTextbox(),
            $card->getRarity(),
            $card->getPower(),
            $card->getToughness(),
            $card->getExtension(),
            $card->getIllustrator(),
            $card->getUrlImg(),
        ]);

        return $stmt->rowCount();
    }
    
    public function deleteCard(string $id): int
    {
        $stmt = $this->execRequest('DELETE FROM card WHERE id = ?', [$id]);
        return $stmt->rowCount();
    }

    public function editCard(Card $card): int
    {
        $sql = 'UPDATE card
                SET name = ?, cost = ?, types = ?, flavortext = ?, textbox = ?,
                    rarity = ?, power = ?, toughness = ?, extension = ?,
                    illustrator = ?, url_img = ?
                WHERE id = ?';

        $stmt = $this->execRequest($sql, [
            $card->getName(),
            $card->getCost(),
            $card->getTypes(),
            $card->getFlavortext(),
            $card->getTextbox(),
            $card->getRarity(),
            $card->getPower(),
            $card->getToughness(),
            $card->getExtension(),
            $card->getIllustrator(),
            $card->getUrlImg(),
            $card->getId(),
        ]);

        return $stmt->rowCount();
    }
}