<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Api;

use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class WriteApiTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = ['app.ApiUsers', 'app.ApiTrips', 'app.ApiBookings'];

    private function loginAs(int $id): void
    {
        $this->session(['Auth' => ['user_id' => $id]]);
        $this->enableCsrfToken('covoitCrsfToken');
    }

    private function tripInput(): array
    {
        return [
            'departure_city' => 'Nantes', 'arrival_city' => 'Rennes',
            'departure_time' => '2035-12-01T08:00:00+01:00',
            'arrival_time' => '2035-12-01T09:30:00+01:00', 'seats' => 4,
        ];
    }

    private function body(): array
    {
        $this->assertHeaderContains('Content-Type', 'application/json');
        return json_decode((string)$this->_response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function testCreateTrip(): void
    {
        $this->loginAs(1);
        $this->post('/api/trips.json', $this->tripInput());
        $this->assertResponseCode(201);
        $body = $this->body();
        $trip = $this->fetchTable('Trips')->get($body['data']['id']);
        $this->assertSame(1, (int)$trip->driver_id);
        $this->assertSame('Rennes', $trip->arrival_city);
        $this->assertSame(strtotime('2035-12-01T08:00:00+01:00'), strtotime($body['data']['departure_time']));
    }

    public function testCreateTripJson(): void
    {
        $this->loginAs(1);
        $token = (new CsrfProtectionMiddleware())->createToken();
        $this->cookie('covoitCrsfToken', $token);
        $this->configRequest(['headers' => [
            'Content-Type' => 'application/json', 'Accept' => 'application/json', 'X-CSRF-Token' => $token,
        ]]);
        $this->post('/api/trips.json', json_encode($this->tripInput(), JSON_THROW_ON_ERROR));
        $this->assertResponseCode(201);
        $this->assertSame(4, $this->body()['data']['seats']);
    }

    public static function invalidTrips(): array
    {
        return [[['seats' => 0]], [['seats' => 9]], [['driver_id' => 2]], [['departure_time' => '2035-02-30T08:00:00Z']]];
    }

    #[DataProvider('invalidTrips')]
    public function testInvalidTrip(array $overrides): void
    {
        $this->loginAs(1);
        $this->post('/api/trips.json', array_replace($this->tripInput(), $overrides));
        $this->assertResponseCode(422);
        $this->assertSame('INVALID_DATA', $this->body()['error']['code']);
        $this->assertSame(2, $this->fetchTable('Trips')->find()->count());
    }

    public function testChronologyRule(): void
    {
        $this->loginAs(1);
        $this->post('/api/trips.json', array_replace($this->tripInput(), ['arrival_time' => '2035-12-01T06:00:00Z']));
        $this->assertResponseCode(409);
        $this->assertArrayHasKey('arrival_time', $this->body()['error']['details']);
    }

    public function testPatchOwnTrip(): void
    {
        $this->loginAs(1);
        $this->patch('/api/trips/1.json', ['seats' => 4]);
        $this->assertResponseOk();
        $this->assertSame(4, $this->body()['data']['seats']);
        $this->assertSame(4, (int)$this->fetchTable('Trips')->get(1)->seats);
    }

    public function testPatchOtherTrip(): void
    {
        $this->loginAs(1);
        $this->patch('/api/trips/2.json', ['seats' => 4]);
        $this->assertResponseCode(404);
        $this->assertSame(3, (int)$this->fetchTable('Trips')->get(2)->seats);
    }

    public function testCapacityCannotBeReducedBelowBookings(): void
    {
        $this->fetchTable('Bookings')->updateAll(['seats' => 2], ['id' => 2]);
        $this->loginAs(1);
        $this->patch('/api/trips/1.json', ['seats' => 1]);
        $this->assertResponseCode(409);
        $this->assertSame(3, (int)$this->fetchTable('Trips')->get(1)->seats);
    }

    public function testDeleteReservedTrip(): void
    {
        $this->loginAs(1);
        $this->delete('/api/trips/1.json');
        $this->assertResponseCode(409);
        $this->assertTrue($this->fetchTable('Trips')->exists(['id' => 1]));
    }

    public function testDeleteUnreservedTrip(): void
    {
        $this->fetchTable('Bookings')->deleteAll(['trip_id' => 1]);
        $this->loginAs(1);
        $this->delete('/api/trips/1.json');
        $this->assertResponseOk();
        $this->assertSame(['id' => 1, 'deleted' => true], $this->body()['data']);
        $this->assertFalse($this->fetchTable('Trips')->exists(['id' => 1]));
    }

    public function testDeleteOtherTrip(): void
    {
        $this->loginAs(1);
        $this->delete('/api/trips/2.json');
        $this->assertResponseCode(404);
    }

    public function testCreateBooking(): void
    {
        $this->loginAs(3);
        $this->post('/api/bookings.json', ['trip_id' => 1, 'seats' => 2]);
        $this->assertResponseCode(201);
        $body = $this->body();
        $this->assertSame('confirmed', $body['data']['status']);
        $this->assertSame(1, $body['data']['trip']['id']);
        $this->assertSame(3, (int)$this->fetchTable('Bookings')->get($body['data']['id'])->passenger_id);
    }

    public static function bookingConflicts(): array
    {
        return [[1, 1, 1], [1, 2, 1], [3, 1, 3]];
    }

    #[DataProvider('bookingConflicts')]
    public function testBookingConflict(int $user, int $trip, int $seats): void
    {
        $this->loginAs($user);
        $this->post('/api/bookings.json', ['trip_id' => $trip, 'seats' => $seats]);
        $this->assertResponseCode(409);
        $this->assertSame('BOOKING_CONFLICT', $this->body()['error']['code']);
        $this->assertSame(2, $this->fetchTable('Bookings')->find()->count());
    }

    public function testUnknownBookingTrip(): void
    {
        $this->loginAs(3);
        $this->post('/api/bookings.json', ['trip_id' => 999, 'seats' => 1]);
        $this->assertResponseCode(404);
    }

    public function testCannotSetPassengerOrStatus(): void
    {
        $this->loginAs(3);
        $this->post('/api/bookings.json', ['trip_id' => 1, 'seats' => 1, 'passenger_id' => 2, 'status' => 'confirmed']);
        $this->assertResponseCode(422);
    }

    public function testCancelOwnBooking(): void
    {
        $this->loginAs(1);
        $this->delete('/api/bookings/1.json');
        $this->assertResponseOk();
        $this->assertFalse($this->fetchTable('Bookings')->exists(['id' => 1]));
        $this->assertSame(0, $this->fetchTable('Bookings')->reservedSeats(2));
    }

    public function testCancelOtherBooking(): void
    {
        $this->loginAs(1);
        $this->delete('/api/bookings/2.json');
        $this->assertResponseCode(404);
        $this->assertTrue($this->fetchTable('Bookings')->exists(['id' => 2]));
    }

    public function testWriteRequiresAuthentication(): void
    {
        $this->enableCsrfToken('covoitCrsfToken');
        $this->post('/api/trips.json', $this->tripInput());
        $this->assertResponseCode(401);
        $this->assertSame('UNAUTHENTICATED', $this->body()['error']['code']);
    }

    public function testWriteRequiresCsrf(): void
    {
        $this->session(['Auth' => ['user_id' => 1]]);
        $this->post('/api/trips.json', $this->tripInput());
        $this->assertResponseCode(403);
    }

    public function testHtmlBookingUsesCapacityRule(): void
    {
        $this->loginAs(3);
        $this->post('/trajets/reserver/1', ['seats' => 3]);
        $this->assertResponseCode(302);
        $this->assertSame(2, $this->fetchTable('Bookings')->find()->count());
    }

    public function testHtmlDeletionUsesBookingRule(): void
    {
        $this->loginAs(1);
        $this->post('/trajets/supprimer/1');
        $this->assertResponseCode(302);
        $this->assertTrue($this->fetchTable('Trips')->exists(['id' => 1]));
    }

    public function testDocumentationIncludesWriteRoutes(): void
    {
        $this->get('/doc');
        $this->assertResponseOk();
        $this->assertResponseContains('data-method="PATCH"');
        $this->assertResponseContains('X-CSRF-Token');
    }
}
