<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PrincipalCmsSyncService
{
    protected ?array $contentsCache = null;

    public function canQueryPachadashMysql(): bool
    {
        if (app()->runningUnitTests()) {
            return false;
        }

        return trim((string) config('database.connections.pachadash_mysql.database', '')) !== '';
    }

    /**
     * Valores por defecto para Principal y Política de Privacidad.
     *
     * @return array<string, string>
     */
    public function defaults(): array
    {
        return [
            'priBrandName' => 'Pachabol SRL',
            'priBrandTagline' => 'Transformamos conocimiento técnico en soluciones reales para un entorno más seguro y sostenible.',
            'priBrandDescription' => 'Brindamos soluciones técnicas reales en ingeniería ambiental, seguridad industrial, salud ocupacional, capacitación especializada y monitoreo técnico conforme a normas NB, NTS y RASIM.',
            'priHeroEyebrow' => 'Ingeniería Ambiental · Seguridad Industrial · Bolivia',
            'priHeroTitlePrefix' => 'Transformamos conocimiento técnico en',
            'priHeroTitleAccent' => 'soluciones reales',
            'priHeroSubtitle' => 'Ingeniería ambiental, seguridad industrial, laboratorio metrológico y formación especializada para un entorno más seguro y sostenible en todo el país.',
            'priBrandAddress' => 'Av. Raúl Salmón #26 Zona 12 de Octubre Edificio Victoria P. Baja Of. 7',
            'priBrandCity' => 'La Paz / El Alto, Bolivia',
            'priBrandEmail' => 'contacto@pachabol.com',
            'priBrandPhone' => '+591 62529911',
            'priBrandWhatsapp' => 'https://api.whatsapp.com/send?phone=59162529911',
            'priBrandFacebook' => 'https://www.facebook.com/pachaconsultingbolivia',
            'priBrandSchedule' => 'Lunes a Viernes: 08:30 – 18:30',
            'priAboutEyebrow' => '¿Quiénes somos?',
            'priAboutTitle' => 'Impulsamos la gestión segura y sostenible en Bolivia',
            'priAboutLead' => 'En Pachabol SRL acompañamos a empresas e instituciones con soluciones integrales que combinan ingeniería, medición científica, formación continua y estricto cumplimiento normativo.',
            'priAboutDescription' => 'Más de 200 proyectos técnicos respaldan nuestra trayectoria en distintos departamentos de Bolivia, entregando informes objetivos, confiables y orientados a resultados medibles.',
            'priAboutMission' => 'Promover la seguridad laboral, la sostenibilidad ambiental y el desarrollo profesional mediante capacitaciones especializadas, monitoreos técnicos y consultorías de alto impacto. Acompañamos a organizaciones y profesionales en el cumplimiento normativo y el fortalecimiento de su desempeño, mediante soluciones confiables, eficientes y orientadas al progreso continuo.',
            'priAboutVision' => 'Consolidarnos como una empresa referente a nivel nacional en consultoría ambiental, seguridad industrial, monitoreo técnico y formación profesional, reconocida por su enfoque innovador, la calidad de su equipo humano, el respaldo de más de 200 proyectos ejecutados y el uso estratégico de herramientas digitales.',

            // Política de Privacidad
            'priPrivacyBadge' => 'Privacidad & Protección de Datos',
            'priPrivacyTitle' => 'POLÍTICA DE PRIVACIDAD - PACHABOL S.R.L.',
            'priPrivacyUpdatedAt' => 'Última actualización: 30 de diciembre de 2026',
            'priPrivacyIntro' => 'En PACHABOL S.R.L. respetamos y protegemos la privacidad de las personas que participan en nuestras campañas, encuestas y actividades de difusión. La presente Política de Privacidad explica qué datos recopilamos, para qué los utilizamos y cuáles son tus derechos.',

            'priPrivacySec1Title' => '1. Responsable del tratamiento de datos',
            'priPrivacySec1Body' => "El responsable del tratamiento de tus datos personales es PACHABOL S.R.L., con domicilio en Zona 12 de Octubre, Av. Raúl Salmon N°26, entre calles 1 y 2, Galería Victoria N°26, Oficina 6, planta baja, El Alto, Bolivia.\nCorreo de contacto: contacto@pachabol.com\nTeléfono / WhatsApp: 62529911",

            'priPrivacySec2Title' => '2. Datos que recopilamos',
            'priPrivacySec2Body' => "A través de este formulario de encuesta / campaña publicitaria, podemos recopilar los siguientes datos que tú nos proporcionas de forma voluntaria:\n- Nombre y apellido\n- Número de teléfono / WhatsApp\n- Correo electrónico\n- Ciudad de residencia\n- Respuestas a las preguntas de la encuesta\n- Interés en nuestros cursos y servicios\n\nNo solicitamos datos sensibles como contraseñas, datos bancarios, números de tarjeta ni documentos de identidad a través de este formulario.",

            'priPrivacySec3Title' => '3. Finalidad del uso de tus datos',
            'priPrivacySec3Body' => "Tus datos serán utilizados únicamente para:\n- Registrar tu participación en la encuesta / campaña\n- Contactarte para brindarte información sobre el curso relacionado con esta campaña\n- Enviarte información comercial, promociones y novedades de PACHABOL S.R.L., solo si nos das tu consentimiento\n- Elaborar estadísticas internas y mejorar nuestros servicios",

            'priPrivacySec4Title' => '4. Consentimiento',
            'priPrivacySec4Body' => "Al completar y enviar este formulario, aceptas de forma libre, expresa e informada el tratamiento de tus datos personales conforme a esta Política de Privacidad y autorizas a PACHABOL S.R.L. a contactarte por teléfono, WhatsApp y/o correo electrónico con fines informativos y comerciales relacionados con nuestros cursos.\n\nPuedes retirar tu consentimiento en cualquier momento.",

            'priPrivacySec5Title' => '5. No cesión a terceros',
            'priPrivacySec5Body' => 'PACHABOL S.R.L. no vende, alquila ni comparte tus datos personales con terceros ajenos a la empresa, salvo obligación legal o requerimiento de autoridad competente.',

            'priPrivacySec6Title' => '6. Conservación y seguridad',
            'priPrivacySec6Body' => 'Tus datos se conservarán mientras sean necesarios para cumplir la finalidad para la que fueron recopilados o hasta que solicites su eliminación. Aplicamos medidas razonables de seguridad para proteger tu información contra acceso no autorizado, pérdida o uso indebido.',

            'priPrivacySec7Title' => '7. Tus derechos',
            'priPrivacySec7Body' => "Tienes derecho a:\n- Acceder a tus datos personales\n- Solicitar su corrección o actualización\n- Solicitar su eliminación de nuestra base de datos\n- Oponerte a recibir publicidad\n\nPara ejercer estos derechos, escríbenos a contacto@pachabol.com o al WhatsApp 62529911, indicando tu nombre completo y tu solicitud.",

            'priPrivacySec8Title' => '8. Cambios a esta política',
            'priPrivacySec8Body' => 'PACHABOL S.R.L. podrá actualizar esta Política de Privacidad en cualquier momento. La versión vigente será la publicada en este enlace.',

            'priPrivacySec9Title' => '9. Contacto',
            'priPrivacySec9Body' => "Si tienes dudas sobre esta Política de Privacidad, contáctanos en:\nPACHABOL S.R.L.\nZona 12 de Octubre, Av. Raúl Salmon N°26, entre calles 1 y 2, Galería Victoria N°26, Oficina 6, planta baja, El Alto, Bolivia\ncontacto@pachabol.com\n62529911",
        ];
    }

    /**
     * Lee los contenidos desde PachaDash MySQL (o API pública como respaldo).
     *
     * @return array<string, string>
     */
    public function getPageContents(): array
    {
        if ($this->contentsCache !== null) {
            return $this->contentsCache;
        }

        $merged = $this->defaults();

        if ($this->canQueryPachadashMysql()) {
            try {
                $rows = DB::connection('pachadash_mysql')
                    ->table('principal_contents')
                    ->pluck('value', 'key')
                    ->toArray();

                foreach ($rows as $k => $v) {
                    if ($v !== null && $v !== '') {
                        $merged[$k] = (string) $v;
                    }
                }

                return $this->contentsCache = $merged;
            } catch (\Throwable) {
                // Fallback a API pública o defaults
            }
        }

        if (!app()->runningUnitTests()) {
            $apiUrl = trim((string) env('PACHADASH_API_URL', ''));
            if ($apiUrl !== '') {
                try {
                    $remote = Cache::remember('principal_cms_remote_v1', 60, function () use ($apiUrl) {
                        $res = Http::timeout(2)->acceptJson()->get($apiUrl);
                        if ($res->successful() && is_array($res->json('contents'))) {
                            return $res->json('contents');
                        }
                        return [];
                    });

                    foreach ($remote as $k => $v) {
                        if ($v !== null && $v !== '') {
                            $merged[$k] = (string) $v;
                        }
                    }
                } catch (\Throwable) {
                    // Fallback silencioso a defaults
                }
            }
        }

        return $this->contentsCache = $merged;
    }

    /**
     * Estructura lista para renderizar la página de Política de Privacidad.
     *
     * @return array<string, mixed>
     */
    public function getPrivacyData(): array
    {
        $c = $this->getPageContents();
        $sections = [];

        for ($i = 1; $i <= 9; $i++) {
            $title = trim((string) ($c["priPrivacySec{$i}Title"] ?? ''));
            $body = (string) ($c["priPrivacySec{$i}Body"] ?? '');
            if ($title === '' && trim($body) === '') {
                continue;
            }

            $sections[] = [
                'number' => $i,
                'title' => $title,
                'blocks' => $this->parseFormattedBody($body),
            ];
        }

        return [
            'badge' => $c['priPrivacyBadge'],
            'title' => $c['priPrivacyTitle'],
            'updated_at' => $c['priPrivacyUpdatedAt'],
            'intro' => $c['priPrivacyIntro'],
            'sections' => $sections,
        ];
    }

    /**
     * Convierte texto plano con saltos de línea y prefijos "- " en bloques de párrafos y listas.
     *
     * @return array<int, array{type: string, text?: string, items?: array<int, string>}>
     */
    protected function parseFormattedBody(string $body): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($body)) ?: [];
        $blocks = [];
        $listItems = [];

        $flushList = static function () use (&$blocks, &$listItems): void {
            if (!empty($listItems)) {
                $blocks[] = ['type' => 'list', 'items' => $listItems];
                $listItems = [];
            }
        };

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);
            if ($line === '') {
                $flushList();
                continue;
            }

            if (str_starts_with($line, '- ') || str_starts_with($line, '• ')) {
                $listItems[] = trim(mb_substr($line, 2));
                continue;
            }

            $flushList();
            $blocks[] = ['type' => 'paragraph', 'text' => $line];
        }

        $flushList();

        return $blocks;
    }
}
