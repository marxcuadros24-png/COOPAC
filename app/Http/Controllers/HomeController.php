<?php

namespace App\Http\Controllers;

use App\Models\AnalystRequest;
use App\Models\Comunicado;
use App\Models\Convocatoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    public function index(): View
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

        try {
            $convocatorias = Convocatoria::query()
                ->active()
                ->ordered()
                ->get()
                ->map(fn (Convocatoria $item) => [
                    'src' => $item->image_url,
                    'alt' => $item->alt,
                    'type' => 'Convocatoria',
                    'route' => route('convocatorias'),
                    'cta' => 'Ver convocatorias',
                ])
                ->all();
        } catch (Throwable) {
            $convocatorias = [
                [
                    'src' => asset('assets/convocatorias/convocatoria-analista.jpg'),
                    'alt' => 'Convocatoria Laboral COOPANCAS: Analista de Créditos en Coracora',
                    'type' => 'Convocatoria',
                    'route' => route('convocatorias'),
                    'cta' => 'Ver convocatorias',
                ],
                [
                    'src' => asset('assets/convocatorias/convocatoria-caja.jpg'),
                    'alt' => 'Convocatoria COOPANCAS 2026: Asistente de Operaciones y Caja',
                    'type' => 'Convocatoria',
                    'route' => route('convocatorias'),
                    'cta' => 'Ver convocatorias',
                ],
            ];
        }

        $carouselSlides = array_merge(
            array_map(fn ($c) => [
                'src' => $c['src'],
                'alt' => $c['alt'],
                'type' => 'Comunicado y Noticia',
                'route' => route('noticias'),
                'cta' => 'Ver comunicados',
            ], $comunicados),
            $convocatorias
        );

        return view('home', [
            'comunicados' => $comunicados,
            'carouselSlides' => $carouselSlides,
        ]);
    }

    public function storeAnalystRequest(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:4', 'max:100'],
            'dni' => ['required', 'regex:/^\d{8}$/'],
            'phone' => ['required', 'regex:/^[\d\s\+\-]{7,15}$/'],
            'product' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:400'],
            'consent' => ['accepted'],
        ], [
            'full_name.required' => 'Ingresa tu nombre completo.',
            'dni.regex' => 'El DNI debe tener exactamente 8 dígitos.',
            'phone.regex' => 'Ingresa un número telefónico válido.',
            'product.required' => 'Elige el producto de tu interés.',
            'consent.accepted' => 'Debes autorizar el contacto de un analista.',
        ]);

        AnalystRequest::query()->create([
            'full_name' => $validated['full_name'],
            'dni' => $validated['dni'],
            'phone' => $validated['phone'],
            'product' => $validated['product'],
            'notes' => $validated['notes'] ?? null,
            'consent' => true,
            'status' => 'pendiente',
        ]);

        $message = sprintf(
            'Gracias, %s. Tu solicitud sobre "%s" quedó registrada. Un analista se comunicará al %s dentro de nuestro horario (L-V 08:30–18:30 · Sáb 09:00–13:00).',
            $validated['full_name'],
            $validated['product'],
            $validated['phone']
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ], 201);
        }

        return redirect()->to(route('home') . '#solicitar')->with('analyst_success', $message);
    }
}
