<?php

namespace App\Http\Controllers;

use App\Models\Comunicado;
use App\Models\Convocatoria;
use Illuminate\View\View;
use Throwable;

class PageController extends Controller
{
    private const INSTITUTIONAL_PAGES = [
        'historia' => [
            'eyebrow' => 'Conócenos',
            'title' => 'Nuestra Historia',
            'lead' => 'Desde abril de 2017 acompañamos el crecimiento económico y familiar de Coracora y la provincia de Parinacochas, Ayacucho.',
            'points' => [
                'Constituida formalmente en abril de 2017 por iniciativa de socios comprometidos con la inclusión financiera en el sur de Ayacucho.',
                'Inscrita en el Registro Nacional de Cooperativas de Ahorro y Crédito de la SBS (N.° 000150-2019-REG.COOPAC-SBS, Nivel Operativo 2A) bajo la Ley N.° 30822.',
                'Con sede principal en Jr. Comercio 512, Coracora, impulsamos el ahorro responsable y el crédito cercano para emprendedores, familias y estudiantes.',
            ],
            'note' => 'Para acceder a los productos de ahorro y crédito es necesario contar con la condición de socio activo mediante la cuenta de aportes.',
        ],
        'quienes' => [
            'eyebrow' => 'Conócenos',
            'title' => '¿Quiénes somos?',
            'lead' => 'Una cooperativa es una asociación autónoma de personas que se han unido voluntariamente para hacer frente a sus necesidades y aspiraciones económicas, sociales y culturales comunes por medio de una empresa de propiedad conjunta y democráticamente controlada.',
            'points' => [
                'Propósito: brindar soluciones de ahorro, crédito y educación financiera accesibles, transparentes y adaptadas a la realidad de Coracora y Ayacucho.',
                'Valores cooperativos: ayuda mutua, responsabilidad, democracia, igualdad, equidad y solidaridad.',
                'Compromiso local: cada aporte y depósito fortalece proyectos productivos, educativos y comerciales dentro de nuestra propia comunidad.',
            ],
            'note' => 'RUC 20602061672 · Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS).',
        ],
        'estatuto' => [
            'eyebrow' => 'Marco Institucional',
            'title' => 'Estatuto',
            'lead' => 'Nuestro Estatuto Social regula la vida institucional de COOPANCAS, garantizando transparencia, gobernanza democrática y protección de los derechos de cada socio.',
            'points' => [
                'Define los requisitos de ingreso, derechos y deberes de los socios hábiles, así como el régimen de aportaciones sociales.',
                'Establece la estructura y atribuciones de los Órganos de Gobierno: Asamblea de Delegados, Consejos y Comités.',
                'Alineado a la Ley General de Cooperativas y a las disposiciones de regulación y supervisión COOPAC (Ley N.° 30822).',
            ],
            'note' => 'Los socios pueden solicitar copia impresa o consulta del Estatuto Social vigente directamente en nuestra oficina de Jr. Comercio 512, Coracora.',
        ],
        'asamblea' => [
            'eyebrow' => 'Órganos de Gobierno',
            'title' => 'Asamblea de Delegados',
            'lead' => 'Es la autoridad suprema de la Cooperativa de Ahorro y Crédito Ancascocha y representa la voluntad democrática de todos los socios.',
            'points' => [
                'Aprueba la memoria anual, los estados financieros, el plan operativo y la distribución de remanentes.',
                'Elige y renueva periódicamente a los integrantes de los Consejos y Comités institucionales.',
                'Modifica el Estatuto Social y adopta las decisiones estratégicas de mayor alcance para la cooperativa.',
            ],
            'note' => 'Cada socio hábil participa democráticamente bajo el principio cooperativo de un socio, un voto.',
        ],
        'administracion' => [
            'eyebrow' => 'Órganos de Gobierno',
            'title' => 'Consejo de Administración',
            'lead' => 'Órgano directivo responsable de conducir las políticas institucionales, el plan estratégico y la marcha administrativa de la cooperativa.',
            'points' => [
                'Ejecuta y hace cumplir los acuerdos de la Asamblea de Delegados y las normas del Estatuto.',
                'Aprueba políticas de créditos, ahorros, tasas, gestión de riesgos y presupuesto anual.',
                'Designa a la Gerencia General y supervisa el cumplimiento de las metas institucionales.',
            ],
            'note' => 'Ejerce la representación directiva con enfoque en solvencia, prudencia financiera y servicio al socio.',
        ],
        'vigilancia' => [
            'eyebrow' => 'Órganos de Gobierno',
            'title' => 'Consejo de Vigilancia',
            'lead' => 'Órgano fiscalizador encargado de velar por el estricto cumplimiento de la ley, el estatuto, los reglamentos internos y los acuerdos de la Asamblea.',
            'points' => [
                'Supervisa la gestión económica, contable y administrativa con independencia funcional.',
                'Verifica la veracidad de los estados financieros y el correcto resguardo del patrimonio social.',
                'Atiende observaciones y presenta informes anuales de control ante la Asamblea de Delegados.',
            ],
            'note' => 'Garantiza transparencia y confianza en cada operación realizada por la cooperativa.',
        ],
        'educacion' => [
            'eyebrow' => 'Órganos de Gobierno',
            'title' => 'Comité de Educación',
            'lead' => 'Promueve la formación cooperativa, la cultura del ahorro y la educación financiera para socios, delegados y familias de la comunidad.',
            'points' => [
                'Organiza charlas, talleres y jornadas de educación financiera para emprendedores y jóvenes.',
                'Difunde los principios y valores del cooperativismo entre socios nuevos y activos.',
                'Impulsa la participación informada de los asociados en la vida democrática de COOPANCAS.',
            ],
            'note' => 'La educación cooperativa es un pilar esencial para el desarrollo sostenible de nuestros socios.',
        ],
        'electoral' => [
            'eyebrow' => 'Órganos de Gobierno',
            'title' => 'Comité Electoral',
            'lead' => 'Órgano autónomo encargado de organizar, conducir y garantizar la transparencia de los procesos electorales internos.',
            'points' => [
                'Elabora el padrón electoral de socios hábiles y aprueba el cronograma de elecciones.',
                'Conduce los comicios para la elección de delegados y miembros de los consejos y comités.',
                'Proclama a los representantes electos y resuelve impugnaciones conforme al reglamento electoral.',
            ],
            'note' => 'Asegura procesos democráticos limpios, verificables e imparciales.',
        ],
        'gerencia' => [
            'eyebrow' => 'Dirección Ejecutiva',
            'title' => 'Gerencia',
            'lead' => 'Responsable de la conducción operativa diaria, la atención a los socios y la ejecución de los acuerdos del Consejo de Administración.',
            'points' => [
                'Lidera los equipos de negocios, créditos, operaciones, ahorros y atención al socio en Coracora.',
                'Vela por la calidad del servicio, la agilidad en la evaluación crediticia y el cumplimiento normativo SBS.',
                'Coordina reportes financieros periódicos y el desarrollo continuo de productos para los asociados.',
            ],
            'note' => 'Atención presencial en Jr. Comercio 512, Coracora · Teléfono fijo: +51 66 616 270.',
        ],
    ];

    private const INSTITUTIONAL_NAV = [
        ['route' => 'historia', 'label' => 'Nuestra Historia'],
        ['route' => 'quienes', 'label' => '¿Quiénes somos?'],
        ['route' => 'estatuto', 'label' => 'Estatuto'],
        ['route' => 'asamblea', 'label' => 'Asamblea de Delegados'],
        ['route' => 'administracion', 'label' => 'Consejo de Administración'],
        ['route' => 'vigilancia', 'label' => 'Consejo de Vigilancia'],
        ['route' => 'educacion', 'label' => 'Comité de Educación'],
        ['route' => 'electoral', 'label' => 'Comité Electoral'],
        ['route' => 'gerencia', 'label' => 'Gerencia'],
    ];

    public function institutional(string $slug): View
    {
        abort_unless(isset(self::INSTITUTIONAL_PAGES[$slug]), 404);

        return view('pages.institutional', [
            'page' => self::INSTITUTIONAL_PAGES[$slug],
            'navLinks' => self::INSTITUTIONAL_NAV,
        ]);
    }

    public function aportes(): View
    {
        return view('pages.aportes');
    }

    public function hazteSocio(): View
    {
        return view('pages.hazte-socio');
    }

    public function creditos(): View
    {
        return view('pages.creditos');
    }

    public function ahorros(): View
    {
        return view('pages.ahorros');
    }

    public function agencias(): View
    {
        return view('pages.agencias');
    }

    public function noticias(): View
    {
        try {
            $comunicados = Comunicado::query()
                ->active()
                ->ordered()
                ->get()
                ->map(fn (Comunicado $item) => [
                    'src' => $item->image_url,
                    'alt' => $item->alt,
                ])
                ->all();
        } catch (Throwable) {
            $comunicados = [
                [
                    'src' => asset('assets/comunicados/comunicado-inicio-clases.jpg'),
                    'alt' => 'Campaña Escolar COOPANCAS: Préstamos Inicio de Clases',
                ],
                [
                    'src' => asset('assets/comunicados/comunicado-ahorro.jpg'),
                    'alt' => 'Comunicado COOPANCAS: Campaña de Ahorro 2026 en Coracora',
                ],
                [
                    'src' => asset('assets/comunicados/comunicado-estudios.jpg'),
                    'alt' => 'Comunicado COOPANCAS: Créditos para Estudios — Horario de atención',
                ],
            ];
        }

        return view('pages.noticias', [
            'comunicados' => $comunicados,
        ]);
    }

    public function convocatorias(): View
    {
        try {
            $convocatorias = Convocatoria::query()
                ->active()
                ->ordered()
                ->get()
                ->map(fn (Convocatoria $item) => [
                    'src' => $item->image_url,
                    'alt' => $item->alt,
                    'pdf' => $item->bases_pdf_url,
                ])
                ->all();
        } catch (Throwable) {
            $convocatorias = [
                [
                    'src' => asset('assets/convocatorias/convocatoria-analista.jpg'),
                    'alt' => 'Convocatoria Laboral COOPANCAS: Analista de Créditos en Coracora',
                    'pdf' => asset('assets/convocatorias/bases-analista-creditos.pdf'),
                ],
                [
                    'src' => asset('assets/convocatorias/convocatoria-caja.jpg'),
                    'alt' => 'Convocatoria COOPANCAS 2026: Asistente de Operaciones y Caja',
                    'pdf' => asset('assets/convocatorias/bases-asistente-caja.pdf'),
                ],
            ];
        }

        return view('pages.convocatorias', [
            'convocatorias' => $convocatorias,
        ]);
    }
}
