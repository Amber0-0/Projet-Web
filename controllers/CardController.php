<?php

namespace controllers;

use Twig\Environment;

class CardController
{
    private Environment $templates;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
    }

    public function displayAddCard(?string $id = null): void
    {
        echo $this->templates->render('add-card.twig', ['id' => $id]);
    }

    public function displayAddExtension(): void
    {
        echo $this->templates->render('add-extension.twig');
    }

    public function delCard(string $id): void
    {
        $main = new MainController($this->templates);
        $main->index("La carte a bien été supprimée.");
    }
}