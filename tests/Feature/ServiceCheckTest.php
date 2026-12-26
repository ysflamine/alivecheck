<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServiceCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_totals_for_up_down_and_unchecked_services(): void
    {
        Service::factory()->create(['last_status' => 'up']);
        Service::factory()->create(['last_status' => 'down']);
        Service::factory()->create(['last_status' => null]);

        $response = $this
            ->withSession(['is_admin' => true])
            ->get(route('services.index'));

        $response->assertOk();
        $response->assertSeeTextInOrder([
            'Servicios registrados',
            '3',
            'Operativos',
            '1',
            'Con incidencias',
            '1',
            'Sin comprobar',
            '1',
        ]);
    }

    public function test_admin_can_check_service_and_save_success_status(): void
    {
        $service = Service::factory()->create([
            'target' => 'https://example.com/health',
        ]);

        Http::fake(function (ClientRequest $request) {
            return Http::response('OK', 200);
        });

        $response = $this
            ->withSession(['is_admin' => true])
            ->patch(route('services.check', $service));

        $response->assertRedirect(route('services.index'));
        $response->assertSessionHas('tipo_alerta', 'success');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'last_status' => 'up',
        ]);

        $this->assertNotNull($service->fresh()->last_response_time);

        Http::assertSent(function (ClientRequest $request): bool {
            return $request->url() === 'https://example.com/health';
        });
    }

    public function test_failed_http_response_marks_service_down(): void
    {
        $service = Service::factory()->create([
            'target' => 'https://example.com/health',
        ]);

        Http::fake(function (ClientRequest $request) {
            return Http::response('Unavailable', 503);
        });

        $response = $this
            ->withSession(['is_admin' => true])
            ->patch(route('services.check', $service));

        $response->assertSessionHas('tipo_alerta', 'danger');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'last_status' => 'down',
        ]);
    }

    public function test_guest_cannot_check_a_service(): void
    {
        $service = Service::factory()->create();

        Http::fake();

        $response = $this->patch(route('services.check', $service));

        $response->assertRedirect(route('login'));
        Http::assertNothingSent();
    }

    public function test_connection_failure_marks_service_down_without_latency(): void
    {
        $service = Service::factory()->create([
            'target' => 'https://example.com/health',
        ]);

        Http::fake(function (ClientRequest $request) {
            throw new ConnectionException('Connection refused.');
        });

        $response = $this
            ->withSession(['is_admin' => true])
            ->patch(route('services.check', $service));

        $response->assertSessionHas('tipo_alerta', 'danger');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'last_status' => 'down',
            'last_response_time' => null,
        ]);
    }
}
