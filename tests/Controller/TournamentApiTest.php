<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TournamentApiTest extends WebTestCase
{
    public function testTournamentsRequireAuth(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/tournaments');
        $this->assertSame(401, $client->getResponse()->getStatusCode());
    }

    public function testTournamentsAccessibleWithJwt(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/login',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(['email' => 'admin@tournois.fr', 'password' => 'admin123'])
        );
        $this->assertSame(200, $client->getResponse()->getStatusCode(), 'Login failed — fixtures loaded?');
        $token = json_decode($client->getResponse()->getContent(), true)['token'] ?? null;
        $this->assertNotEmpty($token);

        $client->request('GET', '/api/tournaments', server: ['HTTP_AUTHORIZATION' => 'Bearer ' . $token]);
        $this->assertSame(200, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
    }
}
