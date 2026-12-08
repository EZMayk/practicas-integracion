<?php

namespace Tests\Feature;

use App\Events\SolicitudCreada;
use App\Models\Solicitud;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SolicitudEventoTest extends TestCase
{
    use RefreshDatabase;

    public function test_dos_solicitudes_producen_dos_reacciones_cada_una(): void
    {
        foreach (['Acceso al sistema', 'Cambio de contraseña'] as $asunto) {
            $this->postJson('/api/solicitudes', ['asunto' => $asunto])
                ->assertCreated()
                ->assertJsonPath('data.asunto', $asunto)
                ->assertJsonCount(1, 'data.auditorias')
                ->assertJsonCount(1, 'data.notificaciones');
        }

        $this->assertDatabaseCount('solicitudes', 2);
        $this->assertDatabaseCount('auditorias', 2);
        $this->assertDatabaseCount('notificaciones_simuladas', 2);

        foreach (Solicitud::all() as $solicitud) {
            $this->assertDatabaseHas('auditorias', [
                'solicitud_id' => $solicitud->id,
                'correlation_id' => $solicitud->correlation_id,
            ]);
            $this->assertDatabaseHas('notificaciones_simuladas', [
                'solicitud_id' => $solicitud->id,
                'correlation_id' => $solicitud->correlation_id,
            ]);
        }
    }

    public function test_evento_solo_se_emite_despues_de_persistir(): void
    {
        Event::listen(SolicitudCreada::class, function (SolicitudCreada $evento): void {
            $this->assertDatabaseHas('solicitudes', [
                'id' => $evento->solicitudId,
                'correlation_id' => $evento->correlationId,
            ]);
        });

        $this->postJson('/api/solicitudes', ['asunto' => 'Solicitud válida'])
            ->assertCreated();
    }

    public function test_validacion_impide_guardado_y_emision(): void
    {
        Event::fake([SolicitudCreada::class]);

        $this->postJson('/api/solicitudes', ['asunto' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('asunto');

        $this->assertDatabaseCount('solicitudes', 0);
        Event::assertNotDispatched(SolicitudCreada::class);
    }
}
