<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminTicketController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => [
                'nullable',
                Rule::in(SupportTicket::STATUSES),
            ],
        ]);

        $query = SupportTicket::with('user');

        // Filtrar solicitudes por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Estadísticas generales
        $statistics = [
            'total' => SupportTicket::count(),

            'pendiente' => SupportTicket::where(
                'status',
                'pendiente'
            )->count(),

            'en_proceso' => SupportTicket::where(
                'status',
                'en_proceso'
            )->count(),

            'resuelto' => SupportTicket::where(
                'status',
                'resuelto'
            )->count(),
        ];

        return view('admin.tickets.index', compact(
            'tickets',
            'statistics'
        ));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load('user');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(
        Request $request,
        SupportTicket $ticket
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(SupportTicket::STATUSES),
            ],
        ]);

        $ticket->status = $validated['status'];
        $ticket->save();

        return back()->with(
            'success',
            'Estado de la solicitud actualizado correctamente.'
        );
    }
}
