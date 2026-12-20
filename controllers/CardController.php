<?php

namespace controllers;

use exceptions\CardNotFoundException;
use models\Card;
use PDOException;
use services\CardService;
use Twig\Environment;

class CardController
{
    private Environment $templates;
    private MainController $mainController;
    private CardService $cardService;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
        $this->mainController = new MainController($templates);
        $this->cardService = new CardService();
    }

    public function displayAddCard(?string $message = null): void
    {
        echo $this->templates->render('add-card.twig', ['message' => $message]);
    }

    public function displayAddExtension(): void
    {
        echo $this->templates->render('add-extension.twig');
    }

    public function displayEditCard(string $id): void
    {
        try {
            $card = $this->cardService->getCardById($id);
        } catch (CardNotFoundException $e) {
            $this->displayAddCard("Aucune carte ne correspond à cet identifiant.");
            return;
        }

        echo $this->templates->render('add-card.twig', [
            'card' => $card,
            'message' => null,
        ]);
    }

    public function deleteCardAndIndex(?string $id = null): void
    {
        if ($id === null) {
            $message = "Impossible de supprimer : aucune carte indiquée.";
        } else {
            try {
                $deleted = $this->cardService->deleteCard($id);
                $message = $deleted
                    ? "La carte a bien été supprimée."
                    : "Aucune carte ne correspond à cet identifiant.";
            } catch (PDOException $e) {
                $message = "Erreur lors de la suppression de la carte.";
            }
        }

        $this->mainController->index($message);
    }

    public function addCard(array $data): void
    {
        $data['id'] = uniqid();
        $card = new Card($data);

        try {
            $created = $this->cardService->createCard($card);
            $message = $created
                ? "La carte « {$card->getName()} » a bien été ajoutée."
                : "La carte n'a pas pu être ajoutée.";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout de la carte.";
        }

        $this->mainController->index($message);
    }

    public function editCardAndIndex(array $dataCard): void
    {
        $card = new Card($dataCard);

        try {
            $changed = $this->cardService->editCard($card);
            $message = $changed > 0
                ? "La carte « {$card->getName()} » a bien été mise à jour."
                : "Aucune modification n'a été enregistrée.";
        } catch (PDOException $e) {
            $message = "Erreur lors de la mise à jour de la carte.";
        }

        $this->mainController->index($message);
    }
}