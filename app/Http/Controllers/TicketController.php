<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('home', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::findOrFail($request->service_id);

        $today = now()->toDateString();
        $todayCount = Ticket::where('service_id', $service->id)
            ->whereDate('created_at', $today)
            ->count() + 1;

        $ticketNumber = $service->prefix . '-' . str_pad($todayCount, 3, '0', STR_PAD_LEFT);

        $ticket = Ticket::create([
            'service_id' => $service->id,
            'ticket_number' => $ticketNumber,
            'status' => 'pending',
        ]);

        return redirect()->route('ticket.show', $ticket->id);
    }

    public function show(Ticket $ticket)
    {
        $servingTicket = Ticket::where('service_id', $ticket->service_id)
            ->where('status', 'serving')
            ->first();

        // Position in queue (only if pending)
        $position = 0;
        if ($ticket->status === 'pending') {
            $position = Ticket::where('service_id', $ticket->service_id)
                ->where('status', 'pending')
                ->where('created_at', '<', $ticket->created_at)
                ->count() + 1;
        }

        return view('ticket.show', compact('ticket', 'servingTicket', 'position'));
    }
}
