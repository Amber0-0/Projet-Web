<?php

use config\Config;
use config\ConfigMode;
use exceptions\CardNotFoundException;
use models\Card;
use PHPUnit\Framework\TestCase;
use services\CardService;

final class CardTest extends TestCase
{
    private CardService $service;

    // Est executé avant chaque test
    protected function setUp(): void
    {
        Config::setMode(ConfigMode::TESTMODE);
        $this->service = new CardService();
    }

    // Est executé après chaque test
    protected function tearDown(): void
    {
        Config::setMode(ConfigMode::DEBUGMODE);
    }

    public function testGetAllCards(): void
    {
        $cards = $this->service->getAllCards();

        $this->assertCount(3, $cards);
        $this->assertContainsOnlyInstancesOf(Card::class, $cards);
    }

    public function testGetOneCardByID(): void
    {
        $card = $this->service->getCardById('01a27f6c-c450-7b25-8d5d-372db5188ceb');

        $this->assertSame('Elfe de test', $card->getName());
        $this->assertSame('{G}', $card->getCost());
        $this->assertSame(1, $card->getPower());
        $this->assertNull($card->getFlavortext());
    }

    public function testGetNonExistentID(): void
    {
        $this->expectException(CardNotFoundException::class);
        $this->service->getCardById('00000000-0000-7000-8000-000000000000');
    }
}