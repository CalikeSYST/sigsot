<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Listar las solicitudes del usuario autenticado

    public function index(Request $request)
    {
        $user = $request->user();

        $tickets = $user->tickets()
            ->latest()
            ->paginate(10);

        $statistics = [
            'total' => $user->tickets()->count(),

            'pendiente' => $user->tickets()
                ->where('status', 'pendiente')->count(),

            'en_proceso' => $user->tickets()
                ->where('status', 'en_proceso')->count(),

            'resuelto' => $user->tickets()
                ->where('status', 'resuelto')->count(),
        ];

        return view('tickets.index', compact(
            'tickets',
            'statistics'
        ));
    }


    // Mostrar formulario de registro
    public function create()
    {
        return view('tickets.create');
    }

    // Guardar una nueva solicitud
    public function store(Request $request)
    {
        $validated = $this->validateTicket($request);

        $request->user()->tickets()->create($validated);

        return redirect()->route('tickets.index')
            ->with('success', 'Solicitud registrada correctamente.');
    }

    // Visualizar una solicitud
    public function show(SupportTicket $ticket)
    {
        $this->checkOwnership($ticket);

        return view('tickets.show', compact('ticket'));
    }

    // Mostrar formulario de edición
    public function edit(SupportTicket $ticket)
    {
        $this->checkOwnership($ticket);

        return view('tickets.edit', compact('ticket'));
    }

    // Actualizar una solicitud
    public function update(Request $request, SupportTicket $ticket)
    {
        $this->checkOwnership($ticket);

        $validated = $this->validateTicket($request);

        $ticket->update($validated);

        return redirect()->route('tickets.index')
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    // Eliminar una solicitud
    public function destroy(SupportTicket $ticket)
    {
        $this->checkOwnership($ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }

    // Validar los datos del formulario
    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:5000',
            ],

            'category' => [
                'required',
                Rule::in(SupportTicket::CATEGORIES),
            ],

            'priority' => [
                'required',
                Rule::in(SupportTicket::PRIORITIES),
            ],
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no debe superar los 255 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.max' => 'La descripción no debe superar los 5000 caracteres.',
            'category.required' => 'Selecciona una categoría.',
            'category.in' => 'La categoría seleccionada no es válida.',
            'priority.required' => 'Selecciona una prioridad.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
        ]);
    }

    // Verificar que la solicitud pertenece al usuario
    private function checkOwnership(SupportTicket $ticket): void
    {
        abort_unless(
            (int) $ticket->user_id === (int) Auth::id(),
            403,
            'No tienes permisos para acceder a esta solicitud.'
        );
    }
}
