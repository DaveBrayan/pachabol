<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Services\PrincipalCmsSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PrincipalController extends Controller
{
    public function __construct(
        private PrincipalCmsSyncService $cmsSync
    ) {
    }

    /**
     * Render the main Pachabol corporate landing page.
     */
    public function home(): View
    {
        return view('home', $this->sharedData());
    }

    /**
     * Render the Quienes Somos corporate profile page.
     */
    public function quienesSomos(): View
    {
        return view('quienes-somos', $this->sharedData());
    }

    /**
     * Render the dedicated Contactos page.
     */
    public function contactos(): View
    {
        return view('contactos', $this->sharedData());
    }

    /**
     * Render the Politica de Privacidad page synced from PachaDash CMS.
     */
    public function politicaPrivacidad(): View
    {
        return view('politica-privacidad', array_merge(
            $this->sharedData(),
            ['privacy' => $this->cmsSync->getPrivacyData()]
        ));
    }

    /**
     * Handle AJAX contact form submissions with server-side validation.
     */
    public function enviarContacto(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:120'],
            'empresa' => ['nullable', 'string', 'max:140'],
            'email' => ['required', 'email', 'max:140'],
            'telefono' => ['required', 'string', 'min:6', 'max:40'],
            'unidad' => ['required', 'string', 'in:Capacitaciones Profesionales,Laboratorio y Monitoreos,Consultoría Ambiental y Ocupacional,Recursos Pachabol,Consulta General'],
            'ciudad' => ['nullable', 'string', 'max:80'],
            'mensaje' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'nombre.required' => 'Por favor ingresa tu nombre completo.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'telefono.required' => 'El número de teléfono o WhatsApp es obligatorio.',
            'unidad.required' => 'Selecciona la unidad o servicio de interés.',
            'unidad.in' => 'La unidad seleccionada no es válida.',
            'mensaje.required' => 'Cuéntanos brevemente tu requerimiento técnico.',
            'mensaje.min' => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        $submission = ContactSubmission::create([
            'nombre' => $validated['nombre'],
            'empresa' => $validated['empresa'] ?? null,
            'email' => $validated['email'],
            'telefono' => $validated['telefono'],
            'unidad' => $validated['unidad'],
            'ciudad' => $validated['ciudad'] ?? null,
            'mensaje' => $validated['mensaje'],
            'ip_address' => $request->ip(),
        ]);

        Log::info('Nueva solicitud de contacto en Pachabol Principal', [
            'submission_id' => $submission->id,
            'unidad' => $submission->unidad,
            'email' => $submission->email,
        ]);

        return response()->json([
            'ok' => true,
            'id' => $submission->id,
            'message' => '¡Gracias! Recibimos tu solicitud correctamente. Nuestro equipo técnico de Pachabol SRL se pondrá en contacto a la brevedad.',
        ]);
    }

    /**
     * Centralize structured corporate data across Pachabol Principal views.
     *
     * @return array<string, mixed>
     */
    private function sharedData(): array
    {
        $cms = $this->cmsSync->getPageContents();

        return [
            'brand' => [
                'name' => $cms['priBrandName'] ?? 'Pachabol SRL',
                'short_name' => 'Pachabol',
                'tagline' => $cms['priBrandTagline'] ?? 'Transformamos conocimiento técnico en soluciones reales para un entorno más seguro y sostenible.',
                'description' => $cms['priBrandDescription'] ?? 'Brindamos soluciones técnicas reales en ingeniería ambiental, seguridad industrial, salud ocupacional, capacitación especializada y monitoreo técnico conforme a normas NB, NTS y RASIM.',
                'address' => $cms['priBrandAddress'] ?? 'Av. Raúl Salmón #26 Zona 12 de Octubre Edificio Victoria P. Baja Of. 7',
                'city' => $cms['priBrandCity'] ?? 'La Paz / El Alto, Bolivia',
                'email' => $cms['priBrandEmail'] ?? 'contacto@pachabol.com',
                'phone_display' => $cms['priBrandPhone'] ?? '+591 62529911',
                'whatsapp_url' => $cms['priBrandWhatsapp'] ?? 'https://api.whatsapp.com/send?phone=59162529911',
                'facebook_url' => $cms['priBrandFacebook'] ?? 'https://www.facebook.com/pachaconsultingbolivia',
                'schedule' => $cms['priBrandSchedule'] ?? 'Lunes a Viernes: 08:30 – 18:30',
            ],
            'hero' => [
                'eyebrow' => $cms['priHeroEyebrow'] ?? 'Ingeniería Ambiental · Seguridad Industrial · Bolivia',
                'title_prefix' => $cms['priHeroTitlePrefix'] ?? 'Transformamos conocimiento técnico en',
                'title_accent' => $cms['priHeroTitleAccent'] ?? 'soluciones reales',
                'subtitle' => $cms['priHeroSubtitle'] ?? 'Ingeniería ambiental, seguridad industrial, laboratorio metrológico y formación especializada para un entorno más seguro y sostenible en todo el país.',
            ],
            'stats' => [
                [
                    'value' => 200,
                    'prefix' => '+',
                    'label' => 'Proyectos técnicos desarrollados',
                    'detail' => 'Experiencia comprobada en industria, minería, manufactura y servicios en Bolivia.',
                ],
                [
                    'value' => 4,
                    'prefix' => '',
                    'label' => 'Unidades especializadas',
                    'detail' => 'Capacitaciones, Laboratorio PachaLab, Consultoría Integral y Recursos Técnicos.',
                ],
                [
                    'value' => 23,
                    'prefix' => '+',
                    'label' => 'Empresas e instituciones atendidas',
                    'detail' => 'Organizaciones públicas y privadas que confían en nuestro respaldo técnico.',
                ],
            ],
            'standards' => [
                ['code' => 'Normas NB', 'detail' => 'Normas Bolivianas de calidad, seguridad y medio ambiente'],
                ['code' => 'Normas NTS', 'detail' => 'Normas Técnicas de Seguridad (NTS-001 a NTS-009 / SySO)'],
                ['code' => 'RASIM', 'detail' => 'Reglamento Ambiental para el Sector Industrial Manufacturero'],
                ['code' => 'Ley 1333 & Ley 16998', 'detail' => 'Marco normativo ambiental y de higiene y seguridad ocupacional'],
            ],
            'units' => [
                [
                    'slug' => 'capacitaciones',
                    'number' => '01',
                    'icon' => 'graduation-cap',
                    'badge' => 'Formación Especializada',
                    'title' => 'Capacitaciones Profesionales',
                    'subtitle' => 'Desarrollo continuo y certificación técnica',
                    'description' => 'Cursos y talleres actualizados en seguridad industrial, salud ocupacional, gestión ambiental y normativa vigente, orientados a fortalecer competencias reales en campo y planta.',
                    'highlights' => [
                        'Cursos prácticos alineados a NTS y NB',
                        'Instructores con experiencia en campo',
                        'Modalidad presencial y virtual en vivo',
                    ],
                    'cta_label' => 'Explorar Capacitaciones',
                    'cta_url' => 'https://capacitaciones.pachabol.com',
                    'whatsapp_url' => 'https://wa.link/jdg8xr',
                    'external' => true,
                    'image' => 'images/unit-capacitaciones.webp',
                    'accent' => 'emerald',
                ],
                [
                    'slug' => 'laboratorio',
                    'number' => '02',
                    'icon' => 'flask-conical',
                    'badge' => 'Medición y Ensayos',
                    'title' => 'Laboratorio y Monitoreos',
                    'subtitle' => 'Mediciones precisas con rigor metrológico',
                    'description' => 'Monitoreos ambientales (ruido, aire, emisiones y agua) y estudios ocupacionales (iluminación, ruido laboral, estrés térmico, vibraciones y material particulado) con informes bajo normativa.',
                    'highlights' => [
                        'Equipos calibrados con trazabilidad',
                        'Estudios ambientales y ocupacionales',
                        'Informes técnicos listos para fiscalización',
                    ],
                    'cta_label' => 'Ir a PachaLab',
                    'cta_url' => 'http://pachalab.pachabol.com/',
                    'whatsapp_url' => 'https://wa.link/0cpjtm',
                    'external' => true,
                    'image' => 'images/unit-laboratorio.webp',
                    'accent' => 'sky',
                ],
                [
                    'slug' => 'consultoria',
                    'number' => '03',
                    'icon' => 'shield-check',
                    'badge' => 'Cumplimiento Normativo',
                    'title' => 'Consultoría Ambiental y Ocupacional',
                    'subtitle' => 'Gestión estratégica EIA, IRAPs y PGSST',
                    'description' => 'Elaboración y tramitación de Estudios de Impacto Ambiental (EIA), Instrumentos de Regulación de Alcance Particular (IRAPs: RAI, FNCA, Manifiesto Ambiental) y Programas PGSST.',
                    'highlights' => [
                        'Licenciamiento ambiental y seguimiento RASIM',
                        'Elaboración e implementación de PGSST',
                        'Auditorías técnicas y planes de adecuación',
                    ],
                    'cta_label' => 'Solicitar Consultoría',
                    'cta_url' => '#contacto',
                    'whatsapp_url' => 'https://wa.link/xl7253',
                    'external' => false,
                    'image' => 'images/unit-consultoria.webp',
                    'accent' => 'lime',
                ],
                [
                    'slug' => 'recursos',
                    'number' => '04',
                    'icon' => 'folder-kanban',
                    'badge' => 'Herramientas Digitales',
                    'title' => 'Recursos Pachabol',
                    'subtitle' => 'Plantillas, guías y utilidades técnicas',
                    'description' => 'Biblioteca especializada de plantillas editables, matrices de evaluación técnica, normativa compilada y herramientas prácticas para optimizar el trabajo de ingenieros y responsables HSE.',
                    'highlights' => [
                        'Matrices IPER, check-lists y formatos SySO',
                        'Guías técnicas listas para adaptar en obra',
                        'Actualización permanente por especialistas',
                    ],
                    'cta_label' => 'Visitar Recursos',
                    'cta_url' => 'https://recursosparaingenieros.pachabol.com',
                    'whatsapp_url' => 'https://api.whatsapp.com/send?phone=59162529911',
                    'external' => true,
                    'image' => 'images/unit-recursos.webp',
                    'accent' => 'teal',
                ],
            ],
            'about' => [
                'eyebrow' => $cms['priAboutEyebrow'] ?? '¿Quiénes somos?',
                'title' => $cms['priAboutTitle'] ?? 'Impulsamos la gestión segura y sostenible en Bolivia',
                'lead' => $cms['priAboutLead'] ?? 'En Pachabol SRL acompañamos a empresas e instituciones con soluciones integrales que combinan ingeniería, medición científica, formación continua y estricto cumplimiento normativo.',
                'description' => $cms['priAboutDescription'] ?? 'Más de 200 proyectos técnicos respaldan nuestra trayectoria en distintos departamentos de Bolivia, entregando informes objetivos, confiables y orientados a resultados medibles.',
                'mission_title' => 'Nuestra Misión',
                'mission' => $cms['priAboutMission'] ?? 'Promover la seguridad laboral, la sostenibilidad ambiental y el desarrollo profesional mediante capacitaciones especializadas, monitoreos técnicos y consultorías de alto impacto. Acompañamos a organizaciones y profesionales en el cumplimiento normativo y el fortalecimiento de su desempeño, mediante soluciones confiables, eficientes y orientadas al progreso continuo.',
                'vision_title' => 'Nuestra Visión',
                'vision' => $cms['priAboutVision'] ?? 'Consolidarnos como una empresa referente a nivel nacional en consultoría ambiental, seguridad industrial, monitoreo técnico y formación profesional, reconocida por su enfoque innovador, la calidad de su equipo humano, el respaldo de más de 200 proyectos ejecutados y el uso estratégico de herramientas digitales.',
                'values' => [
                    [
                        'icon' => 'award',
                        'title' => 'Rigor Técnico',
                        'text' => 'Cada estudio, ensayo e informe cumple estrictamente estándares metrológicos y marcos NB, NTS y RASIM.',
                    ],
                    [
                        'icon' => 'leaf',
                        'title' => 'Sostenibilidad Real',
                        'text' => 'Equilibramos el crecimiento productivo de nuestros clientes con el cuidado responsable del entorno.',
                    ],
                    [
                        'icon' => 'users',
                        'title' => 'Cercanía Operativa',
                        'text' => 'Atención directa y soluciones prácticas en planta, obra o gabinete en todo el territorio nacional.',
                    ],
                    [
                        'icon' => 'cpu',
                        'title' => 'Ecosistema Digital',
                        'text' => 'Integramos plataformas de aprendizaje, laboratorio y recursos técnicos para dar agilidad al cliente.',
                    ],
                ],
            ],
            'projects' => [
                [
                    'code' => '01',
                    'short_name' => 'AHK Bolivia',
                    'client' => 'AHK BOLIVIA LTDA.',
                    'service' => 'Monitoreo y estudios ocupacionales.',
                    'location' => 'Potosí, Bolivia',
                    'category' => 'Monitoreo Ocupacional',
                    'norm' => 'NTS / Ley 16998',
                    'unit_target' => 'Laboratorio y Monitoreos',
                    'image' => 'images/proj-ahk.webp',
                    'summary' => 'Evaluación de condiciones ambientales y factores ocupacionales en sitio con informes técnicos conformes a normativa NTS.',
                ],
                [
                    'code' => '02',
                    'short_name' => 'I.S.S.A. Sucre',
                    'client' => 'INVERSIONES SUCRE S.A "I.S.S.A."',
                    'service' => 'Elaboración de Programa de Gestión de Seguridad y Salud en el Trabajo (PGSST).',
                    'location' => 'Potosí, Bolivia',
                    'category' => 'Gestión SST / PGSST',
                    'norm' => 'NTS-009 / SySO',
                    'unit_target' => 'Consultoría Ambiental y Ocupacional',
                    'image' => 'images/proj-issa.webp',
                    'summary' => 'Diseño integral de matrices de riesgo, procedimientos preventivos y documentación normativa conforme a NTS-009.',
                ],
                [
                    'code' => '03',
                    'short_name' => 'PAPELBOL',
                    'client' => 'PAPELBOL – Parque Industrial de Santiváñez',
                    'service' => 'Monitoreo y estudios ocupacionales.',
                    'location' => 'Cochabamba, Bolivia',
                    'category' => 'Industria Manufacturera',
                    'norm' => 'NB / NTS / RASIM',
                    'unit_target' => 'Laboratorio y Monitoreos',
                    'image' => 'images/proj-papelbol.webp',
                    'summary' => 'Medición de agentes físicos y ambientales en planta industrial para control preventivo y cumplimiento regulatorio.',
                ],
                [
                    'code' => '04',
                    'short_name' => 'Metalúrgica Vinto',
                    'client' => 'EMPRESA METALÚRGICA VINTO',
                    'service' => 'Monitoreo y estudios ocupacionales.',
                    'location' => 'Oruro, Bolivia',
                    'category' => 'Sector Metalúrgico',
                    'norm' => 'NTS / Higiene Industrial',
                    'unit_target' => 'Laboratorio y Monitoreos',
                    'image' => 'images/proj-vinto.webp',
                    'summary' => 'Evaluaciones técnicas especializadas de exposición ocupacional y condiciones de trabajo en complejo metalúrgico.',
                ],
            ],
            'clients' => $this->buildClientLogos(),
        ];
    }

    /**
     * Build ordered list of downloaded client logos.
     *
     * @return array<int, array<string, string>>
     */
    private function buildClientLogos(): array
    {
        $numbers = array_merge(range(1, 14), range(16, 24));
        $logos = [];

        foreach ($numbers as $num) {
            $logos[] = [
                'name' => 'Cliente estratégico ' . $num . ' de Pachabol SRL',
                'image' => 'images/clientes/cliente-' . $num . '.webp',
            ];
        }

        return $logos;
    }
}
