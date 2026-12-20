<?php

namespace controllers;

use services\CardService;
use Twig\Environment;

class MainController
{
    private Environment $templates;
    private CardService $cardService;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
        $this->cardService = new CardService();
    }

    public function index(?string $message = null): void
    {
        echo $this->templates->render('home.twig', [
            'username' => 'Enzo',
            'cards' => $this->cardService->getAllCards(),
            'message' => $message,
        ]);
    }

    public function displayLogs(): void
    {
        echo $this->templates->render('logs.twig');
    }

    public function displayLogin(): void
    {
        echo $this->templates->render('login.twig');
    }

    public function displayError(string $message): void
    {
        echo $this->templates->render('error.twig', ['message' => $message]);
    }
}