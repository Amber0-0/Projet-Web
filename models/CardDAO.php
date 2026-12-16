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
}