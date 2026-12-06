<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function create(): View
    {
        return view('pages.libro-reclamaciones');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:4', 'max:120'],
            'document_type' => ['required', 'in:DNI,CE,RUC,Pasaporte'],
            'document_number' => ['required', 'string', 'min:8', 'max:20'],
            'address' => ['required', 'string', 'min:5', 'max:200'],
            'district' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^[\d\s\+\-]{7,20}$/'],
            'email' => ['required', 'email', 'max:120'],
            'is_minor' => ['nullable', 'boolean'],
            'guardian_name' => ['required_if:is_minor,1', 'nullable', 'string', 'max:120'],
            'branch' => ['required', 'string', 'max:120'],
            'incident_date' => ['nullable', 'date', 'before_or_equal:today'],
            'item_type' => ['required', 'in:Producto,Servicio'],
            'claimed_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'item_description' => ['required', 'string', 'min:3', 'max:200'],
            'claim_type' => ['required', 'in:Reclamo,Queja'],
            'detail' => ['required', 'string', 'min:10', 'max:2000'],
            'request_detail' => ['required', 'string', 'min:5', 'max:1000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,mov,webm,pdf',
                'max:15360',
            ],
            'consent' => ['accepted'],
        ], [
            'full_name.required' => 'Ingresa tus nombres y apellidos o razón social.',
            'document_number.required' => 'Ingresa tu número de documento.',
            'address.required' => 'Ingresa tu domicilio.',
            'phone.regex' => 'Ingresa un teléfono válido.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'guardian_name.required_if' => 'Si el reclamante es menor de edad, indica el nombre de su padre, madre o tutor.',
            'incident_date.before_or_equal' => 'La fecha del incidente no puede ser futura.',
            'item_description.required' => 'Describe el producto o servicio contratado.',
            'detail.min' => 'Detalla tu reclamo o queja (mínimo 10 caracteres).',
            'request_detail.required' => 'Indica tu pedido concreto.',
            'attachments.max' => 'Puedes adjuntar como máximo 3 archivos de prueba.',
            'attachments.*.mimes' => 'Formato de prueba no permitido. Usa fotos (JPG, PNG, WebP), videos (MP4, MOV, WebM) o PDF.',
            'attachments.*.max' => 'Cada archivo adjunto puede pesar hasta 15 MB.',
            'consent.accepted' => 'Debes confirmar la veracidad de los datos registrados.',
        ]);

        $storedAttachments = [];
        foreach ($request->file('attachments', []) as $file) {
            $storedAttachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('reclamos', 'public'),
            ];
        }

        $ticketCode = 'LR-' . date('Y') . '-' . strtoupper(Str::random(6));

        $complaint = Complaint::query()->create([
            'ticket_code' => $ticketCode,
            'full_name' => $validated['full_name'],
            'document_type' => $validated['document_type'],
            'document_number' => $validated['document_number'],
            'address' => $validated['address'],
            'district' => $validated['district'] ?? null,
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'is_minor' => $request->boolean('is_minor'),
            'guardian_name' => $request->boolean('is_minor') ? ($validated['guardian_name'] ?? null) : null,
            'branch' => $validated['branch'],
            'incident_date' => $validated['incident_date'] ?? null,
            'item_type' => $validated['item_type'],
            'claimed_amount' => $validated['claimed_amount'] ?? null,
            'item_description' => $validated['item_description'],
            'claim_type' => $validated['claim_type'],
            'detail' => $validated['detail'],
            'request_detail' => $validated['request_detail'],
            'attachments' => $storedAttachments ?: null,
            'status' => 'registrado',
        ]);

        return redirect()
            ->route('libro-reclamaciones')
            ->with('complaint_ticket', [
                'code' => $complaint->ticket_code,
                'date' => $complaint->created_at?->format('d/m/Y H:i'),
                'type' => $complaint->claim_type,
                'name' => $complaint->full_name,
                'attachments_count' => count($storedAttachments),
            ]);
    }
}
