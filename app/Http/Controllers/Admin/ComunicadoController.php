<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalystRequest;
use App\Models\Complaint;
use App\Models\Comunicado;
use App\Models\Convocatoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ComunicadoController extends Controller
{
    public function index(): View
    {
        $comunicados = Comunicado::query()->ordered()->get();
        $convocatorias = Convocatoria::query()->ordered()->get();
        $requests = AnalystRequest::query()->latest()->take(20)->get();
        $complaints = Complaint::query()->latest()->take(20)->get();

        return view('admin.comunicados', [
            'comunicados' => $comunicados,
            'convocatorias' => $convocatorias,
            'requests' => $requests,
            'complaints' => $complaints,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'images.required' => 'Selecciona al menos una imagen.',
            'images.*.image' => 'Cada archivo debe ser una imagen válida (JPG, PNG o WebP).',
            'images.*.max' => 'Cada imagen debe pesar máximo 5 MB.',
        ]);

        $minOrder = (int) (Comunicado::query()->min('sort_order') ?? 1);
        $uploadedCount = 0;

        foreach ($request->file('images', []) as $file) {
            $path = $file->store('comunicados', 'public');
            $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanName = Str::of($baseName)->replace(['-', '_'], ' ')->trim()->toString();

            $minOrder -= 1;
            Comunicado::query()->create([
                'image_path' => $path,
                'alt' => $cleanName !== '' ? "Comunicado COOPANCAS: {$cleanName}" : 'Comunicado COOPANCAS',
                'sort_order' => max(0, $minOrder),
                'is_active' => true,
            ]);
            $uploadedCount++;
        }

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', "Se subieron {$uploadedCount} comunicado(s) correctamente.");
    }

    public function update(Request $request, Comunicado $comunicado): RedirectResponse
    {
        $validated = $request->validate([
            'alt' => ['nullable', 'string', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->has('toggle_active')) {
            $comunicado->is_active = ! $comunicado->is_active;
        } else {
            $comunicado->alt = trim((string) ($validated['alt'] ?? '')) ?: 'Comunicado COOPANCAS';
        }

        $comunicado->save();

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', 'Comunicado actualizado.');
    }

    public function move(Request $request, Comunicado $comunicado): RedirectResponse
    {
        $direction = $request->input('direction');
        $ordered = Comunicado::query()->ordered()->get()->values();
        $currentIndex = $ordered->search(fn (Comunicado $item) => $item->id === $comunicado->id);

        if ($currentIndex !== false) {
            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
            if (isset($ordered[$targetIndex])) {
                $swap = $ordered[$targetIndex];
                $ordered[$currentIndex] = $swap;
                $ordered[$targetIndex] = $comunicado;

                foreach ($ordered as $idx => $item) {
                    $item->update(['sort_order' => $idx + 1]);
                }
            }
        }

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', 'Orden de comunicados actualizado.');
    }

    public function destroy(Comunicado $comunicado): RedirectResponse
    {
        if ($comunicado->image_path && Storage::disk('public')->exists($comunicado->image_path)) {
            Storage::disk('public')->delete($comunicado->image_path);
        }

        $comunicado->delete();

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', 'Comunicado eliminado.');
    }

    public function storeConvocatoria(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'bases_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $pdfPath = $request->hasFile('bases_pdf')
            ? $request->file('bases_pdf')->store('convocatorias', 'public')
            : null;

        $minOrder = (int) (Convocatoria::query()->min('sort_order') ?? 1);
        $uploadedCount = 0;

        foreach ($request->file('images', []) as $file) {
            $path = $file->store('convocatorias', 'public');
            $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanName = Str::of($baseName)->replace(['-', '_'], ' ')->trim()->toString();

            $minOrder -= 1;
            Convocatoria::query()->create([
                'image_path' => $path,
                'bases_pdf_path' => $pdfPath,
                'alt' => $cleanName !== '' ? "Convocatoria COOPANCAS: {$cleanName}" : 'Convocatoria COOPANCAS',
                'sort_order' => max(0, $minOrder),
                'is_active' => true,
            ]);
            $uploadedCount++;
        }

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', "Se subieron {$uploadedCount} convocatoria(s) correctamente.");
    }

    public function toggleConvocatoria(Convocatoria $convocatoria): RedirectResponse
    {
        $convocatoria->is_active = ! $convocatoria->is_active;
        $convocatoria->save();

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', 'Estado de convocatoria actualizado.');
    }

    public function destroyConvocatoria(Convocatoria $convocatoria): RedirectResponse
    {
        if ($convocatoria->image_path && Storage::disk('public')->exists($convocatoria->image_path)) {
            Storage::disk('public')->delete($convocatoria->image_path);
        }
        if ($convocatoria->bases_pdf_path && Storage::disk('public')->exists($convocatoria->bases_pdf_path)) {
            Storage::disk('public')->delete($convocatoria->bases_pdf_path);
        }

        $convocatoria->delete();

        return redirect()
            ->route('admin.comunicados.index')
            ->with('status', 'Convocatoria eliminada.');
    }
}
