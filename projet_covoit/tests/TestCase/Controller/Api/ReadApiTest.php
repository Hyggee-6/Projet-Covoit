<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Api;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ReadApiTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = ['app.ApiUsers', 'app.ApiTrips', 'app.ApiBookings'];

    public static function routes(): array
    {
        return [
            ['/api/me.json'],
            ['/api/trips/mine.json'],
            ['/api/trips/mine/1.json'],
            ['/api/bookings/mine.json'],
            ['/api/bookings/mine/1.json'],
        ];
    }

    private function jsonBody(): array
    {
        $this->assertHeaderContains('Content-Type', 'application/json');
        $this->assertHeaderContains('Cache-Control', 'no-store');
        return json_decode((string)$this->_response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    #[DataProvider('routes')]
    public function testRequiresSession(string $url): void
    {
        // Le courriel de préconnexion ne donne pas accès à l'API.
        $this->session(['Auth' => ['email' => 'etudiant1@isen-ouest.yncrea.fr']]);
        $this->get($url);
        $this->assertResponseCode(401);
        $body = $this->jsonBody();
        $this->assertNull($body['data']);
        $this->assertSame('UNAUTHENTICATED', $body['error']['code']);
    }

    public function testUnknownSessionUser(): void
    {
        $this->session(['Auth' => ['user_id' => 999]]);
        $this->get('/api/me.json');
        $this->assertResponseCode(401);
        $this->assertSame('UNAUTHENTICATED', $this->jsonBody()['error']['code']);
    }

    public function testProfileExcludesSecrets(): void
    {
        $this->session(['Auth' => ['user_id' => 1]]);
        $this->get('/api/me.json');
        $this->assertResponseOk();
        $this->assertSame([
            'data' => ['id' => 1, 'username' => 'etudiant1', 'email' => 'etudiant1@isen-ouest.yncrea.fr', 'email_verified' => true],
            'error' => null,
        ], $this->jsonBody());
    }

    public static function lists(): array
    {
        return [['/api/trips/mine.json'], ['/api/bookings/mine.json']];
    }

    #[DataProvider('lists')]
    public function testListOnlyContainsOwnRecords(string $url): void
    {
        $this->session(['Auth' => ['user_id' => 1]]);
        $this->get($url);
        $this->assertResponseOk();
        $body = $this->jsonBody();
        $this->assertSame([1], array_column($body['data'], 'id'));
        $this->assertNull($body['error']);
    }

    #[DataProvider('lists')]
    public function testEmptyList(string $url): void
    {
        $this->session(['Auth' => ['user_id' => 3]]);
        $this->get($url);
        $this->assertResponseOk();
        $this->assertSame(['data' => [], 'error' => null], $this->jsonBody());
    }

    public static function details(): array
    {
        return [
            ['/api/trips/mine/1.json', 200],
            ['/api/bookings/mine/1.json', 200],
            ['/api/trips/mine/2.json', 404],
            ['/api/bookings/mine/2.json', 404],
            ['/api/trips/mine/999.json', 404],
            ['/api/bookings/mine/999.json', 404],
        ];
    }

    #[DataProvider('details')]
    public function testDetailOwnership(string $url, int $status): void
    {
        $this->session(['Auth' => ['user_id' => 1]]);
        $this->get($url);
        $this->assertResponseCode($status);
        $body = $this->jsonBody();
        if ($status === 200) {
            $this->assertSame(1, $body['data']['id']);
            $this->assertNull($body['error']);
        } else {
            $this->assertNull($body['data']);
            $this->assertSame('NOT_FOUND', $body['error']['code']);
        }
    }

    public function testDocumentation(): void
    {
        $this->get('/doc');
        $this->assertResponseOk();
        $this->assertResponseContains('/api/me.json');
        $this->assertResponseContains('api-doc.js');
    }
}
