<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
class TicketController extends Controller
{
    /**
     * Store a new ticket.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'name'        => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'date'        => ['nullable', 'date'],
        'priority'    => ['required', 'string', 'in:urgent,medium,low'],
        'assigned_to' => ['nullable', 'string', 'max:255'],
    ]);

    Ticket::create([
        'name'        => $validated['name'],
        'description' => $validated['description'] ?? null,
        'date'        => $validated['date'] ?? now()->toDateString(),
        'priority'    => $validated['priority'],
        'assigned_to' => $validated['assigned_to'] ?? null,
    ]);

    return response()->json(['success' => true]);
}

    public function destroy(Ticket $ticket)
{
    $ticket->delete();

    return redirect()
        ->back()
        ->with('success', '🗑️ Ticket deleted successfully!');
}
}
