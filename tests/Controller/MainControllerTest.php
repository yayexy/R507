<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class MainControllerTest extends WebTestCase
{
    public function testLoginPageIsDisplayed(): void
    {
        $client = static::createClient();
        $client->request('GET', '/connexion');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form');
        $this->assertSelectorExists('input[name="_username"]');
        $this->assertSelectorExists('input[name="_password"]');
    }

    public function testAdminRequiresAuthentication(): void
    {
        $client = static::createClient([], ['HTTP_HOST' => $_ENV['APP_BASE_DOMAIN'] ?? 'localhost']);
        $client->request('GET', '/admin');

        $this->assertResponseRedirects();
    }
}
