<?php

namespace Tests\Feature;

use App\Models\AnalystRequest;
use App\Models\Complaint;
use App\Models\Comunicado;
use App\Models\Convocatoria;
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

        Convocatoria::query()->create([
            'image_path' => 'convocatorias/convocatoria-analista.jpg',
            'bases_pdf_path' => 'convocatorias/bases-analista-creditos.pdf',
            'alt' => 'Convocatoria Analista Visible',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Comunicado Visible');
        $response->assertSee('Convocatoria Analista Visible');
        $response->assertDontSee('Comunicado Oculto');
        $response->assertDontSee('Administrar comunicados');
        $response->assertDontSee('Gestor de Comunicados');
        $response->assertSee('947 381 376');
        $response->assertSee('informes@coopancascocha.com');
        $response->assertSee('Superintendecia.png');
        $response->assertSee('libro-de-reclamaciones-37735.svg');
        $response->assertSee('wa.me/51947381376');
        $response->assertDontSee('hero__spotlights');

        $this->get('/convocatorias')
            ->assertStatus(200)
            ->assertSee('Descargar bases (PDF)');
    }

    public function test_libro_de_reclamaciones_validates_and_stores_complaint(): void
    {
        Storage::fake('public');
        $proof = UploadedFile::fake()->image('voucher.jpg', 400, 300);

        $response = $this->post('/libro-de-reclamaciones', [
            'full_name' => 'Carlos Mendoza Quispe',
            'document_type' => 'DNI',
            'document_number' => '45891234',
            'address' => 'Jr. Comercio 120, Coracora',
            'district' => 'Coracora, Parinacochas, Ayacucho',
            'phone' => '947381376',
            'email' => 'carlos@example.com',
            'branch' => 'Oficina Principal Coracora (Jr. Comercio 512)',
            'item_type' => 'Servicio',
            'claimed_amount' => '150.00',
            'item_description' => 'Atención en ventanilla de ahorros',
            'claim_type' => 'Queja',
            'detail' => 'Demora excesiva en la atención en caja durante la mañana.',
            'request_detail' => 'Solicito mejorar los tiempos de atención al socio.',
            'attachments' => [$proof],
            'consent' => '1',
        ]);

        $response->assertRedirect('/libro-de-reclamaciones');
        $complaint = Complaint::query()->where('document_number', '45891234')->firstOrFail();
        $this->assertSame('Queja', $complaint->claim_type);
        $this->assertCount(1, $complaint->attachments);
        Storage::disk('public')->assertExists($complaint->attachments[0]['path']);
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
            '/convocatorias',
            '/libro-de-reclamaciones',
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
