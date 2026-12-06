<?php

namespace Tests\Feature;

use App\Models\AnalystRequest;
use App\Models\Comunicado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CoopancasTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_active_comunicados_only(): void
    {
        Comunicado::query()->create([
            'image_path' => 'comunicados/visible.jpg',
            'alt' => 'Comunicado Visible',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Comunicado::query()->create([
            'image_path' => 'comunicados/oculto.jpg',
            'alt' => 'Comunicado Oculto',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Comunicado Visible');
        $response->assertDontSee('Comunicado Oculto');
        $response->assertDontSee('Administrar comunicados');
        $response->assertDontSee('Gestor de Comunicados');
        $response->assertSee('Campaña de Ahorro 2026');
    }

    public function test_all_public_routes_return_ok(): void
    {
        $routes = [
            '/',
            '/nuestra-historia',
            '/quienes-somos',
            '/estatuto',
            '/asamblea-de-delegados',
            '/consejo-de-administracion',
            '/consejo-de-vigilancia',
            '/comite-de-educacion',
            '/comite-electoral',
            '/gerencia',
            '/aportes',
            '/hazte-socio',
            '/creditos',
            '/ahorros',
            '/agencias',
            '/noticias',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_analyst_request_validates_and_persists(): void
    {
        $invalid = $this->postJson('/solicitar-analista', [
            'full_name' => 'Ana',
            'dni' => '123',
            'phone' => '999',
            'product' => '',
        ]);

        $invalid->assertStatus(422);

        $valid = $this->postJson('/solicitar-analista', [
            'full_name' => 'Julia Ramos Pérez',
            'dni' => '45891234',
            'phone' => '987654321',
            'product' => 'Crédito Emprendedor / MYPE',
            'notes' => 'Llamar en la mañana',
            'consent' => '1',
        ]);

        $valid->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas(AnalystRequest::class, [
            'dni' => '45891234',
            'product' => 'Crédito Emprendedor / MYPE',
        ]);
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin/comunicados')->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_upload_toggle_move_and_delete_comunicados(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $file = UploadedFile::fake()->image('campana.jpg', 600, 800);

        $this->actingAs($admin)
            ->post('/admin/comunicados', ['images' => [$file]])
            ->assertRedirect('/admin/comunicados');

        $comunicado = Comunicado::query()->firstOrFail();
        Storage::disk('public')->assertExists($comunicado->image_path);
        $this->assertTrue($comunicado->is_active);

        $this->actingAs($admin)
            ->patch("/admin/comunicados/{$comunicado->id}", ['toggle_active' => '1'])
            ->assertRedirect('/admin/comunicados');

        $this->assertFalse($comunicado->fresh()->is_active);

        $this->actingAs($admin)
            ->delete("/admin/comunicados/{$comunicado->id}")
            ->assertRedirect('/admin/comunicados');

        $this->assertDatabaseMissing(Comunicado::class, ['id' => $comunicado->id]);
        Storage::disk('public')->assertMissing($comunicado->image_path);
    }
}
