<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrincipalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_all_corporate_sections_and_projects(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pachabol SRL', false);
        $response->assertSee('Capacitaciones Profesionales', false);
        $response->assertSee('Laboratorio y Monitoreos', false);
        $response->assertSee('Consultoría Ambiental y Ocupacional', false);
        $response->assertSee('Recursos para Ingenieros', false);
        $response->assertSee('AHK BOLIVIA LTDA.', false);
        $response->assertSee('EMPRESA METALÚRGICA VINTO', false);
        $response->assertSee('+200', false);
        $response->assertSee('http://pachalab.pachabol.com/', false);
        $response->assertSee('unitsSwiper', false);
        $response->assertSee('projectsSwiper', false);
        $response->assertSee('.webp', false);

        preg_match_all('/images\/[a-zA-Z0-9_\/\.\-]+/', $response->getContent(), $matches);
        $paths = array_unique($matches[0]);
        $this->assertGreaterThanOrEqual(30, count($paths));
        foreach ($paths as $path) {
            $this->assertFileExists(public_path($path), "Missing asset: {$path}");
        }
    }

    public function test_quienes_somos_and_contactos_pages_render_correctly(): void
    {
        $this->get('/quienes-somos')
            ->assertStatus(200)
            ->assertSee('Nuestra Misión', false)
            ->assertSee('Nuestra Visión', false);

        $this->get('/contactos')
            ->assertStatus(200)
            ->assertSee('contacto@pachabol.com', false)
            ->assertSee('+591 62529911', false);
    }

    public function test_contact_form_validates_and_persists_submissions(): void
    {
        $invalid = $this->postJson('/api/contactos/enviar', [
            'nombre' => 'A',
            'email' => 'not-an-email',
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['nombre', 'email', 'telefono', 'unidad', 'mensaje']);

        $valid = $this->postJson('/api/contactos/enviar', [
            'nombre' => 'Ing. Laura Quispe',
            'empresa' => 'Industria Andina S.A.',
            'email' => 'laura@industriaandina.bo',
            'telefono' => '+591 71234567',
            'unidad' => 'Laboratorio y Monitoreos',
            'ciudad' => 'La Paz',
            'mensaje' => 'Requerimos monitoreo de ruido e iluminación ocupacional para nuestra planta industrial.',
        ]);

        $valid->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('contact_submissions', [
            'nombre' => 'Ing. Laura Quispe',
            'email' => 'laura@industriaandina.bo',
            'unidad' => 'Laboratorio y Monitoreos',
        ]);
    }
}
